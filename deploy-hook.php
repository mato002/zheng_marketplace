<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'POST is required.']);
    exit;
}

$currentCommand = null;

try {
    require __DIR__.'/vendor/autoload.php';

    $app = require __DIR__.'/bootstrap/app.php';
    $app->make(Kernel::class)->bootstrap();

    $expected = (string) config('app.deploy_token');
    $authorization = (string) ($_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? '');

    if ($authorization === '' && function_exists('getallheaders')) {
        foreach (getallheaders() ?: [] as $name => $value) {
            if (strcasecmp((string) $name, 'Authorization') === 0) {
                $authorization = (string) $value;
                break;
            }
        }
    }

    $provided = preg_match('/^Bearer\s+(.+)$/i', trim($authorization), $matches)
        ? trim($matches[1])
        : '';

    if ($expected === '' || $provided === '' || ! hash_equals($expected, $provided)) {
        http_response_code($expected === '' ? 503 : 403);
        echo json_encode([
            'ok' => false,
            'error' => $expected === '' ? 'DEPLOY_TOKEN is not configured.' : 'Invalid deployment token.',
        ]);
        exit;
    }

    $commands = [
        'config:clear' => [],
        'migrate' => ['--force' => true, '--no-interaction' => true],
        'config:cache' => [],
        'route:cache' => [],
        'view:cache' => [],
    ];
    $results = [];

    foreach ($commands as $command => $arguments) {
        $currentCommand = $command;
        $exitCode = Artisan::call($command, $arguments);
        $output = trim(Artisan::output());

        if ($exitCode !== 0) {
            throw new RuntimeException("{$command} exited with code {$exitCode}. {$output}");
        }

        $results[$command] = $output ?: 'Completed.';
    }

    echo json_encode([
        'ok' => true,
        'message' => 'Migrations and application caches completed.',
        'commands' => $results,
    ], JSON_UNESCAPED_SLASHES);
} catch (Throwable $exception) {
    try {
        if (class_exists(\Illuminate\Support\Facades\Log::class)) {
            \Illuminate\Support\Facades\Log::error('Post-deploy hook failed.', [
                'command' => $currentCommand,
                'exception' => $exception,
            ]);
        }
    } catch (Throwable) {
        // Keep the HTTP diagnostic available even if logging cannot initialize.
    }

    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Deployment setup failed.',
        'command' => $currentCommand,
        'message' => $exception->getMessage(),
    ], JSON_UNESCAPED_SLASHES);
}
