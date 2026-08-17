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
            abort(404);
        }

        $token = $request->bearerToken() ?? $request->header('X-Deploy-Token', '');

        if (! hash_equals($expected, (string) $token)) {
            abort(403);
        }

        Artisan::call('migrate', ['--force' => true]);
        $migrateOutput = trim(Artisan::output());

        Artisan::call('config:cache');
        Artisan::call('route:cache');
        Artisan::call('view:cache');

        return response()->json([
            'ok' => true,
            'message' => 'Post-deploy tasks completed.',
            'migrate' => $migrateOutput,
        ]);
    }
}
