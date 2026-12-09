<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generasi Pencinta Alam — SMK Canda Bhirawa Pare</title>
    <link rel="icon" type="image/png" href="{{ $siteLogoUrl }}?v={{ $siteSettings->updated_at?->timestamp ?? time() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="description" content="Website resmi Generasi Pencinta Alam (GPA) SMK Canda Bhirawa Pare Kediri. One Step For One Earth. Eksplorasi alam bebas, diklat SAR, pelestarian lingkungan, dan portal keanggotaan.">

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
        /* =========================================================
           GPA DESIGN TOKENS & SYSTEM
           ========================================================= */
        :root {
            --font-sans: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-display: 'Space Grotesk', var(--font-sans);

            --bg-body: #f8fafc;
            --bg-surface: #ffffff;
            --bg-glass: rgba(255, 255, 255, 0.78);
            --border-glass: rgba(226, 232, 240, 0.8);
            --border-glow: rgba(34, 197, 94, 0.25);

            --text-heading: #0f172a;
            --text-body: #334155;
            --text-muted: #64748b;

            --emerald-950: #022c22;
            --emerald-900: #064e3b;
            --emerald-700: #047857;
            --emerald-600: #059669;
            --emerald-500: #10b981;
            --emerald-400: #34d399;

            --accent-amber: #f59e0b;
            --accent-orange: #ea580c;
            --accent-blue: #3b82f6;
            --accent-purple: #8b5cf6;
            --accent-cyan: #06b6d4;

            --shadow-subtle: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
            --shadow-glass: 0 16px 40px -12px rgba(0, 0, 0, 0.08);
            --shadow-glow: 0 0 35px -5px rgba(16, 185, 129, 0.25);
        }

        [data-theme="dark"] {
            --bg-body: #050a08;
            --bg-surface: #0a130f;
            --bg-glass: rgba(10, 19, 15, 0.72);
            --border-glass: rgba(255, 255, 255, 0.08);
            --border-glow: rgba(52, 211, 153, 0.35);

            --text-heading: #f8fafc;
            --text-body: #cbd5e1;
            --text-muted: #8b9bb4;

            --shadow-subtle: 0 4px 24px -2px rgba(0, 0, 0, 0.3);
            --shadow-glass: 0 20px 50px -10px rgba(0, 0, 0, 0.45);
            --shadow-glow: 0 0 45px -5px rgba(52, 211, 153, 0.3);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        #pilar {
            scroll-margin-top: 100px;
        }
        body {
            font-family: var(--font-sans);
            background: var(--bg-body);
            color: var(--text-body);
            line-height: 1.65;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
            position: relative;
        }

        /* SPOTLIGHT CURSOR GLOW (Ambient Desktop Experience) */
        #gpaSpotlight {
            pointer-events: none;
            position: fixed;
            inset: 0;
            z-index: 1;
            background: radial-gradient(650px circle at var(--x, 50%) var(--y, 50%), rgba(34, 197, 94, 0.05), transparent 80%);
            transition: opacity 0.3s;
        }
        [data-theme="dark"] #gpaSpotlight {
            background: radial-gradient(750px circle at var(--x, 50%) var(--y, 50%), rgba(52, 211, 153, 0.075), transparent 80%);
        }

        /* REVEAL ANIMATIONS */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* =========================================================
           HERO SECTION (LUXURY DEEP FOREST AURORA)
           ========================================================= */
        .hero {
            position: relative;
            padding: 9.5rem 1.5rem 6.5rem;
            text-align: center;
            overflow: hidden;
            background: linear-gradient(180deg, #022014 0%, #053b24 55%, #022014 100%);
            color: #ffffff;
            isolation: isolate;
        }
        [data-theme="dark"] .hero {
            background: linear-gradient(180deg, #02120a 0%, #062316 55%, #021008 100%);
        }

        /* Ambient Aurora Mesh */
        .hero-aurora {
            position: absolute;
            inset: -40% -20%;
            pointer-events: none;
            z-index: -1;
            background:
                radial-gradient(circle at 20% 30%, rgba(52, 211, 153, 0.28), transparent 35%),
                radial-gradient(circle at 80% 25%, rgba(6, 182, 212, 0.22), transparent 38%),
                radial-gradient(circle at 50% 85%, rgba(245, 158, 11, 0.16), transparent 45%),
                radial-gradient(circle at 75% 75%, rgba(16, 185, 129, 0.24), transparent 40%);
            filter: blur(55px);
            animation: auroraBreathe 18s ease-in-out infinite alternate;
        }
        @keyframes auroraBreathe {
            0% { transform: scale(1) rotate(0deg); opacity: 0.8; }
            50% { transform: scale(1.08) rotate(2deg) translateY(-2%); opacity: 1; }
            100% { transform: scale(0.96) rotate(-2deg) translateY(2%); opacity: 0.85; }
        }

        /* Fine Topographic / Grid Overlay */
        .hero-grid {
            position: absolute;
            inset: 0;
            background-size: 50px 50px;
            background-image:
                linear-gradient(to right, rgba(255, 255, 255, 0.035) 1px, transparent 1px),
                linear-gradient(to bottom, rgba(255, 255, 255, 0.035) 1px, transparent 1px);
            pointer-events: none;
            z-index: -1;
            mask-image: radial-gradient(ellipse at center, rgba(0,0,0,1) 30%, transparent 80%);
            -webkit-mask-image: radial-gradient(ellipse at center, rgba(0,0,0,1) 30%, transparent 80%);
        }

        .hero-container {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        /* Top Pill Badge */
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 8px 20px;
            background: rgba(255, 255, 255, 0.09);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #dcfce7;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            transition: all 0.3s;
        }
        .hero-badge:hover {
            border-color: rgba(74, 222, 128, 0.5);
            box-shadow: 0 0 25px rgba(74, 222, 128, 0.3);
            transform: translateY(-2px);
        }
        .pulse-beacon {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7);
            animation: beaconPulse 2s infinite;
        }
        @keyframes beaconPulse {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(34, 197, 94, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
        }

        /* Motto & Title */
        .hero-motto {
            font-family: var(--font-display);
            font-size: 0.95rem;
            font-weight: 800;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: #fbbf24;
            margin-bottom: 0.8rem;
            text-shadow: 0 2px 14px rgba(251, 191, 36, 0.4);
            display: inline-block;
        }
        .hero h1 {
            font-family: var(--font-sans);
            font-size: 4rem;
            font-weight: 900;
            letter-spacing: -0.04em;
            line-height: 1.05;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #ffffff 40%, #86efac 80%, #34d399 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-school {
            display: block;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #bbf7d0;
            margin-top: 0.5rem;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
        }
        .hero-desc {
            font-size: 1.15rem;
            color: #e2e8f0;
            max-width: 680px;
            margin: 0 auto 2.4rem;
            line-height: 1.8;
            font-weight: 400;
        }

        /* Actions */
        .hero-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2.5rem;
        }
        .btn-luxury-primary {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 32px;
            border-radius: 15px;
            font-weight: 800;
            font-size: 0.98rem;
            text-decoration: none;
            background: linear-gradient(135deg, #ffffff 0%, #f0fdf4 100%);
            color: #064e3b;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25), 0 0 20px rgba(255, 255, 255, 0.4);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }
        .btn-luxury-primary::after {
            content: '';
            position: absolute;
            top: 0;
            left: -120%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(34, 197, 94, 0.3), transparent);
            transition: left 0.75s ease;
        }
        .btn-luxury-primary:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.3), 0 0 35px rgba(74, 222, 128, 0.6);
            color: #047857;
        }
        .btn-luxury-primary:hover::after {
            left: 120%;
        }

        .btn-luxury-glass {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 15px 30px;
            border-radius: 15px;
            font-weight: 700;
            font-size: 0.98rem;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.22);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-luxury-glass:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.4);
            transform: translateY(-4px);
            color: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        /* Live Feature Pill Strip */
        .hero-ribbon {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            padding: 10px 22px;
            background: rgba(0, 0, 0, 0.28);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 999px;
            font-size: 0.82rem;
            color: #cbd5e1;
            font-weight: 600;
        }
        .hero-ribbon-dot {
            width: 5px;
            height: 5px;
            border-radius: 50%;
            background: #4ade80;
        }

        @media (max-width: 768px) {
            .hero { padding: 7.5rem 1.25rem 4.5rem; }
            .hero h1 { font-size: 2.5rem; }
            .hero-school { font-size: 0.95rem; }
            .hero-desc { font-size: 1rem; }
            .hero-ribbon { flex-direction: column; gap: 4px; border-radius: 20px; }
            .hero-ribbon-dot { display: none; }
        }

        /* =========================================================
           FLOATING STATS / TELEMETRY CARDS
           ========================================================= */
        .stats-wrap {
            max-width: 1240px;
            margin: -3.2rem auto 0;
            padding: 0 1.5rem;
            position: relative;
            z-index: 10;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
        }
        .stat-card-luxury {
            background: var(--bg-surface);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid var(--border-glass);
            border-radius: 22px;
            padding: 1.8rem 1.4rem;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-glass), inset 0 1px 1px rgba(255, 255, 255, 0.4);
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }
        [data-theme="dark"] .stat-card-luxury {
            background: rgba(10, 20, 15, 0.75);
            box-shadow: var(--shadow-glass), inset 0 1px 1px rgba(255, 255, 255, 0.08);
        }
        .stat-card-luxury::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #10b981, #06b6d4);
            opacity: 0.8;
            transition: height 0.3s ease;
        }
        .stat-card-luxury:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-glow), 0 20px 40px -15px rgba(0,0,0,0.15);
            border-color: var(--border-glow);
        }
        .stat-card-luxury:hover::before {
            height: 5px;
        }
        .stat-icon-frame {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.1rem;
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .stat-card-luxury:hover .stat-icon-frame {
            transform: scale(1.1) rotate(4deg);
        }
        .icon-emerald { background: rgba(16, 185, 129, 0.12); color: #10b981; }
        .icon-blue { background: rgba(59, 130, 246, 0.12); color: #3b82f6; }
        .icon-amber { background: rgba(245, 158, 11, 0.12); color: #f59e0b; }
        .icon-purple { background: rgba(139, 92, 246, 0.12); color: #8b5cf6; }

        .stat-number {
            font-family: var(--font-display);
            font-size: 2.7rem;
            font-weight: 800;
            letter-spacing: -0.03em;
            line-height: 1;
            margin-bottom: 0.35rem;
            background: linear-gradient(135deg, var(--text-heading) 45%, #15803d 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        [data-theme="dark"] .stat-number {
            background: linear-gradient(135deg, #ffffff 40%, #86efac 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .stat-caption {
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-muted);
        }

        @media (max-width: 991px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
            .stat-number { font-size: 2.2rem; }
        }

        /* =========================================================
           SECTION SHELL & LUXURY HEADERS
           ========================================================= */
        .section-shell {
            max-width: 1240px;
            margin: 0 auto;
            padding: 5.5rem 1.5rem;
            position: relative;
        }
        .section-badge-center {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 6px 16px;
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: var(--emerald-600);
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            margin-bottom: 0.8rem;
        }
        [data-theme="dark"] .section-badge-center {
            color: #4ade80;
            background: rgba(34, 197, 94, 0.1);
            border-color: rgba(74, 222, 128, 0.2);
        }
        .section-header {
            text-align: center;
            margin-bottom: 3.5rem;
        }
        .section-header h2 {
            font-family: var(--font-sans);
            font-size: 2.4rem;
            font-weight: 900;
            letter-spacing: -0.03em;
            color: var(--text-heading);
            margin-bottom: 0.6rem;
        }
        .section-header p {
            color: var(--text-muted);
            font-size: 1.05rem;
            max-width: 620px;
            margin: 0 auto;
        }

        /* =========================================================
           KEGIATAN UNGGULAN (BENTO CARDS)
           ========================================================= */
        .kegiatan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 1.4rem;
        }
        .kegiatan-card-lux {
            background: var(--bg-surface);
            border: 1px solid var(--border-glass);
            border-radius: 20px;
            padding: 1.8rem 1.5rem;
            display: flex;
            flex-direction: column;
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: var(--shadow-subtle);
            text-decoration: none;
            color: inherit;
            position: relative;
        }
        .kegiatan-card-lux:hover {
            transform: translateY(-6px);
            border-color: var(--border-glow);
            box-shadow: var(--shadow-glass);
            color: inherit;
        }
        .kegiatan-icon-lux {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.2rem;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .kegiatan-card-lux:hover .kegiatan-icon-lux {
            transform: scale(1.12) rotate(4deg);
        }
        .kegiatan-card-lux h3 {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--text-heading);
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }
        .kegiatan-card-lux p {
            font-size: 0.88rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 1rem;
            flex: 1;
        }
        .kegiatan-doc-link {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--emerald-600);
            display: inline-flex;
            align-items: center;
            gap: 5px;
            margin-top: auto;
            transition: gap 0.2s ease;
        }
        [data-theme="dark"] .kegiatan-doc-link { color: var(--emerald-400); }
        .kegiatan-card-lux:hover .kegiatan-doc-link { gap: 8px; }

        /* =========================================================
           DIVISI & KEANGGOTAAN (LUXURY PILLARS)
           ========================================================= */
        .pilar-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.4rem;
        }
        .pilar-card-lux {
            background: var(--bg-surface);
            border: 1px solid var(--border-glass);
            border-radius: 22px;
            padding: 2.2rem 1.8rem;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-subtle);
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .pilar-card-lux:hover {
            transform: translateY(-6px);
            border-color: var(--border-glow);
            box-shadow: var(--shadow-glass);
        }
        .pilar-top-glow {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }
        .pilar-card-lux:nth-child(1) .pilar-top-glow { background: linear-gradient(90deg, #10b981, #059669); }
        .pilar-card-lux:nth-child(2) .pilar-top-glow { background: linear-gradient(90deg, #3b82f6, #2563eb); }
        .pilar-card-lux:nth-child(3) .pilar-top-glow { background: linear-gradient(90deg, #f59e0b, #d97706); }
        .pilar-card-lux:nth-child(4) .pilar-top-glow { background: linear-gradient(90deg, #8b5cf6, #7c3aed); }
        .pilar-card-lux:nth-child(5) .pilar-top-glow { background: linear-gradient(90deg, #06b6d4, #0891b2); }

        .pilar-icon-frame {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.3rem;
            transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .pilar-card-lux:hover .pilar-icon-frame {
            transform: scale(1.12) rotate(3deg);
        }
        .pilar-card-lux h3 {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--text-heading);
            margin-bottom: 0.6rem;
            letter-spacing: -0.01em;
        }
        .pilar-card-lux p {
            font-size: 0.92rem;
            color: var(--text-muted);
            line-height: 1.65;
        }

        /* =========================================================
           DOKUMENTASI & ARTIKEL KEGIATAN
           ========================================================= */
        .articles-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 1.5rem;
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
            box-shadow: var(--shadow-subtle);
            transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .article-card-lux:hover {
            transform: translateY(-6px);
            border-color: var(--border-glow);
            box-shadow: var(--shadow-glass);
            color: inherit;
        }
        .article-cover-lux {
            height: 210px;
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
            background: linear-gradient(180deg, transparent 40%, rgba(0, 0, 0, 0.55));
            pointer-events: none;
        }
        .article-tag {
            position: absolute;
            top: 14px;
            left: 14px;
            z-index: 2;
            padding: 5px 12px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.92);
            color: #065f46;
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .article-body-lux {
            padding: 1.5rem;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .article-body-lux h3 {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--text-heading);
            margin-bottom: 0.5rem;
            line-height: 1.35;
        }
        .article-body-lux p {
            font-size: 0.88rem;
            color: var(--text-muted);
            line-height: 1.6;
            margin-bottom: 1.2rem;
        }
        .article-footer-lux {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid var(--border-glass);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.78rem;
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
        .article-card-lux:hover .article-read-btn { gap: 7px; }

        /* =========================================================
           INSTAGRAM COMMUNITY SHOWCASE
           ========================================================= */
        .ig-showcase {
            background: linear-gradient(135deg, #091410 0%, #030806 100%);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 30px;
            padding: 4.5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.5);
            color: #ffffff;
        }
        .ig-showcase::before {
            content: '';
            position: absolute;
            top: -50%;
            left: 50%;
            transform: translateX(-50%);
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(225, 48, 108, 0.12), transparent 70%);
            pointer-events: none;
        }
        .ig-content-box {
            max-width: 720px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .ig-emblem {
            width: 72px;
            height: 72px;
            border-radius: 22px;
            background: linear-gradient(135deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            box-shadow: 0 12px 30px rgba(220, 39, 67, 0.35);
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .ig-showcase:hover .ig-emblem {
            transform: scale(1.08) rotate(-4deg);
        }
        .ig-showcase h2 {
            font-size: 2.2rem;
            font-weight: 900;
            letter-spacing: -0.02em;
            margin-bottom: 0.4rem;
        }
        .ig-tag-handle {
            font-size: 1.15rem;
            font-weight: 800;
            color: #38bdf8;
            margin-bottom: 0.8rem;
        }
        .ig-bio-text {
            color: #94a3b8;
            font-size: 1rem;
            line-height: 1.7;
            margin-bottom: 2rem;
        }
        .ig-tags-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 2.2rem;
        }
        .ig-tag-chip {
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #cbd5e1;
            padding: 7px 16px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            transition: all 0.25s;
        }
        .ig-tag-chip:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            transform: translateY(-2px);
        }
        .btn-ig-gradient {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 14px 34px;
            border-radius: 14px;
            background: linear-gradient(135deg, #f09433, #dc2743, #bc1888);
            color: #ffffff;
            font-weight: 800;
            font-size: 0.98rem;
            text-decoration: none;
            box-shadow: 0 10px 28px rgba(220, 39, 67, 0.35);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-ig-gradient:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 38px rgba(220, 39, 67, 0.5);
            color: #ffffff;
        }

        /* =========================================================
           GRAND CTA BANNER
           ========================================================= */
        .cta-grand {
            background: linear-gradient(135deg, #064e3b 0%, #047857 50%, #065f46 100%);
            border-radius: 30px;
            padding: 4.5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(4, 120, 87, 0.28);
            color: #ffffff;
        }
        .cta-grand::before {
            content: '';
            position: absolute;
            top: -40%;
            left: -10%;
            width: 450px;
            height: 450px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.12), transparent 70%);
            pointer-events: none;
        }
        .cta-grand-inner {
            max-width: 720px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }
        .cta-grand h2 {
            font-size: 2.4rem;
            font-weight: 900;
            letter-spacing: -0.02em;
            margin-bottom: 0.8rem;
        }
        .cta-grand p {
            color: #dcfce7;
            font-size: 1.05rem;
            line-height: 1.8;
            margin-bottom: 2.2rem;
        }
        .cta-actions {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        /* REDUCED MOTION */
        @media (prefers-reduced-motion: reduce) {
            *, ::before, ::after {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
            .reveal { opacity: 1 !important; transform: none !important; }
        }
    </style>
</head>
<body>

    <!-- AMBIENT SPOTLIGHT -->
    <div id="gpaSpotlight"></div>

    <!-- NAVBAR -->
    @include('public.partials.navbar')

    <!-- HERO SECTION -->
    <header class="hero">
        <div class="hero-aurora"></div>
        <div class="hero-grid"></div>

        <div class="hero-container">
            <div class="hero-badge">
                <span class="pulse-beacon"></span>
                <span>Ekstrakurikuler Resmi SMK CB Pare</span>
            </div>

            <div>
                <span class="hero-motto">💎 One Step For One Earth</span>
            </div>

            <h1>
                GENERASI PENCINTA ALAM
                <span class="hero-school">SMK Canda Bhirawa Pare — Kediri</span>
            </h1>

            <p class="hero-desc">
                Wadah pembentukan karakter pemuda bermental tangguh di alam bebas, berwawasan ekologi, dan berintegritas tinggi melalui pelatihan kepanduan, ekspedisi gunung, serta aksi nyata konservasi lingkungan.
            </p>

            <div class="hero-actions">
                <a href="{{ route('public.candidates.create') }}" class="btn-luxury-primary">
                    <i data-lucide="user-plus" style="width:20px;height:20px;"></i>
                    <span>Daftar Calon Anggota</span>
                </a>

                <a href="{{ route('public.check-nia') }}" class="btn-luxury-glass">
                    <i data-lucide="badge-check" style="width:20px;height:20px;color:#4ade80;"></i>
                    <span>Verifikasi Nomor NIA</span>
                </a>
            </div>

            <div>
                <div class="hero-ribbon">
                    <span>⚡ Terdata 26+ Angkatan</span>
                    <span class="hero-ribbon-dot"></span>
                    <span>100% KTA Digital Resmi</span>
                    <span class="hero-ribbon-dot"></span>
                    <span>Aktif Mengabdi Sejak 1994</span>
                </div>
            </div>
        </div>
    </header>

    <!-- FLOATING TELEMETRY / STATISTICS -->
    <section class="stats-wrap">
        <div class="stats-grid">
            <div class="stat-card-luxury reveal">
                <div class="stat-icon-frame icon-emerald">
                    <i data-lucide="users" style="width:24px;height:24px;"></i>
                </div>
                <div class="stat-number" data-count="{{ $totalAnggota }}">0</div>
                <div class="stat-caption">Anggota Terdaftar</div>
            </div>

            <div class="stat-card-luxury reveal">
                <div class="stat-icon-frame icon-blue">
                    <i data-lucide="layers" style="width:24px;height:24px;"></i>
                </div>
                <div class="stat-number" data-count="{{ $totalAngkatan }}">0</div>
                <div class="stat-caption">Angkatan Kelulusan</div>
            </div>

            <div class="stat-card-luxury reveal">
                <div class="stat-icon-frame icon-amber">
                    <i data-lucide="shield-check" style="width:24px;height:24px;"></i>
                </div>
                <div class="stat-number">100%</div>
                <div class="stat-caption">KTA Digital Resmi</div>
            </div>

            <div class="stat-card-luxury reveal">
                <div class="stat-icon-frame icon-purple">
                    <svg viewBox="0 0 24 24" width="24" height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
                </div>
                <div class="stat-number" data-count="549">0</div>
                <div class="stat-caption">Komunitas Instagram</div>
            </div>
        </div>
    </section>

    <!-- KEGIATAN UNGGULAN SECTION -->
    <section class="section-shell">
        <div class="section-header reveal">
            <span class="section-badge-center">
                <i data-lucide="sparkles" style="width:13px;height:13px;"></i>
                Program Unggulan
            </span>
            <h2>Agenda & Kegiatan Rutin</h2>
            <p>Berbagai agenda pendidikan dan petualangan tahunan yang menjadi identitas kebanggaan keluarga besar GPA SMK CB Pare.</p>
        </div>

        <div class="kegiatan-grid">
            @forelse($featuredActivities as $activity)
                @php($activityBg = $activity->color ? $activity->color.'18' : 'rgba(16,185,129,0.12)')
                @php($activityColor = $activity->color ?? '#10b981')
                @if($activity->link_url)
                    <a href="{{ $activity->link_url }}" target="_blank" rel="noopener" class="kegiatan-card-lux reveal">
                @else
                    <div class="kegiatan-card-lux reveal">
                @endif
                    <div class="kegiatan-icon-lux" style="background: {{ $activityBg }}; color: {{ $activityColor }};">
                        @if($activity->logo_path)
                            <img src="{{ asset('storage/'.$activity->logo_path) }}" alt="Logo {{ $activity->title }}" style="width:36px;height:36px;object-fit:contain;border-radius:10px;">
                        @else
                            <i data-lucide="{{ $activity->icon }}" style="width:26px;height:26px;"></i>
                        @endif
                    </div>
                    <h3>{{ $activity->title }}</h3>
                    <p>{{ $activity->description }}</p>
                    @if($activity->link_url)
                        <span class="kegiatan-doc-link">
                            <span>Dokumentasi Lengkap</span>
                            <i data-lucide="arrow-up-right" style="width:14px;height:14px;"></i>
                        </span>
                    @else
                        <span class="kegiatan-doc-link text-body-secondary" style="opacity: 0.65; cursor: default;">
                            <span>Agenda Resmi GPA</span>
                            <i data-lucide="shield-check" style="width:14px;height:14px;"></i>
                        </span>
                    @endif
                @if($activity->link_url)
                    </a>
                @else
                    </div>
                @endif
            @empty
                <div class="text-center py-5 text-body-secondary col-12">Belum ada kegiatan unggulan aktif.</div>
            @endforelse
        </div>
    </section>

    <!-- DIVISI-DIVISI ORGANISASI -->
    <section class="section-shell" id="pilar" style="padding-top: 1rem;">
        <div class="section-header reveal">
            <span class="section-badge-center">
                <i data-lucide="shield" style="width:13px;height:13px;"></i>
                Struktur Divisi
            </span>
            <h2>Divisi Keahlian & Spesialisasi</h2>
            <p>Pilar pembinaan kompetensi kepecintaalaman bagi seluruh siswa anggota Generasi Pencinta Alam.</p>
        </div>

        <div class="pilar-grid">
            <div class="pilar-card-lux reveal">
                <div class="pilar-top-glow"></div>
                <div class="pilar-icon-frame icon-emerald">
                    <i data-lucide="graduation-cap" style="width:28px;height:28px;"></i>
                </div>
                <h3>Divisi Pendidikan & Diklat SAR</h3>
                <p>Mengelola DIKSAR, orientasi alam terbuka, navigasi darat kompas bidik, survival, dan manajemen pertolongan pertama (P3K).</p>
            </div>

            <div class="pilar-card-lux reveal">
                <div class="pilar-top-glow"></div>
                <div class="pilar-icon-frame icon-blue">
                    <i data-lucide="mountain" style="width:28px;height:28px;"></i>
                </div>
                <h3>Divisi Ekspedisi & Pendakian</h3>
                <p>Merancang manajemen perjalanan dan pendakian gunung hutan untuk melatih ketahanan fisik, kepemimpinan, dan etika pendaki.</p>
            </div>

            <div class="pilar-card-lux reveal">
                <div class="pilar-top-glow"></div>
                <div class="pilar-icon-frame icon-amber">
                    <i data-lucide="leaf" style="width:28px;height:28px;"></i>
                </div>
                <h3>Divisi Konservasi Lingkungan</h3>
                <p>Aksi nyata reboisasi pohon, pembersihan aliran sungai, kampanye zero-waste, dan edukasi pelestarian keanekaragaman hayati.</p>
            </div>

            <div class="pilar-card-lux reveal">
                <div class="pilar-top-glow"></div>
                <div class="pilar-icon-frame icon-purple">
                    <i data-lucide="anchor" style="width:28px;height:28px;"></i>
                </div>
                <h3>Divisi Rock Climbing / Panjat Tebing</h3>
                <p>Pelatihan teknik panjat tebing buatan maupun batuan alam, ascending, descending, vertical rescue, dan penguasaan simpul tali.</p>
            </div>

            <div class="pilar-card-lux reveal">
                <div class="pilar-top-glow"></div>
                <div class="pilar-icon-frame" style="background: rgba(6,182,212,0.12); color:#06b6d4;">
                    <i data-lucide="waves" style="width:28px;height:28px;"></i>
                </div>
                <h3>Divisi Arung Jeram (Rafting)</h3>
                <p>Keahlian membaca arus sungai berarus deras, teknik mendayung perahu karet, keselamatan air (water rescue), dan kerja sama tim.</p>
            </div>
        </div>
    </section>

    <!-- DOKUMENTASI & ARTIKEL KEGIATAN TERBARU -->
    <section class="section-shell" style="padding-top: 1rem;">
        <div class="section-header reveal">
            <span class="section-badge-center">
                <i data-lucide="camera" style="width:13px;height:13px;"></i>
                Warta & Publikasi
            </span>
            <h2>Dokumentasi & Ekspedisi Terbaru</h2>
            <p>Liputan eksklusif mengenai catatan perjalanan, berita kegiatan resmi, dan edukasi kepecintaalaman dari para anggota.</p>
        </div>

        <div class="articles-grid">
            @forelse($articles as $art)
                <a href="{{ route('public.article.show', \Illuminate\Support\Str::slug($art->title)) }}" class="article-card-lux reveal">
                    <div class="article-cover-lux">
                        <span class="article-tag">{{ $art->type === 'materi' ? 'Materi Edukasi' : 'Warta Ekspedisi' }}</span>
                        @if($art->attachment_path && in_array(strtolower(pathinfo($art->attachment_path, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                            <img src="{{ '/storage/' . ltrim($art->attachment_path, '/') }}" alt="{{ $art->title }}">
                        @else
                            <div style="height:100%;display:grid;place-items:center;color:rgba(255,255,255,.6);">
                                <i data-lucide="mountain" style="width:48px;height:48px;"></i>
                            </div>
                        @endif
                    </div>
                    <div class="article-body-lux">
                        <h3>{{ $art->title }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit(strip_tags($art->body), 110) ?: 'Catatan dokumentasi dan informasi kegiatan terbaru dari GPA SMK Canda Bhirawa Pare.' }}</p>
                        <div class="article-footer-lux">
                            <span>
                                <i data-lucide="calendar" style="width:13px;height:13px;display:inline;vertical-align:-2px;"></i>
                                {{ $art->created_at->translatedFormat('d M Y') }}
                            </span>
                            <span class="article-read-btn">
                                <span>Baca Selengkapnya</span>
                                <i data-lucide="arrow-right" style="width:13px;height:13px;"></i>
                            </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="text-center py-5 text-body-secondary col-12">
                    <i data-lucide="newspaper" style="width:36px;height:36px;opacity:0.3;margin-bottom:0.8rem;"></i>
                    <p class="fw-semibold">Belum ada warta kegiatan yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- INSTAGRAM SHOWCASE -->
    <section class="section-shell" style="padding-top: 1rem;">
        <div class="ig-showcase reveal">
            <div class="ig-content-box">
                <div class="ig-emblem">
                    <svg viewBox="0 0 24 24" width="36" height="36" stroke="#ffffff" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
                </div>
                <h2>Terhubung di Media Sosial</h2>
                <div class="ig-tag-handle">@gpa_smkcbpare</div>
                <p class="ig-bio-text">
                    Ikuti keseharian latihan fisik, perjalanan mendaki, agenda bakti sosial, dan keseruan persaudaraan kami melalui Instagram resmi.
                </p>

                <div class="ig-tags-container">
                    <span class="ig-tag-chip">#OneStepForOneEarth</span>
                    <span class="ig-tag-chip">#DIKSARGPA</span>
                    <span class="ig-tag-chip">#FunCamp</span>
                    <span class="ig-tag-chip">#RaftingKediri</span>
                    <span class="ig-tag-chip">#SMKCBPare</span>
                    <span class="ig-tag-chip">#PencintaAlam</span>
                </div>

                <a href="https://www.instagram.com/gpa_smkcbpare" target="_blank" rel="noopener" class="btn-ig-gradient">
                    <svg viewBox="0 0 24 24" width="20" height="20" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
                    <span>Ikuti @gpa_smkcbpare di Instagram</span>
                </a>
            </div>
        </div>
    </section>

    <!-- GRAND CTA BANNER -->
    <section class="section-shell" style="padding-top: 1rem; padding-bottom: 6rem;">
        <div class="cta-grand reveal">
            <div class="cta-grand-inner">
                <h2>Siap Bergabung dengan Keluarga GPA?</h2>
                <p>
                    Tempa fisik, asah mental kepemimpinan, dan ciptakan jejak petualangan berharga di alam Nusantara bersama ratusan rekan satu almamater.
                </p>

                <div class="cta-actions">
                    <a href="{{ route('public.candidates.create') }}" class="btn-luxury-primary">
                        <i data-lucide="user-plus" style="width:18px;height:18px;"></i>
                        <span>Daftar Calon Anggota Sekarang</span>
                    </a>
                    <a href="{{ route('public.check-nia') }}" class="btn-luxury-glass">
                        <i data-lucide="badge-check" style="width:18px;height:18px;"></i>
                        <span>Cek Status Keanggotaan</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    @include('public.partials.footer')

    <script>
        lucide.createIcons();

        // 1. Dynamic Cursor Spotlight (Desktop)
        const spotlight = document.getElementById('gpaSpotlight');
        if (window.matchMedia('(pointer: fine)').matches && spotlight) {
            window.addEventListener('mousemove', (e) => {
                spotlight.style.setProperty('--x', e.clientX + 'px');
                spotlight.style.setProperty('--y', e.clientY + 'px');
            }, { passive: true });
        }

        // 2. Reveal Observer with Smooth Stagger
        const revealObs = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    revealObs.unobserve(e.target);
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));

        // 3. Smooth Numeric Counter Animation
        function runCounters() {
            document.querySelectorAll('.stat-number[data-count]').forEach(el => {
                const target = parseInt(el.dataset.count);
                if (isNaN(target)) return;
                let current = 0;
                const duration = 1400; // ms
                const steps = 45;
                const increment = target / steps;
                const interval = duration / steps;

                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        current = target;
                        clearInterval(timer);
                    }
                    el.textContent = Math.floor(current).toLocaleString('id-ID');
                }, interval);
            });
        }

        const statsSection = document.querySelector('.stats-wrap');
        if (statsSection) {
            const statsObs = new IntersectionObserver((entries) => {
                entries.forEach(e => {
                    if (e.isIntersecting) {
                        runCounters();
                        statsObs.unobserve(e.target);
                    }
                });
            }, { threshold: 0.25 });
            statsObs.observe(statsSection);
        }
    </script>
</body>
</html>
