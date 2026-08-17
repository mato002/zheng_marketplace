<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeployHookTest extends TestCase
{
    use RefreshDatabase;

    public function test_deploy_hook_is_hidden_without_token_configured(): void
    {
        config(['app.deploy_token' => null]);

        $this->postJson('/_deploy/run', [], [
            'Authorization' => 'Bearer anything',
        ])->assertNotFound();
    }

    public function test_deploy_hook_rejects_invalid_token(): void
    {
        config(['app.deploy_token' => 'correct-secret']);

        $this->postJson('/_deploy/run', [], [
            'Authorization' => 'Bearer wrong-secret',
        ])->assertForbidden();
    }

    public function test_deploy_hook_runs_migrate_with_valid_token(): void
    {
        config(['app.deploy_token' => 'correct-secret']);

        $response = $this->postJson('/_deploy/run', [], [
            'Authorization' => 'Bearer correct-secret',
        ]);

        $response->assertOk();
        $response->assertJsonPath('ok', true);
    }
}
