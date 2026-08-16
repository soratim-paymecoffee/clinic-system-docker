@props([
    // Column headers. Either plain strings, or ['label' => ..., 'align' => 'right', 'class' => 'w-1/4'].
    'columns' => [],
    // Laravel paginator — renders links + count automatically when passed.
    'paginator' => null,
    'empty' => 'Nothing here yet.',
])

@php
    $normalised = collect($columns)->map(function ($col) {
        $col = is_array($col) ? $col : ['label' => $col];

        return [
            'label' => $col['label'] ?? '',
            'align' => $col['align'] ?? 'left',
            'class' => $col['class'] ?? '',
        ];
    });

    $colspan = max(1, $normalised->count());
@endphp

<div class="clinic-card overflow-hidden">
    {{-- Horizontal scroll is what keeps wide tables usable on tablets/phones. --}}
    <div class="overflow-x-auto">
        <table class="w-full min-w-[44rem] text-sm">
            <thead class="bg-slate-50/80 border-b border-clinic-border">
                <tr>
                    @foreach ($normalised as $col)
                        <th scope="col"
                            class="clinic-th {{ $col['align'] === 'right' ? 'text-right' : '' }} {{ $col['class'] }}">
                            {{ $col['label'] }}
                        </th>
                    @endforeach
                </tr>
            </thead>

            <tbody class="divide-y divide-clinic-border/60">
                @if (trim($slot) === '')
                    <tr>
                        <td colspan="{{ $colspan }}" class="px-5 py-12">
                            <x-empty-state :message="$empty" />
                        </td>
                    </tr>
                @else
                    {{ $slot }}
                @endif
            </tbody>
        </table>
    </div>
</div>

@if ($paginator && $paginator->hasPages())
    <div class="mt-4">{{ $paginator->links() }}</div>
@endif
