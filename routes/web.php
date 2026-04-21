<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\BorrowingController;
use Illuminate\Support\Facades\Route;
use App\Models\Item;
use App\Models\Borrowing;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1. Halaman Utama: Langsung arahkan ke Login
Route::get('/', function () {
    return redirect()->route('login');
});

// 2. Route Dashboard: Menghitung data statistik untuk ditampilkan di dashboard

Route::get('/dashboard', function () {
    // 1. Ambil Total Stok
    $totalStok = Item::sum('stock') ?? 0;

    // 2. Ambil Peminjaman Aktif
    $pinjamAktif = Borrowing::where('status', 'pending')->count() ?? 0;

    // 3. TAMBAHKAN INI: Hitung Total Kategori (Asumsi kolomnya bernama 'category')
    $totalKategori = Item::count() ?? 0;
    // Catatan: Jika kolom di tabel barang bukan 'category', ganti nama kolomnya.

    // 4. Ambil Aktivitas Terbaru
    $recentActivities = Borrowing::with('item')->latest()->take(5)->get();

    // 5. Data Grafik
    $chartData = Borrowing::select(
        DB::raw('COUNT(*) as total'),
        DB::raw("DATE_FORMAT(borrow_date, '%M') as month")
    )
    ->groupBy('month')
    ->orderBy('borrow_date', 'asc')
    ->get();

    // 6. Pastikan $totalKategori dimasukkan ke compact()
    return view('dashboard', compact(
        'totalStok', 
        'pinjamAktif', 
        'totalKategori', 
        'recentActivities', 
        'chartData'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

// 3. Group Route Auth: Hanya bisa diakses jika sudah login
Route::middleware('auth')->group(function () {
    
    // --- Manajemen Profile (Bawaan Breeze) ---
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // --- Fitur Data Barang ---
    // Mencakup: index, create, store, show, edit, update, destroy
    Route::resource('items', ItemController::class);

    // --- Fitur Peminjaman Barang ---
    // Route resource standar
    Route::resource('borrowings', BorrowingController::class);
    
    // Route Tambahan: Khusus untuk proses pengembalian barang
    // Menggunakan method PUT karena kita memperbarui status data yang sudah ada
    Route::put('/borrowings/{id}/return', [BorrowingController::class, 'returnItem'])->name('borrowings.return');
});

// 4. Memuat Route Autentikasi (login.php, register.php, dll dari Breeze)
require __DIR__.'/auth.php';