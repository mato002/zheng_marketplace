<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class DeployHookController extends Controller
{
    public function run(Request $request): JsonResponse
    {
        $expected = (string) config('app.deploy_token');

        if ($expected === '') {
            return response()->json(['error' => 'DEPLOY_TOKEN not configured in .env'], 404);
        }

        $token = $request->bearerToken() ?? $request->header('X-Deploy-Token', '');

        if (! hash_equals($expected, (string) $token)) {
            return response()->json(['error' => 'Invalid token'], 403);
        }

        try {
            Artisan::call('config:clear');

            // This is intentionally destructive: it drops every application table
            // and recreates the schema from the current migration files.
            Artisan::call('migrate:fresh', ['--force' => true]);
            $migrateOutput = trim(Artisan::output());

            Artisan::call('config:cache');
            Artisan::call('route:cache');
            Artisan::call('view:cache');

            return response()->json([
                'ok' => true,
                'message' => 'Post-deploy tasks completed.',
                'migrate' => $migrateOutput,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => 'Migration failed',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
