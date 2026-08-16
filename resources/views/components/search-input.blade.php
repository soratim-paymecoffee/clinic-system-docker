@props([
    'placeholder' => 'Search…',
    'value' => '',
    'wrapperClass' => '',
])

<div class="relative {{ $wrapperClass }}">
    <x-icon name="search"
        class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-clinic-muted pointer-events-none" />

    <input type="search" value="{{ $value }}" placeholder="{{ $placeholder }}" autocomplete="off"
        {{ $attributes->class('clinic-input pl-9 pr-4 py-2') }}>
</div>
