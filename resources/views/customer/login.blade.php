<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - DeckLab</title>
    <meta name="description"
        content="Masuk ke akun DeckLab Anda untuk melacak pesanan dan menikmati pengalaman belanja terbaik.">
    @vite('resources/css/app.css')
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: #f5f5f5;
            display: flex;
            flex-direction: column;
            font-family: 'TWKEverett', ui-sans-serif, system-ui, sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Header ──────────────────────────────────── */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(245, 245, 245, 0.88);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.07);
        }

        .topbar-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 0.875rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            font-size: 0.8125rem;
            font-weight: 500;
            color: #888;
            text-decoration: none;
            transition: color 0.18s;
        }

        .back-link:hover {
            color: #111;
        }

        /* ── Center wrapper ───────────────────────────── */
        .page-center {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 3rem 1.25rem;
        }

        /* ── Card ─────────────────────────────────────── */
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 24px;
            box-shadow:
                0 2px 4px rgba(0, 0, 0, 0.04),
                0 12px 40px rgba(0, 0, 0, 0.09),
                0 0 0 1px rgba(0, 0, 0, 0.04);
            overflow: hidden;
        }

        /* top color bar */
        .card-bar {
            height: 4px;
            background: linear-gradient(90deg, #111 0%, #555 100%);
        }

        .card-body {
            padding: 2.25rem 2.25rem 2rem;
        }

        /* ── Brand mark ───────────────────────────────── */
        .brand-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .brand-logo {
            height: 26px;
            object-fit: contain;
        }

        .secure-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.7rem;
            font-weight: 600;
            color: #9ca3af;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .secure-badge svg {
            color: #10b981;
        }

        /* ── Heading ──────────────────────────────────── */
        .login-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #111;
            letter-spacing: -0.03em;
            line-height: 1.2;
            margin-bottom: 0.35rem;
        }

        .login-sub {
            font-size: 0.8125rem;
            color: #9ca3af;
            margin-bottom: 1.75rem;
            line-height: 1.5;
        }

        /* ── Alerts ───────────────────────────────────── */
        .alert {
            padding: 0.75rem 1rem;
            border-radius: 12px;
            font-size: 0.8125rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            line-height: 1.45;
        }

        .alert-success {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
        }

        .alert-error {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #be123c;
        }

        /* ── Form fields ──────────────────────────────── */
        .field {
            margin-bottom: 1rem;
        }

        .field-label {
            display: block;
            font-size: 0.7rem;
            font-weight: 700;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.45rem;
        }

        .field-wrap {
            position: relative;
        }

        .field-icon {
            position: absolute;
            left: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #c4c4c4;
            pointer-events: none;
            transition: color 0.2s;
        }

        .field-input {
            width: 100%;
            padding: 0.8rem 1rem 0.8rem 2.5rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 12px;
            background: #fafafa;
            font-size: 0.875rem;
            color: #111;
            outline: none;
            transition: border-color 0.2s, background 0.2s, box-shadow 0.2s;
            font-family: inherit;
        }

        .field-input:focus {
            border-color: #111;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(17, 17, 17, 0.07);
        }

        .field-wrap:focus-within .field-icon {
            color: #111;
        }

        /* ── Bottom row: remember + forgot ───────────── */
        .meta-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }

        .check-label {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            cursor: pointer;
            font-size: 0.8125rem;
            color: #6b7280;
            user-select: none;
        }

        .check-label input[type="checkbox"] {
            width: 15px;
            height: 15px;
            accent-color: #111;
            border-radius: 4px;
            cursor: pointer;
        }

        /* ── Submit button ────────────────────────────── */
        .btn-masuk {
            width: 100%;
            padding: 0.9rem;
            background: #111;
            color: #fff;
            font-weight: 700;
            font-size: 0.875rem;
            border: none;
            border-radius: 100px;
            cursor: pointer;
            transition: background 0.2s, box-shadow 0.2s, transform 0.15s;
            font-family: inherit;
            letter-spacing: 0.01em;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-masuk:hover {
            background: #2b2b2b;
            box-shadow: 0 8px 28px rgba(0, 0, 0, 0.2);
            transform: translateY(-1px);
        }

        .btn-masuk:active {
            transform: translateY(0);
            box-shadow: none;
        }

        /* loading spinner state */
        .btn-masuk .spinner {
            display: none;
            width: 15px;
            height: 15px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.6s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* ── Divider ──────────────────────────────────── */
        .divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.5rem 0 1.25rem;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: #f0f0f0;
        }

        .divider-text {
            font-size: 0.75rem;
            color: #d1d5db;
            font-weight: 500;
        }

        /* ── Secondary actions ────────────────────────── */
        .btn-register {
            width: 100%;
            padding: 0.875rem;
            background: transparent;
            color: #374151;
            font-weight: 600;
            font-size: 0.875rem;
            border: 1.5px solid #e5e7eb;
            border-radius: 100px;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s, transform 0.15s, background 0.2s;
            font-family: inherit;
            text-decoration: none;
            display: block;
            text-align: center;
        }

        .btn-register:hover {
            border-color: #111;
            color: #111;
            background: #fafafa;
            transform: translateY(-1px);
        }

        .guest-link {
            text-align: center;
            font-size: 0.8rem;
            color: #b0b0b0;
            margin-top: 1rem;
        }

        .guest-link a {
            color: #555;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.15s;
        }

        .guest-link a:hover {
            color: #111;
        }

        /* ── Footer ───────────────────────────────────── */
        .card-footer {
            padding: 0.875rem 2.25rem;
            border-top: 1px solid #f5f5f5;
            text-align: center;
            font-size: 0.72rem;
            color: #c4c4c4;
        }

        .card-footer a {
            color: #b0b0b0;
            text-decoration: none;
        }

        .card-footer a:hover {
            color: #555;
        }
    </style>
</head>

<body>

    {{-- Topbar --}}
    <header class="topbar">
        <div class="topbar-inner">
            <a href="{{ route('home') }}" class="back-link">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7" />
                </svg>
                Kembali
            </a>
            <a href="{{ route('home') }}">
                <img src="{{ asset('images/decklab_logo.svg') }}" alt="DeckLab" class="brand-logo">
            </a>
            <div style="width:70px"></div>
        </div>
    </header>

    {{-- Center --}}
    <div class="page-center">
        <div class="login-card">

            <div class="card-bar"></div>

            <div class="card-body">

                {{-- Heading --}}
                <h1 class="login-title">Masuk ke DeckLab</h1>
                <p class="login-sub">Masukkan email dan password Anda.</p>

                {{-- Flash / Error --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            style="flex-shrink:0;margin-top:1px">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-error">
                        @foreach($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                {{-- Login Form --}}
                <form id="login-form" action="{{ route('customer.login') }}" method="POST"
                    onsubmit="handleSubmit(this)">
                    @csrf

                    <div class="field">
                        <label for="email" class="field-label">Email</label>
                        <div class="field-wrap">
                            <svg class="field-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                placeholder="email@contoh.com" class="field-input" required autofocus
                                autocomplete="email">
                        </div>
                    </div>

                    <div class="field">
                        <label for="password" class="field-label">Password</label>
                        <div class="field-wrap">
                            <svg class="field-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            <input type="password" id="password" name="password" placeholder="Masukkan password"
                                class="field-input" required autocomplete="current-password">
                        </div>
                    </div>

                    <div class="meta-row">
                        <label class="check-label">
                            <input type="checkbox" name="remember" id="remember">
                            Ingat saya
                        </label>
                    </div>

                    <button type="submit" class="btn-masuk" id="submit-btn">
                        <span class="spinner" id="btn-spinner"></span>
                        <span id="btn-text">Masuk</span>
                        <svg id="btn-arrow" width="14" height="14" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </form>

                {{-- Divider --}}
                <div class="divider">
                    <div class="divider-line"></div>
                    <span class="divider-text">atau</span>
                    <div class="divider-line"></div>
                </div>

                {{-- Secondary actions --}}
                <a href="{{ route('customer.register') }}" class="btn-register">Buat Akun Baru</a>

                <p class="guest-link">
                    Atau lanjutkan belanja <a href="{{ route('home') }}">tanpa login</a>
                </p>

            </div>{{-- end card-body --}}

            <div class="card-footer">
                © {{ date('Y') }} DeckLab &nbsp;·&nbsp;
                <a href="{{ route('home') }}">Beranda</a>
            </div>

        </div>{{-- end login-card --}}
    </div>

    <script>
        function handleSubmit(form) {
            const spinner = document.getElementById('btn-spinner');
            const btnText = document.getElementById('btn-text');
            const btnArrow = document.getElementById('btn-arrow');
            spinner.style.display = 'block';
            btnText.textContent = 'Memverifikasi…';
            btnArrow.style.display = 'none';
        }
    </script>
</body>

</html>