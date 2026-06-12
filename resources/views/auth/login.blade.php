<!doctype html>
<html lang="id" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title>Masuk | Sistem Inventaris ATK</title>
    <link rel="shortcut icon" href="{{ asset('hope-ui/assets/images/favicon.ico') }}" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');

        :root {
            --brand: #DB5363;
            --brand-hover: #c4404f;
            --brand-soft: rgba(219, 83, 99, 0.08);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #fff;
            min-height: 100vh;
            display: flex;
        }

        /* ─── WRAPPER ─────────────────────────────────── */
        .login-wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* ─── LEFT: FORM SIDE ─────────────────────────── */
        .login-form-side {
            flex: 0 0 48%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 3.5rem 5rem;
            background: #fff;
            position: relative;
            text-align: center;
        }

        .login-form-inner {
            width: 100%;
            max-width: 360px;
        }

        .brand-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            margin-bottom: 3rem;
        }

        .brand-icon-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            color: var(--brand);
            flex-shrink: 0;
        }

        .brand-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--brand);
            letter-spacing: -0.2px;
            white-space: nowrap;
        }

        .login-heading {
            font-size: 2rem;
            font-weight: 700;
            color: var(--brand);
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .login-subheading {
            font-size: 0.875rem;
            color: #6b7280;
            margin-bottom: 2.25rem;
            line-height: 1.5;
        }

        /* ─── FORM ─────────────────────────────────────── */
        .form-group { margin-bottom: 1.2rem; }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.4rem;
            letter-spacing: 0.01em;
            text-align: left;
        }

        .form-control {
            display: block;
            width: 100%;
            padding: 0.65rem 0.875rem;
            font-size: 0.875rem;
            font-family: inherit;
            color: #111827;
            background: #fff;
            border: 1.5px solid #e5e7eb;
            border-radius: 8px;
            outline: none;
            transition: border-color .15s, box-shadow .15s;
        }

        .form-control::placeholder { color: #9ca3af; }

        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 3px rgba(219, 83, 99, 0.12);
        }

        .btn-login {
            display: block;
            width: 100%;
            padding: 0.7rem 1.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            font-family: inherit;
            color: #fff;
            background: var(--brand);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-align: center;
            letter-spacing: 0.01em;
            margin-top: 0.5rem;
            transition: background .2s, transform .1s, box-shadow .2s;
        }

        .btn-login:hover {
            background: var(--brand-hover);
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(219, 83, 99, 0.3);
        }

        .btn-login:active { transform: translateY(0); }

        /* ─── ALERTS ────────────────────────────────────── */
        .alert {
            border-radius: 8px;
            font-size: 0.83rem;
            padding: 0.7rem 1rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .alert-danger {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
        }

        .alert-content { flex: 1; }
        .alert-content ul { margin: 0.3rem 0 0 1.1rem; padding: 0; }
        .alert-close {
            background: none;
            border: none;
            font-size: 1rem;
            cursor: pointer;
            color: inherit;
            opacity: 0.5;
            flex-shrink: 0;
            line-height: 1;
        }
        .alert-close:hover { opacity: 1; }

        /* ─── RIGHT: IMAGE SIDE ─────────────────────────── */
        .login-image-side {
            flex: 1;
            position: relative;
            overflow: hidden;
            background: #fff0f2;
        }

        .login-image-side img.bg-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        /* Fallback gradient jika gambar gagal load */
        .login-image-side.use-fallback {
            background: linear-gradient(145deg, #fff5f6 0%, #fde0e5 40%, #f9b8c3 100%);
        }

        /* ─── RESPONSIVE ────────────────────────────────── */
        @media (max-width: 900px) {
            .login-form-side { flex: 1; padding: 3rem 2rem; }
            .login-image-side { display: none; }
        }

        @media (max-width: 480px) {
            .login-form-side { padding: 2.5rem 1.5rem; }
        }
    </style>
</head>
<body>

    {{-- Guard: if already logged in, go to dashboard --}}
    @auth
        <script>window.location.replace('{{ route("dashboard") }}');</script>
    @endauth

    <div class="login-wrapper">

        {{-- ── LEFT: Form ──────────────────────────────── --}}
        <div class="login-form-side">
          <div class="login-form-inner">

            {{-- Brand --}}
            <div class="brand-logo">
                <div class="brand-icon-wrap">
                    {{-- 4-box grid icon (matching the mockup asterisk/grid icon) --}}
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path opacity="0.4" d="M16.0756 2H19.4616C20.8639 2 22.0001 3.14585 22.0001 4.55996V7.97452C22.0001 9.38864 20.8639 10.5345 19.4616 10.5345H16.0756C14.6734 10.5345 13.5371 9.38864 13.5371 7.97452V4.55996C13.5371 3.14585 14.6734 2 16.0756 2Z" fill="currentColor"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M4.53852 2H7.92449C9.32676 2 10.463 3.14585 10.463 4.55996V7.97452C10.463 9.38864 9.32676 10.5345 7.92449 10.5345H4.53852C3.13626 10.5345 2 9.38864 2 7.97452V4.55996C2 3.14585 3.13626 2 4.53852 2Z" fill="currentColor"/>
                        <path opacity="0.4" fill-rule="evenodd" clip-rule="evenodd" d="M4.53852 13.4655H7.92449C9.32676 13.4655 10.463 14.6114 10.463 16.0255V19.44C10.463 20.8541 9.32676 22 7.92449 22H4.53852C3.13626 22 2 20.8541 2 19.44V16.0255C2 14.6114 3.13626 13.4655 4.53852 13.4655Z" fill="currentColor"/>
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.0756 13.4655H19.4616C20.8639 13.4655 22.0001 14.6114 22.0001 16.0255V19.44C22.0001 20.8541 20.8639 22 19.4616 22H16.0756C14.6734 22 13.5371 20.8541 13.5371 19.44V16.0255C13.5371 14.6114 14.6734 13.4655 16.0756 13.4655Z" fill="currentColor"/>
                    </svg>
                </div>
                <span class="brand-title">Inventaris Persediaan ATK</span>
            </div>

            {{-- Heading --}}
            <h1 class="login-heading">Login</h1>
            <p class="login-subheading">Silakan masuk untuk mengelola pencatatan stok logistik.</p>

            {{-- Alert: Sukses --}}
            @if (session('success'))
                <div class="alert alert-success">
                    <div class="alert-content">{{ session('success') }}</div>
                    <button class="alert-close" onclick="this.closest('.alert').remove()">&#x2715;</button>
                </div>
            @endif

            {{-- Alert: Error sesi --}}
            @if (session('error'))
                <div class="alert alert-danger">
                    <div class="alert-content">{{ session('error') }}</div>
                    <button class="alert-close" onclick="this.closest('.alert').remove()">&#x2715;</button>
                </div>
            @endif

            {{-- Alert: Validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <div class="alert-content">
                        <strong>Terjadi kesalahan:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button class="alert-close" onclick="this.closest('.alert').remove()">&#x2715;</button>
                </div>
            @endif

            {{-- Form --}}
            <form action="{{ route('login.process') }}" method="POST" novalidate>
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="nama@perusahaan.com"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control"
                        placeholder="Masukkan kata sandi"
                        required
                    >
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

          </div><!-- /.login-form-inner -->
        </div>

        {{-- ── RIGHT: Decorative image ────────────── --}}
        <div class="login-image-side">
            <img class="bg-img" src="{{ asset('images/Sign_in.png') }}" alt="" aria-hidden="true"
                 onerror="this.style.display='none'; this.parentElement.classList.add('use-fallback')">
        </div>

    </div>

    </div>

    <script>
        if (window.history && window.history.replaceState) {
            window.history.replaceState(null, null, window.location.href);
        }
    </script>
</body>
</html>
