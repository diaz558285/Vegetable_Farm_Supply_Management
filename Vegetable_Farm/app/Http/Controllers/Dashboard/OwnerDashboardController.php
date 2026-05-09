<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\StockIn;
use App\Models\StockOut;
use App\Models\PriceHistory;
use App\Models\Vegetable;
use App\Models\Customer;
use Illuminate\View\View;

class OwnerDashboardController extends Controller
{
    public function index(): View
    {
        // Only owner can access this dashboard
        if (auth()->user()->role !== 'owner') {
            return redirect()->route('assistant.dashboard');
        }

        $totalVegetables = Vegetable::count();
        $totalCustomers = Customer::count();
        $totalStockIns = StockIn::count();
        $totalStockOuts = StockOut::count();
        
        $lowStockItems = Inventory::where('current_stock', '<', 10)->with('vegetable')->get();
        $recentTransactions = StockIn::latest()->take(5)->with(['vegetable', 'user', 'batch'])->get();
        $recentDeliveries = StockOut::with(['vegetable', 'customer', 'user'])->latest()->take(5)->get();
        $recentPrices = PriceHistory::with(['vegetable', 'user'])->latest('effective_date')->take(5)->get();

        $pendingStockOuts = StockOut::where('status', 'pending')->count();
        $forDeliveryStockOuts = StockOut::where('status', 'for_delivery')->count();
        $deliveredStockOuts = StockOut::where('status', 'delivered')->count();
        $cancelledStockOuts = StockOut::where('status', 'cancelled')->count();

        return view('dashboard.owner', compact(
            'totalVegetables',
            'totalCustomers',
            'totalStockIns',
            'totalStockOuts',
            'lowStockItems',
            'recentTransactions',
            'recentDeliveries',
            'recentPrices',
            'pendingStockOuts',
            'forDeliveryStockOuts',
            'deliveredStockOuts',
            'cancelledStockOuts'
        ));
    }
}