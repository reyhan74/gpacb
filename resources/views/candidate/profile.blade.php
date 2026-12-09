<x-layouts.manage title="Profil Calon Anggota — GPA">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge rounded-pill px-3 py-1 text-uppercase fw-bold" style="background: rgba(16,185,129,0.12); color: #059669; font-size: 0.72rem; letter-spacing: 0.08em;">
                    Identitas & Akun
                </span>
            </div>
            <h3 class="fw-bold text-body mb-1" style="letter-spacing: -0.02em;">Profil Calon Anggota</h3>
            <p class="text-body-secondary mb-0 small">Perbarui data nama, nomor kontak WhatsApp, dan foto resmi calon anggota.</p>
        </div>
        <a href="{{ route('candidate.dashboard') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-bold" style="font-size: 0.88rem;">
            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Kembali ke Dashboard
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
        <!-- LEFT: AVATAR CARD & REGISTRATION DETAILS -->
        <div class="col-12 col-lg-4">
            <div class="card bg-body border-0 shadow-sm rounded-4 p-4 text-center position-relative overflow-hidden h-100">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

                <div class="my-3 position-relative d-inline-block mx-auto">
                    @if($candidate->foto)
                        <img src="{{ asset('storage/'.$candidate->foto) }}" alt="{{ $candidate->nama }}" class="rounded-circle object-fit-cover shadow-sm border border-3 border-success-subtle" style="width: 120px; height: 120px;" id="avatarPreview">
                    @else
                        <div class="rounded-circle d-flex align-items-center justify-content-center shadow-sm mx-auto" style="width: 120px; height: 120px; background: rgba(16,185,129,0.1); border: 2px dashed rgba(16,185,129,0.4); color: #10b981;" id="avatarPreviewPlaceholder">
                            <i data-lucide="user" style="width: 54px; height: 54px;"></i>
                        </div>
                        <img src="" alt="Preview" class="rounded-circle object-fit-cover shadow-sm border border-3 border-success-subtle d-none" style="width: 120px; height: 120px;" id="avatarPreview">
                    @endif
                </div>

                <h5 class="fw-bold mb-1 text-body">{{ $candidate->nama }}</h5>
                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1 mb-3 fw-bold font-monospace" style="font-size: 0.78rem;">
                    {{ $candidate->registration_code }}
                </span>

                <div class="border-top pt-3 text-start small text-body-secondary d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between">
                        <span>Status Seleksi:</span>
                        <strong class="text-success text-capitalize">{{ str_replace('_', ' ', $candidate->status) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Email Akun:</span>
                        <strong class="text-body font-monospace">{{ auth()->user()->email }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Tgl Terdaftar:</span>
                        <strong class="text-body">{{ $candidate->created_at?->format('d/m/Y') }}</strong>
                    </div>
                </div>

                <div class="alert alert-light border small text-start mt-3 mb-0 text-body-secondary rounded-3 p-2.5">
                    <i data-lucide="info" style="width: 14px; height: 14px; display: inline; vertical-align: -2px; color: #10b981;"></i>
                    Foto akan digunakan pada rekam berkas seleksi dan sertifikat/KTA saat dilantik.
                </div>
            </div>
        </div>

        <!-- RIGHT: EDIT PROFILE FORM -->
        <div class="col-12 col-lg-8">
            <div class="card bg-body border-0 shadow-sm rounded-4 p-4 p-md-5 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #f59e0b);"></div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h5 class="fw-bold mb-0 text-body" style="letter-spacing: -0.01em;">Pembaruan Informasi Diri</h5>
                        <p class="text-body-secondary small mb-0">Pastikan data aktif untuk memudahkan komunikasi panitia.</p>
                    </div>
                    <span class="rounded-3 p-2 bg-success-subtle text-success">
                        <i data-lucide="shield-check" style="width: 20px; height: 20px;"></i>
                    </span>
                </div>

                <form method="POST" action="{{ route('candidate.profile.update') }}" enctype="multipart/form-data" id="profileForm">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold small text-body" for="inputNama">
                                <span>Nama Lengkap Calon Anggota <span class="text-danger">*</span></span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="user" style="width: 16px; height: 16px;"></i></span>
                                <input type="text" id="inputNama" name="nama" value="{{ old('nama', $candidate->nama) }}" class="form-control border-start-0 ps-0" required placeholder="Masukkan nama lengkap">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-body" for="inputRegistrationCode">Username Login</label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="badge-check" style="width: 16px; height: 16px;"></i></span>
                                <input type="text" id="inputRegistrationCode" name="registration_code" value="{{ old('registration_code', $candidate->registration_code) }}" class="form-control border-start-0 ps-0 font-monospace" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-body" for="inputNoHp">
                                <span>Nomor WhatsApp Aktif <span class="text-danger">*</span></span>
                                <span class="text-body-secondary fw-normal float-end small">Password awal</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="phone" style="width: 16px; height: 16px;"></i></span>
                                <input type="tel" id="inputNoHp" name="no_hp" value="{{ old('no_hp', $candidate->no_hp) }}" class="form-control border-start-0 ps-0" inputmode="tel" required placeholder="0851XXXXXXXX">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-body" for="inputNamaLapangan">Nama Lapangan</label>
                            <input type="text" id="inputNamaLapangan" name="nama_lapangan" value="{{ old('nama_lapangan', $candidate->nama_lapangan) }}" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-body" for="inputNis">NIS</label>
                            <input type="text" id="inputNis" name="nis" value="{{ old('nis', $candidate->nis) }}" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-body" for="inputTempatLahir">Tempat Lahir</label>
                            <input type="text" id="inputTempatLahir" name="tempat_lahir" value="{{ old('tempat_lahir', $candidate->tempat_lahir) }}" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-body" for="inputTanggalLahir">Tanggal Lahir</label>
                            <input type="date" id="inputTanggalLahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $candidate->tanggal_lahir?->format('Y-m-d')) }}" class="form-control" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-body" for="inputJenisKelamin">Jenis Kelamin</label>
                            <select id="inputJenisKelamin" name="jenis_kelamin" class="form-select" required>
                                <option value="Laki-Laki" @selected(old('jenis_kelamin', $candidate->jenis_kelamin) === 'Laki-Laki')>Laki-Laki</option>
                                <option value="Perempuan" @selected(old('jenis_kelamin', $candidate->jenis_kelamin) === 'Perempuan')>Perempuan</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-body" for="inputAgama">Agama</label>
                            <input type="text" id="inputAgama" name="agama" value="{{ old('agama', $candidate->agama) }}" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-body" for="inputAlamat">Alamat Lengkap</label>
                            <textarea id="inputAlamat" name="alamat" rows="3" class="form-control" required>{{ old('alamat', $candidate->alamat) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-body" for="inputFoto">
                                <span>Unggah Foto Profil Baru</span>
                                <span class="text-body-secondary fw-normal float-end small">JPG, PNG, WebP (Maks 3 MB)</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="camera" style="width: 16px; height: 16px;"></i></span>
                                <input type="file" id="inputFoto" name="foto" class="form-control border-start-0 ps-0" accept="image/jpeg,image/png,image/webp">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('candidate.dashboard') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-bold">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-success px-4 py-2 rounded-3 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" id="btnSaveProfile">
                            <i data-lucide="save" style="width: 16px; height: 16px;"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const fotoInput = document.getElementById('inputFoto');
            const previewImg = document.getElementById('avatarPreview');
            const placeholder = document.getElementById('avatarPreviewPlaceholder');

            if (fotoInput && previewImg) {
                fotoInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(evt) {
                            previewImg.src = evt.target.result;
                            previewImg.classList.remove('d-none');
                            if (placeholder) placeholder.classList.add('d-none');
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            const form = document.getElementById('profileForm');
            const btn = document.getElementById('btnSaveProfile');
            if (form && btn) {
                form.addEventListener('submit', () => {
                    btn.disabled = true;
                    btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Menyimpan...`;
                });
            }
        });
    </script>
</x-layouts.manage>
