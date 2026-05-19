<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OtpVerification;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\MailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;

class StudentRegisterController extends Controller
{
    private const ALLOWED_DOMAIN = 'gnu.ac.in';
    private const MAX_OTP_ATTEMPTS = 5;

    // ──────────────────────────────────────────────────────────────────────
    // STEP 1 — Send OTP
    // POST /api/auth/register/send-otp
    // ──────────────────────────────────────────────────────────────────────
    public function sendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Please enter a valid email address.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $email = strtolower(trim($request->email));

        // Domain check
        if (!str_ends_with($email, '@' . self::ALLOWED_DOMAIN)) {
            return response()->json([
                'success' => false,
                'message' => 'Only college emails ending with @' . self::ALLOWED_DOMAIN . ' are accepted.',
            ], 422);
        }

        // Prevent duplicate accounts
        if (User::where('email', $email)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'An account with this email already exists. Please login instead.',
            ], 409);
        }

        // Rate limiting — max 3 OTP requests per 10 min
        $recentCount = OtpVerification::where('email', $email)
            ->where('created_at', '>=', now()->subMinutes(10))
            ->count();

        if ($recentCount >= 3) {
            return response()->json([
                'success' => false,
                'message' => 'Too many OTP requests. Please wait 10 minutes before trying again.',
            ], 429);
        }

        $otpRecord = OtpVerification::generate($email, 'student_signup');
        $this->sendOtpEmail($email, $otpRecord->otp);

        return response()->json([
            'success' => true,
            'message' => 'OTP sent to ' . $email . '. Valid for 10 minutes.',
            'data'    => [
                'email'      => $email,
                'expires_in' => 600,
            ],
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────
    // STEP 2 — Verify OTP
    // POST /api/auth/register/verify-otp
    // ──────────────────────────────────────────────────────────────────────
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp'   => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $email = strtolower(trim($request->email));
        $otp   = trim($request->otp);

        $record = OtpVerification::where('email', $email)
            ->where('purpose', 'student_signup')
            ->where('is_verified', false)
            ->latest()
            ->first();

        if (!$record) {
            return response()->json([
                'success' => false,
                'message' => 'No OTP found for this email. Please request a new one.',
            ], 404);
        }

        $record->increment('attempts');

        if ($record->attempts > self::MAX_OTP_ATTEMPTS) {
            return response()->json([
                'success' => false,
                'message' => 'Too many incorrect attempts. Please request a new OTP.',
            ], 429);
        }

        if ($record->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'OTP has expired. Please request a new one.',
            ], 410);
        }

        if ($record->otp !== $otp) {
            $remaining = self::MAX_OTP_ATTEMPTS - $record->attempts;
            return response()->json([
                'success' => false,
                'message' => "Invalid OTP. {$remaining} attempt(s) remaining.",
            ], 422);
        }

        $record->update(['is_verified' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Email verified! Please complete your registration.',
            'data'    => [
                'email'              => $email,
                'verified'           => true,
                'verification_token' => base64_encode(
                    $email . '|' . $record->id . '|' .
                    hash('sha256', $email . $record->id . config('app.key'))
                ),
            ],
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────
    // STEP 3 — Complete Registration
    // POST /api/auth/register/complete
    //
    // New 2-table flow:
    //   - Student provides: email + enrollment_number + password
    //   - enrollment_number must already exist in student_profiles (admin injected)
    //   - Creates minimal users row and links to the profile
    // ──────────────────────────────────────────────────────────────────────
    public function complete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email'              => 'required|email',
            'verification_token' => 'required|string',
            'enrollment_number'  => 'required|string|max:50',
            'password'           => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $email            = strtolower(trim($request->email));
        $enrollmentNumber = strtoupper(trim($request->enrollment_number));

        // Domain check
        if (!str_ends_with($email, '@' . self::ALLOWED_DOMAIN)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email domain.',
            ], 422);
        }

        // Verify OTP token
        $otpRecord = OtpVerification::where('email', $email)
            ->where('purpose', 'student_signup')
            ->where('is_verified', true)
            ->latest()
            ->first();

        if (!$otpRecord) {
            return response()->json([
                'success' => false,
                'message' => 'Email not verified. Please complete OTP verification first.',
            ], 403);
        }

        $expectedToken = base64_encode(
            $email . '|' . $otpRecord->id . '|' .
            hash('sha256', $email . $otpRecord->id . config('app.key'))
        );
        if ($request->verification_token !== $expectedToken) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid verification token.',
            ], 403);
        }

        // Duplicate email check
        if (User::where('email', $email)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'An account with this email already exists. Please login.',
            ], 409);
        }

        // Enrollment number must exist in student_profiles (admin must have added it)
        $profile = StudentProfile::where('enrollment_number', $enrollmentNumber)->first();
        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Enrollment number not found. Please contact your college administrator.',
            ], 404);
        }

        // Enrollment must not already have a linked account
        if ($profile->user_id) {
            return response()->json([
                'success' => false,
                'message' => 'This enrollment number is already registered. Please login.',
            ], 409);
        }

        // Extra guard: enrollment_number in users table
        if (User::where('enrollment_number', $enrollmentNumber)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'This enrollment number is already linked to another account.',
            ], 409);
        }

        // Create auth-only User record (name copied from profile for display/JWT)
        $user = User::create([
            'email'             => $email,
            'enrollment_number' => $enrollmentNumber,
            'password'          => Hash::make($request->password),
            'role'              => 'student',
            'first_name'        => $profile->first_name,
            'last_name'         => $profile->last_name,
            'is_active'         => true,
        ]);

        // Link profile → user
        $profile->update(['user_id' => $user->id]);

        // Clean up OTP
        $otpRecord->delete();

        // Auto-login
        $token = JWTAuth::fromUser($user);
        $ttl   = config('jwt.ttl', 60) * 60;

        return response()->json([
            'success' => true,
            'message' => 'Registration successful! Welcome, ' . $profile->first_name . '!',
            'data'    => [
                'access_token' => $token,
                'token_type'   => 'bearer',
                'expires_in'   => $ttl,
                'user'         => [
                    'id'                => $user->id,
                    'email'             => $user->email,
                    'enrollment_number' => $user->enrollment_number,
                    'role'              => $user->role,
                    'first_name'        => $profile->first_name,
                    'last_name'         => $profile->last_name,
                    'full_name'         => $profile->full_name,
                    'roll_number'       => $profile->roll_number,
                    'semester'          => $profile->semester,
                    'department'        => $profile->department->name ?? null,
                    'class'             => $profile->class->class_name ?? null,
                ],
            ],
        ], 201);
    }

    // ──────────────────────────────────────────────────────────────────────
    // Helper — Send OTP Email
    // ──────────────────────────────────────────────────────────────────────
    private function sendOtpEmail(string $email, string $otp): void
    {
        try {
            $mailer = new MailService();
            $sent   = $mailer->sendOtp($email, $otp);
            if (!$sent) {
                Log::warning("PHPMailer could not deliver OTP to {$email}. Check SMTP config.");
            }
        } catch (\Exception $e) {
            Log::error('MailService exception: ' . $e->getMessage());
            Log::info("OTP for {$email} (fallback log): {$otp}");
        }
    }
}
