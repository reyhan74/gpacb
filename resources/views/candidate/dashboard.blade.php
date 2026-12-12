<x-layouts.manage title="Portal Calon Anggota — GPA">
    <style>
        .nia-next-step { --nia-accent: #176b45; --nia-soft: #e8f4ed; background: linear-gradient(135deg, #f7fbf8, #eaf5ee); border-color: #cfe3d5 !important; }
        .nia-next-step .nia-step-icon { background: var(--nia-accent); color: #fff; }
        .nia-next-step .btn-nia { background: var(--nia-accent); border-color: var(--nia-accent); color: #fff; }
        .nia-next-step .btn-nia:hover { filter: brightness(.92); color: #fff; }
        .nia-next-step .nia-step-label { background: var(--nia-soft); color: var(--nia-accent); }
        .nia-next-step .btn-warning { background: var(--nia-accent); border-color: var(--nia-accent); color: #fff; }
        .nia-next-step .btn-warning:hover { filter: brightness(.92); color: #fff; }
        [data-theme="dark"] .nia-next-step, [data-bs-theme="dark"] .nia-next-step { --nia-accent: #55c58a; background: rgba(85,197,138,.1); border-color: rgba(196,226,207,.2) !important; }
        [data-theme="dark"] .nia-next-step .text-body-secondary, [data-bs-theme="dark"] .nia-next-step .text-body-secondary { color: #aabaae !important; }
    </style>
    <!-- HERO WELCOME BANNER -->
    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden position-relative" style="background: linear-gradient(135deg, #064e3b 0%, #047857 55%, #065f46 100%); color: #ffffff;">
        <div class="position-absolute end-0 bottom-0 p-2 d-none d-lg-block" style="pointer-events: none; opacity: 0.04; transform: translate(15%, 25%);">
            <i data-lucide="compass" style="width: 220px; height: 220px;"></i>
        </div>
        <div class="card-body p-4 p-md-5 position-relative z-1">
            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="position-relative">
                        @if($candidate->foto)
                            <img src="{{ asset('storage/'.$candidate->foto) }}" alt="{{ $candidate->nama }}" class="rounded-circle object-fit-cover shadow" style="width: 72px; height: 72px; border: 3px solid rgba(255,255,255,0.3);">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 72px; height: 72px; background: rgba(255,255,255,0.15); border: 2px solid rgba(255,255,255,0.3); color: #fff;">
                                <i data-lucide="user" style="width: 34px; height: 34px;"></i>
                            </div>
                        @endif
                        <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-2 border-white rounded-circle" title="Online / Aktif"></span>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                            <span class="badge rounded-pill text-uppercase px-3 py-1" style="background: rgba(255,255,255,0.18); font-size: 0.72rem; letter-spacing: 0.08em; font-weight: 800;">
                                Calon Anggota PAB
                            </span>
                            <span class="badge rounded-pill px-2.5 py-1" style="background: #fbbf24; color: #022014; font-size: 0.72rem; font-weight: 800;">
                                <code>{{ $candidate->registration_code }}</code>
                            </span>
                            <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2.5 py-1" style="font-size: 0.72rem; font-weight: 800;">
                                Menunggu Verifikasi
                            </span>
                        </div>
                        <h2 class="fw-bold mb-1" style="font-size: clamp(1.4rem, 2.5vw, 1.85rem); letter-spacing: -0.02em;">
                            Selamat datang, {{ $candidate->nama }}!
                        </h2>
                        <p class="mb-0 opacity-75 small">
                            Persiapkan diri untuk rangkaian Diklat Ruang & Diklat SAR GPA SMK Canda Bhirawa Pare.
                        </p>
                    </div>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('candidate.profile') }}" class="btn btn-light d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-bold text-success shadow-sm" style="font-size: 0.88rem;">
                        <i data-lucide="user-pen" style="width: 16px; height: 16px;"></i> Edit Profil
                    </a>
                    <a href="{{ route('candidate.agenda') }}" class="btn d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-bold text-white border border-white-50" style="background: rgba(255,255,255,0.12); font-size: 0.88rem;">
                        <i data-lucide="calendar" style="width: 16px; height: 16px;"></i> Agenda Diklat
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

    <!-- DIKLAT SCHEDULE & GROUP BENTO CARDS -->
    <div class="row g-3 g-xl-4 mb-4">
        <!-- Diklat Ruang Card -->
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card bg-body border-0 shadow-sm rounded-4 p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #3b82f6, #2563eb);"></div>
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <span class="rounded-3 p-3 text-primary" style="background: rgba(59,130,246,0.12); width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="book-open" style="width: 24px; height: 24px;"></i>
                    </span>
                    <span class="badge rounded-pill text-bg-primary px-2.5 py-1 font-monospace" style="font-size: 0.72rem;">Tahap 1</span>
                </div>
                <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Jadwal Diklat Ruang</span>
                <h4 class="fw-bold text-body mt-1 mb-2" style="letter-spacing: -0.02em;">
                    {{ $settings->diklat_ruang_schedule?->translatedFormat('d F Y') ?: 'Belum ditentukan' }}
                </h4>
                <p class="text-body-secondary small mb-0">
                    <i data-lucide="clock" style="width: 13px; height: 13px; display: inline; vertical-align: -2px;"></i>
                    Materi kelas, survival dasar & navigasi darat.
                </p>
            </div>
        </div>

        <!-- Diklat SAR Card -->
        <div class="col-12 col-md-6 col-xl-4">
            <div class="card bg-body border-0 shadow-sm rounded-4 p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #059669);"></div>
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <span class="rounded-3 p-3 text-success" style="background: rgba(16,185,129,0.12); width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                        <i data-lucide="mountain" style="width: 24px; height: 24px;"></i>
                    </span>
                    <span class="badge rounded-pill text-bg-success px-2.5 py-1 font-monospace" style="font-size: 0.72rem;">Tahap 2</span>
                </div>
                <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Jadwal Diklat SAR</span>
                <h4 class="fw-bold text-body mt-1 mb-2" style="letter-spacing: -0.02em;">
                    {{ $settings->diklat_sar_schedule?->translatedFormat('d F Y') ?: 'Belum ditentukan' }}
                </h4>
                <p class="text-body-secondary small mb-0">
                    <i data-lucide="compass" style="width: 13px; height: 13px; display: inline; vertical-align: -2px;"></i>
                    Simulasi lapangan, SAR alam bebas & pelantikan NIA.
                </p>
            </div>
        </div>

        <!-- WhatsApp Group Card -->
        <div class="col-12 col-xl-4">
            <div class="card bg-body border-0 shadow-sm rounded-4 p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #25d366, #128c7e);"></div>
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <span class="rounded-3 p-3 text-success" style="background: rgba(37,211,102,0.15); width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; color: #128c7e !important;">
                        <i data-lucide="message-circle" style="width: 24px; height: 24px;"></i>
                    </span>
                    <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1" style="font-size: 0.72rem; font-weight: 800;">Komunitas PAB</span>
                </div>
                <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Grup WhatsApp Resmi</span>
                <h5 class="fw-bold text-body mt-1 mb-2">Koordinasi Calon Anggota</h5>
                @if($settings->whatsapp_group_link)
                    <a href="{{ $settings->whatsapp_group_link }}" target="_blank" rel="noopener" class="btn btn-sm btn-success rounded-pill px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5 mt-auto">
                        <i data-lucide="external-link" style="width: 13px; height: 13px;"></i> Gabung Grup WhatsApp
                    </a>
                @else
                    <p class="text-body-secondary small mb-0">Tautan grup WhatsApp akan dibagikan oleh panitia.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- MAIN TWO COLUMN: SELECTION PROGRESS & ACTIVITY LOG FORM -->
    <div class="row g-4 mb-4">
        <!-- Progress Steps -->
        <div class="col-12 col-lg-5">
            <div class="card bg-body border-0 shadow-sm rounded-4 p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h5 class="fw-bold text-body mb-0" style="letter-spacing: -0.01em;">Tahapan Seleksi PAB</h5>
                        <p class="text-body-secondary small mb-0">Progress penerimaan anggota baru GPA</p>
                    </div>
                    <span class="badge rounded-pill px-3 py-1.5" style="background: rgba(16,185,129,0.12); color: #059669; font-weight: 800; font-size: 0.76rem;">
                        4 Langkah
                    </span>
                </div>

                @php
                    $formatStatus = function($status) {
                        return match(strtolower((string)$status)) {
                            'selesai', 'lulus', 'passed' => ['label' => 'Lulus', 'class' => 'bg-success text-white', 'icon' => 'check-circle-2', 'color' => '#10b981'],
                            'proses' => ['label' => 'Berjalan', 'class' => 'bg-primary text-white', 'icon' => 'loader-2', 'color' => '#3b82f6'],
                            default => ['label' => 'Belum Dimulai', 'class' => 'bg-secondary-subtle text-secondary border', 'icon' => 'clock', 'color' => '#64748b']
                        };
                    };
                    $stMateri = $formatStatus($candidate->materi_status);
                    $stRuang = $formatStatus($candidate->diklat_ruang_status);
                    $stSar = $formatStatus($candidate->diklat_sar_status);

                    // Compute Progress percentage
                    $completed = 1; // Registered
                    if (in_array(strtolower((string)$candidate->materi_status), ['selesai', 'lulus', 'passed'])) $completed++;
                    if (in_array(strtolower((string)$candidate->diklat_ruang_status), ['selesai', 'lulus', 'passed'])) $completed++;
                    if (in_array(strtolower((string)$candidate->diklat_sar_status), ['selesai', 'lulus', 'passed'])) $completed++;
                    $progressPct = ($completed / 4) * 100;
                @endphp

                <!-- Progress Bar -->
                <div class="mb-4">
                    <div class="d-flex justify-content-between small fw-bold text-body-secondary mb-1">
                        <span>Status Kelulusan</span>
                        <span class="text-success">{{ $completed }}/4 Selesai ({{ $progressPct }}%)</span>
                    </div>
                    <div class="progress" style="height: 7px; border-radius: 999px;">
                        <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ $progressPct }}%;" aria-valuenow="{{ $progressPct }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>

                <div class="d-flex flex-column gap-2.5">
                    <!-- Step 1: Pendaftaran -->
                    <div class="p-3 rounded-3 d-flex align-items-center justify-content-between border" style="background: rgba(16,185,129,0.04); border-color: rgba(16,185,129,0.25);">
                        <div class="d-flex align-items-center gap-2.5">
                            <span class="badge rounded-circle p-1 bg-success text-white d-flex align-items-center justify-content-center" style="width: 26px; height: 26px;">
                                <i data-lucide="check" style="width: 14px; height: 14px;"></i>
                            </span>
                            <div>
                                <div class="fw-bold text-body small">1. Pendaftaran Online</div>
                                <div class="text-body-secondary" style="font-size: 0.72rem;">Registrasi data diri & kode login</div>
                            </div>
                        </div>
                        <span class="badge rounded-pill px-2.5 py-1 bg-success text-white" style="font-size: 0.72rem; font-weight: 700;">Lulus</span>
                    </div>

                    <!-- Step 2: Pematerian -->
                    <div class="p-3 rounded-3 d-flex align-items-center justify-content-between border bg-body-tertiary">
                        <div class="d-flex align-items-center gap-2.5">
                            <span class="badge rounded-circle p-1 d-flex align-items-center justify-content-center {{ $stMateri['class'] }}" style="width: 26px; height: 26px;">
                                @if(in_array(strtolower((string)$candidate->materi_status), ['selesai', 'lulus', 'passed']))
                                    <i data-lucide="check" style="width: 14px; height: 14px;"></i>
                                @else
                                    2
                                @endif
                            </span>
                            <div>
                                <div class="fw-bold text-body small">2. Pematerian Mingguan</div>
                                <div class="text-body-secondary" style="font-size: 0.72rem;">Resume teori & absensi online</div>
                            </div>
                        </div>
                        <span class="badge rounded-pill px-2.5 py-1 {{ $stMateri['class'] }}" style="font-size: 0.72rem; font-weight: 700;">{{ $stMateri['label'] }}</span>
                    </div>

                    <!-- Step 3: Diklat Ruang -->
                    <div class="p-3 rounded-3 d-flex align-items-center justify-content-between border bg-body-tertiary">
                        <div class="d-flex align-items-center gap-2.5">
                            <span class="badge rounded-circle p-1 d-flex align-items-center justify-content-center {{ $stRuang['class'] }}" style="width: 26px; height: 26px;">
                                @if(in_array(strtolower((string)$candidate->diklat_ruang_status), ['selesai', 'lulus', 'passed']))
                                    <i data-lucide="check" style="width: 14px; height: 14px;"></i>
                                @else
                                    3
                                @endif
                            </span>
                            <div>
                                <div class="fw-bold text-body small">3. Diklat Ruang</div>
                                <div class="text-body-secondary" style="font-size: 0.72rem;">Uji wawasan & kesiapan fisik</div>
                            </div>
                        </div>
                        <span class="badge rounded-pill px-2.5 py-1 {{ $stRuang['class'] }}" style="font-size: 0.72rem; font-weight: 700;">{{ $stRuang['label'] }}</span>
                    </div>

                    <!-- Step 4: Diklat SAR -->
                    <div class="p-3 rounded-3 d-flex align-items-center justify-content-between border bg-body-tertiary">
                        <div class="d-flex align-items-center gap-2.5">
                            <span class="badge rounded-circle p-1 d-flex align-items-center justify-content-center {{ $stSar['class'] }}" style="width: 26px; height: 26px;">
                                @if(in_array(strtolower((string)$candidate->diklat_sar_status), ['selesai', 'lulus', 'passed']))
                                    <i data-lucide="check" style="width: 14px; height: 14px;"></i>
                                @else
                                    4
                                @endif
                            </span>
                            <div>
                                <div class="fw-bold text-body small">4. Diklat SAR & Pelantikan</div>
                                <div class="text-body-secondary" style="font-size: 0.72rem;">Penetapan NIA resmi organisasi</div>
                            </div>
                        </div>
                        <span class="badge rounded-pill px-2.5 py-1 {{ $stSar['class'] }}" style="font-size: 0.72rem; font-weight: 700;">{{ $stSar['label'] }}</span>
                    </div>
                </div>

                @if($candidate->status === 'nia_eligible' && ! $candidate->nia_data_completed_at)
                    <div class="nia-next-step mt-3 rounded-4 overflow-hidden border shadow-sm">
                        <div class="p-3 p-md-4">
                            <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="nia-step-icon rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                                        <i data-lucide="badge-check" style="width: 22px; height: 22px;"></i>
                                    </div>
                                    <div>
                                        <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                            <h5 class="fw-bold mb-0 text-body">Diklat SAR selesai</h5>
                                            <span class="nia-step-label badge rounded-pill">Tahap berikutnya</span>
                                        </div>
                                        <p class="text-body-secondary small mb-0">Lengkapi data NIA/KTA agar pengurus dapat memproses penerbitan NIA kamu.</p>
                                    </div>
                                </div>
                                <a href="{{ route('candidate.nia-form') }}" class="btn btn-warning d-inline-flex align-items-center justify-content-center gap-2 rounded-3 px-3 py-2 fw-bold shadow-sm text-nowrap">
                                    <i data-lucide="file-pen-line" style="width: 17px; height: 17px;"></i> Lengkapi Data NIA
                                </a>
                            </div>
                        </div>
                    </div>
                @elseif($candidate->status === 'nia_eligible' && $candidate->nia_data_completed_at && ! $candidate->nia_issued_at)
                    <div class="alert alert-info mt-3 mb-0 rounded-4 p-3 d-flex align-items-center gap-2 border-0 shadow-sm">
                        <i data-lucide="clock-3" style="width: 20px; height: 20px;"></i>
                        <span class="small fw-bold">Data NIA sudah tersimpan. Menunggu pemilihan dan persetujuan pengurus.</span>
                    </div>
                @endif

                @if($candidate->nia_issued_at)
                    <div class="alert alert-success mt-3 mb-0 rounded-3 p-3 d-flex align-items-center gap-2">
                        <i data-lucide="award" style="width: 20px; height: 20px; color: #10b981;"></i>
                        <span class="small fw-bold">Selamat! NIA resmi kamu telah terbit. Silakan hubungi pengurus untuk serah terima KTA.</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Weekly Activity Form -->
        <div class="col-12 col-lg-7">
            <div class="card bg-body border-0 shadow-sm rounded-4 p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #f59e0b);"></div>

                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <h5 class="fw-bold mb-0 text-body" style="letter-spacing: -0.01em;">Isi Penjelasan Kegiatan Mingguan</h5>
                        <p class="text-body-secondary small mb-0">Catat resume atau materi yang kamu peroleh sebagai bukti absensi kehadiran.</p>
                    </div>
                    <span class="rounded-3 p-2 bg-success-subtle text-success">
                        <i data-lucide="clipboard-pen" style="width: 20px; height: 20px;"></i>
                    </span>
                </div>

                <form method="POST" action="{{ route('candidate.weekly-log.store') }}" id="weeklyLogForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-body">
                                <span>Tanggal Kegiatan <span class="text-danger">*</span></span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="calendar" style="width: 16px; height: 16px;"></i></span>
                                <input type="date" name="activity_date" class="form-control border-start-0 ps-0" value="{{ old('activity_date', now()->toDateString()) }}" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-body">
                                <span>Materi / Agenda <span class="text-danger">*</span></span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="book-marked" style="width: 16px; height: 16px;"></i></span>
                                <select name="topic_id" class="form-select border-start-0 ps-0" required>
                                    <option value="">Pilih agenda kegiatan</option>
                                    @foreach($topics as $topic)
                                        <option value="{{ $topic->id }}" data-activity-date="{{ $topic->activity_date?->format('Y-m-d') }}" @selected(old('topic_id') == $topic->id)>
                                            {{ $topic->activity_date?->format('d/m/Y') }} — {{ $topic->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-body">
                                <span>Resume / Penjelasan Materi <span class="text-danger">*</span></span>
                                <span class="text-body-secondary fw-normal float-end small">Tuliskan pemahamanmu</span>
                            </label>
                            <textarea name="material" rows="5" class="form-control" placeholder="Jelaskan secara ringkas materi yang kamu pelajari hari ini (contoh: teknik simpul, navigasi kompas bidik, pertolongan pertama, dsb)..." required>{{ old('material') }}</textarea>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100 mt-4 py-2.5 fw-bold d-inline-flex align-items-center justify-content-center gap-2 rounded-3 shadow-sm" id="btnSubmitLog">
                        <i data-lucide="send" style="width: 16px; height: 16px;"></i>
                        <span>Simpan Resume & Catat Absensi</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- LOG ACTIVITY HISTORY TABLE -->
    <div class="card bg-body border-0 shadow-sm rounded-4 p-4 position-relative overflow-hidden">
        <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <div>
                <h5 class="fw-bold mb-0 text-body" style="letter-spacing: -0.01em;">Riwayat Resume & Absensi Mingguan</h5>
                <p class="text-body-secondary small mb-0">Daftar kegiatan yang telah kamu laporkan</p>
            </div>
            <a href="{{ route('candidate.agenda') }}" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1 fw-bold" style="font-size: 0.78rem;">
                Lihat Kalender Agenda &rarr;
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="small text-body-secondary">
                    <tr>
                        <th class="ps-3" style="width: 140px;">Tanggal</th>
                        <th style="width: 240px;">Materi / Kegiatan</th>
                        <th>Penjelasan Resume</th>
                        <th class="text-end pe-3" style="width: 120px;">Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="ps-3 font-monospace fw-bold text-success small">
                                <i data-lucide="calendar" style="width: 13px; height: 13px; display: inline; vertical-align: -2px;"></i>
                                {{ $log->week_date->format('d/m/Y') }}
                            </td>
                            <td>
                                <strong class="text-body">{{ $log->topic?->title ?: 'Kegiatan Mandiri' }}</strong>
                            </td>
                            <td>
                                <span class="text-body-secondary small d-inline-block text-truncate" style="max-width: 480px;">
                                    {{ $log->material ?: '-' }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1">
                                    <i data-lucide="check" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Hadir
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-body-secondary">
                                <i data-lucide="clipboard-list" style="width: 36px; height: 36px; opacity: 0.3; margin-bottom: 0.8rem;"></i>
                                <p class="mb-0 fw-semibold">Belum ada catatan resume kegiatan.</p>
                                <small>Isi form di atas saat mengikuti agenda mingguan.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">
            {{ $logs->links() }}
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const date = document.querySelector('[name="activity_date"]');
            const select = document.querySelector('[name="topic_id"]');
            if (date && select) {
                const sync = () => {
                    [...select.options].forEach(option => {
                        if (!option.value) return;
                        const match = option.dataset.activityDate === date.value;
                        option.hidden = !match;
                        option.disabled = !match;
                    });
                    if (select.selectedOptions[0]?.disabled) select.value = '';
                };
                date.addEventListener('change', sync);
                sync();
            }

            const form = document.getElementById('weeklyLogForm');
            const btn = document.getElementById('btnSubmitLog');
            if (form && btn) {
                form.addEventListener('submit', () => {
                    btn.disabled = true;
                    btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Menyimpan Data...`;
                });
            }
        });
    </script>

    @if(! auth()->user()->onboarding_completed_at)
        <div class="modal fade" id="candidateOnboardingModal" tabindex="-1" aria-labelledby="candidateOnboardingTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header border-0 text-white p-4" style="background: linear-gradient(135deg, #064e3b, #047857);">
                        <div><div class="small text-white-50 fw-bold text-uppercase">Panduan Awal</div><h4 class="modal-title fw-bold mb-0" id="candidateOnboardingTitle">Selamat datang, Calon Anggota</h4></div>
                        <i data-lucide="compass" style="width:32px;height:32px"></i>
                    </div>
                    <div class="modal-body p-4 p-md-5">
                        <p class="text-body-secondary mb-4">Ikuti menu berikut untuk menyelesaikan rangkaian penerimaan anggota baru.</p>
                        <div class="row g-3">
                            <div class="col-md-6"><div class="border rounded-4 p-3 h-100"><i data-lucide="user-pen" class="text-success mb-2"></i><div class="fw-bold">Profil Saya</div><small class="text-body-secondary">Pastikan biodata, NIS lima digit, alamat, nomor WA, dan foto sudah benar.</small></div></div>
                            <div class="col-md-6"><div class="border rounded-4 p-3 h-100"><i data-lucide="calendar" class="text-primary mb-2"></i><div class="fw-bold">Agenda Diklat</div><small class="text-body-secondary">Lihat jadwal Diklat Ruang dan Diklat SAR.</small></div></div>
                            <div class="col-md-6"><div class="border rounded-4 p-3 h-100"><i data-lucide="notebook-pen" class="text-warning mb-2"></i><div class="fw-bold">Pematerian Mingguan</div><small class="text-body-secondary">Isi resume atau aktivitas sesuai materi yang tersedia.</small></div></div>
                            <div class="col-md-6"><div class="border rounded-4 p-3 h-100"><i data-lucide="list-checks" class="text-danger mb-2"></i><div class="fw-bold">Tahapan Seleksi</div><small class="text-body-secondary">Pantau status pematerian, diklat, hingga penerbitan NIA.</small></div></div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0"><form method="POST" action="{{ route('onboarding.complete') }}" class="w-100">@csrf<button class="btn btn-success w-100 py-2.5 fw-bold">Saya mengerti, mulai <i data-lucide="arrow-right" style="width:16px;height:16px"></i></button></form></div>
                </div>
            </div>
        </div>
        <script>document.addEventListener('DOMContentLoaded', function () { new bootstrap.Modal(document.getElementById('candidateOnboardingModal')).show(); });</script>
    @endif
</x-layouts.manage>
