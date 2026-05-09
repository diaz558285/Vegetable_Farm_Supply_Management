<?php

use App\Http\Controllers\Dashboard\{OwnerDashboardController, AssistantDashboardController};
use App\Http\Controllers\{
    VegetableController,
    CustomerController,
    HarvestBatchController,
    InventoryController,
    StockInController,
    StockOutController,
    PriceHistoryController,
    ProfileController,
    UserController
};
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard Routes
    Route::get('/owner/dashboard', [OwnerDashboardController::class, 'index'])->name('owner.dashboard');
    Route::get('/assistant/dashboard', [AssistantDashboardController::class, 'index'])->name('assistant.dashboard');

    // Vegetables Management (Owner Only)
    Route::resource('vegetables', VegetableController::class);

    // Customers Management (Owner Only)
    Route::resource('customers', CustomerController::class);

    // Harvest Batches Management (Owner Only)
    Route::resource('harvest-batches', HarvestBatchController::class);

    // Inventory Management (Owner Only)
    Route::resource('inventories', InventoryController::class);

    // Stock In Management (Both can create, only owner can edit/delete)
    Route::resource('stock-ins', StockInController::class);

    // Stock Out Management (Both can create, only owner can edit/delete)
    Route::resource('stock-outs', StockOutController::class);

    // Price History Management (Owner Only)
    Route::resource('price-histories', PriceHistoryController::class);

    // Manage Users (Owner Only)
    Route::resource('users', UserController::class);
    Route::put('/users/{user}/promote', [UserController::class, 'promote'])
    ->name('users.promote')
    ->middleware('auth');
    
});

require __DIR__.'/auth.php';