<x-layouts.manage title="Dashboard Superadmin — GPA">
    <!-- HERO EXECUTIVE BANNER -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #022c22 0%, #064e3b 50%, #047857 100%); color: #ffffff;">
        <div class="position-absolute end-0 bottom-0 p-3 d-none d-xl-block" style="pointer-events: none; opacity: 0.04; transform: translate(15%, 25%); z-index: 0;">
            <i data-lucide="shield-check" style="width: 220px; height: 220px;"></i>
        </div>

        <div class="card-body p-4 p-md-5 position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7;">
                            <i data-lucide="shield" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Panel Kendali Pusat
                        </span>
                        <span class="badge rounded-pill px-3 py-1 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            Superadmin Access
                        </span>
                        <span class="text-white-50 small ms-1">
                            <i data-lucide="calendar" style="width: 13px; height: 13px; display: inline; vertical-align: -2px;"></i>
                            {{ now()->translatedFormat('l, d F Y') }}
                        </span>
                    </div>

                    <h2 class="fw-bold mb-1" style="font-size: clamp(1.5rem, 3vw, 2.1rem); letter-spacing: -0.03em;">
                        Selamat datang kembali, {{ auth()->user()->name }}!
                    </h2>
                    <p class="mb-0 text-white-50" style="max-width: 650px; font-size: 0.95rem; line-height: 1.6;">
                        Pusat pengelolaan terintegrasi anggota, penerimaan calon (PAB), publikasi kegiatan, arsip KTA digital, dan pemeliharaan sistem website GPA SMK CB Pare.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manage.members.create') }}" class="btn btn-light d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-success shadow-sm" style="font-size: 0.88rem;">
                        <i data-lucide="user-plus" style="width: 17px; height: 17px"></i>
                        <span>+ Anggota Baru</span>
                    </a>
                    <a href="{{ route('manage.contents.create') }}" class="btn d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-white border border-white-50" style="background: rgba(255, 255, 255, 0.12); font-size: 0.88rem;">
                        <i data-lucide="pen-line" style="width: 17px; height: 17px"></i>
                        <span>Tulis Artikel</span>
                    </a>
                    <a href="{{ route('manage.backups.index') }}" class="btn d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-white border border-white-50" style="background: rgba(255, 255, 255, 0.12); font-size: 0.88rem;" title="Cadangkan Data Sekarang">
                        <i data-lucide="database-backup" style="width: 17px; height: 17px"></i>
                        <span class="d-none d-sm-inline">Backup</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 4 EXECUTIVE METRIC CARDS -->
    <div class="row g-3 g-xl-4 mb-4">
        <!-- Anggota Aktif -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card bg-body border-0 shadow-sm rounded-4 h-100 p-4 position-relative overflow-hidden hover-card transition-all">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #059669);"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Anggota Aktif</span>
                        <h2 class="fw-bold text-body mt-2 mb-1" style="font-size: 2.3rem; letter-spacing: -0.03em;">{{ number_format($activeMemberCount) }}</h2>
                        <span class="badge rounded-pill px-2.5 py-1 mt-1" style="background: rgba(16,185,129,0.12); color: #059669; font-weight: 700; font-size: 0.74rem;">
                            <i data-lucide="check-circle-2" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Terverifikasi Resmi
                        </span>
                    </div>
                    <span class="rounded-3 p-3 text-success flex-shrink-0" style="background: rgba(16,185,129,0.12); width: 54px; height: 54px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="users" style="width: 26px; height: 26px"></i>
                    </span>
                </div>
                <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                    <span class="text-body-secondary small">KTA Digital Siap Cetak</span>
                    <a href="{{ route('manage.members.index') }}" class="text-success text-decoration-none small fw-bold">Kelola &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Angkatan -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card bg-body border-0 shadow-sm rounded-4 h-100 p-4 position-relative overflow-hidden hover-card transition-all">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #3b82f6, #2563eb);"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Angkatan Terdata</span>
                        <h2 class="fw-bold text-body mt-2 mb-1" style="font-size: 2.3rem; letter-spacing: -0.03em;">{{ number_format($cohortCount) }}</h2>
                        <span class="badge rounded-pill px-2.5 py-1 mt-1 text-primary bg-primary-subtle border border-primary-subtle" style="font-weight: 700; font-size: 0.74rem;">
                            <i data-lucide="layers" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Generasi Aktif GPA
                        </span>
                    </div>
                    <span class="rounded-3 p-3 text-primary flex-shrink-0" style="background: rgba(59,130,246,0.12); width: 54px; height: 54px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="history" style="width: 26px; height: 26px"></i>
                    </span>
                </div>
                <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                    <span class="text-body-secondary small">Sejak Angkatan 1999</span>
                    <a href="{{ route('manage.members.index') }}" class="text-primary text-decoration-none small fw-bold">Rincian &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Publikasi -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card bg-body border-0 shadow-sm rounded-4 h-100 p-4 position-relative overflow-hidden hover-card transition-all">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #f59e0b, #d97706);"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Total Publikasi</span>
                        <h2 class="fw-bold text-body mt-2 mb-1" style="font-size: 2.3rem; letter-spacing: -0.03em;">{{ number_format($newsCount + $materialCount) }}</h2>
                        <span class="badge rounded-pill px-2.5 py-1 mt-1" style="background: rgba(245,158,11,0.12); color: #d97706; font-weight: 700; font-size: 0.74rem;">
                            <i data-lucide="newspaper" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Artikel & Berita
                        </span>
                    </div>
                    <span class="rounded-3 p-3 text-warning flex-shrink-0" style="background: rgba(245,158,11,0.12); width: 54px; height: 54px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="file-text" style="width: 26px; height: 26px"></i>
                    </span>
                </div>
                <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                    <span class="text-body-secondary small">Publik di Website</span>
                    <a href="{{ route('manage.contents.index') }}" class="text-warning text-decoration-none small fw-bold">Arsip &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Pengguna Sistem -->
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card bg-body border-0 shadow-sm rounded-4 h-100 p-4 position-relative overflow-hidden hover-card transition-all">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #06b6d4, #0891b2);"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Pengguna Sistem</span>
                        <h2 class="fw-bold text-body mt-2 mb-1" style="font-size: 2.3rem; letter-spacing: -0.03em;">{{ number_format($userCount) }}</h2>
                        <span class="badge rounded-pill px-2.5 py-1 mt-1 bg-info-subtle text-info border border-info-subtle" style="font-weight: 700; font-size: 0.74rem;">
                            <i data-lucide="user-check" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Akun Terdaftar
                        </span>
                    </div>
                    <span class="rounded-3 p-3 text-info flex-shrink-0" style="background: rgba(6,182,212,0.12); width: 54px; height: 54px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="shield-check" style="width: 26px; height: 26px"></i>
                    </span>
                </div>
                <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                    <span class="text-body-secondary small">Superadmin, Admin, Calon</span>
                    <a href="{{ route('manage.users') }}" class="text-info text-decoration-none small fw-bold">User &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN TWO COLUMN: RECENT MEMBERS TABLE & QUICK ACTIONS -->
    <div class="row g-3 g-lg-4 mb-4">
        <!-- Recent Members -->
        <div class="col-12 col-xl-8">
            <div class="card bg-body border-0 shadow-sm rounded-4 overflow-hidden h-100 position-relative">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

                <div class="card-header bg-body border-0 px-4 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="fw-bold text-body mb-0" style="letter-spacing: -0.01em;">Pendaftaran Anggota Terbaru</h5>
                        <p class="text-body-secondary small mb-0">Lima data anggota terakhir yang terverifikasi dalam sistem.</p>
                    </div>
                    <a href="{{ route('manage.members.index') }}" class="btn btn-sm btn-outline-success d-inline-flex align-items-center gap-1 rounded-pill px-3 py-1.5 fw-bold" style="font-size: 0.78rem;">
                        <span>Kelola Semua Anggota</span>
                        <i data-lucide="arrow-up-right" style="width: 14px; height: 14px"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="small text-body-secondary bg-body-tertiary">
                            <tr>
                                <th class="ps-4" style="width: 170px;">Nomor NIA</th>
                                <th>Nama Lengkap</th>
                                <th style="width: 120px;">Angkatan</th>
                                <th style="width: 130px;">Status</th>
                                <th class="text-end pe-4" style="width: 110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentMembers as $mem)
                                <tr>
                                    <td class="ps-4">
                                        <span class="badge font-monospace fw-bold" style="background: rgba(16,185,129,0.12); color: #059669; font-size: 0.8rem; padding: 5px 10px;">
                                            {{ $mem->nia ?: '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-body">{{ $mem->nama }}</div>
                                        <small class="text-body-secondary">
                                            @if($mem->nama_lapangan)
                                                <span class="text-warning-emphasis fw-semibold">{{ $mem->nama_lapangan }}</span>
                                            @else
                                                <span class="opacity-50">Nama lapangan belum diisi</span>
                                            @endif
                                        </small>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill bg-body-tertiary border text-body px-2.5 py-1" style="font-size: 0.76rem;">
                                            {{ $mem->angkatan ?: '-' }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge rounded-pill px-2.5 py-1 {{ $mem->status_keanggotaan === 'Aktif' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary border' }}" style="font-size: 0.74rem; font-weight: 700;">
                                            <i data-lucide="{{ $mem->status_keanggotaan === 'Aktif' ? 'check' : 'clock' }}" style="width: 11px; height: 11px; display: inline; vertical-align: -2px;"></i>
                                            {{ $mem->status_keanggotaan }}
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('manage.members.kta', $mem) }}" class="btn btn-sm btn-outline-success rounded-3 px-2.5 py-1 fw-bold" style="font-size: 0.76rem;" title="Lihat KTA Digital">
                                            <i data-lucide="id-card" style="width: 13px; height: 13px; display: inline; vertical-align: -2px;"></i> KTA
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-body-secondary">
                                        <i data-lucide="users" style="width: 40px; height: 40px; opacity: 0.25; margin-bottom: 0.8rem;"></i>
                                        <p class="mb-0 fw-semibold">Belum ada data anggota terdata.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Access Widgets -->
        <div class="col-12 col-xl-4">
            <div class="card bg-body border-0 shadow-sm rounded-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #f59e0b, #10b981);"></div>

                <div class="card-header bg-body border-0 px-4 pt-4 pb-3">
                    <h5 class="fw-bold text-body mb-0" style="letter-spacing: -0.01em;">Akses Pintas Cepat</h5>
                    <p class="text-body-secondary small mb-0">Fitur operasional utama organisasi.</p>
                </div>

                <div class="card-body px-4 pt-0 d-flex flex-column gap-2.5">
                    <a href="{{ route('manage.candidates.index') }}" class="quick-action">
                        <span class="quick-icon bg-success-subtle text-success">
                            <i data-lucide="user-round-search"></i>
                        </span>
                        <span>
                            <strong>Calon Anggota (PAB)</strong>
                            <small>Verifikasi seleksi & tahapan</small>
                        </span>
                        <i data-lucide="chevron-right" class="ms-auto"></i>
                    </a>

                    <a href="{{ route('manage.featured-activities.index') }}" class="quick-action">
                        <span class="quick-icon bg-warning-subtle text-warning">
                            <i data-lucide="star"></i>
                        </span>
                        <span>
                            <strong>Kegiatan Unggulan</strong>
                            <small>Kelola shortcut beranda</small>
                        </span>
                        <i data-lucide="chevron-right" class="ms-auto"></i>
                    </a>

                    <a href="{{ route('manage.documentation-admin') }}" class="quick-action">
                        <span class="quick-icon bg-primary-subtle text-primary">
                            <i data-lucide="camera"></i>
                        </span>
                        <span>
                            <strong>Sie Dokumentasi</strong>
                            <small>Hak akses tim dokumentasi</small>
                        </span>
                        <i data-lucide="chevron-right" class="ms-auto"></i>
                    </a>

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('manage.settings.edit') }}" class="quick-action">
                            <span class="quick-icon bg-info-subtle text-info">
                                <i data-lucide="settings"></i>
                            </span>
                            <span>
                                <strong>Pengaturan Website</strong>
                                <small>Identitas sekolah & branding</small>
                            </span>
                            <i data-lucide="chevron-right" class="ms-auto"></i>
                        </a>
                    @endif

                    @if(auth()->user()->isSuperadmin())
                        <a href="{{ route('manage.backups.index') }}" class="quick-action" style="border-color: rgba(239, 68, 68, 0.25);">
                            <span class="quick-icon bg-danger-subtle text-danger">
                                <i data-lucide="database-backup"></i>
                            </span>
                            <span>
                                <strong>Cadangkan Data Sistem</strong>
                                <small>Unduh file database & asset ZIP</small>
                            </span>
                            <i data-lucide="chevron-right" class="ms-auto"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- RECENT AUDIT & WEB ACTIVITY LOGS -->
    @if(auth()->user()->isSuperadmin())
        <div class="card bg-body border-0 shadow-sm rounded-4 overflow-hidden position-relative mb-4">
            <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #06b6d4, #3b82f6);"></div>

            <div class="card-header bg-body border-0 px-4 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="fw-bold text-body mb-0" style="letter-spacing: -0.01em;">Aktivitas Akses & Audit Terakhir</h5>
                    <p class="text-body-secondary small mb-0">Rekam jejak kunjungan dan operasional sistem website terkini.</p>
                </div>
                <a href="{{ route('manage.web-logs.index') }}" class="btn btn-sm btn-outline-info rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 0.78rem;">
                    <span>Lihat Seluruh Log</span>
                    <i data-lucide="arrow-right" style="width: 14px; height: 14px"></i>
                </a>
            </div>

            <div class="list-group list-group-flush">
                @forelse($recentLogs as $log)
                    <div class="list-group-item bg-body px-4 py-3 d-flex align-items-center justify-content-between flex-wrap gap-2 border-light-subtle">
                        <div class="d-flex align-items-center gap-3">
                            <span class="quick-icon bg-body-tertiary text-body-secondary flex-shrink-0" style="width: 38px; height: 38px;">
                                <i data-lucide="activity" style="width: 18px; height: 18px;"></i>
                            </span>
                            <div>
                                <strong class="text-body">{{ $log->user?->name ?? 'Pengunjung Publik' }}</strong>
                                <span class="text-body-secondary small ms-1">mengakses</span>
                                <code class="ms-1 px-1.5 py-0.5 rounded text-success bg-success-subtle font-monospace small">{{ $log->path }}</code>
                                <div class="small text-body-secondary mt-0.5">
                                    <i data-lucide="clock" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i>
                                    {{ $log->created_at->diffForHumans() }} · IP: <code>{{ $log->ip_address ?: '127.0.0.1' }}</code>
                                </div>
                            </div>
                        </div>

                        <div>
                            @php
                                $statusBadgeClass = match(true) {
                                    $log->status_code >= 200 && $log->status_code < 300 => 'bg-success-subtle text-success border border-success-subtle',
                                    $log->status_code >= 300 && $log->status_code < 400 => 'bg-info-subtle text-info border border-info-subtle',
                                    $log->status_code >= 400 && $log->status_code < 500 => 'bg-warning-subtle text-warning border border-warning-subtle',
                                    default => 'bg-danger-subtle text-danger border border-danger-subtle'
                                };
                            @endphp
                            <span class="badge rounded-pill font-monospace fw-bold px-2.5 py-1 {{ $statusBadgeClass }}" style="font-size: 0.78rem;">
                                HTTP {{ $log->status_code }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="px-4 py-5 text-center text-body-secondary small">
                        <i data-lucide="shield-check" style="width: 36px; height: 36px; opacity: 0.25; margin-bottom: 0.6rem;"></i>
                        <p class="mb-0 fw-semibold">Belum ada aktivitas tercatat pada sistem.</p>
                    </div>
                @endforelse
            </div>
        </div>
    @endif

    <style>
        .hover-card {
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
        }
        .hover-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 40px -10px rgba(0, 0, 0, 0.1) !important;
        }
        [data-bs-theme="dark"] .hover-card:hover {
            box-shadow: 0 20px 45px -10px rgba(0, 0, 0, 0.5) !important;
        }

        .quick-action {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 14px;
            border: 1px solid var(--border-color, #e2e8f0);
            border-radius: 16px;
            color: var(--text-main, #1e293b);
            text-decoration: none;
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            background: var(--wrapper-bg, #ffffff);
        }
        .quick-action:hover {
            border-color: #10b981;
            background: rgba(16, 185, 129, 0.05);
            transform: translateX(4px);
            color: #059669;
        }
        [data-bs-theme="dark"] .quick-action:hover {
            color: #34d399;
            background: rgba(16, 185, 129, 0.08);
        }
        .quick-action strong, .quick-action small {
            display: block;
            line-height: 1.25;
        }
        .quick-action strong {
            font-size: 0.92rem;
            font-weight: 700;
        }
        .quick-action small {
            color: var(--text-muted, #64748b);
            font-size: 0.75rem;
            margin-top: 3px;
        }
        .quick-action > svg {
            width: 16px;
            height: 16px;
            color: var(--text-muted, #64748b);
            transition: transform 0.2s;
        }
        .quick-action:hover > svg {
            transform: translateX(3px);
            color: #10b981;
        }

        .quick-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: transform 0.25s;
        }
        .quick-action:hover .quick-icon {
            transform: scale(1.08) rotate(3deg);
        }
        .quick-icon svg {
            width: 20px;
            height: 20px;
        }
    </style>
</x-layouts.manage>
