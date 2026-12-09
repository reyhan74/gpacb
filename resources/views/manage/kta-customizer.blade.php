<x-layouts.manage title="Editor Desain KTA (Studio Canva) — GPA">
    <style>
        .luxury-hero {
            background: linear-gradient(135deg, #022c22 0%, #064e3b 50%, #047857 100%);
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px -15px rgba(4, 120, 87, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            animation: luxuryEntrance 0.6s cubic-bezier(0.16, 1, 0.3, 1) backwards;
        }
        .luxury-card {
            border: 1px solid rgba(226, 232, 240, 0.8);
            border-radius: 1.25rem;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.04);
            animation: luxuryEntrance 0.6s cubic-bezier(0.16, 1, 0.3, 1) backwards;
        }
        [data-bs-theme="dark"] .luxury-card {
            border-color: rgba(255, 255, 255, 0.08);
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.3);
        }
        @keyframes luxuryEntrance {
            0% { opacity: 0; transform: translateY(16px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .btn-luxury-submit {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            box-shadow: 0 6px 18px -4px rgba(16, 185, 129, 0.4);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-luxury-submit:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px -4px rgba(16, 185, 129, 0.55);
        }

        /* MODE TOGGLE SWITCH */
        .mode-switcher {
            background: linear-gradient(135deg, rgba(15,23,42,0.06), rgba(15,23,42,0.03));
            border-radius: 1rem;
            padding: 0.5rem;
            display: flex;
            gap: 0.35rem;
        }
        [data-bs-theme="dark"] .mode-switcher {
            background: linear-gradient(135deg, rgba(255,255,255,0.06), rgba(255,255,255,0.03));
        }
        .mode-btn {
            border: none;
            background: transparent;
            padding: 0.55rem 1.2rem;
            border-radius: 0.75rem;
            font-weight: 700;
            font-size: 0.82rem;
            color: var(--bs-body-color);
            cursor: pointer;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            align-items: center;
            gap: 0.45rem;
            white-space: nowrap;
        }
        .mode-btn.active {
            background: #ffffff;
            color: #059669;
            box-shadow: 0 4px 15px -3px rgba(0,0,0,0.12);
        }
        [data-bs-theme="dark"] .mode-btn.active {
            background: rgba(16, 185, 129, 0.15);
            color: #6ee7b7;
        }

        /* CANVA DROP ZONE */
        .canva-dropzone {
            border: 2px dashed rgba(16, 185, 129, 0.4);
            border-radius: 1rem;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: rgba(16, 185, 129, 0.03);
            position: relative;
        }
        .canva-dropzone:hover, .canva-dropzone.dragover {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.08);
            transform: scale(1.01);
        }
        .canva-dropzone .drop-icon {
            width: 48px;
            height: 48px;
            color: #10b981;
            margin-bottom: 0.75rem;
        }
        .canva-preview-container {
            position: relative;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 10px 30px -5px rgba(0,0,0,0.2);
        }
        .canva-preview-container img {
            width: 100%;
            display: block;
        }
        .canva-remove-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            z-index: 5;
        }

        /* LIVE CANVA CANVAS STYLING */
        .canva-sticky-preview {
            position: sticky;
            top: 90px;
            z-index: 10;
        }
        .kta-live-card {
            width: 100%;
            aspect-ratio: 85.6 / 53.98;
            background: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 20px 45px -10px rgba(0,0,0,0.28), 0 0 0 1px rgba(0,0,0,0.12);
            display: flex;
            flex-direction: column;
            font-family: 'Arial', 'Helvetica Neue', sans-serif;
            position: relative;
            color: #000000;
            transition: all 0.2s ease;
        }

        /* CANVA BG MODE — full background image card */
        .kta-live-card.canva-bg-mode {
            background: transparent;
        }
        .kta-live-canva-background {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 0;
            pointer-events: none;
        }
        .kta-live-card.canva-bg-mode .kta-live-header,
        .kta-live-card.canva-bg-mode .kta-live-watermark,
        .kta-live-card.canva-bg-mode .kta-live-sign {
            display: none;
        }
        .kta-live-card.canva-bg-mode .kta-live-body {
            background: transparent;
            padding-top: 26%;
        }
        .kta-live-card.canva-bg-mode .kta-live-photo,
        .kta-live-card.canva-bg-mode .kta-live-info {
            position: relative;
            z-index: 2;
        }
        .canva-background-error {
            position: absolute;
            inset: 0;
            z-index: 1;
            display: none;
            place-items: center;
            padding: 1rem;
            text-align: center;
            color: #991b1b;
            background: #fee2e2;
            font-size: 0.78rem;
            font-weight: 700;
        }
        .kta-live-card.canva-background-failed .canva-background-error {
            display: grid;
        }

        .kta-live-header {
            background: linear-gradient(110deg, {{ $settings->getKtaHeaderBg() }} 0%, #e07a00 100%);
            flex: 0 0 24.5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5% 2.5%;
            color: #000000;
            position: relative;
            z-index: 2;
            transition: background 0.2s ease;
        }
        .kta-live-logo-left, .kta-live-logo-right {
            width: clamp(28px, 6vw, 44px);
            height: clamp(28px, 6vw, 44px);
            object-fit: contain;
            flex-shrink: 0;
        }
        .kta-live-header-text {
            flex-grow: 1;
            text-align: center;
            padding: 0 4px;
            line-height: 1.15;
        }
        .live-t1 { font-size: clamp(8px, 1.9vw, 14px); font-weight: 900; letter-spacing: 0.04em; color: #000000; margin: 0; }
        .live-t2 { font-size: clamp(6px, 1.4vw, 10.5px); font-weight: 800; color: #000000; margin: 1px 0 0; }
        .live-t3 { font-size: clamp(4.2px, 0.95vw, 7.5px); font-weight: 500; color: #000000; margin: 1px 0 0; }
        .live-t4 { font-size: clamp(5.5px, 1.25vw, 9.5px); font-weight: 900; color: {{ $settings->getKtaTitle4Color() }}; margin: 1px 0 0; letter-spacing: 0.05em; transition: color 0.2s ease; }

        .kta-live-watermark {
            position: absolute;
            left: 50%;
            top: 61%;
            transform: translate(-50%, -50%);
            width: clamp(120px, 28vw, 220px);
            height: clamp(120px, 28vw, 220px);
            object-fit: contain;
            opacity: {{ $settings->getKtaWatermarkOpacity() }};
            pointer-events: none;
            z-index: 1;
            transition: opacity 0.15s ease;
        }

        .kta-live-body {
            flex: 1 1 auto;
            display: flex;
            gap: 3%;
            padding: 2.2% 3.2% 1.5%;
            min-height: 0;
            position: relative;
            z-index: 2;
            background: #b8b8b8;
        }
        .kta-live-photo {
            flex: 0 0 23%;
            aspect-ratio: 3 / 4;
            overflow: hidden;
            background: #1d4ed8;
            display: grid;
            place-items: center;
            align-self: flex-start;
            box-shadow: 0 1px 3px rgba(0,0,0,0.18);
        }
        .kta-live-photo img { width: 100%; height: 100%; object-fit: cover; }
        .kta-live-photo .ph { color: #ffffff; font-size: clamp(7px, 1.3vw, 10px); font-weight: 800; text-align: center; }

        .kta-live-info {
            flex: 1;
            min-width: 0;
        }
        .kta-live-table {
            width: 100%;
            border-collapse: collapse;
            font-size: clamp(6.2px, 1.3vw, 10px);
            line-height: 1.36;
            color: #000000;
        }
        .kta-live-table td {
            padding: clamp(0px, 0.15vw, 1.5px) clamp(1px, 0.25vw, 2px);
            vertical-align: top;
            font-weight: 800;
        }
        .kta-live-table .l { width: 33%; white-space: nowrap; }
        .kta-live-table .s { width: 3%; text-align: center; }

        .kta-live-sign {
            position: absolute;
            right: 3%;
            bottom: 2%;
            width: clamp(95px, 20vw, 150px);
            text-align: center;
            font-size: clamp(4.8px, 1vw, 8px);
            line-height: 1.25;
            color: #000000;
            z-index: 3;
        }
        .live-sign-date { font-weight: 600; }
        .live-sign-role { font-weight: 600; }
        .live-sign-img {
            height: clamp(18px, 3.8vw, 30px);
            max-width: 85%;
            object-fit: contain;
            margin: 1px auto 2px;
            display: block;
        }
        .live-sign-name { font-weight: 900; text-decoration: underline; letter-spacing: 0.02em; }

        /* GUIDE STEPS */
        .canva-guide-step {
            background: rgba(16, 185, 129, 0.06);
            border-radius: 0.75rem;
            padding: 0.85rem 1rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            transition: all 0.2s ease;
        }
        .canva-guide-step:hover {
            background: rgba(16, 185, 129, 0.12);
            transform: translateX(4px);
        }
        .step-number {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.75rem;
            flex-shrink: 0;
        }
        [data-bs-theme="dark"] .canva-guide-step {
            background: rgba(16, 185, 129, 0.08);
        }
    </style>

    <!-- EXECUTIVE HERO HEADER -->
    <div class="card rounded-4 p-4 p-md-5 mb-4 luxury-hero text-white">
        <div class="position-absolute end-0 bottom-0 p-3 d-none d-xl-block" style="pointer-events: none; opacity: 0.04; transform: translate(15%, 25%); z-index: 0;">
            <i data-lucide="palette" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="pe-lg-3">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="sparkles" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Visual Template Studio
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            Real-Time WYSIWYG
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold" style="font-size: 0.72rem; background: rgba(139, 92, 246, 0.25); color: #c4b5fd; backdrop-filter: blur(8px);">
                            <i data-lucide="upload" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Canva Import
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Editor Desain KTA (Studio Canva)
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Desain kartu secara interaktif dengan pratinjau langsung, atau impor desain dari <strong class="text-white">Canva</strong> — upload gambar kartu hasil export Canva (PNG/JPG) sebagai latar belakang penuh, data anggota otomatis overlay di atasnya.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                    <form method="POST" action="{{ route('manage.kta-customizer.reset') }}" onsubmit="return confirm('Kembalikan seluruh template KTA ke pengaturan standar fisik asli? Mode juga dikembalikan ke Standard.')">
                        @csrf
                        <button type="submit" class="btn btn-outline-light d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold" style="font-size: 0.88rem;">
                            <i data-lucide="rotate-ccw" style="width: 16px; height: 16px;"></i>
                            <span>Reset ke Default Fisik</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3 luxury-card" style="background: rgba(16,185,129,0.14); color: #065f46;">
            <i data-lucide="check-circle-2" style="width: 22px; height: 22px; flex-shrink: 0; color: #10b981;"></i>
            <div class="fw-bold">{{ session('status') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-start gap-3 luxury-card" style="background: rgba(239, 68, 68, 0.12); color: #b91c1c;">
            <i data-lucide="alert-circle" style="width: 22px; height: 22px; flex-shrink: 0; margin-top: 2px;"></i>
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- MODE TOGGLE: Standard vs Canva Import -->
    <div class="card bg-body luxury-card p-3 mb-4">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2.5">
                <span class="rounded-3 p-2 bg-info-subtle text-info d-inline-flex" style="width: 38px; height: 38px;">
                    <i data-lucide="toggle-left" style="width: 18px; height: 18px;"></i>
                </span>
                <div>
                    <h6 class="fw-bold mb-0 text-body">Mode Desain Template</h6>
                    <small class="text-body-secondary">Pilih cara membuat kartu: manual interaktif atau impor desain dari Canva.</small>
                </div>
            </div>
            <div class="mode-switcher">
                <button type="button" class="mode-btn {{ ($settings->kta_layout_mode ?? 'standard') === 'standard' ? 'active' : '' }}" onclick="switchMode('standard')" id="modeStandardBtn">
                    <i data-lucide="sliders-horizontal" style="width: 15px; height: 15px;"></i>
                    Standard Editor
                </button>
                <button type="button" class="mode-btn {{ ($settings->kta_layout_mode ?? 'standard') === 'canva_bg' ? 'active' : '' }}" onclick="switchMode('canva_bg')" id="modeCanvaBtn">
                    <i data-lucide="image-plus" style="width: 15px; height: 15px;"></i>
                    Impor dari Canva
                </button>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- ==========================================
             LEFT COLUMN: LIVE CANVA STICKY CANVAS
             ========================================== -->
        <div class="col-12 col-xl-5">
            <div class="canva-sticky-preview">
                <div class="card bg-body luxury-card p-4 p-md-4 mb-3 position-relative overflow-hidden">
                    <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #f97316, #10b981, #06b6d4);"></div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle p-1.5 bg-danger-subtle text-danger d-inline-flex" style="animation: pulse 1.5s infinite;">
                                <i data-lucide="radio" style="width: 14px; height: 14px;"></i>
                            </span>
                            <span class="small fw-bold text-body">Pratinjau Langsung (Live Canvas)</span>
                        </div>
                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-0.5 font-monospace" style="font-size: 0.68rem;" id="modeBadge">
                            {{ ($settings->kta_layout_mode ?? 'standard') === 'canva_bg' ? '🎨 Canva BG' : 'CR80 (85.6 × 54 mm)' }}
                        </span>
                    </div>

                    <!-- THE LIVE KTA CARD -->
                    <div class="kta-live-card {{ ($settings->kta_layout_mode ?? 'standard') === 'canva_bg' ? 'canva-bg-mode' : '' }}" id="cardContainer"
                         @if($settings->isCanvaMode() && $settings->getKtaBackgroundUrl())
                             style="background-image: url('{{ $settings->getKtaBackgroundUrl() }}');"
                         @endif
                    >
                        @if($settings->isCanvaMode() && $settings->getKtaBackgroundUrl())
                            <img src="{{ $settings->getKtaBackgroundUrl() }}" alt="Background Canva" class="kta-live-canva-background" id="liveCanvaBackground" onerror="handleCanvaBackgroundError()" onload="handleCanvaBackgroundLoad()">
                        @endif
                        <div class="canva-background-error" id="canvaBackgroundError">Background Canva gagal dimuat. Periksa file lalu upload ulang.</div>
                        {{-- HEADER --}}
                        <div class="kta-live-header" id="liveHeaderBand">
                            <img id="liveLogoLeft" src="{{ $settings->getKtaLogoLeftUrl() }}" alt="Logo Kiri" class="kta-live-logo-left">

                            <div class="kta-live-header-text">
                                <div class="live-t1" id="liveText1">{{ $settings->getKtaTitle1() }}</div>
                                <div class="live-t2" id="liveText2">{{ $settings->getKtaTitle2() }}</div>
                                <div class="live-t3" id="liveText3">{{ $settings->getKtaTitle3() }}</div>
                                <div class="live-t4" id="liveText4">{{ $settings->getKtaTitle4() }}</div>
                            </div>

                            <img id="liveLogoRight" src="{{ $settings->getKtaLogoRightUrl() }}" alt="Logo Kanan" class="kta-live-logo-right">
                        </div>

                        {{-- WATERMARK --}}
                        <img id="liveWatermark" src="{{ $settings->getKtaWatermarkUrl() }}" alt="Watermark" class="kta-live-watermark">

                        {{-- BODY --}}
                        <div class="kta-live-body">
                            <div class="kta-live-photo">
                                @if($sampleMember->foto && file_exists(storage_path('app/public/'.$sampleMember->foto)))
                                    <img src="{{ '/storage/' . ltrim($sampleMember->foto, '/') }}" alt="{{ $sampleMember->nama }}">
                                @else
                                    <div class="ph">FOTO<br>3×4</div>
                                @endif
                            </div>

                            <div class="kta-live-info">
                                <table class="kta-live-table">
                                    <tr><td class="l">NAMA</td><td class="s">:</td><td>{{ strtoupper($sampleMember->nama) }}</td></tr>
                                    <tr><td class="l">NAMA LAP.</td><td class="s">:</td><td>{{ strtoupper($sampleMember->nama_lapangan ?: '-') }}</td></tr>
                                    <tr><td class="l">N.I.A</td><td class="s">:</td><td>{{ strtoupper($sampleMember->nia) }}</td></tr>
                                    <tr><td class="l">N.I.S</td><td class="s">:</td><td>{{ strtoupper($sampleMember->nis ?: '-') }}</td></tr>
                                    <tr><td class="l">T.T.L.</td><td class="s">:</td><td>{{ strtoupper($sampleMember->ttl_raw ?: 'KEDIRI, 22 MARET 2009') }}</td></tr>
                                    <tr><td class="l">JENIS KELAMIN</td><td class="s">:</td><td>{{ strtoupper($sampleMember->jenis_kelamin) }}</td></tr>
                                    <tr><td class="l">NO. HP</td><td class="s">:</td><td>{{ $sampleMember->no_hp ?: '-' }}</td></tr>
                                    <tr><td class="l">AGAMA</td><td class="s">:</td><td>{{ strtoupper($sampleMember->agama) }}</td></tr>
                                    <tr><td class="l">ALAMAT</td><td class="s">:</td><td>{{ strtoupper($sampleMember->alamat ?: '-') }}</td></tr>
                                </table>
                            </div>
                        </div>

                        {{-- SIGNATURE --}}
                        <div class="kta-live-sign">
                            <div class="live-sign-date"><span id="liveSignCity">{{ $settings->getKtaSignCity() }}</span>, {{ now()->locale('id')->isoFormat('D MMMM Y') }}</div>
                            <div class="live-sign-role" id="liveSignRole">{{ $settings->getKtaSignRole() }}</div>
                            <img id="liveSignatureImg" src="{{ $settings->getKtaSignatureUrl() }}" class="live-sign-img" alt="TTD">
                            <div class="live-sign-name" id="liveSignName">{{ strtoupper($settings->getKtaSignName()) }}</div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 mt-3">
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 d-inline-flex align-items-center gap-2" onclick="downloadKtaPng()">
                            <i data-lucide="download" style="width: 14px; height: 14px;"></i>
                            Unduh PNG
                        </button>
                        <span class="text-body-secondary small" style="font-size: 0.72rem;">
                            <i data-lucide="eye" style="width: 12px; height: 12px; display: inline;"></i> Preview merespons seketika.
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             RIGHT COLUMN: STUDIO CONTROLS (TABS/SECTIONS)
             ========================================== -->
        <div class="col-12 col-xl-7">
            <div class="card bg-body luxury-card p-4 p-md-5 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

                <form method="POST" action="{{ route('manage.kta-customizer.update') }}" enctype="multipart/form-data" id="ktaForm">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="kta_layout_mode" id="inputLayoutMode" value="{{ old('kta_layout_mode', $settings->kta_layout_mode ?? 'standard') }}">

                    <!-- ================================
                         CANVA IMPORT PANEL (hidden by default if standard)
                         ================================ -->
                    <div id="canvaPanel" style="{{ ($settings->kta_layout_mode ?? 'standard') === 'canva_bg' ? '' : 'display: none;' }}">
                        <div class="d-flex align-items-center gap-2.5 mb-3 pb-2 border-bottom">
                            <span class="rounded-3 p-2 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: rgba(139, 92, 246, 0.12); color: #8b5cf6;">
                                <i data-lucide="figma" style="width: 18px; height: 18px;"></i>
                            </span>
                            <div>
                                <h5 class="fw-bold mb-0 text-body">Impor Desain dari Canva</h5>
                                <small class="text-body-secondary">Upload gambar latar belakang kartu hasil desain Canva. Data anggota otomatis tertampil di atasnya.</small>
                            </div>
                        </div>

                        <!-- CANVA GUIDE STEPS -->
                        <div class="d-flex flex-column gap-2 mb-4">
                            <div class="canva-guide-step">
                                <span class="step-number">1</span>
                                <div>
                                    <div class="fw-bold small text-body">Buka Canva → Buat Desain Baru</div>
                                    <small class="text-body-secondary">Pilih ukuran kustom <span class="font-monospace fw-bold text-body">856 × 540 piksel</span> (rasio kartu CR80)</small>
                                </div>
                            </div>
                            <div class="canva-guide-step">
                                <span class="step-number">2</span>
                                <div>
                                    <div class="fw-bold small text-body">Desain Header, Logo, & Dekorasi</div>
                                    <small class="text-body-secondary">Atur warna, logo, teks instansi, watermark, border — seluruh elemen visual header dan latar. <strong>Kosongkan area body tengah-kanan</strong> (tempat data anggota otomatis muncul).</small>
                                </div>
                            </div>
                            <div class="canva-guide-step">
                                <span class="step-number">3</span>
                                <div>
                                    <div class="fw-bold small text-body">Download sebagai PNG</div>
                                    <small class="text-body-secondary">Klik <strong>Bagikan → Unduh → PNG</strong> dengan kualitas tinggi. Ukuran maks. 5 MB.</small>
                                </div>
                            </div>
                            <div class="canva-guide-step">
                                <span class="step-number">4</span>
                                <div>
                                    <div class="fw-bold small text-body">Upload di bawah ini</div>
                                    <small class="text-body-secondary">Gambar Canva akan menjadi latar belakang penuh kartu. Data biodata, foto, dan tanda tangan anggota di-overlay otomatis.</small>
                                </div>
                            </div>
                        </div>

                        <!-- DROPZONE -->
                        <div class="canva-dropzone mb-4" id="canvaDropzone" onclick="document.getElementById('canvaBgInput').click()">
                            @if($settings->isCanvaMode() && $settings->getKtaBackgroundUrl())
                                <div class="canva-preview-container" id="canvaPreviewContainer">
                                    <img src="{{ $settings->getKtaBackgroundUrl() }}" alt="Canva BG" id="canvaPreviewImg">
                                    <div class="pt-2 text-end">
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill d-inline-flex align-items-center gap-1" onclick="event.stopPropagation(); removeCanvaBg()">
                                            <i data-lucide="x" style="width: 14px; height: 14px;"></i> Hapus background
                                        </button>
                                    </div>
                                </div>
                            @else
                                <div id="canvaDropContent">
                                    <i data-lucide="upload-cloud" class="drop-icon d-block mx-auto"></i>
                                    <div class="fw-bold text-body mb-1">Seret & lepaskan file PNG/JPG hasil Canva</div>
                                    <small class="text-body-secondary">atau klik di sini untuk memilih file · Maks. 5 MB · Ukuran ideal: 856 × 540 px</small>
                                </div>
                                <div class="canva-preview-container d-none" id="canvaPreviewContainer">
                                    <button type="button" class="btn btn-sm btn-danger rounded-pill canva-remove-btn d-flex align-items-center gap-1" onclick="event.stopPropagation(); removeCanvaBg()">
                                        <i data-lucide="x" style="width: 14px; height: 14px;"></i> Hapus
                                    </button>
                                    <img src="" alt="Preview" id="canvaPreviewImg">
                                </div>
                            @endif
                        </div>
                        <input type="file" name="canva_background" id="canvaBgInput" accept="image/png,image/jpeg,image/webp" class="d-none" onchange="handleCanvaFile(this)">
                        <input type="hidden" name="remove_canva_background" id="removeCanvaBgFlag" value="0">

                        <div class="alert border-0 rounded-3 p-3 small d-flex gap-2" style="background: rgba(139, 92, 246, 0.08); color: #7c3aed;">
                            <i data-lucide="info" style="width: 16px; height: 16px; flex-shrink: 0; margin-top: 2px;"></i>
                            <div>
                                <strong>Tips:</strong> Mode Canva tetap menampilkan foto anggota, biodata, dan tanda tangan di atas gambar latar.
                                Pastikan desain Canva menyisakan area kosong di bagian <strong>body tengah-kanan</strong> dan <strong>kanan bawah</strong> untuk data overlay.
                            </div>
                        </div>

                        <hr class="my-4">
                    </div>

                    <!-- ================================
                         STANDARD EDITOR PANEL
                         ================================ -->
                    <div id="standardPanel" style="{{ ($settings->kta_layout_mode ?? 'standard') === 'canva_bg' ? 'display: none;' : '' }}">

                        <!-- SECTION 1: HEADER & WARNA -->
                        <div class="d-flex align-items-center gap-2.5 mb-3 pb-2 border-bottom">
                            <span class="rounded-3 p-2 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i data-lucide="layout" style="width: 18px; height: 18px;"></i>
                            </span>
                            <div>
                                <h5 class="fw-bold mb-0 text-body">1. Header Teks & Warna</h5>
                                <small class="text-body-secondary">Warna latar header kartu dan 4 baris teks instansi.</small>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-bold text-body">Warna Latar Header *</label>
                                <div class="d-flex gap-2 align-items-center">
                                    <input type="color" name="kta_header_bg" id="input_header_bg" class="form-control form-control-color p-1" style="width: 60px; height: 38px;" value="{{ old('kta_header_bg', $settings->getKtaHeaderBg()) }}" oninput="updateHeaderBg(this.value)">
                                    <input type="text" id="input_header_bg_text" class="form-control font-monospace form-control-sm" value="{{ old('kta_header_bg', $settings->getKtaHeaderBg()) }}" oninput="updateHeaderBg(this.value)">
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-bold text-body">Warna Teks Baris 4 (Lokasi) *</label>
                                <div class="d-flex gap-2 align-items-center">
                                    <input type="color" name="kta_title_4_color" id="input_title_4_color" class="form-control form-control-color p-1" style="width: 60px; height: 38px;" value="{{ old('kta_title_4_color', $settings->getKtaTitle4Color()) }}" oninput="updateTitle4Color(this.value)">
                                    <input type="text" id="input_title_4_color_text" class="form-control font-monospace form-control-sm" value="{{ old('kta_title_4_color', $settings->getKtaTitle4Color()) }}" oninput="updateTitle4Color(this.value)">
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-body">Teks Baris 1 (Judul Kartu) *</label>
                                <input type="text" name="kta_title_1" id="input_t1" class="form-control fw-bold" value="{{ old('kta_title_1', $settings->getKtaTitle1()) }}" required oninput="updateT1(this.value)">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-body">Teks Baris 2 (Nama Organisasi) *</label>
                                <input type="text" name="kta_title_2" id="input_t2" class="form-control fw-bold" value="{{ old('kta_title_2', $settings->getKtaTitle2()) }}" required oninput="updateT2(this.value)">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-body">Teks Baris 3 (Alamat & Website) *</label>
                                <input type="text" name="kta_title_3" id="input_t3" class="form-control" value="{{ old('kta_title_3', $settings->getKtaTitle3()) }}" required oninput="updateT3(this.value)">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-body">Teks Baris 4 (Kota Instansi) *</label>
                                <input type="text" name="kta_title_4" id="input_t4" class="form-control fw-bold" value="{{ old('kta_title_4', $settings->getKtaTitle4()) }}" required oninput="updateT4(this.value)">
                            </div>
                        </div>

                        <!-- SECTION 2: LOGO & WATERMARK -->
                        <div class="d-flex align-items-center gap-2.5 mb-3 pb-2 border-bottom">
                            <span class="rounded-3 p-2 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                <i data-lucide="image" style="width: 18px; height: 18px;"></i>
                            </span>
                            <div>
                                <h5 class="fw-bold mb-0 text-body">2. Logo Sekolah, Organisasi & Watermark</h5>
                                <small class="text-body-secondary">Unggah logo kustom (PNG transparan disarankan) atau gunakan bawaan.</small>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-bold text-body">Logo Kiri (Sekolah / Lembaga)</label>
                                <input type="file" name="logo_left" accept="image/*" class="form-control form-control-sm" onchange="previewLogoLeft(this)">
                                @if($settings->kta_logo_left_path)
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="checkbox" name="remove_logo_left" value="1" id="rm_ll">
                                        <label class="form-check-label small text-danger" for="rm_ll">Hapus logo kustom (gunakan logo default)</label>
                                    </div>
                                @endif
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-bold text-body">Logo Kanan (Organisasi / Ekstrakurikuler)</label>
                                <input type="file" name="logo_right" accept="image/*" class="form-control form-control-sm" onchange="previewLogoRight(this)">
                                @if($settings->kta_logo_right_path)
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="checkbox" name="remove_logo_right" value="1" id="rm_lr">
                                        <label class="form-check-label small text-danger" for="rm_lr">Hapus logo kustom (gunakan logo default)</label>
                                    </div>
                                @endif
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label small fw-bold text-body">Logo Watermark (Tengah Kartu)</label>
                                <input type="file" name="watermark" accept="image/*" class="form-control form-control-sm" onchange="previewWatermark(this)">
                                @if($settings->kta_watermark_path)
                                    <div class="form-check mt-1">
                                        <input class="form-check-input" type="checkbox" name="remove_watermark" value="1" id="rm_wm">
                                        <label class="form-check-label small text-danger" for="rm_wm">Hapus watermark kustom (gunakan logo GPA)</label>
                                    </div>
                                @endif
                            </div>

                            <div class="col-12 col-md-6">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label small fw-bold text-body">Opasitas Watermark (Transparansi)</label>
                                    <span class="badge bg-secondary-subtle text-secondary font-monospace" id="opacity_label">{{ $settings->getKtaWatermarkOpacity() }}</span>
                                </div>
                                <input type="range" name="kta_watermark_opacity" min="0.02" max="0.30" step="0.01" class="form-range mt-1" value="{{ old('kta_watermark_opacity', $settings->getKtaWatermarkOpacity()) }}" oninput="updateWatermarkOpacity(this.value)">
                                <div class="d-flex justify-content-between small text-body-secondary font-monospace" style="font-size: 0.68rem;">
                                    <span>Samar (0.02)</span>
                                    <span>Ideal (0.09)</span>
                                    <span>Tebal (0.30)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- SECTION 3: PENGESAHAN & TANDA TANGAN (ALWAYS VISIBLE) -->
                    <div class="d-flex align-items-center gap-2.5 mb-3 pb-2 border-bottom">
                        <span class="rounded-3 p-2 bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i data-lucide="pen-tool" style="width: 18px; height: 18px;"></i>
                        </span>
                        <div>
                            <h5 class="fw-bold mb-0 text-body" id="signSectionTitle">{{ ($settings->kta_layout_mode ?? 'standard') === 'canva_bg' ? 'Pengesahan & Overlay Data' : '3. Pengesahan & Tanda Tangan Pembina' }}</h5>
                            <small class="text-body-secondary">Kota pengesahan, jabatan penandatangan, nama terang, dan gambar tanda tangan digital.</small>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold text-body">Kota Pengesahan *</label>
                            <input type="text" name="kta_sign_city" id="input_sign_city" class="form-control" value="{{ old('kta_sign_city', $settings->getKtaSignCity()) }}" required oninput="updateSignCity(this.value)">
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold text-body">Jabatan Penandatangan *</label>
                            <input type="text" name="kta_sign_role" id="input_sign_role" class="form-control" value="{{ old('kta_sign_role', $settings->getKtaSignRole()) }}" required oninput="updateSignRole(this.value)">
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold text-body">Nama Terang Pembina *</label>
                            <input type="text" name="kta_sign_name" id="input_sign_name" class="form-control fw-bold" value="{{ old('kta_sign_name', $settings->getKtaSignName()) }}" required oninput="updateSignName(this.value)">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-body">
                                <span>Unggah Tanda Tangan Baru (PNG Transparan)</span>
                                <span class="text-body-secondary fw-normal float-end small">Maks. 2 MB</span>
                            </label>
                            <input type="file" name="signature" accept="image/png,image/webp,image/svg+xml" class="form-control form-control-sm" onchange="previewSignature(this)">
                            @if($settings->kta_signature_path)
                                <div class="form-check mt-1">
                                    <input class="form-check-input" type="checkbox" name="remove_signature" value="1" id="rm_sig">
                                    <label class="form-check-label small text-danger" for="rm_sig">Hapus tanda tangan kustom (kembali ke tanda tangan default)</label>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <button type="submit" class="btn btn-luxury-submit px-4 py-2.5 rounded-3 fw-bold d-inline-flex align-items-center gap-2">
                            <i data-lucide="save" style="width: 17px; height: 17px;"></i>
                            <span>Simpan Perubahan Desain KTA</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- LIVE CANVA JAVASCRIPT REAL-TIME ENGINE -->
    <script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
    <script>
        async function downloadKtaPng() {
            const card = document.getElementById('cardContainer');
            if (!card || typeof html2canvas === 'undefined') {
                alert('Fitur unduh PNG belum siap.');
                return;
            }

            const canvas = await html2canvas(card, {
                backgroundColor: null,
                useCORS: true,
                allowTaint: false,
                scale: 2,
                logging: false,
            });
            const link = document.createElement('a');
            link.download = `kta-template-${currentMode === 'canva_bg' ? 'canva' : 'standard'}.png`;
            link.href = canvas.toDataURL('image/png');
            link.click();
        }

        let currentMode = '{{ old('kta_layout_mode', $settings->kta_layout_mode ?? 'standard') }}';
        const savedCanvaBackground = @json($settings->getKtaBackgroundUrl());

        function handleCanvaBackgroundLoad() {
            document.getElementById('cardContainer')?.classList.remove('canva-background-failed');
        }

        function handleCanvaBackgroundError() {
            document.getElementById('cardContainer')?.classList.add('canva-background-failed');
        }

        function applyCanvaBackground() {
            const card = document.getElementById('cardContainer');
            if (!card) return;

            const background = savedCanvaBackground || document.getElementById('canvaPreviewImg')?.src;
            if (background) {
                card.style.backgroundImage = `url("${background}")`;
                card.style.backgroundSize = 'cover';
                card.style.backgroundPosition = 'center';
                card.style.backgroundRepeat = 'no-repeat';
            }
        }

        function switchMode(mode) {
            currentMode = mode;
            document.getElementById('inputLayoutMode').value = mode;

            // Toggle button active state
            document.getElementById('modeStandardBtn').classList.toggle('active', mode === 'standard');
            document.getElementById('modeCanvaBtn').classList.toggle('active', mode === 'canva_bg');

            // Toggle panels
            document.getElementById('standardPanel').style.display = mode === 'standard' ? '' : 'none';
            document.getElementById('canvaPanel').style.display = mode === 'canva_bg' ? '' : 'none';

            // Toggle card mode
            const card = document.getElementById('cardContainer');
            card.classList.toggle('canva-bg-mode', mode === 'canva_bg');

            // Update badge
            document.getElementById('modeBadge').textContent = mode === 'canva_bg' ? '🎨 Canva BG' : 'CR80 (85.6 × 54 mm)';

            // Update section title
            document.getElementById('signSectionTitle').textContent = mode === 'canva_bg'
                ? 'Pengesahan & Overlay Data'
                : '3. Pengesahan & Tanda Tangan Pembina';

            if (mode === 'canva_bg') applyCanvaBackground();

            // Re-init Lucide icons
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }

        if (currentMode === 'canva_bg') {
            applyCanvaBackground();
        }

        // STANDARD MODE FUNCTIONS
        function updateHeaderBg(val) {
            document.getElementById('liveHeaderBand').style.background = val;
            document.getElementById('input_header_bg').value = val;
            document.getElementById('input_header_bg_text').value = val;
        }

        function updateTitle4Color(val) {
            document.getElementById('liveText4').style.color = val;
            document.getElementById('input_title_4_color').value = val;
            document.getElementById('input_title_4_color_text').value = val;
        }

        function updateT1(val) { document.getElementById('liveText1').textContent = val || 'KARTU TANDA ANGGOTA'; }
        function updateT2(val) { document.getElementById('liveText2').textContent = val || 'GENERASI PECINTA ALAM SMK CANDA BHIRAWA'; }
        function updateT3(val) { document.getElementById('liveText3').textContent = val || 'Jl. Mayjen Mas Isman Tulungrejo - Pare - Kediri website : https://smkcbpare.sch.id'; }
        function updateT4(val) { document.getElementById('liveText4').textContent = val || 'PARE - KEDIRI'; }

        function updateWatermarkOpacity(val) {
            document.getElementById('liveWatermark').style.opacity = val;
            document.getElementById('opacity_label').textContent = val;
        }

        function updateSignCity(val) { document.getElementById('liveSignCity').textContent = val || 'Pare'; }
        function updateSignRole(val) { document.getElementById('liveSignRole').textContent = val || 'Pembina GPA SMK CB'; }
        function updateSignName(val) { document.getElementById('liveSignName').textContent = (val || 'RICKY HIDAYAT, S.Pd').toUpperCase(); }

        function previewLogoLeft(input) {
            const file = input.files?.[0];
            if (file) document.getElementById('liveLogoLeft').src = URL.createObjectURL(file);
        }

        function previewLogoRight(input) {
            const file = input.files?.[0];
            if (file) document.getElementById('liveLogoRight').src = URL.createObjectURL(file);
        }

        function previewWatermark(input) {
            const file = input.files?.[0];
            if (file) document.getElementById('liveWatermark').src = URL.createObjectURL(file);
        }

        function previewSignature(input) {
            const file = input.files?.[0];
            if (file) document.getElementById('liveSignatureImg').src = URL.createObjectURL(file);
        }

        // CANVA BACKGROUND FUNCTIONS
        function handleCanvaFile(input) {
            const file = input.files?.[0];
            if (!file) return;

            const url = URL.createObjectURL(file);

            // Show preview
            const container = document.getElementById('canvaPreviewContainer');
            const img = document.getElementById('canvaPreviewImg');
            const dropContent = document.getElementById('canvaDropContent');

            img.src = url;
            container.classList.remove('d-none');
            if (dropContent) dropContent.style.display = 'none';

            // Apply to live card as an explicit image layer
            const card = document.getElementById('cardContainer');
            let background = document.getElementById('liveCanvaBackground');
            if (!background) {
                background = document.createElement('img');
                background.id = 'liveCanvaBackground';
                background.className = 'kta-live-canva-background';
                background.alt = 'Background Canva';
                card.prepend(background);
            }
            background.onload = handleCanvaBackgroundLoad;
            background.onerror = handleCanvaBackgroundError;
            background.src = url;
            card.style.backgroundImage = 'none';

            // Reset remove flag
            document.getElementById('removeCanvaBgFlag').value = '0';
        }

        function removeCanvaBg() {
            const container = document.getElementById('canvaPreviewContainer');
            const dropContent = document.getElementById('canvaDropContent');
            const input = document.getElementById('canvaBgInput');

            container.classList.add('d-none');
            if (dropContent) dropContent.style.display = '';
            input.value = '';

            // Remove from live card
            const background = document.getElementById('liveCanvaBackground');
            if (background) background.remove();
            document.getElementById('cardContainer').style.backgroundImage = '';

            // Set remove flag
            document.getElementById('removeCanvaBgFlag').value = '1';
        }

        // DRAG & DROP
        const dropzone = document.getElementById('canvaDropzone');
        if (dropzone) {
            dropzone.addEventListener('dragover', e => {
                e.preventDefault();
                dropzone.classList.add('dragover');
            });
            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('dragover');
            });
            dropzone.addEventListener('drop', e => {
                e.preventDefault();
                dropzone.classList.remove('dragover');
                const file = e.dataTransfer?.files?.[0];
                if (file && file.type.startsWith('image/')) {
                    const input = document.getElementById('canvaBgInput');
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    input.files = dt.files;
                    handleCanvaFile(input);
                }
            });
        }
    </script>
</x-layouts.manage>
