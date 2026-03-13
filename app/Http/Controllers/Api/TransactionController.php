<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Item;
use App\Http\Requests\BorrowItemRequest;
use App\Http\Requests\ReturnItemRequest;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['user', 'item'])->get();
        return response()->json([
            'success' => true,
            'message' => 'List Data Transactions',
            'data' => $transactions
        ]);
    }

    public function borrow(BorrowItemRequest $request)
    {
        $item = Item::find($request->item_id);

        if ($item->stok <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Stok barang habis',
            ], 400);
        }

        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'item_id' => $item->id,
            'tanggal_pinjam' => $request->borrow_date ?? now(),
            'status' => 'dipinjam',
        ]);

        // Kurangi stok
        $item->decrement('stok');

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman Berhasil',
            'data' => $transaction
        ], 201);
    }

    public function returnBook(ReturnItemRequest $request, $id)
    {
        $transaction = Transaction::find($id);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi tidak ditemukan',
            ], 404);
        }

        if ($transaction->status === 'dikembalikan') {
            return response()->json([
                'success' => false,
                'message' => 'Barang sudah dikembalikan sebelumnya',
            ], 400);
        }

        $transaction->update([
            'tanggal_kembali' => now(),
            'status' => 'dikembalikan',
        ]);

        // Tambah stok kembali
        $transaction->item->increment('stok');

        return response()->json([
            'success' => true,
            'message' => 'Pengembalian Berhasil',
            'data' => $transaction
        ]);
    }
}
