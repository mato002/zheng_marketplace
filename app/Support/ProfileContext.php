<?php

namespace App\Support;

use Illuminate\Http\Request;

class ProfileContext
{
    public static function usesAdminLayout(Request $request): bool
    {
        return $request->routeIs('admin.profile.*');
    }

    public static function editRouteName(Request $request): string
    {
        return self::usesAdminLayout($request) ? 'admin.profile.edit' : 'profile.edit';
    }

    public static function updateRouteName(Request $request): string
    {
        return self::usesAdminLayout($request) ? 'admin.profile.update' : 'profile.update';
    }

    public static function destroyRouteName(Request $request): string
    {
        return self::usesAdminLayout($request) ? 'admin.profile.destroy' : 'profile.destroy';
    }

    /**
     * @return array{update: string, destroy: string}
     */
    public static function routes(Request $request): array
    {
        return [
            'update' => route(self::updateRouteName($request)),
            'destroy' => route(self::destroyRouteName($request)),
        ];
    }
}
