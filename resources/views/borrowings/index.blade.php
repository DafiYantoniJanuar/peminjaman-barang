@extends('layouts.app')

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <div class="d-flex align-items-center">
                <i class="cil-check-circle me-2"></i>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 fw-bold text-primary">Data Peminjaman Barang</h5>
            <a href="{{ route('borrowings.create') }}" class="btn btn-primary btn-sm px-3 shadow-sm">
                <i class="cil-plus"></i> Catat Peminjaman
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Peminjam</th>
                            <th>Barang</th>
                            <th class="text-center">Jumlah</th> <th>Tgl Pinjam</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($borrowings as $borrow)
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold">{{ $borrow->borrower_name }}</div>
                            </td>
                            <td>
                                <span class="text-primary fw-semibold">{{ $borrow->item->name ?? 'Barang Dihapus' }}</span>
                                <div class="small text-muted">{{ $borrow->item->code ?? '-' }}</div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info-subtle text-info border border-info-subtle px-3 py-2">
                                    {{ $borrow->amount }} unit
                                </span>
                            </td>
                            <td>
                                <div class="small fw-bold text-dark">{{ \Carbon\Carbon::parse($borrow->borrow_date)->format('d M Y') }}</div>
                                <div class="text-muted" style="font-size: 11px;">Hingga: {{ \Carbon\Carbon::parse($borrow->return_date)->format('d M Y') }}</div>
                            </td>
                            <td class="text-center">
                                @if($borrow->status == 'returned')
                                    <span class="badge bg-success-subtle text-success px-3 py-2 border border-success-subtle">Dikembalikan</span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning px-3 py-2 border border-warning-subtle">Dipinjam</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    @if($borrow->status !== 'returned')
                                        <form action="{{ route('borrowings.return', $borrow->id) }}" method="POST" onsubmit="return confirm('Konfirmasi pengembalian barang ini?')">
                                            @csrf
                                            @method('PUT') 
                                            <button type="submit" class="btn btn-sm btn-success text-white px-3 shadow-sm">
                                                Kembalikan
                                            </button>
                                        </form>
                                    @else
                                        <div class="text-success small fw-bold">
                                            <i class="cil-check"></i> Selesai
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="cil-info d-block mb-2" style="font-size: 2rem;"></i>
                                Belum ada data peminjaman barang.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection