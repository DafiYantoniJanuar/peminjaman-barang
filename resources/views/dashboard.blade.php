@extends('layouts.app')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted fw-bold small uppercase">Total Stok Barang</h6>
                <div class="d-flex align-items-center mt-3">
                    <h2 class="fw-black mb-0 text-primary">{{ $totalStok }}</h2>
                    <span class="ms-2 badge bg-primary-subtle text-primary rounded-pill">Unit</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted fw-bold small uppercase">Peminjaman Aktif</h6>
                <div class="d-flex align-items-center mt-3">
                    <h2 class="fw-black mb-0 text-warning">{{ $pinjamAktif }}</h2>
                    <span class="ms-2 badge bg-warning-subtle text-warning rounded-pill">Transaksi</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-muted fw-bold small uppercase">Jenis Barang</h6>
                <div class="d-flex align-items-center mt-3">
                    <h2 class="fw-black mb-0 text-info">{{ $totalKategori }}</h2>
                    <span class="ms-2 badge bg-info-subtle text-info rounded-pill">Item</span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold text-dark">Tren Peminjaman</h6>
            </div>
            <div class="card-body">
                <canvas id="dashboardChart" style="min-height: 250px;"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h6 class="mb-0 fw-bold text-dark">Aktivitas Terbaru</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <tbody class="border-top-0">
                            @forelse($recentActivities as $activity)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold small">{{ $activity->borrower_name }}</div>
                                    <div class="text-muted" style="font-size: 11px;">
                                        {{ $activity->status == 'pending' ? 'Meminjam' : 'Mengembalikan' }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border small">{{ $activity->item->name }}</span>
                                </td>
                                <td class="pe-4 text-end">
                                    <span class="text-muted small" style="font-size: 10px;">{{ $activity->created_at->diffForHumans() }}</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted small">Belum ada aktivitas.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white border-0 text-center py-3">
                <a href="{{ route('borrowings.index') }}" class="text-primary text-decoration-none small fw-bold">Lihat Semua Riwayat →</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('dashboardChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData->pluck('month')) !!},
            datasets: [{
                label: 'Jumlah Pinjam',
                data: {!! json_encode($chartData->pluck('total')) !!},
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.05)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [5, 5] } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endsection