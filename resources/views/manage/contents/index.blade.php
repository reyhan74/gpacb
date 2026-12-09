<x-layouts.manage title="Konten Artikel & Kegiatan — GPA">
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
            <i data-lucide="newspaper" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="globe" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> CMS Publikasi Website
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            Total: {{ $contents->count() }} Publikasi
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Konten Artikel & Catatan Ekspedisi
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Kelola seluruh warta kegiatan, liputan ekspedisi gunung hutan, modul materi pendidikan SAR, dan persetujuan draf publikasi anggota.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manage.contents.create') }}" class="btn btn-luxury-add d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold">
                        <i data-lucide="pen-line" style="width: 16px; height: 16px"></i>
                        <span>+ Tulis Artikel Baru</span>
                    </a>
                    <a href="{{ route('public.articles') }}" target="_blank" rel="noopener" class="btn d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-white border border-white-50" style="background: rgba(255, 255, 255, 0.12); font-size: 0.88rem; transition: all 0.2s ease;">
                        <i data-lucide="external-link" style="width: 16px; height: 16px"></i>
                        <span>Lihat di Website</span>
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
                <h5 class="fw-bold text-body mb-1" style="letter-spacing: -0.01em;">Daftar Artikel & Materi</h5>
                <p class="text-body-secondary small mb-0">Publikasi resmi organisasi yang ditampilkan di halaman depan portal.</p>
            </div>
            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold" style="font-size: 0.76rem;">
                {{ $contents->count() }} Terdaftar
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-luxury align-middle mb-0">
                <thead class="small text-body-secondary bg-body-tertiary">
                    <tr>
                        <th class="ps-4" style="width: 110px;">Kategori</th>
                        <th style="width: 280px;">Judul Artikel</th>
                        <th style="width: 150px;">Penulis / NIA</th>
                        <th>Ringkasan Isi</th>
                        <th style="width: 100px;">Lampiran</th>
                        <th class="text-end pe-4" style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($contents as $content)
                        <tr>
                            <td class="ps-4">
                                <span class="badge rounded-pill px-2.5 py-1 text-uppercase fw-bold {{ $content->type === 'materi' ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-success-subtle text-success border border-success-subtle' }}" style="font-size: 0.72rem;">
                                    {{ $content->type === 'materi' ? 'Materi' : 'Warta' }}
                                </span>
                            </td>
                            <td>
                                <strong class="text-body d-block" style="font-size: 0.95rem; line-height: 1.35;">{{ $content->title }}</strong>
                                <small class="text-body-secondary d-inline-flex align-items-center gap-1 mt-0.5">
                                    <i data-lucide="calendar" style="width: 12px; height: 12px;"></i> {{ $content->created_at?->format('d M Y') }}
                                </small>
                            </td>
                            <td>
                                <span class="badge font-monospace bg-body-tertiary border text-body px-2.5 py-1 fw-bold" style="font-size: 0.76rem;">
                                    {{ $content->user?->member?->nia ?: ($content->user?->nia ?: $content->user?->name) }}
                                </span>
                            </td>
                            <td>
                                <span class="text-body-secondary small d-inline-block text-truncate" style="max-width: 320px;">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($content->body), 90) }}
                                </span>
                            </td>
                            <td>
                                @if($content->attachment_path)
                                    @php($ext = strtolower(pathinfo($content->attachment_path, PATHINFO_EXTENSION)))
                                    @if(in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                                        <a href="{{ '/storage/' . ltrim($content->attachment_path, '/') }}" target="_blank" rel="noopener">
                                            <img src="{{ '/storage/' . ltrim($content->attachment_path, '/') }}" alt="{{ $content->title }}" class="rounded-2 border shadow-xs thumb-zoom" style="width:68px;height:44px;object-fit:cover;">
                                        </a>
                                    @else
                                        <a href="{{ '/storage/' . ltrim($content->attachment_path, '/') }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success px-2.5 py-1 small fw-bold d-inline-flex align-items-center gap-1">
                                            <i data-lucide="file" style="width: 13px; height: 13px;"></i> File
                                        </a>
                                    @endif
                                @else
                                    <span class="text-body-secondary small">—</span>
                                @endif
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                @if($content->approval_status === 'pending' && (auth()->user()->isSuperadmin() || auth()->user()->is_documentation_admin))
                                    <form method="POST" action="{{ route('manage.contents.approve', $content) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success rounded-3 px-2 py-1 fw-bold" style="font-size: 0.75rem;" title="Setujui Publikasi">
                                            Approve
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('manage.contents.edit', $content) }}" class="btn btn-sm btn-outline-primary rounded-3 px-2 py-1 fw-bold" style="font-size: 0.75rem;" title="Edit Artikel">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('manage.contents.destroy', $content) }}" class="d-inline" onsubmit="return confirm('Hapus artikel {{ $content->title }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1 fw-bold" style="font-size: 0.75rem;" title="Hapus Artikel">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-body-secondary">
                                <div class="p-4">
                                    <i data-lucide="newspaper" style="width: 44px; height: 44px; opacity: 0.25; margin-bottom: 0.8rem; stroke-width: 1.5;"></i>
                                    <div class="fw-bold text-body">Belum ada konten artikel atau materi</div>
                                    <small class="text-body-secondary">Klik tombol "+ Tulis Artikel Baru" untuk mempublikasikan tulisan.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.manage>
