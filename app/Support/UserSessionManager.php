<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UserSessionManager
{
    public static function usesDatabaseSessions(): bool
    {
        return config('session.driver') === 'database';
    }

    /**
     * @return Collection<int, object{
     *     id: string,
     *     ip_address: ?string,
     *     user_agent: ?string,
     *     last_activity: int,
     *     is_current: bool,
     *     device: string,
     *     browser: string,
     *     platform: string,
     *     last_active_at: Carbon,
     *     last_active_for_humans: string
     * }>
     */
    public static function forUser(User $user, ?string $currentSessionId = null): Collection
    {
        if (! self::usesDatabaseSessions()) {
            return collect();
        }

        $currentSessionId ??= session()->getId();
        $lifetimeSeconds = ((int) config('session.lifetime', 120)) * 60;
        $cutoff = now()->subSeconds($lifetimeSeconds)->getTimestamp();

        return DB::table(config('session.table', 'sessions'))
            ->where('user_id', $user->id)
            ->where('last_activity', '>=', $cutoff)
            ->orderByDesc('last_activity')
            ->get()
            ->map(function ($session) use ($currentSessionId) {
                $agent = (string) ($session->user_agent ?? '');
                $lastActivity = Carbon::createFromTimestamp((int) $session->last_activity);

                return (object) [
                    'id' => (string) $session->id,
                    'ip_address' => $session->ip_address,
                    'user_agent' => $agent,
                    'last_activity' => (int) $session->last_activity,
                    'is_current' => hash_equals($currentSessionId, (string) $session->id),
                    'device' => self::deviceLabel($agent),
                    'browser' => self::browserLabel($agent),
                    'platform' => self::platformLabel($agent),
                    'last_active_at' => $lastActivity,
                    'last_active_for_humans' => $lastActivity->diffForHumans(),
                ];
            });
    }

    public static function destroy(User $user, string $sessionId, ?string $currentSessionId = null): bool
    {
        if (! self::usesDatabaseSessions()) {
            return false;
        }

        $currentSessionId ??= session()->getId();

        if (hash_equals($currentSessionId, $sessionId)) {
            return false;
        }

        return DB::table(config('session.table', 'sessions'))
            ->where('user_id', $user->id)
            ->where('id', $sessionId)
            ->delete() > 0;
    }

    public static function destroyOthers(User $user, ?string $currentSessionId = null): int
    {
        if (! self::usesDatabaseSessions()) {
            return 0;
        }

        $currentSessionId ??= session()->getId();

        return DB::table(config('session.table', 'sessions'))
            ->where('user_id', $user->id)
            ->where('id', '!=', $currentSessionId)
            ->delete();
    }

    public static function deviceLabel(string $userAgent): string
    {
        $browser = self::browserLabel($userAgent);
        $platform = self::platformLabel($userAgent);

        if ($browser === 'Unknown' && $platform === 'Unknown') {
            return Str::limit($userAgent !== '' ? $userAgent : 'Unknown device', 48);
        }

        return "{$browser} on {$platform}";
    }

    public static function browserLabel(string $userAgent): string
    {
        return match (true) {
            Str::contains($userAgent, 'Edg/') => 'Edge',
            Str::contains($userAgent, 'OPR/') || Str::contains($userAgent, 'Opera') => 'Opera',
            Str::contains($userAgent, 'Chrome/') && ! Str::contains($userAgent, 'Edg/') => 'Chrome',
            Str::contains($userAgent, 'Firefox/') => 'Firefox',
            Str::contains($userAgent, 'Safari/') && ! Str::contains($userAgent, 'Chrome/') => 'Safari',
            default => 'Unknown',
        };
    }

    public static function platformLabel(string $userAgent): string
    {
        return match (true) {
            Str::contains($userAgent, 'Windows') => 'Windows',
            Str::contains($userAgent, 'Android') => 'Android',
            Str::contains($userAgent, 'iPhone') || Str::contains($userAgent, 'iPad') => 'iOS',
            Str::contains($userAgent, 'Mac OS X') || Str::contains($userAgent, 'Macintosh') => 'macOS',
            Str::contains($userAgent, 'Linux') => 'Linux',
            default => 'Unknown',
        };
    }
}
