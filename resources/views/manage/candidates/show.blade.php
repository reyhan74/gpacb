<x-layouts.manage title="Detail Calon Anggota — GPA">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge rounded-pill px-3 py-1 text-uppercase fw-bold" style="background: rgba(16,185,129,0.12); color: #059669; font-size: 0.72rem; letter-spacing: 0.08em;">
                    Verifikasi PAB
                </span>
            </div>
            <h3 class="fw-bold text-body mb-1" style="letter-spacing: -0.02em;">Detail Calon Anggota</h3>
            <p class="text-body-secondary mb-0 small">Validasi berkas identitas, evaluasi tahapan diklat, dan penerbitan NIA resmi.</p>
        </div>
        <a href="{{ route('manage.candidates.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-bold" style="font-size: 0.88rem;">
            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Kembali ke Daftar Calon
        </a>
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

    <div class="row g-4">
        <!-- LEFT: PROFILE CARD, CONTACT & REJECTION FORM -->
        <div class="col-12 col-lg-5">
            <div class="card bg-body border-0 shadow-sm rounded-4 p-4 position-relative overflow-hidden mb-4">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="position-relative">
                        @php
                            $isImg = $candidate->foto && in_array(strtolower(pathinfo($candidate->foto, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                        @endphp
                        @if($isImg)
                            <img src="{{ asset('storage/'.$candidate->foto) }}" alt="{{ $candidate->nama }}" class="rounded-circle object-fit-cover shadow-sm border border-2 border-success-subtle" style="width: 68px; height: 68px;">
                        @else
                            <div class="rounded-circle d-flex align-items-center justify-content-center bg-success-subtle text-success border border-success-subtle shadow-sm" style="width: 68px; height: 68px;">
                                <i data-lucide="user" style="width: 34px; height: 34px;"></i>
                            </div>
                        @endif
                    </div>
                    <div>
                        <h4 class="fw-bold text-body mb-0" style="letter-spacing: -0.02em;">{{ $candidate->nama }}</h4>
                        <span class="badge font-monospace fw-bold mt-1" style="background: rgba(16,185,129,0.12); color: #059669; font-size: 0.78rem; padding: 4px 8px;">
                            {{ $candidate->registration_code }}
                        </span>
                    </div>
                </div>

                <hr class="border-secondary-subtle my-3">

                <!-- Details List -->
                <div class="d-flex flex-column gap-2.5 small text-body-secondary mb-3">
                    <div class="d-flex justify-content-between py-1 border-bottom border-light-subtle">
                        <span>Nomor WhatsApp:</span>
                        <a href="https://wa.me/{{ preg_replace('/\\D+/', '', $candidate->no_hp) }}" target="_blank" rel="noopener" class="text-success fw-bold text-decoration-none">
                            <i data-lucide="phone" style="width: 12px; height: 12px; display: inline;"></i> {{ $candidate->no_hp }}
                        </a>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom border-light-subtle">
                        <span>Nomor Induk Siswa (NIS):</span>
                        <strong class="text-body font-monospace">{{ $candidate->nis ?: '-' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom border-light-subtle">
                        <span>Angkatan:</span>
                        <strong class="text-body">{{ $candidate->angkatan ?: '-' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom border-light-subtle">
                        <span>Tempat, Tgl Lahir:</span>
                        <strong class="text-body">{{ $candidate->tempat_lahir ?: '-' }}, {{ $candidate->tanggal_lahir?->format('d/m/Y') ?: '-' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom border-light-subtle">
                        <span>Jenis Kelamin:</span>
                        <strong class="text-body">{{ $candidate->jenis_kelamin ?: '-' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom border-light-subtle">
                        <span>Agama:</span>
                        <strong class="text-body">{{ $candidate->agama ?: '-' }}</strong>
                    </div>
                    <div class="py-1">
                        <span class="d-block mb-1">Alamat Domisili:</span>
                        <div class="p-2.5 rounded-3 bg-body-tertiary text-body border" style="font-size: 0.84rem; line-height: 1.5;">
                            {{ $candidate->alamat ?: 'Alamat belum diisi.' }}
                        </div>
                    </div>
                    @if($candidate->motivasi)
                        <div class="py-1">
                            <span class="d-block mb-1">Motivasi Bergabung:</span>
                            <div class="p-2.5 rounded-3 bg-body-tertiary text-body border font-italic" style="font-size: 0.84rem; line-height: 1.5;">
                                "{{ $candidate->motivasi }}"
                            </div>
                        </div>
                    @endif
                </div>

                @php
                    $dataGaps = $candidate->niaDataGaps();
                @endphp
                @if($dataGaps !== [] || auth()->user()?->isSuperadmin() || auth()->user()?->role === 'admin')
                    <div class="alert {{ $dataGaps !== [] ? 'alert-warning' : 'alert-info' }} border-0 rounded-3 p-3 mb-3" style="background: {{ $dataGaps !== [] ? 'rgba(245,158,11,.13)' : 'rgba(13,202,240,.12)' }};">
                        <div class="d-flex align-items-start gap-2">
                            <i data-lucide="triangle-alert" class="text-warning" style="width:18px;height:18px;flex-shrink:0;margin-top:2px"></i>
                            <div class="small">
                                <strong class="d-block text-body mb-1">{{ $dataGaps !== [] ? 'Data perlu dilengkapi' : 'Kirim koreksi data custom' }}</strong>
                                @if($dataGaps !== [])
                                    <ul class="mb-2 ps-3 text-body-secondary">
                                        @foreach($dataGaps as $gap)<li>{{ $gap }}</li>@endforeach
                                    </ul>
                                @endif
                                @if(auth()->user()?->isSuperadmin() || auth()->user()?->role === 'admin')
                                    <form method="POST" action="{{ route('manage.candidates.send-data-notification', $candidate) }}" onsubmit="return confirm('Kirim notifikasi WhatsApp ke calon anggota?')">
                                        @csrf
                                        <label class="form-label fw-semibold text-body mb-1">Catatan tambahan (opsional)</label>
                                        <textarea name="custom_note" class="form-control form-control-sm mb-2" rows="2" maxlength="1000" placeholder="Contoh: Alamat belum lengkap, tulis RT/RW dan desa.">{{ old('custom_note') }}</textarea>
                                        <button type="submit" class="btn btn-warning btn-sm fw-bold d-inline-flex align-items-center gap-1">
                                            <i data-lucide="send" style="width:14px;height:14px"></i> Kirim Notifikasi WhatsApp
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Rejection Section -->
                @if($candidate->status !== 'rejected' && $candidate->status !== 'member')
                    <div class="mt-2 pt-3 border-top">
                        <button class="btn btn-sm btn-outline-danger w-100 d-inline-flex align-items-center justify-content-center gap-1.5 rounded-3 fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#rejectCollapse" aria-expanded="false">
                            <i data-lucide="user-x" style="width: 14px; height: 14px;"></i> Tolak Calon Anggota Ini
                        </button>
                        <div class="collapse mt-2" id="rejectCollapse">
                            <div class="card card-body bg-danger-subtle border-danger-subtle rounded-3 p-3">
                                <form method="POST" action="{{ route('manage.candidates.reject', $candidate) }}">
                                    @csrf
                                    @method('PATCH')
                                    <label class="form-label text-danger small fw-bold mb-1">Alasan Penolakan Seleksi *</label>
                                    <textarea name="rejection_reason" class="form-control form-control-sm mb-2" rows="3" placeholder="Tuliskan catatan evaluasi penolakan..." required></textarea>
                                    <button type="submit" class="btn btn-danger btn-sm w-100 fw-bold" onclick="return confirm('Apakah Anda yakin ingin menolak calon anggota ini?')">
                                        Konfirmasi Penolakan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @elseif($candidate->status === 'rejected')
                    <div class="alert alert-danger border-0 rounded-3 p-3 mb-0">
                        <strong class="d-block mb-1"><i data-lucide="x-circle" style="width: 15px; height: 15px; display: inline;"></i> Status: Calon Ditolak</strong>
                        <small>Alasan: {{ $candidate->rejection_reason ?: 'Tidak memenuhi kualifikasi seleksi.' }}</small>
                    </div>
                @endif
            </div>
        </div>

        <!-- RIGHT: STEP PROGRESSION & ISSUE NIA -->
        <div class="col-12 col-lg-7">
            <div class="card bg-body border-0 shadow-sm rounded-4 p-4 p-md-5 position-relative overflow-hidden mb-4">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #f59e0b);"></div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h5 class="fw-bold mb-0 text-body" style="letter-spacing: -0.01em;">Evaluasi Tahapan Pendidikan & Diklat</h5>
                        <p class="text-body-secondary small mb-0">Perbarui status kelulusan peserta per tahapan seleksi resmi.</p>
                    </div>
                    <span class="rounded-3 p-2 bg-success-subtle text-success">
                        <i data-lucide="award" style="width: 22px; height: 22px;"></i>
                    </span>
                </div>

                @php
                    $stages = [
                        'materi' => ['title' => '1. Pematerian Mingguan', 'desc' => 'Evaluasi resume & absensi materi mingguan', 'color' => '#10b981'],
                        'diklat_ruang' => ['title' => '2. Diklat Ruang', 'desc' => 'Uji materi kelas & kesiapan fisik calon anggota', 'color' => '#3b82f6'],
                        'diklat_sar' => ['title' => '3. Diklat SAR Lapangan', 'desc' => 'Simulasi survival, navigasi lapangan & ujian akhir', 'color' => '#f59e0b']
                    ];
                @endphp

                <div class="d-flex flex-column gap-3 mb-4">
                    @foreach($stages as $key => $stg)
                        @php
                            $currStatus = $candidate->{$key.'_status'};
                            $statusBadge = match(strtolower((string)$currStatus)) {
                                'passed', 'lulus' => 'bg-success text-white',
                                'attended', 'mengikuti' => 'bg-primary text-white',
                                'failed', 'gagal' => 'bg-danger text-white',
                                default => 'bg-secondary-subtle text-body-secondary border'
                            };
                            $statusLabel = match(strtolower((string)$currStatus)) {
                                'passed', 'lulus' => 'Lulus',
                                'attended', 'mengikuti' => 'Mengikuti',
                                'failed', 'gagal' => 'Tidak Mengikuti / Gagal',
                                default => 'Belum Dimulai'
                            };
                        @endphp
                        <div class="border rounded-4 p-3 bg-body-tertiary position-relative">
                            <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                                <div>
                                    <strong class="text-body" style="font-size: 0.95rem;">{{ $stg['title'] }}</strong>
                                    <div class="text-body-secondary" style="font-size: 0.76rem;">{{ $stg['desc'] }}</div>
                                </div>
                                <span class="badge rounded-pill px-3 py-1 font-monospace {{ $statusBadge }}" style="font-size: 0.74rem; font-weight: 700;">
                                    {{ $statusLabel }}
                                </span>
                            </div>

                            @if($candidate->status !== 'member' && $candidate->status !== 'rejected')
                                <form method="POST" action="{{ route('manage.candidates.stage', $candidate) }}" class="mt-3 pt-3 border-top">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="stage" value="{{ $key }}">

                                    <div class="row g-3">
                                        <div class="col-12 col-md-6">
                                            <label class="form-label small fw-bold text-body-secondary mb-1">Hasil Evaluasi *</label>
                                            <select name="result" class="form-select" required>
                                                <option value="">Pilih Hasil Evaluasi</option>
                                                <option value="attended" @selected($currStatus === 'attended')>Mengikuti</option>
                                                <option value="passed" @selected($currStatus === 'passed')>Lulus Tahap Ini</option>
                                                <option value="failed" @selected($currStatus === 'failed')>Gagal / Tidak Hadir</option>
                                            </select>
                                        </div>
                                        <div class="col-12 col-md-6">
                                            <label class="form-label small fw-bold text-body-secondary mb-1">Tanggal Kegiatan</label>
                                            <input type="date" name="date" value="{{ $candidate->{$key.'_date'}?->format('Y-m-d') }}" class="form-control" title="Tanggal Pelaksanaan">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-bold text-body-secondary mb-1">Catatan Tambahan (Opsional)</label>
                                            <input type="text" name="notes" class="form-control" placeholder="Tuliskan catatan evaluasi nilai atau keterangan..." value="{{ old('notes') }}">
                                        </div>
                                        <div class="col-12 d-flex justify-content-end mt-2">
                                            <button type="submit" class="btn btn-success px-4 py-2 fw-bold d-inline-flex align-items-center gap-1.5 rounded-3 shadow-sm">
                                                <i data-lucide="check" style="width: 16px; height: 16px;"></i>
                                                <span>Simpan Evaluasi {{ $stg['title'] }}</span>
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>

                <!-- ISSUE NIA ACTION -->
                @if($candidate->status === 'nia_eligible')
                    <div class="card bg-success-subtle border-success-subtle rounded-4 p-4 text-center">
                        <div class="rounded-circle p-2 bg-success text-white mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 48px; height: 48px;">
                            <i data-lucide="award" style="width: 26px; height: 26px;"></i>
                        </div>
                        <h5 class="fw-bold text-success mb-1">Seluruh Tahapan Lulus — Lengkapi Form NIA/KTA</h5>
                        <p class="text-body-secondary small mb-3">Peserta telah menyelesaikan seluruh tahapan. Lengkapi Form NIA/KTA terlebih dahulu; NIA hanya diterbitkan setelah data lengkap dan disetujui manajemen.</p>
                        @if($candidate->nia_selected_at)
                            <div class="alert alert-info py-2 small">Dipilih untuk diterbitkan NIA.</div>
                            <a href="{{ route('manage.candidates.nia-form', $candidate) }}" class="btn btn-success fw-bold px-4 py-2.5 rounded-3 shadow-sm">Lengkapi Data NIA</a>
                        @else
                            <form method="POST" action="{{ route('manage.candidates.nia-selection', $candidate) }}" class="d-inline">@csrf @method('PATCH')<input type="hidden" name="selected" value="1"><button class="btn btn-warning fw-bold px-4 py-2.5 rounded-3">Pilih untuk Terbit NIA</button></form>
                        @endif
                        @if(auth()->user()?->isSuperadmin())
                            @if($candidate->hasCompleteNiaData())
                                <form method="POST" action="{{ route('manage.candidates.approve-nia', $candidate) }}" class="mt-2">@csrf @method('PATCH')<button class="btn btn-primary fw-bold px-4 py-2.5 rounded-3">Setujui & Terbitkan NIA</button></form>
                            @else
                                <div class="alert alert-warning py-2 small mt-2 mb-0 d-flex align-items-start gap-2"><i data-lucide="triangle-alert" style="width: 15px; height: 15px; flex-shrink: 0;"></i><span><strong>NIA belum dapat diterbitkan.</strong><br>Lengkapi seluruh data NIA terlebih dahulu, lalu simpan kembali.</span></div>
                            @endif
                        @endif
                    </div>
                @elseif($candidate->status === 'member')
                    <div class="alert alert-success rounded-4 p-3.5 d-flex align-items-center gap-3 border-0 shadow-sm" style="background: rgba(16,185,129,0.15); color: #065f46;">
                        <i data-lucide="check-check" style="width: 24px; height: 24px; color: #10b981; flex-shrink: 0;"></i>
                        <div>
                            <div class="fw-bold mb-0.5">NIA Resmi Berhasil Diterbitkan</div>
                            <small>Calon anggota ini telah resmi dilantik menjadi anggota Generasi Pencinta Alam.</small>
                        </div>
                        @if(auth()->user()?->isSuperadmin())
                            <form method="POST" action="{{ route('manage.candidates.cancel-nia', $candidate) }}" onsubmit="return confirm('Batalkan penerbitan NIA? Data anggota dipertahankan, akun akan dinonaktifkan.');">
                                @csrf @method('PATCH')
                                <button class="btn btn-outline-danger btn-sm fw-bold text-nowrap">Batalkan Penerbitan</button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.manage>
