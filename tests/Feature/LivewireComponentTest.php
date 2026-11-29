<?php

namespace Tests\Feature;

use App\Livewire\LiveClientsTable;
use App\Livewire\LiveDashboardStats;
use App\Livewire\LiveNotifications;
use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Livewire Component Tests
 *
 * Tests for the three main Livewire components used in the admin dashboard.
 */
class LivewireComponentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create([
            'email' => 'livewire-test-admin@test.com',
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    // ─── LiveDashboardStats ─────────────────────────────────────

    public function test_dashboard_stats_component_renders(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveDashboardStats::class)
            ->assertViewIs('livewire.live-dashboard-stats')
            ->assertSet('loading', false);
    }

    public function test_dashboard_stats_loads_counts(): void
    {
        Client::factory()->count(3)->create(['active' => 1]);
        Client::factory()->count(2)->blocked()->create();

        Livewire::actingAs($this->admin)
            ->test(LiveDashboardStats::class)
            ->assertSet('totalClients', 5)
            ->assertSet('blockedCount', 2);
    }

    public function test_dashboard_stats_can_flush_and_reload(): void
    {
        Client::factory()->count(2)->create(['active' => 1]);

        Livewire::actingAs($this->admin)
            ->test(LiveDashboardStats::class)
            ->call('flushStats')
            ->assertSet('loading', false)
            ->assertSet('totalClients', 2);
    }

    // ─── LiveNotifications ──────────────────────────────────────

    public function test_notifications_component_renders(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveNotifications::class)
            ->assertViewIs('livewire.live-notifications')
            ->assertSee('');
    }

    public function test_notifications_refresh_method_works(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveNotifications::class)
            ->call('refreshNotifications')
            ->assertSet('unreadCount', 0);
    }

    // ─── LiveClientsTable ───────────────────────────────────────

    public function test_clients_table_component_renders(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->assertViewIs('livewire.live-clients-table')
            ->assertSet('filter', 'all');
    }

    public function test_clients_table_search_updates(): void
    {
        Client::factory()->create([
            'first_name' => 'أحمد',
            'active' => 1,
            'last_activity' => now(),
        ]);

        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->set('search', 'أحمد')
            ->assertSet('search', 'أحمد');
    }

    public function test_clients_table_filter_change(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->set('filter', 'all')
            ->assertSet('filter', 'all');
    }

    public function test_clients_table_per_page_change(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->set('perPage', 25)
            ->assertSet('perPage', 25);
    }

    public function test_clients_table_step_filter(): void
    {
        Client::factory()->atStep(5)->create([
            'active' => 1,
            'last_activity' => now(),
        ]);

        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->set('stepFilter', 5)
            ->assertSet('stepFilter', 5);
    }

    public function test_clients_table_handles_echo_event(): void
    {
        Livewire::actingAs($this->admin)
            ->test(LiveClientsTable::class)
            ->call('handleTableEvent')
            ->assertSet('filter', 'all');
    }
}
