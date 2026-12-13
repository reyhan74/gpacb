<x-layouts.manage title="Log Aktivitas & Audit Web — GPA">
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
        @keyframes luxuryEntrance {
            0% { opacity: 0; transform: translateY(16px); }
            100% { opacity: 1; transform: translateY(0); }
        }
    </style>

    <!-- EXECUTIVE HERO HEADER -->
    <div class="card rounded-4 p-4 p-md-5 mb-4 luxury-hero text-white">
        <div class="position-absolute end-0 bottom-0 p-3 opacity-10 d-none d-lg-block" style="pointer-events: none; transform: translate(10%, 20%);">
            <i data-lucide="file-terminal" style="width: 250px; height: 250px;"></i>
        </div>

        <div class="position-relative z-1">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                        <span class="badge rounded-pill px-3 py-1.5 text-uppercase fw-bold" style="background: rgba(255, 255, 255, 0.18); font-size: 0.72rem; letter-spacing: 0.1em; color: #dcfce7; backdrop-filter: blur(8px);">
                            <i data-lucide="activity" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Audit & Security Log
                        </span>
                        <span class="badge rounded-pill px-3 py-1.5 fw-bold text-dark bg-warning" style="font-size: 0.72rem; letter-spacing: 0.05em; box-shadow: 0 2px 8px rgba(245, 158, 11, 0.3);">
                            {{ $logs->total() }} Log Tercatat
                        </span>
                    </div>

                    <h2 class="fw-bold mb-2 text-white" style="font-size: clamp(1.45rem, 2.8vw, 2.1rem); letter-spacing: -0.03em;">
                        Log Akses & Aktivitas Sistem Web
                    </h2>
                    <p class="mb-0 text-white-50 small" style="max-width: 680px; line-height: 1.65;">
                        Rekaman jejak audit real-time setiap request HTTP, IP pengguna, rute akses URL, dan kode status respons server.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN TABLE CARD -->
    <div class="card bg-body luxury-card overflow-hidden position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4);"></div>

        <div class="card-header bg-body border-0 px-4 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <form method="GET" class="d-flex gap-2 flex-grow-1" style="max-width: 560px;">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="search" style="width:14px;height:14px;"></i></span>
                    <input type="search" name="search" value="{{ request('search') }}" class="form-control border-start-0 border-end-0 ps-0" placeholder="Cari nama user, path URL, IP address, atau aksi...">
                    <x-per-page-select :per-page="$perPage" />
                    <button type="submit" class="btn btn-success fw-bold px-3 d-inline-flex align-items-center gap-1">
                        <i data-lucide="filter" style="width: 13px; height: 13px;"></i>
                        <span>Cari</span>
                    </button>
                    @if(request('search'))
                        <a href="{{ route('manage.web-logs.index') }}" class="btn btn-outline-secondary" title="Reset Filter">
                            <i data-lucide="x" style="width:14px;height:14px;"></i>
                        </a>
                    @endif
                </div>
            </form>
            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold" style="font-size: 0.76rem;">
                Halaman {{ $logs->currentPage() }} dari {{ $logs->lastPage() }}
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-luxury align-middle mb-0">
                <thead class="small text-body-secondary bg-body-tertiary">
                    <tr>
                        <th class="ps-4" style="width: 170px;">Waktu & Tanggal</th>
                        <th style="width: 220px;">Pengguna</th>
                        <th style="width: 100px;">Method</th>
                        <th>Path URL</th>
                        <th>Keterangan Aksi</th>
                        <th style="width: 100px;">Status</th>
                        <th class="text-end pe-4" style="width: 140px;">IP Address</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        @php
                            $methodBadge = match($log->method) {
                                'POST' => 'bg-success-subtle text-success border-success-subtle',
                                'PUT', 'PATCH' => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                'DELETE' => 'bg-danger-subtle text-danger border-danger-subtle',
                                default => 'bg-primary-subtle text-primary border-primary-subtle'
                            };
                            $statusCode = (int) ($log->status_code ?? 200);
                            $statusBadge = match(true) {
                                $statusCode >= 500 => 'bg-danger-subtle text-danger border-danger-subtle',
                                $statusCode >= 400 => 'bg-warning-subtle text-warning-emphasis border-warning-subtle',
                                $statusCode >= 300 => 'bg-info-subtle text-info border-info-subtle',
                                default => 'bg-success-subtle text-success border-success-subtle'
                            };
                        @endphp
                        <tr>
                            <td class="ps-4 text-nowrap">
                                <div class="font-monospace fw-bold text-body small">
                                    <i data-lucide="clock" style="width: 12px; height: 12px; display: inline; color: #10b981;"></i>
                                    {{ $log->created_at->format('d/m/Y') }}
                                </div>
                                <small class="text-body-secondary font-monospace">{{ $log->created_at->format('H:i:s') }} WIB</small>
                            </td>
                            <td>
                                @if($log->user)
                                    <strong class="text-body d-block" style="font-size: 0.9rem;">{{ $log->user->name }}</strong>
                                    <span class="badge rounded-pill text-uppercase px-2 py-0.5 bg-body-tertiary border text-body-secondary font-monospace" style="font-size: 0.68rem;">
                                        {{ $log->user->role }}
                                    </span>
                                @else
                                    <span class="text-body-secondary fst-italic small">Pengunjung (Guest)</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge rounded-pill font-monospace fw-bold border px-2.5 py-1 {{ $methodBadge }}" style="font-size: 0.74rem;">
                                    {{ $log->method }}
                                </span>
                            </td>
                            <td>
                                <code class="text-success small fw-semibold" style="word-break: break-all;">{{ $log->path }}</code>
                            </td>
                            <td>
                                <span class="text-body-secondary small">{{ $log->action ?: 'Akses Halaman' }}</span>
                            </td>
                            <td>
                                @if($log->status_code)
                                    <span class="badge rounded-pill font-monospace fw-bold border px-2.5 py-1 {{ $statusBadge }}" style="font-size: 0.75rem;">
                                        {{ $log->status_code }}
                                    </span>
                                @else
                                    <span class="text-body-secondary small">—</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <code class="text-body-secondary font-monospace small">{{ $log->ip_address ?: '-' }}</code>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-body-secondary">
                                <div class="p-4">
                                    <i data-lucide="file-terminal" style="width: 44px; height: 44px; opacity: 0.25; margin-bottom: 0.8rem; stroke-width: 1.5;"></i>
                                    <div class="fw-bold text-body">Belum ada rekaman log web</div>
                                    <small class="text-body-secondary">Aktivitas akses sistem akan dicatat secara otomatis di sini.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($logs->hasPages())
            <div class="p-3 border-top d-flex justify-content-center">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</x-layouts.manage>
