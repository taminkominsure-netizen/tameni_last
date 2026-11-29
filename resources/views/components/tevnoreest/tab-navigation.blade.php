@props(['tabs' => [], 'activeTab' => null])

<div class="tevnoreest-tabs-wrapper">
    {{-- Tab Navigation --}}
    <ul class="nav nav-pills mb-4 tevnoreest-nav" role="tablist">
        @foreach($tabs as $index => $tab)
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $index === 0 ? 'active' : '' }}" 
                    id="{{ $tab['id'] }}-tab" 
                    data-bs-toggle="pill" 
                    data-bs-target="#{{ $tab['id'] }}" 
                    type="button" 
                    role="tab" 
                    aria-controls="{{ $tab['id'] }}" 
                    aria-selected="{{ $index === 0 ? 'true' : 'false' }}">
                @if(isset($tab['icon']))
                <span class="tab-icon">
                    <img src="{{ $tab['icon'] }}" alt="{{ $tab['title'] }}" width="24" height="24">
                </span>
                @endif
                <span class="tab-title">{{ $tab['title'] }}</span>
            </button>
        </li>
        @endforeach
    </ul>

    {{-- Tab Content --}}
    <div class="tab-content">
        {{ $slot }}
    </div>
</div>

<style>
.tevnoreest-tabs-wrapper {
    width: 100%;
}

.tevnoreest-nav {
    display: flex;
    justify-content: center;
    gap: 10px;
    flex-wrap: wrap;
    border-bottom: 2px solid #e5e7eb;
    padding-bottom: 0;
}

.tevnoreest-nav .nav-item {
    flex: 1;
    min-width: 150px;
    max-width: 250px;
}

.tevnoreest-nav .nav-link {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 15px 20px;
    border: 2px solid transparent;
    border-radius: 12px 12px 0 0;
    background: #f8fafc;
    color: #64748b;
    font-weight: 600;
    transition: all 0.3s ease;
    width: 100%;
}

.tevnoreest-nav .nav-link:hover {
    background: #f1f5f9;
    color: #1e293b;
}

.tevnoreest-nav .nav-link.active {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    color: white;
    border-color: #1e40af;
}

.tevnoreest-nav .tab-icon img {
    width: 24px;
    height: 24px;
    object-fit: contain;
    filter: grayscale(100%);
}

.tevnoreest-nav .nav-link.active .tab-icon img {
    filter: brightness(0) invert(1);
}

.tevnoreest-nav .tab-title {
    font-size: 1rem;
}

@media (max-width: 768px) {
    .tevnoreest-nav {
        flex-direction: column;
    }
    
    .tevnoreest-nav .nav-item {
        max-width: 100%;
    }
    
    .tevnoreest-nav .tab-title {
        font-size: 0.9rem;
    }
}
</style>
