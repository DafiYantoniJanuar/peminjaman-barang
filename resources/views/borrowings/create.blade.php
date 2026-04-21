@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <strong class="h5 mb-0">Catat Peminjaman Baru</strong>
    </div>
    <div class="card-body">
        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('borrowings.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-bold">Nama Peminjam</label>
                <input type="text" name="borrower_name" class="form-control" placeholder="Nama lengkap siswa/pegawai" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Pilih Barang</label>
                <select name="item_id" id="item_id" class="form-select" required onchange="updateMaxStock()">
                    <option value="" disabled selected>-- Pilih Barang --</option>
                    @foreach($items as $item)
                    <option value="{{ $item->id }}" data-stock="{{ $item->stock }}">
                        {{ $item->name }} (Tersedia: {{ $item->stock }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah Pinjam</label>
                <input type="number" name="amount" id="amount" class="form-control" min="1" value="1" required>
                <small class="text-muted" id="stock_info"></small>
            </div>

            <script>
                function updateMaxStock() {
                    const select = document.getElementById('item_id');
                    const amountInput = document.getElementById('amount');
                    const info = document.getElementById('stock_info');

                    // Ambil data stok dari atribut data-stock di option yang dipilih
                    const selectedOption = select.options[select.selectedIndex];
                    const maxStock = selectedOption.getAttribute('data-stock');

                    amountInput.max = maxStock;
                    info.innerText = "Maksimal peminjaman: " + maxStock;
                }
            </script>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Tanggal Pinjam</label>
                    <input type="date" name="borrow_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Rencana Kembali</label>
                    <input type="date" name="return_date" class="form-control" required>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('borrowings.index') }}" class="btn btn-secondary text-white px-4">Batal</a>
                <button type="submit" class="btn btn-success px-4 text-white">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>
@endsection