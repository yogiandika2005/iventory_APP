<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\ItemController;
use App\Http\Controllers\Web\TransactionController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('dashboard', function () {
        $totalItems = \App\Models\Item::count();
        $activeLoans = \App\Models\Transaction::where('status', 'dipinjam')->count();
        $totalStock = \App\Models\Item::sum('stok');
        $recentTransactions = \App\Models\Transaction::with(['user', 'item'])->latest()->take(5)->get();
        
        return view('dashboard', compact('totalItems', 'activeLoans', 'totalStock', 'recentTransactions'));
    })->name('dashboard');

    // Items
    Route::resource('items', ItemController::class);

    // Transactions
    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::post('transactions/{transaction}/return', [TransactionController::class, 'returnBook'])->name('transactions.return');
});
