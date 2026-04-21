<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index()
    {
        // Mengambil data peminjaman beserta data barangnya (eager loading)
        $borrowings = Borrowing::with('item')->latest()->get();
        return view('borrowings.index', compact('borrowings'));
    }

    // INI YANG MEMBUAT FORM TAMPIL
    public function create()
    {
        $items = Item::where('stock', '>', 0)->get(); // Hanya ambil barang yang ada stoknya
        return view('borrowings.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'borrower_name' => 'required',
            'item_id' => 'required|exists:items,id',
            'amount' => 'required|integer|min:1',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        $item = Item::findOrFail($request->item_id);

        // Cek apakah stok cukup
        if ($item->stock < $request->amount) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        Borrowing::create([
            'borrower_name' => $request->borrower_name,
            'item_id' => $request->item_id,
            'amount' => $request->amount, // Simpan jumlahnya
            'borrow_date' => $request->borrow_date,
            'return_date' => $request->return_date,
            'status' => 'pending',
        ]);

        // Kurangi stok sesuai jumlah pinjam
        $item->decrement('stock', $request->amount);

        return redirect()->route('borrowings.index')->with('success', 'Peminjaman berhasil dicatat!');
    }

    public function returnItem($id)
    {
        $borrowing = Borrowing::findOrFail($id);

        if ($borrowing->status !== 'returned') {
            $borrowing->update(['status' => 'returned']);

            // Kembalikan stok sesuai jumlah yang dipinjam sebelumnya
            $borrowing->item->increment('stock', $borrowing->amount);
        }

        return redirect()->route('borrowings.index')->with('success', 'Barang berhasil dikembalikan!');
    }
}
