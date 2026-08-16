<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicineCategory;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $medicines = Medicine::with('medicineCategory')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->search;
                $q->where(function ($q) use ($term) {
                    $q->where('name', 'ilike', "%{$term}%")
                        ->orWhereHas('medicineCategory', fn ($q) => $q->where('name', 'ilike', "%{$term}%"));
                });
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        if ($request->ajax()) {
            return view('medicines._results', compact('medicines'));
        }

        return view('medicines.index', compact('medicines'));
    }

    public function create()
    {
        $categories = MedicineCategory::orderBy('name')->get();
        return view('medicines.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'medicine_category_id' => 'required|exists:medicine_categories,id',
            'name' => 'required|string|max:255',
            'price_usd' => 'required|numeric|min:0',
            'stock_qty' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'low_stock_threshold' => 'required|integer|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        Medicine::create($validated);

        return redirect()->route('medicines.index')->with('success', 'Medicine added successfully.');
    }

    public function edit(Medicine $medicine)
    {
        $categories = MedicineCategory::orderBy('name')->get();
        return view('medicines.edit', compact('medicine', 'categories'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'medicine_category_id' => 'required|exists:medicine_categories,id',
            'name' => 'required|string|max:255',
            'price_usd' => 'required|numeric|min:0',
            'stock_qty' => 'required|integer|min:0',
            'unit' => 'nullable|string|max:50',
            'low_stock_threshold' => 'required|integer|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        $medicine->update($validated);

        return redirect()->route('medicines.index')->with('success', 'Medicine updated successfully.');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->route('medicines.index')->with('success', 'Medicine deleted.');
    }
}
