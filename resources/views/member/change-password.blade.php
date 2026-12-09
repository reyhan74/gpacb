<x-layouts.manage title="Ganti Kata Sandi — GPA">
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
    </style>

    <!-- EXECUTIVE HERO HEADER -->
    <div class="card rounded-4 p-4 p-md-5 mb-4 luxury-hero text-white">
        <div class="position-absolute end-0 bottom-0 p-3 d-none d-xl-block" style="pointer-events: none; opacity: 0.05; transform: translate(15%, 25%);">
            <i data-lucide="key-round" style="width: 240px; height: 240px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="pe-lg-3">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="shield-check" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Keamanan Otentikasi
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            Akun Terproteksi
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Pembaruan Kata Sandi Akun
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Amankan akun Anda dengan menggunakan kombinasi kata sandi yang kuat. Perbarui kata sandi secara berkala untuk menjaga kerahasiaan data keanggotaan.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                    @if(auth()->user()->isCalon())
                        <a href="{{ route('candidate.dashboard') }}" class="btn d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-white border border-white-50 text-nowrap" style="background: rgba(255, 255, 255, 0.12); font-size: 0.88rem;">
                            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> <span>Kembali ke Dashboard</span>
                        </a>
                    @elseif(auth()->user()->isAnggota())
                        <a href="{{ route('member.dashboard') }}" class="btn d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-white border border-white-50 text-nowrap" style="background: rgba(255, 255, 255, 0.12); font-size: 0.88rem;">
                            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> <span>Kembali ke Dashboard</span>
                        </a>
                    @else
                        <a href="{{ route('manage.dashboard') }}" class="btn d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-white border border-white-50 text-nowrap" style="background: rgba(255, 255, 255, 0.12); font-size: 0.88rem;">
                            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> <span>Kembali ke Dashboard</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(auth()->user()->must_change_password)
        <div class="alert alert-warning border-0 rounded-4 shadow-sm mb-4 p-3.5 d-flex align-items-start gap-3 luxury-card" style="background: rgba(245, 158, 11, 0.14); color: #b45309;">
            <i data-lucide="shield-alert" style="width: 22px; height: 22px; flex-shrink: 0; color: #f59e0b; margin-top: 2px;"></i>
            <div>
                <strong class="d-block mb-1">Aktivasi Kata Sandi Wajib</strong>
                <span class="small">Ini adalah login perdana akun Anda. Silakan ganti kata sandi bawaan sistem (NIS/nomor WhatsApp) dengan kata sandi baru pribadi Anda demi keamanan.</span>
            </div>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3 luxury-card" style="background: rgba(16,185,129,0.14); color: #065f46;">
            <i data-lucide="check-circle-2" style="width: 22px; height: 22px; flex-shrink: 0; color: #10b981;"></i>
            <div class="fw-bold">{{ session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0 rounded-4 shadow-sm mb-4 p-3 d-flex align-items-start gap-3 luxury-card" style="background: rgba(239, 68, 68, 0.12); color: #b91c1c;">
            <i data-lucide="alert-circle" style="width: 22px; height: 22px; flex-shrink: 0; margin-top: 2px;"></i>
            <ul class="mb-0 ps-3 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">
        <!-- FORM CHANGE PASSWORD -->
        <div class="col-12 col-lg-7">
            <div class="card bg-body luxury-card p-4 p-md-5 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #f59e0b);"></div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h5 class="fw-bold mb-0 text-body" style="letter-spacing: -0.01em;">Formulir Kata Sandi</h5>
                        <p class="text-body-secondary small mb-0">Pastikan kata sandi baru mudah diingat namun sulit ditebak.</p>
                    </div>
                    <span class="rounded-3 p-2 bg-success-subtle text-success">
                        <i data-lucide="lock" style="width: 20px; height: 20px;"></i>
                    </span>
                </div>

                <form method="POST" action="{{ route('member.password.update') }}" id="changePasswordForm">
                    @csrf

                    <div class="mb-3.5">
                        <label class="form-label fw-bold small text-body" for="current_password">
                            <span>Kata Sandi Saat Ini / Default <span class="text-danger">*</span></span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="key" style="width: 16px; height: 16px;"></i></span>
                            <input type="password" id="current_password" name="current_password" class="form-control border-start-0 border-end-0 ps-0 pwd-input" required placeholder="Masukkan kata sandi lama / NIS">
                            <button class="btn btn-outline-secondary border-start-0 btn-pwd-toggle px-3 bg-body text-body-secondary" type="button" aria-label="Lihat kata sandi">
                                <i data-lucide="eye" style="width: 17px; height: 17px;"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-3.5">
                        <label class="form-label fw-bold small text-body" for="password">
                            <span>Kata Sandi Baru <span class="text-danger">*</span></span>
                            <span class="text-body-secondary fw-normal float-end small">Minimal 6 karakter</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="lock-keyhole" style="width: 16px; height: 16px;"></i></span>
                            <input type="password" id="password" name="password" class="form-control border-start-0 border-end-0 ps-0 pwd-input" required placeholder="Buat kata sandi baru">
                            <button class="btn btn-outline-secondary border-start-0 btn-pwd-toggle px-3 bg-body text-body-secondary" type="button" aria-label="Lihat kata sandi">
                                <i data-lucide="eye" style="width: 17px; height: 17px;"></i>
                            </button>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small text-body" for="password_confirmation">
                            <span>Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="check-check" style="width: 16px; height: 16px;"></i></span>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control border-start-0 border-end-0 ps-0 pwd-input" required placeholder="Ulangi kata sandi baru">
                            <button class="btn btn-outline-secondary border-start-0 btn-pwd-toggle px-3 bg-body text-body-secondary" type="button" aria-label="Lihat kata sandi">
                                <i data-lucide="eye" style="width: 17px; height: 17px;"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-luxury-submit w-100 py-2.5 fw-bold d-inline-flex align-items-center justify-content-center gap-2 rounded-3 shadow-sm" id="btnSubmitPassword">
                        <i data-lucide="save" style="width: 17px; height: 17px;"></i>
                        <span>Simpan & Terapkan Kata Sandi Baru</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- TIPS KEAMANAN -->
        <div class="col-12 col-lg-5">
            <div class="card bg-body luxury-card p-4 p-md-5 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #3b82f6, #10b981);"></div>

                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="rounded-3 p-2 bg-primary-subtle text-primary">
                        <i data-lucide="shield" style="width: 18px; height: 18px;"></i>
                    </span>
                    <h6 class="fw-bold mb-0 text-body" style="font-size: 0.95rem;">Standar Keamanan Kata Sandi</h6>
                </div>

                <p class="text-body-secondary small mb-3">
                    Untuk melindungi data KTA, nomor telepon, dan hak akses sistem Anda dari pihak yang tidak bertanggung jawab, perhatikan panduan berikut:
                </p>

                <div class="p-3 bg-body-tertiary rounded-3 border mb-3">
                    <ul class="mb-0 ps-3 small text-body-secondary" style="line-height: 1.8;">
                        <li>Gunakan minimal <strong>6 karakter</strong> atau lebih.</li>
                        <li>Kombinasikan huruf besar, huruf kecil, dan angka.</li>
                        <li>Hindari tanggal lahir atau deret angka berurutan (misal: 123456).</li>
                        <li>Jangan membagikan kata sandi akun Anda kepada siapapun.</li>
                    </ul>
                </div>

                <div class="p-3 bg-success-subtle text-success rounded-3 border border-success-subtle mt-auto small">
                    <i data-lucide="check-circle" style="width: 14px; height: 14px; display: inline; vertical-align: -2px;"></i>
                    <span>Setelah kata sandi berhasil diperbarui, gunakan kata sandi baru untuk login berikutnya.</span>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.btn-pwd-toggle').forEach(function(btn) {
            btn.addEventListener('click', function() {
                const group = this.closest('.input-group');
                const input = group.querySelector('.pwd-input');
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                this.innerHTML = isPassword
                    ? '<i data-lucide="eye-off" style="width: 17px; height: 17px;"></i>'
                    : '<i data-lucide="eye" style="width: 17px; height: 17px;"></i>';
                if (window.lucide) { window.lucide.createIcons(); }
            });
        });
    </script>
</x-layouts.manage>
