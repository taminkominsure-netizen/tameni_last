<div class="nav-item dropdown">
    {{-- Bell icon with badge --}}
    <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1" aria-label="عرض الإشعارات">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24"
            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
            <path stroke="none" d="M0 0h24v24H0z" fill="none" />
            <path d="M10 5a2 2 0 0 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" />
            <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
        </svg>
        @if ($unreadCount > 0)
            <span class="badge bg-red badge-pill notification-badge">{{ $unreadCount }}</span>
        @endif
    </a>

    {{-- Dropdown menu --}}
    <div class="dropdown-menu dropdown-menu-arrow dropdown-menu-end dropdown-menu-card" style="min-width: 20rem;">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">الإشعارات</h3>
            </div>
            <div class="list-group list-group-flush" style="max-height: 300px; overflow-y: auto;">
                @forelse ($latestNotifications as $notification)
                    <a href="{{ route('clients.event', $notification['client_id']) }}"
                        class="list-group-item list-group-item-action">
                        <div class="row align-items-center">
                            <div class="col text-truncate">
                                {{ $notification['content'] }}
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="list-group-item text-center text-muted py-3">
                        لا يوجد إشعارات جديدة
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
