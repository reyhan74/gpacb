<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Calon Anggota — GPA SMK CB Pare</title>
    <link rel="icon" type="image/png" href="{{ $siteLogoUrl }}?v={{ $siteSettings->updated_at?->timestamp ?? time() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="description" content="Formulir resmi pendaftaran calon anggota Generasi Pencinta Alam (GPA) SMK Canda Bhirawa Pare. Bergabung dan tempa karaktermu di alam bebas.">

    <script>
        (function(){
            const t = localStorage.getItem('gpa-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@500;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        /* =========================================================
           GPA LUXURY DESIGN SYSTEM - REGISTRATION PAGE
           ========================================================= */
        :root {
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-display: 'Space Grotesk', var(--font-sans);

            --bg-body: #f8fafc;
            --bg-surface: #ffffff;
            --bg-card: rgba(255, 255, 255, 0.92);
            --bg-glass-input: #ffffff;
            --border-glass: rgba(226, 232, 240, 0.9);
            --border-glow: rgba(34, 197, 94, 0.35);

            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;

            --emerald-950: #022014;
            --emerald-900: #064e3b;
            --emerald-700: #047857;
            --emerald-600: #059669;
            --emerald-500: #10b981;
            --emerald-400: #34d399;

            --accent-amber: #f59e0b;
            --accent-orange: #ea580c;
            --accent-blue: #3b82f6;

            --shadow-glass: 0 20px 50px -10px rgba(0, 0, 0, 0.08);
            --shadow-glow: 0 0 40px -5px rgba(16, 185, 129, 0.25);
        }

        [data-theme="dark"] {
            --bg-body: #050a08;
            --bg-surface: #0a130f;
            --bg-card: rgba(10, 19, 15, 0.82);
            --bg-glass-input: rgba(15, 28, 22, 0.85);
            --border-glass: rgba(255, 255, 255, 0.09);
            --border-glow: rgba(52, 211, 153, 0.45);

            --text-heading: #f8fafc;
            --text-body: #cbd5e1;
            --text-muted: #8b9bb4;

            --shadow-glass: 0 24px 60px -10px rgba(0, 0, 0, 0.55);
            --shadow-glow: 0 0 50px -5px rgba(52, 211, 153, 0.35);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: var(--font-sans);
            background: var(--bg-body);
            color: var(--text-body);
            line-height: 1.65;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            position: relative;
        }

        /* Ambient spotlight */
        #gpaSpotlight {
            pointer-events: none;
            position: fixed;
            inset: 0;
            z-index: 1;
            background: radial-gradient(650px circle at var(--x, 50%) var(--y, 50%), rgba(34, 197, 94, 0.05), transparent 80%);
            transition: opacity 0.3s;
        }
        [data-theme="dark"] #gpaSpotlight {
            background: radial-gradient(750px circle at var(--x, 50%) var(--y, 50%), rgba(52, 211, 153, 0.08), transparent 80%);
        }

        /* HERO HEADER BANNER */
        .reg-hero {
            position: relative;
            padding: 8.5rem 1.5rem 5rem;
            text-align: center;
            background: linear-gradient(180deg, #022014 0%, #053b24 60%, #022014 100%);
            color: #ffffff;
            overflow: hidden;
            isolation: isolate;
        }
        [data-theme="dark"] .reg-hero {
            background: linear-gradient(180deg, #02120a 0%, #062316 60%, #021008 100%);
        }
        .reg-hero-aurora {
            position: absolute;
            inset: -40% -20%;
            pointer-events: none;
            z-index: -1;
            background:
                radial-gradient(circle at 25% 30%, rgba(52, 211, 153, 0.28), transparent 40%),
                radial-gradient(circle at 75% 25%, rgba(6, 182, 212, 0.22), transparent 42%),
                radial-gradient(circle at 50% 80%, rgba(245, 158, 11, 0.16), transparent 45%);
            filter: blur(60px);
            animation: auroraShift 16s ease-in-out infinite alternate;
        }
        @keyframes auroraShift {
            0% { transform: scale(1) rotate(0deg); opacity: 0.8; }
            100% { transform: scale(1.08) rotate(2deg) translateY(-2%); opacity: 1; }
        }
        .reg-hero-grid {
            position: absolute;
            inset: 0;
            background-size: 45px 45px;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
            pointer-events: none;
            z-index: -1;
            mask-image: radial-gradient(ellipse at center, rgba(0,0,0,1) 30%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse at center, rgba(0,0,0,1) 30%, transparent 80%);
        }

        .reg-hero-content {
            max-width: 780px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .reg-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 18px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #dcfce7;
            margin-bottom: 1.2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        .pulse-beacon {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: beaconPulse 2s infinite;
        }
        @keyframes beaconPulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        .reg-hero h1 {
            font-family: var(--font-sans);
            font-size: 3.2rem;
            font-weight: 900;
            letter-spacing: -0.035em;
            line-height: 1.1;
            margin-bottom: 0.8rem;
            background: linear-gradient(135deg, #ffffff 40%, #86efac 80%, #34d399 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .reg-hero p {
            font-size: 1.08rem;
            color: #cbd5e1;
            max-width: 620px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* JOURNEY STEP STRIP */
        .reg-journey {
            max-width: 880px;
            margin: -2.8rem auto 2.5rem;
            padding: 0 1.5rem;
            position: relative;
            z-index: 10;
        }
        .reg-steps-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-glass);
            border-radius: 22px;
            padding: 1.4rem 1.8rem;
            box-shadow: var(--shadow-glass);
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1rem;
            position: relative;
        }
        .reg-step-item {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
        }
        .reg-step-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: -8px;
            top: 50%;
            width: 16px;
            height: 1px;
            background: var(--border-glass);
        }
        .reg-step-num {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-display);
            font-size: 0.9rem;
            font-weight: 800;
            flex-shrink: 0;
            transition: all 0.25s;
        }
        .step-active .reg-step-num {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4);
        }
        .step-idle .reg-step-num {
            background: rgba(0, 0, 0, 0.05);
            color: var(--text-muted);
            border: 1px solid var(--border-glass);
        }
        [data-theme="dark"] .step-idle .reg-step-num {
            background: rgba(255, 255, 255, 0.05);
        }
        .reg-step-info {
            display: flex;
            flex-direction: column;
        }
        .reg-step-title {
            font-size: 0.82rem;
            font-weight: 800;
            color: var(--text-heading);
            line-height: 1.2;
        }
        .reg-step-desc {
            font-size: 0.7rem;
            color: var(--text-muted);
        }

        @media (max-width: 820px) {
            .reg-steps-card {
                grid-template-columns: repeat(2, 1fr);
                gap: 1rem;
            }
            .reg-step-item::after { display: none !important; }
        }
        @media (max-width: 480px) {
            .reg-steps-card { grid-template-columns: 1fr; }
        }

        /* MAIN REGISTRATION FORM CARD */
        .reg-main-wrap {
            max-width: 880px;
            margin: 0 auto 5rem;
            padding: 0 1.5rem;
            position: relative;
            z-index: 5;
        }
        .reg-form-card {
            background: var(--bg-card);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid var(--border-glass);
            border-radius: 28px;
            padding: 3rem 2.8rem;
            box-shadow: var(--shadow-glass), inset 0 1px 1px rgba(255, 255, 255, 0.6);
            position: relative;
            overflow: hidden;
            transition: border-color 0.3s;
        }
        [data-theme="dark"] .reg-form-card {
            box-shadow: var(--shadow-glass), inset 0 1px 1px rgba(255, 255, 255, 0.08);
        }

        /* Top card accent line */
        .reg-form-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981 0%, #06b6d4 50%, #f59e0b 100%);
        }

        /* FORM SECTION HEADERS */
        .form-section-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 2.2rem 0 1.4rem;
            padding-bottom: 0.7rem;
            border-bottom: 1px solid var(--border-glass);
        }
        .form-section-divider:first-of-type {
            margin-top: 0.5rem;
        }
        .form-section-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(16, 185, 129, 0.12);
            color: var(--emerald-600);
            flex-shrink: 0;
        }
        [data-theme="dark"] .form-section-icon {
            color: var(--emerald-400);
        }
        .form-section-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--text-heading);
            margin: 0;
            line-height: 1.2;
        }
        .form-section-subtitle {
            font-size: 0.78rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* FORM INPUT STYLES */
        .form-label {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--text-heading);
            margin-bottom: 0.45rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .form-label .required-dot {
            color: #ef4444;
            font-weight: 800;
            margin-left: 3px;
        }
        .form-label-hint {
            font-size: 0.74rem;
            font-weight: 500;
            color: var(--text-muted);
        }

        .input-group-luxury {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }
        .input-icon-luxury {
            position: absolute;
            left: 16px;
            pointer-events: none;
            color: var(--text-muted);
            transition: color 0.25s;
            z-index: 2;
        }

        .luxury-control {
            width: 100%;
            height: 52px;
            padding: 12px 16px 12px 48px;
            background: var(--bg-glass-input);
            border: 1.5px solid var(--border-glass);
            border-radius: 14px;
            font-family: var(--font-sans);
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-heading);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            outline: none;
        }
        textarea.luxury-control {
            height: auto;
            min-height: 110px;
            padding-left: 48px;
            padding-top: 14px;
            resize: vertical;
        }
        select.luxury-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 14px 10px;
            cursor: pointer;
        }

        .luxury-control:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.18), 0 8px 20px -6px rgba(16, 185, 129, 0.15);
            background: var(--bg-surface);
            transform: translateY(-1px);
        }
        .input-group-luxury:focus-within .input-icon-luxury {
            color: #10b981;
        }

        /* CONSENT BOX */
        .consent-box-luxury {
            background: rgba(16, 185, 129, 0.04);
            border: 1px solid var(--border-glass);
            border-radius: 18px;
            padding: 1.4rem 1.6rem;
            margin-top: 0.8rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        [data-theme="dark"] .consent-box-luxury {
            background: rgba(16, 185, 129, 0.06);
            border-color: rgba(255, 255, 255, 0.08);
        }
        .custom-check-row {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            cursor: pointer;
            user-select: none;
        }
        .custom-check-row input[type="checkbox"] {
            width: 20px;
            height: 20px;
            margin-top: 2px;
            border-radius: 6px;
            border: 1.5px solid #10b981;
            accent-color: #10b981;
            cursor: pointer;
            flex-shrink: 0;
        }
        .custom-check-text {
            font-size: 0.88rem;
            color: var(--text-body);
            line-height: 1.55;
            font-weight: 500;
        }

        /* SUBMIT BUTTON */
        .btn-submit-luxury {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            height: 56px;
            padding: 0 28px;
            border-radius: 16px;
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            color: #ffffff;
            font-family: var(--font-sans);
            font-size: 1.05rem;
            font-weight: 800;
            letter-spacing: -0.01em;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 20px -4px rgba(4, 120, 87, 0.35);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            margin-top: 2rem;
        }
        .btn-submit-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px -4px rgba(4, 120, 87, 0.45);
        }
        .btn-submit-luxury:hover::after {
            left: 120%;
        }

        /* FOOTER ACTIONS */
        .reg-card-footer {
            margin-top: 1.8rem;
            padding-top: 1.4rem;
            border-top: 1px solid var(--border-glass);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .reg-link-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: var(--emerald-600);
            font-size: 0.88rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.2s;
        }
        [data-theme="dark"] .reg-link-status {
            color: var(--emerald-400);
        }
        .reg-link-status:hover {
            transform: translateX(4px);
            text-decoration: underline;
        }

        @media (max-width: 640px) {
            .reg-hero h1 { font-size: 2.3rem; }
            .reg-form-card { padding: 2rem 1.4rem; border-radius: 22px; }
            .reg-card-footer { flex-direction: column; text-align: center; justify-content: center; }
        }
    </style>
</head>
<body>

    <!-- SPOTLIGHT -->
    <div id="gpaSpotlight"></div>

    <!-- NAVBAR -->
    @include('public.partials.navbar')

    <!-- HERO HEADER -->
    <header class="reg-hero">
        <div class="reg-hero-aurora"></div>
        <div class="reg-hero-grid"></div>

        <div class="reg-hero-content">
            <h1>Formulir Pendaftaran Calon Anggota</h1>
            <p>
                Generasi Pencinta Alam SMK Canda Bhirawa Pare. Awali perjalanan petualanganmu, latih ketahanan fisik dan mental, serta jalin persaudaraan abadi di alam bebas.
            </p>
        </div>
    </header>

    <!-- STEP PROGRESS GUIDE -->
    <div class="reg-journey">
        <div class="reg-steps-card">
            <div class="reg-step-item step-active">
                <div class="reg-step-num">1</div>
                <div class="reg-step-info">
                    <span class="reg-step-title">Pendaftaran</span>
                    <span class="reg-step-desc">Isi form & terima kode</span>
                </div>
            </div>
            <div class="reg-step-item step-idle">
                <div class="reg-step-num">2</div>
                <div class="reg-step-info">
                    <span class="reg-step-title">Pematerian</span>
                    <span class="reg-step-desc">Teori kepecintaalaman</span>
                </div>
            </div>
            <div class="reg-step-item step-idle">
                <div class="reg-step-num">3</div>
                <div class="reg-step-info">
                    <span class="reg-step-title">Diklat Ruang</span>
                    <span class="reg-step-desc">Uji wawasan & fisik</span>
                </div>
            </div>
            <div class="reg-step-item step-idle">
                <div class="reg-step-num">4</div>
                <div class="reg-step-info">
                    <span class="reg-step-title">Diklat SAR & NIA</span>
                    <span class="reg-step-desc">Pelantikan anggota resmi</span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN FORM SECTION -->
    <main class="reg-main-wrap">
        <div class="reg-form-card">
            @if($errors->any())
                <div class="alert alert-danger rounded-4 p-3 mb-4 d-flex align-items-start gap-3 border-0 shadow-sm" style="background: rgba(239, 68, 68, 0.12); color: #ef4444;">
                    <i data-lucide="alert-circle" style="width:22px;height:22px;flex-shrink:0;margin-top:2px;"></i>
                    <div>
                        <div class="fw-bold mb-1">Mohon periksa data yang dimasukkan:</div>
                        <ul class="mb-0 ps-3" style="font-size:0.9rem;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('public.candidates.store') }}" id="regCandidateForm">
                @csrf

                <!-- SECTION 1: IDENTITAS DIRI -->
                <div class="form-section-divider">
                    <div class="form-section-icon">
                        <i data-lucide="user" style="width:20px;height:20px;"></i>
                    </div>
                    <div>
                        <h2 class="form-section-title">1. Identitas Pribadi</h2>
                        <p class="form-section-subtitle">Masukkan data lengkap sesuai kartu pelajar atau akta kelahiran.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="nama">
                            <span>Nama Lengkap <span class="required-dot">*</span></span>
                        </label>
                        <div class="input-group-luxury">
                            <i data-lucide="user-check" class="input-icon-luxury" style="width:19px;height:19px;"></i>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" class="luxury-control" placeholder="Contoh: Muhammad Bintang Pratama" required>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="no_hp">
                            <span>Nomor WhatsApp <span class="required-dot">*</span></span>
                            <span class="form-label-hint">Aktif notifikasi</span>
                        </label>
                        <div class="input-group-luxury">
                            <i data-lucide="phone" class="input-icon-luxury" style="width:19px;height:19px;"></i>
                            <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" class="luxury-control" placeholder="Contoh: 0851XXXXXXXX" inputmode="tel" required>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="email">
                            <span>Alamat Email <span class="required-dot">*</span></span>
                            <span class="form-label-hint">Untuk info akun calon</span>
                        </label>
                        <div class="input-group-luxury">
                            <i data-lucide="mail" class="input-icon-luxury" style="width:19px;height:19px;"></i>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="luxury-control" placeholder="nama@email.com" required>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label" for="jenis_kelamin">
                            <span>Jenis Kelamin <span class="required-dot">*</span></span>
                        </label>
                        <div class="input-group-luxury">
                            <i data-lucide="users" class="input-icon-luxury" style="width:19px;height:19px;"></i>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="luxury-control" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-Laki" @selected(old('jenis_kelamin') === 'Laki-Laki')>Laki-Laki</option>
                                <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>Perempuan</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- SECTION 2: KELAHIRAN & DOMISILI -->
                <div class="form-section-divider">
                    <div class="form-section-icon" style="background: rgba(59, 130, 246, 0.12); color: #3b82f6;">
                        <i data-lucide="map-pin" style="width:20px;height:20px;"></i>
                    </div>
                    <div>
                        <h2 class="form-section-title">2. Kelahiran & Domisili</h2>
                        <p class="form-section-subtitle">Tempat asal dan alamat domisili tempat tinggal saat ini.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-4">
                        <label class="form-label" for="tempat_lahir">
                            <span>Tempat Lahir <span class="required-dot">*</span></span>
                        </label>
                        <div class="input-group-luxury">
                            <i data-lucide="building-2" class="input-icon-luxury" style="width:19px;height:19px;"></i>
                            <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir') }}" class="luxury-control" placeholder="Contoh: Kediri" required>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label" for="tanggal_lahir">
                            <span>Tanggal Lahir <span class="required-dot">*</span></span>
                        </label>
                        <div class="input-group-luxury">
                            <i data-lucide="calendar" class="input-icon-luxury" style="width:19px;height:19px;"></i>
                            <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="luxury-control" required>
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <label class="form-label" for="agama">
                            <span>Agama <span class="required-dot">*</span></span>
                        </label>
                        <div class="input-group-luxury">
                            <i data-lucide="shield" class="input-icon-luxury" style="width:19px;height:19px;"></i>
                            <input type="text" id="agama" name="agama" value="{{ old('agama', 'Islam') }}" class="luxury-control" placeholder="Islam / Kristen / dll" required>
                        </div>
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="alamat">
                            <span>Alamat Lengkap Tempat Tinggal <span class="required-dot">*</span></span>
                            <span class="form-label-hint">Nama desa, RT/RW, kecamatan, kabupaten</span>
                        </label>
                        <div class="input-group-luxury">
                            <i data-lucide="home" class="input-icon-luxury" style="width:19px;height:19px;top:18px;"></i>
                            <textarea id="alamat" name="alamat" rows="3" class="luxury-control" placeholder="Tuliskan alamat domisili lengkap..." required>{{ old('alamat') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- SECTION 3: MOTIVASI & KOMITMEN -->
                <div class="form-section-divider">
                    <div class="form-section-icon" style="background: rgba(245, 158, 11, 0.12); color: #f59e0b;">
                        <i data-lucide="heart-handshake" style="width:20px;height:20px;"></i>
                    </div>
                    <div>
                        <h2 class="form-section-title">3. Motivasi & Komitmen</h2>
                        <p class="form-section-subtitle">Alasan dan komitmenmu mengikuti rangkaian kegiatan kepencintaalaman.</p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label" for="motivasi">
                            <span>Motivasi Bergabung GPA <span class="required-dot">*</span></span>
                            <span class="form-label-hint">Jelaskan mengapa kamu ingin menjadi bagian dari GPA</span>
                        </label>
                        <div class="input-group-luxury">
                            <i data-lucide="message-square" class="input-icon-luxury" style="width:19px;height:19px;top:18px;"></i>
                            <textarea id="motivasi" name="motivasi" rows="4" class="luxury-control" placeholder="Ceritakan ketertarikanmu pada alam bebas, harapan belajar SAR/survival, atau alasan lainnya..." required>{{ old('motivasi') }}</textarea>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="consent-box-luxury">
                            <label class="custom-check-row" for="consent">
                                <input type="checkbox" name="consent" value="1" id="consent" required>
                                <span class="custom-check-text">
                                    <strong>Pernyataan Kesediaan:</strong> Saya bersedia mengikuti rangkaian materi ruang, latihan fisik kepanduan, Diklat SAR di alam terbuka, dan mematuhi kode etik Generasi Pencinta Alam SMK CB Pare.
                                </span>
                            </label>

                            <label class="custom-check-row" for="notification_consent">
                                <input type="checkbox" name="notification_consent" value="1" id="notification_consent" required>
                                <span class="custom-check-text">
                                    <strong>Persetujuan Notifikasi:</strong> Saya bersedia menerima informasi dan kode verifikasi pendaftaran melalui WhatsApp dan email resmi GPA.
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                <div id="registrationPreview" class="mt-4 p-4 rounded-4 border d-none" style="background:var(--surface-2, #f8fbf9);border-color:var(--border, #dfe8e2) !important;">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i data-lucide="eye" style="width:20px;height:20px;color:var(--accent, #0f7e4e);"></i>
                        <div>
                            <h3 class="h6 fw-bold mb-0">Preview Data Pendaftaran</h3>
                            <small class="text-body-secondary">Periksa kembali sebelum mengirim formulir.</small>
                        </div>
                    </div>
                    <div class="row g-2 small">
                        <div class="col-12 col-md-6"><span class="text-body-secondary">Nama</span><div id="previewNama" class="fw-bold">—</div></div>
                        <div class="col-12 col-md-6"><span class="text-body-secondary">WhatsApp</span><div id="previewNoHp" class="fw-bold">—</div></div>
                        <div class="col-12 col-md-6"><span class="text-body-secondary">Email</span><div id="previewEmail" class="fw-bold">—</div></div>
                        <div class="col-12 col-md-6"><span class="text-body-secondary">Jenis Kelamin</span><div id="previewGender" class="fw-bold">—</div></div>
                        <div class="col-12 col-md-4"><span class="text-body-secondary">Tempat Lahir</span><div id="previewBirthPlace" class="fw-bold">—</div></div>
                        <div class="col-12 col-md-4"><span class="text-body-secondary">Tanggal Lahir</span><div id="previewBirthDate" class="fw-bold">—</div></div>
                        <div class="col-12 col-md-4"><span class="text-body-secondary">Agama</span><div id="previewReligion" class="fw-bold">—</div></div>
                        <div class="col-12"><span class="text-body-secondary">Alamat</span><div id="previewAddress" class="fw-bold text-break">—</div></div>
                        <div class="col-12"><span class="text-body-secondary">Motivasi</span><div id="previewMotivation" class="fw-bold text-break">—</div></div>
                    </div>
                    <div class="alert alert-info border-0 rounded-3 mt-3 mb-0 small">Setelah dikirim, username login dan password awal akan tampil pada halaman konfirmasi.</div>
                </div>

                <button type="button" class="btn btn-outline-success w-100 rounded-3 py-3 fw-bold mt-3" id="btnPreviewReg">
                    <i data-lucide="eye" style="width:18px;height:18px;"></i> Tampilkan Preview Data
                </button>
                <button type="submit" class="btn-submit-luxury" id="btnSubmitReg">
                    <i data-lucide="send" style="width:20px;height:20px;"></i>
                    <span>Kirim Formulir Pendaftaran</span>
                </button>
            </form>

            <div class="reg-card-footer">
                <a href="{{ route('public.candidates.status') }}" class="reg-link-status">
                    <i data-lucide="search" style="width:16px;height:16px;"></i>
                    <span>Sudah mendaftar? Cek Status Pendaftaran Kamu</span>
                </a>
                <a href="{{ route('home') }}" class="text-body-secondary text-decoration-none" style="font-size:0.86rem;">
                    <span>&larr; Kembali ke Beranda</span>
                </a>
            </div>
        </div>
    </main>

    <!-- FOOTER -->
    @include('public.partials.footer')

    <script>
        lucide.createIcons();

        // Spotlight effect
        const spotlight = document.getElementById('gpaSpotlight');
        if (window.matchMedia('(pointer: fine)').matches && spotlight) {
            window.addEventListener('mousemove', (e) => {
                spotlight.style.setProperty('--x', e.clientX + 'px');
                spotlight.style.setProperty('--y', e.clientY + 'px');
            }, { passive: true });
        }

        // Live registration preview
        const previewButton = document.getElementById('btnPreviewReg');
        const previewPanel = document.getElementById('registrationPreview');
        const previewFields = {
            previewNama: 'nama', previewNoHp: 'no_hp', previewEmail: 'email', previewGender: 'jenis_kelamin',
            previewBirthPlace: 'tempat_lahir', previewBirthDate: 'tanggal_lahir', previewReligion: 'agama',
            previewAddress: 'alamat', previewMotivation: 'motivasi'
        };
        if (previewButton && previewPanel) {
            previewButton.addEventListener('click', () => {
                Object.entries(previewFields).forEach(([target, source]) => {
                    const input = document.getElementById(source);
                    document.getElementById(target).textContent = input?.value.trim() || '—';
                });
                previewPanel.classList.remove('d-none');
                previewPanel.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        }

        // Form UX submit feedback
        const form = document.getElementById('regCandidateForm');
        const btn = document.getElementById('btnSubmitReg');
        if (form && btn) {
            form.addEventListener('submit', () => {
                btn.disabled = true;
                btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Memproses Pendaftaran...`;
            });
        }
    </script>
</body>
</html>
