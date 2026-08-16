<x-layouts.dashboard title="New Medicine Invoice">
    <div class="max-w-2xl mx-auto"
         x-data="{
            rows: [{ id: 1, medicine_id: '', qty: 1 }],
            nextId: 2,
            medicines: {{ Illuminate\Support\Js::from($medicines->map(fn($m) => ['id' => $m->id, 'name' => $m->name, 'price' => (float) $m->price_usd, 'stock' => $m->stock_qty])) }},
            addRow() { this.rows.push({ id: this.nextId++, medicine_id: '', qty: 1 }); },
            removeRow(id) { if (this.rows.length > 1) this.rows = this.rows.filter(r => r.id !== id); },
            medOf(id) { return this.medicines.find(m => m.id == id); },
            lineTotal(row) { const m = this.medOf(row.medicine_id); return m ? m.price * row.qty : 0; },
            get total() { return this.rows.reduce((sum, r) => sum + this.lineTotal(r), 0); }
         }">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading mb-6">New Medicine Invoice</h2>

        <form action="{{ route('medicine-invoices.store') }}" method="POST" class="clinic-card p-6 space-y-4">
            @csrf

            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Patient</label>
                <select name="patient_id" class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    <option value="">Select patient</option>
                    @foreach($patients as $p)
                        <option value="{{ $p->id }}">{{ $p->name }} @if($p->phone) ({{ $p->phone }}) @endif</option>
                    @endforeach
                </select>
                @error('patient_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-2">Medicines</label>
                <div class="space-y-2">
                    <template x-for="row in rows" :key="row.id">
                        <div class="flex gap-2 items-center">
                            <select :name="'medicine_id[]'" x-model="row.medicine_id"
                                    class="flex-1 rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent text-sm">
                                <option value="">Select medicine</option>
                                @foreach($medicines as $med)
                                    <option value="{{ $med->id }}">{{ $med->name }} (${{ number_format($med->price_usd, 2) }}, {{ $med->stock_qty }} in stock)</option>
                                @endforeach
                            </select>
                            <input type="number" :name="'qty[]'" x-model.number="row.qty" min="1"
                                   class="w-20 rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent text-sm">
                            <button type="button" @click="removeRow(row.id)" class="text-red-500 text-sm px-2">✕</button>
                        </div>
                    </template>
                </div>
                <button type="button" @click="addRow()" class="text-sm text-clinic-accent font-medium mt-2 hover:underline">+ Add another</button>
            </div>

            @error('medicine_id')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-sm font-medium text-clinic-heading">Estimated Total</span>
                <span class="font-heading font-bold text-clinic-heading" x-text="'$' + total.toFixed(2)"></span>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-5 py-2 rounded-lg">Create Invoice</button>
                <a href="{{ route('medicine-invoices.index') }}" class="px-5 py-2 rounded-lg border border-slate-200 text-clinic-text hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
