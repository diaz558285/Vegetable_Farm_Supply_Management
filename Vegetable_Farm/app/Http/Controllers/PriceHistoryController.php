<?php

namespace App\Http\Controllers;

use App\Models\PriceHistory;
use App\Models\Vegetable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PriceHistoryController extends Controller
{
    // EVERYONE CAN VIEW
    public function index(): View
    {
        $priceHistories = PriceHistory::with(['vegetable', 'user'])->latest('effective_date')->paginate(10);
        return view('price-histories.index', compact('priceHistories'));
    }

    public function show(PriceHistory $priceHistory): View
    {
        $priceHistory->load(['vegetable', 'user']);
        return view('price-histories.show', compact('priceHistory'));
    }

    // ================== OWNER ONLY ==================

    public function create(): View|RedirectResponse
    {
        // Only owner can create
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can record prices.');
        }

        $vegetables = Vegetable::all();
        return view('price-histories.create', compact('vegetables'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Only owner can store
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can record prices.');
        }

        $validated = $request->validate([
            'vegetable_id' => 'required|exists:vegetables,id',
            'price_per_unit' => 'required|numeric|min:0',
            'effective_date' => 'required|date',
        ]);

        // Set user who recorded price
        $validated['user_id'] = Auth::id();

        PriceHistory::create($validated);
        return redirect()->route('price-histories.index')->with('success', 'Price recorded successfully.');
    }

    public function edit(PriceHistory $priceHistory): View|RedirectResponse
    {
        // Only owner can edit
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can edit prices.');
        }

        $vegetables = Vegetable::all();
        return view('price-histories.edit', compact('priceHistory', 'vegetables'));
    }

    public function update(Request $request, PriceHistory $priceHistory): RedirectResponse
    {
        // Only owner can update
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can edit prices.');
        }

        $validated = $request->validate([
            'vegetable_id' => 'required|exists:vegetables,id',
            'price_per_unit' => 'required|numeric|min:0',
            'effective_date' => 'required|date',
        ]);

        $priceHistory->update($validated);
        return redirect()->route('price-histories.index')->with('success', 'Price updated successfully.');
    }

    public function destroy(PriceHistory $priceHistory): RedirectResponse
    {
        // Only owner can delete
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can delete prices.');
        }

        $priceHistory->delete();
        return redirect()->route('price-histories.index')->with('success', 'Price deleted successfully.');
    }
}