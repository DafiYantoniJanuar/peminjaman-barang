@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8"> 
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <strong class="h5 mb-0">Tambah Barang Baru</strong>
            </div>
            
            <div class="card-body">
                <form action="{{ route('items.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="code" class="form-label fw-bold">Kode Barang</label>
                            <input type="text" class="form-control" id="code" name="code" placeholder="Contoh: BRG-001">
                            <small class="text-muted">Bisa dikosongkan jika belum ada.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label fw-bold">Nama Barang</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Contoh: Laptop Asus" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label fw-bold">Stok Awal</label>
                        <input type="number" class="form-control" id="stock" name="stock" placeholder="Contoh: 10" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label fw-bold">Deskripsi (Opsional)</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Masukkan detail barang..."></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('items.index') }}" class="btn btn-secondary text-white px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection