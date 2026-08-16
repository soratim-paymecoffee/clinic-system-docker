<x-layouts.dashboard title="Add Medicine">
    <div class="max-w-lg mx-auto">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading mb-6">Add Medicine</h2>
        <form action="{{ route('medicines.store') }}" method="POST" class="clinic-card p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g. Paracetamol 500mg"
                       class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Category</label>
                <select name="medicine_category_id" class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    <option value="">Select category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('medicine_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('medicine_category_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Price (USD)</label>
                    <input type="number" step="0.01" name="price_usd" value="{{ old('price_usd') }}" placeholder="e.g. 0.50"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    @error('price_usd')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Stock Quantity</label>
                    <input type="number" name="stock_qty" value="{{ old('stock_qty') }}" placeholder="e.g. 200"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    @error('stock_qty')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Unit</label>
                    <input type="text" name="unit" value="{{ old('unit') }}" placeholder="e.g. tablets, bottles, boxes"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    @error('unit')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Low Stock Alert At</label>
                    <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', 10) }}" placeholder="e.g. 10"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    @error('low_stock_threshold')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Description</label>
                <textarea name="description" rows="2" placeholder="e.g. Pain and fever reducer"
                          class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">{{ old('description') }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-5 py-2 rounded-lg">Save Medicine</button>
                <a href="{{ route('medicines.index') }}" class="px-5 py-2 rounded-lg border border-slate-200 text-clinic-text hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
