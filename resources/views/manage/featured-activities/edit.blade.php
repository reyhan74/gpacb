<x-layouts.manage title="Edit Kegiatan Unggulan — GPA">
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
                <span class="section-header-pill bg-primary-subtle text-primary border border-primary-subtle">
                    <i data-lucide="edit-3" style="width: 13px; height: 13px;"></i>
                    Edit Kegiatan Beranda
                </span>
            </div>
            <h3 class="fw-bold text-body mb-1" style="letter-spacing: -0.02em;">Edit: {{ $activity->title }}</h3>
            <p class="text-body-secondary mb-0 small">Perbarui konfigurasi shortcut, ikon, logo, atau link dokumentasi kegiatan ini.</p>
        </div>
        <a href="{{ route('manage.featured-activities.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2 rounded-3 px-3.5 py-2.5 fw-bold" style="font-size: 0.88rem; transition: all 0.2s ease;">
            <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Kembali ke Daftar Kegiatan
        </a>
    </div>

    <div class="card bg-body luxury-card p-4 p-md-5 position-relative overflow-hidden" style="max-width: 920px;">
        <div class="position-absolute top-0 start-0 w-100" style="height: 3px; background: linear-gradient(90deg, #10b981, #06b6d4, #f59e0b);"></div>

        <form method="POST" action="{{ route('manage.featured-activities.update', $activity) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('manage.featured-activities.form')

            <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                <a href="{{ route('manage.featured-activities.index') }}" class="btn btn-outline-secondary px-4 py-2.5 rounded-3 fw-bold">
                    Batal
                </a>
                <button type="submit" class="btn btn-luxury-submit px-4 py-2.5 rounded-3 fw-bold d-inline-flex align-items-center gap-2">
                    <i data-lucide="save" style="width: 17px; height: 17px;"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</x-layouts.manage>
