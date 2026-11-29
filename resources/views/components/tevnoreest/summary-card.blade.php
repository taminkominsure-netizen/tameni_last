@props(['title' => '', 'icon' => null])

<div class="tevnoreest-summary-card">
    @if($title || $icon)
    <div class="card-header">
        @if($icon)
        <img src="{{ $icon }}" alt="{{ $title }}" class="card-icon">
        @endif
        @if($title)
        <h3 class="card-title">{{ $title }}</h3>
        @endif
    </div>
    @endif
    
    <div class="card-body">
        {{ $slot }}
    </div>
</div>

<style>
.tevnoreest-summary-card {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
    overflow: hidden;
    margin-bottom: 24px;
    border: 1px solid #e5e7eb;
}

.tevnoreest-summary-card .card-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px 24px;
    background: #f9fafb;
    border-bottom: 1px solid #e5e7eb;
}

.tevnoreest-summary-card .card-icon {
    width: 28px;
    height: 28px;
    object-fit: contain;
}

.tevnoreest-summary-card .card-title {
    font-size: 1.125rem;
    font-weight: 600;
    color: #111827;
    margin: 0;
}

.tevnoreest-summary-card .card-body {
    padding: 24px;
}
</style>
