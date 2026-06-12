@extends('layouts.app')

@section('page-header')
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css" />
<style>
    .dt-buttons .dt-button {
        border: 1px solid #dee2e6 !important;
        border-radius: 8px !important;
        padding: 0.4rem 0.9rem !important;
        margin-left: 0.35rem !important;
        background: #fff !important;
        color: #374151 !important;
        font-size: 0.85rem !important;
        font-weight: 500 !important;
    }
    .dt-buttons .dt-button:hover {
        background: #f3f4f6 !important;
        border-color: #d1d5db !important;
    }
</style>

<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="mb-1">Laporan Persediaan</h1>
                        <p>Lihat dan ekspor riwayat transaksi persediaan barang berdasarkan periode yang dipilih.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
    {{-- Filter --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="card" data-aos="fade-up" data-aos-delay="400">
                <div class="card-header">
                    <div class="header-title">
                        <h4 class="card-title mb-1">Filter Laporan</h4>
                        <p class="mb-0 text-secondary">Pilih jenis transaksi dan rentang tanggal untuk menampilkan laporan.</p>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('reports.index') }}" method="GET">
                        <div class="row align-items-end">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Jenis Transaksi</label>
                                <select name="type" class="form-select">
                                    <option value="">Semua Transaksi</option>
                                    <option value="masuk" {{ request('type') == 'masuk' ? 'selected' : '' }}>Barang Masuk</option>
                                    <option value="keluar" {{ request('type') == 'keluar' ? 'selected' : '' }}>Barang Keluar</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tanggal Awal</label>
                                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tanggal Akhir</label>
                                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                    <a href="{{ route('reports.index') }}" class="btn btn-secondary">Reset</a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Summary --}}
    <div class="row">
        <div class="col-md-4">
            <div class="card" data-aos="fade-up" data-aos-delay="450">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Transaksi</p>
                    <h3 class="mb-0">{{ number_format($totalTransactions) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" data-aos="fade-up" data-aos-delay="500">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Barang Masuk</p>
                    <h3 class="mb-0 text-success">{{ number_format($totalIn) }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card" data-aos="fade-up" data-aos-delay="550">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Barang Keluar</p>
                    <h3 class="mb-0 text-danger">{{ number_format($totalOut) }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Laporan --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="card" data-aos="fade-up" data-aos-delay="650">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="header-title">
                        <h4 class="card-title mb-1">Data Laporan Transaksi</h4>
                        <p class="mb-0 text-secondary">Daftar transaksi persediaan sesuai filter yang dipilih.</p>
                    </div>
                </div>
                <div class="card-body">
                    @if (request('type') || request('start_date') || request('end_date'))
                        <div class="alert alert-light border">
                            <strong>Filter aktif:</strong>
                            Jenis: 
                            <strong>
                                @if (request('type') == 'masuk')
                                    Barang Masuk
                                @elseif (request('type') == 'keluar')
                                    Barang Keluar
                                @else
                                    Semua Transaksi
                                @endif
                            </strong>,
                            Tanggal: 
                            <strong>
                                {{ request('start_date') ?: 'Awal' }} s/d {{ request('end_date') ?: 'Akhir' }}
                            </strong>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table id="laporanTable" class="table table-striped table-hover word-wrap">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Tanggal</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Jenis</th>
                                    <th>Jumlah</th>
                                    <th>Petugas</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($transactions as $transaction)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $transaction->transaction_date ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d-m-Y') : '-' }}</td>
                                        <td>
                                            <span class="badge bg-primary">
                                                {{ $transaction->product->product_code ?? '-' }}
                                            </span>
                                        </td>
                                        <td><strong>{{ $transaction->product->product_name ?? '-' }}</strong></td>
                                        <td>{{ $transaction->product->category->category_name ?? '-' }}</td>
                                        <td>
                                            @if ($transaction->type === 'masuk')
                                                <span class="badge bg-success">Barang Masuk</span>
                                            @else
                                                <span class="badge bg-danger">Barang Keluar</span>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ number_format($transaction->quantity) }}</strong>
                                            <small class="text-muted">{{ $transaction->product->unit ?? '' }}</small>
                                        </td>
                                        <td>{{ $transaction->user->username ?? '-' }}</td>
                                        <td>
                                            @if ($transaction->notes)
                                                {{ Str::limit($transaction->notes, 60) }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (window.jQuery && $.fn.DataTable) {
            $('#laporanTable').DataTable({
                pageLength: 25,
                lengthMenu: [
                    [25, 50, 100, -1],
                    [25, 50, 100, 'ALL']
                ],
                dom: '<"row align-items-center mb-3"<"col-md-6"l><"col-md-6"f>>rt<"row align-items-center mt-3"<"col-md-6"i><"col-md-6"p>><"row mt-3"<"col-12 text-end"B>>',
                buttons: [
                    {
                        extend: 'excelHtml5',
                        text: 'Export Excel',
                        title: 'Laporan Keluar Masuk Barang'
                    },
                    {
                        extend: 'pdfHtml5',
                        text: 'Export PDF',
                        title: 'Laporan Keluar Masuk Barang',
                        orientation: 'landscape',
                        pageSize: 'A4'
                    },
                    {
                        extend: 'print',
                        text: 'Print',
                        title: 'Laporan Keluar Masuk Barang'
                    }
                ]
            });
        }
    });
</script>
@endpush