<?php

namespace Tests\Feature\Domains\Admin;

use App\Domains\Admin\Services\DashboardStatsService;
use App\Models\Client;
use App\Models\ClientSession;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/**
 * Tests for the DashboardStatsService.
 */
final class DashboardStatsServiceTest extends TestCase
{
    use RefreshDatabase;

    private DashboardStatsService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(DashboardStatsService::class);
        Cache::flush();
    }

    public function test_total_counts_all_clients(): void
    {
        Client::factory()->count(5)->create();

        $this->assertEquals(5, $this->service->total());
    }

    public function test_blocked_counts_blocked_clients(): void
    {
        Client::factory()->count(3)->create(['blocked' => 0]);
        Client::factory()->count(2)->create(['blocked' => 1]);

        $this->assertEquals(2, $this->service->blocked());
    }

    public function test_today_counts_clients_created_today(): void
    {
        Client::factory()->create(['created_at' => now()]);
        Client::factory()->create(['created_at' => now()->subDays(2)]);

        $this->assertEquals(1, $this->service->todayClients());
    }

    public function test_pending_approval_counts_pending_status(): void
    {
        Client::factory()->count(2)->create(['card_approval_status' => 'pending']);
        Client::factory()->create(['card_approval_status' => 'approved']);

        $this->assertEquals(2, $this->service->pendingApproval());
    }

    public function test_active_counts_recently_active_clients(): void
    {
        Client::factory()->create([
            'active' => 1,
            'last_activity' => now()->subMinutes(2),
        ]);
        Client::factory()->create([
            'active' => 1,
            'last_activity' => now()->subDay(),
            'created_at' => now()->subDay(),
        ]);
        Client::factory()->create([
            'active' => 0,
            'last_activity' => now(),
        ]);

        Cache::flush(); // Observer flushes cache on create; ensure fresh query
        $this->assertEquals(1, $this->service->active());
    }

    public function test_visits_counts_all_sessions(): void
    {
        ClientSession::create(['session_id' => 'ses_1', 'last_seen' => now()]);
        ClientSession::create(['session_id' => 'ses_2', 'last_seen' => now()]);

        $this->assertEquals(2, $this->service->visits());
    }

    public function test_get_live_stats_returns_all_keys(): void
    {
        $stats = $this->service->getLiveStats();

        $this->assertArrayHasKey('total_clients', $stats);
        $this->assertArrayHasKey('active_clients', $stats);
        $this->assertArrayHasKey('blocked_clients', $stats);
        $this->assertArrayHasKey('today_clients', $stats);
        $this->assertArrayHasKey('pending_approval', $stats);
        $this->assertArrayHasKey('total_visits', $stats);
        $this->assertArrayHasKey('updated_at', $stats);
    }

    public function test_stats_are_cached(): void
    {
        Client::factory()->count(3)->create();
        Cache::flush(); // Observer flushes cache on create

        // First call populates cache
        $total1 = $this->service->total();
        $this->assertEquals(3, $total1);

        // Manually set a stale cache value to verify caching works
        Cache::put('stats.total', 999, 60);
        $total2 = $this->service->total();
        $this->assertEquals(999, $total2);

        // Flush cache — should get fresh count
        Cache::flush();
        $total3 = $this->service->total();
        $this->assertEquals(3, $total3);
    }

    public function test_get_active_clients_collection(): void
    {
        Client::factory()->create([
            'active' => 1,
            'last_activity' => now(),
        ]);
        Client::factory()->create([
            'active' => 1,
            'last_activity' => now()->subMinutes(10),
        ]);

        $activeClients = $this->service->getActiveClients(5);

        $this->assertCount(1, $activeClients);
    }
}
