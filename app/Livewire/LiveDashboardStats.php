<?php

namespace App\Livewire;

use App\Domains\Admin\Services\DashboardStatsService;
use Livewire\Attributes\On;
use Livewire\Component;

class LiveDashboardStats extends Component
{
    public int $activeCount = 0;
    public int $totalClients = 0;
    public int $todayClients = 0;
    public int $pendingApproval = 0;
    public int $blockedCount = 0;
    public int $totalVisits = 0;
    public bool $loading = true;

    public function mount(): void
    {
        $this->loadStats();
    }

    #[On('echo-private:dashboard,stats.updated')]
    public function loadStats(): void
    {
        $this->loading = true;

        $stats = app(DashboardStatsService::class);

        $this->activeCount     = $stats->active();
        $this->totalClients    = $stats->total();
        $this->todayClients    = $stats->todayClients();
        $this->pendingApproval = $stats->pendingApproval();
        $this->blockedCount    = $stats->blocked();
        $this->totalVisits     = $stats->visits();

        $this->loading = false;
    }

    public function flushStats(): void
    {
        app(DashboardStatsService::class)->flush();
        $this->loadStats();
    }

    public function render()
    {
        return view('livewire.live-dashboard-stats');
    }
}
