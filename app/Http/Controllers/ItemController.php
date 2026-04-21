<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index()
    {
        // 1. Ambil semua data barang dari database
        $items = Item::all();

        // 2. Kirim ke view. PASTIKAN tulisan 'items' sama dengan variabelnya
        // Folder: resources/views/items/index.blade.php
        return view('items.index', compact('items'));
    }

    // Pastikan fungsi lainnya juga ada agar tidak error saat klik Tambah/Edit
    public function create()
    {
        return view('items.create');
    }

    public function store(Request $request)
    {
        Item::create($request->all());
        return redirect()->route('items.index');
    }
    /**
     * Menampilkan halaman form edit barang.
     */
    public function edit($id)
    {
        // Mengambil data barang berdasarkan ID
        $item = \App\Models\Item::findOrFail($id);

        // Mengarahkan ke file resources/views/items/edit.blade.php
        return view('items.edit', compact('item'));
    }

    // Pastikan model Item di-import di bagian atas

    public function destroy(Item $item)
    {
        try {
            // Cek apakah barang sedang dipinjam (opsional tapi disarankan)
            // Jika ada relasi ke peminjaman, sebaiknya dicek dulu agar tidak error database

            $item->delete();

            return redirect()->route('items.index')
                ->with('success', 'Barang berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('items.index')
                ->with('error', 'Gagal menghapus barang. Mungkin barang ini sedang dalam data transaksi.');
        }
    }
    /**
     * Memproses perubahan data ke database.
     */
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'code'        => 'nullable|string',
            'name'        => 'required|string|max:255',
            'stock'       => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        // Cari barangnya
        $item = \App\Models\Item::findOrFail($id);

        // Update datanya
        $item->update([
            'code'        => $request->code,
            'name'        => $request->name,
            'stock'       => $request->stock,
            'description' => $request->description,
        ]);

        // Kembali ke index dengan pesan sukses
        return redirect()->route('items.index')->with('success', 'Data barang berhasil diperbarui!');
    }
}
