<?php

namespace App\Http\Controllers;

use App\Models\IllCategory;
use Illuminate\Http\Request;

class IllCategoryController extends Controller
{
    public function index()
    {
        $categories = IllCategory::withCount('illTypes')->latest()->paginate(10);
        return view('ill-categories.index', compact('categories'));
    }

    public function create()
    {
        return view('ill-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate(['name' => 'required|string|max:255', 'description' => 'nullable|string|max:500']);
        IllCategory::create($validated);
        return redirect()->route('ill-categories.index')->with('success', 'Category added successfully.');
    }

    public function edit(IllCategory $illCategory)
    {
        return view('ill-categories.edit', compact('illCategory'));
    }

    public function update(Request $request, IllCategory $illCategory)
    {
        $validated = $request->validate(['name' => 'required|string|max:255', 'description' => 'nullable|string|max:500']);
        $illCategory->update($validated);
        return redirect()->route('ill-categories.index')->with('success', 'Category updated successfully.');
    }

    public function destroy(IllCategory $illCategory)
    {
        $illCategory->delete();
        return redirect()->route('ill-categories.index')->with('success', 'Category deleted.');
    }
}
