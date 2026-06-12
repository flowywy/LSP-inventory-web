@extends('layouts.app')

@section('page-header')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="mb-1">Manajemen Pengguna</h1>
                        <p><p class="mb-0 opacity-75">Kelola akun administrator yang berwenang mengakses dan mengelola sistem inventaris.</p></p>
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

            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h4 class="card-title">Daftar Pengguna</h4>
                    </div>
                    <div>
                        <button type="button" class="btn btn-primary" id="btnTambahUser">
                            Tambah Pengguna
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped" data-toggle="data-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $no => $user)
                                <tr>
                                    <td>{{ $no + 1 }}</td>
                                    <td>{{ $user->username }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        <div class="flex align-items-center list-user-action">
                                            <button type="button" class="btn btn-sm btn-icon btn-warning btn-edit"
                                                data-id="{{ $user->user_id }}"
                                                data-username="{{ $user->username }}"
                                                data-email="{{ $user->email }}">
                                                Edit
                                            </button>

                                            <form action="{{ route('master-data.manajemen-pengguna.destroy', $user->user_id) }}" 
                                                method="POST" class="d-inline" 
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-icon btn-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="userModal" window-focused tabIndex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="userForm" action="" method="POST">
                @csrf
                <div id="methodContainer"></div>

                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label" for="username">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="username" name="username" required maxlength="50">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="email" name="email" required maxlength="100">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password <span class="text-danger" id="passwordRequired">*</span></label>
                        <input type="password" class="form-control" id="password" name="password" minlength="6">
                        <small class="text-muted d-none" id="passwordHelp">Kosongkan jika tidak ingin mengubah password.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnSubmit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        const $modal = $('#userModal');
        const $form = $('#userForm');
        const $title = $('#modalTitle');
        const $methodContainer = $('#methodContainer');
        const $passwordRequired = $('#passwordRequired');
        const $passwordHelp = $('#passwordHelp');
        const $passwordInput = $('#password');

        // Fungsi Reset Form Modal ke keadaan awal (Tambah Data)
        function resetModalUser() {
            $form.attr('action', "{{ route('master-data.manajemen-pengguna.store') }}");
            $methodContainer.empty();
            $title.text('Tambah Pengguna');
            $form[0].reset();
            $passwordRequired.removeClass('d-none');
            $passwordInput.prop('required', true);
            $passwordHelp.addClass('d-none');
        }

        // Klik Tombol Tambah Pengguna
        $('#btnTambahUser').on('click', function() {
            resetModalUser();
            $modal.modal('show');
        });

        // Klik Tombol Edit Pengguna (Mengambil data-attributes dari tabel)
        $('.btn-edit').on('click', function() {
            $form[0].reset();
            
            // Mengambil data berbasis user_id, username, dan email
            const id = $(this).data('id');
            const username = $(this).data('username');
            const email = $(this).data('email');

            // Inject routing update & method PUT bypass Laravel
            $form.attr('action', `/master-data/manajemen-pengguna/${id}`);
            $methodContainer.html('<input type="hidden" name="_method" value="PUT">');
            
            $title.text('Edit Pengguna');

            // Isi nilai form input
            $('#username').val(username);
            $('#email').val(email);

            // Pada mode edit, password tidak wajib diisi
            $passwordRequired.addClass('d-none');
            $passwordInput.prop('required', false);
            $passwordHelp.removeClass('d-none');

            $modal.modal('show');
        });

        // Event listener saat modal ditutup, reset data
        $modal.on('hidden.bs.modal', function() {
            resetModalUser();
        });
    });
</script>
@endpush
@endsection