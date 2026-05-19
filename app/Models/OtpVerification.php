<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OtpVerification extends Model
{
    protected $table = 'otp_verifications';

    protected $fillable = [
        'email',
        'otp',
        'purpose',
        'is_verified',
        'expires_at',
        'attempts',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'expires_at'  => 'datetime',
    ];

    public function isExpired(): bool
    {
        return now()->isAfter($this->expires_at);
    }

    public function isValid(string $otp): bool
    {
        return !$this->is_verified
            && !$this->isExpired()
            && $this->attempts < 5
            && $this->otp === $otp;
    }

    /** Generate a fresh 6-digit OTP for the given email */
    public static function generate(string $email, string $purpose = 'student_signup'): self
    {
        // Invalidate any existing unverified OTPs for this email
        self::where('email', $email)
            ->where('purpose', $purpose)
            ->where('is_verified', false)
            ->delete();

        return self::create([
            'email'       => $email,
            'otp'         => str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT),
            'purpose'     => $purpose,
            'is_verified' => false,
            'expires_at'  => now()->addMinutes(10),
            'attempts'    => 0,
        ]);
    }
}
