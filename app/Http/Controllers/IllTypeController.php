<?php

namespace App\Http\Controllers;

use App\Models\IllType;
use App\Models\IllCategory;
use Illuminate\Http\Request;

class IllTypeController extends Controller
{
    public function index()
    {
        $illTypes = IllType::with('illCategory')->latest()->paginate(10);
        return view('ill-types.index', compact('illTypes'));
    }

    public function create()
    {
        $categories = IllCategory::orderBy('name')->get();
        return view('ill-types.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ill_category_id' => 'required|exists:ill_categories,id',
            'name' => 'required|string|max:255',
            'price_usd' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        IllType::create($validated);

        return redirect()->route('ill-types.index')->with('success', 'Ill type added successfully.');
    }

    public function edit(IllType $illType)
    {
        $categories = IllCategory::orderBy('name')->get();
        return view('ill-types.edit', compact('illType', 'categories'));
    }

    public function update(Request $request, IllType $illType)
    {
        $validated = $request->validate([
            'ill_category_id' => 'required|exists:ill_categories,id',
            'name' => 'required|string|max:255',
            'price_usd' => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
        ]);

        $illType->update($validated);

        return redirect()->route('ill-types.index')->with('success', 'Ill type updated successfully.');
    }

    public function destroy(IllType $illType)
    {
        $illType->delete();
        return redirect()->route('ill-types.index')->with('success', 'Ill type deleted.');
    }
}
