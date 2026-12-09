<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <link rel="icon" type="image/png" href="{{ $siteLogoUrl }}?v={{ $siteSettings->updated_at?->timestamp ?? time() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }} — GPA SMK CB Pare</title>
    <script>
        (function(){
            const t = localStorage.getItem('gpa-theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
            document.documentElement.setAttribute('data-theme', t);
        })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@500;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --font-sans: 'Plus Jakarta Sans', -apple-system, sans-serif;
            --font-display: 'Space Grotesk', var(--font-sans);

            --bg-body: #f8fafc;
            --bg-surface: #ffffff;
            --bg-card: rgba(255, 255, 255, 0.95);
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
            --bg-card: rgba(10, 19, 15, 0.85);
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
            line-height: 1.8;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .article-shell {
            max-width: 920px;
            margin: 6.5rem auto 5rem;
            padding: 0 1.5rem;
            position: relative;
        }

        .back-nav-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--emerald-600);
            font-size: 0.92rem;
            font-weight: 700;
            text-decoration: none;
            margin-bottom: 2rem;
            transition: all 0.2s ease;
        }
        [data-theme="dark"] .back-nav-link { color: var(--emerald-400); }
        .back-nav-link:hover { transform: translateX(-4px); }

        .article-reader-box {
            background: var(--bg-card);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid var(--border-glass);
            border-radius: 28px;
            padding: clamp(1.8rem, 5vw, 3.8rem);
            box-shadow: var(--shadow-glass);
            position: relative;
            overflow: hidden;
        }
        .article-reader-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #10b981 0%, #06b6d4 100%);
        }

        .article-type-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 16px;
            border-radius: 999px;
            background: rgba(16, 185, 129, 0.12);
            border: 1px solid rgba(16, 185, 129, 0.25);
            color: var(--emerald-600);
            font-size: 0.74rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 1.4rem;
        }
        [data-theme="dark"] .article-type-pill { color: var(--emerald-400); }

        .article-reader-box h1 {
            font-family: var(--font-sans);
            font-size: clamp(2rem, 4vw, 2.8rem);
            font-weight: 900;
            color: var(--text-heading);
            letter-spacing: -0.03em;
            line-height: 1.25;
            margin-bottom: 1rem;
        }

        .article-meta-bar {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
            padding-bottom: 1.6rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border-glass);
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 600;
        }
        .article-meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .cover-photo-frame {
            width: 100%;
            max-height: 520px;
            border-radius: 20px;
            overflow: hidden;
            margin-bottom: 2.5rem;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15);
        }
        .cover-photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .article-body-prose {
            font-size: 1.1rem;
            color: var(--text-heading);
            line-height: 1.95;
            font-weight: 400;
        }
        .article-body-prose p {
            margin-bottom: 1.4rem;
        }

        .article-community-banner {
            margin-top: 3.5rem;
            padding: 1.6rem 2rem;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(16, 185, 129, 0.08), rgba(6, 182, 212, 0.05));
            border: 1px solid rgba(16, 185, 129, 0.2);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1.2rem;
        }
    </style>
</head>
<body>

    @include('public.partials.navbar')

    <main class="article-shell">
        <a href="{{ route('public.articles') }}" class="back-nav-link">
            <i data-lucide="arrow-left" style="width:18px;height:18px;"></i>
            <span>Kembali ke Dokumentasi Kegiatan</span>
        </a>

        <article class="article-reader-box">
            <div class="article-type-pill">
                <i data-lucide="compass" style="width:13px;height:13px;"></i>
                <span>{{ $article->type === 'materi' ? 'Materi Pendidikan SAR' : 'Warta Ekspedisi Resmi' }}</span>
            </div>

            <h1>{{ $article->title }}</h1>

            <div class="article-meta-bar">
                <div class="article-meta-item">
                    <i data-lucide="calendar" style="width:15px;height:15px;color:#10b981;"></i>
                    <span>{{ $article->created_at->translatedFormat('l, d F Y') }}</span>
                </div>
                <div class="article-meta-item">
                    <i data-lucide="clock" style="width:15px;height:15px;"></i>
                    <span>{{ $article->created_at->format('H:i') }} WIB</span>
                </div>
                <div class="article-meta-item">
                    <i data-lucide="shield-check" style="width:15px;height:15px;color:#3b82f6;"></i>
                    <span>Publikasi Terverifikasi GPA</span>
                </div>
            </div>

            @if($article->attachment_path && in_array(strtolower(pathinfo($article->attachment_path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                <div class="cover-photo-frame">
                    <img src="{{ '/storage/' . ltrim($article->attachment_path, '/') }}" alt="{{ $article->title }}">
                </div>
            @endif

            <div class="article-body-prose">
                {!! nl2br(e($article->body)) !!}
            </div>

            <div class="article-community-banner">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:44px;height:44px;border-radius:12px;background:rgba(16,185,129,0.15);display:flex;align-items:center;justify-content:center;color:#10b981;flex-shrink:0;">
                        <i data-lucide="heart" style="width:22px;height:22px;"></i>
                    </div>
                    <div>
                        <div class="fw-bold" style="color:var(--text-heading);font-size:0.95rem;">One Step For One Earth</div>
                        <small class="text-body-secondary">Dukung terus kegiatan pelestarian alam SMK Canda Bhirawa Pare.</small>
                    </div>
                </div>
                <a href="https://www.instagram.com/gpa_smkcbpare" target="_blank" rel="noopener" class="btn btn-success btn-sm px-4 py-2 rounded-pill fw-bold">
                    Ikuti Instagram Kami &rarr;
                </a>
            </div>
        </article>
    </main>

    @include('public.partials.footer')

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
