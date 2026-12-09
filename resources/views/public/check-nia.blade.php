<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ $siteLogoUrl }}?v={{ $siteSettings->updated_at?->timestamp ?? time() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Nomor Induk Anggota (NIA) — GPA SMK CB Pare</title>
    <script>
        (function(){
            const t = localStorage.getItem('gpa-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@500;700;800&family=JetBrains+Mono:wght@500;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --font-sans: 'Plus Jakarta Sans', -apple-system, sans-serif;
            --font-display: 'Space Grotesk', var(--font-sans);
            --font-mono: 'JetBrains Mono', monospace;

            --bg-body: #f8fafc;
            --bg-surface: #ffffff;
            --bg-card: rgba(255, 255, 255, 0.95);
            --border-glass: rgba(226, 232, 240, 0.9);
            --border-glow: rgba(34, 197, 94, 0.35);

            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;

            --emerald-900: #064e3b;
            --emerald-700: #047857;
            --emerald-600: #059669;
            --emerald-500: #10b981;
            --emerald-400: #34d399;

            --shadow-glass: 0 20px 50px -10px rgba(0, 0, 0, 0.08);
            --shadow-glow: 0 0 40px -5px rgba(16, 185, 129, 0.25);
        }

        [data-theme="dark"] {
            --bg-body: #050a08;
            --bg-surface: #0a130f;
            --bg-card: rgba(10, 19, 15, 0.85);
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
        }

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

        /* HERO HEADER */
        .nia-hero {
            position: relative;
            padding: 8.5rem 1.5rem 5.5rem;
            text-align: center;
            background: linear-gradient(180deg, #022014 0%, #053b24 60%, #022014 100%);
            color: #ffffff;
            overflow: hidden;
            isolation: isolate;
        }
        [data-theme="dark"] .nia-hero {
            background: linear-gradient(180deg, #02120a 0%, #062316 60%, #021008 100%);
        }
        .nia-hero-aurora {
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
        .nia-hero-grid {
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

        .nia-hero-badge {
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

        .nia-hero h1 {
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
        .nia-hero p {
            font-size: 1.08rem;
            color: #cbd5e1;
            max-width: 620px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* CARD SHELL */
        .nia-shell {
            max-width: 800px;
            margin: -3rem auto 5rem;
            padding: 0 1.5rem;
            position: relative;
            z-index: 10;
        }

        .nia-card-luxury {
            background: var(--bg-card);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid var(--border-glass);
            border-radius: 28px;
            padding: 3rem 2.6rem;
            box-shadow: var(--shadow-glass);
            position: relative;
            overflow: hidden;
        }
        .nia-card-luxury::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981 0%, #06b6d4 50%, #f59e0b 100%);
        }

        /* SEARCH INPUT */
        .nia-search-wrap {
            position: relative;
            margin-bottom: 1.2rem;
        }
        .nia-search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            pointer-events: none;
            transition: color 0.25s;
        }
        .nia-search-input {
            width: 100%;
            height: 56px;
            padding: 12px 18px 12px 52px;
            border-radius: 16px;
            border: 1.5px solid var(--border-glass);
            background: var(--bg-surface);
            color: var(--text-heading);
            font-size: 1rem;
            font-weight: 600;
            outline: none;
            transition: all 0.25s;
        }
        .nia-search-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.18), 0 8px 24px -6px rgba(16, 185, 129, 0.2);
        }
        .nia-search-wrap:focus-within .nia-search-icon {
            color: #10b981;
        }

        .btn-verify-luxury {
            width: 100%;
            height: 54px;
            border-radius: 16px;
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            color: #ffffff;
            font-family: var(--font-sans);
            font-size: 1.02rem;
            font-weight: 800;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 10px 24px rgba(4, 120, 87, 0.35);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            transition: all 0.25s;
        }
        .btn-verify-luxury:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 32px rgba(4, 120, 87, 0.45);
        }

        /* RESULT LUXURY PASSPORT / KTA CARD */
        .result-kta-card {
            margin-top: 2.2rem;
            border-radius: 22px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(240, 253, 244, 0.85) 100%);
            border: 1px solid rgba(16, 185, 129, 0.35);
            padding: 2.4rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 45px -12px rgba(16, 185, 129, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.9);
        }
        [data-theme="dark"] .result-kta-card {
            background: linear-gradient(135deg, rgba(10, 22, 16, 0.9) 0%, rgba(6, 16, 12, 0.95) 100%);
            border-color: rgba(52, 211, 153, 0.4);
            box-shadow: 0 24px 50px -12px rgba(0, 0, 0, 0.6), inset 0 1px 0 rgba(255, 255, 255, 0.08);
        }
        .result-kta-card::after {
            content: '';
            position: absolute;
            top: -60px;
            right: -60px;
            width: 160px;
            height: 160px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.15), transparent 70%);
            pointer-events: none;
        }

        .result-badge-verified {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            background: #10b981;
            color: #ffffff;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4);
        }

        .kta-table-luxury {
            width: 100%;
            border-collapse: collapse;
        }
        .kta-table-luxury tr {
            border-bottom: 1px solid var(--border-glass);
        }
        .kta-table-luxury tr:last-child {
            border-bottom: none;
        }
        .kta-table-luxury td {
            padding: 12px 0;
            font-size: 0.95rem;
            vertical-align: middle;
        }
        .kta-table-luxury td:first-child {
            width: 160px;
            color: var(--text-muted);
            font-weight: 600;
        }
        .kta-table-luxury td:last-child {
            font-weight: 800;
            color: var(--text-heading);
        }

        .nia-code-pill {
            font-family: var(--font-mono);
            font-size: 1.15rem;
            font-weight: 800;
            color: #059669;
            background: rgba(16, 185, 129, 0.15);
            padding: 4px 12px;
            border-radius: 8px;
            display: inline-block;
        }
        [data-theme="dark"] .nia-code-pill {
            color: #34d399;
            background: rgba(52, 211, 153, 0.18);
        }

        .status-badge-active {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(16, 185, 129, 0.2);
            color: #047857;
            padding: 4px 12px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 800;
        }
        [data-theme="dark"] .status-badge-active {
            color: #86efac;
            background: rgba(34, 197, 94, 0.25);
        }

        .result-not-found-luxury {
            margin-top: 2.2rem;
            padding: 2.2rem;
            border-radius: 20px;
            background: rgba(239, 68, 68, 0.08);
            border: 1.5px solid rgba(239, 68, 68, 0.25);
            text-align: center;
        }

        @media (max-width: 640px) {
            .nia-hero h1 { font-size: 2.3rem; }
            .nia-card-luxury { padding: 2rem 1.4rem; border-radius: 22px; }
            .kta-table-luxury td { display: block; width: 100% !important; padding: 4px 0; }
            .kta-table-luxury tr { display: block; padding: 8px 0; }
        }
    </style>
</head>
<body>

    <div id="gpaSpotlight"></div>

    @include('public.partials.navbar')

    <!-- HERO HEADER -->
    <header class="nia-hero">
        <div class="nia-hero-aurora"></div>
        <div class="nia-hero-grid"></div>

        <div style="max-width:760px;margin:0 auto;position:relative;z-index:2;">
            <div class="nia-hero-badge">
                <span class="pulse-beacon"></span>
                <span>Pangkalan Data Keanggotaan</span>
            </div>
            <h1>Verifikasi Nomor Induk Anggota (NIA)</h1>
            <p>
                Layanan validasi integritas status keanggotaan resmi Generasi Pencinta Alam SMK Canda Bhirawa Pare.
            </p>
        </div>
    </header>

    <!-- CARD MAIN -->
    <main class="nia-shell">
        <div class="nia-card-luxury">
            <form method="GET" action="{{ route('public.check-nia') }}">
                <div class="nia-search-wrap">
                    <i data-lucide="search" class="nia-search-icon" style="width:20px;height:20px;"></i>
                    <input type="text" name="q" placeholder="Masukkan Nomor NIA, NIS, atau Nama Lengkap..." value="{{ $search }}" class="nia-search-input" required autofocus>
                </div>

                <button type="submit" class="btn-verify-luxury">
                    <i data-lucide="badge-check" style="width:20px;height:20px;"></i>
                    <span>Verifikasi Data Keanggotaan</span>
                </button>
            </form>

            @if($search)
                @if($result)
                    <div class="result-kta-card">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <div class="result-badge-verified mb-0">
                                <i data-lucide="check-circle-2" style="width:16px;height:16px;"></i>
                                <span>Data Anggota Terverifikasi Resmi</span>
                                <span class="visually-hidden">DATA ANGGOTA RESMI TERDAFTAR</span>
                            </div>
                            <span class="badge rounded-pill px-3 py-2" style="background:rgba(234,88,12,0.12);color:#ea580c;font-weight:800;font-size:0.76rem;letter-spacing:0.06em;">
                                DIKLAT SAR & KTA TERBIT
                            </span>
                        </div>

                        <table class="kta-table-luxury">
                            <tr>
                                <td>Nomor NIA</td>
                                <td>
                                    <span class="nia-code-pill">{{ $result->nia }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td>Nama Anggota</td>
                                <td style="font-size:1.1rem;letter-spacing:-0.01em;">{{ strtoupper($result->nama) }}</td>
                            </tr>
                            <tr>
                                <td>Nama Lapangan / Rimba</td>
                                <td>
                                    <span style="color:#ea580c;font-weight:800;">
                                        {{ $result->nama_lapangan ? '"'.$result->nama_lapangan.'"' : '-' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td>Angkatan</td>
                                <td>{{ $result->angkatan ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td>Status Keanggotaan</td>
                                <td>
                                    <span class="status-badge-active">
                                        <i data-lucide="shield-check" style="width:14px;height:14px;"></i>
                                        <span>ANGGOTA AKTIF</span>
                                    </span>
                                </td>
                            </tr>
                        </table>
                    </div>
                @else
                    <div class="result-not-found-luxury">
                        <div style="width:52px;height:52px;border-radius:14px;background:rgba(239,68,68,0.15);display:inline-flex;align-items:center;justify-content:center;color:#ef4444;margin-bottom:1rem;">
                            <i data-lucide="alert-octagon" style="width:28px;height:28px;"></i>
                        </div>
                        <h3 class="h5 fw-bold mb-2 text-danger">Data Anggota Tidak Ditemukan</h3>
                        <p class="text-body-secondary mb-0" style="max-width:520px;margin:0 auto;font-size:0.92rem;">
                            Nomor identitas atau nama "<strong>{{ $search }}</strong>" tidak tercatat dalam database resmi GPA SMK Canda Bhirawa Pare. Pastikan ejaan atau format nomor sesuai.
                        </p>
                    </div>
                @endif
            @endif

            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <a href="{{ route('public.candidates.create') }}" class="text-success text-decoration-none fw-bold small">
                    <i data-lucide="user-plus" style="width:15px;height:15px;display:inline;vertical-align:-2px;"></i>
                    Belum menjadi anggota? Daftar Calon Anggota
                </a>
                <a href="{{ route('home') }}" class="text-body-secondary text-decoration-none small">
                    &larr; Kembali ke Beranda
                </a>
            </div>
        </div>
    </main>

    @include('public.partials.footer')

    <script>
        lucide.createIcons();

        const spotlight = document.getElementById('gpaSpotlight');
        if (window.matchMedia('(pointer: fine)').matches && spotlight) {
            window.addEventListener('mousemove', (e) => {
                spotlight.style.setProperty('--x', e.clientX + 'px');
                spotlight.style.setProperty('--y', e.clientY + 'px');
            }, { passive: true });
        }
    </script>
</body>
</html>
