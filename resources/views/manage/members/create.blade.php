<x-layouts.manage title="Tambah Anggota Baru — GPA">
    <style>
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

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="section-header-pill bg-success-subtle text-success border border-success-subtle">
                    <i data-lucide="shield-check" style="width: 13px; height: 13px;"></i>
                    Pendaftaran Anggota Resmi
                </span>
            </div>
            <h3 class="fw-bold text-body mb-1" style="letter-spacing: -0.02em;">Tambah Anggota Baru & NIA</h3>
            <p class="text-body-secondary mb-0 small">Input biodata resmi anggota. Sistem secara otomatis men-generate akun portal keanggotaan.</p>
        </div>
        <a href="{{ route('manage.members.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold" style="font-size: 0.88rem; transition: all 0.2s ease;">
            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Kembali ke Data Anggota
        </a>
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

    <div class="card bg-body luxury-card p-4 p-md-5 position-relative overflow-hidden" style="max-width: 920px;">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4, #f59e0b);"></div>

        <form method="POST" action="{{ route('manage.members.store') }}" enctype="multipart/form-data">
            @csrf

            <!-- Section 1: Nomor Identitas -->
            <div class="d-flex align-items-center gap-2.5 mb-3 pb-2 border-bottom">
                <span class="rounded-3 p-2 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i data-lucide="badge-check" style="width: 18px; height: 18px;"></i>
                </span>
                <div>
                    <h6 class="fw-bold mb-0 text-body">1. Nomor Registrasi & Sekolah</h6>
                    <small class="text-body-secondary">NIA resmi organisasi dan nomor NIS induk sekolah.</small>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">
                        <span>Nomor Induk Anggota (NIA) <span class="text-danger">*</span></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="hash" style="width:15px;height:15px;"></i></span>
                        <input type="text" name="nia" class="form-control border-start-0 ps-0 font-monospace fw-bold" placeholder="Contoh: GPA.XXIV.025" value="{{ old('nia') }}" required>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body" id="label-field-nis-create">
                        <span id="text-label-nis-create">Nomor Induk Siswa (NIS)</span>
                        <span class="badge rounded-pill bg-body-tertiary border text-body-secondary ms-1 fw-normal" id="badge-nis-hint-create" style="font-size: 0.68rem;">Siswa</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="graduation-cap" style="width:15px;height:15px;"></i></span>
                        <input type="text" name="nis" id="input_nis_create" class="form-control border-start-0 ps-0 font-monospace" placeholder="Contoh: 31282" value="{{ old('nis') }}">
                    </div>
                    <div class="form-text small text-body-secondary" id="help-text-nis-create">Password default akun login portal anggota siswa.</div>
                </div>
            </div>

            <!-- Section 2: Biodata Diri -->
            <div class="d-flex align-items-center gap-2.5 mb-3 pb-2 border-bottom">
                <span class="rounded-3 p-2 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i data-lucide="user" style="width: 18px; height: 18px;"></i>
                </span>
                <div>
                    <h6 class="fw-bold mb-0 text-body">2. Biodata & Nama Rimba</h6>
                    <small class="text-body-secondary">Identitas nama siswa dan nama julukan lapangan resmi.</small>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-7">
                    <label class="form-label small fw-bold text-body">
                        <span>Nama Lengkap Siswa <span class="text-danger">*</span></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="user-check" style="width:15px;height:15px;"></i></span>
                        <input type="text" name="nama" class="form-control border-start-0 ps-0" placeholder="Nama lengkap sesuai ijazah/akta" value="{{ old('nama') }}" required>
                    </div>
                </div>

                <div class="col-12 col-md-5">
                    <label class="form-label small fw-bold text-body">
                        <span>Nama Lapangan (Nama Rimba)</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="tag" style="width:15px;height:15px;"></i></span>
                        <input type="text" name="nama_lapangan" class="form-control border-start-0 ps-0 fw-bold text-warning-emphasis" placeholder="Contoh: Jali / Bangkep" value="{{ old('nama_lapangan') }}">
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">Tempat Lahir</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="map-pin" style="width:15px;height:15px;"></i></span>
                        <input type="text" name="tempat_lahir" class="form-control border-start-0 ps-0" placeholder="Kediri" value="{{ old('tempat_lahir') }}">
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">Tanggal Lahir</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="calendar" style="width:15px;height:15px;"></i></span>
                        <input type="date" name="tanggal_lahir" class="form-control border-start-0 ps-0" value="{{ old('tanggal_lahir') }}">
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-body">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-Laki" @selected(old('jenis_kelamin') === 'Laki-Laki')>Laki-Laki</option>
                        <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>Perempuan</option>
                    </select>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-body">Agama *</label>
                    <input type="text" name="agama" class="form-control" value="{{ old('agama', 'Islam') }}" required>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-body">Tipe Keanggotaan *</label>
                    <select name="tipe_anggota" id="select_tipe_create" class="form-select" required onchange="handleTipeCreateChange(this.value)">
                        @foreach(['anggota' => 'Anggota Aktif', 'pembina' => 'Pembina (Guru)', 'pelatih' => 'Pelatih', 'alumni' => 'Alumni (Purna)'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('tipe_anggota', 'anggota') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">Angkatan (Romawi)</label>
                    <select name="angkatan" class="form-select">
                        <option value="">Pilih Angkatan</option>
                        <option value="XXIII" @selected(old('angkatan') === 'XXIII')>XXIII (manual)</option>
                        @foreach(config('gpa.active_cohorts') as $cohort)
                            <option value="{{ $cohort }}" @selected(old('angkatan') === $cohort)>Angkatan {{ $cohort }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">Masa Purna (Khusus Pelatih/Pembina)</label>
                    <input type="date" name="tanggal_purna" class="form-control" value="{{ old('tanggal_purna') }}">
                    <div class="form-text small text-body-secondary">Wajib diisi manual untuk pelatih atau pembina.</div>
                </div>
            </div>

            <!-- Section 3: Kontak & Foto -->
            <div class="d-flex align-items-center gap-2.5 mb-3 pb-2 border-bottom">
                <span class="rounded-3 p-2 bg-warning-subtle text-warning d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i data-lucide="phone" style="width: 18px; height: 18px;"></i>
                </span>
                <div>
                    <h6 class="fw-bold mb-0 text-body">3. Kontak, Foto & Domisili</h6>
                    <small class="text-body-secondary">Informasi komunikasi aktif dan pas foto KTA digital.</small>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">Nomor WhatsApp Aktif</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="phone-call" style="width:15px;height:15px;"></i></span>
                        <input type="tel" name="no_hp" class="form-control border-start-0 ps-0" placeholder="0851XXXXXXXX" value="{{ old('no_hp') }}" inputmode="tel">
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">Pas Foto KTA (Rasio 3x4)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="camera" style="width:15px;height:15px;"></i></span>
                        <input type="file" name="foto" class="form-control border-start-0 ps-0" accept="image/jpeg,image/png,image/webp">
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold text-body">Alamat Domisili Lengkap</label>
                    <textarea name="alamat" class="form-control" rows="2" placeholder="Ds. ..., Kec. ..., Kab. Kediri">{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('manage.members.index') }}" class="btn btn-outline-secondary px-4 py-2.5 rounded-3 fw-bold">
                    Batal
                </a>
                <button type="submit" class="btn btn-luxury-submit px-4 py-2.5 rounded-3 fw-bold d-inline-flex align-items-center gap-2">
                    <i data-lucide="save" style="width: 17px; height: 17px;"></i>
                    <span>Simpan & Buat Akun Anggota</span>
                </button>
            </div>
        </form>
    </div>

    <script>
        function handleTipeCreateChange(tipe) {
            const labelNis = document.getElementById('text-label-nis-create');
            const badgeHint = document.getElementById('badge-nis-hint-create');
            const inputNis = document.getElementById('input_nis_create');
            const helpNis = document.getElementById('help-text-nis-create');

            if (tipe === 'pembina') {
                if (labelNis) labelNis.textContent = 'NUPTK (Nomor Unik Pendidik & Tenaga Kependidikan)';
                if (badgeHint) {
                    badgeHint.textContent = 'Opsional Guru';
                    badgeHint.className = 'badge rounded-pill bg-info-subtle text-info border border-info-subtle ms-1 fw-bold';
                }
                if (inputNis) inputNis.placeholder = 'Contoh: 1234567890123456 (NUPTK / Opsional)';
                if (helpNis) helpNis.textContent = 'Bersifat opsional untuk Guru Pembina. Jika tidak ada, boleh dikosongkan.';
            } else if (tipe === 'pelatih') {
                if (labelNis) labelNis.textContent = 'NUPTK / NIS / NIK';
                if (badgeHint) {
                    badgeHint.textContent = 'Opsional Pelatih';
                    badgeHint.className = 'badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle ms-1 fw-bold';
                }
                if (inputNis) inputNis.placeholder = 'Contoh: NUPTK / NIK / NIS (Opsional)';
                if (helpNis) helpNis.textContent = 'Bersifat opsional untuk Pelatih Lapangan.';
            } else {
                if (labelNis) labelNis.textContent = 'Nomor Induk Siswa (NIS)';
                if (badgeHint) {
                    badgeHint.textContent = tipe === 'alumni' ? 'Alumni' : 'Siswa';
                    badgeHint.className = 'badge rounded-pill bg-body-tertiary border text-body-secondary ms-1 fw-normal';
                }
                if (inputNis) inputNis.placeholder = 'Contoh: 31282';
                if (helpNis) helpNis.textContent = 'Password default akun login portal anggota siswa.';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const select = document.getElementById('select_tipe_create');
            if (select) {
                handleTipeCreateChange(select.value);
            }
        });
    </script>
</x-layouts.manage>
