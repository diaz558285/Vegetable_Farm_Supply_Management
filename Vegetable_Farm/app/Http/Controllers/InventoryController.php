<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Vegetable;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class InventoryController extends Controller
{
    // EVERYONE CAN VIEW
    public function index(): View
    {
        $inventories = Inventory::with('vegetable')->paginate(10);
        return view('inventories.index', compact('inventories'));
    }

    public function show(Inventory $inventory): View
    {
        $inventory->load(['vegetable', 'vegetable.stockIns', 'vegetable.stockOuts']);
        return view('inventories.show', compact('inventory'));
    }

    // ================== OWNER ONLY ==================

    public function create(): View|RedirectResponse
    {
        // Only owner can create
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can create inventory records.');
        }

        $vegetables = Vegetable::all();
        return view('inventories.create', compact('vegetables'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Only owner can store
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can create inventory records.');
        }

        $validated = $request->validate([
            'vegetable_id' => 'required|exists:vegetables,id|unique:inventories',
            'current_stock' => 'required|numeric|min:0',
        ]);

        Inventory::create($validated);
        return redirect()->route('inventories.index')->with('success', 'Inventory record created successfully.');
    }

    public function edit(Inventory $inventory): View|RedirectResponse
    {
        // Only owner can edit
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can edit inventory records.');
        }

        $vegetables = Vegetable::all();
        return view('inventories.edit', compact('inventory', 'vegetables'));
    }

    public function update(Request $request, Inventory $inventory): RedirectResponse
    {
        // Only owner can update
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can edit inventory records.');
        }

        $validated = $request->validate([
            'vegetable_id' => 'required|exists:vegetables,id|unique:inventories,vegetable_id,' . $inventory->id,
            'current_stock' => 'required|numeric|min:0',
        ]);

        $inventory->update($validated);
        return redirect()->route('inventories.index')->with('success', 'Inventory record updated successfully.');
    }

    public function destroy(Inventory $inventory): RedirectResponse
    {
        // Only owner can delete
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can delete inventory records.');
        }

        $inventory->delete();
        return redirect()->route('inventories.index')->with('success', 'Inventory record deleted successfully.');
    }
}