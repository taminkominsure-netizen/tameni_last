@props([
    'label' => '',
    'name' => '',
    'type' => 'text',
    'value' => '',
    'placeholder' => '',
    'required' => false,
    'readonly' => false,
    'autocomplete' => ''
])

<div class="tevnoreest-form-field mb-3">
    @if($label)
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if($required)
        <span class="text-danger">*</span>
        @endif
    </label>
    @endif
    
    <input type="{{ $type }}" 
           class="form-control tevnoreest-input @error($name) is-invalid @enderror" 
           id="{{ $name }}" 
           name="{{ $name }}" 
           value="{{ old($name, $value) }}" 
           placeholder="{{ $placeholder }}"
           {{ $autocomplete ? 'autocomplete=' . $autocomplete : '' }}
           {{ $required ? 'required' : '' }}
           {{ $readonly ? 'readonly' : '' }}>
    
    @error($name)
    <div class="invalid-feedback">
        {{ $message }}
    </div>
    @enderror
</div>

<style>
.tevnoreest-form-field .form-label {
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 8px;
    font-size: 0.95rem;
}

.tevnoreest-input {
    padding: 12px 16px;
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: white;
}

.tevnoreest-input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    outline: none;
}

.tevnoreest-input:read-only {
    background: #f8fafc;
    cursor: not-allowed;
}

.tevnoreest-input.is-invalid {
    border-color: #ef4444;
}

.tevnoreest-input.is-invalid:focus {
    box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.1);
}
</style>
