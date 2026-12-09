<x-layouts.manage title="Lengkapi Data NIA — GPA">
    <style>
        .nia-page { --nia-accent: #176b45; --nia-accent-soft: #e8f4ed; --nia-surface: #ffffff; --nia-border: #dce8df; --nia-muted: #64746a; }
        [data-theme="dark"] .nia-page, [data-bs-theme="dark"] .nia-page { --nia-accent: #55c58a; --nia-accent-soft: rgba(85,197,138,.14); --nia-surface: #17221c; --nia-border: rgba(196,226,207,.16); --nia-muted: #aabaae; }
        .nia-page .nia-card { background: var(--nia-surface); border: 1px solid var(--nia-border) !important; }
        .nia-page .nia-icon { background: var(--nia-accent-soft); color: var(--nia-accent); }
        .nia-page .nia-kicker { color: var(--nia-accent); }
        .nia-page .nia-help { color: var(--nia-muted); }
        .nia-page .form-control, .nia-page .form-select { border-color: var(--nia-border); background-color: var(--nia-surface); color: inherit; }
        .nia-page .form-control:focus, .nia-page .form-select:focus { border-color: var(--nia-accent); box-shadow: 0 0 0 .2rem color-mix(in srgb, var(--nia-accent) 18%, transparent); }
        .nia-page .btn-nia { background: var(--nia-accent); border-color: var(--nia-accent); color: #fff; }
        .nia-page .btn-nia:hover { filter: brightness(.92); color: #fff; }
        .nia-page .nia-status { background: var(--nia-accent-soft); color: inherit; border: 1px solid var(--nia-border); }
    </style>
    <div class="nia-page row g-4 justify-content-center">
        <div class="col-12 col-xl-10">
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('candidate.dashboard') }}" class="btn btn-light border rounded-3 p-2" aria-label="Kembali ke dashboard">
                    <i data-lucide="arrow-left" style="width: 18px; height: 18px;"></i>
                </a>
                <div>
                    <div class="nia-kicker small fw-bold text-uppercase" style="letter-spacing: .08em;">Tahap 5 dari 5</div>
                    <h2 class="fw-bold mb-0">Lengkapi Data NIA</h2>
                    <p class="text-body-secondary mb-0 small">Data ini digunakan untuk KTA dan penerbitan Nomor Induk Anggota.</p>
                </div>
            </div>

            <div class="nia-status rounded-4 d-flex align-items-start gap-3 mb-4 p-3 shadow-sm">
                <i data-lucide="circle-check" class="flex-shrink-0 mt-1" style="width: 21px; height: 21px; color: var(--nia-accent);"></i>
                <div><strong>Diklat SAR sudah lulus.</strong><br><span class="small">Isi data dengan benar. Pengurus akan memeriksa sebelum NIA diterbitkan.</span></div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger rounded-4 border-0 shadow-sm">
                    <div class="fw-bold mb-1">Periksa kembali data berikut:</div>
                    <ul class="small mb-0 ps-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif

            <form method="POST" action="{{ route('candidate.nia-data') }}" enctype="multipart/form-data" class="needs-validation">
                @csrf @method('PATCH')
                <div class="nia-card card bg-body shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="nia-icon rounded-3 p-2"><i data-lucide="user-round" style="width: 20px; height: 20px;"></i></div>
                            <div><h5 class="fw-bold mb-0">Identitas Anggota</h5><small class="text-body-secondary">Sesuai data resmi yang akan dicetak di KTA.</small></div>
                        </div>
                        <div class="row g-3">
                            @foreach(['nama'=>'Nama Lengkap','nama_lapangan'=>'Nama Lapangan','nis'=>'NIS','tempat_lahir'=>'Tempat Lahir','no_hp'=>'Nomor HP'] as $name=>$label)
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">{{ $label }} @if($name !== 'nama_lapangan')<span class="text-danger">*</span>@endif</label>
                                    <input name="{{ $name }}" class="form-control form-control-lg rounded-3" value="{{ old($name, $candidate->{$name}) }}" @required($name !== 'nama_lapangan')>
                                </div>
                            @endforeach
                            <div class="col-md-6"><label class="form-label fw-semibold">Tanggal Lahir <span class="text-danger">*</span></label><input type="date" name="tanggal_lahir" class="form-control form-control-lg rounded-3" value="{{ old('tanggal_lahir', $candidate->tanggal_lahir?->format('Y-m-d')) }}" required></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label><select name="jenis_kelamin" class="form-select form-select-lg rounded-3" required><option value="">Pilih jenis kelamin</option><option value="Laki-Laki" @selected(old('jenis_kelamin', $candidate->jenis_kelamin)==='Laki-Laki')>Laki-Laki</option><option value="Perempuan" @selected(old('jenis_kelamin', $candidate->jenis_kelamin)==='Perempuan')>Perempuan</option></select></div>
                            <div class="col-md-6"><label class="form-label fw-semibold">Agama <span class="text-danger">*</span></label><input name="agama" class="form-control form-control-lg rounded-3" value="{{ old('agama', $candidate->agama) }}" required></div>
                            <div class="col-12"><label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label><textarea name="alamat" rows="3" class="form-control rounded-3" required>{{ old('alamat', $candidate->alamat) }}</textarea></div>
                        </div>
                    </div>
                </div>

                <div class="nia-card card bg-body shadow-sm rounded-4 mb-4">
                    <div class="card-body p-4 p-md-5">
                        <div class="d-flex align-items-center gap-3 mb-3"><div class="nia-icon rounded-3 p-2"><i data-lucide="image" style="width: 20px; height: 20px;"></i></div><div><h5 class="fw-bold mb-0">Foto KTA</h5><small class="text-body-secondary">Gunakan foto wajah terbaru, jelas, dan sopan.</small></div></div>
                        <input type="file" name="foto" class="form-control form-control-lg rounded-3" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text">JPG, PNG, atau WEBP. Maksimal 3 MB. Foto opsional jika sudah tersimpan.</div>
                    </div>
                </div>

                <div class="d-flex flex-column-reverse flex-sm-row justify-content-end gap-2">
                    <a href="{{ route('candidate.dashboard') }}" class="btn btn-light border rounded-3 px-4 py-2 fw-semibold">Batal</a>
                    <button type="submit" class="btn btn-nia rounded-3 px-4 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2"><i data-lucide="save" style="width: 17px; height: 17px;"></i> Simpan Data NIA</button>
                </div>
            </form>
        </div>
    </div>
</x-layouts.manage>
