<?php

namespace App\Http\Controllers;

use App\Models\StockIn;
use App\Models\Vegetable;
use App\Models\HarvestBatch;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class StockInController extends Controller
{
    // EVERYONE CAN VIEW
    public function index(): View
    {
        $stockIns = StockIn::with(['user', 'vegetable', 'batch'])->latest()->paginate(10);
        return view('stock-ins.index', compact('stockIns'));
    }

    public function show(StockIn $stockIn): View
    {
        $stockIn->load(['user', 'vegetable', 'batch']);
        return view('stock-ins.show', compact('stockIn'));
    }

    // ================== OWNER & ASSISTANT CAN CREATE ==================

    public function create(): View
    {
        $vegetables = Vegetable::all();
        $batches = HarvestBatch::all();
        return view('stock-ins.create', compact('vegetables', 'batches'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'vegetable_id' => 'required|exists:vegetables,id',
            'batch_id' => 'required|exists:harvest_batches,id',
            'quantity' => 'required|numeric|min:0.01',
        ]);

        // Automatically set date and user
        $validated['date_recorded'] = now()->toDateString();
        $validated['user_id'] = Auth::id();

        // Create stock in record
        $stockIn = StockIn::create($validated);

        // Auto-update inventory
        $inventory = Inventory::where('vegetable_id', $validated['vegetable_id'])->first();
        if ($inventory) {
            $inventory->increment('current_stock', $validated['quantity']);
        }

        return redirect()->route('stock-ins.index')->with('success', 'Stock in recorded successfully.');
    }

    // ================== OWNER ONLY ==================

    public function edit(StockIn $stockIn): View|RedirectResponse
    {
        // Only owner can edit
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can edit stock in records.');
        }

        $vegetables = Vegetable::all();
        $batches = HarvestBatch::all();
        return view('stock-ins.edit', compact('stockIn', 'vegetables', 'batches'));
    }

    public function update(Request $request, StockIn $stockIn): RedirectResponse
    {
        // Only owner can update
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can edit stock in records.');
        }

        $validated = $request->validate([
            'vegetable_id' => 'required|exists:vegetables,id',
            'batch_id' => 'required|exists:harvest_batches,id',
            'quantity' => 'required|numeric|min:0.01',
            'date_recorded' => 'required|date',
        ]);

        // Reverse old inventory update
        $oldQuantity = $stockIn->quantity;
        $oldVegetableId = $stockIn->vegetable_id;
        $inventory = Inventory::where('vegetable_id', $oldVegetableId)->first();
        if ($inventory) {
            $inventory->decrement('current_stock', $oldQuantity);
        }

        // Update stock in
        $stockIn->update($validated);

        // Apply new inventory update
        $newInventory = Inventory::where('vegetable_id', $validated['vegetable_id'])->first();
        if ($newInventory) {
            $newInventory->increment('current_stock', $validated['quantity']);
        }

        return redirect()->route('stock-ins.index')->with('success', 'Stock in updated successfully.');
    }

    public function destroy(StockIn $stockIn): RedirectResponse
    {
        // Only owner can delete
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can delete stock in records.');
        }

        // Reverse inventory update
        $inventory = Inventory::where('vegetable_id', $stockIn->vegetable_id)->first();
        if ($inventory) {
            $inventory->decrement('current_stock', $stockIn->quantity);
        }

        $stockIn->delete();
        return redirect()->route('stock-ins.index')->with('success', 'Stock in deleted successfully.');
    }
}