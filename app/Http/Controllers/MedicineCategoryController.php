<?php

namespace App\Http\Controllers;

use App\Models\MedicineCategory;
use Illuminate\Http\Request;

class MedicineCategoryController extends Controller
{
    public function index()
    {
        $categories = MedicineCategory::withCount('medicines')->latest()->paginate(10);
        return view('medicine-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('medicine-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['name' => 'required|string|max:255', 'description' => 'nullable|string|max:500']);
        MedicineCategory::create($validated);
        return redirect()->route('medicine-categories.index')->with('success', 'Category added successfully.');
    }

    public function edit(MedicineCategory $medicineCategory)
    {
        return view('medicine-categories.edit', compact('medicineCategory'));
    }

    public function update(Request $request, MedicineCategory $medicineCategory)
    {
        $validated = $request->validate(['name' => 'required|string|max:255', 'description' => 'nullable|string|max:500']);
        $medicineCategory->update($validated);
        return redirect()->route('medicine-categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(MedicineCategory $medicineCategory)
    {
        $medicineCategory->delete();
        return redirect()->route('medicine-categories.index')->with('success', 'Category deleted.');
    }
}
