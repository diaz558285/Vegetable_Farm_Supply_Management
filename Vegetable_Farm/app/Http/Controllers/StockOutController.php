<?php

namespace App\Http\Controllers;

use App\Models\StockOut;
use App\Models\Vegetable;
use App\Models\Customer;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class StockOutController extends Controller
{
    // EVERYONE CAN VIEW
    public function index(): View
    {
        $stockOuts = StockOut::with(['user', 'vegetable', 'customer'])->latest()->paginate(10);
        return view('stock-outs.index', compact('stockOuts'));
    }

    public function show(StockOut $stockOut): View
    {
        $stockOut->load(['user', 'vegetable', 'customer']);
        return view('stock-outs.show', compact('stockOut'));
    }

    // ================== OWNER & ASSISTANT CAN CREATE ==================

    public function create(): View
    {
        $vegetables = Vegetable::all();
        $customers = Customer::all();
        return view('stock-outs.create', compact('vegetables', 'customers'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vegetable_id' => 'required|exists:vegetables,id',
            'quantity' => 'required|numeric|min:0.01',
            'delivery_date' => 'required|date',
            'status' => 'required|in:pending,for_delivery,delivered,cancelled',
        ]);

        $validated['user_id'] = Auth::id();

        $stockOut = StockOut::create($validated);

        // ONLY deduct if already delivered
        if ($validated['status'] === 'delivered') {
            $inventory = Inventory::where('vegetable_id', $validated['vegetable_id'])->first();

            if (!$inventory || $inventory->current_stock < $validated['quantity']) {
                return back()->with('error', 'Insufficient stock available.');
            }

            $inventory->decrement('current_stock', $validated['quantity']);
        }

        return redirect()->route('stock-outs.index')
            ->with('success', 'Stock out recorded successfully.');
        }

    public function edit(StockOut $stockOut): View|RedirectResponse
    {
        // Only owner can edit
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can edit stock out records.');
        }

        $vegetables = Vegetable::all();
        $customers = Customer::all();
        return view('stock-outs.edit', compact('stockOut', 'vegetables', 'customers'));
    }

    public function update(Request $request, StockOut $stockOut): RedirectResponse
    {
        if (auth()->user()->role !== 'owner') {
        return back()->with('error', 'Only owners can edit stock out records.');
        }

        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'vegetable_id' => 'required|exists:vegetables,id',
            'quantity' => 'required|numeric|min:0.01',
            'delivery_date' => 'required|date',
            'status' => 'required|in:pending,for_delivery,delivered,cancelled',
        ]);

        $inventory = Inventory::where('vegetable_id', $stockOut->vegetable_id)->first();

        // CASE 1: previously NOT delivered → now delivered
        if ($stockOut->status !== 'delivered' && $validated['status'] === 'delivered') {
            $newInventory = Inventory::where('vegetable_id', $validated['vegetable_id'])->first();

            if (!$newInventory || $newInventory->current_stock < $validated['quantity']) {
                return back()->with('error', 'Insufficient stock available.');
            }

            $newInventory->decrement('current_stock', $validated['quantity']);
        }

        // CASE 2: previously delivered → changed back (rollback)
        if ($stockOut->status === 'delivered' && $validated['status'] !== 'delivered') {
            if ($inventory) {
                $inventory->increment('current_stock', $stockOut->quantity);
            }
        }
    
        $stockOut->update($validated);

        return redirect()->route('stock-outs.index')
            ->with('success', 'Stock out updated successfully.');
        }

    public function destroy(StockOut $stockOut): RedirectResponse
    {
        if (auth()->user()->role !== 'owner') {
        return redirect()->back()->with('error', 'Only owners can delete stock out records.');
    }

        // Only reverse if it was delivered
        if ($stockOut->status === 'delivered') {
            $inventory = Inventory::where('vegetable_id', $stockOut->vegetable_id)->first();
            if ($inventory) {
                $inventory->increment('current_stock', $stockOut->quantity);
            }
        }

        $stockOut->delete();
        return redirect()->route('stock-outs.index')->with('success', 'Stock out deleted successfully.');
    }
}