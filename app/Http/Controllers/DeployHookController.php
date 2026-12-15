<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class DeployHookController extends Controller
{
    public function run(Request $request): JsonResponse
    {
        $expected = (string) config('app.deploy_token');

        if ($expected === '') {
            return response()->json(['ok' => false, 'error' => 'DEPLOY_TOKEN is not configured.'], 404);
        }

        $token = $request->bearerToken() ?? $request->header('X-Deploy-Token', '');

        if (! hash_equals($expected, (string) $token)) {
            return response()->json(['ok' => false, 'error' => 'Invalid deployment token.'], 403);
        }

        $commands = [
            'config:clear' => [],
            'migrate' => ['--force' => true, '--no-interaction' => true],
            'config:cache' => [],
            'route:cache' => [],
            'view:cache' => [],
        ];
        $results = [];
        $currentCommand = null;

        try {
            foreach ($commands as $command => $arguments) {
                $currentCommand = $command;
                $exitCode = Artisan::call($command, $arguments);
                $output = trim(Artisan::output());

                if ($exitCode !== 0) {
                    Log::error('Post-deploy artisan command failed.', [
                        'command' => $command,
                        'exit_code' => $exitCode,
                        'output' => $output,
                    ]);

                    throw new RuntimeException("{$command} exited with code {$exitCode}. {$output}");
                }

                $results[$command] = $output ?: 'Completed.';
            }

            return response()->json([
                'ok' => true,
                'message' => 'Migrations and application caches completed.',
                'commands' => $results,
            ]);
        } catch (Throwable $exception) {
            Log::error('Post-deploy hook failed.', [
                'command' => $currentCommand,
                'exception' => $exception,
            ]);

            return response()->json([
                'ok' => false,
                'error' => 'Deployment setup failed.',
                'command' => $currentCommand,
                'message' => $exception->getMessage(),
            ], 500);
        }
    }
}
