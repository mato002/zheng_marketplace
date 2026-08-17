<?php

namespace App\Support;

use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class LeadSpamGuard
{
    public const RATE_LIMIT_KEY = 'contact-lead';

    public const MAX_PER_HOUR = 3;

    public const MAX_PER_DAY = 10;

    /** After this many recent submissions with the same name, new ones are marked spam. */
    public const DUPLICATE_NAME_THRESHOLD = 2;

    public static function shouldSilentlyDrop(Request $request): bool
    {
        return filled($request->input('website'));
    }

    public static function isRateLimited(Request $request): bool
    {
        return RateLimiter::tooManyAttempts(self::rateLimitKey($request), self::MAX_PER_HOUR);
    }

    public static function hitRateLimit(Request $request): void
    {
        RateLimiter::hit(self::rateLimitKey($request), 3600);
    }

    public static function rateLimitKey(Request $request): string
    {
        return self::RATE_LIMIT_KEY.'|'.($request->ip() ?? 'unknown');
    }

    /**
     * @param  array{name: string, email: string}  $validated
     */
    public static function resolveStatus(array $validated, Request $request): string
    {
        return self::looksLikeDuplicateSpammer($validated, $request) ? 'spam' : 'new';
    }

    /**
     * @param  array{name: string, email: string}  $validated
     */
    public static function looksLikeDuplicateSpammer(array $validated, Request $request): bool
    {
        $name = self::normalizeName($validated['name'] ?? '');

        if ($name === '') {
            return false;
        }

        $sameNameCount = Lead::query()
            ->whereRaw('LOWER(TRIM(customer_name)) = ?', [$name])
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        if ($sameNameCount >= self::DUPLICATE_NAME_THRESHOLD) {
            return true;
        }

        $email = strtolower(trim($validated['email'] ?? ''));

        if ($email !== '') {
            $sameEmailCount = Lead::query()
                ->whereRaw('LOWER(TRIM(email)) = ?', [$email])
                ->where('created_at', '>=', now()->subDays(7))
                ->count();

            if ($sameEmailCount >= self::DUPLICATE_NAME_THRESHOLD) {
                return true;
            }
        }

        $ip = $request->ip();

        if ($ip) {
            $sameIpDay = Lead::query()
                ->where('ip_address', $ip)
                ->where('created_at', '>=', now()->subDay())
                ->count();

            if ($sameIpDay >= self::MAX_PER_DAY) {
                return true;
            }
        }

        return false;
    }

    public static function normalizeName(string $name): string
    {
        return strtolower(trim($name));
    }

    public static function duplicateCountForName(string $customerName): int
    {
        $name = self::normalizeName($customerName);

        if ($name === '') {
            return 0;
        }

        return Lead::query()
            ->whereRaw('LOWER(TRIM(customer_name)) = ?', [$name])
            ->count();
    }
}
