<x-layouts.manage title="Pengaturan Website — GPA">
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
        <div class="position-absolute end-0 bottom-0 p-3 opacity-10 d-none d-lg-block" style="pointer-events: none; transform: translate(10%, 20%);">
            <i data-lucide="settings" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="sliders" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Konfigurasi Sistem
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            Global Settings
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Pengaturan Identitas & Layanan Website
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Konfigurasi nama organisasi, logo resmi, kontak admin, gateway notifikasi WhatsApp/Email, dan kalender tahapan diklat calon anggota.
                    </p>
                    <a href="{{ route('manage.dashboard') }}" class="btn btn-light mt-3">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3 luxury-card" style="background: rgba(16,185,129,0.14); color: #065f46;">
            <i data-lucide="check-circle-2" style="width: 22px; height: 22px; flex-shrink: 0; color: #10b981;"></i>
            <div class="fw-bold">{{ session('status') }}</div>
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

    <form method="POST" action="{{ route('manage.settings.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- SECTION 1: IDENTITAS WEBSITE -->
        <div class="card bg-body luxury-card p-4 p-md-5 mb-4 position-relative overflow-hidden">
            <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

            <div class="d-flex align-items-center gap-2.5 mb-4 pb-2 border-bottom">
                <span class="rounded-3 p-2 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i data-lucide="building" style="width: 18px; height: 18px;"></i>
                </span>
                <div>
                    <h5 class="fw-bold mb-0 text-body">1. Identitas & Profil Organisasi</h5>
                    <small class="text-body-secondary">Branding logo, nama instansi, dan penanggung jawab ekstrakurikuler.</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">
                        <span>Nama Website / Organisasi <span class="text-danger">*</span></span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="globe" style="width:15px;height:15px;"></i></span>
                        <input name="site_name" class="form-control border-start-0 ps-0 fw-bold" value="{{ old('site_name', $settings->site_name) }}" required>
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">
                        <span>Logo Resmi Organisasi</span>
                        <span class="text-body-secondary fw-normal float-end small">PNG, JPG, WebP, SVG (Maks. 2 MB)</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="image" style="width:15px;height:15px;"></i></span>
                        <input name="logo" type="file" accept=".jpg,.jpeg,.png,.webp,.svg" class="form-control border-start-0 ps-0" onchange="previewLogo(this)">
                    </div>

                    @if($settings->logo_path)
                        <div class="d-flex align-items-center gap-3 mt-2.5 p-2.5 bg-body-tertiary rounded-3 border">
                            <img id="logo-preview" src="{{ asset('storage/'.$settings->logo_path) }}" alt="Logo aktif" style="width:52px;height:52px;object-fit:contain;background:#ffffff;border-radius:8px;padding:4px;border:1px solid rgba(0,0,0,0.08);">
                            <div>
                                <div class="small fw-bold text-body">Logo aktif tersimpan</div>
                                <label class="form-check mb-0 mt-1">
                                    <input type="checkbox" name="remove_logo" value="1" class="form-check-input">
                                    <span class="form-check-label small text-danger fw-semibold">Hapus logo saat disimpan</span>
                                </label>
                            </div>
                        </div>
                    @else
                        <img id="logo-preview" alt="Preview logo" class="d-none mt-2 rounded-3 border p-1" style="width:52px;height:52px;object-fit:contain;background:#ffffff;">
                    @endif
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">Nama Sekolah / Lembaga Induk</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="graduation-cap" style="width:15px;height:15px;"></i></span>
                        <input name="school_name" class="form-control border-start-0 ps-0" value="{{ old('school_name', $settings->school_name) }}">
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">Nama Pembina / Penanggung Jawab</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="user-check" style="width:15px;height:15px;"></i></span>
                        <input name="supervisor_name" class="form-control border-start-0 ps-0" value="{{ old('supervisor_name', $settings->supervisor_name) }}">
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold text-body">Alamat Sekretariat / Kampus</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="map-pin" style="width:15px;height:15px;"></i></span>
                        <input name="address" class="form-control border-start-0 ps-0" value="{{ old('address', $settings->address) }}">
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: KONTAK & MEDIA SOSIAL -->
        <div class="card bg-body luxury-card p-4 p-md-5 mb-4 position-relative overflow-hidden">
            <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #3b82f6, #06b6d4);"></div>

            <div class="d-flex align-items-center gap-2.5 mb-4 pb-2 border-bottom">
                <span class="rounded-3 p-2 bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i data-lucide="share-2" style="width: 18px; height: 18px;"></i>
                </span>
                <div>
                    <h5 class="fw-bold mb-0 text-body">2. Kontak Komunikasi & Media Sosial</h5>
                    <small class="text-body-secondary">Tautan saluran publik, email resmi, dan link grup calon anggota.</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-body">URL Akun Instagram</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary">@</span>
                        <input name="instagram_url" type="url" class="form-control border-start-0 ps-0" placeholder="https://instagram.com/..." value="{{ old('instagram_url', $settings->instagram_url) }}">
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-body">URL TikTok GPA</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary">♪</span>
                        <input name="tiktok_url" type="url" class="form-control border-start-0 ps-0" placeholder="https://www.tiktok.com/@gpa_smkcbpare" value="{{ old('tiktok_url', $settings->tiktok_url) }}">
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-body">Nomor WhatsApp Resmi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="phone" style="width:15px;height:15px;"></i></span>
                        <input name="whatsapp_number" type="tel" class="form-control border-start-0 ps-0" placeholder="6281234567890" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}">
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <label class="form-label small fw-bold text-body">Email Resmi Organisasi</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="mail" style="width:15px;height:15px;"></i></span>
                        <input name="email" type="email" class="form-control border-start-0 ps-0" value="{{ old('email', $settings->email) }}">
                    </div>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold text-body">Link Grup WhatsApp Calon Anggota (PAB)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="message-circle" style="width:15px;height:15px;"></i></span>
                        <input name="whatsapp_group_link" type="url" class="form-control border-start-0 ps-0" placeholder="https://chat.whatsapp.com/..." value="{{ old('whatsapp_group_link', $settings->whatsapp_group_link) }}">
                    </div>
                    <div class="form-text small text-body-secondary">Ditampilkan kepada calon pendaftar setelah pengisian formulir pendaftaran berhasil.</div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: GATEWAY NOTIFIKASI -->
        <div class="card bg-body luxury-card p-4 p-md-5 mb-4 position-relative overflow-hidden">
            <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #f59e0b, #ef4444);"></div>

            <div class="d-flex align-items-center gap-2.5 mb-4 pb-2 border-bottom">
                <span class="rounded-3 p-2 bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i data-lucide="bell-ring" style="width: 18px; height: 18px;"></i>
                </span>
                <div>
                    <h5 class="fw-bold mb-0 text-body">3. Gateway Notifikasi (Email SMTP & WhatsApp)</h5>
                    <small class="text-body-secondary">Konfigurasi pengiriman notifikasi otomatis penerimaan calon anggota dan reset password.</small>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-12 col-lg-6">
                    <div class="p-4 bg-body-tertiary rounded-4 border h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <label class="form-check-label fw-bold text-body d-flex align-items-center gap-2" for="email_notifications_enabled">
                                <i data-lucide="mail" style="width: 16px; height: 16px; color: #3b82f6;"></i>
                                Notifikasi Email (SMTP)
                            </label>
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" name="email_notifications_enabled" value="1" id="email_notifications_enabled" style="cursor: pointer; width: 2.2em; height: 1.2em;" @checked(old('email_notifications_enabled', $settings->email_notifications_enabled))>
                            </div>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-8">
                                <label class="form-label small text-body-secondary mb-1">SMTP Host</label>
                                <input name="mail_host" class="form-control form-control-sm" placeholder="smtp.gmail.com" value="{{ old('mail_host', $settings->mail_host) }}">
                            </div>
                            <div class="col-4">
                                <label class="form-label small text-body-secondary mb-1">Port</label>
                                <input name="mail_port" type="number" class="form-control form-control-sm" placeholder="587" value="{{ old('mail_port', $settings->mail_port) }}">
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small text-body-secondary mb-1">Enkripsi</label>
                            <select name="mail_scheme" class="form-select form-select-sm">
                                <option value="">Tanpa Enkripsi</option>
                                <option value="tls" @selected(old('mail_scheme', $settings->mail_scheme) === 'tls')>STARTTLS</option>
                                <option value="ssl" @selected(old('mail_scheme', $settings->mail_scheme) === 'ssl')>SSL</option>
                            </select>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small text-body-secondary mb-1">Username / Akun</label>
                            <input name="mail_username" class="form-control form-control-sm" placeholder="username@gmail.com" value="{{ old('mail_username', $settings->mail_username) }}">
                        </div>

                        <div class="mb-2">
                            <label class="form-label small text-body-secondary mb-1">Password</label>
                            <input name="mail_password" type="password" class="form-control form-control-sm" placeholder="Kosongkan jika tidak diubah" autocomplete="new-password">
                        </div>

                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small text-body-secondary mb-1">Email Pengirim</label>
                                <input name="mail_from_address" type="email" class="form-control form-control-sm" placeholder="noreply@gpa.org" value="{{ old('mail_from_address', $settings->mail_from_address) }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label small text-body-secondary mb-1">Nama Pengirim</label>
                                <input name="mail_from_name" class="form-control form-control-sm" placeholder="GPA SMK CB" value="{{ old('mail_from_name', $settings->mail_from_name) }}">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="p-4 bg-body-tertiary rounded-4 border h-100">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <label class="form-check-label fw-bold text-body d-flex align-items-center gap-2" for="whatsapp_notifications_enabled">
                                <i data-lucide="message-square" style="width: 16px; height: 16px; color: #10b981;"></i>
                                Gateway WhatsApp (Fonnte API)
                            </label>
                            <div class="form-check form-switch m-0">
                                <input class="form-check-input" type="checkbox" name="whatsapp_notifications_enabled" value="1" id="whatsapp_notifications_enabled" style="cursor: pointer; width: 2.2em; height: 1.2em;" @checked(old('whatsapp_notifications_enabled', $settings->whatsapp_notifications_enabled))>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small text-body-secondary mb-1">Endpoint API URL</label>
                            <input name="whatsapp_api_url" type="url" class="form-control form-control-sm font-monospace" placeholder="https://api.fonnte.com/send" value="{{ old('whatsapp_api_url', $settings->whatsapp_api_url ?: 'https://api.fonnte.com/send') }}">
                        </div>

                        <div class="mb-2">
                            <label class="form-label small text-body-secondary mb-1">API Token Fonnte</label>
                            <input name="whatsapp_api_token" type="password" class="form-control form-control-sm font-monospace" placeholder="Token tersimpan aman. Isi jika ingin mengganti." autocomplete="new-password">
                        </div>

                        <div class="mb-2">
                            <label class="form-label small text-body-secondary mb-1">Nomor Pengirim / Admin</label>
                            <input name="whatsapp_number" type="tel" class="form-control form-control-sm font-monospace" placeholder="6281234567890" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}">
                        </div>

                        <div class="p-2.5 bg-body rounded-3 border mt-3 small text-body-secondary d-flex align-items-center gap-2">
                            <i data-lucide="shield-check" style="width: 16px; height: 16px; color: #10b981; flex-shrink: 0;"></i>
                            <span>Token API disimpan dalam bentuk terenkripsi dan tidak pernah di-render secara plaintext.</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 4: JADWAL PENDIDIKAN & KONTEN TAMBAHAN -->
        <div class="card bg-body luxury-card p-4 p-md-5 mb-4">
            <h5 class="fw-bold">Tahapan Calon Anggota</h5>
            <div class="form-check form-switch mt-3">
                <input class="form-check-input" type="checkbox" name="bypass_materi_stage" value="1" id="bypass_materi_stage" @checked(old('bypass_materi_stage', $settings->bypass_materi_stage))>
                <label class="form-check-label fw-bold" for="bypass_materi_stage">Izinkan Diklat Ruang/SAR tanpa Pematerian Mingguan</label>
            </div>
            <small class="text-body-secondary">Khusus Superadmin. Nonaktif secara default; perilaku normal tetap berlaku.</small>
        </div>
        <div class="card bg-body luxury-card p-4 p-md-5 mb-4 position-relative overflow-hidden">
            <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #f59e0b);"></div>

            <div class="d-flex align-items-center gap-2.5 mb-4 pb-2 border-bottom">
                <span class="rounded-3 p-2 bg-info-subtle text-info d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i data-lucide="calendar-days" style="width: 18px; height: 18px;"></i>
                </span>
                <div>
                    <h5 class="fw-bold mb-0 text-body">4. Jadwal Pendidikan PAB & Profil Web</h5>
                    <small class="text-body-secondary">Agenda resmi diklat ruang & SAR serta teks pengantar website.</small>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">Tanggal Pelaksanaan Diklat Ruang</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="calendar" style="width:15px;height:15px;"></i></span>
                        <input name="diklat_ruang_schedule" type="date" class="form-control border-start-0 ps-0" value="{{ old('diklat_ruang_schedule', $settings->diklat_ruang_schedule?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-text small text-body-secondary">Jadwal resmi yang muncul di portal dashboard calon anggota.</div>
                </div>

                <div class="col-12 col-md-6">
                    <label class="form-label small fw-bold text-body">Tanggal Pelaksanaan Diklat SAR Lapangan</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="mountain" style="width:15px;height:15px;"></i></span>
                        <input name="diklat_sar_schedule" type="date" class="form-control border-start-0 ps-0" value="{{ old('diklat_sar_schedule', $settings->diklat_sar_schedule?->format('Y-m-d')) }}">
                    </div>
                    <div class="form-text small text-body-secondary">Pelaksanaan survival alam bebas calon anggota.</div>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold text-body">Uraian Tentang Organisasi (About Text)</label>
                    <textarea name="about_text" class="form-control" rows="4" placeholder="Tuliskan sejarah singkat, visi, dan misi organisasi yang tampil di beranda...">{{ old('about_text', $settings->about_text) }}</textarea>
                </div>

                <div class="col-12">
                    <label class="form-label small fw-bold text-body">Catatan Informasi Kontak Tambahan</label>
                    <textarea name="contact_info" class="form-control" rows="2" placeholder="Jam operasional sekretariat, denah lokasi, dsb...">{{ old('contact_info', $settings->contact_info) }}</textarea>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <button type="submit" class="btn btn-luxury-submit px-4 py-2.5 rounded-3 fw-bold d-inline-flex align-items-center gap-2">
                    <i data-lucide="save" style="width: 17px; height: 17px;"></i>
                    <span>Simpan Seluruh Pengaturan</span>
                </button>
            </div>
        </div>
    </form>

    <!-- SECTION 5: TEST GATEWAY -->
    <div class="card bg-body luxury-card p-4 p-md-5 mb-4 position-relative overflow-hidden">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #3b82f6, #10b981);"></div>
        <div class="d-flex align-items-center gap-2.5 mb-4 pb-2 border-bottom">
            <span class="rounded-3 p-2 bg-success-subtle text-success d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                <i data-lucide="send" style="width: 18px; height: 18px;"></i>
            </span>
            <div>
                <h5 class="fw-bold mb-0 text-body">5. Tes Gateway Notifikasi</h5>
                <small class="text-body-secondary">Kirim pesan tes setelah konfigurasi SMTP atau Fonnte disimpan. Data kredensial tidak pernah ditampilkan.</small>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-6">
                <form method="POST" action="{{ route('manage.settings.test-email') }}" class="p-4 bg-body-tertiary rounded-4 border h-100">
                    @csrf
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <div class="fw-bold text-body d-flex align-items-center gap-2"><i data-lucide="mail-check" style="width:18px;height:18px;color:#3b82f6;"></i> Tes Email SMTP</div>
                        <span class="badge rounded-pill {{ $settings->email_notifications_enabled ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">{{ $settings->email_notifications_enabled ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>
                    <label class="form-label small fw-bold text-body">Email Tujuan Tes</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="at-sign" style="width:15px;height:15px;"></i></span>
                        <input name="test_email_recipient" type="email" required class="form-control border-start-0 ps-0" placeholder="admin@example.com" value="{{ old('test_email_recipient', $settings->mail_from_address ?: $settings->email) }}">
                    </div>
                    <button type="submit" class="btn btn-outline-primary w-100 mt-3 fw-bold d-inline-flex align-items-center justify-content-center gap-2" @disabled(! $settings->email_notifications_enabled)>
                        <i data-lucide="send" style="width:16px;height:16px;"></i>Kirim Email Tes
                    </button>
                    @if(! $settings->email_notifications_enabled)<small class="d-block text-warning mt-2">Simpan lalu aktifkan toggle SMTP terlebih dahulu.</small>@endif
                </form>
            </div>

            <div class="col-12 col-lg-6">
                <form method="POST" action="{{ route('manage.settings.test-whatsapp') }}" class="p-4 bg-body-tertiary rounded-4 border h-100">
                    @csrf
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                        <div class="fw-bold text-body d-flex align-items-center gap-2"><i data-lucide="message-circle" style="width:18px;height:18px;color:#10b981;"></i> Tes WhatsApp Fonnte</div>
                        <span class="badge rounded-pill {{ $settings->whatsapp_notifications_enabled ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">{{ $settings->whatsapp_notifications_enabled ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>
                    <label class="form-label small fw-bold text-body">Nomor WhatsApp Tujuan Tes</label>
                    <div class="input-group">
                        <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="phone" style="width:15px;height:15px;"></i></span>
                        <input name="test_whatsapp_recipient" type="tel" required class="form-control border-start-0 ps-0 font-monospace" placeholder="6281234567890" value="{{ old('test_whatsapp_recipient', $settings->whatsapp_number) }}">
                    </div>
                    <button type="submit" class="btn btn-outline-success w-100 mt-3 fw-bold d-inline-flex align-items-center justify-content-center gap-2" @disabled(! $settings->whatsapp_notifications_enabled)>
                        <i data-lucide="send" style="width:16px;height:16px;"></i>Kirim WhatsApp Tes
                    </button>
                    @if(! $settings->whatsapp_notifications_enabled)<small class="d-block text-warning mt-2">Simpan lalu aktifkan toggle WhatsApp terlebih dahulu.</small>@endif
                </form>
            </div>
        </div>
    </div>

    <script>
        function previewLogo(input) {
            const preview = document.getElementById('logo-preview');
            const file = input.files?.[0];
            if (!preview || !file) return;
            preview.src = URL.createObjectURL(file);
            preview.classList.remove('d-none');
        }
    </script>
</x-layouts.manage>
