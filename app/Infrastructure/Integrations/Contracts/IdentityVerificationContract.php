<?php

namespace App\Infrastructure\Integrations\Contracts;

/**
 * Identity Verification Contract
 *
 * Interface for identity verification services (Nafeth, etc.)
 */
interface IdentityVerificationContract
{
    /**
     * Authenticate user with national ID and birth date
     *
     * @return array Transaction data including transaction ID
     */
    public function authenticate(string $nationalId, string $birthDate): array;

    /**
     * Send OTP code to user's mobile
     */
    public function sendOTP(string $transactionId, string $mobile): bool;

    /**
     * Verify OTP code
     */
    public function verifyOTP(string $transactionId, string $code): bool;

    /**
     * Get user information after verification
     */
    public function getUserInfo(string $transactionId): array;
}
