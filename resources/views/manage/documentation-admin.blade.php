<x-layouts.manage title="Sie Dokumentasi — GPA">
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
        <div class="position-absolute end-0 bottom-0 p-3 opacity-10 d-none d-lg-block" style="pointer-events: none; transform: translate(10%, 20%);">
            <i data-lucide="camera" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="shield-check" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Hak Akses Khusus
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            {{ $members->where('is_documentation_admin', true)->count() }} Admin Dokumentasi Ditugaskan
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Penugasan Sie Dokumentasi & Media
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Berikan hak akses khusus kepada anggota terpilih untuk mengelola galeri kegiatan, artikel warta ekspedisi, materi silabus diklat, dan media publikasi tanpa memberikan akses admin penuh.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manage.users') }}" class="btn btn-light d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-success shadow-sm" style="font-size: 0.88rem; transition: all 0.2s ease;">
                        <i data-lucide="users" style="width: 16px; height: 16px"></i>
                        <span>Semua Akun Pengguna</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3 luxury-card anim-delay-1" style="background: rgba(16,185,129,0.14); color: #065f46;">
            <i data-lucide="check-circle-2" style="width: 22px; height: 22px; flex-shrink: 0; color: #10b981;"></i>
            <div class="fw-bold">{{ session('status') }}</div>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-start gap-3 luxury-card anim-delay-1" style="background: rgba(239, 68, 68, 0.12); color: #b91c1c;">
            <i data-lucide="alert-circle" style="width: 22px; height: 22px; flex-shrink: 0; margin-top: 2px;"></i>
            <div class="fw-semibold">{{ $errors->first() }}</div>
        </div>
    @endif

    <!-- 2 SUMMARY BENTO CARDS -->
    <div class="row g-3 mb-4 anim-delay-1">
        <div class="col-12 col-md-6">
            <div class="card bg-body luxury-card luxury-bento p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #059669);"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Sie Dokumentasi Aktif</span>
                        <h2 class="fw-bold text-body mt-2 mb-1" style="font-size: 2.2rem; letter-spacing: -0.03em;">{{ $members->where('is_documentation_admin', true)->count() }}</h2>
                        <span class="text-body-secondary small">Anggota yang memegang otorisasi kurasi media</span>
                    </div>
                    <span class="rounded-3 p-3 text-success d-inline-flex align-items-center justify-content-center" style="background: rgba(16,185,129,0.12); width: 52px; height: 52px;">
                        <i data-lucide="camera" style="width: 26px; height: 26px"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6">
            <div class="card bg-body luxury-card luxury-bento p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #64748b, #475569);"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Anggota Standar</span>
                        <h2 class="fw-bold text-body mt-2 mb-1" style="font-size: 2.2rem; letter-spacing: -0.03em;">{{ $members->where('is_documentation_admin', false)->count() }}</h2>
                        <span class="text-body-secondary small">Akses portal reguler tanpa panel publikasi CMS</span>
                    </div>
                    <span class="rounded-3 p-3 text-secondary d-inline-flex align-items-center justify-content-center" style="background: rgba(100,116,139,0.12); width: 52px; height: 52px;">
                        <i data-lucide="users" style="width: 26px; height: 26px"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN FORM & PLOTTING TABLE -->
    <form method="POST" action="{{ route('manage.documentation-admin.update') }}">
        @csrf
        <div class="card bg-body luxury-card overflow-hidden position-relative anim-delay-2">
            <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

            <div class="card-header bg-body border-0 px-4 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-body mb-1" style="letter-spacing: -0.01em;">Daftar Anggota & Plotting Akses</h5>
                    <p class="text-body-secondary small mb-0">Centang anggota yang akan diberi kewenangan Sie Dokumentasi, lalu klik tombol Simpan.</p>
                </div>
                <button type="submit" class="btn btn-luxury-submit px-4 py-2.5 rounded-3 fw-bold d-inline-flex align-items-center gap-2">
                    <i data-lucide="save" style="width: 17px; height: 17px;"></i>
                    <span>Simpan Perubahan Plotting</span>
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-hover table-luxury align-middle mb-0">
                    <thead class="small text-body-secondary bg-body-tertiary">
                        <tr>
                            <th class="ps-4" style="width: 80px;">Pilih</th>
                            <th style="width: 280px;">Nama Anggota</th>
                            <th>Nomor Induk Anggota (NIA)</th>
                            <th style="width: 200px;">Status Kewenangan</th>
                            <th class="text-end pe-4" style="width: 160px;">Tipe Akun</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $member)
                            <tr>
                                <td class="ps-4">
                                    <div class="form-check form-switch m-0">
                                        <input type="checkbox" name="user_ids[]" value="{{ $member->id }}" class="form-check-input" style="cursor: pointer; width: 2.2em; height: 1.2em;" @checked($member->is_documentation_admin)>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2.5">
                                        <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white shadow-xs flex-shrink-0" style="width: 38px; height: 38px; background: linear-gradient(135deg, #10b981, #059669); font-size: 0.78rem;">
                                            {{ strtoupper(substr($member->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <strong class="text-body d-block" style="font-size: 0.95rem;">{{ $member->name }}</strong>
                                            <small class="text-body-secondary">{{ $member->email }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($member->nia)
                                        <span class="badge font-monospace fw-bold" style="background: rgba(16,185,129,0.12); color: #059669; font-size: 0.8rem; padding: 5px 9px; border: 1px solid rgba(16,185,129,0.2);">
                                            {{ $member->nia }}
                                        </span>
                                    @else
                                        <span class="text-body-secondary small">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($member->is_documentation_admin)
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.74rem;">
                                            <i data-lucide="camera" style="width: 12px; height: 12px;"></i> Sie Dokumentasi
                                        </span>
                                    @else
                                        <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1 fw-bold" style="font-size: 0.72rem;">
                                            Anggota Reguler
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <span class="badge rounded-pill text-uppercase px-2.5 py-1 bg-body-tertiary border text-body font-monospace" style="font-size: 0.72rem; font-weight: 700;">
                                        {{ $member->role }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-body-secondary">
                                    <div class="p-4">
                                        <i data-lucide="users" style="width: 44px; height: 44px; opacity: 0.25; margin-bottom: 0.8rem; stroke-width: 1.5;"></i>
                                        <div class="fw-bold text-body">Belum ada akun anggota yang tersedia</div>
                                        <small class="text-body-secondary">Tambahkan anggota baru terlebih dahulu untuk memberikan penugasan.</small>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="card-footer bg-body border-0 p-4 d-flex justify-content-end">
                <button type="submit" class="btn btn-luxury-submit px-4 py-2.5 rounded-3 fw-bold d-inline-flex align-items-center gap-2">
                    <i data-lucide="save" style="width: 17px; height: 17px;"></i>
                    <span>Simpan Perubahan Plotting</span>
                </button>
            </div>
        </div>
    </form>
</x-layouts.manage>
