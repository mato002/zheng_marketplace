<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class LoginOtp
{
    public const SESSION_USER_KEY = 'login_challenge_user_id';

    public const SESSION_REMEMBER_KEY = 'login_challenge_remember';

    public const TTL_SECONDS = 600;

    public const CODE_LENGTH = 6;

    public static function cacheKey(int $userId): string
    {
        return 'login_otp:'.$userId;
    }

    public static function issue(User $user): string
    {
        $code = (string) random_int(10 ** (self::CODE_LENGTH - 1), (10 ** self::CODE_LENGTH) - 1);

        Cache::put(self::cacheKey($user->id), [
            'hash' => Hash::make($code),
            'attempts' => 0,
        ], now()->addSeconds(self::TTL_SECONDS));

        return $code;
    }

    public static function verify(User $user, string $code): bool
    {
        $payload = Cache::get(self::cacheKey($user->id));

        if (! is_array($payload) || empty($payload['hash'])) {
            return false;
        }

        $attempts = (int) ($payload['attempts'] ?? 0);

        if ($attempts >= 5) {
            Cache::forget(self::cacheKey($user->id));

            return false;
        }

        $payload['attempts'] = $attempts + 1;
        Cache::put(self::cacheKey($user->id), $payload, now()->addSeconds(self::TTL_SECONDS));

        if (! Hash::check($code, $payload['hash'])) {
            return false;
        }

        Cache::forget(self::cacheKey($user->id));

        return true;
    }

    public static function forget(User $user): void
    {
        Cache::forget(self::cacheKey($user->id));
    }

    public static function maskedEmail(string $email): string
    {
        [$local, $domain] = array_pad(explode('@', $email, 2), 2, '');

        if ($local === '' || $domain === '') {
            return $email;
        }

        $visible = substr($local, 0, 1);

        return $visible.'***@'.$domain;
    }
}
