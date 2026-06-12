@extends('layouts.app')

@section('page-header')
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center">
                    <div>
                        <h1>Profil Pengguna</h1>
                        <p>Kelola informasi akun pengguna aplikasi pencatatan stok.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="iq-header-img">
        <img src="{{ asset('hope-ui/assets/images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100 animated-scalex">
    </div>
</div>
@endsection

@section('content')
<div class="container-fluid content-inner mt-n5 py-0">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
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

    <div class="row">
        <div class="col-lg-4">
            <div class="card" data-aos="fade-up" data-aos-delay="400">
                <div class="card-body text-center">
                    <img src="{{ asset('hope-ui/assets/images/avatars/01.png') }}" alt="{{ $user->username }}" class="rounded-circle img-fluid avatar-130 mb-3 border shadow-sm" style="width:130px;height:130px;object-fit:cover;">
                    <h4 class="mb-1">{{ $user->username }}</h4>
                    <p class="text-muted mb-2">Administrator</p>
                    <span class="badge rounded-pill bg-primary">Aktif</span>
                    <hr>
                    <div class="text-start">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Email</span>
                            <span class="fw-semibold text-end">{{ $user->email }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Role</span>
                            <span class="fw-semibold">Admin</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Status Akun</span>
                            <span class="fw-semibold">Aktif</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Terdaftar</span>
                            <span class="fw-semibold">{{ $user->created_at ? $user->created_at->format('d/m/Y') : '' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card" data-aos="fade-up" data-aos-delay="500">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="header-title">
                        <h4 class="card-title mb-1">Informasi Profil</h4>
                        <p class="mb-0 text-muted">Perbarui informasi akun pengguna yang sedang login.</p>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $user->username) }}" placeholder="Masukkan username" required>
                                @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" placeholder="Masukkan email" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <!-- <div class="col-md-6 mb-3">
                                <label class="form-label">Role</label>
                                <input type="text" class="form-control" value="Admin" readonly>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status Akun</label>
                                <input type="text" class="form-control" value="Aktif" readonly>
                            </div>
                        </div> -->

                        <div class="d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-soft-secondary">Reset</button>
                            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection