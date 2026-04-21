@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Edit Barang: {{ $item->name }}</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('items.update', $item->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Kode Barang</label>
                    <input type="text" name="code" class="form-control" value="{{ $item->code }}" placeholder="Contoh: BRG-001">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Nama Barang</label>
                    <input type="text" name="name" class="form-control" value="{{ $item->name }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Jumlah Stok</label>
                <input type="number" name="stock" class="form-control" value="{{ $item->stock }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Deskripsi</label>
                <textarea name="description" class="form-control" rows="3">{{ $item->description }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                <a href="{{ route('items.index') }}" class="btn btn-secondary text-white px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection