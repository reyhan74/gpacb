<x-layouts.manage title="Tulis Artikel Baru — GPA">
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
    </style>

    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="section-header-pill bg-success-subtle text-success border border-success-subtle">
                    <i data-lucide="edit-3" style="width: 13px; height: 13px;"></i>
                    Publikasi Mandiri
                </span>
            </div>
            <h3 class="fw-bold text-body mb-1" style="letter-spacing: -0.02em;">Tulis Artikel / Catatan Kegiatan</h3>
            <p class="text-body-secondary mb-0 small">Identitas penulis otomatis dikaitkan dengan nama dan Nomor Induk Anggota (NIA) Anda.</p>
        </div>
        <a href="{{ route('member.contents.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold" style="font-size: 0.88rem; transition: all 0.2s ease;">
            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Kembali ke Tulisan Saya
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-start gap-3 luxury-card" style="background: rgba(239, 68, 68, 0.12); color: #b91c1c;">
            <i data-lucide="alert-circle" style="width: 22px; height: 22px; flex-shrink: 0; margin-top: 2px;"></i>
            <div class="fw-semibold">{{ $errors->first() }}</div>
        </div>
    @endif

    <div class="card bg-body luxury-card p-4 p-md-5 position-relative overflow-hidden" style="max-width: 920px;">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4, #f59e0b);"></div>

        <form method="POST" action="{{ route('member.contents.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-body">
                        <span>Jenis Tulisan <span class="text-danger">*</span></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="tag" style="width:15px;height:15px;"></i></span>
                        <select name="type" class="form-select border-start-0 ps-0 fw-semibold" required>
                            <option value="berita">Artikel / Berita Ekspedisi</option>
                            <option value="materi">Materi Edukasi & Catatan Lapangan</option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-8">
                    <label class="form-label small fw-bold text-body">
                        <span>Judul Artikel / Kegiatan <span class="text-danger">*</span></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="heading" style="width:15px;height:15px;"></i></span>
                        <input name="title" type="text" class="form-control border-start-0 ps-0 fw-bold" required placeholder="Contoh: Ekspedisi Pendakian Gunung Lawu via Candi Cetho" value="{{ old('title') }}">
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold text-body">
                        <span>Isi Uraian / Catatan Perjalanan <span class="text-danger">*</span></span>
                    </label>
                    <textarea name="body" class="form-control" rows="8" placeholder="Tuliskan pengalaman ekspedisi, jalur pendakian, kondisi cuaca, vegetasi alam, serta pesan pelestarian lingkungan di sini..." required style="line-height: 1.6;">{{ old('body') }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold text-body">
                        <span>Foto Dokumentasi / Berkas Lampiran</span>
                        <span class="text-body-secondary fw-normal float-end small">Format JPG, PNG, WebP, PDF (Maks. 5 MB)</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="image" style="width: 16px; height: 16px;"></i></span>
                        <input name="attachment" type="file" class="form-control border-start-0 ps-0" accept="image/jpeg,image/png,image/webp,image/gif,application/pdf">
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('member.contents.index') }}" class="btn btn-outline-secondary px-4 py-2.5 rounded-3 fw-bold">
                    Batal
                </a>
                <button type="submit" class="btn btn-luxury-submit px-4 py-2.5 rounded-3 fw-bold d-inline-flex align-items-center gap-2">
                    <i data-lucide="send" style="width: 17px; height: 17px;"></i>
                    <span>Kirim Artikel untuk Ditinjau</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.manage>
