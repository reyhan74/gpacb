<x-layouts.manage title="Kegiatan Mingguan — GPA">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div>
            <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge rounded-pill px-3 py-1 text-uppercase fw-bold" style="background: rgba(16,185,129,0.12); color: #059669; font-size: 0.72rem; letter-spacing: 0.08em;">
                    Absensi & Resume
                </span>
            </div>
            <h3 class="fw-bold text-body mb-1" style="letter-spacing: -0.02em;">Laporan Kegiatan Mingguan</h3>
            <p class="text-body-secondary mb-0 small">Catat pemahaman materi dan kehadiranmu pada agenda mingguan GPA.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('candidate.dashboard') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-bold" style="font-size: 0.88rem;">
                <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Dashboard
            </a>
            <a href="{{ route('candidate.agenda') }}" class="btn btn-outline-success d-inline-flex align-items-center gap-2 rounded-3 px-3 py-2 fw-bold" style="font-size: 0.88rem;">
                <i data-lucide="calendar" style="width: 16px; height: 16px;"></i> Lihat Jadwal Agenda
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-center gap-3" style="background: rgba(16,185,129,0.15); color: #065f46;">
            <i data-lucide="check-circle-2" style="width: 22px; height: 22px; flex-shrink: 0; color: #10b981;"></i>
            <div class="fw-bold">{{ session('success') }}</div>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4 d-flex align-items-start gap-3" style="background: rgba(239, 68, 68, 0.12); color: #b91c1c;">
            <i data-lucide="alert-circle" style="width: 22px; height: 22px; flex-shrink: 0; margin-top: 2px;"></i>
            <div class="fw-semibold">{{ $errors->first() }}</div>
        </div>
    @endif

    <div class="row g-4">
        <!-- LEFT: GUIDELINE & TIPS -->
        <div class="col-12 col-lg-4">
            <div class="card bg-body border-0 shadow-sm rounded-4 p-4 position-relative overflow-hidden h-100">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #3b82f6, #06b6d4);"></div>

                <div class="d-flex align-items-center gap-2.5 mb-3">
                    <span class="rounded-3 p-2 bg-primary-subtle text-primary">
                        <i data-lucide="help-circle" style="width: 20px; height: 20px;"></i>
                    </span>
                    <h5 class="fw-bold mb-0 text-body">Panduan Pengisian</h5>
                </div>

                <div class="d-flex flex-column gap-3 small text-body-secondary">
                    <div class="d-flex align-items-start gap-2.5">
                        <span class="badge rounded-circle p-1 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 22px; height: 22px;">1</span>
                        <div>Pilih tanggal sesuai hari pelaksanaan agenda yang kamu ikuti.</div>
                    </div>
                    <div class="d-flex align-items-start gap-2.5">
                        <span class="badge rounded-circle p-1 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 22px; height: 22px;">2</span>
                        <div>Pilih materi atau agenda yang terdaftar pada sistem.</div>
                    </div>
                    <div class="d-flex align-items-start gap-2.5">
                        <span class="badge rounded-circle p-1 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 22px; height: 22px;">3</span>
                        <div>Uraikan secara jelas ringkasan pemahaman, langkah teknis, atau pengalaman materi.</div>
                    </div>
                    <div class="d-flex align-items-start gap-2.5">
                        <span class="badge rounded-circle p-1 bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 22px; height: 22px;">4</span>
                        <div>Pengisian laporan ini otomatis mencatat status <strong>Hadir</strong> pada pangkalan data panitia seleksi.</div>
                    </div>
                </div>

                <div class="alert alert-light border mt-4 mb-0 rounded-3 p-3 small text-body-secondary">
                    <i data-lucide="shield-alert" style="width: 15px; height: 15px; display: inline; vertical-align: -2px; color: #f59e0b;"></i>
                    Pastikan mengisi dengan jujur dan orisinal sesuai hasil pematerian lapangan.
                </div>
            </div>
        </div>

        <!-- RIGHT: FORM LOG -->
        <div class="col-12 col-lg-8">
            <div class="card bg-body border-0 shadow-sm rounded-4 p-4 p-md-5 position-relative overflow-hidden">
                <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #f59e0b);"></div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h5 class="fw-bold mb-0 text-body" style="letter-spacing: -0.01em;">Formulir Resume Kegiatan</h5>
                        <p class="text-body-secondary small mb-0">Lengkapi formulir di bawah ini setelah kegiatan selesai.</p>
                    </div>
                    <span class="rounded-3 p-2 bg-success-subtle text-success">
                        <i data-lucide="pen-tool" style="width: 20px; height: 20px;"></i>
                    </span>
                </div>

                <form method="POST" action="{{ route('candidate.weekly-log.store') }}" id="weeklyLogPageForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-body">
                                <span>Tanggal Pelaksanaan <span class="text-danger">*</span></span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="calendar" style="width: 16px; height: 16px;"></i></span>
                                <input type="date" name="activity_date" class="form-control border-start-0 ps-0" value="{{ old('activity_date', now()->toDateString()) }}" required>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small text-body">
                                <span>Materi / Topik Kegiatan <span class="text-danger">*</span></span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body border-end-0 text-body-secondary"><i data-lucide="book-marked" style="width: 16px; height: 16px;"></i></span>
                                <select name="topic_id" class="form-select border-start-0 ps-0" required>
                                    <option value="">Pilih agenda kegiatan</option>
                                    @foreach($topics as $topic)
                                        <option value="{{ $topic->id }}" data-activity-date="{{ $topic->activity_date?->format('Y-m-d') }}" @selected(old('topic_id') == $topic->id)>
                                            {{ $topic->activity_date?->format('d/m/Y') }} — {{ $topic->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold small text-body">
                                <span>Uraian & Penjelasan Materi <span class="text-danger">*</span></span>
                                <span class="text-body-secondary fw-normal float-end small">Deskripsikan pemahamanmu</span>
                            </label>
                            <textarea name="material" rows="6" class="form-control" placeholder="Tuliskan poin-poin penting materi, peralatan yang digunakan, atau evaluasi kegiatan..." required>{{ old('material') }}</textarea>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('candidate.dashboard') }}" class="btn btn-outline-secondary px-4 py-2 rounded-3 fw-bold">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-success px-4 py-2 rounded-3 fw-bold d-inline-flex align-items-center gap-2 shadow-sm" id="btnSubmitLogPage">
                            <i data-lucide="send" style="width: 16px; height: 16px;"></i>
                            <span>Simpan Resume & Absensi</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const date = document.querySelector('[name="activity_date"]');
            const select = document.querySelector('[name="topic_id"]');
            if (date && select) {
                const sync = () => {
                    [...select.options].forEach(option => {
                        if (!option.value) return;
                        const match = option.dataset.activityDate === date.value;
                        option.hidden = !match;
                        option.disabled = !match;
                    });
                    if (select.selectedOptions[0]?.disabled) select.value = '';
                };
                date.addEventListener('change', sync);
                sync();
            }

            const form = document.getElementById('weeklyLogPageForm');
            const btn = document.getElementById('btnSubmitLogPage');
            if (form && btn) {
                form.addEventListener('submit', () => {
                    btn.disabled = true;
                    btn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Menyimpan...`;
                });
            }
        });
    </script>
</x-layouts.manage>
