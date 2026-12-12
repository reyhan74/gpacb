<x-layouts.manage title="Portal Anggota — GPA">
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
        .luxury-bento:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px -8px rgba(15, 23, 42, 0.08);
        }
        [data-bs-theme="dark"] .luxury-bento:hover {
            box-shadow: 0 20px 40px -8px rgba(0, 0, 0, 0.5);
        }
        .anim-delay-1 { animation-delay: 0.1s; }
        .anim-delay-2 { animation-delay: 0.2s; }
        .anim-delay-3 { animation-delay: 0.3s; }

        @keyframes luxuryEntrance {
            0% { opacity: 0; transform: translateY(16px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        .btn-luxury-action {
            background: #ffffff;
            color: #065f46 !important;
            border: none;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.12);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-luxury-action:hover {
            background: #f0fdf4;
            color: #047857 !important;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.18);
        }
    </style>

    <!-- EXECUTIVE HERO HEADER -->
    <div class="card rounded-4 p-4 p-md-5 mb-4 luxury-hero text-white">
        <div class="position-absolute end-0 bottom-0 p-3 d-none d-xl-block" style="pointer-events: none; opacity: 0.04; transform: translate(15%, 25%); z-index: 0;">
            <i data-lucide="shield-check" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div class="pe-lg-3">
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="user-check" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Portal Mandiri Anggota
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            NIA: {{ $member?->nia ?: $user->nia }}
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Selamat Datang, {{ $member?->nama ?: $user->name }}
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Pusat layanan mandiri keanggotaan GPA: kelola kartu tanda anggota (KTA) digital, perbarui kontak & pas foto profil, publikasikan artikel kegiatan ekspedisi, dan perbarui kata sandi.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('member.kta.preview') }}" class="btn btn-luxury-action d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold">
                        <i data-lucide="id-card" style="width: 16px; height: 16px"></i>
                        <span>Lihat & Unduh KTA</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3 luxury-card anim-delay-1" style="background: rgba(16,185,129,0.14); color: #065f46;">
            <i data-lucide="check-circle-2" style="width: 22px; height: 22px; flex-shrink: 0; color: #10b981;"></i>
            <div class="fw-bold">{{ session('success') }}</div>
        </div>
    @endif

    <!-- 3 BENTO KPI CARDS -->
    <div class="row g-3 mb-4 anim-delay-1">
        <div class="col-12 col-md-4">
            <div class="card bg-body luxury-card luxury-bento p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #059669);"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Status Anggota</span>
                        <h3 class="fw-bold text-body mt-2 mb-1" style="font-size: 1.8rem; letter-spacing: -0.02em;">Aktif Terverifikasi</h3>
                        <span class="text-body-secondary small">Angkatan {{ $member?->angkatan ?: '-' }}</span>
                    </div>
                    <span class="rounded-3 p-3 text-success bg-success-subtle d-inline-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i data-lucide="badge-check" style="width: 24px; height: 24px;"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card bg-body luxury-card luxury-bento p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #3b82f6, #2563eb);"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Nomor Induk Anggota</span>
                        <h3 class="fw-bold font-monospace text-body mt-2 mb-1" style="font-size: 1.6rem; letter-spacing: -0.02em;">{{ $member?->nia ?: $user->nia }}</h3>
                        <span class="text-body-secondary small">NIS: {{ $member?->nis ?: '-' }}</span>
                    </div>
                    <span class="rounded-3 p-3 text-primary bg-primary-subtle d-inline-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i data-lucide="hash" style="width: 24px; height: 24px;"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card bg-body luxury-card luxury-bento p-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #f59e0b, #d97706);"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.72rem;">Nama Rimba / Lapangan</span>
                        <h3 class="fw-bold text-warning-emphasis mt-2 mb-1" style="font-size: 1.8rem; letter-spacing: -0.02em;">"{{ $member?->nama_lapangan ?: '-' }}"</h3>
                        <span class="text-body-secondary small">Identitas panggilan lapangan</span>
                    </div>
                    <span class="rounded-3 p-3 text-warning bg-warning-subtle d-inline-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i data-lucide="tag" style="width: 24px; height: 24px;"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN BENTO 2-COLUMN SECTION -->
    <div class="row g-4 anim-delay-2">
        <!-- KTA PREVIEW CARD -->
        <div class="col-12 col-lg-7">
            <div class="card bg-body luxury-card p-4 p-md-5 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1 fw-bold" style="font-size: 0.72rem;">
                            KARTU TANDA ANGGOTA RESMI
                        </span>
                        <h5 class="fw-bold text-body mt-1 mb-0" style="letter-spacing: -0.01em;">Pratinjau KTA Digital</h5>
                    </div>
                    <a href="{{ route('member.kta.preview') }}" class="btn btn-sm btn-outline-success rounded-3 px-3 py-1.5 fw-bold d-inline-flex align-items-center gap-1.5" style="font-size: 0.78rem;">
                        <i data-lucide="eye" style="width: 14px; height: 14px;"></i>
                        <span>Buka Layar Penuh</span>
                    </a>
                </div>

                @if($member)
                    <div class="rounded-4 overflow-hidden shadow-sm position-relative border" style="background: #ffffff; color: #000000;">
                        <!-- HEADER Persis KTA Fisik -->
                        <div class="d-flex align-items-center justify-content-between p-2 px-3" style="background: {{ $siteSettings->getKtaHeaderBg() }};">
                            <img src="{{ $siteSettings->getKtaLogoLeftUrl() }}" alt="Logo SMK" style="width: 38px; height: 38px; object-fit: contain;">
                            <div class="text-center px-1 text-black" style="line-height: 1.15;">
                                <div class="fw-bold" style="font-size: 0.85rem; letter-spacing: 0.04em;">{{ $siteSettings->getKtaTitle1() }}</div>
                                <div class="fw-bold" style="font-size: 0.68rem;">{{ $siteSettings->getKtaTitle2() }}</div>
                                <div style="font-size: 0.52rem;">{{ $siteSettings->getKtaTitle3() }}</div>
                                <div class="fw-bold" style="font-size: 0.62rem; color: {{ $siteSettings->getKtaTitle4Color() }};">{{ $siteSettings->getKtaTitle4() }}</div>
                            </div>
                            <img src="{{ $siteSettings->getKtaLogoRightUrl() }}" alt="Logo GPA" style="width: 38px; height: 38px; object-fit: contain;">
                        </div>

                        <!-- BODY dengan Watermark -->
                        <div class="p-3 position-relative" style="background: #ffffff;">
                            <img src="{{ $siteSettings->getKtaWatermarkUrl() }}" alt="Watermark" style="position: absolute; left: 50%; top: 50%; transform: translate(-50%, -50%); width: 140px; height: 140px; opacity: {{ $siteSettings->getKtaWatermarkOpacity() }}; pointer-events: none;">

                            <div class="d-flex gap-3 align-items-center position-relative z-1">
                                <div class="rounded-2 overflow-hidden flex-shrink-0 shadow-xs" style="width: 82px; height: 110px; background: #1d4ed8; display: grid; place-items: center;">
                                    @if($member->foto && \Illuminate\Support\Facades\Storage::disk('public')->exists($member->foto))
                                        <img src="{{ '/storage/' . ltrim($member->foto, '/') }}" alt="{{ $member->nama }}" style="width:100%; height:100%; object-fit:cover;">
                                    @else
                                        <span class="fw-bold small text-white text-center" style="font-size: 0.75rem;">FOTO<br>3x4</span>
                                    @endif
                                </div>

                                <div class="flex-grow-1" style="font-size: 0.76rem; font-weight: 800; color: #000000; line-height: 1.35;">
                                    <div class="d-flex justify-content-between py-0.5">
                                        <span style="width: 105px;">NAMA</span>
                                        <span class="text-truncate text-uppercase">{{ $member->nama }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-0.5">
                                        <span style="width: 105px;">NAMA LAP.</span>
                                        <span class="text-truncate text-uppercase">"{{ $member->nama_lapangan ?: '-' }}"</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-0.5">
                                        <span style="width: 105px;">N.I.A</span>
                                        <span class="font-monospace">{{ $member->nia }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-0.5">
                                        <span style="width: 105px;">{{ in_array($member->tipe_anggota, ['pembina', 'pelatih'], true) ? 'NUPTK' : 'N.I.S' }}</span>
                                        <span class="font-monospace">{{ $member->nis ?: '-' }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-0.5">
                                        <span style="width: 105px;">T.T.L.</span>
                                        <span class="text-truncate text-uppercase">{{ $member->ttl_raw ?: (($member->tempat_lahir ? $member->tempat_lahir . ', ' : '') . ($member->tanggal_lahir ? $member->tanggal_lahir->translatedFormat('d F Y') : '-')) }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between py-0.5">
                                        <span style="width: 105px;">JENIS KELAMIN</span>
                                        <span class="text-uppercase">{{ $member->jenis_kelamin }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="d-flex gap-2 mt-4 pt-2">
                    <a href="{{ route('member.kta.download') }}" class="btn btn-success flex-grow-1 py-2 fw-bold d-inline-flex align-items-center justify-content-center gap-2 rounded-3 shadow-sm">
                        <i data-lucide="download" style="width: 16px; height: 16px;"></i>
                        <span>Unduh KTA Resmi (PDF)</span>
                    </a>
                    <a href="{{ route('member.kta.preview') }}" class="btn btn-outline-secondary px-3.5 py-2 fw-bold d-inline-flex align-items-center gap-1.5 rounded-3">
                        <i data-lucide="printer" style="width: 16px; height: 16px;"></i>
                        <span>Cetak</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- QUICK ACCESS & PERSONAL INFO -->
        <div class="col-12 col-lg-5">
            <div class="card bg-body luxury-card p-4 p-md-5 h-100 d-flex flex-column justify-content-between position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #3b82f6, #10b981);"></div>

                <div>
                    <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1 fw-bold mb-2" style="font-size: 0.72rem;">
                        DATA & PRIVASI MANDIRI
                    </span>
                    <h5 class="fw-bold text-body mb-2" style="letter-spacing: -0.01em;">Kontak & Informasi Anggota</h5>
                    <p class="text-body-secondary small mb-4">
                        Pastikan data kontak aktif Anda selalu akurat agar dapat menerima warta kegiatan dan verifikasi KTA digital.
                    </p>

                    <div class="p-3 bg-body-tertiary rounded-3 border mb-4">
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span class="text-body-secondary small d-inline-flex align-items-center gap-1.5">
                                <i data-lucide="phone" style="width: 13px; height: 13px; color: #10b981;"></i> WhatsApp
                            </span>
                            <strong class="text-body small font-monospace">{{ $member?->no_hp ?: '-' }}</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span class="text-body-secondary small d-inline-flex align-items-center gap-1.5">
                                <i data-lucide="mail" style="width: 13px; height: 13px; color: #3b82f6;"></i> Email Akun
                            </span>
                            <span class="text-body small font-monospace">{{ $user->email }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                            <span class="text-body-secondary small d-inline-flex align-items-center gap-1.5">
                                <i data-lucide="layers" style="width: 13px; height: 13px; color: #f59e0b;"></i> Kohort Angkatan
                            </span>
                            <span class="badge rounded-pill bg-body border text-body px-2.5 py-0.5 fw-bold font-monospace" style="font-size: 0.75rem;">
                                {{ $member?->angkatan ?: '-' }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center py-2">
                            <span class="text-body-secondary small d-inline-flex align-items-center gap-1.5">
                                <i data-lucide="map-pin" style="width: 13px; height: 13px; color: #ef4444;"></i> Alamat Domisili
                            </span>
                            <span class="text-body small text-end text-truncate" style="max-width: 190px;">{{ $member?->alamat ?: '-' }}</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column gap-2 mt-3 pt-3 border-top">
                    <a href="{{ route('member.profile') }}" class="btn btn-outline-success w-100 py-2.5 rounded-3 fw-bold d-inline-flex align-items-center justify-content-center gap-2">
                        <i data-lucide="user-pen" style="width: 16px; height: 16px;"></i>
                        <span>Ubah Data Kontak & Pas Foto</span>
                    </a>
                    <a href="{{ route('member.password.change') }}" class="btn btn-outline-secondary w-100 py-2 rounded-3 fw-semibold d-inline-flex align-items-center justify-content-center gap-2">
                        <i data-lucide="key-round" style="width: 16px; height: 16px;"></i>
                        <span>Ganti Kata Sandi Akun</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(! $user->onboarding_completed_at)
        <div class="modal fade" id="memberOnboardingModal" tabindex="-1" aria-labelledby="memberOnboardingTitle" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header border-0 text-white p-4" style="background: linear-gradient(135deg, #065f46, #047857);">
                        <div>
                            <div class="small text-white-50 fw-bold text-uppercase">Panduan Awal</div>
                            <h4 class="modal-title fw-bold mb-0" id="memberOnboardingTitle">Selamat datang di Portal Anggota</h4>
                        </div>
                        <i data-lucide="map" style="width: 32px; height: 32px;"></i>
                    </div>
                    <div class="modal-body p-4 p-md-5">
                        <p class="text-body-secondary mb-4">Kenali menu utama berikut agar data dan layanan keanggotaan Anda selalu terbarui.</p>
                        <div class="row g-3">
                            <div class="col-md-6"><div class="border rounded-4 p-3 h-100"><i data-lucide="id-card" class="text-success mb-2"></i><div class="fw-bold">KTA Digital</div><small class="text-body-secondary">Lihat, pratinjau, dan unduh KTA resmi.</small></div></div>
                            <div class="col-md-6"><div class="border rounded-4 p-3 h-100"><i data-lucide="user-pen" class="text-primary mb-2"></i><div class="fw-bold">Profil</div><small class="text-body-secondary">Perbarui nomor kontak, alamat, dan pas foto.</small></div></div>
                            <div class="col-md-6"><div class="border rounded-4 p-3 h-100"><i data-lucide="notebook-pen" class="text-warning mb-2"></i><div class="fw-bold">Kegiatan & Artikel</div><small class="text-body-secondary">Buat dan kelola tulisan kegiatan anggota.</small></div></div>
                            <div class="col-md-6"><div class="border rounded-4 p-3 h-100"><i data-lucide="key-round" class="text-danger mb-2"></i><div class="fw-bold">Keamanan Akun</div><small class="text-body-secondary">Gunakan menu Ganti Kata Sandi untuk menjaga akun.</small></div></div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0"><form method="POST" action="{{ route('onboarding.complete') }}" class="w-100">@csrf<button class="btn btn-success w-100 py-2.5 fw-bold">Mulai menggunakan portal <i data-lucide="arrow-right" style="width:16px;height:16px"></i></button></form></div>
                </div>
            </div>
        </div>
        <script>document.addEventListener('DOMContentLoaded', function () { new bootstrap.Modal(document.getElementById('memberOnboardingModal')).show(); });</script>
    @endif
</x-layouts.manage>
