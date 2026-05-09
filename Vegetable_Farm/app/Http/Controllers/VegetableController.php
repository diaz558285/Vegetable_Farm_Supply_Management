<?php

namespace App\Http\Controllers;

use App\Models\Vegetable;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class VegetableController extends Controller
{
    // EVERYONE CAN VIEW
    public function index(): View
    {
        $vegetables = Vegetable::with('inventory')->paginate(10);
        return view('vegetables.index', compact('vegetables'));
    }

    public function show(Vegetable $vegetable): View
    {
        $vegetable->load(['inventory', 'stockIns', 'stockOuts', 'priceHistories']);
        return view('vegetables.show', compact('vegetable'));
    }

    // ================== OWNER ONLY ==================

    public function create(): View|RedirectResponse
    {
        // Only owner can create
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can create vegetables.');
        }
        return view('vegetables.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // Only owner can store
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can create vegetables.');
        }

        $validated = $request->validate([
            'vegetable_code' => 'required|unique:vegetables',
            'vegetable_name' => 'required|string|max:255',
            'unit' => 'required|in:kg,bundle,pcs',
            'description' => 'nullable|string',
        ]);

        $vegetable = Vegetable::create($validated);
        
        // Auto-create inventory record
        Inventory::create([
            'vegetable_id' => $vegetable->id,
            'current_stock' => 0,
        ]);

        return redirect()->route('vegetables.index')->with('success', 'Vegetable created successfully.');
    }

    public function edit(Vegetable $vegetable): View|RedirectResponse
    {
        // Only owner can edit
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can edit vegetables.');
        }
        return view('vegetables.edit', compact('vegetable'));
    }

    public function update(Request $request, Vegetable $vegetable): RedirectResponse
    {
        // Only owner can update
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can edit vegetables.');
        }

        $validated = $request->validate([
            'vegetable_code' => 'required|unique:vegetables,vegetable_code,' . $vegetable->id,
            'vegetable_name' => 'required|string|max:255',
            'unit' => 'required|in:kg,bundle,pcs',
            'description' => 'nullable|string',
        ]);

        $vegetable->update($validated);
        return redirect()->route('vegetables.index')->with('success', 'Vegetable updated successfully.');
    }

    public function destroy(Vegetable $vegetable): RedirectResponse
    {
        // Only owner can delete
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can delete vegetables.');
        }

        $vegetable->delete();
        return redirect()->route('vegetables.index')->with('success', 'Vegetable deleted successfully.');
    }
}