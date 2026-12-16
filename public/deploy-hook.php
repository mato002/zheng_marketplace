<?php

declare(strict_types=1);

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Support\Facades\Artisan;

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, private');

$requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
if (basename((string) $requestPath) !== 'deploy-hook.php'
    && ! ($requestPath === '/_deploy/run' && ($_GET['__deploy'] ?? '') === '1')) {
    http_response_code(404);
    echo json_encode(['ok' => false, 'error' => 'Not found.']);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'POST is required.']);
    exit;
}

try {
    require dirname(__DIR__).'/vendor/autoload.php';

    $app = require dirname(__DIR__).'/bootstrap/app.php';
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
    $currentCommand = null;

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
    if (class_exists(\Illuminate\Support\Facades\Log::class)) {
        \Illuminate\Support\Facades\Log::error('Post-deploy hook failed.', [
            'command' => $currentCommand ?? null,
            'exception' => $exception,
        ]);
    }

    http_response_code(500);
    echo json_encode([
        'ok' => false,
        'error' => 'Deployment setup failed.',
        'command' => $currentCommand ?? null,
        'message' => $exception->getMessage(),
    ], JSON_UNESCAPED_SLASHES);
}
