<x-layouts.manage title="Data Anggota & NIA — GPA">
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
        .anim-delay-3 { animation-delay: 0.3s; }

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
            <i data-lucide="users-round" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="shield-check" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Pangkalan Data Anggota
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            Total: {{ $members->total() }} Anggota Terdata
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Manajemen Data Anggota & NIA
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Kelola Nomor Induk Anggota (NIA) resmi, nama rimba/lapangan, biodata lengkap, penerbitan KTA digital interaktif, dan akun login anggota.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manage.members.create') }}" class="btn btn-luxury-add d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold">
                        <i data-lucide="user-plus" style="width: 16px; height: 16px"></i>
                        <span>+ Tambah Anggota</span>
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

    <!-- 3 SUMMARY BENTO CARDS -->
    <div class="row g-3 g-xl-4 mb-4">
        <div class="col-12 col-md-4">
            <div class="card bg-body luxury-card luxury-bento p-4 h-100 position-relative overflow-hidden anim-delay-1">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #059669);"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Anggota Aktif</span>
                        <h2 class="fw-bold text-body mt-2 mb-1" style="font-size: 2.2rem; letter-spacing: -0.03em;">{{ number_format($memberStats['active']) }}</h2>
                        <span class="text-body-secondary small">3 kohort aktif berjalan</span>
                    </div>
                    <span class="rounded-3 p-3 text-success d-inline-flex align-items-center justify-content-center" style="background: rgba(16,185,129,0.12); width: 52px; height: 52px;">
                        <i data-lucide="user-check" style="width: 26px; height: 26px"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card bg-body luxury-card luxury-bento p-4 h-100 position-relative overflow-hidden anim-delay-1">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #3b82f6, #2563eb);"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Pembina & Pelatih</span>
                        <h2 class="fw-bold text-body mt-2 mb-1" style="font-size: 2.2rem; letter-spacing: -0.03em;">{{ number_format($memberStats['pengurus']) }}</h2>
                        <span class="text-body-secondary small">Pengurus aktif (tanpa masa purna)</span>
                    </div>
                    <span class="rounded-3 p-3 text-primary d-inline-flex align-items-center justify-content-center" style="background: rgba(59,130,246,0.12); width: 52px; height: 52px;">
                        <i data-lucide="shield" style="width: 26px; height: 26px"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card bg-body luxury-card luxury-bento p-4 h-100 position-relative overflow-hidden anim-delay-1">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #64748b, #475569);"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Alumni (Purna)</span>
                        <h2 class="fw-bold text-body mt-2 mb-1" style="font-size: 2.2rem; letter-spacing: -0.03em;">{{ number_format($memberStats['alumni']) }}</h2>
                        <span class="text-body-secondary small">Otomatis purna di luar 3 kohort</span>
                    </div>
                    <span class="rounded-3 p-3 text-secondary d-inline-flex align-items-center justify-content-center" style="background: rgba(100,116,139,0.12); width: 52px; height: 52px;">
                        <i data-lucide="graduation-cap" style="width: 26px; height: 26px"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- MASS CSV IMPORT CARD -->
    <div class="card bg-body luxury-card p-4 mb-4 position-relative overflow-hidden anim-delay-2">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #f59e0b);"></div>

        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
            <div class="d-flex align-items-center gap-2.5">
                <span class="rounded-3 p-2 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i data-lucide="file-spreadsheet" style="width: 20px; height: 20px;"></i>
                </span>
                <div>
                    <h6 class="fw-bold text-body mb-0">Import & Sinkronisasi Massal (Excel / CSV)</h6>
                    <small class="text-body-secondary">Unggah data anggota dalam jumlah besar sekaligus.</small>
                </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('manage.members.create') }}" class="btn btn-sm btn-success rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.78rem;">
                    <i data-lucide="square-plus" style="width: 14px; height: 14px;"></i>
                    <span>Input 1 Data NIA</span>
                </a>
                <a href="{{ route('manage.members.export-csv', request()->only(['search', 'angkatan'])) }}" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.78rem;">
                    <i data-lucide="file-down" style="width: 14px; height: 14px;"></i>
                    <span>Export XLSX</span>
                </a>
                <a href="{{ route('manage.members.export-photos', request()->only(['search', 'angkatan'])) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.78rem;">
                    <i data-lucide="images" style="width: 14px; height: 14px;"></i>
                    <span>Export Foto</span>
                </a>
                <a href="{{ route('manage.members.import-template') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.78rem;">
                    <i data-lucide="download" style="width: 14px; height: 14px;"></i>
                    <span>Download Template CSV</span>
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('manage.members.import-csv') }}" enctype="multipart/form-data" class="row g-2 align-items-center">
            @csrf
            <div class="col-12 col-md-8 col-xl-9">
                <input type="file" name="csv_file" accept=".csv,.txt" required class="form-control form-control-sm bg-body">
                <div class="form-text mt-1 text-body-secondary small">
                    Format kolom yang didukung: <code>nia, nama, nama_lapangan, nis, ttl, alamat, no_hp, jenis_kelamin, agama</code>
                </div>
            </div>
            <div class="col-12 col-md-4 col-xl-3 text-md-end">
                <button type="submit" class="btn btn-sm btn-success w-100 px-3 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-1.5 rounded-3 shadow-sm">
                    <i data-lucide="upload-cloud" style="width: 15px; height: 15px;"></i>
                    <span>Mulai Import Data</span>
                </button>
            </div>
        </form>
    </div>

    <!-- MAIN MEMBER TABLE -->
    <div class="card bg-body luxury-card overflow-hidden position-relative anim-delay-3">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

        <div class="card-header bg-body border-0 px-4 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <form method="GET" action="{{ route('manage.members.index') }}" class="d-flex gap-2 flex-grow-1 flex-wrap" style="max-width: 680px;">
                <x-per-page-select :per-page="$perPage" />
                <div class="input-group input-group-sm flex-grow-1" style="min-width: 220px;">
                    <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="search" style="width:14px;height:14px;"></i></span>
                    <input type="search" name="search" placeholder="Cari nama, NIA, NIS, telepon..." value="{{ $search }}" class="form-control border-start-0 ps-0" autocomplete="off">
                </div>
                <select name="angkatan" class="form-select form-select-sm bg-body" style="max-width: 180px;">
                    <option value="">Semua Angkatan</option>
                    @foreach($listAngkatan as $ang)
                        <option value="{{ $ang }}" @selected($angkatan === $ang)>Angkatan {{ $ang }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-success fw-bold px-3 d-inline-flex align-items-center gap-1">
                    <i data-lucide="filter" style="width: 13px; height: 13px;"></i>
                    <span>Cari</span>
                </button>
                @if($search !== '' || $angkatan !== '')
                    <a href="{{ route('manage.members.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filter">
                        <i data-lucide="x" style="width:14px;height:14px;"></i>
                    </a>
                @endif
            </form>
            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold" style="font-size: 0.76rem;">
                Total: {{ $members->total() }} Anggota
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-luxury align-middle mb-0">
                <thead class="small text-body-secondary bg-body-tertiary">
                    <tr>
                        <th class="ps-4" style="width: 160px;">Nomor NIA</th>
                        <th>Nama & NIS</th>
                        <th style="width: 130px;">Nama Rimba</th>
                        <th style="width: 110px;">Angkatan</th>
                        <th>TTL & Kontak</th>
                        <th style="width: 110px;">Tipe</th>
                        <th class="text-end pe-4" style="width: 160px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $m)
                        <tr>
                            <td class="ps-4">
                                <span class="badge font-monospace fw-bold" style="background: rgba(16,185,129,0.12); color: #059669; font-size: 0.8rem; padding: 6px 10px; border: 1px solid rgba(16,185,129,0.2);">
                                    {{ $m->nia }}
                                </span>
                            </td>
                            <td>
                                <strong class="text-body d-block" style="font-size: 0.95rem;">{{ $m->nama }}</strong>
                                <small class="text-body-secondary">NIS: {{ $m->nis ?: '-' }}</small>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-2.5 py-1 text-warning-emphasis bg-warning-subtle border border-warning-subtle fw-bold" style="font-size: 0.74rem;">
                                    {{ $m->nama_lapangan ?: '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-body-tertiary border text-body px-2.5 py-1 font-monospace" style="font-size: 0.74rem;">
                                    {{ $m->angkatan ?: '-' }}
                                </span>
                            </td>
                            <td>
                                <div class="small text-body">{{ $m->tempat_lahir ? $m->tempat_lahir . ', ' : '' }}{{ $m->tanggal_lahir ? $m->tanggal_lahir->locale('id')->translatedFormat('d F Y') : ($m->ttl_raw ?: '-') }}</div>
                                @if($m->no_hp)
                                    @php($waNum = preg_replace('/[^0-9]/', '', $m->no_hp))
                                    @php($waNum = str_starts_with($waNum, '0') ? '62' . substr($waNum, 1) : $waNum)
                                    <a href="https://wa.me/{{ $waNum }}" target="_blank" rel="noopener" class="text-success small fw-semibold text-decoration-none d-inline-flex align-items-center gap-1 mt-0.5">
                                        <i data-lucide="phone" style="width: 11px; height: 11px;"></i> {{ $m->no_hp }}
                                    </a>
                                @else
                                    <small class="text-body-secondary">—</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge rounded-pill text-uppercase px-2.5 py-1 {{ $m->tipe_anggota === 'anggota' ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-primary-subtle text-primary border border-primary-subtle' }}" style="font-size: 0.72rem; font-weight: 700;">
                                    {{ $m->tipe_anggota }}
                                </span>
                            </td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('manage.members.kta', $m) }}" class="btn btn-sm btn-outline-warning rounded-3 px-2 py-1 fw-bold" style="font-size: 0.75rem;" title="Lihat KTA Digital">
                                    KTA
                                </a>
                                <a href="{{ route('manage.members.edit', $m) }}" class="btn btn-sm btn-outline-primary rounded-3 px-2 py-1 fw-bold" style="font-size: 0.75rem;" title="Edit Data">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('manage.members.destroy', $m) }}" class="d-inline" onsubmit="return confirm('Hapus data anggota {{ $m->nama }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-2 py-1 fw-bold" style="font-size: 0.75rem;" title="Hapus Data">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-body-secondary">
                                <div class="p-4">
                                    <i data-lucide="users" style="width: 44px; height: 44px; opacity: 0.25; margin-bottom: 0.8rem; stroke-width: 1.5;"></i>
                                    <div class="fw-bold text-body">Belum ada data anggota yang cocok</div>
                                    <small class="text-body-secondary">Coba ubah kata kunci atau filter angkatan.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($members->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">
                {{ $members->links() }}
            </div>
        @endif
    </div>
</x-layouts.manage>
