<x-layouts.manage title="Backup Database & File — GPA">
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
        .luxury-bento:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px -8px rgba(15, 23, 42, 0.08);
        }
        [data-bs-theme="dark"] .luxury-bento:hover {
            box-shadow: 0 20px 40px -8px rgba(0, 0, 0, 0.5);
        }
        .table-luxury tbody tr {
            transition: all 0.2s ease;
        }
        .table-luxury tbody tr:hover {
            background-color: rgba(16, 185, 129, 0.04) !important;
            transform: scale(1.001);
        }
        [data-bs-theme="dark"] .table-luxury tbody tr:hover {
            background-color: rgba(16, 185, 129, 0.08) !important;
        }
        .anim-delay-1 { animation-delay: 0.1s; }
        .anim-delay-2 { animation-delay: 0.2s; }

        @keyframes luxuryEntrance {
            0% { opacity: 0; transform: translateY(16px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .btn-luxury-export {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: #ffffff;
            border: none;
            box-shadow: 0 6px 18px -4px rgba(16, 185, 129, 0.4);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-luxury-export:hover {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px -4px rgba(16, 185, 129, 0.55);
        }
    </style>

    <!-- EXECUTIVE HERO HEADER -->
    <div class="card rounded-4 p-4 p-md-5 mb-4 luxury-hero text-white">
        <div class="position-absolute end-0 bottom-0 p-3 opacity-10 d-none d-lg-block" style="pointer-events: none; transform: translate(10%, 20%);">
            <i data-lucide="database-backup" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="shield-check" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Disaster Recovery & Storage
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            {{ count($backups) }} Arsip Tersimpan
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Pusat Backup Basis Data & Berkas Asset
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Lindungi integritas seluruh database MySQL, histori NIA anggota, berkas pendaftaran calon, dan media website dengan backup otomatis harian serta ekspor instan.
                    </p>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3 luxury-card anim-delay-1" style="background: rgba(16,185,129,0.14); color: #065f46;">
            <i data-lucide="check-circle-2" style="width: 22px; height: 22px; flex-shrink: 0; color: #10b981;"></i>
            <div class="fw-bold">{{ session('success') }}</div>
        </div>
    @endif

    <!-- 2 BENTO OPERATIONAL CARDS -->
    <div class="row g-4 mb-4 anim-delay-1">
        <div class="col-12 col-lg-6">
            <div class="card bg-body luxury-card luxury-bento p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #059669);"></div>
                <div class="d-flex gap-3.5 align-items-start">
                    <span class="rounded-3 p-3 text-success bg-success-subtle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                        <i data-lucide="file-archive" style="width: 28px; height: 28px;"></i>
                    </span>
                    <div class="flex-grow-1">
                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-0.5 fw-bold mb-1.5" style="font-size: 0.7rem;">EKSPOR INSTAN</span>
                        <h5 class="fw-bold text-body mb-1">Buat Backup Sekarang</h5>
                        <p class="text-body-secondary small mb-3">Paket database SQL utuh dan seluruh file asset media ke dalam arsip .ZIP berkecepatan tinggi.</p>
                        <form method="POST" action="{{ route('manage.backups.export') }}" onsubmit="return confirm('Buat dan unduh backup data lengkap sekarang?')">
                            @csrf
                            <button type="submit" class="btn btn-luxury-export px-3.5 py-2 fw-bold d-inline-flex align-items-center gap-2 rounded-3">
                                <i data-lucide="download-cloud" style="width: 17px; height: 17px;"></i>
                                <span>Generate & Unduh Backup</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card bg-body luxury-card luxury-bento p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #ef4444, #f97316);"></div>
                <div class="d-flex gap-3.5 align-items-start">
                    <span class="rounded-3 p-3 text-danger bg-danger-subtle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                        <i data-lucide="upload-cloud" style="width: 28px; height: 28px;"></i>
                    </span>
                    <div class="flex-grow-1">
                        <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-0.5 fw-bold mb-1.5" style="font-size: 0.7rem;">PEMULIHAN TERKENDALI</span>
                        <h5 class="fw-bold text-body mb-1">Import Backup</h5>
                        <p class="text-body-secondary small mb-3">Mengganti data dan asset aktif dengan arsip GPA tervalidasi. Sistem membuat backup pra-restore otomatis.</p>
                        @if($errors->has('backup') || $errors->has('confirmation'))
                            <div class="alert alert-danger small py-2">{{ $errors->first('backup') ?: $errors->first('confirmation') }}</div>
                        @endif
                        <form method="POST" action="{{ route('manage.backups.import') }}" enctype="multipart/form-data" onsubmit="return confirm('Data aktif akan diganti. Backup pra-restore dibuat otomatis. Lanjutkan?')">
                            @csrf
                            <div class="mb-2">
                                <input class="form-control form-control-sm" type="file" name="backup" accept="application/zip,.zip" required>
                            </div>
                            <input class="form-control form-control-sm mb-2" type="text" name="confirmation" placeholder="Ketik PULIHKAN DATA" required>
                            <button type="submit" class="btn btn-danger px-3 py-2 fw-bold d-inline-flex align-items-center gap-2 rounded-3">
                                <i data-lucide="rotate-ccw" style="width: 17px; height: 17px;"></i><span>Validasi & Pulihkan</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-6">
            <div class="card bg-body luxury-card luxury-bento p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #3b82f6, #06b6d4);"></div>
                <div class="d-flex gap-3.5 align-items-start">
                    <span class="rounded-3 p-3 text-primary bg-primary-subtle d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 54px; height: 54px;">
                        <i data-lucide="clock" style="width: 28px; height: 28px;"></i>
                    </span>
                    <div class="flex-grow-1">
                        <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-0.5 fw-bold mb-1.5" style="font-size: 0.7rem;">OTOMATISASI SERVER</span>
                        <h5 class="fw-bold text-body mb-1">Jadwal Backup Otomatis</h5>
                        <div class="d-flex align-items-center gap-2 my-2 text-body">
                            <span class="badge font-monospace bg-body-tertiary border text-body px-2.5 py-1 fw-bold" style="font-size: 0.8rem;">
                                02:00 WIB
                            </span>
                            <span class="small text-body-secondary">Setiap hari secara otomatis (Daily Cron)</span>
                        </div>
                        <div class="small text-body-secondary mt-1">
                            Kebijakan retensi: <strong>Maksimal 14 arsip</strong> terbaru disimpan secara bergulir untuk menghemat ruang disk host.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE SAVED BACKUPS -->
    <div class="card bg-body luxury-card overflow-hidden position-relative anim-delay-2">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

        <div class="card-header bg-body border-0 px-4 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="fw-bold text-body mb-1" style="letter-spacing: -0.01em;">Daftar File Arsip Backup Tersimpan</h5>
                <p class="text-body-secondary small mb-0">Arsip siap diunduh dan dipulihkan bila terjadi kebutuhan pemulihan data darurat.</p>
            </div>
            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold" style="font-size: 0.76rem;">
                {{ count($backups) }} File Tersedia
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-luxury align-middle mb-0">
                <thead class="small text-body-secondary bg-body-tertiary">
                    <tr>
                        <th class="ps-4">Nama File Arsip</th>
                        <th style="width: 220px;">Waktu Pembuatan</th>
                        <th style="width: 140px;">Ukuran File</th>
                        <th class="text-end pe-4" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($backups as $backup)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="rounded-3 p-2 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                                        <i data-lucide="file-archive" style="width: 18px; height: 18px;"></i>
                                    </div>
                                    <div>
                                        <code class="text-success fw-bold font-monospace" style="font-size: 0.88rem;">{{ $backup['filename'] }}</code>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="font-monospace fw-bold text-body small d-inline-flex align-items-center gap-1.5">
                                    <i data-lucide="calendar" style="width: 13px; height: 13px; color: #10b981;"></i>
                                    {{ \Illuminate\Support\Carbon::createFromTimestamp($backup['updated_at'])->format('d M Y, H:i') }} WIB
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-body-tertiary border text-body font-monospace px-2.5 py-1" style="font-size: 0.76rem;">
                                    {{ number_format($backup['size'] / 1024, 1) }} KB
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('manage.backups.download', $backup['filename']) }}" class="btn btn-sm btn-outline-success rounded-3 px-3 py-1 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.78rem;">
                                    <i data-lucide="download" style="width: 13px; height: 13px;"></i>
                                    <span>Unduh</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-body-secondary">
                                <div class="p-4">
                                    <i data-lucide="database-backup" style="width: 44px; height: 44px; opacity: 0.25; margin-bottom: 0.8rem; stroke-width: 1.5;"></i>
                                    <div class="fw-bold text-body">Belum ada file backup tersimpan</div>
                                    <small class="text-body-secondary">Klik tombol "Generate & Unduh Backup" untuk membuat arsip cadangan pertama.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.manage>
