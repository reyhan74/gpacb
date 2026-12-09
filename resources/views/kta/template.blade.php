@php
    $settings = $settings ?? \App\Models\SiteSetting::current();
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>KTA {{ $member->nia }}</title>
    <style>
        @page {
            margin: 0px;
        }
        body {
            font-family: 'Helvetica', Arial, sans-serif;
            margin: 0px;
            padding: 0px;
            background-color: #ffffff;
            color: #000000;
            -webkit-print-color-adjust: exact;
        }
        .card-container {
            width: 242.64pt;  /* 85.6mm */
            height: 152.99pt; /* 53.98mm */
            position: relative;
            background: #b8b8b8;
            overflow: hidden;
            @if($settings->isCanvaMode() && ($canvaBgBase64 ?? null))
                background-image: url('{{ $canvaBgBase64 }}');
                background-size: cover;
                background-position: center;
            @endif
        }
        /* HEADER BAND — Dynamic Background */
        .card-container.canva-bg-mode .header-band,
        .card-container.canva-bg-mode .watermark,
        .card-container.canva-bg-mode .sign-section {
            display: none;
        }
        .card-container.canva-bg-mode .photo-box,
        .card-container.canva-bg-mode .data-table,
        .card-container.canva-bg-mode .sign-section {
            z-index: 2;
        }
        .header-band {
            background: linear-gradient(110deg, {{ $settings->getKtaHeaderBg() }} 0%, #e07a00 100%);
            height: 38pt;
            padding: 0px;
            color: #000000;
            position: relative;
            text-align: center;
            @if($settings->isCanvaMode())
                display: none;
            @endif
        }
        .header-logo-left {
            position: absolute;
            left: 5pt;
            top: 4pt;
            width: 30pt;
            height: 30pt;
        }
        .header-logo-right {
            position: absolute;
            right: 5pt;
            top: 4pt;
            width: 30pt;
            height: 30pt;
        }
        .header-text-container {
            margin-left: 36pt;
            margin-right: 36pt;
            padding-top: 2pt;
        }
        .header-title-1 {
            font-size: 7.6pt;
            font-weight: bold;
            color: #000000;
            letter-spacing: 0.3pt;
            line-height: 9pt;
            margin: 0;
            padding: 0;
        }
        .header-title-2 {
            font-size: 5.6pt;
            font-weight: bold;
            color: #000000;
            line-height: 7.2pt;
            margin: 0;
            padding: 0;
        }
        .header-title-3 {
            font-size: 3.8pt;
            color: #000000;
            line-height: 5.2pt;
            margin: 0;
            padding: 0;
        }
        .header-title-4 {
            font-size: 5pt;
            font-weight: bold;
            color: {{ $settings->getKtaTitle4Color() }};
            line-height: 6.5pt;
            margin: 0;
            padding: 0;
        }

        /* WATERMARK */
        .watermark {
            position: absolute;
            left: 78pt;
            top: 44pt;
            width: 90pt;
            height: 90pt;
            opacity: {{ $settings->getKtaWatermarkOpacity() }};
            z-index: 1;
            @if($settings->isCanvaMode())
                display: none;
            @endif
        }

        /* PAS FOTO (3x4) */
        .photo-box {
            position: absolute;
            left: 6pt;
            top: {{ $settings->isCanvaMode() ? '42pt' : '42pt' }};
            width: 50pt;
            height: 67pt;
            background-color: #1d4ed8;
            overflow: hidden;
            text-align: center;
            z-index: 2;
        }
        .photo-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .photo-placeholder {
            color: #ffffff;
            font-size: 6pt;
            font-weight: bold;
            margin-top: 26pt;
            line-height: 8pt;
        }

        /* DATA TABLE */
        .data-table {
            position: absolute;
            left: 60pt;
            top: 39pt;
            width: 178pt;
            font-size: 4.8pt;
            line-height: 6.8pt;
            border-collapse: collapse;
            z-index: 2;
        }
        .data-table td {
            vertical-align: top;
            padding: 0.4pt 0.8pt;
        }
        .col-label {
            width: 48pt;
            color: #000000;
            font-weight: bold;
            white-space: nowrap;
        }
        .col-sep {
            width: 3pt;
            text-align: center;
            font-weight: bold;
            color: #000000;
        }
        .col-val {
            color: #000000;
            font-weight: bold;
            word-break: break-word;
        }

        /* SIGNATURE SECTION */
        .sign-section {
            position: absolute;
            right: 6pt;
            bottom: 3pt;
            width: 90pt;
            text-align: center;
            font-size: 4.6pt;
            line-height: 5.8pt;
            z-index: 3;
        }
        .sign-date {
            color: #000000;
        }
        .sign-role {
            color: #000000;
            font-weight: 500;
        }
        .sign-img {
            height: 18pt;
            max-width: 60pt;
            margin-top: 1pt;
            margin-bottom: 2pt;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        .sign-spacer {
            height: 14pt;
        }
        .sign-name {
            font-weight: bold;
            text-decoration: underline;
            color: #000000;
        }
    </style>
</head>
<body>
    <div class="card-container @if($settings->isCanvaMode() && ($canvaBgBase64 ?? null)) canva-bg-mode @endif">
        {{-- HEADER BAND --}}
        <div class="header-band">
            @if($logoSmkBase64)
                <img src="{{ $logoSmkBase64 }}" class="header-logo-left" alt="Logo SMK">
            @endif

            <div class="header-text-container">
                <div class="header-title-1">{{ $settings->getKtaTitle1() }}</div>
                <div class="header-title-2">{{ $settings->getKtaTitle2() }}</div>
                <div class="header-title-3">{{ $settings->getKtaTitle3() }}</div>
                <div class="header-title-4">{{ $settings->getKtaTitle4() }}</div>
            </div>

            @if($logoGpaBase64)
                <img src="{{ $logoGpaBase64 }}" class="header-logo-right" alt="Logo GPA">
            @endif
        </div>

        {{-- WATERMARK --}}
        @if($watermarkBase64 ?? $logoGpaBase64)
            <img src="{{ $watermarkBase64 ?? $logoGpaBase64 }}" class="watermark" alt="Watermark">
        @endif

        {{-- PAS FOTO (3x4) --}}
        <div class="photo-box">
            @if($photoBase64)
                <img src="{{ $photoBase64 }}" class="photo-img">
            @else
                <div class="photo-placeholder">FOTO<br>3×4</div>
            @endif
        </div>

        {{-- DATA TABLE IDENTITAS RESMI --}}
        <table class="data-table">
            <tr>
                <td class="col-label">NAMA</td>
                <td class="col-sep">:</td>
                <td class="col-val">{{ strtoupper($member->nama) }}</td>
            </tr>
            <tr>
                <td class="col-label">NAMA LAP.</td>
                <td class="col-sep">:</td>
                <td class="col-val">{{ strtoupper($member->nama_lapangan ?: '-') }}</td>
            </tr>
            <tr>
                <td class="col-label">N.I.A</td>
                <td class="col-sep">:</td>
                <td class="col-val">{{ strtoupper($member->nia) }}</td>
            </tr>
            <tr>
                <td class="col-label">{{ in_array($member->tipe_anggota, ['pembina', 'pelatih'], true) ? 'NUPTK' : 'N.I.S' }}</td>
                <td class="col-sep">:</td>
                <td class="col-val">{{ strtoupper($member->nis ?: '-') }}</td>
            </tr>
            <tr>
                <td class="col-label">T.T.L.</td>
                <td class="col-sep">:</td>
                <td class="col-val">
                    {{ strtoupper($member->ttl_raw ?: (($member->tempat_lahir ? $member->tempat_lahir . ', ' : '') . ($member->tanggal_lahir ? $member->tanggal_lahir->translatedFormat('d F Y') : '-'))) }}
                </td>
            </tr>
            <tr>
                <td class="col-label">JENIS KELAMIN</td>
                <td class="col-sep">:</td>
                <td class="col-val">{{ strtoupper($member->jenis_kelamin) }}</td>
            </tr>
            <tr>
                <td class="col-label">NO. HP</td>
                <td class="col-sep">:</td>
                <td class="col-val">{{ $member->no_hp ?: '-' }}</td>
            </tr>
            <tr>
                <td class="col-label">AGAMA</td>
                <td class="col-sep">:</td>
                <td class="col-val">{{ strtoupper($member->agama) }}</td>
            </tr>
            <tr>
                <td class="col-label">ALAMAT</td>
                <td class="col-sep">:</td>
                <td class="col-val">{{ strtoupper($member->alamat ?: '-') }}</td>
            </tr>
        </table>

        {{-- PENGESAHAN PEMBINA --}}
        <div class="sign-section">
            <div class="sign-date">{{ $settings->getKtaSignCity() }}, {{ ($member->tanggal_pengesahan ?? now())->locale('id')->isoFormat('D MMMM Y') }}</div>
            <div class="sign-role">{{ $settings->getKtaSignRole() }}</div>
            @if($ttdBase64)
                <img src="{{ $ttdBase64 }}" class="sign-img" alt="TTD">
            @else
                <div class="sign-spacer"></div>
            @endif
            <div class="sign-name">{{ strtoupper($settings->getKtaSignName()) }}</div>
        </div>
    </div>
</body>
</html>
