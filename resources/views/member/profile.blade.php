<x-layouts.manage title="Ubah Data & Kontak — GPA">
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
    </style>

    <!-- EXECUTIVE HERO HEADER -->
    <div class="card rounded-4 p-4 p-md-5 mb-4 luxury-hero text-white">
        <div class="position-absolute end-0 bottom-0 p-3 opacity-10 d-none d-lg-block" style="pointer-events: none; transform: translate(10%, 20%);">
            <i data-lucide="user-pen" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="shield-check" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Pembaruan Biodata
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            {{ $member->nia }}
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Ubah Data Kontak & Pas Foto
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Perbarui nomor WhatsApp aktif, alamat domisili, atau pas foto resmi yang tercetak pada Kartu Tanda Anggota (KTA) digital Anda.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('member.dashboard') }}" class="btn d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-white border border-white-50" style="background: rgba(255, 255, 255, 0.12); font-size: 0.88rem; transition: all 0.2s ease;">
                        <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
                        <span>Kembali ke Dashboard</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3 luxury-card" style="background: rgba(16,185,129,0.14); color: #065f46;">
            <i data-lucide="check-circle-2" style="width: 22px; height: 22px; flex-shrink: 0; color: #10b981;"></i>
            <div class="fw-bold">{{ session('success') }}</div>
        </div>
    @endif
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
        <!-- LEFT: AVATAR / PAS FOTO CARD -->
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
                <p class="text-body-secondary small mb-3">Angkatan {{ $member->angkatan ?: '-' }} &bull; "{{ $member->nama_lapangan ?: '-' }}"</p>

                <div class="p-3 bg-body-tertiary rounded-3 border text-start small text-body-secondary mt-auto">
                    <div class="fw-bold text-body mb-1">Ketentuan Pas Foto:</div>
                    <ul class="mb-0 ps-3" style="line-height: 1.5;">
                        <li>Rasio standar 3x4 (portrait).</li>
                        <li>Format JPG, PNG, atau WebP (maks. 3 MB).</li>
                        <li>Foto akan otomatis tercantum pada KTA digital.</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- RIGHT: EDIT FORM -->
        <div class="col-12 col-lg-8">
            <div class="card bg-body luxury-card p-4 p-md-5 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #f59e0b);"></div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h5 class="fw-bold text-body mb-1" style="letter-spacing: -0.01em;">Formulir Kontak & Berkas</h5>
                        <p class="text-body-secondary small mb-0">Isi data kontak terbaru untuk keperluan pendataan organisasi.</p>
                    </div>
                    <span class="rounded-3 p-2 bg-success-subtle text-success">
                        <i data-lucide="user-pen" style="width: 22px; height: 22px;"></i>
                    </span>
                </div>

                <form method="POST" action="{{ route('member.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3.5">
                        <label class="form-label small fw-bold text-body">
                            <span>Nomor WhatsApp Aktif</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="phone" style="width:15px;height:15px;"></i></span>
                            <input type="tel" name="no_hp" class="form-control border-start-0 ps-0" value="{{ old('no_hp', $member->no_hp) }}" placeholder="0851XXXXXXXX" inputmode="tel">
                        </div>
                        <div class="form-text small text-body-secondary">Nomor untuk komunikasi darurat dan grup koordinasi ekspedisi.</div>
                    </div>

                    <div class="mb-3.5">
                        <label class="form-label small fw-bold text-body">
                            <span>Alamat Domisili Tempat Tinggal</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-body border-end-0 text-body-secondary align-items-start pt-2.5"><i data-lucide="map-pin" style="width:15px;height:15px;"></i></span>
                            <textarea name="alamat" class="form-control border-start-0 ps-0" rows="3" placeholder="Ds. ..., Kec. ..., Kab. Kediri">{{ old('alamat', $member->alamat) }}</textarea>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small fw-bold text-body">
                            <span>Unggah Pas Foto Profil Baru (3x4)</span>
                            <span class="text-body-secondary fw-normal float-end small">Maksimal 3 MB</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="camera" style="width:15px;height:15px;"></i></span>
                            <input type="file" name="foto" class="form-control border-start-0 ps-0" accept="image/jpeg,image/png,image/webp" onchange="previewMemberPhoto(this)">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('member.dashboard') }}" class="btn btn-outline-secondary px-4 py-2.5 rounded-3 fw-bold">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-luxury-submit px-4 py-2.5 rounded-3 fw-bold d-inline-flex align-items-center gap-2">
                            <i data-lucide="save" style="width: 17px; height: 17px;"></i>
                            <span>Simpan Perubahan Data</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewMemberPhoto(input) {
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
    </script>
</x-layouts.manage>
