{{--
    Footer component — PSA style
    Include with: @include('components.footer')
--}}

@php
    $isAdmin     = auth('admin')->check();
    $currentUser = $isAdmin ? auth('admin')->user() : auth('employee')->user();
    $displayName = $currentUser->full_name ?? $currentUser->name ?? 'User';
@endphp

<style>
/* ─── PSA Footer ─────────────────────────────────────────────── */
.psa-footer {
    background: #0d2461;
    font-family: 'Source Sans 3', sans-serif;
    border-top: 2px solid rgba(245,197,24,0.18);
    margin-top: auto;
    position: relative; /* ← FIX: establishes stacking context */
    z-index: 1;         /* ← FIX: renders above fixed bg overlay */
}

/* ── Main grid: 3 columns on desktop ── */
.psa-footer-main {
    display: grid;
    grid-template-columns: 1.1fr 1fr 1fr;
    gap: 36px;
    padding: 36px 52px 28px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    align-items: start;
}

/* ── Brand column ── */
.psa-footer-brand {
    display: flex;
    flex-direction: column;
    gap: 16px;
}
.psa-footer-brand-top {
    display: flex;
    align-items: center;
    gap: 14px;
}
.psa-footer-seal {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    overflow: hidden;
    flex-shrink: 0;
    background: rgba(255,255,255,0.06);
    border: 1.5px solid rgba(255,255,255,0.18);
    display: flex;
    align-items: center;
    justify-content: center;
}
.psa-footer-seal img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 50%;
}
.psa-footer-brand-text .org-name {
    font-family: 'Libre Baskerville', serif;
    font-size: 13.5px;
    font-weight: 700;
    color: #ffffff;
    letter-spacing: 0.03em;
    line-height: 1.3;
}
.psa-footer-brand-text .org-branch {
    font-size: 12px;
    font-weight: 400;
    color: rgba(255,255,255,0.55);
    margin-top: 3px;
}

.psa-footer-connect-label {
    font-size: 10px;
    font-weight: 700;
    color: #f5c518;
    text-transform: uppercase;
    letter-spacing: 0.16em;
    margin-top: 2px;
}
.psa-footer-social {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 6px;
}
.psa-footer-social a {
    display: flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    color: rgba(255,255,255,0.70);
    font-size: 13px;
    transition: color 0.18s;
}
.psa-footer-social a:hover { color: #f5c518; }
.psa-footer-social-icon {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    transition: background 0.18s, border-color 0.18s;
}
.psa-footer-social a:hover .psa-footer-social-icon {
    background: rgba(245,197,24,0.12);
    border-color: rgba(245,197,24,0.30);
}

/* ── Column labels ── */
.psa-footer-col-label {
    font-size: 10px;
    font-weight: 700;
    color: #f5c518;
    text-transform: uppercase;
    letter-spacing: 0.16em;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    gap: 7px;
}
.psa-footer-col-label::after {
    content: '';
    flex: 1;
    height: 1px;
    background: rgba(245,197,24,0.20);
}

/* ── Contributor names — NO underlines/borders ── */
.psa-footer-person {
    font-size: 13px;
    color: rgba(255,255,255,0.72);
    padding: 4px 0;
    line-height: 1.5;
}

/* ── Developer names — NO underlines/borders ── */
.psa-footer-dev {
    font-size: 13px;
    font-weight: 700;
    color: rgba(255,255,255,0.88);
    padding: 4px 0;
    letter-spacing: 0.02em;
    line-height: 1.5;
}

/* ── Copyright bar ── */
.psa-footer-bottom {
    padding: 14px 52px;
    text-align: center;
    font-size: 12px;
    color: rgba(255,255,255,0.38);
    letter-spacing: 0.03em;
}

/* ─── Responsive ──────────────────────────────────────────────── */

/* Tablet (≤ 768px): 2-column grid, brand spans full width */
@media (max-width: 768px) {
    .psa-footer-main {
        grid-template-columns: 1fr 1fr;
        gap: 24px;
        padding: 28px 28px 20px;
    }
    .psa-footer-brand {
        grid-column: 1 / -1; /* full width on top */
    }
    .psa-footer-bottom { padding: 12px 28px; }
}

/* Mobile (≤ 480px): single column */
@media (max-width: 480px) {
    .psa-footer-main {
        grid-template-columns: 1fr;
        gap: 20px;
        padding: 24px 20px 16px;
    }
    .psa-footer-brand { grid-column: unset; }
    .psa-footer-bottom {
        padding: 12px 20px;
        font-size: 11px;
    }
    .psa-footer-seal  { width: 44px; height: 44px; }
    .psa-footer-brand-text .org-name { font-size: 12.5px; }
}
</style>

<footer class="psa-footer">
    <div class="psa-footer-main">

        {{-- ── Brand column ── --}}
        <div class="psa-footer-brand">
            <div class="psa-footer-brand-top">

                {{-- PSA Seal image --}}
                <div class="psa-footer-seal">
                    <img src="{{ asset('images/1.png') }}" alt="PSA Seal">
                </div>

                <div class="psa-footer-brand-text">
                    <div class="org-name">Philippine Statistics Authority</div>
                    <div class="org-branch">PSA Davao Del Sur</div>
                </div>
            </div>

            <div>
                <div class="psa-footer-connect-label">Connect With Us</div>
                <div class="psa-footer-social">
                    <a href="https://www.facebook.com/PSADavaoDeLSur" target="_blank" rel="noopener">
                        <div class="psa-footer-social-icon">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" style="color:rgba(255,255,255,0.75)">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                            </svg>
                        </div>
                        PSA Davao del Sur
                    </a>
                </div>
            </div>
        </div>

        {{-- ── Contribution column ── --}}
        <div>
            <div class="psa-footer-col-label">Contribution</div>
            <div class="psa-footer-person">Adeline G. Batucan</div>
            <div class="psa-footer-person">Charlene U. Cutillar</div>
            <div class="psa-footer-person">Lendon Prym R. Saavedra</div>
        </div>

        {{-- ── Developers column ── --}}
        <div>
            <div class="psa-footer-col-label">Developers</div>
            <div class="psa-footer-dev">Tresha Mekaella J. Senajonon</div>
            <div class="psa-footer-dev">Sam A. Miano</div>
            <div class="psa-footer-dev">Johamer K. Buissan</div>
        </div>

    </div>

    {{-- Copyright --}}
    <div class="psa-footer-bottom">
        &copy; {{ date('Y') }} Philippine Statistics Authority. All rights reserved.
    </div>
</footer>