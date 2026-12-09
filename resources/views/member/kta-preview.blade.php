<x-layouts.manage title="Kartu Tanda Anggota (KTA) Digital — GPA">
    @php $siteSettings = $siteSettings ?? \App\Models\SiteSetting::current(); @endphp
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
        .btn-luxury-action {
            background: #ffffff;
            color: #065f46 !important;
            border: none;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-luxury-action:hover {
            background: #f0fdf4;
            color: #047857 !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18);
        }

        /* ==========================================================================
           EXACT PHYSICAL KTA (CR80 RATIO: 85.6mm x 53.98mm)
           ========================================================================== */
        .kta-wrap {
            width: 100%;
            max-width: 640px;
            margin: 0 auto;
        }
        .kta-card {
            width: 100%;
            aspect-ratio: 85.6 / 53.98;
            background: #ffffff;
            border-radius: clamp(6px, 1.2vw, 12px);
            overflow: hidden;
            box-shadow: 0 16px 36px -10px rgba(0,0,0,0.22), 0 0 0 1px rgba(0,0,0,0.12);
            display: flex;
            flex-direction: column;
            font-family: 'Arial', 'Helvetica Neue', sans-serif;
            position: relative;
            color: #000000;
        }

        /* CANVA MODE: background penuh, hanya overlay data anggota */
        .kta-card.canva-bg-mode .kta-header,
        .kta-card.canva-bg-mode .kta-watermark,
        .kta-card.canva-bg-mode .kta-sign-wrapper {
            display: none;
        }
        .kta-card.canva-bg-mode .kta-body {
            background: transparent;
            padding-top: 26%;
        }

        /* HEADER BAND — Solid Bright Orange */
        .kta-card .kta-header {
            background: linear-gradient(110deg, {{ $siteSettings->getKtaHeaderBg() }} 0%, #e07a00 100%);
            flex: 0 0 24.5%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.5% 2.5%;
            color: #000000;
            position: relative;
            z-index: 2;
        }
        .kta-card .kta-header-logo-left {
            width: clamp(28px, 6.5vw, 48px);
            height: clamp(28px, 6.5vw, 48px);
            object-fit: contain;
            flex-shrink: 0;
        }
        .kta-card .kta-header-logo-right {
            width: clamp(28px, 6.5vw, 48px);
            height: clamp(28px, 6.5vw, 48px);
            object-fit: contain;
            flex-shrink: 0;
        }
        .kta-card .kta-header-text {
            flex-grow: 1;
            text-align: center;
            padding: 0 6px;
            line-height: 1.15;
        }
        .kta-card .kh-t1 {
            font-size: clamp(9px, 2.1vw, 16px);
            font-weight: 900;
            letter-spacing: 0.04em;
            color: #000000;
            margin: 0;
        }
        .kta-card .kh-t2 {
            font-size: clamp(7px, 1.55vw, 12px);
            font-weight: 800;
            color: #000000;
            margin: 1px 0 0;
            letter-spacing: 0.01em;
        }
        .kta-card .kh-t3 {
            font-size: clamp(4.5px, 1.05vw, 8px);
            font-weight: 500;
            color: #000000;
            margin: 1px 0 0;
        }
        .kta-card .kh-t4 {
            font-size: clamp(6px, 1.35vw, 10.5px);
            font-weight: 900;
            color: {{ $siteSettings->getKtaTitle4Color() }};
            margin: 1px 0 0;
            letter-spacing: 0.05em;
        }

        /* WATERMARK BACKGROUND */
        .kta-card .kta-watermark {
            position: absolute;
            left: 50%;
            top: 61%;
            transform: translate(-50%, -50%);
            width: clamp(140px, 32vw, 240px);
            height: clamp(140px, 32vw, 240px);
            object-fit: contain;
            opacity: {{ $siteSettings->getKtaWatermarkOpacity() }};
            pointer-events: none;
            z-index: 1;
        }

        /* BODY SECTION */
        .kta-card .kta-body {
            flex: 1 1 auto;
            display: flex;
            gap: 3%;
            padding: 2.2% 3.2% 1.5%;
            min-height: 0;
            position: relative;
            z-index: 2;
            background: #b8b8b8;
        }

        /* PAS FOTO 3x4 (LATAR BIRU SOLID KHAS ID SEKOLAH) */
        .kta-card .kta-photo {
            flex: 0 0 23%;
            aspect-ratio: 3 / 4;
            overflow: hidden;
            background: #1d4ed8; /* Biru solid pas foto */
            display: grid;
            place-items: center;
            align-self: flex-start;
            box-shadow: 0 1px 3px rgba(0,0,0,0.18);
        }
        .kta-card .kta-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .kta-card .kta-photo .photo-ph {
            color: #ffffff;
            font-size: clamp(7px, 1.3vw, 11px);
            font-weight: 800;
            text-align: center;
            line-height: 1.3;
        }

        /* DATA IDENTITAS TABEL */
        .kta-card .kta-info {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: flex-start;
        }
        .kta-card .kta-table {
            width: 100%;
            border-collapse: collapse;
            font-size: clamp(6.8px, 1.4vw, 11px);
            line-height: 1.38;
            color: #000000;
        }
        .kta-card .kta-table td {
            padding: clamp(0px, 0.15vw, 1.5px) clamp(1px, 0.3vw, 2.5px);
            vertical-align: top;
            font-weight: 800;
        }
        .kta-card .kta-table .td-label {
            width: 32%;
            white-space: nowrap;
            color: #000000;
        }
        .kta-card .kta-table .td-sep {
            width: 3%;
            text-align: center;
            color: #000000;
        }
        .kta-card .kta-table .td-val {
            color: #000000;
            word-break: break-word;
        }

        /* PENGESAHAN PEMBINA — KANAN BAWAH */
        .kta-card .kta-sign-wrapper {
            position: absolute;
            right: 3%;
            bottom: 2.5%;
            width: clamp(105px, 23vw, 170px);
            text-align: center;
            font-size: clamp(5.2px, 1.1vw, 8.5px);
            line-height: 1.25;
            color: #000000;
            z-index: 3;
        }
        .kta-card .kta-sign-date {
            color: #000000;
            font-weight: 600;
        }
        .kta-card .kta-sign-role {
            color: #000000;
            font-weight: 600;
        }
        .kta-card .kta-sign-img {
            height: clamp(20px, 4.2vw, 34px);
            max-width: 85%;
            object-fit: contain;
            margin: 1px auto 2px;
            display: block;
        }
        .kta-card .kta-sign-spacer {
            height: clamp(18px, 4vw, 30px);
        }
        .kta-card .kta-sign-name {
            font-weight: 900;
            text-decoration: underline;
            color: #000000;
            letter-spacing: 0.02em;
        }

        @media print {
            body * { visibility: hidden; }
            .kta-card, .kta-card * { visibility: visible; }
            .kta-card {
                position: fixed; left: 0; top: 0;
                width: 85.6mm !important; height: 53.98mm !important;
                aspect-ratio: auto;
                box-shadow: none; border: none; border-radius: 0;
            }
            @page { size: 85.6mm 53.98mm; margin: 0; }
        }
    </style>

    <!-- EXECUTIVE HERO HEADER -->
    <div class="card rounded-4 p-4 p-md-5 mb-4 luxury-hero text-white">
        <div class="position-absolute end-0 bottom-0 p-3 d-none d-xl-block" style="pointer-events: none; opacity: 0.04; transform: translate(15%, 25%); z-index: 0;">
            <i data-lucide="id-card" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="pe-lg-3">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="shield-check" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Identitas Digital Resmi
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            Standar ISO CR80 Fisik
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Kartu Tanda Anggota (KTA) Digital
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Format presisi sesuai Kartu Tanda Anggota cetak resmi GPA SMK Canda Bhirawa Pare. Unduh dokumen PDF resolusi tinggi atau cetak langsung dari browser Anda.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                    <a href="{{ route('member.kta.download') }}" class="btn btn-luxury-action d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold">
                        <i data-lucide="download" style="width: 16px; height: 16px"></i>
                        <span>Unduh KTA PDF</span>
                    </a>
                    <button onclick="window.print()" class="btn d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-white border border-white-50" style="background: rgba(255, 255, 255, 0.12); font-size: 0.88rem; transition: all 0.2s ease;">
                        <i data-lucide="printer" style="width: 16px; height: 16px"></i>
                        <span>Cetak Langsung</span>
                    </button>
                    <a href="{{ route('member.dashboard') }}" class="btn d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2.5 fw-bold text-white border border-white-50" style="background: rgba(255, 255, 255, 0.12); font-size: 0.88rem;">
                        <i data-lucide="arrow-left" style="width: 16px; height: 16px"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3 luxury-card" style="background: rgba(16,185,129,0.14); color: #065f46;">
            <i data-lucide="check-circle-2" style="width: 22px; height: 22px; flex-shrink: 0; color: #10b981;"></i>
            <div class="fw-bold">{{ session('success') }}</div>
        </div>
    @endif

    <!-- KTA CARD CONTAINER -->
    <div class="card bg-body luxury-card p-4 p-md-5 mb-4 position-relative overflow-hidden">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #ea580c, #f59e0b);"></div>

        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h5 class="fw-bold text-body mb-1" style="letter-spacing: -0.01em;">Pratinjau KTA Fisik Presisi</h5>
                <p class="text-body-secondary small mb-0">Rasio kartu CR80 (8,56 × 5,398 cm) — Header oranye solid, logo SMK & GPA, watermark, dan pengesahan resmi.</p>
            </div>
            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold" style="font-size: 0.74rem;">
                Terbit & Sah
            </span>
        </div>

        <div class="kta-wrap py-2">
            <div class="kta-card @if($siteSettings->isCanvaMode()) canva-bg-mode @endif" @if($siteSettings->isCanvaMode() && $siteSettings->getKtaBackgroundUrl()) style="background-image: url('{{ $siteSettings->getKtaBackgroundUrl() }}'); background-size: cover; background-position: center;" @endif>
                {{-- 1. HEADER BAND PERSIS FISIK --}}
                @if(!$siteSettings->isCanvaMode())
                <div class="kta-header">
                    <img src="{{ $siteSettings->getKtaLogoLeftUrl() }}" alt="Logo SMK" class="kta-header-logo-left">

                    <div class="kta-header-text">
                        <div class="kh-t1">{{ $siteSettings->getKtaTitle1() }}</div>
                        <div class="kh-t2">{{ $siteSettings->getKtaTitle2() }}</div>
                        <div class="kh-t3">{{ $siteSettings->getKtaTitle3() }}</div>
                        <div class="kh-t4">{{ $siteSettings->getKtaTitle4() }}</div>
                    </div>

                    <img src="{{ $siteSettings->getKtaLogoRightUrl() }}" alt="Logo GPA" class="kta-header-logo-right">
                </div>

                {{-- 2. WATERMARK RESMI DI TENGAH --}}
                <img src="{{ $siteSettings->getKtaWatermarkUrl() }}" alt="Watermark" class="kta-watermark">
                @endif

                {{-- 3. BODY: PAS FOTO & TABEL DATA --}}
                <div class="kta-body" @if($siteSettings->isCanvaMode()) style="padding-top: 26%;" @endif>
                    <div class="kta-photo">
                        @if($photoUrl)
                            <img src="{{ $photoUrl }}" alt="Foto {{ $member->nama }}">
                        @else
                            <span class="photo-ph">FOTO<br>3×4</span>
                        @endif
                    </div>

                    <div class="kta-info">
                        <table class="kta-table">
                            <tr>
                                <td class="td-label">NAMA</td>
                                <td class="td-sep">:</td>
                                <td class="td-val">{{ strtoupper($member->nama) }}</td>
                            </tr>
                            <tr>
                                <td class="td-label">NAMA LAP.</td>
                                <td class="td-sep">:</td>
                                <td class="td-val">{{ strtoupper($member->nama_lapangan ?: '-') }}</td>
                            </tr>
                            <tr>
                                <td class="td-label">N.I.A</td>
                                <td class="td-sep">:</td>
                                <td class="td-val">{{ strtoupper($member->nia) }}</td>
                            </tr>
                            <tr>
                                <td class="td-label">{{ in_array($member->tipe_anggota, ['pembina', 'pelatih'], true) ? 'NUPTK' : 'N.I.S' }}</td>
                                <td class="td-sep">:</td>
                                <td class="td-val">{{ strtoupper($member->nis ?: '-') }}</td>
                            </tr>
                            <tr>
                                <td class="td-label">T.T.L.</td>
                                <td class="td-sep">:</td>
                                <td class="td-val">
                                    {{ strtoupper($member->ttl_raw ?: (($member->tempat_lahir ? $member->tempat_lahir . ', ' : '') . ($member->tanggal_lahir ? $member->tanggal_lahir->translatedFormat('d F Y') : '-'))) }}
                                </td>
                            </tr>
                            <tr>
                                <td class="td-label">JENIS KELAMIN</td>
                                <td class="td-sep">:</td>
                                <td class="td-val">{{ strtoupper($member->jenis_kelamin) }}</td>
                            </tr>
                            <tr>
                                <td class="td-label">NO. HP</td>
                                <td class="td-sep">:</td>
                                <td class="td-val">{{ $member->no_hp ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td class="td-label">AGAMA</td>
                                <td class="td-sep">:</td>
                                <td class="td-val">{{ strtoupper($member->agama) }}</td>
                            </tr>
                            <tr>
                                <td class="td-label">ALAMAT</td>
                                <td class="td-sep">:</td>
                                <td class="td-val">{{ strtoupper($member->alamat ?: '-') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                {{-- 4. PENGESAHAN PEMBINA DI KANAN BAWAH --}}
                <div class="kta-sign-wrapper">
                    <div class="kta-sign-date">{{ $siteSettings->getKtaSignCity() }}, {{ ($member->tanggal_pengesahan ?? now())->locale('id')->isoFormat('D MMMM Y') }}</div>
                    <div class="kta-sign-role">{{ $siteSettings->getKtaSignRole() }}</div>
                    <img src="{{ $siteSettings->getKtaSignatureUrl() }}" class="kta-sign-img" alt="TTD">
                    <div class="kta-sign-name">{{ strtoupper($siteSettings->getKtaSignName()) }}</div>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <span class="badge bg-body-tertiary text-body-secondary border border-body-subtle rounded-pill px-3 py-1 font-monospace" style="font-size: 0.72rem;">
                Dimensi ISO/IEC 7810 ID-1 CR80 (85.60 mm × 53.98 mm)
            </span>
        </div>
    </div>

    <!-- INSTRUCTIONAL CARD -->
    <div class="card bg-body luxury-card p-4">
        <div class="d-flex align-items-start gap-3">
            <span class="rounded-3 p-2 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                <i data-lucide="info" style="width: 20px; height: 20px;"></i>
            </span>
            <div class="small text-body-secondary" style="line-height: 1.65;">
                <strong class="text-body d-block mb-1">Panduan Penggunaan KTA Digital:</strong>
                Kartu Tanda Anggota di atas menggunakan standar internasional ID CR80 (8,56 × 5,398 cm). Dokumen ini sah sebagai tanda pengenal resmi dalam ekspedisi, kegiatan perizinan alam bebas, dan verifikasi anggota organisasi. Jika pas foto 3×4 belum tampil atau nomor kontak Anda berubah, silakan perbarui melalui menu <a href="{{ route('member.profile') }}" class="text-success fw-bold text-decoration-none">Ubah Data & Kontak &rarr;</a>.
            </div>
        </div>
    </div>
</x-layouts.manage>
