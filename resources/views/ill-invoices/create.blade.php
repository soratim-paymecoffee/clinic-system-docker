<x-layouts.dashboard title="New Illness Invoice">
    <div class="max-w-2xl mx-auto"
         x-data="{
            rows: [{ id: 1, ill_type_id: '' }],
            nextId: 2,
            illTypes: {{ Illuminate\Support\Js::from($illTypes->map(fn($t) => ['id' => $t->id, 'name' => $t->name, 'price' => (float) $t->price_usd])) }},
            addRow() { this.rows.push({ id: this.nextId++, ill_type_id: '' }); },
            removeRow(id) { if (this.rows.length > 1) this.rows = this.rows.filter(r => r.id !== id); },
            priceOf(id) { const t = this.illTypes.find(t => t.id == id); return t ? t.price : 0; },
            get total() { return this.rows.reduce((sum, r) => sum + this.priceOf(r.ill_type_id), 0); }
         }">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading mb-6">New Illness Invoice</h2>

        <form action="{{ route('ill-invoices.store') }}" method="POST" class="clinic-card p-6 space-y-4">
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
                <label class="block text-sm font-medium text-clinic-heading mb-2">Illness Types / Services</label>
                <div class="space-y-2">
                    <template x-for="row in rows" :key="row.id">
                        <div class="flex gap-2 items-center">
                            <select :name="'ill_type_id[]'" x-model="row.ill_type_id"
                                    class="flex-1 rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent text-sm">
                                <option value="">Select ill type</option>
                                @foreach($illTypes as $type)
                                    <option value="{{ $type->id }}">{{ $type->name }} (${{ number_format($type->price_usd, 2) }})</option>
                                @endforeach
                            </select>
                            <button type="button" @click="removeRow(row.id)" class="text-red-500 text-sm px-2">✕</button>
                        </div>
                    </template>
                </div>
                <button type="button" @click="addRow()" class="text-sm text-clinic-accent font-medium mt-2 hover:underline">+ Add another</button>
            </div>

            @error('ill_type_id')<p class="text-red-500 text-xs">{{ $message }}</p>@enderror

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                <span class="text-sm font-medium text-clinic-heading">Estimated Total</span>
                <span class="font-heading font-bold text-clinic-heading" x-text="'$' + total.toFixed(2)"></span>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-5 py-2 rounded-lg">Create Invoice</button>
                <a href="{{ route('ill-invoices.index') }}" class="px-5 py-2 rounded-lg border border-slate-200 text-clinic-text hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
