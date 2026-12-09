<style>
    /* =========================================================
       GPA CANONICAL LUXURY NAVBAR
       ========================================================= */
    :root {
        --nav-h: 74px;
        --nav-bg: rgba(255, 255, 255, 0.85);
        --nav-border: rgba(16, 75, 48, 0.12);
        --nav-text: #1e293b;
        --nav-text-muted: #64748b;
        --nav-hover-bg: rgba(22, 101, 52, 0.08);
        --nav-active-bg: #166534;
        --nav-active-text: #ffffff;
        --nav-glow: rgba(34, 197, 94, 0.18);
    }
    [data-theme="dark"] {
        --nav-bg: rgba(6, 12, 9, 0.82);
        --nav-border: rgba(74, 222, 128, 0.14);
        --nav-text: #f1f5f9;
        --nav-text-muted: #94a3b8;
        --nav-hover-bg: rgba(74, 222, 128, 0.12);
        --nav-active-bg: #22c55e;
        --nav-active-text: #052e16;
        --nav-glow: rgba(74, 222, 128, 0.28);
    }

    .pub-navbar-wrap {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        z-index: 1050;
        padding: 12px 1.5rem;
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        pointer-events: none;
    }
    .pub-navbar-wrap.scrolled {
        padding: 8px 1.5rem;
    }

    .pub-navbar {
        max-width: 1240px;
        margin: 0 auto;
        height: var(--nav-h);
        background: var(--nav-bg);
        backdrop-filter: blur(20px) saturate(180%);
        -webkit-backdrop-filter: blur(20px) saturate(180%);
        border: 1px solid var(--nav-border);
        border-radius: 20px;
        box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.08), 0 0 0 1px rgba(255, 255, 255, 0.05) inset;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 1.25rem;
        transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        pointer-events: auto;
    }
    .pub-navbar-wrap.scrolled .pub-navbar {
        height: 64px;
        border-radius: 16px;
        box-shadow: 0 14px 40px -10px rgba(0, 0, 0, 0.18), 0 0 24px -6px var(--nav-glow);
    }

    /* BRAND */
    .pub-brand {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
        color: inherit;
        position: relative;
    }
    .pub-brand-logo-frame {
        width: 44px;
        height: 44px;
        border-radius: 13px;
        background: linear-gradient(135deg, rgba(34, 197, 94, 0.18), rgba(234, 88, 12, 0.12));
        border: 1px solid var(--nav-border);
        padding: 3px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.35s;
        box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
    }
    .pub-brand:hover .pub-brand-logo-frame {
        transform: scale(1.06) rotate(-2deg);
        box-shadow: 0 6px 20px var(--nav-glow);
    }
    .pub-brand-logo-frame img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 10px;
        display: block;
    }
    .pub-brand-text {
        display: flex;
        flex-direction: column;
    }
    .pub-brand-title {
        font-weight: 900;
        font-size: 1.05rem;
        letter-spacing: -0.02em;
        line-height: 1.15;
        background: linear-gradient(135deg, #15803d 0%, #166534 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        transition: all 0.25s;
    }
    [data-theme="dark"] .pub-brand-title {
        background: linear-gradient(135deg, #ffffff 30%, #86efac 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    .pub-brand-subtitle {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        color: var(--nav-text-muted);
    }

    /* NAV LINKS */
    .pub-nav-center {
        display: flex;
        align-items: center;
        gap: 4px;
        list-style: none;
        margin: 0;
        padding: 4px;
        background: rgba(0, 0, 0, 0.025);
        border: 1px solid rgba(0, 0, 0, 0.04);
        border-radius: 14px;
    }
    [data-theme="dark"] .pub-nav-center {
        background: rgba(255, 255, 255, 0.035);
        border-color: rgba(255, 255, 255, 0.05);
    }
    .pub-nav-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--nav-text-muted);
        text-decoration: none;
        border-radius: 10px;
        transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        white-space: nowrap;
        position: relative;
    }
    .pub-nav-item:hover {
        color: #16a34a;
        background: var(--nav-hover-bg);
    }
    [data-theme="dark"] .pub-nav-item:hover {
        color: #4ade80;
    }
    .pub-nav-item.active {
        color: var(--nav-active-text);
        background: var(--nav-active-bg);
        font-weight: 700;
        box-shadow: 0 4px 14px var(--nav-glow);
    }

    /* NAV ACTIONS */
    .pub-nav-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .theme-toggle-btn {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        border: 1px solid var(--nav-border);
        background: rgba(255, 255, 255, 0.4);
        color: var(--nav-text);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.25s;
    }
    [data-theme="dark"] .theme-toggle-btn {
        background: rgba(255, 255, 255, 0.05);
    }
    .theme-toggle-btn:hover {
        transform: scale(1.08) rotate(15deg);
        background: var(--nav-hover-bg);
        border-color: #22c55e;
    }

    /* CSS driven instant theme icon switching */
    #themeSunIcon, #themeMoonIcon {
        transition: transform 0.3s ease;
    }
    :root:not([data-theme="dark"]) #themeSunIcon,
    [data-theme="light"] #themeSunIcon {
        display: none !important;
    }
    :root:not([data-theme="dark"]) #themeMoonIcon,
    [data-theme="light"] #themeMoonIcon {
        display: block !important;
    }
    [data-theme="dark"] #themeMoonIcon {
        display: none !important;
    }
    [data-theme="dark"] #themeSunIcon {
        display: block !important;
        color: #fbbf24;
    }

    .pub-btn-login {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        background: linear-gradient(135deg, #ea580c 0%, #c2410c 100%);
        color: #ffffff !important;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        border-radius: 12px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        box-shadow: 0 4px 16px rgba(234, 88, 12, 0.28);
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        position: relative;
        overflow: hidden;
    }
    .pub-btn-login::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.25), transparent);
        transition: left 0.6s ease;
    }
    .pub-btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(234, 88, 12, 0.45);
        color: #ffffff !important;
    }
    .pub-btn-login:hover::after {
        left: 100%;
    }

    .pub-mobile-btn {
        display: none;
        width: 40px;
        height: 40px;
        border-radius: 11px;
        border: 1px solid var(--nav-border);
        background: transparent;
        color: var(--nav-text);
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    /* MOBILE DRAWER */
    .pub-mobile-drawer {
        display: none;
    }
    @media (max-width: 991px) {
        .pub-nav-center {
            display: none;
        }
        .pub-mobile-btn {
            display: inline-flex;
        }
        .pub-navbar-wrap {
            padding: 10px 0.75rem;
        }
        .pub-navbar {
            height: 68px;
            padding: 0 0.85rem;
        }
        .pub-brand {
            gap: 8px;
        }
        .pub-brand-logo-frame {
            width: 38px;
            height: 38px;
        }
        .pub-brand-title {
            font-size: 0.92rem;
            line-height: 1.1;
        }
        .pub-brand-subtitle {
            font-size: 0.58rem;
            line-height: 1;
            margin-top: 2px;
        }
        .pub-mobile-drawer {
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 76px;
            left: 1rem;
            right: 1rem;
            background: var(--nav-bg);
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            border: 1px solid var(--nav-border);
            border-radius: 20px;
            padding: 1.25rem;
            gap: 6px;
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.25);
            opacity: 0;
            transform: translateY(-16px) scale(0.97);
            pointer-events: none;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 1040;
        }
        .pub-mobile-drawer.open {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
        .pub-mobile-drawer .pub-nav-item {
            padding: 11px 16px;
            font-size: 0.92rem;
            border-radius: 12px;
            justify-content: flex-start;
        }
        .pub-mobile-drawer .pub-btn-login {
            margin-top: 8px;
            justify-content: center;
            padding: 12px;
        }
    }
</style>

<div class="pub-navbar-wrap" id="pubNavWrap">
    <nav class="pub-navbar" id="pubNavbar">
        <a href="{{ route('home') }}" class="pub-brand">
            <span class="pub-brand-logo-frame">
                <img src="{{ $siteLogoUrl }}?v={{ $siteSettings->updated_at?->timestamp ?? time() }}" alt="Logo GPA">
            </span>
            <div class="pub-brand-text">
                <span class="pub-brand-title">GPA SMK CB PARE</span>
                <span class="pub-brand-subtitle">One Step For One Earth</span>
            </div>
        </a>

        <!-- DESKTOP CENTER NAVIGATION -->
        <ul class="pub-nav-center">
            <li>
                <a href="{{ route('home') }}" class="pub-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                    <i data-lucide="compass" style="width:15px;height:15px;"></i>
                    <span>Beranda</span>
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}#pilar" class="pub-nav-item">
                    <i data-lucide="shield-check" style="width:15px;height:15px;"></i>
                    <span>Divisi</span>
                </a>
            </li>
            <li>
                <a href="{{ route('public.check-nia') }}" class="pub-nav-item {{ request()->routeIs('public.check-nia') ? 'active' : '' }}">
                    <i data-lucide="badge-check" style="width:15px;height:15px;"></i>
                    <span>Cek NIA</span>
                </a>
            </li>
            <li>
                <a href="{{ route('public.candidates.create') }}" class="pub-nav-item {{ request()->routeIs('public.candidates.*') ? 'active' : '' }}">
                    <i data-lucide="user-plus" style="width:15px;height:15px;"></i>
                    <span>Daftar Calon</span>
                </a>
            </li>
            <li>
                <a href="{{ route('public.articles') }}" class="pub-nav-item {{ request()->routeIs('public.articles') || request()->routeIs('public.article.show') ? 'active' : '' }}">
                    <i data-lucide="newspaper" style="width:15px;height:15px;"></i>
                    <span>Kegiatan</span>
                </a>
            </li>
            <li>
                <a href="https://www.instagram.com/gpa_smkcbpare" target="_blank" rel="noopener" class="pub-nav-item">
                    <svg viewBox="0 0 24 24" width="15" height="15" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 1 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
                    <span>Instagram</span>
                </a>
            </li>
            <li>
                <a href="{{ $siteSettings->tiktok_url ?: 'https://www.tiktok.com/@gpa_smkcbpare' }}" target="_blank" rel="noopener" class="pub-nav-item" aria-label="TikTok GPA" title="TikTok GPA">
                    <svg viewBox="0 0 24 24" width="15" height="15" fill="currentColor" aria-hidden="true"><path d="M16.6 5.8a4.8 4.8 0 0 1-2.8-2.3V3h-3.1v11.1a2.8 2.8 0 1 1-2-2.7v-3.2a6 6 0 1 0 5.1 5.9V8.3a8 8 0 0 0 4.7 1.5V6.7c-.7 0-1.4-.3-1.9-.9Z"/></svg>
                </a>
            </li>
        </ul>

        <!-- RIGHT ACTIONS -->
        <div class="pub-nav-actions">
            <!-- THEME TOGGLE -->
            <button class="theme-toggle-btn" id="gpaThemeToggle" title="Ganti Tema (Terang/Gelap)" aria-label="Ganti Tema">
                <i data-lucide="sun" id="themeSunIcon" style="width:18px;height:18px;display:none;"></i>
                <i data-lucide="moon" id="themeMoonIcon" style="width:18px;height:18px;display:none;"></i>
            </button>

            <!-- AUTH CTA -->
            @auth
                @if(auth()->user()->isAnggota())
                    <a href="{{ route('member.dashboard') }}" class="pub-btn-login" style="background: linear-gradient(135deg, #16a34a, #15803d);">
                        <i data-lucide="user-check" style="width:15px;height:15px;"></i>
                        <span>Portal Anggota</span>
                    </a>
                @elseif(auth()->user()->isCalon())
                    <a href="{{ route('candidate.dashboard') }}" class="pub-btn-login" style="background: linear-gradient(135deg, #0284c7, #0369a1);">
                        <i data-lucide="user-circle" style="width:15px;height:15px;"></i>
                        <span>Portal Calon</span>
                    </a>
                @else
                    <a href="{{ route('manage.dashboard') }}" class="pub-btn-login" style="background: linear-gradient(135deg, #15803d, #0f5132);">
                        <i data-lucide="layout-dashboard" style="width:15px;height:15px;"></i>
                        <span>Panel Pengurus</span>
                    </a>
                @endif
            @else
                <a href="{{ route('login') }}" class="pub-btn-login">
                    <i data-lucide="log-in" style="width:15px;height:15px;"></i>
                    <span>Login</span>
                </a>
            @endauth

            <!-- MOBILE TOGGLE BUTTON -->
            <button class="pub-mobile-btn" id="mobileMenuToggle" aria-label="Buka Menu Navigasi">
                <i data-lucide="menu" id="menuOpenIcon" style="width:20px;height:20px;"></i>
                <i data-lucide="x" id="menuCloseIcon" style="width:20px;height:20px;display:none;"></i>
            </button>
        </div>
    </nav>
</div>

<!-- MOBILE DRAWER -->
<div class="pub-mobile-drawer" id="pubMobileDrawer">
    <a href="{{ route('home') }}" class="pub-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
        <i data-lucide="compass" style="width:16px;height:16px;"></i>
        <span>Beranda</span>
    </a>
    <a href="{{ route('home') }}#pilar" class="pub-nav-item">
        <i data-lucide="shield-check" style="width:16px;height:16px;"></i>
        <span>Divisi Organisasi</span>
    </a>
    <a href="{{ route('public.check-nia') }}" class="pub-nav-item {{ request()->routeIs('public.check-nia') ? 'active' : '' }}">
        <i data-lucide="badge-check" style="width:16px;height:16px;"></i>
        <span>Cek Status NIA</span>
    </a>
    <a href="{{ route('public.candidates.create') }}" class="pub-nav-item {{ request()->routeIs('public.candidates.*') ? 'active' : '' }}">
        <i data-lucide="user-plus" style="width:16px;height:16px;"></i>
        <span>Pendaftaran Calon Anggota</span>
    </a>
    <a href="{{ route('public.articles') }}" class="pub-nav-item {{ request()->routeIs('public.articles') || request()->routeIs('public.article.show') ? 'active' : '' }}">
        <i data-lucide="newspaper" style="width:16px;height:16px;"></i>
        <span>Dokumentasi & Berita</span>
    </a>
    <a href="https://www.instagram.com/gpa_smkcbpare" target="_blank" rel="noopener" class="pub-nav-item">
        <svg viewBox="0 0 24 24" width="16" height="16" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
        <span>Official Instagram</span>
    </a>

    @auth
        @if(auth()->user()->isAnggota())
            <a href="{{ route('member.dashboard') }}" class="pub-btn-login" style="background: linear-gradient(135deg, #16a34a, #15803d);">
                <i data-lucide="user-check" style="width:16px;height:16px;"></i>
                <span>Masuk Portal Anggota</span>
            </a>
        @elseif(auth()->user()->isCalon())
            <a href="{{ route('candidate.dashboard') }}" class="pub-btn-login" style="background: linear-gradient(135deg, #0284c7, #0369a1);">
                <i data-lucide="user-circle" style="width:16px;height:16px;"></i>
                <span>Masuk Portal Calon</span>
            </a>
        @else
            <a href="{{ route('manage.dashboard') }}" class="pub-btn-login" style="background: linear-gradient(135deg, #15803d, #0f5132);">
                <i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i>
                <span>Masuk Panel Pengurus</span>
            </a>
        @endif
    @else
        <a href="{{ route('login') }}" class="pub-btn-login">
            <i data-lucide="log-in" style="width:16px;height:16px;"></i>
            <span>Login Anggota / Pengurus</span>
        </a>
    @endauth
</div>

<script>
    (function(){
        // Navbar scroll effect
        const wrap = document.getElementById('pubNavWrap');
        window.addEventListener('scroll', () => {
            if (wrap) wrap.classList.toggle('scrolled', window.scrollY > 30);
        }, { passive: true });

        // Mobile drawer toggle
        const toggleBtn = document.getElementById('mobileMenuToggle');
        const drawer = document.getElementById('pubMobileDrawer');
        const openIcon = document.getElementById('menuOpenIcon');
        const closeIcon = document.getElementById('menuCloseIcon');

        if (toggleBtn && drawer) {
            function closeDrawer() {
                if (drawer.classList.contains('open')) {
                    drawer.classList.remove('open');
                    if (openIcon) openIcon.style.display = 'block';
                    if (closeIcon) closeIcon.style.display = 'none';
                }
            }

            toggleBtn.addEventListener('click', (e) => {
                e.stopPropagation();
                const isOpen = drawer.classList.toggle('open');
                if (openIcon) openIcon.style.display = isOpen ? 'none' : 'block';
                if (closeIcon) closeIcon.style.display = isOpen ? 'block' : 'none';
            });

            // Tutup drawer saat link di dalamnya diklik (termasuk anchor link #pilar)
            drawer.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    closeDrawer();
                });
            });

            document.addEventListener('click', (e) => {
                if (drawer.classList.contains('open') && !drawer.contains(e.target) && !toggleBtn.contains(e.target)) {
                    closeDrawer();
                }
            });
        }

        // Theme toggle logic
        const themeBtn = document.getElementById('gpaThemeToggle');
        const sunIcon = document.getElementById('themeSunIcon');
        const moonIcon = document.getElementById('themeMoonIcon');

        function updateThemeIcons(theme) {
            if (sunIcon && moonIcon) {
                if (theme === 'dark') {
                    sunIcon.style.display = 'block';
                    moonIcon.style.display = 'none';
                } else {
                    sunIcon.style.display = 'none';
                    moonIcon.style.display = 'block';
                }
            }
        }

        const currentTheme = document.documentElement.getAttribute('data-theme') || 'light';
        updateThemeIcons(currentTheme);

        if (themeBtn) {
            themeBtn.addEventListener('click', () => {
                const now = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', now);
                localStorage.setItem('gpa-theme', now);
                updateThemeIcons(now);
            });
        }
    })();
</script>
