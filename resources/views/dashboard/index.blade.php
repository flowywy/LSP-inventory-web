@extends('layouts.app')

@section('title', 'Dashboard | Inventaris ATK')

@section('page-header')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="mb-1">Dashboard</h1>
                        <p class="mb-0 opacity-75">Ringkasan statistik inventaris ATK</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ─── STAT CARDS ─────────────────────────────────────── */
    .stat-card {
        background: #fff;
        border-radius: 12px;
        border: 1px solid #f0f0f0;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
        transition: box-shadow .2s, transform .2s;
    }
    .stat-card:hover {
        box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        transform: translateY(-2px);
    }

    .stat-card-body {
        padding: 1.25rem 1.4rem 1.35rem;
    }

    .stat-label {
        font-size: 0.72rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .07em;
        color: #9ca3af;
        margin-bottom: 0.55rem;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        line-height: 1.1;
        color: #374151;
        margin-bottom: 0.3rem;
        letter-spacing: -1px;
    }

    .stat-note {
        font-size: 0.78rem;
        color: #9ca3af;
    }

    /* ─── CARD OVERRIDES ─────────────────────────────────── */
    .card {
        border-radius: 12px;
        border: 1px solid #f0f0f0;
        box-shadow: 0 1px 4px rgba(0,0,0,0.05);
    }

    .card-header {
        background: #fff;
        border-bottom: 1px solid #f3f4f6;
        padding: 1rem 1.25rem 0.85rem;
    }

    .card-title { font-size: 0.95rem; font-weight: 600; color: #111827; }

    /* ─── BADGE ──────────────────────────────────────────── */
    .badge {
        font-size: 0.72rem;
        font-weight: 600;
        padding: 0.3em 0.65em;
        border-radius: 5px;
    }

    /* ─── TABLE ──────────────────────────────────────────── */
    .table thead th {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #6b7280;
        border-bottom: 1px solid #f0f0f0;
        padding: .65rem 1rem;
    }
    .table tbody td {
        padding: .65rem 1rem;
        font-size: 0.865rem;
        vertical-align: middle;
    }
    .table-hover tbody tr:hover { background-color: #fafafa; }

    /* Laporan button override */
    .btn-outline-primary.btn-sm {
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 7px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">

    {{-- ═══════════════════════════════════════════════════════════
         KARTU RINGKASAN — tanpa ikon, hanya angka + label + aksen
         ═══════════════════════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">

        {{-- Total Barang --}}
        <div class="col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-card">
                <div class="stat-card-body">
                    <p class="stat-label">Total Barang</p>
                    <div class="stat-value">{{ number_format($totalProducts) }}</div>
                    <small class="stat-note">Jenis barang terdaftar</small>
                </div>
            </div>
        </div>

        {{-- Total Stock --}}
        <div class="col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="150">
            <div class="stat-card">
                <div class="stat-card-body">
                    <p class="stat-label">Total Stok</p>
                    <div class="stat-value">{{ number_format($totalStock) }}</div>
                    <small class="stat-note">Unit tersedia di gudang</small>
                </div>
            </div>
        </div>

        {{-- Barang Masuk --}}
        <div class="col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-card">
                <div class="stat-card-body">
                    <p class="stat-label">Barang Masuk</p>
                    <div class="stat-value">{{ number_format($totalStockIn) }}</div>
                    <small class="stat-note">Total transaksi masuk</small>
                </div>
            </div>
        </div>

        {{-- Barang Keluar --}}
        <div class="col-sm-6 col-xl-3" data-aos="fade-up" data-aos-delay="250">
            <div class="stat-card">
                <div class="stat-card-body">
                    <p class="stat-label">Barang Keluar</p>
                    <div class="stat-value">{{ number_format($totalStockOut) }}</div>
                    <small class="stat-note">Total transaksi keluar</small>
                </div>
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════════════════════════════════
         GRAFIK + TRANSAKSI TERBARU
         ═══════════════════════════════════════════════════════════ --}}
    <div class="row g-3 mb-3">

        {{-- Grafik Transaksi Bulan Ini --}}
        <div class="col-lg-8" data-aos="fade-up" data-aos-delay="300">
            <div class="card">
                <div class="card-header">
                    <div class="header-title">
                        <h4 class="card-title mb-1">Grafik Transaksi Bulan Ini</h4>
                        <p class="mb-0 text-secondary small">Perbandingan barang masuk dan keluar berdasarkan tanggal</p>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="stockChart" height="120"></canvas>
                    @if ($chartLabels->count() == 0)
                        <div class="text-center text-muted py-4">
                            <p class="mb-0 small">Belum ada transaksi pada bulan ini.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Transaksi Terbaru --}}
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="350">
            <div class="card h-100">
                <div class="card-header">
                    <div class="header-title">
                        <h4 class="card-title mb-1">Transaksi Terbaru</h4>
                        <p class="mb-0 text-secondary small">5 mutasi stok terakhir</p>
                    </div>
                </div>
                <div class="card-body">
                    @forelse($latestTransactions as $transaction)
                        <div class="d-flex justify-content-between align-items-start {{ !$loop->last ? 'border-bottom pb-2 mb-2' : '' }}">
                            <div>
                                <strong class="d-block small">{{ $transaction->product->product_name ?? '-' }}</strong>
                                <small class="text-muted">
                                    {{ $transaction->transaction_date ? $transaction->transaction_date->format('d-m-Y') : '-' }}
                                    &mdash; {{ $transaction->user->username ?? '-' }}
                                </small>
                            </div>
                            <div class="text-end ms-2">
                                @if ($transaction->type === 'masuk')
                                    <span class="badge bg-success">Masuk</span>
                                @else
                                    <span class="badge bg-danger">Keluar</span>
                                @endif
                                <div class="small text-muted mt-1">
                                    {{ number_format($transaction->quantity) }} {{ $transaction->product->unit ?? '' }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4 small">Belum ada transaksi.</div>
                    @endforelse

                    <a href="{{ route('reports.index') }}" class="btn btn-outline-primary btn-sm w-100 mt-3">
                        Lihat Semua Laporan
                    </a>
                </div>
            </div>
        </div>

    </div>

    {{-- ═══════════════════════════════════════════════════════════
         TABEL STOK TERENDAH & TERTINGGI
         ═══════════════════════════════════════════════════════════ --}}
    <div class="row g-3" data-aos="fade-up" data-aos-delay="400">

        {{-- 5 Stok Terendah --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <div class="header-title">
                        <h4 class="card-title mb-1">5 Stok Terendah</h4>
                        <p class="mb-0 text-secondary small">Barang dengan stok kurang dari 10 unit</p>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topMinProducts as $product)
                                    @php
                                        $isEmpty = $product->stock <= 0;
                                        $statusLabel = $isEmpty ? 'Habis' : 'Menipis';
                                        $statusClass = $isEmpty ? 'bg-danger' : 'bg-warning text-dark';
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong class="d-block">{{ $product->product_name }}</strong>
                                            <small class="text-muted">{{ $product->product_code }}</small>
                                        </td>
                                        <td class="small">{{ $product->category->category_name ?? '-' }}</td>
                                        <td>
                                            <strong>{{ number_format($product->stock) }}</strong>
                                            <small class="text-muted"> {{ $product->unit }}</small>
                                        </td>
                                        <td><span class="badge {{ $statusClass }}">{{ $statusLabel }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4 small">
                                            Belum ada data barang.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- 5 Stok Tertinggi --}}
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header">
                    <div class="header-title">
                        <h4 class="card-title mb-1">5 Stok Tertinggi</h4>
                        <p class="mb-0 text-secondary small">Barang dengan stok paling banyak</p>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Barang</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($topMaxProducts as $product)
                                    <tr>
                                        <td>
                                            <strong class="d-block">{{ $product->product_name }}</strong>
                                            <small class="text-muted">{{ $product->product_code }}</small>
                                        </td>
                                        <td class="small">{{ $product->category->category_name ?? '-' }}</td>
                                        <td>
                                            <strong>{{ number_format($product->stock) }}</strong>
                                            <small class="text-muted"> {{ $product->unit }}</small>
                                        </td>
                                        <td><span class="badge bg-success">Tersedia</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4 small">
                                            Belum ada data barang.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var chartLabels = {!! json_encode($chartLabels) !!};
        var chartIn     = {!! json_encode($chartIn) !!};
        var chartOut    = {!! json_encode($chartOut) !!};
        var ctx = document.getElementById('stockChart');

        if (ctx && chartLabels.length > 0) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartLabels,
                    datasets: [
                        {
                            label: 'Barang Masuk',
                            data: chartIn,
                            borderColor: '#f9a8b8',
                            backgroundColor: 'rgba(249,168,184,0.12)',
                            borderWidth: 2.5,
                            pointBackgroundColor: '#f9a8b8',
                            pointRadius: 4,
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Barang Keluar',
                            data: chartOut,
                            borderColor: '#93c5fd',
                            backgroundColor: 'rgba(147,197,253,0.12)',
                            borderWidth: 2.5,
                            pointBackgroundColor: '#93c5fd',
                            pointRadius: 4,
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 20,
                                font: { size: 12 }
                            }
                        },
                        tooltip: {
                            backgroundColor: '#111827',
                            titleFont: { size: 12, weight: '600' },
                            bodyFont: { size: 12 },
                            padding: 10,
                            cornerRadius: 8,
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, font: { size: 11 } },
                            grid: { color: 'rgba(0,0,0,0.04)' }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 11 } }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
