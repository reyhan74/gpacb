<x-layouts.manage title="Materi Mingguan Calon — GPA">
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
        .luxury-card:hover {
            box-shadow: 0 16px 36px -8px rgba(15, 23, 42, 0.08);
        }
        [data-bs-theme="dark"] .luxury-card:hover {
            box-shadow: 0 20px 40px -8px rgba(0, 0, 0, 0.5);
        }
        .table-luxury tbody tr {
            transition: all 0.2s ease;
        }
        .table-luxury tbody tr:hover {
            background-color: rgba(16, 185, 129, 0.04) !important;
            transform: scale(1.002);
        }
        [data-bs-theme="dark"] .table-luxury tbody tr:hover {
            background-color: rgba(16, 185, 129, 0.08) !important;
        }
        .anim-delay-1 { animation-delay: 0.1s; }
        .anim-delay-2 { animation-delay: 0.2s; }
        .anim-delay-3 { animation-delay: 0.3s; }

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
    </style>

    <!-- EXECUTIVE HERO HEADER -->
    <div class="card rounded-4 p-4 p-md-5 mb-4 luxury-hero text-white">
        <div class="position-absolute end-0 bottom-0 p-3 opacity-10 d-none d-lg-block" style="pointer-events: none; transform: translate(12%, 18%);">
            <i data-lucide="book-open-check" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="calendar" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Kurikulum & Silabus PAB
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            {{ $topics->count() }} Pertemuan Terjadwal
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Materi & Agenda Mingguan Calon Anggota
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Atur kalender pertemuan, nomor minggu diklat, dan topik materi wajib. Calon anggota akan mengisi resume kegiatan mingguan sesuai jadwal yang ditentukan di sini.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manage.candidates.index') }}" class="btn btn-light d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-success shadow-sm" style="font-size: 0.88rem; transition: all 0.2s ease;">
                        <i data-lucide="users" style="width: 16px; height: 16px"></i>
                        <span>Data Calon Anggota</span>
                    </a>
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

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-start gap-3 luxury-card anim-delay-1" style="background: rgba(239, 68, 68, 0.12); color: #b91c1c;">
            <i data-lucide="alert-circle" style="width: 22px; height: 22px; flex-shrink: 0; margin-top: 2px;"></i>
            <div class="fw-semibold">{{ $errors->first() }}</div>
        </div>
    @endif

    <!-- FORM INPUT AGENDA MINGGUAN -->
    <div class="card bg-body luxury-card p-4 p-md-5 mb-4 position-relative overflow-hidden anim-delay-1">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #f59e0b);"></div>

        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <h5 class="fw-bold text-body mb-1" style="letter-spacing: -0.01em;">Tambah Jadwal Pertemuan / Materi Baru</h5>
                <p class="text-body-secondary small mb-0">Pertemuan yang dijadwalkan langsung sinkron ke formulir laporan mingguan calon.</p>
            </div>
            <span class="rounded-3 p-2 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                <i data-lucide="calendar-plus" style="width: 22px; height: 22px;"></i>
            </span>
        </div>

        <form method="POST" action="{{ route('manage.candidate-topics.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-sm-6 col-xl-2">
                    <label class="form-label small fw-bold text-body">
                        <span>Minggu Ke- <span class="text-danger">*</span></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary font-monospace fw-bold">#</span>
                        <input name="week_number" type="number" min="1" max="52" value="{{ old('week_number', $topics->count() + 1) }}" class="form-control border-start-0 ps-0 font-monospace fw-bold" required placeholder="1">
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-xl-3">
                    <label class="form-label small fw-bold text-body">
                        <span>Tanggal Kegiatan <span class="text-danger">*</span></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="calendar" style="width:15px;height:15px;"></i></span>
                        <input name="activity_date" type="date" value="{{ old('activity_date', now()->toDateString()) }}" class="form-control border-start-0 ps-0" required>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-xl-4">
                    <label class="form-label small fw-bold text-body">
                        <span>Judul Agenda / Materi <span class="text-danger">*</span></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="book-marked" style="width:15px;height:15px;"></i></span>
                        <input name="title" value="{{ old('title') }}" class="form-control border-start-0 ps-0" placeholder="Contoh: Pengenalan Alat SAR & Tali Temali" required>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-xl-3">
                    <label class="form-label small fw-bold text-body">
                        <span>Keterangan / Lokasi (Opsional)</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="map-pin" style="width:15px;height:15px;"></i></span>
                        <input name="description" value="{{ old('description') }}" class="form-control border-start-0 ps-0" placeholder="Contoh: Kampus SMK CB Pare">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-luxury-submit px-4 py-2.5 fw-bold d-inline-flex align-items-center gap-2 rounded-3">
                    <i data-lucide="plus-circle" style="width: 17px; height: 17px;"></i>
                    <span>Simpan & Terbitkan Jadwal</span>
                </button>
            </div>
        </form>
    </div>

    <!-- TABLE TOPICS -->
    <div class="card bg-body luxury-card overflow-hidden position-relative anim-delay-2">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

        <div class="card-header bg-body border-0 px-4 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="fw-bold text-body mb-1" style="letter-spacing: -0.01em;">Daftar Silabus Materi & Agenda Mingguan</h5>
                <p class="text-body-secondary small mb-0">Total {{ $topics->count() }} pertemuan tersusun dalam kalender diklat.</p>
            </div>
            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold" style="font-size: 0.76rem;">
                Aktif & Terbuka
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-luxury align-middle mb-0">
                <thead class="small text-body-secondary bg-body-tertiary">
                    <tr>
                        <th class="ps-4" style="width: 120px;">Minggu</th>
                        <th style="width: 160px;">Tanggal</th>
                        <th>Judul Materi & Agenda</th>
                        <th>Keterangan / Tempat</th>
                        <th class="text-end pe-4" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topics as $topic)
                        <tr>
                            <td class="ps-4">
                                <span class="badge rounded-pill font-monospace px-3 py-1.5 fw-bold" style="background: rgba(16, 185, 129, 0.12); color: #059669; border: 1px solid rgba(16, 185, 129, 0.25); font-size: 0.8rem;">
                                    Minggu {{ $topic->week_number }}
                                </span>
                            </td>
                            <td>
                                <span class="text-body font-monospace fw-bold small d-inline-flex align-items-center gap-1.5">
                                    <i data-lucide="calendar" style="width: 14px; height: 14px; color: #10b981;"></i>
                                    {{ $topic->activity_date?->format('d/m/Y') ?: '-' }}
                                </span>
                            </td>
                            <td>
                                <strong class="text-body d-block" style="font-size: 0.95rem;">{{ $topic->title }}</strong>
                            </td>
                            <td>
                                <span class="text-body-secondary small d-inline-flex align-items-center gap-1">
                                    <i data-lucide="map-pin" style="width: 12px; height: 12px; opacity: 0.7;"></i>
                                    {{ $topic->description ?: 'Kampus SMK Canda Bhirawa Pare' }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <form method="POST" action="{{ route('manage.candidate-topics.destroy', $topic) }}" onsubmit="return confirm('Hapus materi minggu ke-{{ $topic->week_number }} ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-2.5 py-1 fw-bold d-inline-flex align-items-center gap-1" style="font-size: 0.75rem; transition: all 0.2s ease;" title="Hapus Materi">
                                        <i data-lucide="trash-2" style="width: 13px; height: 13px;"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-body-secondary">
                                <div class="p-4">
                                    <i data-lucide="book-open" style="width: 44px; height: 44px; opacity: 0.25; margin-bottom: 0.8rem; stroke-width: 1.5;"></i>
                                    <div class="fw-bold text-body">Belum ada agenda materi mingguan</div>
                                    <small class="text-body-secondary">Gunakan formulir di atas untuk menjadwalkan materi baru.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.manage>
