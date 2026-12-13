<x-layouts.manage title="Calon Anggota — GPA">
    <!-- EXECUTIVE HERO HEADER -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #022c22 0%, #064e3b 50%, #047857 100%); color: #ffffff;">
        <div class="position-absolute end-0 bottom-0 p-3 opacity-10 d-none d-lg-block" style="pointer-events: none; transform: translate(10%, 20%);">
            <i data-lucide="user-round-search" style="width: 240px; height: 240px;"></i>
        </div>

        <div class="card-body p-4 p-md-5 position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7;">
                            <i data-lucide="shield-check" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Seleksi & Penerimaan PAB
                        </span>
                        <span class="badge rounded-pill px-3 py-1 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em;">
                            Data Calon Terdaftar: {{ $candidates->total() }} Orang
                        </span>
                    </div>

                    <h2 class="fw-bold mb-1" style="font-size: clamp(1.4rem, 2.5vw, 1.95rem); letter-spacing: -0.03em;">
                        Manajemen Calon Anggota (PAB)
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 650px; line-height: 1.6;">
                        Pantau seluruh proses penerimaan anggota baru GPA, validasi kehadiran pematerian ruang, jadwal diklat SAR lapangan, hingga verifikasi penerbitan NIA resmi.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('public.candidates.create') }}" target="_blank" rel="noopener" class="btn btn-light d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-success shadow-sm" style="font-size: 0.88rem;">
                        <i data-lucide="external-link" style="width: 16px; height: 16px"></i>
                        <span>Buka Form Pendaftaran</span>
                    </a>
                    <a href="{{ route('manage.candidate-topics.index') }}" class="btn d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-white border border-white-50" style="background: rgba(255, 255, 255, 0.12); font-size: 0.88rem;">
                        <i data-lucide="book-open-check" style="width: 16px; height: 16px"></i>
                        <span>Materi Mingguan</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3" style="background: rgba(16,185,129,0.15); color: #065f46;">
            <i data-lucide="check-circle-2" style="width: 22px; height: 22px; flex-shrink: 0; color: #10b981;"></i>
            <div class="fw-bold">{{ session('success') }}</div>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-start gap-3" style="background: rgba(239, 68, 68, 0.12); color: #b91c1c;">
            <i data-lucide="alert-circle" style="width: 22px; height: 22px; flex-shrink: 0; margin-top: 2px;"></i>
            <div class="fw-semibold">{{ $errors->first() }}</div>
        </div>
    @endif

    <!-- FILTER & PIPELINE STEPPER BAR -->
    <div class="card bg-body border-0 shadow-sm rounded-4 p-4 mb-4 position-relative overflow-hidden">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #3b82f6, #f59e0b);"></div>

        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <span class="small fw-bold text-uppercase text-body-secondary" style="letter-spacing: 0.08em; font-size: 0.72rem;">Alur Tahapan Seleksi Calon Anggota:</span>
            <div class="d-flex align-items-center gap-1.5 flex-wrap">
                <span class="badge rounded-pill bg-body-tertiary border text-body px-2.5 py-1 small">1. Terdaftar</span>
                <i data-lucide="chevron-right" style="width:13px;height:13px;" class="text-body-secondary"></i>
                <span class="badge rounded-pill bg-body-tertiary border text-body px-2.5 py-1 small">2. Pematerian</span>
                <i data-lucide="chevron-right" style="width:13px;height:13px;" class="text-body-secondary"></i>
                <span class="badge rounded-pill bg-body-tertiary border text-body px-2.5 py-1 small">3. Diklat Ruang</span>
                <i data-lucide="chevron-right" style="width:13px;height:13px;" class="text-body-secondary"></i>
                <span class="badge rounded-pill bg-body-tertiary border text-body px-2.5 py-1 small">4. Diklat SAR</span>
                <i data-lucide="chevron-right" style="width:13px;height:13px;" class="text-body-secondary"></i>
                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1 small fw-bold">Siap Terbit NIA</span>
            </div>
        </div>

        @if(in_array(auth()->user()?->role, ['superadmin', 'admin', 'documentation'], true) || (auth()->user()?->role === 'anggota' && auth()->user()?->is_documentation_admin))
            <div class="mb-3 d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <span class="small text-body-secondary">Pilih calon berstatus <strong>Siap NIA</strong> yang akan diterbitkan.</span>
                @if(auth()->user()?->isSuperadmin())
                    <button class="btn btn-sm btn-success fw-bold" type="submit" form="bulk-nia-issue">Terbitkan NIA Calon Terpilih</button>
                @else
                    <button class="btn btn-sm btn-success fw-bold" type="submit" form="bulk-nia-selection">Pilih Calon Tercentang untuk NIA</button>
                @endif
            </div>
        @endif
        <form id="bulk-nia-selection" method="POST" action="{{ route('manage.candidates.nia-selection.bulk') }}" class="d-none">@csrf</form>
        <form id="bulk-nia-issue" method="POST" action="{{ route('manage.candidates.nia-issue.bulk') }}" class="d-none">@csrf</form>
        <div id="nia-selection-warning" class="alert alert-warning d-none rounded-3 small fw-semibold" role="alert">
            Pilih minimal satu calon terlebih dahulu.
        </div>
        @if($errors->has('candidate_ids'))
            <div class="alert alert-danger rounded-3 small fw-semibold" role="alert">
                <i data-lucide="triangle-alert" style="width: 16px; height: 16px;"></i>
                {{ $errors->first('candidate_ids') }}
            </div>
        @endif
        @if(session('nia_incomplete_alert'))
            <script>window.addEventListener('DOMContentLoaded', () => alert('NIA tidak dapat diterbitkan. Salah satu calon yang dipilih belum melengkapi seluruh data NIA.'));</script>
        @endif
        <form method="GET" class="row g-2.5 align-items-center">
            <div class="col-12 col-lg-6">
                <div class="input-group">
                    <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="search" style="width:16px;height:16px"></i></span>
                    <input type="search" name="search" value="{{ $search }}" class="form-control border-start-0 ps-0" placeholder="Cari nama calon, kode registrasi, atau nomor WhatsApp...">
                </div>
            </div>
            <div class="col-12 col-sm-7 col-lg-4">
                <select name="stage" class="form-select bg-body">
                    <option value="">Semua Tahapan Seleksi</option>
                    @foreach([
                        'registered' => '1. Terdaftar Baru',
                        'materi' => '2. Tahap Pematerian',
                        'diklat_ruang' => '3. Tahap Diklat Ruang',
                        'diklat_sar' => '4. Tahap Diklat SAR',
                        'nia_eligible' => '5. Siap Terbit NIA',
                        'member' => '6. Resmi Anggota (NIA Terbit)',
                        'rejected' => 'Ditolak'
                    ] as $key => $label)
                        <option value="{{ $key }}" @selected($stage === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12 col-sm-5 col-lg-2 d-flex gap-2">
                <x-per-page-select :per-page="$perPage" />
                <button type="submit" class="btn btn-success flex-grow-1 fw-bold">
                    <i data-lucide="filter" style="width:15px;height:15px;display:inline;vertical-align:-2px;"></i> Filter
                </button>
                @if($search || $stage)
                    <a href="{{ route('manage.candidates.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                        <i data-lucide="x" style="width:16px;height:16px"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- MAIN DATA TABLE -->
    <div class="card bg-body border-0 shadow-sm rounded-4 overflow-hidden position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

        <div class="card-header bg-body border-0 px-4 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="fw-bold text-body mb-0" style="letter-spacing: -0.01em;">Daftar Calon Anggota</h5>
                <p class="text-body-secondary small mb-0">Total {{ $candidates->total() }} calon anggota terdata dalam sistem</p>
            </div>
            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold" style="font-size: 0.76rem;">
                Halaman {{ $candidates->currentPage() }} dari {{ $candidates->lastPage() ?: 1 }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="small text-body-secondary bg-body-tertiary">
                    <tr>
                        <th class="ps-4" style="width: 70px;">Pilih</th>
                        <th style="width: 240px;">Identitas Calon</th>
                        <th style="width: 170px;">Kode Registrasi</th>
                        <th style="width: 160px;">Tahap Berjalan</th>
                        <th>Status SAR & Seleksi</th>
                        <th>Kelengkapan Data NIA</th>
                        <th class="text-end pe-4" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($candidates as $candidate)
                        @php
                            $badgeClass = match($candidate->status) {
                                'rejected' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                'nia_eligible' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                'member' => 'bg-success-subtle text-success border border-success-subtle',
                                default => 'bg-primary-subtle text-primary border border-primary-subtle'
                            };
                            $badgeLabel = match($candidate->status) {
                                'registered' => 'Terdaftar',
                                'materi' => 'Pematerian',
                                'diklat_ruang' => 'Diklat Ruang',
                                'diklat_sar' => 'Diklat SAR',
                                'nia_eligible' => 'Siap NIA',
                                'member' => 'NIA Terbit',
                                'rejected' => 'Ditolak',
                                default => ucfirst(str_replace('_', ' ', $candidate->status))
                            };
                        @endphp
                        <tr>
                            <td class="ps-4">
                                @if($candidate->status === 'nia_eligible' && ! $candidate->approved_member_id)
                                    <input type="checkbox" name="candidate_ids[]" value="{{ $candidate->id }}" form="{{ auth()->user()?->isSuperadmin() ? 'bulk-nia-issue' : 'bulk-nia-selection' }}" @checked($candidate->nia_selected_at) aria-label="Pilih {{ $candidate->nama }}">
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-body-tertiary text-success border flex-shrink-0" style="width: 38px; height: 38px;">
                                        @if($candidate->foto)
                                            <img src="{{ asset('storage/'.$candidate->foto) }}" alt="{{ $candidate->nama }}" class="w-100 h-100 rounded-circle object-fit-cover">
                                        @else
                                            <i data-lucide="user" style="width: 18px; height: 18px;"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <strong class="text-body d-block">{{ $candidate->nama }}</strong>
                                        <small class="text-body-secondary">
                                            <i data-lucide="phone" style="width: 11px; height: 11px; display: inline; vertical-align: -1px;"></i>
                                            {{ $candidate->no_hp ?: '-' }}
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge font-monospace fw-bold" style="background: rgba(16,185,129,0.1); color: #059669; font-size: 0.78rem; padding: 5px 9px;">
                                    {{ $candidate->registration_code }}
                                </span>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-2.5 py-1 font-monospace {{ $badgeClass }}" style="font-size: 0.74rem; font-weight: 700;">
                                    {{ $badgeLabel }}
                                </span>
                            </td>
                            <td>
                                <div class="small">
                                    <span class="text-body-secondary">SAR: </span>
                                    <strong class="text-body text-capitalize">{{ str_replace('_', ' ', $candidate->diklat_sar_status ?: 'not_started') }}</strong>
                                </div>
                                <div class="text-body-secondary" style="font-size: 0.72rem;">
                                    Terdaftar: {{ $candidate->created_at?->translatedFormat('d M Y') }}
                                </div>
                            </td>
                            <td>
                                @if($candidate->hasCompleteNiaData())
                                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2 py-1"><i data-lucide="circle-check" style="width: 12px; height: 12px;"></i> Lengkap</span>
                                @else
                                    <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle px-2 py-1" title="Lengkapi semua data NIA sebelum menerbitkan NIA"><i data-lucide="circle-alert" style="width: 12px; height: 12px;"></i> Belum lengkap</span>
                                    <div class="text-danger small mt-1 fw-semibold"><i data-lucide="triangle-alert" style="width: 12px; height: 12px;"></i> NIA belum dapat diterbitkan</div>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex align-items-center gap-2">
                                    <a href="{{ route('manage.candidates.show', $candidate) }}" class="btn btn-sm btn-outline-success rounded-3 px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.78rem;">
                                        <span>Kelola</span>
                                        <i data-lucide="arrow-right" style="width: 13px; height: 13px"></i>
                                    </a>
                                    @if (auth()->user()?->isSuperadmin() && ! $candidate->approved_member_id)
                                        <form method="POST" action="{{ route('manage.candidates.destroy', $candidate) }}" class="d-inline" onsubmit="return confirm('Hapus permanen data calon anggota ini? Tindakan tidak dapat dibatalkan.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.78rem;" title="Hapus data calon anggota">
                                                <i data-lucide="trash-2" style="width: 13px; height: 13px"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    @elseif ($candidate->status === 'member' && $candidate->approved_member_id && auth()->user()?->isSuperadmin())
                                        <form method="POST" action="{{ route('manage.candidates.cancel-nia', $candidate) }}" class="d-inline" onsubmit="return confirm('Batalkan penerbitan NIA? Data anggota dan akun login akan dihapus.');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-3 px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.78rem;" title="Batalkan penerbitan NIA">
                                                <i data-lucide="rotate-ccw" style="width: 13px; height: 13px"></i>
                                                <span>Batalkan</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-body-secondary">
                                <i data-lucide="inbox" class="text-body-secondary mb-2" style="width: 36px; height: 36px; opacity: 0.3;"></i>
                                <div class="fw-semibold">Belum ada calon anggota sesuai filter pencarian.</div>
                                <small>Coba gunakan kata kunci lain atau reset filter tahapan.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($candidates->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">
                {{ $candidates->links() }}
            </div>
        @endif
    </div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('bulk-nia-selection');
        if (!form) return;
        form.addEventListener('submit', (event) => {
            const selected = document.querySelectorAll('input[name="candidate_ids[]"]:checked');
            if (selected.length === 0) {
                event.preventDefault();
                document.getElementById('nia-selection-warning')?.classList.remove('d-none');
            }
        });
    });
</script>
</x-layouts.manage>
