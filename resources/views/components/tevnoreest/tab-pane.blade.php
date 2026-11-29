@props(['id', 'active' => false])

<div class="tab-pane fade {{ $active ? 'show active' : '' }}" 
     id="{{ $id }}" 
     role="tabpanel" 
     aria-labelledby="{{ $id }}-tab"
     tabindex="0">
    {{ $slot }}
</div>
