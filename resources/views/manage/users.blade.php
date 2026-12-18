<x-layouts.manage title="Akun Pengguna — GPA">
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
        .table-luxury tbody tr {
            transition: all 0.2s ease;
        }
        .table-luxury tbody tr:hover {
            background-color: rgba(16, 185, 129, 0.04) !important;
            transform: scale(1.001);
        }
        [data-bs-theme="dark"] .table-luxury tbody tr:hover {
            background-color: rgba(16, 185, 129, 0.08) !important;
        }
        .anim-delay-1 { animation-delay: 0.1s; }
        .anim-delay-2 { animation-delay: 0.2s; }

        @keyframes luxuryEntrance {
            0% { opacity: 0; transform: translateY(16px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>

    <!-- EXECUTIVE HERO HEADER -->
    <div class="card rounded-4 p-4 p-md-5 mb-4 luxury-hero text-white">
        <div class="position-absolute end-0 bottom-0 p-3 opacity-10 d-none d-lg-block" style="pointer-events: none; transform: translate(10%, 20%);">
            <i data-lucide="shield-check" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="key-round" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Otentikasi & Hak Akses
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            Total: {{ $users->count() }} Pengguna Terdaftar
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Manajemen Akun Pengguna Sistem
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Pantau seluruh hak akses otentikasi: Superadmin, Pengurus Admin/Pembina, Calon Anggota Diklat, dan Anggota Aktif portal.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('manage.documentation-admin') }}" class="btn btn-light d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold text-success shadow-sm" style="font-size: 0.88rem; transition: all 0.2s ease;">
                        <i data-lucide="camera" style="width: 16px; height: 16px"></i>
                        <span>Sie Dokumentasi</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3 luxury-card anim-delay-1" style="background: rgba(16,185,129,0.14); color: #065f46;">
            <i data-lucide="check-circle-2" style="width: 22px; height: 22px; flex-shrink: 0; color: #10b981;"></i>
            <div class="fw-bold">{{ session('status') }}</div>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-start gap-3 luxury-card anim-delay-1" style="background: rgba(239, 68, 68, 0.12); color: #b91c1c;">
            <i data-lucide="alert-circle" style="width: 22px; height: 22px; flex-shrink: 0; margin-top: 2px;"></i>
            <div class="fw-semibold">{{ $errors->first() }}</div>
        </div>
    @endif

    <!-- 4 ROLE KPI METRIC CARDS -->
    @php
        $superCount = $users->where('role', 'superadmin')->count();
        $adminStaffCount = $users->whereIn('role', ['admin', 'pembina', 'pelatih'])->count();
        $calonCount = $users->where('role', 'calon')->count();
        $memberCount = $users->where('role', 'anggota')->count();
    @endphp
    <div class="row g-3 mb-4 anim-delay-1">
        <div class="col-6 col-lg-3">
            <div class="card bg-body luxury-card luxury-bento p-3 p-md-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: #ef4444;"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.7rem;">Superadmin</span>
                        <h3 class="fw-bold text-body mt-2 mb-0" style="font-size: 1.8rem; letter-spacing: -0.03em;">{{ $superCount }}</h3>
                    </div>
                    <span class="rounded-3 p-2.5 text-danger bg-danger-subtle d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i data-lucide="shield-alert" style="width: 22px; height: 22px;"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card bg-body luxury-card luxury-bento p-3 p-md-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: #3b82f6;"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.7rem;">Admin / Pembina / Pelatih</span>
                        <h3 class="fw-bold text-body mt-2 mb-0" style="font-size: 1.8rem; letter-spacing: -0.03em;">{{ $adminStaffCount }}</h3>
                    </div>
                    <span class="rounded-3 p-2.5 text-primary bg-primary-subtle d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i data-lucide="user-cog" style="width: 22px; height: 22px;"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card bg-body luxury-card luxury-bento p-3 p-md-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: #f59e0b;"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.7rem;">Calon Anggota</span>
                        <h3 class="fw-bold text-body mt-2 mb-0" style="font-size: 1.8rem; letter-spacing: -0.03em;">{{ $calonCount }}</h3>
                    </div>
                    <span class="rounded-3 p-2.5 text-warning bg-warning-subtle d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i data-lucide="user-plus" style="width: 22px; height: 22px;"></i>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="card bg-body luxury-card luxury-bento p-3 p-md-4 h-100 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: #10b981;"></div>
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <span class="text-body-secondary small fw-bold text-uppercase" style="letter-spacing: 0.08em; font-size: 0.7rem;">Anggota / Alumni</span>
                        <h3 class="fw-bold text-body mt-2 mb-0" style="font-size: 1.8rem; letter-spacing: -0.03em;">{{ $memberCount }}</h3>
                    </div>
                    <span class="rounded-3 p-2.5 text-success bg-success-subtle d-inline-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                        <i data-lucide="users" style="width: 22px; height: 22px;"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE USERS -->
    <div class="card bg-body luxury-card overflow-hidden position-relative anim-delay-2">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

        <div class="card-header bg-body border-0 px-4 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="fw-bold text-body mb-1" style="letter-spacing: -0.01em;">Daftar Akun Pengguna</h5>
                <p class="text-body-secondary small mb-0">Rincian identitas akun login dan peran kewenangan pada sistem.</p>
            </div>
            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold" style="font-size: 0.76rem;">
                {{ $users->count() }} Akun Aktif
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-luxury align-middle mb-0">
                <thead class="small text-body-secondary bg-body-tertiary">
                    <tr>
                        <th class="ps-4" style="width: 260px;">Pengguna</th>
                        <th>Email / Akun Login</th>
                        <th style="width: 170px;">Role / Kewenangan</th>
                        <th style="width: 150px;">Tanggal Dibuat</th>
                        <th class="text-end pe-4" style="width: 120px;">Status Akun</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        @php
                            $roleBadge = match($user->role) {
                                'superadmin' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                'admin' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                'pembina' => 'bg-info-subtle text-info border border-info-subtle',
                                'pelatih' => 'bg-primary-subtle text-primary border border-primary-subtle',
                                'calon' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                default => 'bg-success-subtle text-success border border-success-subtle'
                            };
                        @endphp
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white shadow-xs flex-shrink-0" style="width: 40px; height: 40px; background: linear-gradient(135deg, #10b981, #059669); font-size: 0.8rem; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25);">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <strong class="text-body d-block" style="font-size: 0.95rem;">{{ $user->name }}</strong>
                                        @if($user->is_documentation_admin)
                                            <span class="badge rounded-pill bg-info-subtle text-info border border-info-subtle d-inline-flex align-items-center gap-1 mt-0.5" style="font-size: 0.68rem; font-weight: 800;">
                                                <i data-lucide="camera" style="width: 10px; height: 10px;"></i> Sie Dokumentasi
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <code class="text-success font-monospace fw-bold" style="font-size: 0.88rem;">{{ $user->email }}</code>
                            </td>
                            <td>
                                <span class="badge rounded-pill text-uppercase px-2.5 py-1 font-monospace fw-bold {{ $roleBadge }}" style="font-size: 0.74rem;">
                                    {{ $user->role }}
                                </span>
                            </td>
                            <td>
                                <span class="text-body-secondary small d-inline-flex align-items-center gap-1">
                                    <i data-lucide="calendar" style="width: 12px; height: 12px;"></i>
                                    {{ $user->created_at?->format('d M Y') ?: '-' }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1 fw-bold" style="font-size: 0.72rem;">
                                    <i data-lucide="check" style="width: 11px; height: 11px; display: inline; vertical-align: -1px;"></i> Aktif
                                </span>
                                @if(auth()->user()->isSuperadmin())
                                    <form method="POST" action="{{ route('manage.users.roles.update', $user) }}" class="mt-2 text-start">
                                        @csrf @method('PUT')
                                        <select name="role_ids[]" class="form-select form-select-sm" multiple title="Role dinamis">
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}" @selected($user->roles->contains($role->id))>{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        <button class="btn btn-sm btn-outline-success mt-1">Simpan Role</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.manage>
