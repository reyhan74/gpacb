<x-layouts.manage title="Edit Anggota: {{ $member->nia }} — GPA">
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
        .section-header-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 0.35rem 0.85rem;
            border-radius: 9999px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.18) !important;
        }
    </style>

    <!-- EXECUTIVE HERO HEADER -->
    <div class="card rounded-4 p-4 p-md-5 mb-4 luxury-hero text-white">
        <div class="position-absolute end-0 bottom-0 p-3 d-none d-xl-block" style="pointer-events: none; opacity: 0.04; transform: translate(15%, 25%); z-index: 0;">
            <i data-lucide="user-check" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="pe-lg-3">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="shield-check" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Pembaruan Data Anggota
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning font-monospace" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            NIA: {{ $member->nia }}
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Edit Anggota: {{ $member->nama }}
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Perbarui identitas keanggotaan, nama rimba, kontak komunikasi, role penugasan (Anggota, Pembina, Pelatih), serta NUPTK / NIS.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manage.members.kta', $member) }}" class="btn btn-light d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-success shadow-sm" style="font-size: 0.88rem;">
                        <i data-lucide="id-card" style="width: 16px; height: 16px"></i>
                        <span>Lihat KTA Digital</span>
                    </a>
                    <a href="{{ route('manage.members.index') }}" class="btn d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-white border border-white-50" style="background: rgba(255, 255, 255, 0.12); font-size: 0.88rem;">
                        <i data-lucide="arrow-left" style="width: 16px; height: 16px"></i>
                        <span>Kembali</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-start gap-3 luxury-card" style="background: rgba(239, 68, 68, 0.12); color: #b91c1c;">
            <i data-lucide="alert-circle" style="width: 22px; height: 22px; flex-shrink: 0; margin-top: 2px;"></i>
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <!-- LEFT: MEMBER IDENTITY SUMMARY CARD -->
        <div class="col-12 col-lg-4">
            <div class="card bg-body luxury-card p-4 text-center h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

                <div class="mb-3 mt-2">
                    @if($member->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($member->foto))
                        <img id="member-photo-preview" src="{{ '/storage/' . ltrim($member->foto, '/') }}" alt="{{ $member->nama }}" class="rounded-4 border shadow-sm" style="width: 130px; height: 170px; object-fit: cover;">
                    @else
                        <div id="member-photo-preview-placeholder" class="rounded-4 border mx-auto d-flex flex-column align-items-center justify-content-center shadow-sm" style="width: 130px; height: 170px; background: #581c87; color: #ffffff;">
                            <i data-lucide="camera" style="width: 32px; height: 32px; opacity: 0.8; margin-bottom: 6px;"></i>
                            <span class="fw-bold small">FOTO 3×4</span>
                        </div>
                        <img id="member-photo-preview" alt="Preview baru" class="rounded-4 border shadow-sm d-none mx-auto" style="width: 130px; height: 170px; object-fit: cover;">
                    @endif
                </div>

                <h5 class="fw-bold text-body mb-1" style="font-size: 1.05rem;">{{ $member->nama }}</h5>
                <span class="badge font-monospace fw-bold mb-2" style="background: rgba(16,185,129,0.12); color: #059669; font-size: 0.82rem; padding: 5px 10px; border: 1px solid rgba(16,185,129,0.2);">
                    {{ $member->nia }}
                </span>

                <div class="mb-3">
                    <span class="badge rounded-pill text-uppercase px-2.5 py-1 fw-bold {{ $member->tipe_anggota === 'pembina' ? 'bg-info-subtle text-info border border-info-subtle' : ($member->tipe_anggota === 'pelatih' ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-success-subtle text-success border border-success-subtle') }}" style="font-size: 0.75rem;">
                        Peran: {{ $member->tipe_anggota }}
                    </span>
                    @if($member->nama_lapangan)
                        <div class="small fw-bold text-warning-emphasis mt-1">"{{ $member->nama_lapangan }}"</div>
                    @endif
                </div>

                <div class="p-3 bg-body-tertiary rounded-3 border text-start small text-body-secondary mt-auto">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span>Angkatan:</span>
                        <strong class="text-body font-monospace">{{ $member->angkatan ?: '-' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span id="label-summary-nis">NIS / NUPTK:</span>
                        <strong class="text-body font-monospace">{{ $member->nis ?: '-' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span>Status:</span>
                        <span class="badge bg-success-subtle text-success">{{ $member->status_keanggotaan }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT: EDIT FORM -->
        <div class="col-12 col-lg-8">
            <div class="card bg-body luxury-card p-4 p-md-5 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4, #f59e0b);"></div>

                <form method="POST" action="{{ route('manage.members.update', $member) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <!-- SECTION 1: NOMOR IDENTITAS & SEKOLAH -->
                    <div class="d-flex align-items-center gap-2.5 mb-3 pb-2 border-bottom">
                        <span class="rounded-3 p-2 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i data-lucide="badge-check" style="width: 18px; height: 18px;"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0 text-body">1. Nomor Registrasi & Nomor Induk</h6>
                            <small class="text-body-secondary">NIA resmi organisasi dan NIS (Siswa) atau NUPTK (Guru/Pembina).</small>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-body">
                                <span>Nomor Induk Anggota (NIA)</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary border-end-0 text-body-secondary font-monospace"><i data-lucide="hash" style="width:15px;height:15px;"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0 font-monospace fw-bold bg-body-tertiary" value="{{ $member->nia }}" disabled readonly>
                            </div>
                            <div class="form-text small text-body-secondary">NIA unik permanen terdaftar di sistem.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-body" id="label-field-nis">
                                <span id="text-label-nis">Nomor Induk Siswa (NIS)</span>
                                <span class="badge rounded-pill bg-body-tertiary border text-body-secondary ms-1 fw-normal" id="badge-nis-hint" style="font-size: 0.68rem;">Siswa</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="graduation-cap" style="width:15px;height:15px;"></i></span>
                                <input type="text" name="nis" id="input_nis" class="form-control border-start-0 ps-0 font-monospace" placeholder="Contoh: 31282" value="{{ old('nis', $member->nis) }}">
                            </div>
                            <div class="form-text small text-body-secondary" id="help-text-nis">Untuk pembina/guru, ganti menjadi NUPTK (bersifat opsional).</div>
                        </div>
                    </div>

                    <!-- SECTION 2: BIODATA & PERAN KEANGGOTAAN -->
                    <div class="d-flex align-items-center gap-2.5 mb-3 pb-2 border-bottom">
                        <span class="rounded-3 p-2 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i data-lucide="user" style="width: 18px; height: 18px;"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0 text-body">2. Biodata & Peran Organisasi</h6>
                            <small class="text-body-secondary">Nama lengkap, nama rimba, dan peran spesifik (Anggota, Pembina, Pelatih).</small>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-7">
                            <label class="form-label small fw-bold text-body">
                                <span>Nama Lengkap <span class="text-danger">*</span></span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="user-check" style="width:15px;height:15px;"></i></span>
                                <input type="text" name="nama" class="form-control border-start-0 ps-0 fw-bold" placeholder="Nama lengkap sesuai ijazah/akta" value="{{ old('nama', $member->nama) }}" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-5">
                            <label class="form-label small fw-bold text-body">
                                <span>Nama Lapangan (Nama Rimba)</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="tag" style="width:15px;height:15px;"></i></span>
                                <input type="text" name="nama_lapangan" class="form-control border-start-0 ps-0 fw-bold text-warning-emphasis" placeholder="Contoh: Jali / Jenset" value="{{ old('nama_lapangan', $member->nama_lapangan) }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-body">Tempat Lahir</label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="map-pin" style="width:15px;height:15px;"></i></span>
                                <input type="text" name="tempat_lahir" class="form-control border-start-0 ps-0" placeholder="Kediri" value="{{ old('tempat_lahir', $member->tempat_lahir) }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-body">Tanggal Lahir</label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="calendar" style="width:15px;height:15px;"></i></span>
                                <input type="date" name="tanggal_lahir" class="form-control border-start-0 ps-0" value="{{ old('tanggal_lahir', $member->tanggal_lahir?->format('Y-m-d')) }}">
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold text-body">Jenis Kelamin *</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="Laki-Laki" @selected(old('jenis_kelamin', $member->jenis_kelamin) === 'Laki-Laki')>Laki-Laki</option>
                                <option value="Perempuan" @selected(old('jenis_kelamin', $member->jenis_kelamin) === 'Perempuan')>Perempuan</option>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold text-body">Agama *</label>
                            <input type="text" name="agama" class="form-control" value="{{ old('agama', $member->agama) }}" required>
                        </div>

                        <div class="col-12 col-md-4">
                            <label class="form-label small fw-bold text-body">
                                <span>Peran / Tipe Anggota <span class="text-danger">*</span></span>
                            </label>
                            <select name="tipe_anggota" id="select_tipe_anggota" class="form-select fw-semibold" required onchange="handleTipeAnggotaChange(this.value)">
                                <option value="anggota" @selected(old('tipe_anggota', $member->tipe_anggota) === 'anggota')>Anggota (Siswa)</option>
                                <option value="pembina" @selected(old('tipe_anggota', $member->tipe_anggota) === 'pembina')>Pembina (Guru)</option>
                                <option value="pelatih" @selected(old('tipe_anggota', $member->tipe_anggota) === 'pelatih')>Pelatih (Lapangan)</option>
                                <option value="alumni" @selected(old('tipe_anggota', $member->tipe_anggota) === 'alumni')>Alumni (Purna)</option>
                            </select>
                            <div class="form-text small text-body-secondary">Masing-masing memiliki role sistem tersendiri.</div>
                        </div>

                        <div class="col-12 col-md-6" id="wrapper-purna">
                            <label class="form-label small fw-bold text-body">Masa Purna (Khusus Pembina/Pelatih)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="clock" style="width:15px;height:15px;"></i></span>
                                <input type="date" name="tanggal_purna" class="form-control border-start-0 ps-0" value="{{ old('tanggal_purna', $member->tanggal_purna?->format('Y-m-d')) }}">
                            </div>
                            <div class="form-text small text-body-secondary">Wajib diatur jika status Pembina / Pelatih.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-body">Angkatan (Romawi)</label>
                            <select name="angkatan" class="form-select">
                                <option value="">Pilih Angkatan</option>
                                <option value="XXIII" @selected(old('angkatan', $member->angkatan) === 'XXIII')>XXIII (manual)</option>
                                @foreach(config('gpa.active_cohorts') as $cohort)
                                    <option value="{{ $cohort }}" @selected(old('angkatan', $member->angkatan) === $cohort)>Angkatan {{ $cohort }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- SECTION 3: KONTAK & FOTO -->
                    <div class="d-flex align-items-center gap-2.5 mb-3 pb-2 border-bottom">
                        <span class="rounded-3 p-2 bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i data-lucide="phone" style="width: 18px; height: 18px;"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0 text-body">3. Kontak, Foto & Domisili</h6>
                            <small class="text-body-secondary">Nomor WhatsApp resmi dan pas foto KTA digital.</small>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-body">Nomor WhatsApp Aktif</label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="phone-call" style="width:15px;height:15px;"></i></span>
                                <input type="tel" name="no_hp" class="form-control border-start-0 ps-0" placeholder="0851XXXXXXXX" value="{{ old('no_hp', $member->no_hp) }}" inputmode="tel">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-body">
                                <span>Ganti Pas Foto KTA (Rasio 3x4)</span>
                                <span class="text-body-secondary fw-normal float-end small">Maks. 3 MB</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="camera" style="width:15px;height:15px;"></i></span>
                                <input type="file" name="foto" class="form-control border-start-0 ps-0" accept="image/jpeg,image/png,image/webp" onchange="previewEditMemberPhoto(this)">
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold text-body">Alamat Domisili Lengkap</label>
                            <textarea name="alamat" class="form-control" rows="2" placeholder="Ds. ..., Kec. ..., Kab. Kediri">{{ old('alamat', $member->alamat) }}</textarea>
                        </div>
                    </div>

                    <!-- SECTION 4: KREDENSIAL AKUN LOGIN (OPSIONAL RESET PASSWORD) -->
                    <div class="d-flex align-items-center gap-2.5 mb-3 pb-2 border-bottom">
                        <span class="rounded-3 p-2 bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i data-lucide="key-round" style="width: 18px; height: 18px;"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0 text-body">4. Akun Login & Reset Kata Sandi (Opsional)</h6>
                            <small class="text-body-secondary">Kelola akses portal. Kosongkan jika tidak ingin mengubah password akun.</small>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-body">Email Akun Terdaftar</label>
                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary border-end-0 text-body-secondary"><i data-lucide="mail" style="width:15px;height:15px;"></i></span>
                                <input type="email" class="form-control border-start-0 ps-0 bg-body-tertiary font-monospace" value="{{ $member->user?->email ?: strtolower(str_replace('.', '', $member->nia)).'@gpa.sch.id' }}" disabled readonly>
                            </div>
                            <div class="form-text small text-body-secondary">Akun dapat login menggunakan Email atau Nomor NIA resmi.</div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label small fw-bold text-body">
                                <span>Reset Kata Sandi Baru</span>
                                <span class="text-body-secondary fw-normal float-end small">Minimal 4 karakter</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="lock" style="width:15px;height:15px;"></i></span>
                                <input type="text" name="password" class="form-control border-start-0 ps-0 font-monospace" placeholder="Kosongkan jika tidak ingin mereset password">
                            </div>
                            <div class="form-text small text-body-secondary">Contoh: 1234 atau password kustom lainnya.</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('manage.members.index') }}" class="btn btn-outline-secondary px-4 py-2.5 rounded-3 fw-bold">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-luxury-submit px-4 py-2.5 rounded-3 fw-bold d-inline-flex align-items-center gap-2">
                            <i data-lucide="save" style="width: 17px; height: 17px;"></i>
                            <span>Simpan Perubahan Anggota</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function handleTipeAnggotaChange(tipe) {
            const labelNis = document.getElementById('text-label-nis');
            const badgeHint = document.getElementById('badge-nis-hint');
            const inputNis = document.getElementById('input_nis');
            const helpNis = document.getElementById('help-text-nis');
            const summaryLabel = document.getElementById('label-summary-nis');

            if (tipe === 'pembina') {
                if (labelNis) labelNis.textContent = 'NUPTK (Nomor Unik Pendidik & Tenaga Kependidikan)';
                if (badgeHint) {
                    badgeHint.textContent = 'Opsional Guru';
                    badgeHint.className = 'badge rounded-pill bg-info-subtle text-info border border-info-subtle ms-1 fw-bold';
                }
                if (inputNis) inputNis.placeholder = 'Contoh: 1234567890123456 (NUPTK / Opsional)';
                if (helpNis) helpNis.textContent = 'Bersifat opsional untuk Guru Pembina. Jika tidak ada, boleh dikosongkan.';
                if (summaryLabel) summaryLabel.textContent = 'NUPTK:';
            } else if (tipe === 'pelatih') {
                if (labelNis) labelNis.textContent = 'NUPTK / NIS / NIK';
                if (badgeHint) {
                    badgeHint.textContent = 'Opsional Pelatih';
                    badgeHint.className = 'badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle ms-1 fw-bold';
                }
                if (inputNis) inputNis.placeholder = 'Contoh: NUPTK / NIK / NIS (Opsional)';
                if (helpNis) helpNis.textContent = 'Bersifat opsional untuk Pelatih Lapangan.';
                if (summaryLabel) summaryLabel.textContent = 'NUPTK / NIK:';
            } else {
                if (labelNis) labelNis.textContent = 'Nomor Induk Siswa (NIS)';
                if (badgeHint) {
                    badgeHint.textContent = tipe === 'alumni' ? 'Alumni' : 'Siswa';
                    badgeHint.className = 'badge rounded-pill bg-body-tertiary border text-body-secondary ms-1 fw-normal';
                }
                if (inputNis) inputNis.placeholder = 'Contoh: 31282';
                if (helpNis) helpNis.textContent = 'Password default akun login portal anggota siswa.';
                if (summaryLabel) summaryLabel.textContent = 'NIS:';
            }
        }

        function previewEditMemberPhoto(input) {
            const file = input.files?.[0];
            if (!file) return;
            const preview = document.getElementById('member-photo-preview');
            const placeholder = document.getElementById('member-photo-preview-placeholder');
            if (preview) {
                preview.src = URL.createObjectURL(file);
                preview.classList.remove('d-none');
            }
            if (placeholder) {
                placeholder.classList.add('d-none');
            }
        }

        // Initialize state based on loaded tipe_anggota
        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('select_tipe_anggota');
            if (select) {
                handleTipeAnggotaChange(select.value);
            }
        });
    </script>
</x-layouts.manage>
