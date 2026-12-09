<x-layouts.manage title="Kegiatan Unggulan — GPA">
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
        .thumb-zoom {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .thumb-zoom:hover {
            transform: scale(1.08);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2) !important;
        }
        @keyframes luxuryEntrance {
            0% { opacity: 0; transform: translateY(16px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .btn-luxury-add {
            background: #ffffff;
            color: #065f46 !important;
            border: none;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-luxury-add:hover {
            background: #f0fdf4;
            color: #047857 !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18);
        }
    </style>

    <!-- EXECUTIVE HERO HEADER -->
    <div class="card rounded-4 p-4 p-md-5 mb-4 luxury-hero text-white">
        <div class="position-absolute end-0 bottom-0 p-3 opacity-10 d-none d-lg-block" style="pointer-events: none; transform: translate(10%, 20%);">
            <i data-lucide="sparkles" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="compass" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Ekshibisi Halaman Utama
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            {{ $activities->count() }} Kegiatan Terdaftar
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Manajemen Kegiatan Unggulan GPA
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Kelola pintasan kegiatan utama (Gunung Hutan, Susur Sungai, Rock Climbing, SAR) dan tautan dokumentasi video/galeri yang ditampilkan di beranda publik.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manage.featured-activities.create') }}" class="btn btn-luxury-add d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold">
                        <i data-lucide="plus-circle" style="width: 16px; height: 16px"></i>
                        <span>+ Tambah Kegiatan Unggulan</span>
                    </a>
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

    <!-- MAIN TABLE CARD -->
    <div class="card bg-body luxury-card overflow-hidden position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

        <div class="card-header bg-body border-0 px-4 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="fw-bold text-body mb-1" style="letter-spacing: -0.01em;">Daftar Kegiatan Unggulan Beranda</h5>
                <p class="text-body-secondary small mb-0">Urutan tampilan dan tautan galeri dokumentasi publik.</p>
            </div>
            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold" style="font-size: 0.76rem;">
                {{ $activities->where('is_active', true)->count() }} Aktif Ditampilkan
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-luxury align-middle mb-0">
                <thead class="small text-body-secondary bg-body-tertiary">
                    <tr>
                        <th class="ps-4" style="width: 90px;">Urutan</th>
                        <th style="width: 320px;">Kegiatan & Identitas</th>
                        <th>Link Dokumentasi</th>
                        <th style="width: 130px;">Status</th>
                        <th class="text-end pe-4" style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                        <tr>
                            <td class="ps-4">
                                <span class="badge rounded-pill font-monospace px-3 py-1.5 fw-bold" style="background: rgba(16, 185, 129, 0.12); color: #059669; border: 1px solid rgba(16, 185, 129, 0.25); font-size: 0.8rem;">
                                    #{{ $activity->sort_order }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($activity->logo_path)
                                        <img src="{{ asset('storage/'.$activity->logo_path) }}" alt="Logo {{ $activity->title }}" class="rounded-3 border shadow-xs thumb-zoom" style="width:44px;height:44px;object-fit:contain;padding:4px;background:#ffffff;">
                                    @else
                                        <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0 shadow-xs" style="width: 44px; height: 44px; background: {{ $activity->color }}22; border: 1px solid {{ $activity->color }}44;">
                                            <i data-lucide="{{ $activity->icon ?: 'mountain' }}" style="width: 22px; height: 22px; color: {{ $activity->color }};"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong class="text-body d-block" style="font-size: 0.95rem;">{{ $activity->title }}</strong>
                                        <small class="text-body-secondary d-inline-block text-truncate" style="max-width: 260px;">{{ $activity->description ?: 'Kegiatan lapangan resmi organisasi' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($activity->link_url)
                                    <a href="{{ $activity->link_url }}" target="_blank" rel="noopener" class="text-decoration-none fw-semibold small d-inline-flex align-items-center gap-1.5 text-success">
                                        <i data-lucide="external-link" style="width: 14px; height: 14px;"></i>
                                        <span class="text-truncate" style="max-width: 220px;">{{ $activity->link_url }}</span>
                                    </a>
                                @else
                                    <span class="text-body-secondary small">— Tidak ada tautan</span>
                                @endif
                            </td>
                            <td>
                                @if($activity->is_active)
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fw-bold" style="font-size: 0.72rem;">
                                        <i data-lucide="check" style="width: 11px; height: 11px; display: inline; vertical-align: -1px;"></i> Aktif
                                    </span>
                                @else
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary border border-secondary-subtle px-2.5 py-1 fw-bold" style="font-size: 0.72rem;">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('manage.featured-activities.edit', $activity) }}" class="btn btn-sm btn-outline-primary rounded-3 px-2 py-1 fw-bold" style="font-size: 0.75rem;" title="Edit Kegiatan">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('manage.featured-activities.destroy', $activity) }}" class="d-inline" onsubmit="return confirm('Hapus kegiatan {{ $activity->title }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1 fw-bold" style="font-size: 0.75rem;" title="Hapus Kegiatan">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-body-secondary">
                                <div class="p-4">
                                    <i data-lucide="sparkles" style="width: 44px; height: 44px; opacity: 0.25; margin-bottom: 0.8rem; stroke-width: 1.5;"></i>
                                    <div class="fw-bold text-body">Belum ada kegiatan unggulan</div>
                                    <small class="text-body-secondary">Tambahkan kegiatan unggulan pertama untuk ditampilkan di halaman beranda.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.manage>
