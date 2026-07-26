<?php

namespace App\Support\Blockchain;

class VerificationResult
{
    public const VERIFIED = 'verified';

    public const PENDING = 'pending';

    public const FAILED = 'failed';

    public const SKIPPED = 'skipped';

    public const UNCONFIGURED = 'unconfigured';

    public function __construct(
        public readonly string $status,
        public readonly ?string $message = null,
        public readonly ?int $confirmations = null,
    ) {}

    public function isVerified(): bool
    {
        return $this->status === self::VERIFIED;
    }

    public function isPending(): bool
    {
        return $this->status === self::PENDING;
    }

    public function shouldRetry(): bool
    {
        return $this->isPending();
    }

    public static function verified(?string $message = null, ?int $confirmations = null): self
    {
        return new self(self::VERIFIED, $message ?? 'Payment verified on-chain.', $confirmations);
    }

    public static function pending(string $message, ?int $confirmations = null): self
    {
        return new self(self::PENDING, $message, $confirmations);
    }

    public static function failed(string $message): self
    {
        return new self(self::FAILED, $message);
    }

    public static function skipped(string $message): self
    {
        return new self(self::SKIPPED, $message);
    }

    public static function unconfigured(string $message): self
    {
        return new self(self::UNCONFIGURED, $message);
    }
}
