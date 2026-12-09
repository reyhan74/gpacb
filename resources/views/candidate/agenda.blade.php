<x-layouts.manage title="Agenda Kegiatan — GPA">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge rounded-pill px-3 py-1 text-uppercase fw-bold" style="background: rgba(16,185,129,0.12); color: #059669; font-size: 0.72rem; letter-spacing: 0.08em;">
                    Kalender PAB
                </span>
            </div>
            <h3 class="fw-bold text-body mb-1" style="letter-spacing: -0.02em;">Agenda Kegiatan & Riwayat Diklat</h3>
            <p class="text-body-secondary mb-0 small">Pantau jadwal kegiatan mendatang dan catatan kehadiran resmi calon anggota.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('candidate.dashboard') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-bold" style="font-size: 0.88rem;">
                <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Dashboard
            </a>
            <a href="{{ route('candidate.weekly-log') }}" class="btn btn-success d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-bold" style="font-size: 0.88rem;">
                <i data-lucide="pen-tool" style="width: 16px; height: 16px;"></i> Isi Resume Kegiatan
            </a>
        </div>
    </div>

    <!-- UPCOMING ACTIVITIES CARDS -->
    <div class="card bg-body border-0 shadow-sm rounded-4 p-4 p-md-5 mb-4 position-relative overflow-hidden">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #3b82f6, #10b981);"></div>

        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <h5 class="fw-bold mb-0 text-body" style="letter-spacing: -0.01em;">Kegiatan Mendatang</h5>
                <p class="text-body-secondary small mb-0">Agenda materi dan pelatihan yang dijadwalkan oleh panitia seleksi.</p>
            </div>
            <span class="badge rounded-pill bg-primary-subtle text-primary border border-primary-subtle px-3 py-1.5 fw-bold" style="font-size: 0.76rem;">
                {{ $upcoming->count() }} Agenda Terjadwal
            </span>
        </div>

        <div class="row g-3 g-xl-4">
            @forelse($upcoming as $activity)
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card bg-body-tertiary border border-light-subtle rounded-4 p-4 h-100 position-relative hover-shadow transition-all">
                        <div class="d-flex align-items-start justify-content-between mb-3">
                            <span class="badge rounded-pill text-bg-primary px-3 py-1.5 font-monospace fw-bold" style="font-size: 0.76rem;">
                                <i data-lucide="calendar" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i>
                                {{ $activity->activity_date?->translatedFormat('d M Y') }}
                            </span>
                            <span class="badge rounded-pill bg-body text-body-secondary border px-2 py-1 small">
                                Minggu ke-{{ $activity->week_number }}
                            </span>
                        </div>

                        <h6 class="fw-bold text-body mb-2" style="font-size: 1.05rem;">{{ $activity->title }}</h6>
                        <p class="text-body-secondary small mb-3 flex-grow-1" style="line-height: 1.6;">
                            {{ $activity->description ?: 'Agenda pematerian ruang dan latihan fisik calon anggota GPA.' }}
                        </p>

                        <div class="pt-3 border-top d-flex justify-content-between align-items-center mt-auto">
                            <span class="small text-body-secondary">
                                <i data-lucide="map-pin" style="width: 13px; height: 13px; display: inline; vertical-align: -2px; color: #10b981;"></i>
                                Kampus SMK CB Pare
                            </span>
                            <a href="{{ route('candidate.weekly-log') }}" class="btn btn-sm btn-outline-primary rounded-pill px-2.5 py-1" style="font-size: 0.75rem; font-weight: 700;">
                                Isi Laporan &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5 text-body-secondary rounded-4 bg-body-tertiary border">
                        <i data-lucide="calendar-check" style="width: 44px; height: 44px; opacity: 0.25; margin-bottom: 0.8rem; color: #3b82f6;"></i>
                        <h6 class="fw-bold mb-1 text-body">Belum Ada Agenda Mendatang</h6>
                        <p class="small text-body-secondary mb-0">Semua agenda yang dijadwalkan telah terlaksana atau sedang dipersiapkan oleh panitia.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- ATTENDANCE & RESUME HISTORY -->
    <div class="card bg-body border-0 shadow-sm rounded-4 p-4 p-md-5 position-relative overflow-hidden">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #f59e0b);"></div>

        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
            <div>
                <h5 class="fw-bold mb-0 text-body" style="letter-spacing: -0.01em;">Riwayat Kehadiran & Laporan</h5>
                <p class="text-body-secondary small mb-0">Rekapitulasi resume materi yang telah berhasil kamu serahkan.</p>
            </div>
            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-3 py-1.5 fw-bold" style="font-size: 0.76rem;">
                {{ $history->count() }} Kegiatan Diikuti
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="small text-body-secondary">
                    <tr>
                        <th class="ps-3" style="width: 140px;">Tanggal</th>
                        <th style="width: 250px;">Judul Kegiatan</th>
                        <th>Penjelasan Resume</th>
                        <th class="text-end pe-3" style="width: 130px;">Status Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($history as $log)
                        <tr>
                            <td class="ps-3 font-monospace fw-bold text-success small">
                                <i data-lucide="calendar" style="width: 13px; height: 13px; display: inline; vertical-align: -2px;"></i>
                                {{ $log->week_date?->format('d/m/Y') }}
                            </td>
                            <td>
                                <strong class="text-body">{{ $log->topic?->title ?: 'Kegiatan Mandiri' }}</strong>
                            </td>
                            <td>
                                <span class="text-body-secondary small d-inline-block text-truncate" style="max-width: 450px;">
                                    {{ $log->material ?: '-' }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle px-2.5 py-1">
                                    <i data-lucide="check" style="width: 12px; height: 12px; display: inline; vertical-align: -2px;"></i> Hadir
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-body-secondary">
                                <i data-lucide="inbox" style="width: 40px; height: 40px; opacity: 0.25; margin-bottom: 0.8rem;"></i>
                                <h6 class="fw-bold mb-1 text-body">Belum Ada Riwayat Kegiatan</h6>
                                <p class="small text-body-secondary mb-0">Kamu belum pernah mengisi laporan kegiatan mingguan.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.manage>
