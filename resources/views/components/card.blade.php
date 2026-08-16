@props([
    'title' => null,
    'subtitle' => null,
    'padding' => 'p-6',
])

<div {{ $attributes->class(['clinic-card', $padding]) }}>
    @if ($title || isset($headerAction))
        <div class="flex flex-wrap items-start justify-between gap-3 mb-4">
            <div class="min-w-0">
                @if ($title)
                    <h2 class="font-heading font-semibold text-clinic-heading">{{ $title }}</h2>
                @endif
                @if ($subtitle)
                    <p class="text-sm text-clinic-text mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>

            @isset($headerAction)
                <div class="flex items-center gap-3 flex-shrink-0 print:hidden">{{ $headerAction }}</div>
            @endisset
        </div>
    @endif

    {{ $slot }}
</div>
