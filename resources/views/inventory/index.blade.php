@extends('layouts.app')

@section('page-header')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="mb-1">Persediaan Barang</h1>
                        <p>Catat penerimaan dan pengambilan barang, serta pantau kondisi stok perlengkapan kantor.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">

    {{-- Flash Messages --}}
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Terjadi kesalahan:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- Summary Cards --}}
    <div class="row">
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Jenis ATK</p>
                    <h3 class="mb-0">{{ number_format($totalProducts) }}</h3>
                    <small class="text-muted">Item terdaftar</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Stok Masuk</p>
                    <h3 class="mb-0 text-success">{{ number_format($totalStockIn) }}</h3>
                    <small class="text-muted">Seluruh transaksi masuk</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Total Stok Keluar</p>
                    <h3 class="mb-0 text-danger">{{ number_format($totalStockOut) }}</h3>
                    <small class="text-muted">Seluruh transaksi keluar</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <p class="mb-1 text-secondary">Stok Menipis</p>
                    <h3 class="mb-0 text-warning">{{ number_format($lowStockCount) }}</h3>
                    <small class="text-muted">Barang di bawah minimum</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Tabel Persediaan --}}
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="header-title">
                        <h4 class="card-title mb-1">Persediaan Barang</h4>
                        <p class="mb-0 text-secondary">Kelola Stok dan Persediaan Barang</p>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button"
                                class="btn btn-success btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalBarangMasuk">
                            Restock Barang
                        </button>
                        <button type="button"
                                class="btn btn-danger btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#modalBarangKeluar">
                            Ambil Barang
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatableInventory" class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Tanggal Update</th>
                                    <th>Kode</th>
                                    <th>Nama Barang</th>
                                    <th>Kategori</th>
                                    <th>Jumlah Mutasi</th>
                                    <th>Stok</th>
                                    <th>Minimum</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                @php
                                    $isLow = $product->stock <= $product->min_stock;
                                    $isEmpty = $product->stock <= 0;
                                    if ($isEmpty) {
                                        $statusLabel = 'Tidak Tersedia';
                                        $statusClass = 'bg-danger';
                                    } elseif ($isLow) {
                                        $statusLabel = 'Stok Minimum';
                                        $statusClass = 'bg-warning text-dark';
                                    } else {
                                        $statusLabel = 'Tersedia';
                                        $statusClass = 'bg-success';
                                    }
                                    // Hitung total mutasi (masuk - keluar) untuk produk ini
                                    $totalMasuk = $product->stockTransactions->where('type','masuk')->sum('quantity');
                                    $totalKeluar = $product->stockTransactions->where('type','keluar')->sum('quantity');
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $product->updated_at ? $product->updated_at->format('d-m-Y') : '-' }}</td>
                                    <td>
                                        <span class="badge bg-primary">{{ $product->product_code }}</span>
                                    </td>
                                    <td><strong>{{ $product->product_name }}</strong></td>
                                    <td>{{ $product->category->category_name ?? '-' }}</td>
                                    <td>
                                        @if($totalMasuk > 0)
                                            <span class="badge bg-success me-1">+{{ $totalMasuk }}</span>
                                        @endif
                                        @if($totalKeluar > 0)
                                            <span class="badge bg-danger">-{{ $totalKeluar }}</span>
                                        @endif
                                        @if($totalMasuk == 0 && $totalKeluar == 0)
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ number_format($product->stock) }}</strong>
                                        <small class="text-muted">{{ $product->unit }}</small>
                                    </td>
                                    <td>{{ number_format($product->min_stock) }}</td>
                                    <td>
                                        <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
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

{{-- Modal Barang Masuk --}}
<div class="modal fade" id="modalBarangMasuk" tabindex="-1" aria-labelledby="modalBarangMasukLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('inventory.transaction.store') }}" method="POST" id="formBarangMasuk">
                @csrf
                <input type="hidden" name="type" value="masuk">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalBarangMasukLabel">Form Barang Masuk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="transaction_date" id="tanggal_masuk" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Barang <span class="text-danger">*</span></label>
                            <select name="product_id" id="product_masuk" class="form-select" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->product_id }}"
                                            data-unit="{{ e($product->unit) }}"
                                            data-stock="{{ $product->stock }}">
                                        [{{ $product->product_code }}] {{ $product->product_name }} | Stok: {{ $product->stock }} {{ $product->unit }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah Masuk <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" id="quantity_masuk" class="form-control" min="1" placeholder="Contoh: 50" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" id="unit_masuk" class="form-control" placeholder="Satuan barang" readonly>
                            <small class="text-muted" id="stok_masuk_info">Pilih barang untuk melihat stok saat ini.</small>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Contoh: Restock dari PT Sinar Abadi"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan Barang Masuk</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Barang Keluar --}}
<div class="modal fade" id="modalBarangKeluar" tabindex="-1" aria-labelledby="modalBarangKeluarLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('inventory.transaction.store') }}" method="POST" id="formBarangKeluar">
                @csrf
                <input type="hidden" name="type" value="keluar">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalBarangKeluarLabel">Form Barang Keluar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="transaction_date" id="tanggal_keluar" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Barang <span class="text-danger">*</span></label>
                            <select name="product_id" id="product_keluar" class="form-select" required>
                                <option value="">-- Pilih Barang --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->product_id }}"
                                            data-unit="{{ e($product->unit) }}"
                                            data-stock="{{ $product->stock }}"
                                            {{ $product->stock <= 0 ? 'disabled' : '' }}>
                                        [{{ $product->product_code }}] {{ $product->product_name }} | Stok: {{ $product->stock }} {{ $product->unit }}{{ $product->stock <= 0 ? ' (Habis)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jumlah Keluar <span class="text-danger">*</span></label>
                            <input type="number" name="quantity" id="quantity_keluar" class="form-control" min="1" placeholder="Contoh: 10" required>
                            <small class="text-muted" id="stok_keluar_info">Pilih barang untuk melihat stok tersedia.</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Satuan</label>
                            <input type="text" id="unit_keluar" class="form-control" placeholder="Satuan barang" readonly>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Contoh: Pengambilan untuk keperluan kantor"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Simpan Barang Keluar</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Barang Masuk - update satuan & info stok
    $('#product_masuk').on('change', function() {
        const selected = $(this).find(':selected');
        const unit  = selected.data('unit') || '';
        const stock = selected.data('stock') ?? '';
        $('#unit_masuk').val(unit);
        if ($(this).val()) {
            $('#stok_masuk_info').text('Stok saat ini: ' + stock + ' ' + unit);
        } else {
            $('#stok_masuk_info').text('Pilih barang untuk melihat stok saat ini.');
        }
    });

    // Barang Keluar - update satuan, max quantity & info stok
    $('#product_keluar').on('change', function() {
        const selected = $(this).find(':selected');
        const unit  = selected.data('unit') || '';
        const stock = parseInt(selected.data('stock')) || 0;
        $('#unit_keluar').val(unit);
        if ($(this).val()) {
            $('#quantity_keluar').attr('max', stock);
            $('#stok_keluar_info').text('Maksimal keluar: ' + stock + ' ' + unit);
        } else {
            $('#quantity_keluar').removeAttr('max');
            $('#stok_keluar_info').text('Pilih barang untuk melihat stok tersedia.');
        }
    });

    // Validasi client-side barang keluar tidak melebihi stok
    $('#formBarangKeluar').on('submit', function(e) {
        const selected = $('#product_keluar').find(':selected');
        const stock    = parseInt(selected.data('stock')) || 0;
        const qty      = parseInt($('#quantity_keluar').val()) || 0;
        if (qty > stock) {
            e.preventDefault();
            alert('Jumlah barang keluar (' + qty + ') tidak boleh melebihi stok tersedia (' + stock + ').');
            return false;
        }
    });

    // Reset modal saat ditutup
    $('#modalBarangMasuk').on('hidden.bs.modal', function() {
        $('#formBarangMasuk')[0].reset();
        $('#unit_masuk').val('');
        $('#stok_masuk_info').text('Pilih barang untuk melihat stok saat ini.');
    });
    $('#modalBarangKeluar').on('hidden.bs.modal', function() {
        $('#formBarangKeluar')[0].reset();
        $('#unit_keluar').val('');
        $('#quantity_keluar').removeAttr('max');
        $('#stok_keluar_info').text('Pilih barang untuk melihat stok tersedia.');
    });
});
</script>
@endpush
@endsection
