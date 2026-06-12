@extends('layouts.app')

@section('page-header')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="mb-1">Kategori Barang</h1>
                        <p>Kelola pengelompokan barang seperti Alat Tulis, Media Cetak, Pengarsipan, dan Tinta &amp; Printer.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
        
             
    </div>
</div>
@endsection

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">

            {{-- Flash Messages / Notifikasi --}}
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <span><b>Berhasil!</b> {{ session('success') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <span><b>Error!</b> {{ session('error') }}</span>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <span><b>Terjadi kesalahan:</b></span>
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- Main Card --}}
            <div class="card" data-aos="fade-up" data-aos-delay="100">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <div class="header-title">
                        <h4 class="card-title mb-1">Master Data Kategori Barang</h4>
                        <p class="mb-0 text-secondary">
                            Kelola pengelompokan barang seperti Alat Tulis, Media Cetak, Pengarsipan, Tinta & Printer, dan kategori lainnya.
                        </p>
                    </div>
                    <div>
                        <button type="button" class="btn btn-primary btn-sm d-flex align-items-center gap-1 btn-create-kategori">
                            <svg width="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            Tambah Kategori
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 7%">No</th>
                                    <th>Nama Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Tanggal Dibuat</th>
                                    <th class="text-center" style="width: 20%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($categories as $category)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td><strong>{{ $category->category_name }}</strong></td>
                                        <td>
                                            @if ($category->category_desc)
                                                {{ $category->category_desc }}
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            {{ $category->created_at ? $category->created_at->format('d-m-Y H:i') : '-' }}
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                {{-- Tombol Detail --}}
                                                <button type="button" 
                                                        class="btn btn-info btn-sm text-white btn-detail-kategori"
                                                        data-id="{{ $category->category_id }}"
                                                        data-name="{{ $category->category_name }}"
                                                        data-description="{{ $category->category_desc }}"
                                                        data-products-count="{{ $category->products ? $category->products->count() : 0 }}"
                                                        data-created-at="{{ $category->created_at ? $category->created_at->format('d-m-Y H:i') : '-' }}"
                                                        data-updated-at="{{ $category->updated_at ? $category->updated_at->format('d-m-Y H:i') : '-' }}">
                                                    Detail
                                                </button>

                                                {{-- Tombol Edit --}}
                                                <button type="button" 
                                                        class="btn btn-warning btn-sm text-white btn-edit-kategori"
                                                        data-id="{{ $category->category_id }}"
                                                        data-name="{{ $category->category_name }}"
                                                        data-description="{{ $category->category_desc }}">
                                                    Edit
                                                </button>

                                                {{-- Form Hapus --}}
                                                <form action="{{ route('master-data.kategori-barang.destroy', $category->category_id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">
                                            Belum ada data kategori barang.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> {{-- Akhir Main Card --}}

        </div>
    </div>
</div>

{{-- Modal Form & Detail Kategori --}}
<div class="modal fade" id="modalKategori" tabindex="-1" aria-labelledby="modalKategoriLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <form id="formKategori" method="POST">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="" disabled>
                
                <div class="modal-header">
                    <h5 class="modal-title" id="modalKategoriLabel">
                        Form Kategori Barang
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                
                <div class="modal-body">
                    {{-- Bagian Detail Info --}}
                    <div id="detailKategoriInfo" class="alert alert-info d-none mb-4">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <small class="text-muted d-block">Total Produk</small>
                                <strong id="detailProductsCount">0 Produk</strong>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Tanggal Dibuat</small>
                                <strong id="detailCreatedAt">-</strong>
                            </div>
                            <div class="col-md-4">
                                <small class="text-muted d-block">Terakhir Diupdate</small>
                                <strong id="detailUpdatedAt">-</strong>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">
                                Nama Kategori <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="category_name" id="category_name" class="form-control" placeholder="Contoh: Alat Tulis" required>
                        </div>
                        
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea name="category_desc" id="category_desc" class="form-control" rows="3" placeholder="Tulis deskripsi singkat kategori barang"></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="btnSubmitKategori">
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        const storeUrl = "{{ route('master-data.kategori-barang.store') }}";
        const updateUrlTemplate = "{{ route('master-data.kategori-barang.update', ':id') }}";
        
        const $modal = $('#modalKategori');
        const $form = $('#formKategori');
        const $method = $('#formMethod');
        const $title = $('#modalKategoriLabel');
        const $btnSubmit = $('#btnSubmitKategori');
        
        const $inputName = $('#category_name');
        const $inputDescription = $('#category_desc');
        
        const $detailInfo = $('#detailKategoriInfo');
        const $detailProductsCount = $('#detailProductsCount');
        const $detailCreatedAt = $('#detailCreatedAt');
        const $detailUpdatedAt = $('#detailUpdatedAt');

        function resetModalKategori() {
            $form[0].reset();
            $form.attr('action', storeUrl);
            $method.prop('disabled', true).val('');
            $inputName.prop('readonly', false);
            $inputDescription.prop('readonly', false);
            $detailInfo.addClass('d-none');
            $detailProductsCount.text('0 Produk');
            $detailCreatedAt.text('-');
            $detailUpdatedAt.text('-');
            $title.text('Form Kategori Barang');
            $btnSubmit.removeClass('d-none').text('Simpan Kategori');
            $form.find('button[type="submit"]').prop('disabled', false);
        }

        $('.btn-create-kategori').on('click', function() {
            resetModalKategori();
            $title.text('Tambah Kategori Barang');
            $btnSubmit.text('Simpan Kategori');
            $modal.modal('show');
        });

        $(document).on('click', '.btn-edit-kategori', function() {
            resetModalKategori();
            const id = $(this).data('id');
            const name = $(this).data('name');
            const description = $(this).data('description');
            const updateUrl = updateUrlTemplate.replace(':id', id);
            
            $form.attr('action', updateUrl);
            $method.prop('disabled', false).val('PUT');
            $inputName.val(name);
            $inputDescription.val(description);
            $title.text('Edit Kategori Barang');
            $btnSubmit.text('Simpan Perubahan');
            $modal.modal('show');
        });

        $(document).on('click', '.btn-detail-kategori', function() {
            resetModalKategori();
            const name = $(this).data('name');
            const description = $(this).data('description');
            const productsCount = $(this).data('products-count');
            const createdAt = $(this).data('created-at');
            const updatedAt = $(this).data('updated-at');
            
            $inputName.val(name);
            $inputDescription.val(description ? description : '-');
            $inputName.prop('readonly', true);
            $inputDescription.prop('readonly', true);
            $detailProductsCount.text(productsCount + ' Produk');
            $detailCreatedAt.text(createdAt);
            $detailUpdatedAt.text(updatedAt);
            $detailInfo.removeClass('d-none');
            $title.text('Detail Kategori Barang');
            
            $btnSubmit.addClass('d-none');
            $modal.modal('show');
        });

        $modal.on('hidden.bs.modal', function() {
            resetModalKategori();
        });
    });
</script>
@endpush
@endsection