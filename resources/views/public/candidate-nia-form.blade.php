<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0b4f2e">
    <title>Form NIA Langsung — GPA SMK CB Pare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script>
        (function () {
            const t = localStorage.getItem('gpa-theme') || (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.dataset.theme = t;
            document.documentElement.dataset.bsTheme = t;
        })();
    </script>
    <style>
        :root {
            --bg: #f3f7f4;
            --surface: #ffffff;
            --surface-2: #f8fbf9;
            --surface-hover: #f1f6f3;
            --text: #122118;
            --muted: #64756b;
            --border: #dfe8e2;
            --border-strong: #c8d6cd;
            --accent: #0f7e4e;
            --accent-hover: #0a633d;
            --accent-glow: rgba(15, 126, 78, 0.16);
            --soft-green: #e6f6ee;
            --soft-blue: #e9f2ff;
            --blue: #2563eb;
            --soft-amber: #fef3e4;
            --amber: #d97706;
            --danger: #dc2626;
            --shadow-card: 0 20px 50px -12px rgba(13, 46, 29, 0.08);
            --shadow-float: 0 14px 34px -6px rgba(9, 52, 31, 0.14);
            --radius-card: clamp(16px, 2.5vw, 22px);
            --radius-input: 12px;
        }

        [data-theme="dark"] {
            --bg: #07100b;
            --surface: #0f1b14;
            --surface-2: #15241b;
            --surface-hover: #1a2c21;
            --text: #edf7f1;
            --muted: #93a79b;
            --border: rgba(218, 242, 225, 0.11);
            --border-strong: rgba(218, 242, 225, 0.22);
            --accent: #24b474;
            --accent-hover: #1d9a62;
            --accent-glow: rgba(36, 180, 116, 0.2);
            --soft-green: rgba(36, 180, 116, 0.15);
            --soft-blue: rgba(59, 130, 246, 0.16);
            --blue: #60a5fa;
            --soft-amber: rgba(245, 158, 11, 0.16);
            --amber: #fbbf24;
            --danger: #f87171;
            --shadow-card: 0 24px 55px -12px rgba(0, 0, 0, 0.45);
            --shadow-float: 0 16px 36px -6px rgba(0, 0, 0, 0.55);
        }

        *, *::before, *::after { box-sizing: border-box; }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            margin: 0;
            min-height: 100dvh;
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
            padding-bottom: env(safe-area-inset-bottom, 0px);
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        /* Live Top Completion Bar */
        .top-progress {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 3.5px;
            background: rgba(255, 255, 255, 0.12);
            z-index: 1050;
            pointer-events: none;
        }

        .top-progress-bar {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, #34d399, #a7f3d0);
            box-shadow: 0 0 10px rgba(52, 211, 153, 0.6);
            transition: width 0.35s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Full-Bleed Topographic Hero (Tanpa Navbar) */
        .hero-banner {
            position: relative;
            background:
                radial-gradient(circle at 82% 18%, rgba(52, 211, 153, 0.26), transparent 46%),
                radial-gradient(circle at 12% 85%, rgba(16, 185, 129, 0.18), transparent 40%),
                linear-gradient(140deg, #073920 0%, #0e5c36 52%, #157a49 100%);
            color: #ffffff;
            padding: calc(clamp(2.5rem, 6vw, 4.25rem) + env(safe-area-inset-top, 0px))
                     clamp(1rem, 4vw, 2rem)
                     clamp(4.5rem, 8vw, 6rem);
            text-align: center;
            overflow: hidden;
        }

        /* Subtle Topographic Contour Overlay */
        .hero-banner::before {
            content: "";
            position: absolute;
            inset: 0;
            opacity: 0.08;
            pointer-events: none;
            background-image: url("data:image/svg+xml,%3Csvg width='400' height='400' viewBox='0 0 400 400' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 100 Q 100 40 200 100 T 400 100 M0 180 Q 120 110 220 180 T 400 180 M0 260 Q 90 210 200 260 T 400 260 M0 340 Q 140 280 240 340 T 400 340' fill='none' stroke='%23ffffff' stroke-width='1.5'/%3E%3C/svg%3E");
            background-size: 420px 420px;
        }

        .hero-inner {
            position: relative;
            z-index: 2;
            max-width: 720px;
            margin: 0 auto;
        }

        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 1rem;
        }

        .hero-title {
            font-size: clamp(1.75rem, 4.5vw, 2.85rem);
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1.15;
            margin: 0 0 0.85rem;
        }

        .hero-subtitle {
            color: rgba(255, 255, 255, 0.86);
            font-size: clamp(0.9rem, 1.8vw, 1.05rem);
            line-height: 1.65;
            max-width: 600px;
            margin: 0 auto;
        }

        /* Floating Theme Toggle */
        .theme-fab {
            position: absolute;
            top: calc(1rem + env(safe-area-inset-top, 0px));
            right: clamp(0.85rem, 3vw, 1.5rem);
            z-index: 5;
            width: 42px;
            height: 42px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.22);
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            backdrop-filter: blur(10px);
            -webkit-tap-highlight-color: transparent;
            transition: background 0.2s ease, transform 0.18s ease;
        }

        .theme-fab:hover { background: rgba(255, 255, 255, 0.22); }
        .theme-fab:active { transform: scale(0.94); }

        /* Shell Container */
        .form-shell {
            width: 100%;
            max-width: 840px;
            margin: 0 auto;
            padding: 0 clamp(0.75rem, 3vw, 1.25rem) clamp(2.5rem, 6vw, 4.5rem);
        }

        /* Floating Stepper Card */
        .stepper-card {
            position: relative;
            z-index: 10;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: var(--shadow-float);
            padding: clamp(0.9rem, 2vw, 1.15rem) clamp(1rem, 3vw, 1.6rem);
            margin-top: clamp(-2.5rem, -5vw, -3rem);
            margin-bottom: 1.35rem;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .stepper-grid {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: clamp(0.6rem, 2vw, 1.25rem);
        }

        .step-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            min-width: 0;
        }

        .step-badge {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.84rem;
            flex-shrink: 0;
            background: var(--surface-2);
            color: var(--muted);
            border: 1px solid var(--border);
        }

        .step-item.active .step-badge {
            background: var(--accent);
            color: #ffffff;
            border-color: var(--accent);
            box-shadow: 0 4px 12px var(--accent-glow);
        }

        .step-title {
            font-size: clamp(0.8rem, 1.6vw, 0.88rem);
            font-weight: 700;
            line-height: 1.25;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .step-desc {
            font-size: 0.75rem;
            color: var(--muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .step-divider {
            height: 1.5px;
            background: var(--border);
            flex: 1;
            min-width: 16px;
        }

        .completion-pill {
            font-size: 0.74rem;
            font-weight: 700;
            padding: 0.3rem 0.7rem;
            border-radius: 999px;
            background: var(--soft-green);
            color: var(--accent);
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* Unified Main Form Card */
        .main-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            box-shadow: var(--shadow-card);
            overflow: hidden;
            transition: background-color 0.25s ease, border-color 0.25s ease;
        }

        .form-section {
            padding: clamp(1.35rem, 3.5vw, 2.25rem);
            border-bottom: 1px solid var(--border);
        }

        .form-section:last-of-type {
            border-bottom: none;
        }

        .sec-header {
            display: flex;
            align-items: flex-start;
            gap: 0.85rem;
            margin-bottom: 1.4rem;
        }

        .sec-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sec-icon.green { background: var(--soft-green); color: var(--accent); }
        .sec-icon.blue { background: var(--soft-blue); color: var(--blue); }
        .sec-icon.amber { background: var(--soft-amber); color: var(--amber); }

        .sec-title {
            font-size: clamp(0.98rem, 2vw, 1.08rem);
            font-weight: 800;
            letter-spacing: -0.01em;
            margin: 0 0 0.2rem;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .sec-sub {
            font-size: 0.82rem;
            color: var(--muted);
            margin: 0;
            line-height: 1.45;
        }

        /* Label & Right Hint */
        .label-row {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.45rem;
        }

        .form-label {
            font-size: 0.84rem;
            font-weight: 700;
            margin: 0;
            color: var(--text);
        }

        .label-hint {
            font-size: 0.73rem;
            color: var(--muted);
            text-align: right;
        }

        .required { color: #e05245; }

        /* Inputs with Left Icon & Mobile Anti-Zoom */
        .input-icon-wrap {
            position: relative;
        }

        .input-icon-wrap > .field-icon {
            position: absolute;
            left: 0.95rem;
            top: 50%;
            transform: translateY(-50%);
            width: 17px;
            height: 17px;
            color: var(--muted);
            pointer-events: none;
            transition: color 0.18s ease;
        }

        .input-icon-wrap.textarea-wrap > .field-icon {
            top: 0.95rem;
            transform: none;
        }

        .input-icon-wrap:focus-within > .field-icon {
            color: var(--accent);
        }

        .form-control, .form-select {
            background-color: var(--surface);
            color: var(--text);
            border: 1.5px solid var(--border);
            border-radius: var(--radius-input);
            min-height: 48px;
            font-size: 0.92rem;
            padding-left: 2.65rem;
            padding-right: 0.95rem;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
        }

        /* Prevent iOS Safari auto-zoom on focus (< 16px triggers zoom) */
        @media (max-width: 767.98px) {
            .form-control, .form-select {
                font-size: 16px;
                min-height: 50px;
            }
        }

        textarea.form-control {
            padding-top: 0.78rem;
            line-height: 1.55;
        }

        .form-control::placeholder {
            color: var(--muted);
            opacity: 0.78;
        }

        .form-control:hover:not(:focus), .form-select:hover:not(:focus) {
            border-color: var(--border-strong);
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--surface);
            color: var(--text);
            border-color: var(--accent);
            box-shadow: 0 0 0 3.5px var(--accent-glow);
            outline: none;
        }

        .form-control.is-invalid, .form-select.is-invalid {
            border-color: var(--danger);
        }

        /* Interactive Dropzone Upload */
        .dropzone {
            position: relative;
            border: 1.5px dashed color-mix(in srgb, var(--accent) 45%, var(--border-strong));
            background: var(--surface-2);
            border-radius: 16px;
            padding: clamp(1.1rem, 3vw, 1.5rem);
            cursor: pointer;
            transition: border-color 0.2s ease, background-color 0.2s ease, transform 0.18s ease;
        }

        .dropzone:hover, .dropzone.dragover {
            border-color: var(--accent);
            background: var(--soft-green);
        }

        .dropzone-empty {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .dropzone-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .dropzone-preview {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .preview-thumb {
            width: 64px;
            height: 82px;
            object-fit: cover;
            border-radius: 10px;
            border: 1.5px solid var(--border-strong);
            flex-shrink: 0;
            background: var(--surface);
        }

        /* Footer & Submit CTA */
        .form-footer {
            padding: 0 clamp(1.35rem, 3.5vw, 2.25rem) clamp(1.5rem, 4vw, 2.25rem);
        }

        .btn-submit-nia {
            width: 100%;
            min-height: 52px;
            border-radius: 14px;
            background: var(--accent);
            border: 1px solid var(--accent);
            color: #ffffff;
            font-weight: 700;
            font-size: 0.98rem;
            letter-spacing: -0.01em;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            box-shadow: 0 10px 24px -6px var(--accent-glow);
            cursor: pointer;
            -webkit-tap-highlight-color: transparent;
            transition: background-color 0.18s ease, transform 0.15s ease, box-shadow 0.18s ease;
        }

        .btn-submit-nia:hover:not(:disabled) {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-submit-nia:active:not(:disabled) {
            transform: scale(0.985);
        }

        .btn-submit-nia:disabled {
            opacity: 0.78;
            cursor: not-allowed;
        }

        .bottom-links {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.75rem 1rem;
            margin-top: 1.25rem;
            font-size: 0.81rem;
        }

        .info-pill {
            color: var(--accent);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.42rem;
            line-height: 1.4;
        }

        .back-link {
            color: var(--muted);
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0;
            transition: color 0.18s ease;
        }

        .back-link:hover {
            color: var(--text);
        }

        /* Ultra-small screen adjustments (320px - 420px) */
        @media (max-width: 480px) {
            .step-desc { display: none; }
            .step-badge { width: 30px; height: 30px; font-size: 0.78rem; }
            .label-hint { display: none; }
            .dropzone-empty { flex-direction: column; text-align: center; }
        }

        /* Accessibility: Reduced Motion */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body>

<div class="top-progress" aria-hidden="true">
    <div class="top-progress-bar" id="topProgressBar"></div>
</div>

<header class="hero-banner">
    <button type="button" class="theme-fab" id="themeToggle" aria-label="Ganti tema tampilan" title="Ganti Tema">
        <i data-lucide="moon" style="width:18px;height:18px"></i>
    </button>
    <div class="hero-inner">
        <div class="hero-kicker">
            <i data-lucide="compass" style="width:14px;height:14px"></i>
            <span>GPA SMK Canda Bhirawa Pare</span>
        </div>
        <h1 class="hero-title">Form NIA Langsung</h1>
        <p class="hero-subtitle">
            Lengkapi data keanggotaan secara langsung tanpa login untuk proses verifikasi dan penerbitan Nomor Induk Anggota.
        </p>
    </div>
</header>

<main class="form-shell">
    <!-- Floating Stepper Bridge -->
    <div class="stepper-card">
        <div class="stepper-grid">
            <div class="step-item active">
                <span class="step-badge">1</span>
                <div class="min-w-0">
                    <div class="step-title">Data Keanggotaan</div>
                    <div class="step-desc">Identitas & foto KTA</div>
                </div>
            </div>

            <div class="step-divider"></div>

            <div class="step-item">
                <span class="step-badge">2</span>
                <div class="min-w-0">
                    <div class="step-title">Terbit NIA</div>
                    <div class="step-desc">Verifikasi pengurus</div>
                </div>
            </div>

            <span class="completion-pill" id="completionBadge" aria-live="polite">0/9 Wajib</span>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success rounded-4 border-0 shadow-sm mb-3 d-flex align-items-center gap-2">
            <i data-lucide="check-circle-2" style="width:18px;height:18px;flex-shrink:0"></i>
            <div class="flex-grow-1">
                <div>{{ session('status') }}</div>
                @if(session('initial_login_code'))
                    <div class="mt-3 p-3 rounded-3 bg-warning-subtle text-dark border border-warning-subtle">
                        <strong>Akun Portal Calon Anggota</strong><br>
                        Username Login: <code>{{ session('initial_login_code') }}</code><br>
                        Password Login: <code>{{ session('initial_login_password') }}</code><br>
                        <small>Wajib mengganti password setelah login pertama.</small><br>
                        <a href="{{ route('login') }}" class="btn btn-dark btn-sm mt-2">Login Calon Anggota</a>
                    </div>
                @endif
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-3" role="alert">
            <div class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i data-lucide="alert-circle" style="width:18px;height:18px"></i>
                <span>Data belum dapat dikirim</span>
            </div>
            <ul class="small mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('public.candidates.nia-store') }}" enctype="multipart/form-data" id="niaForm" class="main-card">
        @csrf

        <!-- Bagian 1: Identitas Anggota -->
        <section class="form-section">
            <div class="sec-header">
                <div class="sec-icon green">
                    <i data-lucide="user" style="width:20px;height:20px"></i>
                </div>
                <div>
                    <h2 class="sec-title">1. Identitas Anggota</h2>
                    <p class="sec-sub">Gunakan data resmi sesuai kartu pelajar atau akta kelahiran.</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="label-row">
                        <label class="form-label" for="nama">Nama Lengkap <span class="required">*</span></label>
                        <span class="label-hint">Sesuai data resmi</span>
                    </div>
                    <div class="input-icon-wrap">
                        <i data-lucide="user" class="field-icon"></i>
                        <input id="nama" name="nama" value="{{ old('nama') }}" autocomplete="name" enterkeyhint="next" class="form-control track-required @error('nama') is-invalid @enderror" placeholder="Contoh: Muhammad Bintang Pratama" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-row">
                        <label class="form-label" for="no_hp">Nomor HP / WhatsApp <span class="required">*</span></label>
                        <span class="label-hint">Aktif dihubungi</span>
                    </div>
                    <div class="input-icon-wrap">
                        <i data-lucide="phone" class="field-icon"></i>
                        <input id="no_hp" type="tel" inputmode="numeric" autocomplete="tel" enterkeyhint="next" name="no_hp" value="{{ old('no_hp') }}" class="form-control numeric-only track-required @error('no_hp') is-invalid @enderror" placeholder="Contoh: 0851XXXXXXXX" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-row">
                        <label class="form-label" for="nama_lapangan">Nama Lapangan <span class="required">*</span></label>
                        <span class="label-hint">Nama rimba / panggilan</span>
                    </div>
                    <div class="input-icon-wrap">
                        <i data-lucide="compass" class="field-icon"></i>
                        <input id="nama_lapangan" name="nama_lapangan" value="{{ old('nama_lapangan') }}" enterkeyhint="next" class="form-control track-required @error('nama_lapangan') is-invalid @enderror" placeholder="Masukkan nama lapangan" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="label-row">
                        <label class="form-label" for="nis">NIS <span class="required">*</span></label>
                        <span class="label-hint">Nomor Induk Siswa</span>
                    </div>
                    <div class="input-icon-wrap">
                        <i data-lucide="id-card" class="field-icon"></i>
                        <input id="nis" type="text" inputmode="numeric" enterkeyhint="next" name="nis" value="{{ old('nis') }}" class="form-control numeric-only track-required @error('nis') is-invalid @enderror" placeholder="Masukkan NIS" required>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="label-row">
                        <label class="form-label" for="jenis_kelamin">Jenis Kelamin <span class="required">*</span></label>
                    </div>
                    <div class="input-icon-wrap">
                        <i data-lucide="users" class="field-icon"></i>
                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-select track-required @error('jenis_kelamin') is-invalid @enderror" required>
                            <option value="">Pilih Jenis Kelamin</option>
                            <option value="Laki-Laki" @selected(old('jenis_kelamin') === 'Laki-Laki')>Laki-Laki</option>
                            <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>Perempuan</option>
                        </select>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="label-row">
                        <label class="form-label" for="agama">Agama <span class="required">*</span></label>
                    </div>
                    <div class="input-icon-wrap">
                        <i data-lucide="book-open" class="field-icon"></i>
                        <select id="agama" name="agama" class="form-select track-required @error('agama') is-invalid @enderror" required>
                            <option value="">Pilih Agama</option>
                            @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agm)
                                <option value="{{ $agm }}" @selected(old('agama') === $agm)>{{ $agm }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bagian 2: Kelahiran & Domisili -->
        <section class="form-section">
            <div class="sec-header">
                <div class="sec-icon blue">
                    <i data-lucide="map-pin" style="width:20px;height:20px"></i>
                </div>
                <div>
                    <h2 class="sec-title">2. Kelahiran & Domisili</h2>
                    <p class="sec-sub">Tempat asal dan alamat domisili lengkap saat ini.</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="label-row">
                        <label class="form-label" for="tempat_lahir">Tempat Lahir <span class="required">*</span></label>
                    </div>
                    <div class="input-icon-wrap">
                        <i data-lucide="map-pin" class="field-icon"></i>
                        <input id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" enterkeyhint="next" class="form-control track-required @error('tempat_lahir') is-invalid @enderror" placeholder="Kota / Kabupaten" required>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="label-row">
                        <label class="form-label" for="tanggal_lahir">Tanggal Lahir <span class="required">*</span></label>
                    </div>
                    <div class="input-icon-wrap">
                        <i data-lucide="calendar" class="field-icon"></i>
                        <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" enterkeyhint="next" class="form-control track-required @error('tanggal_lahir') is-invalid @enderror" required>
                    </div>
                </div>

                <div class="col-12">
                    <div class="label-row">
                        <label class="form-label" for="alamat">Alamat Lengkap <span class="required">*</span></label>
                        <span class="label-hint">Jalan, Dusun, Desa, Kecamatan, Kabupaten</span>
                    </div>
                    <div class="input-icon-wrap textarea-wrap">
                        <i data-lucide="home" class="field-icon"></i>
                        <textarea id="alamat" name="alamat" rows="3" autocomplete="street-address" enterkeyhint="done" class="form-control track-required @error('alamat') is-invalid @enderror" placeholder="Tuliskan alamat domisili lengkap..." required>{{ old('alamat') }}</textarea>
                    </div>
                </div>
            </div>
        </section>

        <!-- Bagian 3: Foto KTA -->
        <section class="form-section">
            <div class="sec-header">
                <div class="sec-icon amber">
                    <i data-lucide="camera" style="width:20px;height:20px"></i>
                </div>
                <div>
                    <h2 class="sec-title">
                        3. Foto KTA
                        <span class="badge rounded-pill text-bg-secondary fw-semibold" style="font-size:0.68rem">Opsional</span>
                    </h2>
                    <p class="sec-sub">Foto dapat dilengkapi pengurus pada tahap berikutnya jika belum tersedia.</p>
                </div>
            </div>

            <div class="dropzone" id="dropzone" role="button" tabindex="0" aria-label="Unggah foto KTA">
                <input id="fotoInput" type="file" name="foto" class="visually-hidden" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                <div class="dropzone-empty" id="dropzoneEmpty">
                    <div class="dropzone-icon">
                        <i data-lucide="image-plus" style="width:22px;height:22px"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="fw-bold" style="font-size:0.9rem">Ketuk untuk pilih foto atau seret file ke sini</div>
                        <div class="small mt-1" style="color:var(--muted)" id="fotoHelper">Format JPG, PNG, atau WEBP · Rasio 3:4 disarankan · Ukuran bebas</div>
                    </div>
                </div>

                <div class="dropzone-preview d-none" id="dropzonePreview">
                    <img id="fotoPreview" src="" alt="Preview Foto KTA" class="preview-thumb">
                    <div class="flex-grow-1 min-w-0">
                        <div class="fw-bold text-truncate" style="font-size:0.9rem" id="fotoName">foto.jpg</div>
                        <div class="small mt-1" style="color:var(--muted)" id="fotoSize">0.00 MB</div>
                        <div class="d-flex align-items-center gap-3 mt-2">
                            <span class="small fw-semibold" style="color:var(--accent)">Ganti foto</span>
                            <button type="button" id="clearFoto" class="btn btn-link btn-sm text-danger p-0 fw-semibold text-decoration-none">Hapus</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Submit & Footer -->
        <div class="form-footer">
            <button type="submit" id="submitBtn" class="btn-submit-nia">
                <i data-lucide="send" style="width:18px;height:18px"></i>
                <span id="submitText">Kirim Form NIA</span>
            </button>

            <div class="bottom-links">
                <span class="info-pill">
                    <i data-lucide="shield-check" style="width:16px;height:16px;flex-shrink:0"></i>
                    <span>Data diperiksa Admin/Sie Dokumentasi sebelum NIA diterbitkan</span>
                </span>
                <a href="{{ url('/') }}" class="back-link">
                    <i data-lucide="arrow-left" style="width:15px;height:15px"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </form>
</main>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();

    // 1. Theme Toggle
    const themeToggle = document.getElementById('themeToggle');
    function syncThemeIcon(theme) {
        themeToggle.innerHTML = theme === 'dark'
            ? '<i data-lucide="sun" style="width:18px;height:18px"></i>'
            : '<i data-lucide="moon" style="width:18px;height:18px"></i>';
        lucide.createIcons();
    }
    syncThemeIcon(document.documentElement.dataset.theme);

    themeToggle.addEventListener('click', () => {
        const next = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
        document.documentElement.dataset.theme = next;
        document.documentElement.dataset.bsTheme = next;
        localStorage.setItem('gpa-theme', next);
        syncThemeIcon(next);
    });

    // 2. Live Completion Tracker (Top Bar + Stepper Pill)
    const requiredFields = Array.from(document.querySelectorAll('.track-required'));
    const topProgressBar = document.getElementById('topProgressBar');
    const completionBadge = document.getElementById('completionBadge');

    function updateCompletion() {
        const total = requiredFields.length;
        const filled = requiredFields.filter(el => el.value.trim() !== '').length;
        const pct = Math.round((filled / total) * 100);
        topProgressBar.style.width = pct + '%';
        completionBadge.textContent = filled === total ? 'Siap Kirim ✓' : `${filled}/${total} Wajib`;
    }

    requiredFields.forEach(el => {
        el.addEventListener('input', updateCompletion);
        el.addEventListener('change', updateCompletion);
    });
    updateCompletion();

    // 3. Smart Mobile Keyboard Navigation (Enter advances to next field)
    const focusables = Array.from(document.querySelectorAll('#niaForm input:not([type="file"]), #niaForm select, #niaForm textarea'));
    focusables.forEach((field, idx) => {
        if (field.tagName === 'TEXTAREA') return;
        field.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                const next = focusables[idx + 1];
                if (next) next.focus();
            }
        });
    });

    // Clean non-numeric input on NIS & No HP
    document.querySelectorAll('.numeric-only').forEach(inp => {
        inp.addEventListener('input', () => {
            inp.value = inp.value.replace(/\D+/g, '');
        });
    });

    // 4. Interactive Click & Drag-and-Drop Foto KTA
    const dropzone = document.getElementById('dropzone');
    const fotoInput = document.getElementById('fotoInput');
    const dropzoneEmpty = document.getElementById('dropzoneEmpty');
    const dropzonePreview = document.getElementById('dropzonePreview');
    const fotoPreview = document.getElementById('fotoPreview');
    const fotoName = document.getElementById('fotoName');
    const fotoSize = document.getElementById('fotoSize');
    const fotoHelper = document.getElementById('fotoHelper');
    const clearFoto = document.getElementById('clearFoto');

    function resetFotoUI(errorMsg = '') {
        fotoInput.value = '';
        fotoPreview.src = '';
        dropzonePreview.classList.add('d-none');
        dropzoneEmpty.classList.remove('d-none');
        if (errorMsg) {
            fotoHelper.textContent = errorMsg;
            fotoHelper.classList.add('text-danger', 'fw-semibold');
        } else {
            fotoHelper.textContent = 'Format JPG, PNG, atau WEBP · Rasio 3:4 disarankan';
            fotoHelper.classList.remove('text-danger', 'fw-semibold');
        }
    }

    function handleFotoFile(file) {
        if (!file) return;
        fotoName.textContent = file.name;
        fotoSize.textContent = (file.size / 1024 / 1024).toFixed(2) + ' MB · Siap diunggah';

        const reader = new FileReader();
        reader.onload = (e) => {
            fotoPreview.src = e.target.result;
            dropzoneEmpty.classList.add('d-none');
            dropzonePreview.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }

    dropzone.addEventListener('click', (e) => {
        if (e.target.closest('#clearFoto')) return;
        fotoInput.click();
    });

    dropzone.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            fotoInput.click();
        }
    });

    ['dragenter', 'dragover'].forEach(evt => {
        dropzone.addEventListener(evt, (e) => {
            e.preventDefault();
            dropzone.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(evt => {
        dropzone.addEventListener(evt, (e) => {
            e.preventDefault();
            dropzone.classList.remove('dragover');
        });
    });

    dropzone.addEventListener('drop', (e) => {
        const file = e.dataTransfer.files[0];
        if (file) {
            const dt = new DataTransfer();
            dt.items.add(file);
            fotoInput.files = dt.files;
            handleFotoFile(file);
        }
    });

    fotoInput.addEventListener('change', function () {
        handleFotoFile(this.files[0]);
    });

    clearFoto.addEventListener('click', (e) => {
        e.stopPropagation();
        resetFotoUI();
    });

    // 5. Auto-scroll to first server validation error & Double-submit lock
    const firstInvalid = document.querySelector('.is-invalid');
    if (firstInvalid) {
        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstInvalid.focus({ preventScroll: true });
    }

    document.getElementById('niaForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        const txt = document.getElementById('submitText');
        btn.disabled = true;
        txt.textContent = 'Mengirim data...';
    });
</script>
</body>
</html>