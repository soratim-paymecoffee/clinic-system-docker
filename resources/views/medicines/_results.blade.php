<p class="text-sm text-clinic-text mb-3">
    {{ number_format($medicines->total()) }} {{ Str::plural('medicine', $medicines->total()) }}
    @if (request('search'))
        matching “{{ request('search') }}”
    @endif
</p>

<x-table :paginator="$medicines"
    :empty="request('search') ? 'No medicines match “' . request('search') . '”.' : 'No medicines added yet.'"
    :columns="[
        ['label' => 'Name', 'class' => 'w-1/4'],
        ['label' => 'Category'],
        ['label' => 'Unit Price'],
        ['label' => 'Stock'],
        ['label' => 'Actions', 'align' => 'right'],
    ]">
    @foreach ($medicines as $med)
        <tr class="hover:bg-slate-50/70">
            <td class="clinic-td-strong">{{ $med->name }}</td>
            <td class="clinic-td">{{ $med->medicineCategory->name ?? '—' }}</td>
            <td class="clinic-td">
                <x-money :usd="$med->price_usd" />
            </td>
            <td class="clinic-td">
                <x-badge :tone="$med->isLowStock() ? 'danger' : 'success'">
                    {{ $med->stock_qty }} {{ $med->unit ?? 'in stock' }}
                    @if ($med->isLowStock())
                        · low
                    @endif
                </x-badge>
                <p class="text-xs text-clinic-muted mt-1">min {{ $med->low_stock_threshold }}</p>
            </td>
            <td class="clinic-td text-right print:hidden">
                <div class="inline-flex items-center gap-3">
                    <a href="{{ route('medicines.edit', $med) }}" class="link-accent text-sm">Edit</a>
                    <x-delete-form :action="route('medicines.destroy', $med)" label="this medicine" />
                </div>
            </td>
        </tr>
    @endforeach
</x-table>
