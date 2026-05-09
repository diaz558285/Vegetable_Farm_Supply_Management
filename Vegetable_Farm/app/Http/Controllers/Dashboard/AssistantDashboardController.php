<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\View\View;

class AssistantDashboardController extends Controller
{
    public function index(): View
    {
        // Only assistant can access
        if (auth()->user()->role !== 'assistant') {
            return redirect()->route('owner.dashboard');
        }

        $todayStockIns = StockIn::whereDate('date_recorded', today())->count();
        $todayStockOuts = StockOut::whereDate('delivery_date', today())->count();
        $totalInventory = Inventory::sum('current_stock');
        $recentTransactions = StockIn::latest()->take(5)->with(['vegetable', 'user'])->get();

        return view('dashboard.assistant', compact(
            'todayStockIns',
            'todayStockOuts',
            'totalInventory',
            'recentTransactions'
        ));
    }
}