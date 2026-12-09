@if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-start gap-3" style="background: rgba(239, 68, 68, 0.12); color: #b91c1c;">
        <i data-lucide="alert-circle" style="width: 22px; height: 22px; flex-shrink: 0; margin-top: 2px;"></i>
        <div class="fw-semibold">{{ $errors->first() }}</div>
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-12 col-md-6">
        <label class="form-label small fw-bold text-body">
            <span>Nama Kegiatan <span class="text-danger">*</span></span>
        </label>
        <div class="input-group">
            <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="sparkles" style="width:15px;height:15px;"></i></span>
            <input name="title" class="form-control border-start-0 ps-0 fw-bold" value="{{ old('title', $activity->title ?? '') }}" placeholder="Contoh: Gunung Hutan (Mountaineering)" required>
        </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <label class="form-label small fw-bold text-body">
            <span>Ikon Lucide <span class="text-danger">*</span></span>
        </label>
        <div class="input-group">
            <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="compass" style="width:15px;height:15px;"></i></span>
            <input name="icon" class="form-control border-start-0 ps-0 font-monospace" value="{{ old('icon', $activity->icon ?? 'mountain') }}" placeholder="mountain, compass, waves" required>
        </div>
        <div class="form-text small text-body-secondary">Nama ikon dari lucide.dev</div>
    </div>

    <div class="col-12 col-sm-6 col-md-3">
        <label class="form-label small fw-bold text-body">
            <span>Warna Aksen <span class="text-danger">*</span></span>
        </label>
        <div class="input-group">
            <input name="color" type="color" class="form-control form-control-color w-100 p-1" style="height: 38px; border-radius: 8px;" value="{{ old('color', $activity->color ?? '#166534') }}" required>
        </div>
    </div>

    <div class="col-12">
        <label class="form-label small fw-bold text-body">
            <span>Logo / Ilustrasi Khusus</span>
            <span class="text-body-secondary fw-normal float-end small">Format JPG, PNG, WebP, SVG (Maks. 2 MB)</span>
        </label>
        <div class="input-group">
            <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="image" style="width:15px;height:15px;"></i></span>
            <input name="logo" type="file" accept=".jpg,.jpeg,.png,.webp,.svg" class="form-control border-start-0 ps-0" onchange="previewActivityLogo(this)">
        </div>

        @if(!empty($activity?->logo_path))
            <div class="d-flex align-items-center gap-3 mt-2.5 p-2.5 bg-body-tertiary rounded-3 border">
                <img id="activity-logo-preview" src="{{ asset('storage/'.$activity->logo_path) }}" alt="Logo {{ $activity->title }}" style="width:52px;height:52px;object-fit:contain;background:#ffffff;border-radius:8px;padding:4px;border:1px solid rgba(0,0,0,0.08);">
                <div>
                    <div class="small fw-bold text-body">Logo aktif tersimpan</div>
                    <label class="form-check mb-0 mt-1">
                        <input type="checkbox" name="remove_logo" value="1" class="form-check-input">
                        <span class="form-check-label small text-danger fw-semibold">Hapus logo saat disimpan</span>
                    </label>
                </div>
            </div>
        @else
            <img id="activity-logo-preview" alt="Preview logo" class="d-none mt-2 rounded-3 border p-1" style="width:52px;height:52px;object-fit:contain;background:#ffffff;">
        @endif
    </div>

    <div class="col-12">
        <label class="form-label small fw-bold text-body">
            <span>Deskripsi Singkat</span>
        </label>
        <textarea name="description" class="form-control" rows="3" placeholder="Uraian singkat materi atau kegiatan yang dijalankan...">{{ old('description', $activity->description ?? '') }}</textarea>
    </div>

    <div class="col-12 col-md-9">
        <label class="form-label small fw-bold text-body">
            <span>Link Dokumentasi / Galeri</span>
        </label>
        <div class="input-group">
            <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="link" style="width:15px;height:15px;"></i></span>
            <input name="link_url" type="url" class="form-control border-start-0 ps-0" value="{{ old('link_url', $activity->link_url ?? '') }}" placeholder="https://instagram.com/... atau https://youtube.com/...">
        </div>
        <div class="form-text small text-body-secondary">Tautan yang terbuka saat pengunjung mengklik kartu kegiatan di beranda.</div>
    </div>

    <div class="col-12 col-md-3">
        <label class="form-label small fw-bold text-body">
            <span>Urutan Tampilan</span>
        </label>
        <div class="input-group">
            <span class="input-group-text bg-body border-end-0 text-body-secondary font-monospace">#</span>
            <input name="sort_order" type="number" min="0" class="form-control border-start-0 ps-0 font-monospace fw-bold" value="{{ old('sort_order', $activity->sort_order ?? 0) }}">
        </div>
    </div>

    <div class="col-12 mt-3">
        <div class="p-3 bg-body-tertiary rounded-3 border d-flex align-items-center gap-3">
            <div class="form-check form-switch m-0">
                <input name="is_active" value="1" type="checkbox" class="form-check-input" id="is_active" style="cursor: pointer; width: 2.2em; height: 1.2em;" @checked(old('is_active', $activity->is_active ?? true))>
            </div>
            <div>
                <label class="form-check-label fw-bold text-body mb-0" for="is_active">Tampilkan di Halaman Utama</label>
                <div class="small text-body-secondary">Jika dinonaktifkan, kegiatan tidak akan muncul di kartu beranda publik.</div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewActivityLogo(input) {
        const preview = document.getElementById('activity-logo-preview');
        const file = input.files?.[0];
        if (preview && file) {
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    }
</script>
