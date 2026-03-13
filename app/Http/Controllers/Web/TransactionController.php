<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'item'])->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    public function create()
    {
        $items = Item::where('stok', '>', 0)->get();
        return view('transactions.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'borrow_date' => 'required|date',
        ]);

        $item = Item::find($request->item_id);

        if ($item->stok <= 0) {
            return back()->withErrors(['item_id' => 'Stock is empty.']);
        }

        Transaction::create([
            'user_id' => Auth::id(),
            'item_id' => $item->id,
            'tanggal_pinjam' => $request->borrow_date,
            'status' => 'dipinjam',
        ]);

        $item->decrement('stok');

        return redirect()->route('transactions.index')->with('success', 'Item borrowed successfully.');
    }

    public function returnBook(Transaction $transaction)
    {
        if ($transaction->status === 'dikembalikan') {
            return back()->withErrors(['error' => 'Item already returned.']);
        }

        $transaction->update([
            'tanggal_kembali' => now(),
            'status' => 'dikembalikan',
        ]);

        $transaction->item->increment('stok');

        return redirect()->route('transactions.index')->with('success', 'Item returned successfully.');
    }
}
