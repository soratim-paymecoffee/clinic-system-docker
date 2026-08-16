@props([
    // Paginated catalog records (departments, room types, categories…).
    'items',
    // Route names for the row actions.
    'editRoute',
    'destroyRoute',
    // Label used in the delete confirmation, e.g. "this department".
    'deleteLabel',
    // Header + attribute for the "how many things use this" column.
    'countLabel',
    'countAttribute',
    'empty' => 'Nothing here yet.',
])

{{-- Shared by every simple name/description/usage-count catalog screen. --}}
<x-table :paginator="$items" :empty="$empty"
    :columns="[
        ['label' => 'Name', 'class' => 'w-1/3'],
        ['label' => 'Description', 'class' => 'w-1/3'],
        ['label' => $countLabel],
        ['label' => 'Actions', 'align' => 'right'],
    ]">
    @foreach ($items as $item)
        <tr class="hover:bg-slate-50/70">
            <td class="clinic-td-strong">{{ $item->name }}</td>
            <td class="clinic-td">
                <span class="line-clamp-2">{{ $item->description ?: '—' }}</span>
            </td>
            <td class="clinic-td">
                <x-badge :tone="$item->{$countAttribute} > 0 ? 'accent' : 'neutral'">
                    {{ $item->{$countAttribute} }}
                </x-badge>
            </td>
            <td class="clinic-td text-right print:hidden">
                <div class="inline-flex items-center gap-3">
                    <a href="{{ route($editRoute, $item) }}" class="link-accent text-sm">Edit</a>
                    <x-delete-form :action="route($destroyRoute, $item)" :label="$deleteLabel" />
                </div>
            </td>
        </tr>
    @endforeach
</x-table>
