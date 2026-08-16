@props([
    'title',
    'subtitle' => null,
    'back' => null,
    'backLabel' => 'Back',
])

<div class="mb-6">
    @if ($back)
        <a href="{{ $back }}" class="link-accent text-sm mb-3 inline-flex items-center gap-1">
            <span aria-hidden="true">&larr;</span> {{ $backLabel }}
        </a>
    @endif

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl font-heading font-bold text-clinic-heading">{{ $title }}</h1>
            @if ($subtitle)
                <p class="text-sm text-clinic-text mt-1">{{ $subtitle }}</p>
            @endif
        </div>

        @isset($actions)
            <div class="flex flex-wrap items-center gap-3 print:hidden">
                {{ $actions }}
            </div>
        @endisset
    </div>
</div>
