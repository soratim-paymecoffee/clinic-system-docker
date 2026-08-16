@props([
    'message' => 'Nothing here yet.',
    'icon' => null,
])

<div class="flex flex-col items-center justify-center text-center gap-2 py-2">
    @if ($icon)
        <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-clinic-muted">
            <x-icon :name="$icon" class="w-5 h-5" />
        </div>
    @endif

    <p class="text-sm text-clinic-text">{{ $message }}</p>

    @isset($action)
        <div class="mt-2">{{ $action }}</div>
    @endisset
</div>
