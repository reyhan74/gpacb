<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ $siteLogoUrl }}?v={{ $siteSettings->updated_at?->timestamp ?? time() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kegiatan & Catatan Ekspedisi — GPA SMK CB Pare</title>
    <script>
        (function(){
            const t = localStorage.getItem('gpa-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@500;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --font-sans: 'Plus Jakarta Sans', -apple-system, sans-serif;
            --font-display: 'Space Grotesk', var(--font-sans);

            --bg-body: #f8fafc;
            --bg-surface: #ffffff;
            --bg-card: rgba(255, 255, 255, 0.92);
            --border-glass: rgba(226, 232, 240, 0.9);
            --border-glow: rgba(34, 197, 94, 0.35);

            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;

            --emerald-900: #064e3b;
            --emerald-700: #047857;
            --emerald-600: #059669;
            --emerald-500: #10b981;
            --emerald-400: #34d399;

            --shadow-glass: 0 20px 50px -10px rgba(0, 0, 0, 0.08);
            --shadow-glow: 0 0 40px -5px rgba(16, 185, 129, 0.25);
        }

        [data-theme="dark"] {
            --bg-body: #050a08;
            --bg-surface: #0a130f;
            --bg-card: rgba(10, 19, 15, 0.82);
            --border-glass: rgba(255, 255, 255, 0.09);
            --border-glow: rgba(52, 211, 153, 0.45);

            --text-heading: #f8fafc;
            --text-body: #cbd5e1;
            --text-muted: #8b9bb4;

            --shadow-glass: 0 24px 60px -10px rgba(0, 0, 0, 0.55);
            --shadow-glow: 0 0 50px -5px rgba(52, 211, 153, 0.35);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: var(--font-sans);
            background: var(--bg-body);
            color: var(--text-body);
            line-height: 1.65;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        #gpaSpotlight {
            pointer-events: none;
            position: fixed;
            inset: 0;
            z-index: 1;
            background: radial-gradient(650px circle at var(--x, 50%) var(--y, 50%), rgba(34, 197, 94, 0.05), transparent 80%);
            transition: opacity 0.3s;
        }
        [data-theme="dark"] #gpaSpotlight {
            background: radial-gradient(750px circle at var(--x, 50%) var(--y, 50%), rgba(52, 211, 153, 0.08), transparent 80%);
        }

        /* HERO HEADER */
        .page-hero {
            position: relative;
            padding: 8.5rem 1.5rem 5.5rem;
            text-align: center;
            background: linear-gradient(180deg, #022014 0%, #053b24 60%, #022014 100%);
            color: #ffffff;
            overflow: hidden;
            isolation: isolate;
        }
        [data-theme="dark"] .page-hero {
            background: linear-gradient(180deg, #02120a 0%, #062316 60%, #021008 100%);
        }
        .page-hero-aurora {
            position: absolute;
            inset: -40% -20%;
            pointer-events: none;
            z-index: -1;
            background:
                radial-gradient(circle at 25% 30%, rgba(52, 211, 153, 0.28), transparent 40%),
                radial-gradient(circle at 75% 25%, rgba(6, 182, 212, 0.22), transparent 42%),
                radial-gradient(circle at 50% 80%, rgba(245, 158, 11, 0.16), transparent 45%);
            filter: blur(60px);
            animation: auroraShift 16s ease-in-out infinite alternate;
        }
        @keyframes auroraShift {
            0% { transform: scale(1) rotate(0deg); opacity: 0.8; }
            100% { transform: scale(1.08) rotate(2deg) translateY(-2%); opacity: 1; }
        }
        .page-hero-grid {
            position: absolute;
            inset: 0;
            background-size: 45px 45px;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
            pointer-events: none;
            z-index: -1;
            mask-image: radial-gradient(ellipse at center, rgba(0,0,0,1) 30%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse at center, rgba(0,0,0,1) 30%, transparent 80%);
        }

        .page-hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 18px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #dcfce7;
            margin-bottom: 1.2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
        }
        .page-hero h1 {
            font-family: var(--font-sans);
            font-size: 3.2rem;
            font-weight: 900;
            letter-spacing: -0.035em;
            line-height: 1.1;
            margin-bottom: 0.8rem;
            background: linear-gradient(135deg, #ffffff 40%, #86efac 80%, #34d399 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .page-hero p {
            font-size: 1.08rem;
            color: #cbd5e1;
            max-width: 620px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* CONTAINER & FILTER */
        .articles-shell {
            max-width: 1240px;
            margin: -2.8rem auto 5rem;
            padding: 0 1.5rem;
            position: relative;
            z-index: 10;
        }

        .filter-glass-card {
            background: var(--bg-card);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid var(--border-glass);
            border-radius: 22px;
            padding: 1.2rem 1.6rem;
            box-shadow: var(--shadow-glass);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .filter-input-wrap {
            flex: 1;
            min-width: 240px;
            position: relative;
            display: flex;
            align-items: center;
        }
        .filter-icon {
            position: absolute;
            left: 14px;
            color: var(--text-muted);
            pointer-events: none;
        }
        .filter-input {
            width: 100%;
            height: 48px;
            padding: 10px 14px 10px 44px;
            border-radius: 13px;
            border: 1.5px solid var(--border-glass);
            background: var(--bg-surface);
            color: var(--text-heading);
            font-size: 0.92rem;
            font-weight: 600;
            outline: none;
            transition: all 0.25s;
        }
        .filter-input:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.18);
        }

        .filter-select {
            height: 48px;
            padding: 10px 38px 10px 16px;
            border-radius: 13px;
            border: 1.5px solid var(--border-glass);
            background: var(--bg-surface);
            color: var(--text-heading);
            font-size: 0.9rem;
            font-weight: 700;
            outline: none;
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 14px 10px;
            min-width: 180px;
        }
        .filter-select:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.18);
        }

        .btn-filter-submit {
            height: 48px;
            padding: 0 24px;
            border-radius: 13px;
            background: linear-gradient(135deg, #10b981, #059669);
            color: #ffffff;
            font-weight: 800;
            font-size: 0.92rem;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            transition: all 0.25s;
            box-shadow: 0 6px 18px rgba(16, 185, 129, 0.35);
        }
        .btn-filter-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(16, 185, 129, 0.45);
        }
        .btn-filter-reset {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.88rem;
            font-weight: 700;
            padding: 8px 12px;
            border-radius: 10px;
            transition: all 0.2s;
        }
        .btn-filter-reset:hover {
            color: #ef4444;
            background: rgba(239, 68, 68, 0.1);
        }

        .articles-toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: var(--text-muted);
            font-size: 0.88rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            padding: 0 0.5rem;
        }

        /* GRID & LUXURY CARDS */
        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
            gap: 1.6rem;
        }

        .article-card-lux {
            background: var(--bg-surface);
            border: 1px solid var(--border-glass);
            border-radius: 22px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            text-decoration: none;
            color: inherit;
            box-shadow: var(--shadow-glass);
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .article-card-lux:hover {
            transform: translateY(-6px);
            border-color: var(--border-glow);
            box-shadow: 0 20px 45px -10px rgba(16, 185, 129, 0.25);
            color: inherit;
        }

        .article-cover-lux {
            height: 220px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #064e3b, #047857);
        }
        .article-cover-lux img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .article-card-lux:hover .article-cover-lux img {
            transform: scale(1.08);
        }
        .article-cover-lux::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 40%, rgba(0, 0, 0, 0.6));
            pointer-events: none;
        }

        .article-tag {
            position: absolute;
            top: 14px;
            left: 14px;
            z-index: 2;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            color: #065f46;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .article-body-lux {
            padding: 1.6rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .article-body-lux h2 {
            font-size: 1.22rem;
            font-weight: 800;
            color: var(--text-heading);
            margin-bottom: 0.6rem;
            line-height: 1.35;
        }
        .article-body-lux p {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.65;
            margin-bottom: 1.3rem;
            flex: 1;
        }

        .article-footer-lux {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid var(--border-glass);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--text-muted);
            font-weight: 600;
        }
        .article-read-btn {
            color: var(--emerald-600);
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: gap 0.2s ease;
        }
        [data-theme="dark"] .article-read-btn { color: var(--emerald-400); }
        .article-card-lux:hover .article-read-btn { gap: 8px; }

        .pagination-luxury {
            margin-top: 3rem;
            display: flex;
            justify-content: center;
        }

        @media (max-width: 640px) {
            .page-hero h1 { font-size: 2.3rem; }
            .articles-grid { grid-template-columns: 1fr; }
            .filter-glass-card { padding: 1.2rem; }
            .btn-filter-submit { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

    <div id="gpaSpotlight"></div>

    @include('public.partials.navbar')

    <!-- HERO HEADER -->
    <header class="page-hero">
        <div class="page-hero-aurora"></div>
        <div class="page-hero-grid"></div>

        <div style="max-width:760px;margin:0 auto;position:relative;z-index:2;">
            <div class="page-hero-badge">
                <i data-lucide="compass" style="width:14px;height:14px;"></i>
                <span>Warta & Cerita Ekspedisi</span>
            </div>
            <h1>Dokumentasi Kegiatan & Artikel</h1>
            <p>
                Kumpulan liputan perjalanan alam terbuka, rekam jejak pengabdian lingkungan, dan wawasan materi diklat dari keluarga besar GPA SMK CB Pare.
            </p>
        </div>
    </header>

    <!-- MAIN SHELL -->
    <main class="articles-shell">
        <!-- FILTER CARD -->
        <form method="GET" action="{{ route('public.articles') }}" class="filter-glass-card">
            <div class="filter-input-wrap">
                <i data-lucide="search" class="filter-icon" style="width:18px;height:18px;"></i>
                <input type="search" name="q" value="{{ $search }}" class="filter-input" placeholder="Cari topik ekspedisi atau materi..." aria-label="Cari artikel">
            </div>

            <select name="type" class="filter-select" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>
                <option value="berita" @selected($type === 'berita')>Warta Ekspedisi / Kegiatan</option>
                <option value="materi" @selected($type === 'materi')>Materi Pendidikan SAR</option>
            </select>

            <button type="submit" class="btn-filter-submit">
                <i data-lucide="search" style="width:16px;height:16px;"></i>
                <span>Cari</span>
            </button>

            @if($search || $type)
                <a href="{{ route('public.articles') }}" class="btn-filter-reset">
                    <i data-lucide="x" style="width:14px;height:14px;display:inline;vertical-align:-2px;"></i>
                    Reset Filter
                </a>
            @endif
        </form>

        <div class="articles-toolbar">
            <span>
                <i data-lucide="layers" style="width:16px;height:16px;display:inline;vertical-align:-3px;color:#10b981;"></i>
                {{ $search || $type ? 'Hasil Penelusuran' : 'Arsip Artikel & Publikasi' }}
            </span>
            <span class="badge rounded-pill px-3 py-2" style="background:rgba(16,185,129,0.12);color:#059669;font-weight:800;">
                {{ $articles->total() }} Publikasi Ditemukan
            </span>
        </div>

        <!-- ARTICLES GRID -->
        <div class="articles-grid">
            @forelse($articles as $art)
                <a href="{{ route('public.article.show', \Illuminate\Support\Str::slug($art->title)) }}" class="article-card-lux">
                    <div class="article-cover-lux">
                        <span class="article-tag">{{ $art->type === 'materi' ? 'Materi Pendidikan' : 'Warta Ekspedisi' }}</span>
                        @if($art->attachment_path && in_array(strtolower(pathinfo($art->attachment_path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                            <img src="{{ '/storage/' . ltrim($art->attachment_path, '/') }}" alt="{{ $art->title }}" loading="lazy">
                        @else
                            <div style="height:100%;display:grid;place-items:center;color:rgba(255,255,255,.6);">
                                <i data-lucide="mountain" style="width:48px;height:48px;"></i>
                            </div>
                        @endif
                    </div>
                    <div class="article-body-lux">
                        <h2>{{ $art->title }}</h2>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($art->body), 120) ?: 'Dokumentasi dan informasi resmi kegiatan Generasi Pencinta Alam SMK Canda Bhirawa Pare.' }}</p>
                        <div class="article-footer-lux">
                            <span>
                                <i data-lucide="calendar" style="width:14px;height:14px;display:inline;vertical-align:-2px;"></i>
                                {{ $art->created_at->translatedFormat('d M Y') }}
                            </span>
                            <span class="article-read-btn">
                                <span>Baca Selengkapnya</span>
                                <i data-lucide="arrow-right" style="width:14px;height:14px;"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="text-center py-5 col-12 rounded-4" style="background:var(--bg-card);border:1px solid var(--border-glass);padding:3rem;">
                    <i data-lucide="newspaper" style="width:48px;height:48px;opacity:0.25;margin-bottom:1rem;color:#10b981;"></i>
                    <h3 class="h5 fw-bold mb-1">Belum Ada Publikasi</h3>
                    <p class="text-body-secondary mb-0">Publikasi dengan kata kunci tersebut belum tersedia.</p>
                </div>
            @endforelse
        </div>

        <div class="pagination-luxury">
            {{ $articles->links() }}
        </div>
    </main>

    @include('public.partials.footer')

    <script>
        lucide.createIcons();

        const spotlight = document.getElementById('gpaSpotlight');
        if (window.matchMedia('(pointer: fine)').matches && spotlight) {
            window.addEventListener('mousemove', (e) => {
                spotlight.style.setProperty('--x', e.clientX + 'px');
                spotlight.style.setProperty('--y', e.clientY + 'px');
            }, { passive: true });
        }
    </script>
</body>
</html>
