<x-layouts.dashboard title="Edit Medicine">
    <div class="max-w-lg mx-auto">
        <h2 class="text-2xl font-heading font-bold text-clinic-heading mb-6">Edit Medicine</h2>
        <form action="{{ route('medicines.update', $medicine) }}" method="POST" class="clinic-card p-6 space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $medicine->name) }}"
                       class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Category</label>
                <select name="medicine_category_id" class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    <option value="">Select category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('medicine_category_id', $medicine->medicine_category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('medicine_category_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Price (USD)</label>
                    <input type="number" step="0.01" name="price_usd" value="{{ old('price_usd', $medicine->price_usd) }}"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    @error('price_usd')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Stock Quantity</label>
                    <input type="number" name="stock_qty" value="{{ old('stock_qty', $medicine->stock_qty) }}"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    @error('stock_qty')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Unit</label>
                    <input type="text" name="unit" value="{{ old('unit', $medicine->unit) }}" placeholder="e.g. tablets, bottles, boxes"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    @error('unit')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-clinic-heading mb-1">Low Stock Alert At</label>
                    <input type="number" name="low_stock_threshold" value="{{ old('low_stock_threshold', $medicine->low_stock_threshold) }}"
                           class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">
                    @error('low_stock_threshold')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-clinic-heading mb-1">Description</label>
                <textarea name="description" rows="2"
                          class="w-full rounded-lg border-slate-200 focus:border-clinic-accent focus:ring-clinic-accent">{{ old('description', $medicine->description) }}</textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="submit" class="bg-clinic-accent hover:bg-clinic-accent-hover text-white font-semibold px-5 py-2 rounded-lg">Update Medicine</button>
                <a href="{{ route('medicines.index') }}" class="px-5 py-2 rounded-lg border border-slate-200 text-clinic-text hover:bg-slate-50">Cancel</a>
            </div>
        </form>
    </div>
</x-layouts.dashboard>
