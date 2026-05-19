<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception as PHPMailerException;
use Illuminate\Support\Facades\Log;

class MailService
{
    private PHPMailer $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true); // true enables exceptions

        // ── SMTP Configuration from .env ──────────────────────────────────
        $this->mailer->isSMTP();
        $this->mailer->Host       = config('mail.phpmailer.host',       env('PHPMAILER_HOST', 'smtp.gmail.com'));
        $this->mailer->SMTPAuth   = true;
        $this->mailer->Username   = config('mail.phpmailer.username',   env('PHPMAILER_USERNAME'));
        $this->mailer->Password   = config('mail.phpmailer.password',   env('PHPMAILER_PASSWORD'));
        $this->mailer->SMTPSecure = config('mail.phpmailer.encryption', env('PHPMAILER_ENCRYPTION', PHPMailer::ENCRYPTION_STARTTLS));
        $this->mailer->Port       = config('mail.phpmailer.port',       env('PHPMAILER_PORT', 587));

        // ── From address ──────────────────────────────────────────────────
        $this->mailer->setFrom(
            env('PHPMAILER_FROM_ADDRESS', 'noreply@gnu.ac.in'),
            env('PHPMAILER_FROM_NAME',    'College Attendance System')
        );

        // ── Enable HTML ───────────────────────────────────────────────────
        $this->mailer->isHTML(true);
        $this->mailer->CharSet = 'UTF-8';

        // ── Debug: set to SMTP::DEBUG_SERVER in dev to see SMTP traffic ──
        $this->mailer->SMTPDebug = app()->environment('local')
            ? SMTP::DEBUG_OFF   // Change to DEBUG_SERVER to troubleshoot
            : SMTP::DEBUG_OFF;
    }

    /**
     * Send an OTP email to a student.
     *
     * @throws \Exception if sending fails
     */
    public function sendOtp(string $toEmail, string $otp): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($toEmail);

            $this->mailer->Subject = 'Your OTP - College Attendance Registration';
            $this->mailer->Body    = $this->buildOtpHtml($toEmail, $otp);
            $this->mailer->AltBody = "Your OTP is: {$otp}\nValid for 10 minutes.\nDo not share this with anyone.";

            $this->mailer->send();

            Log::info("OTP email sent to {$toEmail}");
            return true;

        } catch (PHPMailerException $e) {
            Log::error("PHPMailer failed for {$toEmail}: " . $e->getMessage());
            Log::info("OTP for {$toEmail} (fallback log): {$otp}"); // Dev fallback
            return false;
        }
    }

    /**
     * Generic HTML email sender.
     */
    public function sendHtml(string $toEmail, string $subject, string $htmlBody, string $plainText = ''): bool
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($toEmail);
            $this->mailer->Subject = $subject;
            $this->mailer->Body    = $htmlBody;
            $this->mailer->AltBody = $plainText ?: strip_tags($htmlBody);
            $this->mailer->send();
            return true;
        } catch (PHPMailerException $e) {
            Log::error("PHPMailer sendHtml failed: " . $e->getMessage());
            return false;
        }
    }

    // ──────────────────────────────────────────────────────────────────────
    // Email Templates
    // ──────────────────────────────────────────────────────────────────────

    private function buildOtpHtml(string $email, string $otp): string
    {
        $appName = config('app.name', 'College Attendance');
        $year    = date('Y');

        return <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>OTP Verification</title>
</head>
<body style="margin:0;padding:0;background-color:#f0f2f5;font-family:'Segoe UI',Arial,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background:#f0f2f5;padding:40px 20px;">
    <tr>
      <td align="center">
        <table width="520" cellpadding="0" cellspacing="0" style="background:white;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">

          <!-- Header -->
          <tr>
            <td style="background:linear-gradient(135deg,#6366f1,#a78bfa);padding:36px 40px;text-align:center;">
              <div style="font-size:32px;margin-bottom:10px;">🎓</div>
              <h1 style="color:white;margin:0;font-size:24px;font-weight:700;">{$appName}</h1>
              <p style="color:rgba(255,255,255,0.85);margin:6px 0 0;font-size:14px;">Student Registration OTP</p>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:40px;">
              <p style="color:#374151;font-size:15px;margin:0 0 8px;">Hello,</p>
              <p style="color:#6b7280;font-size:14px;line-height:1.6;margin:0 0 28px;">
                We received a request to verify <strong style="color:#374151;">{$email}</strong>
                for student registration. Use the OTP below:
              </p>

              <!-- OTP Box -->
              <table width="100%" cellpadding="0" cellspacing="0">
                <tr>
                  <td style="background:#f9fafb;border:2px dashed #e5e7eb;border-radius:12px;padding:30px;text-align:center;">
                    <div style="font-size:48px;font-weight:800;letter-spacing:14px;color:#6366f1;font-family:Courier New,monospace;">{$otp}</div>
                    <p style="color:#9ca3af;font-size:12px;margin:12px 0 0;">
                      ⏱ Valid for <strong>10 minutes</strong> only
                    </p>
                  </td>
                </tr>
              </table>

              <!-- Warning -->
              <table width="100%" cellpadding="0" cellspacing="0" style="margin-top:24px;">
                <tr>
                  <td style="background:#fef3c7;border-left:4px solid #f59e0b;padding:14px 16px;border-radius:4px;">
                    <p style="color:#92400e;font-size:13px;margin:0;">
                      ⚠️ <strong>Do not share this OTP</strong> with anyone.
                      Our team will never ask for it.
                    </p>
                  </td>
                </tr>
              </table>

              <p style="color:#9ca3af;font-size:12px;margin:24px 0 0;">
                If you didn't request this registration, please ignore this email.
                Your account will not be created without completing the verification.
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#f9fafb;padding:18px 40px;border-top:1px solid #f3f4f6;text-align:center;">
              <p style="color:#9ca3af;font-size:11px;margin:0;">
                © {$year} {$appName} · GNU (Ganpat University) · gnu.ac.in
              </p>
            </td>
          </tr>

        </table>
      </td>
    </tr>
  </table>
</body>
</html>
HTML;
    }
}
