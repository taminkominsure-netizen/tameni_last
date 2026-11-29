@props([
    'type' => 'button',
    'variant' => 'primary',
    'size' => 'md',
    'loading' => false,
    'icon' => null
])

<button type="{{ $type }}" 
        class="tevnoreest-btn tevnoreest-btn-{{ $variant }} tevnoreest-btn-{{ $size }} {{ $loading ? 'loading' : '' }}"
        {{ $attributes }}>
    @if($loading)
    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
    @elseif($icon)
    <i class="{{ $icon }} me-2"></i>
    @endif
    {{ $slot }}
</button>

<style>
.tevnoreest-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 12px 24px;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    font-size: 1rem;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
}

.tevnoreest-btn-primary {
    background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
    color: white;
}

.tevnoreest-btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(30, 64, 175, 0.3);
}

.tevnoreest-btn-secondary {
    background: #64748b;
    color: white;
}

.tevnoreest-btn-secondary:hover {
    background: #475569;
}

.tevnoreest-btn-sm {
    padding: 8px 16px;
    font-size: 0.875rem;
}

.tevnoreest-btn-lg {
    padding: 16px 32px;
    font-size: 1.125rem;
}

.tevnoreest-btn:disabled,
.tevnoreest-btn.loading {
    opacity: 0.7;
    cursor: not-allowed;
}

.tevnoreest-btn:active:not(:disabled) {
    transform: translateY(0);
}
</style>
