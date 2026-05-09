<?php

namespace App\Http\Controllers;

use App\Models\HarvestBatch;
use App\Models\Vegetable;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class HarvestBatchController extends Controller
{
    // EVERYONE CAN VIEW
    public function index(): View
    {
        $batches = HarvestBatch::with('vegetable')->paginate(10);
        return view('harvest-batches.index', compact('batches'));
    }

    public function show(HarvestBatch $harvestBatch): View
    {
        $harvestBatch->load(['vegetable', 'stockIns']);
        return view('harvest-batches.show', compact('harvestBatch'));
    }

    // ================== OWNER ONLY ==================

    public function create(): View|RedirectResponse
    {
        // Only owner can create
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can create harvest batches.');
        }

        $vegetables = Vegetable::all();
        return view('harvest-batches.create', compact('vegetables'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Only owner can store
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can create harvest batches.');
        }

        $validated = $request->validate([
            'vegetable_id' => 'required|exists:vegetables,id',
            'batch_code' => 'required|unique:harvest_batches',
            'harvest_date' => 'required|date',
            'quality_status' => 'required|in:excellent,good,fair,poor',
        ]);

        HarvestBatch::create($validated);
        return redirect()->route('harvest-batches.index')->with('success', 'Harvest batch created successfully.');
    }

    public function edit(HarvestBatch $harvestBatch): View|RedirectResponse
    {
        // Only owner can edit
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can edit harvest batches.');
        }

        $vegetables = Vegetable::all();
        return view('harvest-batches.edit', compact('harvestBatch', 'vegetables'));
    }

    public function update(Request $request, HarvestBatch $harvestBatch): RedirectResponse
    {
        // Only owner can update
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can edit harvest batches.');
        }

        $validated = $request->validate([
            'vegetable_id' => 'required|exists:vegetables,id',
            'batch_code' => 'required|unique:harvest_batches,batch_code,' . $harvestBatch->id,
            'harvest_date' => 'required|date',
            'quality_status' => 'required|in:excellent,good,fair,poor',
        ]);

        $harvestBatch->update($validated);
        return redirect()->route('harvest-batches.index')->with('success', 'Harvest batch updated successfully.');
    }

    public function destroy(HarvestBatch $harvestBatch): RedirectResponse
    {
        // Only owner can delete
        if (auth()->user()->role !== 'owner') {
            return redirect()->back()->with('error', 'Only owners can delete harvest batches.');
        }

        $harvestBatch->delete();
        return redirect()->route('harvest-batches.index')->with('success', 'Harvest batch deleted successfully.');
    }
}