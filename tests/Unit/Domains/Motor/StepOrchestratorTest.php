<?php

namespace Tests\Unit\Domains\Motor;

use App\Domains\Motor\Services\StepOrchestrator;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Tests\TestCase;

/**
 * Tests for the StepOrchestrator service.
 */
final class StepOrchestratorTest extends TestCase
{
    use RefreshDatabase;

    private StepOrchestrator $orchestrator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->orchestrator = new StepOrchestrator();
    }

    // ─── loadClientForView ──────────────────────────────────

    public function test_load_client_for_view_returns_client(): void
    {
        $client = Client::factory()->create();

        $result = $this->orchestrator->loadClientForView($client->id, $client->national_number);

        $this->assertEquals($client->id, $result->id);
        $this->assertEquals($client->national_number, $result->national_number);
    }

    public function test_load_client_for_view_stores_session(): void
    {
        $client = Client::factory()->create();

        $this->orchestrator->loadClientForView($client->id, $client->national_number);

        $this->assertEquals($client->id, session('current_client_id'));
        $this->assertEquals($client->national_number, session('current_national_number'));
    }

    public function test_load_client_for_view_throws_on_mismatch(): void
    {
        $client = Client::factory()->create();

        $this->expectException(ModelNotFoundException::class);

        $this->orchestrator->loadClientForView($client->id, 'wrong_number');
    }

    public function test_load_client_for_view_throws_on_nonexistent(): void
    {
        $this->expectException(ModelNotFoundException::class);

        $this->orchestrator->loadClientForView(99999, '0000000000');
    }

    // ─── loadClientForAction ────────────────────────────────

    public function test_load_client_for_action_returns_client(): void
    {
        $client = Client::factory()->create();

        session([
            'current_client_id' => $client->id,
            'current_national_number' => $client->national_number,
        ]);

        $result = $this->orchestrator->loadClientForAction();

        $this->assertEquals($client->id, $result->id);
    }

    public function test_load_client_for_action_throws_on_empty_session(): void
    {
        $this->expectException(AccessDeniedHttpException::class);

        $this->orchestrator->loadClientForAction();
    }

    public function test_load_client_for_action_throws_on_partial_session(): void
    {
        session(['current_client_id' => 1]);

        $this->expectException(AccessDeniedHttpException::class);

        $this->orchestrator->loadClientForAction();
    }

    public function test_load_client_for_action_throws_when_client_not_found(): void
    {
        session([
            'current_client_id' => 99999,
            'current_national_number' => '0000000000',
        ]);

        $this->expectException(ModelNotFoundException::class);

        $this->orchestrator->loadClientForAction();
    }

    // ─── routeParams ────────────────────────────────────────

    public function test_route_params_returns_id_and_national_number(): void
    {
        $client = Client::factory()->create([
            'national_number' => '1234567890',
        ]);

        $params = $this->orchestrator->routeParams($client);

        $this->assertArrayHasKey('id', $params);
        $this->assertArrayHasKey('national_number', $params);
        $this->assertEquals($client->id, $params['id']);
        $this->assertEquals('1234567890', $params['national_number']);
    }

    public function test_route_params_does_not_contain_step_number(): void
    {
        $client = Client::factory()->create();

        $params = $this->orchestrator->routeParams($client);

        // Should only have named keys, no numeric indexes
        $this->assertCount(2, $params);
        $this->assertArrayNotHasKey(0, $params);
    }

    // ─── redirectParams (deprecated — verify backward compat) ──

    public function test_redirect_params_includes_step_number(): void
    {
        $client = Client::factory()->create();

        $params = $this->orchestrator->redirectParams($client, 5);

        $this->assertEquals(5, $params[0]);
        $this->assertArrayHasKey('id', $params);
        $this->assertArrayHasKey('national_number', $params);
    }
}
