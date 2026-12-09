<style>
    /* =========================================================
       GPA CANONICAL LUXURY FOOTER
       ========================================================= */
    .pub-footer {
        background: #060c09;
        color: #94a3b8;
        padding: 4.5rem 1.5rem 2rem;
        position: relative;
        overflow: hidden;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
    }
    .pub-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 20%;
        width: 60%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(74, 222, 128, 0.4), transparent);
    }
    .pub-footer::after {
        content: '';
        position: absolute;
        top: -150px;
        right: 10%;
        width: 350px;
        height: 350px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(34, 197, 94, 0.06), transparent 70%);
        pointer-events: none;
    }

    .footer-inner {
        max-width: 1240px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: 2fr 1fr 1fr 1.2fr;
        gap: 3rem;
        position: relative;
        z-index: 2;
    }

    .footer-brand {
        display: flex;
        flex-direction: column;
    }
    .footer-brand-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 1.1rem;
    }
    .footer-brand-logo {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .footer-brand-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 10px;
    }
    .footer-brand h3 {
        color: #ffffff;
        font-size: 1.15rem;
        font-weight: 900;
        letter-spacing: -0.01em;
        margin: 0;
        line-height: 1.2;
    }
    .footer-brand-tagline {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        color: #4ade80;
    }
    .footer-brand p {
        font-size: 0.88rem;
        line-height: 1.7;
        color: #94a3b8;
        margin-bottom: 1rem;
    }
    .footer-location {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 0.82rem;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 1.2rem;
    }

    .footer-social-row {
        display: flex;
        gap: 10px;
        margin-top: auto;
    }
    .footer-social-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 14px;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: #cbd5e1;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .footer-social-pill:hover {
        background: rgba(34, 197, 94, 0.15);
        border-color: rgba(74, 222, 128, 0.3);
        color: #86efac;
        transform: translateY(-2px);
    }

    .footer-col h4 {
        color: #ffffff;
        font-size: 0.8rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.12em;
        margin-bottom: 1.1rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .footer-col h4::before {
        content: '';
        display: inline-block;
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #22c55e;
        box-shadow: 0 0 8px #22c55e;
    }
    .footer-col a {
        display: flex;
        width: 100%;
        align-items: center;
        gap: 6px;
        color: #94a3b8;
        text-decoration: none;
        font-size: 0.85rem;
        padding: 5px 0;
        transition: all 0.2s ease;
    }
    .footer-col a:hover {
        color: #4ade80;
        transform: translateX(4px);
    }

    .footer-bottom {
        max-width: 1240px;
        margin: 3.5rem auto 0;
        padding-top: 1.8rem;
        border-top: 1px solid rgba(255, 255, 255, 0.06);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        font-size: 0.8rem;
        color: #475569;
    }
    .footer-bottom-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(34, 197, 94, 0.08);
        border: 1px solid rgba(74, 222, 128, 0.15);
        padding: 4px 10px;
        border-radius: 999px;
        color: #4ade80;
        font-size: 0.72rem;
        font-weight: 700;
    }

    @media (max-width: 991px) {
        .footer-inner {
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }
        .footer-brand {
            grid-column: 1 / -1;
        }
    }
    @media (max-width: 576px) {
        .footer-inner {
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        .footer-bottom {
            flex-direction: column;
            text-align: center;
            justify-content: center;
        }
    }
</style>

<footer class="pub-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <div class="footer-brand-header">
                <span class="footer-brand-logo">
                    <img src="{{ $siteLogoUrl }}?v={{ $siteSettings->updated_at?->timestamp ?? time() }}" alt="Logo GPA">
                </span>
                <div>
                    <h3>{{ $siteSettings->site_name ?: 'GENERASI PENCINTA ALAM' }}</h3>
                    <span class="footer-brand-tagline">SMK Canda Bhirawa Pare</span>
                </div>
            </div>
            <p>Organisasi ekstrakurikuler kepanduan dan pelestarian alam yang mendidik generasi bermental tangguh, peduli lingkungan hidup, dan berintegritas tinggi sejak tahun 1994.</p>
            <div class="footer-location">
                <i data-lucide="map-pin" style="width:16px;height:16px;flex-shrink:0;color:#22c55e;"></i>
                <span>Jl. Mayjen Mas Isman Tulungrejo, Kec. Pare, Kab. Kediri, Jawa Timur</span>
            </div>
            <div class="footer-social-row">
                <a href="https://www.instagram.com/gpa_smkcbpare" target="_blank" rel="noopener" class="footer-social-pill">
                    <svg viewBox="0 0 24 24" width="14" height="14" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
                    <span>@gpa_smkcbpare</span>
                </a>
                <a href="{{ $siteSettings->tiktok_url ?: 'https://www.tiktok.com/@gpa_smkcbpare' }}" target="_blank" rel="noopener" class="footer-social-pill" aria-label="TikTok GPA" title="TikTok GPA">
                    <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor" aria-hidden="true"><path d="M16.6 5.8a4.8 4.8 0 0 1-2.8-2.3V3h-3.1v11.1a2.8 2.8 0 1 1-2-2.7v-3.2a6 6 0 1 0 5.1 5.9V8.3a8 8 0 0 0 4.7 1.5V6.7c-.7 0-1.4-.3-1.9-.9Z"/></svg>
                    <span>@gpa_smkcbpare</span>
                </a>
                <a href="https://smkcbpare.sch.id" target="_blank" rel="noopener" class="footer-social-pill">
                    <i data-lucide="globe" style="width:14px;height:14px;"></i>
                    <span>smkcbpare.sch.id</span>
                </a>
            </div>
        </div>

        <div class="footer-col">
            <h4>Navigasi</h4>
            <a href="{{ route('home') }}">
                <i data-lucide="chevron-right" style="width:12px;height:12px;"></i>
                <span>Beranda</span>
            </a>
            <a href="{{ route('public.check-nia') }}">
                <i data-lucide="chevron-right" style="width:12px;height:12px;"></i>
                <span>Verifikasi NIA</span>
            </a>
            <a href="{{ route('public.candidates.create') }}">
                <i data-lucide="chevron-right" style="width:12px;height:12px;"></i>
                <span>Pendaftaran Calon</span>
            </a>
            <a href="{{ route('public.articles') }}">
                <i data-lucide="chevron-right" style="width:12px;height:12px;"></i>
                <span>Dokumentasi Kegiatan</span>
            </a>
            <a href="{{ route('login') }}">
                <i data-lucide="chevron-right" style="width:12px;height:12px;"></i>
                <span>Portal Anggota</span>
            </a>
        </div>

        <div class="footer-col">
            <h4>Agenda Unggulan</h4>
            <a href="{{ route('public.articles') }}?q=DIKSAR">
                <i data-lucide="chevron-right" style="width:12px;height:12px;"></i>
                <span>DIKLAT SAR</span>
            </a>
            <a href="{{ route('public.articles') }}?q=DIKJIT">
                <i data-lucide="chevron-right" style="width:12px;height:12px;"></i>
                <span>DIKLAT LANJUTAN</span>
            </a>
            <a href="{{ route('public.articles') }}?q=Fun+Camp">
                <i data-lucide="chevron-right" style="width:12px;height:12px;"></i>
                <span>Fun Camp</span>
            </a>
            <a href="{{ route('public.articles') }}?q=Arung+Jeram">
                <i data-lucide="chevron-right" style="width:12px;height:12px;"></i>
                <span>Rafting</span>
            </a>
            <a href="{{ route('public.articles') }}?q=GMP">
                <i data-lucide="chevron-right" style="width:12px;height:12px;"></i>
                <span>Gebyar Merah Putih</span>
            </a>
        </div>

        <div class="footer-col">
            <h4>Hubungi Kami</h4>
            <a href="{{ $siteSettings->instagram_url ?: 'https://www.instagram.com/gpa_smkcbpare' }}" target="_blank" rel="noopener">
                <svg viewBox="0 0 24 24" width="13" height="13" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" style="display:inline-block;vertical-align:-2px;"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"></line></svg>
                <span>Instagram @gpa_smkcbpare</span>
            </a>
            @if($siteSettings->email)
                <a href="mailto:{{ $siteSettings->email }}">
                    <i data-lucide="mail" style="width:13px;height:13px;"></i>
                    <span>{{ $siteSettings->email }}</span>
                </a>
            @endif
            <a href="https://smkcbpare.sch.id" target="_blank" rel="noopener">
                <i data-lucide="globe" style="width:13px;height:13px;"></i>
                <span>Website SMK CB Pare</span>
            </a>
            @if($siteSettings->whatsappUrl())
                <a href="{{ $siteSettings->whatsappUrl() }}" target="_blank" rel="noopener">
                    <i data-lucide="message-circle" style="width:13px;height:13px;"></i>
                    <span>WhatsApp Pengurus</span>
                </a>
            @else
                <a href="{{ route('public.check-nia') }}">
                    <i data-lucide="mail" style="width:13px;height:13px;"></i>
                    <span>Pusat Layanan KTA</span>
                </a>
            @endif
            <div style="margin-top: 1rem;">
                <span class="footer-bottom-badge">
                    <i data-lucide="shield-check" style="width:12px;height:12px;"></i>
                    <span>One Step For One Earth</span>
                </span>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div>
            &copy; {{ date('Y') }} <strong>Generasi Pencinta Alam (GPA)</strong> SMK Canda Bhirawa Pare. Seluruh hak cipta dilindungi.
        </div>
        <div class="footer-bottom-badge">
            <span>v3.0 Ultra-Experience</span>
        </div>
    </div>
</footer>
