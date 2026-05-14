{{-- 
  PROFILE PAGE — Glassmorphism Edition
  Background: matches login page (bg.jpg + dark navy overlay + glow orbs)
  All cards: glassmorphism with high readability
  Header/footer/sidebar: NOT hidden (page content sits inside @section('content'))
--}}

@extends('layouts.app')

@php use Illuminate\Support\Facades\Auth; @endphp

@section('title', 'Profile')

@section('content')

@php
    $isAdmin = Auth::guard('admin')->check();
    $user    = $isAdmin ? $admin : $employee;
    $role    = $isAdmin ? 'admin' : 'employee';

    $updateRoute = $isAdmin ? 'admin.profile.update' : 'employee.profile.update';

    $nameParts   = explode(' ', trim($user->full_name ?? 'U'));
    $initials    = strtoupper(substr($nameParts[0], 0, 1))
                 . (isset($nameParts[1]) ? strtoupper(substr($nameParts[1], 0, 1)) : '');
    $displayName = $user->full_name ?? '—';
@endphp

<style>
/* ══════════════════════════════════════════════
   LOCAL FONT DECLARATIONS
══════════════════════════════════════════════ */
@font-face {
    font-family: 'TrajanPro';
    src: url('{{ asset("fonts/TrajanPro-Regular.ttf") }}') format('truetype');
    font-weight: 400; font-style: normal; font-display: swap;
}
@font-face {
    font-family: 'TrajanPro';
    src: url('{{ asset("fonts/TrajanPro-Bold.otf") }}') format('opentype');
    font-weight: 700; font-style: normal; font-display: swap;
}
@font-face {
    font-family: 'HelveticaNow';
    src: url('{{ asset("fonts/helvetica-light-587ebe5a59211.ttf") }}') format('truetype');
    font-weight: 300; font-style: normal; font-display: swap;
}
@font-face {
    font-family: 'HelveticaNow';
    src: url('{{ asset("fonts/Helvetica-Oblique.ttf") }}') format('truetype');
    font-weight: 400; font-style: normal; font-display: swap;
}
@font-face {
    font-family: 'HelveticaNow';
    src: url('{{ asset("fonts/Helvetica-Bold.ttf") }}') format('truetype');
    font-weight: 700; font-style: normal; font-display: swap;
}
@font-face {
    font-family: 'HelveticaRounded';
    src: url('{{ asset("fonts/helvetica-rounded-bold-5871d05ead8de.otf") }}') format('opentype');
    font-weight: 700; font-style: normal; font-display: swap;
}

/* ══════════════════════════════════════════════
   CSS VARIABLES
══════════════════════════════════════════════ */
:root {
    --navy:          #0d2461;
    --navy-deep:     #091a4a;
    --navy-mid:      #163080;
    --gold:          #f5c518;
    --gold-dark:     #d4a017;
    --gold-glow:     rgba(245,197,24,0.35);

    /* Glass surface — exact User Management values */
    --glass-bg:      rgba(255,255,255,0.10);
    --glass-bg-mid:  rgba(255,255,255,0.10);
    --glass-bg-high: rgba(255,255,255,0.16);
    --glass-border:  rgba(255,255,255,0.20);
    --glass-border-gold: rgba(245,197,24,0.35);
    --glass-shadow:  0 4px 20px rgba(0,0,0,0.25), inset 0 1px 0 rgba(255,255,255,0.12);
    --glass-blur:    blur(20px) saturate(150%);

    /* Text on glass */
    --txt-primary:   #ffffff;
    --txt-secondary: rgba(255,255,255,0.65);
    --txt-muted:     rgba(255,255,255,0.40);
    --txt-gold:      #f5c518;
}

/* ══════════════════════════════════════════════
   FIX: Footer visibility above fixed background
══════════════════════════════════════════════ */
.psa-footer      { position: relative; z-index: 2; }
.psa-footer-main { position: relative; z-index: 2; }

/*
 * The profile page uses a fixed full-screen background so the
 * app-content padding and margin-top from app.blade.php would
 * double-wrap the grid. We remove them here for this page only.
 */
main.app-content {
    padding: 0 !important;
    margin-top: 0 !important;
    padding-top: var(--header-h, 64px) !important;
}

/* ══════════════════════════════════════════════
   PAGE BACKGROUND — matches login page exactly
══════════════════════════════════════════════ */
.pp-page-bg {
    position: fixed;
    inset: 0;
    z-index: 0;
    background: url("{{ asset('images/bg.jpg') }}") center / cover no-repeat;
    pointer-events: none;
}
.pp-page-bg::before {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(
        135deg,
        rgba(4,12,40,0.93) 0%,
        rgba(7,20,60,0.91) 50%,
        rgba(10,28,80,0.89) 100%
    );
}
.pp-glow-1 {
    position: absolute;
    width: 700px; height: 700px; border-radius: 50%;
    background: radial-gradient(circle, rgba(245,197,24,0.10) 0%, transparent 68%);
    top: -150px; left: -150px;
    animation: ppDrift1 14s ease-in-out infinite alternate;
}
.pp-glow-2 {
    position: absolute;
    width: 600px; height: 600px; border-radius: 50%;
    background: radial-gradient(circle, rgba(99,140,220,0.09) 0%, transparent 65%);
    bottom: -100px; right: -100px;
    animation: ppDrift2 18s ease-in-out infinite alternate;
}
.pp-glow-3 {
    position: absolute;
    width: 400px; height: 400px; border-radius: 50%;
    background: radial-gradient(circle, rgba(245,197,24,0.07) 0%, transparent 65%);
    top: 55%; left: 50%;
    transform: translate(-50%, -50%);
    animation: ppDrift1 22s ease-in-out infinite alternate-reverse;
}
@keyframes ppDrift1 {
    from { transform: translate(0,0) scale(1); }
    to   { transform: translate(40px,30px) scale(1.1); }
}
@keyframes ppDrift2 {
    from { transform: translate(0,0) scale(1); }
    to   { transform: translate(-30px,-20px) scale(1.08); }
}

/* ══════════════════════════════════════════════
   CONTENT WRAPPER — sits above fixed bg
══════════════════════════════════════════════ */
.pp-content-wrap {
    position: relative;
    z-index: 1;
    flex: 1;
}

/* ══════════════════════════════════════════════
   BASE
══════════════════════════════════════════════ */
.pp * { box-sizing: border-box; margin: 0; padding: 0; }

/* ══════════════════════════════════════════════
   OUTER WRAPPER
══════════════════════════════════════════════ */
.pp {
    font-family: 'HelveticaNow', 'Helvetica Neue', Helvetica, Arial, sans-serif;
    font-weight: 400;
    -webkit-font-smoothing: antialiased;
    display: grid;
    grid-template-columns: 280px 1fr 230px;
    gap: 16px;
    padding: 20px 96px;
    width: 100%;
    box-sizing: border-box;
    color: var(--txt-primary);
}

/* ══════════════════════════════════════════════
   GLASS MIXIN (used everywhere)
══════════════════════════════════════════════ */
.glass {
    background: var(--glass-bg);
    backdrop-filter: var(--glass-blur);
    -webkit-backdrop-filter: var(--glass-blur);
    border: 1px solid var(--glass-border);
    box-shadow: var(--glass-shadow);
}

/* ══════════════════════════════════════════════
   LEFT COLUMN
══════════════════════════════════════════════ */
.pp-left {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.pp-card {
    border-radius: 14px;
    overflow: hidden;
    flex: 1;
    display: flex;
    flex-direction: column;
    background: var(--glass-bg);
    backdrop-filter: var(--glass-blur);
    -webkit-backdrop-filter: var(--glass-blur);
    border: 1px solid var(--glass-border);
    box-shadow: var(--glass-shadow);
    transition: all 0.18s cubic-bezier(0.4,0,0.2,1);
}
.pp-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 32px rgba(0,0,0,0.35);
    border-color: rgba(255,255,255,0.28);
}

/* Shiny top edge */
.pp-card::before {
    content: '';
    position: absolute;
    top: 0; left: 10%; right: 10%; height: 1px;
    background: linear-gradient(to right, transparent, rgba(255,255,255,0.4), transparent);
    border-radius: 50%;
    z-index: 2;
    pointer-events: none;
}

.pp-cover {
    height: 88px;
    background: linear-gradient(135deg, rgba(13,36,97,0.8) 0%, rgba(22,48,128,0.7) 50%, rgba(55,48,163,0.7) 100%);
    position: relative;
    overflow: hidden;
}
.pp-cover::after {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(to bottom, transparent 50%, rgba(0,0,0,0.25));
}
.pp-cover-pattern {
    position: absolute; inset: 0; opacity: 0.15;
    background-image:
        radial-gradient(circle at 15% 50%, rgba(245,197,24,0.8) 1.5px, transparent 1.5px),
        radial-gradient(circle at 85% 25%, #fff 1px, transparent 1px),
        radial-gradient(circle at 50% 80%, rgba(165,180,252,0.8) 1px, transparent 1px);
    background-size: 28px 28px, 20px 20px, 36px 36px;
}
/* Gold accent bar at top of cover */
.pp-cover-gold-bar {
    position: absolute; top: 0; left: 0; right: 0; height: 3px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    opacity: 0.8;
}

.pp-avatar-row {
    padding: 0 18px 12px;
    margin-top: -40px;
    position: relative;
    z-index: 2;
}

.pp-avatar-ring {
    padding: 3px;
    background: linear-gradient(135deg, var(--gold), rgba(245,197,24,0.5), #38bdf8);
    border-radius: 50%;
    box-shadow: 0 6px 24px rgba(0,0,0,0.5), 0 0 0 3px rgba(255,255,255,0.12);
    position: relative;
    display: inline-block;
    margin-bottom: 14px;
    cursor: pointer;
}

/* Camera overlay on hover */
.pp-avatar-ring::after {
    content: '';
    position: absolute; inset: 3px;
    border-radius: 50%;
    background: rgba(0,0,0,0.55);
    opacity: 0;
    transition: opacity .18s ease;
    z-index: 3;
}
.pp-avatar-ring:hover::after { opacity: 1; }
.pp-avatar-ring:hover .pp-avatar-cam { opacity: 1; }

.pp-avatar-cam {
    position: absolute; inset: 3px;
    border-radius: 50%;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center; gap: 3px;
    opacity: 0; transition: opacity .18s ease;
    z-index: 4; pointer-events: none;
    color: #fff;
}
.pp-avatar-cam svg { display: block; }
.pp-avatar-cam-label {
    font-size: 9px; font-weight: 700; letter-spacing: 0.5px;
    text-transform: uppercase; color: rgba(255,255,255,0.90);
    line-height: 1;
}

/* ── Avatar Upload Modal ── */
#pp-avatar-modal {
    display: none; position: fixed; inset: 0;
    background: rgba(4,12,40,0.75);
    backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
    z-index: 10300; align-items: center; justify-content: center; padding: 20px;
}
#pp-avatar-modal.active { display: flex; }
.pp-avatar-box {
    background: rgba(9,26,74,0.96);
    backdrop-filter: blur(28px);
    border: 1px solid rgba(255,255,255,0.18);
    border-radius: 14px; width: 100%; max-width: 420px;
    box-shadow: 0 32px 80px rgba(0,0,0,0.6);
    display: flex; flex-direction: column; overflow: hidden;
    animation: ppUpIn .26s cubic-bezier(.34,1.2,.64,1) both;
}
.pp-avatar-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 16px 20px 14px;
    border-bottom: 1px solid rgba(255,255,255,0.10);
}
.pp-avatar-head-title {
    font-family: 'TrajanPro', Georgia, serif;
    font-size: 13px; font-weight: 700;
    color: var(--txt-primary); letter-spacing: 0.5px;
}
.pp-avatar-head-close {
    width: 28px; height: 28px; border-radius: 7px;
    border: 1px solid rgba(255,255,255,0.15);
    background: rgba(255,255,255,0.07);
    color: var(--txt-secondary); cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all .13s;
}
.pp-avatar-head-close:hover { background: rgba(239,68,68,0.2); color: #fca5a5; }
.pp-avatar-body { padding: 20px; display: flex; flex-direction: column; gap: 14px; }

/* Preview circle */
.pp-avatar-preview-wrap {
    display: flex; justify-content: center;
}
.pp-avatar-preview {
    width: 100px; height: 100px; border-radius: 50%;
    border: 3px solid rgba(255,255,255,0.2);
    object-fit: cover; display: block;
    background: linear-gradient(135deg, var(--navy), var(--navy-mid));
    overflow: hidden; position: relative;
}
.pp-avatar-preview-initials {
    width: 100%; height: 100%;
    display: flex; align-items: center; justify-content: center;
    font-size: 32px; font-weight: 700; color: #fff;
}
.pp-avatar-preview img {
    width: 100%; height: 100%; object-fit: cover; display: block;
}

/* Drop zone */
.pp-avatar-drop {
    border: 2px dashed rgba(255,255,255,0.2); border-radius: 12px;
    padding: 24px 16px; display: flex; flex-direction: column;
    align-items: center; justify-content: center; gap: 6px;
    cursor: pointer; transition: border-color .18s, background .18s;
    background: rgba(255,255,255,0.04); text-align: center; position: relative;
}
.pp-avatar-drop:hover, .pp-avatar-drop.dragover {
    border-color: var(--gold); background: rgba(245,197,24,0.06);
}
.pp-avatar-drop input[type=file] {
    position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
}
.pp-avatar-drop-icon {
    width: 40px; height: 40px; background: rgba(245,197,24,0.12);
    border: 1px solid rgba(245,197,24,0.25); border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
}
.pp-avatar-drop-icon svg { color: var(--gold); }
.pp-avatar-drop-title { font-size: 13px; font-weight: 700; color: var(--txt-primary); }
.pp-avatar-drop-hint  { font-size: 11px; color: var(--txt-muted); font-style: italic; }

/* Validation */
.pp-avatar-validate { display: none; align-items: center; gap: 7px; padding: 9px 12px; border-radius: 9px; font-size: 12px; font-weight: 600; }
.pp-avatar-validate.show { display: flex; }
.pp-avatar-validate.ok  { background: rgba(16,185,129,0.12); color: #34d399; border: 1px solid rgba(16,185,129,0.25); }
.pp-avatar-validate.err { background: rgba(239,68,68,0.10); color: #fca5a5; border: 1px solid rgba(239,68,68,0.22); }

/* Progress */
.pp-avatar-progress { display: none; flex-direction: column; gap: 5px; }
.pp-avatar-progress.show { display: flex; }
.pp-avatar-progress-bar  { height: 5px; background: rgba(255,255,255,0.10); border-radius: 99px; overflow: hidden; }
.pp-avatar-progress-fill { height: 100%; background: linear-gradient(90deg, var(--gold), #fde68a); border-radius: 99px; width: 0%; transition: width .3s ease; }
.pp-avatar-progress-pct  { font-size: 11px; color: var(--txt-muted); text-align: right; }

.pp-avatar-foot {
    display: flex; align-items: center; justify-content: flex-end; gap: 10px;
    padding: 12px 20px 16px;
    border-top: 1px solid rgba(255,255,255,0.10);
}
.pp-avatar-cancel {
    padding: 7px 16px; border-radius: 6px;
    border: 1px solid rgba(255,255,255,0.16); background: rgba(255,255,255,0.07);
    color: var(--txt-secondary); font-size: 13px; font-weight: 600; cursor: pointer;
    transition: all .15s;
}
.pp-avatar-cancel:hover { background: rgba(255,255,255,0.12); color: #fff; }
.pp-avatar-submit {
    padding: 7px 20px; border-radius: 6px; border: none;
    background: var(--gold); color: var(--navy-deep);
    font-size: 13px; font-weight: 700; cursor: pointer;
    box-shadow: 0 2px 10px rgba(245,197,24,0.28);
    transition: all .15s; display: inline-flex; align-items: center; gap: 6px;
}
.pp-avatar-submit:disabled { opacity: 0.40; cursor: not-allowed; }
.pp-avatar-submit:not(:disabled):hover { background: #fde68a; transform: translateY(-1px); }

.pp-avatar-ring img,
.pp-avatar-initials {
    width: 82px; height: 82px;
    border-radius: 50%;
    display: block;
    object-fit: cover;
}

.pp-avatar-initials {
    background: linear-gradient(135deg, var(--navy), var(--navy-mid));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: 1px;
    color: #fff;
}

.pp-status-dot {
    position: absolute;
    bottom: 5px; right: 5px;
    width: 15px; height: 15px;
    background: #10b981;
    border-radius: 50%;
    border: 2.5px solid rgba(255,255,255,0.2);
    box-shadow: 0 0 0 3px rgba(16,185,129,0.3);
    animation: ppPulse 2.5s ease-in-out infinite;
}
@keyframes ppPulse {
    0%, 100% { box-shadow: 0 0 0 3px rgba(16,185,129,0.3); }
    50%       { box-shadow: 0 0 0 6px rgba(16,185,129,0.1); }
}

.pp-avatar-meta { display: flex; flex-direction: column; gap: 5px; }

.pp-name {
    font-family: 'TrajanPro', Georgia, serif;
    font-size: 16px; font-weight: 700;
    color: var(--txt-primary);
    line-height: 1.4; letter-spacing: 0.6px;
    text-shadow: 0 2px 8px rgba(0,0,0,0.5);
}

.pp-badge {
    display: inline-flex; align-items: center; align-self: flex-start;
    gap: 5px; font-size: 10px; font-weight: 700;
    letter-spacing: 1px; text-transform: uppercase;
    padding: 4px 12px; border-radius: 20px; margin: 2px 0;
    font-family: 'HelveticaRounded', 'Helvetica Neue', Helvetica, Arial, sans-serif;
    line-height: 1; backdrop-filter: blur(8px);
}
.pp-badge svg { display: block; flex-shrink: 0; }

.pp-position {
    font-size: 12px; font-style: italic;
    color: var(--txt-secondary);
    line-height: 1.5; letter-spacing: 0.2px;
}

/* ── Quick-contact strip ── */
.pp-contact-strip {
    display: flex; flex-direction: column; gap: 0px;
    margin-top: 10px; padding-top: 10px;
    border-top: 1px solid rgba(255,255,255,0.12);
}
.pp-contact-item {
    display: flex; align-items: center; gap: 9px;
    min-width: 0; padding: 3px 0;
}
.pp-contact-icon {
    width: 28px; height: 28px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    background: rgba(245,197,24,0.12);
    border: 1px solid rgba(245,197,24,0.2);
}
.pp-contact-icon svg { display: block; color: var(--gold); }
.pp-contact-body {
    flex: 1; min-width: 0;
    display: flex; align-items: center; justify-content: space-between; gap: 6px;
}
.pp-contact-text {
    font-size: 12px; font-weight: 500;
    color: var(--txt-secondary);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    flex: 1; min-width: 0;
}
.pp-contact-text a { color: #93c5fd; text-decoration: none; }
.pp-contact-text a:hover { color: #bfdbfe; text-decoration: underline; }
.pp-pw-masked {
    font-size: 14px; letter-spacing: 2px;
    color: rgba(255,255,255,0.35); line-height: 1; vertical-align: middle;
}
.pp-pw-revealed { font-size: 12px; color: var(--txt-primary); }
.pp-contact-toggle {
    flex-shrink: 0; display: inline-flex; align-items: center; gap: 3px;
    padding: 3px 8px 3px 6px; border-radius: 6px;
    border: 1px solid rgba(255,255,255,0.18);
    background: rgba(255,255,255,0.08);
    color: var(--txt-secondary);
    font-size: 10px; font-weight: 600; cursor: pointer;
    transition: all .15s; white-space: nowrap; line-height: 1;
}
.pp-contact-toggle svg { display: block; flex-shrink: 0; width: 10px; height: 10px; }
.pp-contact-toggle:hover {
    background: rgba(245,197,24,0.15);
    border-color: rgba(245,197,24,0.35);
    color: var(--gold);
}
.pp-contact-toggle.hiding {
    background: rgba(16,185,129,0.15);
    border-color: rgba(16,185,129,0.3);
    color: #34d399;
}

.pp-card-body { padding: 4px 18px 20px; flex: 1; display: flex; flex-direction: column; }

.pp-divider {
    border: none;
    border-top: 1px solid rgba(255,255,255,0.10);
    margin: 14px 0;
}

/* Section head — User Management style (muted, icon + label + bottom border) */
.pp-section-head {
    font-size: 10px; font-weight: 700;
    letter-spacing: 0.6px; text-transform: uppercase;
    color: var(--txt-secondary); margin-bottom: 12px;
    padding-bottom: 8px;
    border-bottom: 1px solid rgba(255,255,255,0.10);
    display: flex; align-items: center; gap: 7px;
}

.pp-fields-2col { display: grid; grid-template-columns: 1fr 1fr; gap: 12px 16px; }
.pp-field-item { min-width: 0; }

.pp-field-lbl {
    font-size: 10px; font-weight: 700;
    letter-spacing: 0.7px; text-transform: uppercase;
    color: var(--txt-muted); margin-bottom: 3px;
}

/* Field value — User Management boxed style */
.pp-field-val {
    font-size: 13px; font-weight: 400;
    color: var(--txt-secondary);
    overflow: hidden; text-overflow: ellipsis; white-space: nowrap;
    max-width: 100%; line-height: 1.5;
    padding: 6px 9px;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 7px;
}
.pp-field-val.wrap   { white-space: normal; }
.pp-field-val.active { color: #34d399; font-weight: 700; }
.pp-field-val a      { color: #93c5fd; text-decoration: none; }

.pp-btns { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 16px; }

/* Buttons — User Management flat style */
.pp-btn {
    flex: 1 1 auto; min-width: 0;
    display: flex; align-items: center; justify-content: center; gap: 6px;
    padding: 8px 14px; border-radius: 6px; border: none; cursor: pointer;
    font-family: 'HelveticaNow', 'Helvetica Neue', Helvetica, Arial, sans-serif;
    font-size: 13px; font-weight: 600; letter-spacing: 0.2px;
    transition: all 0.18s cubic-bezier(0.4,0,0.2,1); white-space: nowrap; line-height: 1;
}
.pp-btn svg { display: block; flex-shrink: 0; width: 13px; height: 13px; }

.pp-btn-primary {
    background: var(--gold);
    color: var(--navy-deep);
    box-shadow: 0 2px 10px rgba(245,197,24,0.30);
}
.pp-btn-primary .pp-btn-text { display: inline-flex; align-items: center; gap: 6px; }
.pp-btn-primary:hover {
    background: #fde68a;
    transform: translateY(-1px);
    box-shadow: 0 4px 18px rgba(245,197,24,0.45);
    color: var(--navy-deep);
}

.pp-btn-secondary {
    background: rgba(255,255,255,0.08);
    color: rgba(255,255,255,0.80);
    border: 1px solid rgba(255,255,255,0.18) !important;
    backdrop-filter: blur(8px);
}
.pp-btn-secondary:hover {
    background: rgba(255,255,255,0.15);
    color: #ffffff;
    border-color: rgba(255,255,255,0.28) !important;
}

/* ══════════════════════════════════════════════
   CENTER COLUMN
══════════════════════════════════════════════ */
.pp-center { display: flex; flex-direction: column; gap: 14px; min-width: 0; padding-bottom: 20px; }

.pp-stats-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; flex-shrink: 0; }

/* Stat cards — User Management um-stat style */
.pp-stat-card {
    background: var(--glass-bg);
    backdrop-filter: var(--glass-blur);
    -webkit-backdrop-filter: var(--glass-blur);
    border: 1px solid var(--glass-border);
    border-radius: 14px; padding: 14px 18px;
    box-shadow: var(--glass-shadow);
    display: flex; flex-direction: row; align-items: center; gap: 14px;
    transition: all 0.18s cubic-bezier(0.4,0,0.2,1); position: relative; overflow: hidden;
}
.pp-stat-card::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
}
.pp-stat-card:hover {
    transform: translateY(-3px);
    background: var(--glass-bg-high);
    box-shadow: 0 8px 30px rgba(0,0,0,0.35);
    border-color: rgba(255,255,255,0.28);
}

.pp-stat-icon {
    width: 46px; height: 46px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    transition: all 0.18s cubic-bezier(0.4,0,0.2,1);
}
.pp-stat-card:hover .pp-stat-icon { transform: scale(1.1); }
.pp-stat-icon svg { display: block; }
.pp-stat-icon.green { background: rgba(34,197,94,0.20); color: #6ee7b7; }
.pp-stat-icon.blue  { background: rgba(96,165,250,0.20); color: #93c5fd; }
.pp-stat-icon.amber { background: rgba(245,158,11,0.20); color: #fcd34d; }

.pp-stat-info-lbl {
    font-size: 10px; font-weight: 700; color: var(--txt-muted);
    text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 2px;
}
.pp-stat-info-val {
    font-size: 24px; font-weight: 700; color: var(--txt-primary);
    line-height: 1; letter-spacing: -0.5px;
}
.pp-stat-info-sub {
    font-size: 11px; color: var(--txt-muted);
    font-style: italic; margin-top: 2px;
}

/* Files panel */
.pp-files-main {
    background: var(--glass-bg);
    backdrop-filter: var(--glass-blur);
    -webkit-backdrop-filter: var(--glass-blur);
    border: 1px solid var(--glass-border);
    border-radius: 14px;
    box-shadow: var(--glass-shadow);
    flex: 1; position: relative; overflow: hidden;
}
.pp-files-main::before {
    content: '';
    position: absolute; top: 0; left: 10%; right: 10%; height: 1px;
    background: linear-gradient(to right, transparent, rgba(255,255,255,0.3), transparent);
}

.pp-files-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 18px 10px;
}
.pp-files-title {
    display: flex; align-items: center; gap: 8px;
    font-family: 'TrajanPro', Georgia, serif;
    font-size: 13px; font-weight: 700;
    color: var(--txt-primary); letter-spacing: 0.6px;
}

/* Doc badge — neutral glass (User Management style) */
.pp-doc-badge {
    font-size: 11px; font-weight: 700;
    padding: 3px 11px; border-radius: 100px;
    background: rgba(255,255,255,0.10);
    color: var(--txt-secondary);
    border: 1px solid rgba(255,255,255,0.16);
}

/* Tabs — User Management pill-container style */
.pp-tabs {
    display: flex; flex-wrap: wrap; gap: 0;
    background: var(--glass-bg);
    backdrop-filter: var(--glass-blur);
    border: 1px solid var(--glass-border);
    border-radius: 8px; overflow: hidden;
    margin: 0 18px 12px; width: fit-content;
}
.pp-tab {
    padding: 8px 16px;
    font-size: 12px; font-weight: 500; cursor: pointer;
    border: none;
    background: none; color: var(--txt-secondary);
    transition: all 0.18s cubic-bezier(0.4,0,0.2,1); white-space: nowrap; letter-spacing: 0.2px;
    font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
}
.pp-tab:hover  { background: rgba(255,255,255,0.08); color: #ffffff; }
.pp-tab.active { background: var(--gold); color: var(--navy-deep); font-weight: 700; }

/* File grid */
.pp-fgrid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    grid-auto-rows: 155px;
    border-top: 1px solid rgba(255,255,255,0.08);
}

.pp-fcell {
    border-bottom: 1px solid rgba(255,255,255,0.07);
    border-right: 1px solid rgba(255,255,255,0.07);
    display: flex; flex-direction: column;
    height: 155px; overflow: hidden;
    transition: background .15s; cursor: pointer; position: relative;
}
.pp-fcell.pp-hidden { display: none; }
.pp-fcell:hover { background: rgba(255,255,255,0.07) !important; }
.pp-fcell:nth-child(4n) { border-right: none; }

/* Pastel tints → translucent tints on dark */
.pp-fcell.rg { background: rgba(34,197,94,0.07); }
.pp-fcell.ry { background: rgba(245,158,11,0.07); }
.pp-fcell.rp { background: rgba(239,68,68,0.07); }
.pp-fcell.rc { background: rgba(251,191,36,0.07); }

.pp-ficon-area { padding: 18px 0 10px; display: flex; justify-content: center; flex-shrink: 0; }
.pp-ficon-wrap { position: relative; display: inline-flex; }

.pp-ficon {
    width: 50px; height: 62px; border-radius: 10px;
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px;
    box-shadow: 0 4px 14px rgba(0,0,0,0.4);
}
.pp-ficon svg { color: #fff; width: 18px; height: 18px; }
.pp-ftype {
    font-size: 9px; font-weight: 700; color: rgba(255,255,255,0.95);
    letter-spacing: 0.8px; text-transform: uppercase;
}
.fi-xlsx  { background: linear-gradient(145deg,#22c55e,#15803d); }
.fi-docx  { background: linear-gradient(145deg,#60a5fa,#2563eb); }
.fi-pdf   { background: linear-gradient(145deg,#f87171,#dc2626); }
.fi-brown { background: linear-gradient(145deg,#d97706,#92400e); }

.pp-fcheck {
    position: absolute; bottom: -5px; right: -5px;
    width: 18px; height: 18px; border-radius: 50%;
    background: #10b981;
    border: 2.5px solid rgba(255,255,255,0.15);
    display: flex; align-items: center; justify-content: center; color: #fff;
    box-shadow: 0 2px 8px rgba(16,185,129,0.5);
}
.pp-fcheck svg { display: block; }

.pp-fbar {
    padding: 6px 12px 14px;
    border-top: 2px solid transparent; flex: 1;
    display: flex; flex-direction: column; justify-content: flex-end;
}
.pp-fcell.rg .pp-fbar { border-top-color: rgba(34,197,94,0.6); }
.pp-fcell.ry .pp-fbar { border-top-color: rgba(245,158,11,0.6); }
.pp-fcell.rp .pp-fbar { border-top-color: rgba(239,68,68,0.6); }
.pp-fcell.rc .pp-fbar { border-top-color: rgba(245,158,11,0.6); }

.pp-fname-row { display: flex; align-items: center; justify-content: space-between; }
.pp-fname { font-size: 13px; font-weight: 700; color: var(--txt-primary); letter-spacing: 0.2px; }
.pp-fchev { color: rgba(255,255,255,0.3); font-size: 13px; }

.pp-freplace-badge {
    font-size: 9px; font-weight: 700; letter-spacing: 0.6px; text-transform: uppercase;
    padding: 3px 7px; border-radius: 20px;
    background: rgba(16,185,129,0.2); color: #34d399;
    border: 1px solid rgba(16,185,129,0.35); flex-shrink: 0; white-space: nowrap;
}
.pp-fsub { font-size: 11px; color: var(--txt-muted); font-style: italic; margin-top: 3px; line-height: 1.4; }

@keyframes ppStatFlash {
    0%   { transform: scale(1); }
    40%  { transform: scale(1.18); }
    100% { transform: scale(1); }
}
.pp-stat-flash { animation: ppStatFlash .4s cubic-bezier(.34,1.4,.64,1) both; }

/* ══════════════════════════════════════════════
   RIGHT COLUMN
══════════════════════════════════════════════ */
.pp-right { display: flex; flex-direction: column; align-self: stretch; }

.pp-files-sb {
    background: var(--glass-bg);
    backdrop-filter: var(--glass-blur);
    -webkit-backdrop-filter: var(--glass-blur);
    border: 1px solid var(--glass-border);
    border-radius: 14px;
    box-shadow: var(--glass-shadow);
    display: flex; flex-direction: column; flex: 1; overflow: hidden;
}

.pp-files-sb-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 14px 16px 12px;
    border-bottom: 1px solid rgba(255,255,255,0.10);
    flex-shrink: 0;
}
.pp-files-sb-title {
    display: flex; align-items: center; gap: 6px;
    font-family: 'TrajanPro', Georgia, serif;
    font-size: 11px; font-weight: 700; color: var(--txt-primary); letter-spacing: 0.6px;
}

.pp-sb-list { list-style: none; padding: 4px 0; flex: 1; display: flex; flex-direction: column; }

.pp-sb-item {
    display: flex; align-items: center; justify-content: space-between;
    padding: 8px 12px 8px 10px; cursor: pointer;
    transition: background .12s, transform .18s cubic-bezier(.34,1.4,.64,1),
                box-shadow .18s, border-color .14s !important;
    flex: 1; min-height: 0; position: relative;
    border-left: 2.5px solid transparent; z-index: 0; min-height: auto;
}
.pp-sb-item:hover {
    background: rgba(255,255,255,0.07) !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 14px rgba(0,0,0,0.2);
    border-left-color: var(--pp-sb-accent, var(--gold)) !important;
    z-index: 2;
}
.pp-sb-item + .pp-sb-item { border-top: 1px solid rgba(255,255,255,0.07); }
.pp-sb-item:hover .pp-sb-chev { display: none; }

.pp-sb-left { display: flex; align-items: flex-start; gap: 9px; flex: 1; min-width: 0; }
.pp-sb-dot { width: 8px; height: 8px; border-radius: 50%; margin-top: 5px; flex-shrink: 0; }
.pp-sb-name { font-size: 13px; font-weight: 700; color: var(--txt-primary); line-height: 1.3; letter-spacing: 0.2px; }
.pp-sb-sub  { font-size: 11px; color: var(--txt-muted); font-style: italic; line-height: 1.4; }
.pp-sb-chev { color: rgba(255,255,255,0.2); font-size: 12px; flex-shrink: 0; }

/* 3-dot trigger */
.pp-sb-dots {
    display: none; align-items: center; justify-content: center;
    width: 26px; height: 26px; border-radius: 7px;
    background: transparent; color: var(--txt-secondary);
    border: none; cursor: pointer; flex-shrink: 0;
    transition: background .13s, color .13s; position: relative;
}
.pp-sb-dots svg { display: block; }
.pp-sb-dots:hover { background: rgba(245,197,24,0.15); color: var(--gold); }
.pp-sb-item:hover .pp-sb-dots { display: flex; }
.pp-sb-item.pp-dots-open .pp-sb-dots { display: flex; background: rgba(245,197,24,0.15); color: var(--gold); }

/* Dropdown — User Management animation style */
.pp-sb-dropdown {
    position: absolute; right: 10px; top: calc(100% - 4px);
    background: rgba(9,26,74,0.96);
    backdrop-filter: blur(24px) saturate(180%);
    -webkit-backdrop-filter: blur(24px) saturate(180%);
    border: 1px solid rgba(255,255,255,0.18);
    border-radius: 10px;
    box-shadow: 0 8px 28px rgba(0,0,0,0.45);
    min-width: 150px; padding: 4px 0; z-index: 9990;
    display: none;
    animation: ppDdIn .18s cubic-bezier(.34,1.25,.64,1) both;
}
@keyframes ppDdIn {
    from { opacity:0; transform: scale(0.93) translateY(-6px); }
    to   { opacity:1; transform: scale(1) translateY(0); }
}
.pp-sb-dropdown.open { display: block; }
.pp-sb-dd-item {
    display: flex; align-items: center; gap: 9px;
    width: 100%; padding: 9px 14px;
    font-size: 13px; font-weight: 500;
    color: var(--txt-secondary); background: none; border: none;
    cursor: pointer; text-decoration: none; text-align: left;
    transition: background .11s, color .11s; white-space: nowrap;
}
.pp-sb-dd-item svg { display: block; flex-shrink: 0; color: var(--txt-muted); }
.pp-sb-dd-item:hover { background: rgba(245,197,24,0.12); color: var(--gold); }
.pp-sb-dd-item:hover svg { color: var(--gold); }
.pp-sb-dd-sep { height: 1px; background: rgba(255,255,255,0.10); margin: 3px 0; }

/* New actions for global templates */
.pp-sb-actions { display: none; gap: 6px; }
.pp-sb-item:hover .pp-sb-actions { display: flex; }
.pp-sb-btn {
    display: flex; align-items: center; gap: 4px;
    padding: 4px 8px; border-radius: 5px; border: none;
    background: rgba(255,255,255,0.08); color: var(--txt-primary);
    font-size: 10px; font-weight: 600; cursor: pointer;
    transition: all 0.15s; white-space: nowrap; flex-shrink: 0;
}
.pp-sb-btn:hover { background: rgba(245,197,24,0.15); color: var(--gold); }
.pp-sb-btn svg { flex-shrink: 0; }

/* ══════════════════════════════════════════════
   HOVER PREVIEW CARD
══════════════════════════════════════════════ */
#pp-hover-preview {
    position: fixed; z-index: 10050; width: 270px;
    pointer-events: none; opacity: 0; visibility: hidden;
    transform: scale(0.95) translateX(-6px);
    transform-origin: right center;
    transition: opacity .18s cubic-bezier(.4,0,.2,1), transform .2s cubic-bezier(.34,1.2,.64,1), visibility .18s;
}
#pp-hover-preview.visible { opacity: 1; visibility: visible; transform: scale(1) translateX(0); }
.pp-hp-box {
    background: rgba(9,26,74,0.92);
    backdrop-filter: blur(24px);
    border: 1px solid rgba(255,255,255,0.18);
    border-radius: 16px;
    box-shadow: 0 16px 48px rgba(0,0,0,0.55);
    overflow: hidden; display: flex; flex-direction: column;
}
.pp-hp-preview-area {
    width: 100%; height: 155px; position: relative; overflow: hidden;
    display: flex; align-items: center; justify-content: center;
    flex-direction: column; gap: 10px; flex-shrink: 0;
}
.pp-hp-preview-icon {
    width: 58px; height: 72px; border-radius: 10px;
    display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 5px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.4); position: relative; z-index: 1;
}
.pp-hp-preview-icon svg { color: #fff; width: 22px; height: 22px; }
.pp-hp-preview-icon-type {
    font-size: 8px; font-weight: 700; color: rgba(255,255,255,0.9);
    letter-spacing: 0.8px; text-transform: uppercase;
}
.pp-hp-preview-label { font-size: 12px; font-weight: 600; color: var(--txt-primary); z-index: 1; letter-spacing: 0.3px; }
.pp-hp-preview-hint  { font-size: 10px; color: var(--txt-muted); font-style: italic; z-index: 1; }
.pp-hp-preview-bg { position: absolute; inset: 0; opacity: 0.06; background-image: repeating-linear-gradient(45deg, currentColor 0, currentColor 1px, transparent 0, transparent 50%); background-size: 12px 12px; }
.pp-hp-footer {
    padding: 10px 14px; border-top: 1px solid rgba(255,255,255,0.10);
    display: flex; align-items: center; gap: 8px;
}
.pp-hp-footer-icon { font-size: 20px; flex-shrink: 0; line-height: 1; }
.pp-hp-footer-info { flex: 1; min-width: 0; }
.pp-hp-footer-name { font-size: 12px; font-weight: 700; color: var(--txt-primary); font-family: 'TrajanPro', Georgia, serif; letter-spacing: 0.4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pp-hp-footer-sub  { font-size: 11px; color: var(--txt-muted); font-style: italic; margin-top: 2px; }
/* Type badge — neutral glass (User Management style) */
.pp-hp-type-badge  { font-size: 9px; font-weight: 700; letter-spacing: 0.8px; padding: 2px 8px; border-radius: 100px; background: rgba(255,255,255,0.10); color: var(--txt-secondary); border: 1px solid rgba(255,255,255,0.16); flex-shrink: 0; text-transform: uppercase; }

/* ══════════════════════════════════════════════
   FILE PREVIEW MODAL
══════════════════════════════════════════════ */
#pp-file-modal {
    display: none; position: fixed; inset: 0;
    background: rgba(4,12,40,0.75);
    backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
    z-index: 10100; align-items: center; justify-content: center; padding: 20px;
}
#pp-file-modal.active { display: flex; }
.pp-file-modal-box {
    background: rgba(9,26,74,0.92);
    backdrop-filter: blur(28px);
    border: 1px solid rgba(255,255,255,0.18);
    border-radius: 14px; width: 100%; max-width: 860px; height: 88vh; max-height: 860px;
    box-shadow: 0 32px 80px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.12);
    display: flex; flex-direction: column; overflow: hidden;
    animation: ppFmIn .24s cubic-bezier(.34,1.2,.64,1) both;
}
@keyframes ppFmIn { from { opacity:0; transform:translateY(20px) scale(.96); } to { opacity:1; transform:translateY(0) scale(1); } }
.pp-file-modal-head {
    display: flex; align-items: center; gap: 10px;
    padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.10); flex-shrink: 0;
}
.pp-file-modal-icon { width: 36px; height: 36px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
.pp-file-modal-titles { flex: 1; min-width: 0; }
.pp-file-modal-title { font-family: 'TrajanPro', Georgia, serif; font-size: 13px; font-weight: 700; color: var(--txt-primary); letter-spacing: 0.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pp-file-modal-sub   { font-size: 12px; color: var(--txt-muted); font-style: italic; margin-top: 2px; }
.pp-file-modal-actions { display: flex; align-items: center; gap: 6px; flex-shrink: 0; }
.pp-file-modal-btn {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 7px 14px; border-radius: 9px; font-size: 12px; font-weight: 700;
    border: none; cursor: pointer; text-decoration: none; transition: all .13s; white-space: nowrap;
}
.pp-file-modal-btn svg { display:block; flex-shrink:0; }
.pp-file-modal-btn-primary { background: linear-gradient(135deg, var(--gold), var(--gold-dark)); color: var(--navy-deep); box-shadow: 0 3px 12px rgba(245,197,24,0.3); }
.pp-file-modal-btn-primary:hover { opacity: 0.88; }
.pp-file-modal-btn-outline { background: rgba(255,255,255,0.08); color: var(--txt-primary); border: 1.5px solid rgba(255,255,255,0.2) !important; }
.pp-file-modal-btn-outline:hover { background: rgba(255,255,255,0.15); }
.pp-file-modal-close { width: 34px; height: 34px; border-radius: 9px; background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.15); cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--txt-secondary); flex-shrink: 0; transition: all .13s; }
.pp-file-modal-close:hover { background: rgba(239,68,68,0.2); border-color: rgba(239,68,68,0.3); color: #fca5a5; }
.pp-file-modal-body { flex: 1; overflow: hidden; position: relative; background: rgba(4,12,40,0.5); }
.pp-file-modal-frame { width: 100%; height: 100%; border: none; display: block; }
.pp-file-modal-loading { position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px; font-size: 13px; color: var(--txt-muted); }
.pp-file-modal-spinner { width: 30px; height: 30px; border: 3px solid rgba(255,255,255,0.1); border-top-color: var(--gold); border-radius: 50%; animation: ppSpin .7s linear infinite; }
@keyframes ppSpin { to { transform: rotate(360deg); } }

/* ══════════════════════════════════════════════
   EDIT PROFILE MODAL
══════════════════════════════════════════════ */
.pp-modal-backdrop {
    display: none; position: fixed; inset: 0;
    background: rgba(4,12,40,0.75);
    backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
    z-index: 9999; align-items: center; justify-content: center; padding: 16px;
}
.pp-modal-backdrop.active { display: flex; }
.pp-modal-box {
    background: #0f1f5c;
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 12px; width: 100%; max-width: 620px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.60);
    overflow: hidden;
    animation: ppIn .22s cubic-bezier(.34,1.2,.64,1) both;
    display: flex; flex-direction: column; max-height: 90vh;
}
@keyframes ppIn { from { opacity:0; transform:translateY(18px) scale(.97); } to { opacity:1; transform:translateY(0) scale(1); } }
.pp-modal-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 22px 16px; flex-shrink: 0;
    border-bottom: 1px solid rgba(255,255,255,0.10);
}
.pp-modal-head-left { display: flex; align-items: center; gap: 10px; }
.pp-modal-title {
    font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    font-size: 16px; font-weight: 700; color: #ffffff; letter-spacing: 0.2px;
}
.pp-modal-role-badge {
    display: inline-flex; align-items: center;
    padding: 3px 11px; border-radius: 20px;
    font-size: 11px; font-weight: 700; letter-spacing: 0.6px;
    text-transform: uppercase; line-height: 1;
}
.pp-modal-role-badge.admin    { background: rgba(245,197,24,0.18); color: #f5c518; border: 1px solid rgba(245,197,24,0.35); }
.pp-modal-role-badge.employee { background: rgba(52,211,153,0.15); color: #34d399; border: 1px solid rgba(52,211,153,0.30); }
.pp-modal-close {
    width: 30px; height: 30px; border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.20); background: rgba(255,255,255,0.08);
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    color: rgba(255,255,255,0.70); transition: all 0.15s; flex-shrink: 0;
}
.pp-modal-close svg { display: block; }
.pp-modal-close:hover { background: rgba(239,68,68,0.25); border-color: rgba(239,68,68,0.4); color: #fca5a5; }
.pp-modal-body {
    padding: 22px 22px 10px; overflow-y: auto; flex: 1;
    scrollbar-width: thin; scrollbar-color: rgba(255,255,255,0.12) transparent;
}
.pp-modal-body::-webkit-scrollbar { width: 4px; }
.pp-modal-body::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 4px; }
.pp-modal-foot {
    padding: 14px 22px 18px;
    display: flex; align-items: center; justify-content: flex-end; gap: 10px; flex-shrink: 0;
}
.pp-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.pp-form-grid .pp-fgroup-full { grid-column: 1 / -1; }
.pp-fgroup label {
    display: block; font-size: 11px; font-weight: 700;
    color: rgba(255,255,255,0.55); margin-bottom: 6px;
    letter-spacing: 0.5px; text-transform: uppercase;
}
.pp-fgroup label .pp-req { color: #f87171; margin-left: 2px; }
.pp-fgroup input,
.pp-fgroup select {
    width: 100%; padding: 9px 12px; border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.14);
    background: rgba(255,255,255,0.07);
    color: var(--txt-primary); font-size: 13px; outline: none;
    transition: border-color 0.15s, background 0.15s;
    font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    appearance: none; -webkit-appearance: none;
}
.pp-fgroup select {
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='rgba(255,255,255,0.4)' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
    background-repeat: no-repeat; background-position: right 10px center; padding-right: 32px;
}
.pp-fgroup select option { background: #0f1f5c; color: #fff; }
.pp-fgroup input::placeholder { color: rgba(255,255,255,0.30); }
.pp-fgroup input:hover, .pp-fgroup select:hover { border-color: rgba(255,255,255,0.26); }
.pp-fgroup input:focus, .pp-fgroup select:focus {
    border-color: rgba(245,197,24,0.55);
    background: rgba(255,255,255,0.10);
    box-shadow: 0 0 0 3px rgba(245,197,24,0.10);
}
.pp-ferr { font-size: 11px; color: #fca5a5; margin-top: 5px; }

/* ── Password section divider label ── FIXED: was orphaned/missing selector */
.pp-pw-section-label {
    grid-column: 1 / -1;
    display: flex; align-items: center; gap: 10px; margin-top: 4px; margin-bottom: 2px;
}
.pp-pw-section-label span { font-size: 11px; font-weight: 700; color: var(--gold); letter-spacing: 0.8px; text-transform: uppercase; white-space: nowrap; }
.pp-pw-section-label small { font-size: 11px; color: rgba(255,255,255,0.35); font-style: italic; font-weight: 400; text-transform: none; letter-spacing: 0; }
.pp-pw-section-label::after { content: ''; flex: 1; height: 1px; background: rgba(255,255,255,0.10); }

.pp-save-btn {
    padding: 9px 24px; border-radius: 8px; border: none; cursor: pointer;
    background: var(--gold); color: var(--navy-deep);
    font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    font-size: 13px; font-weight: 700;
    box-shadow: 0 2px 10px rgba(245,197,24,0.30); transition: all 0.15s;
    display: inline-flex; align-items: center; gap: 6px;
}
.pp-save-btn svg { display: block; flex-shrink: 0; }
.pp-save-btn:hover { background: #fde68a; transform: translateY(-1px); }
.pp-cancel-btn {
    padding: 9px 20px; border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.18); background: transparent;
    font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    font-size: 13px; font-weight: 600; color: rgba(255,255,255,0.65); cursor: pointer;
    transition: all 0.15s;
}
.pp-cancel-btn:hover { background: rgba(255,255,255,0.08); color: #fff; }


/* ══════════════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════════════ */
@media (max-width: 1400px) {
    .pp { padding: 14px 48px; grid-template-columns: 260px 1fr 215px; gap: 14px; }
}
@media (max-width: 1200px) {
    .pp { grid-template-columns: 240px 1fr 200px; padding: 12px 24px; gap: 12px; }
    .pp-fgrid { grid-template-columns: repeat(3, 1fr); grid-auto-rows: 148px; }
    .pp-fcell { height: 148px; }
    .pp-fcell:nth-child(n) { border-right: 1px solid rgba(255,255,255,0.07); }
    .pp-fcell:nth-child(3n) { border-right: none; }
    .pp-fcell:nth-child(4n) { border-right: 1px solid rgba(255,255,255,0.07); }
}
@media (max-width: 1024px) {
    .pp { grid-template-columns: 230px 1fr; grid-template-areas: "left center" "left right"; padding: 10px 16px; gap: 12px; align-items: start; }
    .pp-left { grid-area: left; } .pp-center { grid-area: center; } .pp-right { grid-area: right; }
}
@media (max-width: 768px) {
    .pp { grid-template-columns: 1fr; grid-template-areas: "left" "center" "right"; padding: 8px 10px; gap: 12px; }
    .pp-fgrid { grid-template-columns: repeat(3, 1fr); grid-auto-rows: 135px; }
    .pp-fcell { height: 135px; }
    .pp-fcell:nth-child(n) { border-right: 1px solid rgba(255,255,255,0.07); }
    .pp-fcell:nth-child(3n) { border-right: none; }
    .pp-fcell:nth-child(4n) { border-right: 1px solid rgba(255,255,255,0.07); }
}
@media (max-width: 480px) {
    .pp { padding: 6px; gap: 8px; }
    .pp-fgrid { grid-template-columns: repeat(3, 1fr); grid-auto-rows: 118px; }
    .pp-fcell { height: 118px; }
    .pp-btn { font-size: 11px; }
    .pp-form-grid { grid-template-columns: 1fr; }
}
</style>

{{-- ═══════════════════ BACKGROUND ═══════════════════ --}}
<div class="pp-page-bg">
    <div class="pp-glow-1"></div>
    <div class="pp-glow-2"></div>
    <div class="pp-glow-3"></div>
</div>

@php
    $allFiles     = $allFiles     ?? [];
    $existingDocs = $existingDocs ?? [];
    $dotColors    = $dotColors    ?? [];
    $accentColor  = $accentColor  ?? [];
    $totalDocs    = $totalDocs    ?? count($allFiles);
    $uploadedDocs = $uploadedDocs ?? 0;
    $missingDocs  = $missingDocs  ?? $totalDocs;
    $storedId     = $isAdmin ? (900000 + $user->id) : $user->id;

    $categoryMap = [
        'pds'      => 'personal',  'wes'      => 'personal',
        'saln'     => 'financial', 'saln-1a'  => 'financial',
        'saln-1b'  => 'financial', 'saln-1c'  => 'financial',
        'saln 1a'  => 'financial', 'saln 1b'  => 'financial',
        'saln 1c'  => 'financial', 'saln1a'   => 'financial',
        'saln1b'   => 'financial', 'saln1c'   => 'financial',
        'ipcr'     => 'performance',
        'ld'       => 'performance', 'fts'    => 'performance',
        'leave'    => 'leave',     'elc'      => 'leave',

        'odp'      => 'legal',
    ];
@endphp

{{-- ═══════════════════ PAGE ═══════════════════ --}}
<div class="pp-content-wrap">
<div class="pp">

    {{-- ══ LEFT: Unified profile card ══ --}}
    <div class="pp-left">
        <div class="pp-card" style="position:relative;">

            <div class="pp-cover">
                <div class="pp-cover-gold-bar"></div>
                <div class="pp-cover-pattern"></div>
            </div>

            <div class="pp-avatar-row">
                <div class="pp-avatar-ring" onclick="ppOpenAvatarModal()" title="Change profile photo">
                    @if($user->profile_image)
                        <img src="{{ asset('storage/' . $user->profile_image) }}" alt="{{ $user->full_name }}" id="pp-avatar-img">
                    @else
                        <div class="pp-avatar-initials" id="pp-avatar-img">{{ $initials }}</div>
                    @endif
                    <div class="pp-status-dot"></div>
                    <div class="pp-avatar-cam">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        <span class="pp-avatar-cam-label">Edit</span>
                    </div>
                </div>
                <div class="pp-avatar-meta">
                    <div class="pp-name">{{ $user->full_name ?? '—' }}</div>
                    @if($role === 'admin')
                    <span class="pp-badge" style="color:#f5c518;background:rgba(245,197,24,0.15);border:1px solid rgba(245,197,24,0.3);">
                        <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        Admin
                    </span>
                    @else
                    <span class="pp-badge" style="color:#34d399;background:rgba(16,185,129,0.15);border:1px solid rgba(16,185,129,0.3);">
                        <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        Employee
                    </span>
                    @endif
                    <div class="pp-position">{{ $user->position ?? '—' }}</div>

                    <div class="pp-contact-strip">
                        <div class="pp-contact-item">
                            <div class="pp-contact-icon">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            </div>
                            <div class="pp-contact-body">
                                <span class="pp-contact-text"><a href="mailto:{{ $user->email ?? '' }}">{{ $user->email ?? '—' }}</a></span>
                            </div>
                        </div>
                        <div class="pp-contact-item">
                            <div class="pp-contact-icon">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
                            </div>
                            <div class="pp-contact-body">
                                <span class="pp-contact-text" id="pp-pw-display">
                                    <span class="pp-pw-masked" id="pp-pw-dots">••••••••</span>
                                    <span class="pp-pw-revealed" id="pp-pw-text" style="display:none;">{{ $user->password_hint ?? '(hidden)' }}</span>
                                </span>
                                <button class="pp-contact-toggle" id="pp-pw-toggle" onclick="ppTogglePassword(this)">
                                    <svg id="pp-pw-eye" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <svg id="pp-pw-eye-off" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24" style="display:none;"><path d="M17.94 17.94A10.07 10.07 0 0112 20c-7 0-11-8-11-8a18.45 18.45 0 015.06-5.94M9.9 4.24A9.12 9.12 0 0112 4c7 0 11 8 11 8a18.5 18.5 0 01-2.16 3.19m-6.72-1.07a3 3 0 11-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                                    <span id="pp-pw-label">View</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pp-card-body">
                <hr class="pp-divider">
                <div class="pp-section-head">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    Account
                </div>
                <div class="pp-fields-2col" style="margin-bottom:0;">
                    <div class="pp-field-item"><div class="pp-field-lbl">Username</div><div class="pp-field-val">{{ $user->username ?? '—' }}</div></div>
                    <div class="pp-field-item"><div class="pp-field-lbl">Gender</div><div class="pp-field-val">{{ $user->gender ?? 'N/A' }}</div></div>
                    <div class="pp-field-item"><div class="pp-field-lbl">Phone</div><div class="pp-field-val">{{ $user->phone_number ?? 'N/A' }}</div></div>
                    <div class="pp-field-item"><div class="pp-field-lbl">Joined Since</div><div class="pp-field-val">{{ optional($user->created_at)->format('Y') ?? 'N/A' }}</div></div>
                    <div class="pp-field-item"><div class="pp-field-lbl">Role</div><div class="pp-field-val">{{ ucfirst($role) }}</div></div>
                    <div class="pp-field-item"><div class="pp-field-lbl">Access Level</div><div class="pp-field-val">{{ $user->access_level ?? 'Standard' }}</div></div>
                </div>

                <hr class="pp-divider">
                <div class="pp-section-head">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>
                    Employment
                </div>
                <div class="pp-fields-2col" style="margin-bottom:0;">
                    <div class="pp-field-item"><div class="pp-field-lbl">Department</div><div class="pp-field-val">{{ optional(\App\Models\Department::find($user->department_id))->name ?? '—' }}</div></div>
                    <div class="pp-field-item"><div class="pp-field-lbl">Position</div><div class="pp-field-val">{{ $user->position ?? 'N/A' }}</div></div>
                    <div class="pp-field-item"><div class="pp-field-lbl">Date of Contract</div><div class="pp-field-val">{{ $user->date_of_contract ?? 'N/A' }}</div></div>
                    <div class="pp-field-item"><div class="pp-field-lbl">Salary Grade</div><div class="pp-field-val">{{ $user->salary_grade ?? 'N/A' }}</div></div>
                    <div class="pp-field-item"><div class="pp-field-lbl">Emp. Status</div><div class="pp-field-val">{{ $user->employment_status ?? '—' }}</div></div>
                    <div class="pp-field-item"><div class="pp-field-lbl">Status</div><div class="pp-field-val active">{{ ucfirst($user->status ?? 'Active') }}</div></div>
                </div>

                <div class="pp-btns">
                    <button class="pp-btn pp-btn-primary" onclick="openProfileModal()">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                        Edit Profile
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ CENTER: Stats + Files grid ══ --}}
    <div class="pp-center">
        <div class="pp-stats-row">
            <div class="pp-stat-card">
                <div class="pp-stat-icon green">
                    <svg width="20" height="20" fill="none" stroke="#22c55e" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                </div>
                <div>
                    <div class="pp-stat-info-lbl">Total Docs</div>
                    <div class="pp-stat-info-val" id="stat-total">{{ $totalDocs }}</div>
                    <div class="pp-stat-info-sub">Required files</div>
                </div>
            </div>
            <div class="pp-stat-card">
                <div class="pp-stat-icon blue">
                    <svg width="20" height="20" fill="none" stroke="#10b981" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M8 12l3 3 5-5"/></svg>
                </div>
                <div>
                    <div class="pp-stat-info-lbl">Uploaded</div>
                    <div class="pp-stat-info-val" id="stat-uploaded" style="color:#34d399;">{{ $uploadedDocs }}</div>
                    <div class="pp-stat-info-sub">Files on record</div>
                </div>
            </div>
            <div class="pp-stat-card">
                <div class="pp-stat-icon amber">
                    <svg width="20" height="20" fill="none" stroke="#f59e0b" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                </div>
                <div>
                    <div class="pp-stat-info-lbl">Missing</div>
                    <div class="pp-stat-info-val" id="stat-missing" style="{{ $missingDocs>0 ? 'color:#f87171;' : 'color:#34d399;' }}">{{ $missingDocs }}</div>
                    <div class="pp-stat-info-sub">Pending upload</div>
                </div>
            </div>
        </div>

        <div class="pp-files-main">
            <div class="pp-files-header">
                <div class="pp-files-title">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    Records
                </div>
                <span class="pp-doc-badge">{{ $totalDocs }} docs</span>
            </div>

            <div class="pp-tabs">
                <button class="pp-tab active" onclick="ppFilter('all',this)">All</button>
                <button class="pp-tab" onclick="ppFilter('personal',this)">Personal</button>
                <button class="pp-tab" onclick="ppFilter('financial',this)">Financial</button>
                <button class="pp-tab" onclick="ppFilter('performance',this)">Performance</button>
                <button class="pp-tab" onclick="ppFilter('leave',this)">Leave</button>
                <button class="pp-tab" onclick="ppFilter('legal',this)">Legal</button>
                <button class="pp-tab" onclick="ppFilter('service',this)">Service</button>
            </div>

            <div class="pp-fgrid">
                @foreach($allFiles as $f)
                    @php
                        $ic = match($f['type']) {
                            'xlsx'  => 'fi-xlsx',
                            'docx'  => 'fi-docx',
                            'pdf'   => 'fi-pdf',
                            'brown' => 'fi-brown',
                            default => 'fi-docx',
                        };
                        $tl = strtoupper($f['type'] === 'brown' ? 'XLSX' : $f['type']);
                        $accept = '*';
                        $fileCat = $f['category']
                            ?? $categoryMap[strtolower(trim($f['name']))]
                            ?? 'all';
                    @endphp
                    <div class="pp-fcell {{ $f['row'] }} {{ $f['done'] ? 'is-done' : '' }}"
                         data-category="{{ $fileCat }}"
                         data-key="{{ $f['name'] }}"
                         data-label="{{ $f['name'] }}"
                         data-sub="{{ $f['sub'] }}"
                         data-accept="{{ $accept }}"
                         data-type="{{ $tl }}"
                         data-done="{{ $f['done'] ? '1' : '0' }}"
                         data-versions="{{ htmlspecialchars(json_encode($existingDocs[$f['name']] ?? []), ENT_QUOTES) }}"
                         onclick="ppOpenUpload(this)">
                        <div class="pp-ficon-area">
                            <div class="pp-ficon-wrap">
                                <div class="pp-ficon {{ $ic }}">
                                    <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                    <span class="pp-ftype">{{ $tl }}</span>
                                </div>
                                @if($f['done'])
                                <div class="pp-fcheck">
                                    <svg width="9" height="9" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                </div>
                                @endif
                            </div>
                        </div>
                        <div class="pp-fbar">
                            <div class="pp-fname-row">
                                <span class="pp-fname">{{ $f['name'] }}</span>
                                @if($f['done'])
                                    <span class="pp-freplace-badge">{{ $f['name'] === 'ELC' ? 'View' : 'Replace' }}</span>
                                @else
                                    <span class="pp-fchev">›</span>
                                @endif
                            </div>
                            <div class="pp-fsub">{{ $f['sub'] }}</div>
                        </div>
                    </div>
                @endforeach

                {{-- SERVICE RECORDS TILE --}}
                <div class="pp-fcell rp"
                     data-category="service"
                     data-key="SERVICE_RECORDS"
                     data-label="Service Records"
                     data-sub="Upload &amp; manage service records"
                     data-accept="*"
                     data-type="SRC"
                     data-done="{{ count($serviceRecords) > 0 ? '1' : '0' }}"
                     onclick="ppOpenServiceRecordsModal()">
                    <div class="pp-ficon-area">
                        <div class="pp-ficon-wrap">
                            <div class="pp-ficon fi-pdf">
                                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                <span class="pp-ftype">SRC</span>
                            </div>
                            @if(count($serviceRecords) > 0)
                            <div class="pp-fcheck">
                                <svg width="9" height="9" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                            </div>
                            @endif
                        </div>
                    </div>
                    <div class="pp-fbar">
                        <div class="pp-fname-row">
                            <span class="pp-fname">Service Records</span>
                            @if(count($serviceRecords) > 0)
                                <span class="pp-freplace-badge">{{ count($serviceRecords) }} records</span>
                            @else
                                <span class="pp-fchev">›</span>
                            @endif
                        </div>
                        <div class="pp-fsub">Upload &amp; manage service records</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ══ RIGHT: Template Library sidebar ══ --}}
    <div class="pp-right">
        <div class="pp-files-sb">
            <div class="pp-files-sb-header">
                <div class="pp-files-sb-title">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2z"/></svg>
                    Template Library
                </div>
                <span class="pp-doc-badge">{{ count($slotMeta) }}</span>
            </div>
            <ul class="pp-sb-list">
                @php
                    if (isset($slotMeta['ABF'])) {
                        unset($slotMeta['ABF']);
                    }
                @endphp
                @foreach($slotMeta as $key => $f)
                @php
                    $accent    = $accentColor[$key] ?? '#f5c518';
                    $typeIcon  = match($f['type']) { 'xlsx' => '📊', 'pdf' => '📕', 'brown' => '📊', default => '📝' };
                    $typeLabel = strtoupper($f['type'] === 'brown' ? 'xlsx' : $f['type']);
                    $bgClass   = match($f['row']) { 'rg' => 'rgba(34,197,94,0.12)', 'ry' => 'rgba(245,158,11,0.12)', 'rp' => 'rgba(239,68,68,0.12)', default => 'rgba(251,191,36,0.12)' };
                @endphp
                <li class="pp-sb-item"
                    style="--pp-sb-accent:{{ $accent }};"
                    data-name="{{ $key }}"
                    data-sub="{{ $f['sub'] }}"
                    data-type="{{ $typeLabel }}"
                    data-icon="{{ $typeIcon }}"
                    data-url="{{ $f['download_url'] }}"
                    data-file="{{ $f['download_url'] }}"
                    data-editor="{{ $f['collaboraEditor'] }}"
                    data-viewer="{{ $f['collaboraViewer'] }}"
                    data-bg="{{ $bgClass }}"
                    onmouseenter="ppHoverShow(event, this)"
                    onmouseleave="ppHoverHide()">
                    <div class="pp-sb-left">
                        <div class="pp-sb-dot" style="background:{{ $accent }};"></div>
                        <div>
                            <div class="pp-sb-name">{{ $key }}</div>
                            <div class="pp-sb-sub">{{ $f['sub'] }}</div>
                        </div>
                    </div>
                    <div class="pp-sb-actions">
                        <button class="pp-sb-btn" onclick="window.open('{{ $f['collaboraViewer'] }}', '_blank')" title="View Template">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                        <button class="pp-sb-btn" onclick="window.open('{{ $f['download_url'] }}', '_blank')" title="Download Template">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        </button>
                    </div>
                </li>
                @endforeach
            </ul>
        </div>
    </div>


{{-- ══ L&D DB-Backed Section (full-width row inside grid) ══ --}}
    @php
        $ldRecords    = $ldRecords ?? collect();
        $ldStoreRoute = $isAdmin ? 'admin.learning-development.store' : 'employee.learning-development.store';
    @endphp

    <style>
    /* ══════════════════════════════════════════════
       L&D SECTION — Glassmorphism / Profile Edition
    ══════════════════════════════════════════════ */

    /* ── Outer card ── */
    .pp-ld-section {
        background: var(--glass-bg);
        backdrop-filter: var(--glass-blur);
        -webkit-backdrop-filter: var(--glass-blur);
        border: 1px solid var(--glass-border);
        border-radius: 18px;
        box-shadow: var(--glass-shadow);
        overflow: hidden;
        margin-top: 0;
    }

    /* ── Section header ── */
    .pp-ld-section-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 22px 14px;
        border-bottom: 1px solid rgba(255,255,255,0.08);
        gap: 12px;
    }
    .pp-ld-section-title {
        font-size: 13.5px;
        font-weight: 700;
        color: rgba(255,255,255,0.90);
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .pp-ld-section-title .material-icons { color: #f5c518; font-size: 18px; }
    .pp-ld-count {
        font-size: 10.5px;
        padding: 2px 8px;
        border-radius: 20px;
        background: rgba(245,197,24,0.12);
        color: #f5c518;
        border: 1px solid rgba(245,197,24,0.20);
        font-weight: 700;
    }

    /* ══════════════════════════════════════════════
       FORM PANEL (top section)
    ══════════════════════════════════════════════ */
    .pp-ld-form-panel {
        padding: 20px 22px 18px;
        border-bottom: 2px solid rgba(245,197,24,0.14);
        background: rgba(255,255,255,0.03);
    }
    .pp-ld-form-panel-title {
        font-size: 11px; font-weight: 700; letter-spacing: 0.7px;
        text-transform: uppercase; color: var(--txt-muted);
        margin-bottom: 16px; display: flex; align-items: center; gap: 7px;
    }
    .pp-ld-form-panel-title::after {
        content: ''; flex: 1; height: 1px; background: rgba(255,255,255,0.08);
    }

    /* 3-column grid for the add form */
    .pp-ld-inline-grid {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 13px 16px;
    }
    .pp-ld-inline-grid .span-2 { grid-column: span 2; }
    .pp-ld-inline-grid .span-3 { grid-column: span 3; }

    /* Shared field components */
    .pp-ld-fg { display: flex; flex-direction: column; gap: 5px; }
    .pp-ld-flabel {
        font-size: 10px; font-weight: 700;
        letter-spacing: 0.6px; text-transform: uppercase;
        color: rgba(255,255,255,0.45);
    }
    .pp-ld-flabel .req { color: #f87171; margin-left: 2px; }

    .pp-ld-finput,
    .pp-ld-fselect,
    .pp-ld-ftextarea {
        width: 100%; padding: 8px 11px; border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.13);
        background: rgba(255,255,255,0.07);
        color: var(--txt-primary); font-size: 13px; outline: none;
        transition: border-color 0.15s, background 0.15s;
        font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
        appearance: none; -webkit-appearance: none;
    }
    .pp-ld-fselect {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='rgba(255,255,255,0.4)' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
        background-repeat: no-repeat; background-position: right 10px center;
        padding-right: 32px;
    }
    .pp-ld-fselect option { background: #0f1f5c; color: #fff; }
    .pp-ld-ftextarea { resize: vertical; min-height: 64px; }
    .pp-ld-finput::placeholder,
    .pp-ld-ftextarea::placeholder { color: rgba(255,255,255,0.28); }
    .pp-ld-finput[readonly] {
        color: rgba(255,255,255,0.40);
        cursor: not-allowed;
        background: rgba(255,255,255,0.03);
        border-color: rgba(255,255,255,0.07);
    }
    .pp-ld-finput:hover:not([readonly]),
    .pp-ld-fselect:hover { border-color: rgba(255,255,255,0.24); }
    .pp-ld-finput:focus:not([readonly]),
    .pp-ld-fselect:focus,
    .pp-ld-ftextarea:focus {
        border-color: rgba(245,197,24,0.55);
        background: rgba(255,255,255,0.10);
        box-shadow: 0 0 0 3px rgba(245,197,24,0.10);
    }

    .pp-ld-date-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }

    .pp-ld-form-actions {
        display: flex; justify-content: flex-end; gap: 8px; margin-top: 16px;
    }
    .pp-ld-btn-reset {
        padding: 8px 18px; border-radius: 7px;
        border: 1px solid rgba(255,255,255,0.18);
        background: rgba(255,255,255,0.07);
        color: rgba(255,255,255,0.65); font-size: 12.5px; font-weight: 600;
        cursor: pointer;
        font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
        transition: all .15s;
        display: inline-flex; align-items: center; gap: 5px;
    }
    .pp-ld-btn-reset:hover { background: rgba(255,255,255,0.13); color: #fff; }
    .pp-ld-btn-submit {
        padding: 8px 22px; border-radius: 7px; border: none;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #fff; font-size: 12.5px; font-weight: 700;
        cursor: pointer;
        font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
        display: inline-flex; align-items: center; gap: 6px;
        box-shadow: 0 2px 10px rgba(34,197,94,0.22); transition: all .15s;
    }
    .pp-ld-btn-submit:hover { opacity: 0.90; transform: translateY(-1px); }
    .pp-ld-btn-submit .material-icons,
    .pp-ld-btn-reset .material-icons { font-size: 15px; }

    /* ══════════════════════════════════════════════
       TABLE SECTION (bottom section)
    ══════════════════════════════════════════════ */
    .pp-ld-table-section {
        background: rgba(255,255,255,0.02);
    }

    /* Filter bar */
    .pp-ld-filter-bar {
        display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
        padding: 14px 20px 12px;
        border-bottom: 1px solid rgba(255,255,255,0.08);
        background: rgba(255,255,255,0.03);
    }
    .pp-ld-filter-section-label {
        font-size: 10px; font-weight: 700; letter-spacing: 0.7px;
        text-transform: uppercase; color: rgba(255,255,255,0.35);
        white-space: nowrap; margin-right: 4px;
    }
    .pp-ld-filter-search-wrap {
        position: relative; flex: 1; min-width: 180px;
        display: flex; align-items: center;
    }
    .pp-ld-filter-search-wrap svg {
        position: absolute; left: 10px; color: rgba(255,255,255,0.35); pointer-events: none;
    }
    .pp-ld-filter-search {
        width: 100%; padding: 7px 11px 7px 32px;
        border-radius: 8px; border: 1px solid rgba(255,255,255,0.13);
        background: rgba(255,255,255,0.07); color: var(--txt-primary);
        font-size: 12.5px; outline: none;
        font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
        transition: border-color .15s, background .15s;
    }
    .pp-ld-filter-search::placeholder { color: rgba(255,255,255,0.28); }
    .pp-ld-filter-search:focus { border-color: var(--gold); background: rgba(255,255,255,0.10); }
    .pp-ld-filter-select {
        padding: 7px 28px 7px 11px; border-radius: 8px;
        border: 1px solid rgba(255,255,255,0.13);
        background: rgba(255,255,255,0.07) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='rgba(255,255,255,0.4)' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 8px center;
        color: var(--txt-primary); font-size: 12.5px; outline: none; cursor: pointer;
        appearance: none; -webkit-appearance: none;
        font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
        transition: border-color .15s;
        min-width: 120px;
    }
    .pp-ld-filter-select option { background: #0f1f5c; color: #fff; }
    .pp-ld-filter-select:focus { border-color: var(--gold); }
    .pp-ld-filter-clear {
        display: flex; align-items: center; gap: 5px;
        padding: 7px 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.13);
        background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.55);
        font-size: 12px; cursor: pointer; transition: all .15s;
        font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    }
    .pp-ld-filter-clear:hover { background: rgba(239,68,68,0.15); color: #fca5a5; border-color: rgba(239,68,68,0.3); }
    .pp-ld-filter-count {
        font-size: 11px; color: rgba(255,255,255,0.35); font-style: italic; white-space: nowrap;
    }
    .pp-ld-row.pp-ld-filtered-hide { display: none; }

    /* Table */
    .pp-ld-table-wrap { overflow-x: auto; }
    table.pp-ld-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        min-width: 640px;
    }
    .pp-ld-table thead tr { background: rgba(13,36,97,0.45); }
    .pp-ld-table thead th {
        padding: 9px 13px;
        text-align: left;
        font-size: 9px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 0.13em;
        color: rgba(255,255,255,0.42);
        border-bottom: 1px solid rgba(255,255,255,0.07);
        white-space: nowrap;
    }
    .pp-ld-table tbody tr {
        border-bottom: 1px solid rgba(255,255,255,0.05);
        transition: background 0.12s;
    }
    .pp-ld-table tbody tr:last-child { border-bottom: none; }
    .pp-ld-table tbody tr:hover { background: rgba(255,255,255,0.04); }
    .pp-ld-table tbody td {
        padding: 10px 13px;
        color: rgba(255,255,255,0.75);
        vertical-align: top; line-height: 1.45;
    }
    .pp-ld-table td.td-title   { max-width: 280px; font-size: 12.5px; }
    .pp-ld-table td.td-sponsor { color: rgba(255,255,255,0.48); font-size: 11.5px; }

    /* Type badge */
    .pp-ld-type {
        display: inline-flex; padding: 2px 8px; border-radius: 20px;
        font-size: 10px; font-weight: 700; white-space: nowrap;
    }
    .pp-ld-type.Managerial  { background:rgba(245,197,24,0.13);  color:#f5c518;  border:1px solid rgba(245,197,24,0.22); }
    .pp-ld-type.Supervisory { background:rgba(99,179,237,0.13);  color:#63b3ed;  border:1px solid rgba(99,179,237,0.22); }
    .pp-ld-type.Technical   { background:rgba(72,199,142,0.13);  color:#48c78e;  border:1px solid rgba(72,199,142,0.22); }
    .pp-ld-type.Foundation  { background:rgba(237,100,166,0.13); color:#ed64a6;  border:1px solid rgba(237,100,166,0.22); }

    /* Action buttons */
    .pp-ld-actions { display: flex; gap: 5px; }
    .pp-ld-btn-icon {
        width: 28px; height: 28px; border-radius: 6px;
        border: 1px solid transparent;
        display: inline-flex; align-items: center; justify-content: center;
        cursor: pointer; transition: all 0.15s; background: none;
    }
    .pp-ld-btn-icon .material-icons { font-size: 14px; }
    .pp-ld-btn-edit { border-color: rgba(99,179,237,0.22); color: #63b3ed; }
    .pp-ld-btn-edit:hover { background: rgba(99,179,237,0.15); color: #90cdf4; }
    .pp-ld-btn-del  { border-color: rgba(239,68,68,0.18); color: #f87171; }
    .pp-ld-btn-del:hover  { background: rgba(239,68,68,0.12); color: #fca5a5; }

    /* ── Checkbox column ── */
    .pp-ld-table thead th.th-check,
    .pp-ld-table tbody td.td-check {
        width: 36px; padding: 9px 0 9px 13px; text-align: center;
    }
    .pp-ld-cb {
        width: 15px; height: 15px; accent-color: var(--gold);
        cursor: pointer; vertical-align: middle;
    }
    .pp-ld-row.pp-ld-selected { background: rgba(245,197,24,0.07) !important; }

    /* ── Bulk-action bar ── */
    .pp-ld-bulk-bar {
        display: none; align-items: center; gap: 10px; flex-wrap: wrap;
        padding: 10px 20px;
        background: rgba(245,197,24,0.08);
        border-bottom: 1px solid rgba(245,197,24,0.18);
    }
    .pp-ld-bulk-bar.visible { display: flex; }
    .pp-ld-bulk-count {
        font-size: 12.5px; font-weight: 700; color: var(--gold); white-space: nowrap;
    }
    .pp-ld-bulk-del-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 14px; border-radius: 7px; border: 1px solid rgba(239,68,68,0.35);
        background: rgba(239,68,68,0.12); color: #f87171;
        font-size: 12px; font-weight: 600; cursor: pointer; transition: all .15s;
        font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    }
    .pp-ld-bulk-del-btn .material-icons { font-size: 15px; }
    .pp-ld-bulk-del-btn:hover { background: rgba(239,68,68,0.22); color: #fca5a5; border-color: rgba(239,68,68,0.55); }
    .pp-ld-bulk-cancel-btn {
        display: inline-flex; align-items: center; gap: 5px;
        padding: 6px 12px; border-radius: 7px; border: 1px solid rgba(255,255,255,0.13);
        background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.55);
        font-size: 12px; font-weight: 600; cursor: pointer; transition: all .15s;
        font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    }
    .pp-ld-bulk-cancel-btn:hover { background: rgba(255,255,255,0.12); color: #fff; }

    /* Empty state */
    .pp-ld-empty {
        text-align: center; padding: 40px 20px;
        color: rgba(255,255,255,0.35); font-size: 13px;
    }
    .pp-ld-empty .material-icons { font-size: 32px; opacity: 0.4; display: block; margin: 0 auto 10px; }

    /* ── Pagination ── */
    .pp-ld-pagination {
        display: flex; align-items: center; justify-content: center;
        gap: 6px; padding: 14px 22px;
        border-top: 1px solid rgba(255,255,255,0.07);
    }
    .pp-ld-pg-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 4px;
        padding: 6px 14px; border-radius: 7px;
        border: 1px solid rgba(255,255,255,0.16);
        background: rgba(255,255,255,0.07);
        color: rgba(255,255,255,0.70); font-size: 12px; font-weight: 600;
        cursor: pointer; transition: all .15s;
        font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    }
    .pp-ld-pg-btn:disabled { opacity: 0.32; cursor: not-allowed; }
    .pp-ld-pg-btn:not(:disabled):hover {
        background: rgba(245,197,24,0.15);
        border-color: rgba(245,197,24,0.35);
        color: var(--gold);
    }
    .pp-ld-pg-num {
        display: inline-flex; align-items: center; justify-content: center;
        min-width: 34px; height: 32px; border-radius: 7px;
        border: 1px solid rgba(255,255,255,0.12);
        background: rgba(255,255,255,0.05);
        color: rgba(255,255,255,0.55); font-size: 12px; font-weight: 600;
        cursor: pointer; transition: all .15s;
        font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    }
    .pp-ld-pg-num:hover { background: rgba(255,255,255,0.10); color: #fff; border-color: rgba(255,255,255,0.22); }
    .pp-ld-pg-num.active { background: var(--gold); color: var(--navy-deep); border-color: var(--gold); font-weight: 700; }
    .pp-ld-pg-dots { color: rgba(255,255,255,0.30); font-size: 12px; padding: 0 2px; line-height: 32px; }
    .pp-ld-pg-info { font-size: 11px; color: rgba(255,255,255,0.35); margin-left: 6px; white-space: nowrap; }

    /* ══════════════════════════════════════════════
       EDIT MODAL
    ══════════════════════════════════════════════ */
    .pp-ld-modal-backdrop {
        position: fixed; inset: 0; z-index: 9000;
        background: rgba(0,0,0,0.72);
        backdrop-filter: blur(4px);
        display: flex; align-items: center; justify-content: center;
        padding: 20px;
        opacity: 0; pointer-events: none; transition: opacity 0.2s;
    }
    .pp-ld-modal-backdrop.active { opacity: 1; pointer-events: all; }
    .pp-ld-modal {
        background: rgba(10,16,40,0.92);
        backdrop-filter: blur(28px) saturate(1.5);
        border: 1px solid rgba(255,255,255,0.14);
        border-radius: 18px;
        box-shadow: 0 24px 64px rgba(0,0,0,0.55), inset 0 1px 0 rgba(255,255,255,0.08);
        width: 100%; max-width: 580px; max-height: 90vh; overflow-y: auto;
        color: rgba(255,255,255,0.90);
        transform: translateY(-10px) scale(0.97);
        transition: transform 0.22s cubic-bezier(0.34,1.3,0.64,1);
    }
    .pp-ld-modal-backdrop.active .pp-ld-modal { transform: translateY(0) scale(1); }
    .pp-ld-modal-head {
        display: flex; align-items: center; justify-content: space-between;
        padding: 18px 22px 14px;
        border-bottom: 1px solid rgba(255,255,255,0.09); gap: 10px;
    }
    .pp-ld-modal-head-title {
        font-size: 15px; font-weight: 700; color: #fff;
        display: flex; align-items: center; gap: 9px;
    }
    .pp-ld-modal-head-title .material-icons { color: #f5c518; font-size: 19px; }
    .pp-ld-modal-close {
        width: 28px; height: 28px; border-radius: 7px;
        border: 1px solid rgba(255,255,255,0.12);
        background: transparent; color: rgba(255,255,255,0.45);
        cursor: pointer; display: flex; align-items: center; justify-content: center;
        transition: all 0.15s;
    }
    .pp-ld-modal-close:hover { background: rgba(255,255,255,0.10); color: #fff; }
    .pp-ld-modal-close svg { width: 13px; height: 13px; }
    .pp-ld-modal-body { padding: 20px 22px; }
    .pp-ld-modal-foot {
        padding: 12px 22px 18px;
        border-top: 1px solid rgba(255,255,255,0.08);
        display: flex; justify-content: flex-end; gap: 9px;
    }

    /* 2-col grid used inside the edit modal */
    .pp-ld-form-grid {
        display: grid; grid-template-columns: 1fr 1fr; gap: 14px 16px;
    }
    .pp-ld-form-grid .span-2 { grid-column: 1 / -1; }

    /* Modal action buttons */
    .pp-ld-btn {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 7px 15px; border-radius: 8px;
        font-size: 12.5px; font-weight: 600;
        font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
        cursor: pointer; border: none; text-decoration: none; transition: all 0.18s;
    }
    .pp-ld-btn .material-icons { font-size: 15px; }
    .pp-ld-btn-cancel {
        background: rgba(255,255,255,0.07);
        color: rgba(255,255,255,0.65);
        border: 1px solid rgba(255,255,255,0.13) !important;
    }
    .pp-ld-btn-cancel:hover { background: rgba(255,255,255,0.12); color: #fff; }
    .pp-ld-btn-save {
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #fff;
        box-shadow: 0 2px 10px rgba(34,197,94,0.22);
    }
    .pp-ld-btn-save:hover { opacity: 0.90; transform: translateY(-1px); }

    /* ── Responsive breakpoints ── */
    @media (max-width: 900px) {
        .pp-ld-inline-grid { grid-template-columns: 1fr 1fr; }
        .pp-ld-inline-grid .span-2,
        .pp-ld-inline-grid .span-3 { grid-column: 1 / -1; }
    }
    @media (max-width: 600px) {
        .pp-ld-inline-grid,
        .pp-ld-form-grid { grid-template-columns: 1fr; }
        .pp-ld-inline-grid .span-2,
        .pp-ld-inline-grid .span-3,
        .pp-ld-form-grid .span-2 { grid-column: 1; }
        .pp-ld-date-row { grid-template-columns: 1fr; }
    }
    </style>

    {{-- ═══════════════════════════════════════════════════════════
         CARD 1 — ADD RECORD FORM (full-width row inside .pp grid)
    ══════════════════════════════════════════════════════════════ --}}
    <div class="pp-ld-section" style="grid-column: 1 / -1; margin-top: 8px;">

        {{-- ── Section Header ── --}}
        <div class="pp-ld-section-head">
            <div class="pp-ld-section-title">
                <span class="material-icons">school</span>
                Learning &amp; Development
            </div>
        </div>

        {{-- ADD RECORD FORM --}}
        <div class="pp-ld-form-panel">
            <div class="pp-ld-form-panel-title">
                <span class="material-icons" style="font-size:14px;color:var(--gold);">add_circle</span>
                Add Learning &amp; Development Record
            </div>

            <form method="POST" action="{{ route($ldStoreRoute) }}" id="pp-ld-add-form">
                @csrf
                <input type="hidden" name="user_id"   value="{{ $user->id }}">
                <input type="hidden" name="user_type" value="{{ $role }}">

                <div class="pp-ld-inline-grid">

                    <div class="pp-ld-fg">
                        <label class="pp-ld-flabel">Name of Participant</label>
                        <input type="text" class="pp-ld-finput" value="{{ $displayName }}" readonly>
                    </div>

                    <div class="pp-ld-fg span-2">
                        <label class="pp-ld-flabel">Training Title <span class="req">*</span></label>
                        <input type="text" name="title_of_learning_development" class="pp-ld-finput"
                               placeholder="e.g. Seminar on Time Series Analysis" required>
                    </div>

                    <div class="pp-ld-fg span-2">
                        <label class="pp-ld-flabel">Training Sponsor</label>
                        <input type="text" name="conducted_sponsored_by" class="pp-ld-finput"
                               placeholder="e.g. Philippine Statistics Authority">
                    </div>

                    <div class="pp-ld-fg">
                        <label class="pp-ld-flabel">Date of Activity</label>
                        <div class="pp-ld-date-row">
                            <div style="display:flex;flex-direction:column;gap:4px;">
                                <span style="font-size:9.5px;color:rgba(255,255,255,0.35);text-transform:uppercase;letter-spacing:0.5px;">From</span>
                                <input type="date" name="date_from" class="pp-ld-finput">
                            </div>
                            <div style="display:flex;flex-direction:column;gap:4px;">
                                <span style="font-size:9.5px;color:rgba(255,255,255,0.35);text-transform:uppercase;letter-spacing:0.5px;">To</span>
                                <input type="date" name="date_to" class="pp-ld-finput">
                            </div>
                        </div>
                    </div>

                    <div class="pp-ld-fg">
                        <label class="pp-ld-flabel">Division / Province</label>
                        <input type="text" name="division_province" class="pp-ld-finput"
                               placeholder="e.g. Region IV-A / Cavite">
                    </div>

                </div>

                <div class="pp-ld-form-actions">
                    <button type="reset" class="pp-ld-btn-reset">
                        <span class="material-icons">clear</span> Clear
                    </button>
                    <button type="submit" class="pp-ld-btn-submit" id="pp-ld-submit-btn">
                        <span class="material-icons">save</span> Save Record
                    </button>
                </div>
            </form>
        </div>

    </div>{{-- /CARD 1 --}}


    {{-- ═══════════════════════════════════════════════════════════
         CARD 2 — RECORDS TABLE (separate container)
    ══════════════════════════════════════════════════════════════ --}}
    <div class="pp-ld-section" style="grid-column: 1 / -1; margin-top: 12px;">

        <div class="pp-ld-section-head">
            <div class="pp-ld-section-title">
                <span class="material-icons">list_alt</span>
                L&amp;D Records
                <span class="pp-ld-count" id="pp-ld-total-badge">{{ $ldRecords->count() }}</span>
            </div>
        </div>

        <div class="pp-ld-table-section">

            {{-- Filter Bar --}}
            <div class="pp-ld-filter-bar">
                <span class="pp-ld-filter-section-label">Filter:</span>
                <div class="pp-ld-filter-search-wrap">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <input type="text" id="pp-ld-search" class="pp-ld-filter-search"
                           placeholder="Search title or sponsor…" oninput="ppLdApplyFilters()">
                </div>
                <select id="pp-ld-filter-year" class="pp-ld-filter-select" onchange="ppLdApplyFilters()">
                    <option value="">All Years</option>
                </select>
                <select id="pp-ld-filter-division" class="pp-ld-filter-select" onchange="ppLdApplyFilters()">
                    <option value="">All Divisions</option>
                </select>
                <button class="pp-ld-filter-clear" onclick="ppLdClearFilters()" title="Clear filters">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    Clear
                </button>
                <span class="pp-ld-filter-count" id="pp-ld-filter-count"></span>
            </div>

            {{-- Bulk-action bar — visible only when rows are selected --}}
            <div class="pp-ld-bulk-bar" id="pp-ld-bulk-bar">
                <span class="pp-ld-bulk-count" id="pp-ld-bulk-count">0 selected</span>
                <button type="button" class="pp-ld-bulk-del-btn" onclick="ppLdBulkDelete()">
                    <span class="material-icons">delete_sweep</span>
                    Delete Selected
                </button>
                <button type="button" class="pp-ld-bulk-cancel-btn" onclick="ppLdClearSelection()">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    Deselect All
                </button>
            </div>

            {{-- Records table — always rendered; empty state toggled by JS --}}
            <div class="pp-ld-table-wrap" id="pp-ld-table-wrap" style="{{ $ldRecords->count() === 0 ? 'display:none;' : '' }}">
                <table class="pp-ld-table" id="pp-ld-records-table">
                    <thead>
                        <tr>
                            <th class="th-check">
                                <input type="checkbox" class="pp-ld-cb" id="pp-ld-select-all" title="Select all">
                            </th>
                            <th>#</th>
                            <th>Training Title</th>
                            <th>Training Sponsor</th>
                            <th>Date From</th>
                            <th>Date To</th>
                            <th>Division / Province</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="pp-ld-tbody">
                        @foreach($ldRecords->sortByDesc('date_from') as $i => $ld)
                            <tr class="pp-ld-row" data-row="{{ $i }}"
                                data-id="{{ $ld->id }}"
                                data-title="{{ $ld->title_of_learning_development }}"
                                data-sponsor="{{ $ld->conducted_sponsored_by ?? '' }}"
                                data-date-from="{{ $ld->date_from?->format('Y-m-d') ?? '' }}"
                                data-date-to="{{ $ld->date_to?->format('Y-m-d') ?? '' }}"
                                data-division="{{ $ld->division_province ?? '' }}">
                                <td class="td-check"><input type="checkbox" class="pp-ld-cb pp-ld-row-cb" data-id="{{ $ld->id }}"></td>
                                <td style="color:rgba(255,255,255,0.28);font-size:10.5px;" class="pp-ld-row-num">{{ $i + 1 }}</td>
                                <td class="td-title">{{ $ld->title_of_learning_development }}</td>
                                <td class="td-sponsor">{{ $ld->conducted_sponsored_by ?? '—' }}</td>
                                <td>{{ $ld->date_from?->format('m/d/Y') ?? '—' }}</td>
                                <td>{{ $ld->date_to?->format('m/d/Y')   ?? '—' }}</td>
                                <td style="color:rgba(255,255,255,0.55);font-size:11.5px;">{{ $ld->division_province ?? '—' }}</td>
                                <td>
                                    <div class="pp-ld-actions">
                                        <button type="button"
                                            class="pp-ld-btn-icon pp-ld-btn-edit"
                                            title="Edit"
                                            onclick="ppLdOpenEditFromRow(this.closest('tr'))">
                                            <span class="material-icons">edit</span>
                                        </button>
                                        <button type="button"
                                            class="pp-ld-btn-icon"
                                            title="Upload File"
                                            style="border-color:rgba(245,197,24,0.25);color:#f5c518;"
                                            data-key="ld_{{ $ld->id }}"
                                            data-label="L&amp;D — {{ Str::limit($ld->title_of_learning_development, 30) }}"
                                            data-sub="Learning &amp; Development"
                                            data-accept="*"
                                            data-type="Any"
                                            onclick="ppOpenUpload(this)">
                                            <span class="material-icons" style="font-size:14px;">upload_file</span>
                                        </button>
                                        <button type="button"
                                            class="pp-ld-btn-icon pp-ld-btn-del"
                                            title="Delete"
                                            onclick="ModalDelete(
                                                '{{ $isAdmin ? route('admin.learning-development.destroy', $ld->id) : route('employee.learning-development.destroy', $ld->id) }}',
                                                'Delete this record?',
                                                'This will permanently remove this L&amp;D record.'
                                            )">
                                            <span class="material-icons">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Empty state — shown when no rows exist, hidden by JS when rows are added --}}
            <div class="pp-ld-empty" id="pp-ld-empty" style="{{ $ldRecords->count() > 0 ? 'display:none;' : '' }}">
                <span class="material-icons">school</span>
                No learning &amp; development records yet.<br>
                Use the form above to add your first record.
            </div>

            {{-- Pagination --}}
            <div class="pp-ld-pagination" id="pp-ld-pagination">
                <button class="pp-ld-pg-btn" id="pp-ld-pg-prev" onclick="ppLdGoPage(ppLdState.page - 1)">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                    Back
                </button>
                <div id="pp-ld-pg-numbers" style="display:flex;align-items:center;gap:5px;"></div>
                <button class="pp-ld-pg-btn" id="pp-ld-pg-next" onclick="ppLdGoPage(ppLdState.page + 1)">
                    Next
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                </button>
                <span class="pp-ld-pg-info" id="pp-ld-pg-info"></span>
            </div>

        </div>{{-- /pp-ld-table-section --}}

    </div>{{-- /CARD 2 --}}


    {{-- ═══════════════════════════════════════════════════════════
         EDIT MODAL
    ══════════════════════════════════════════════════════════════ --}}
    <div class="pp-ld-modal-backdrop" id="pp-ld-edit-modal" onclick="ppLdBackdropClose(event,'pp-ld-edit-modal')">
        <div class="pp-ld-modal">
            <div class="pp-ld-modal-head">
                <div class="pp-ld-modal-head-title">
                    <span class="material-icons">edit</span>
                    Edit L&amp;D Record
                </div>
                <button type="button" class="pp-ld-modal-close" onclick="ppLdClose('pp-ld-edit-modal')">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
            <form method="POST" id="pp-ld-edit-form" action="">
                @csrf
                @method('PUT')
                <div class="pp-ld-modal-body">
                    <div class="pp-ld-form-grid">

                        <div class="pp-ld-fg span-2">
                            <label class="pp-ld-flabel">Name of Participant</label>
                            <input type="hidden" name="user_id"   value="{{ $user->id }}">
                            <input type="hidden" name="user_type" value="{{ $role }}">
                            <input type="text" class="pp-ld-finput" value="{{ $displayName }}" readonly>
                        </div>

                        <div class="pp-ld-fg span-2">
                            <label class="pp-ld-flabel">Training Title <span class="req">*</span></label>
                            <textarea name="title_of_learning_development" id="pp-ld-edit-title"
                                      class="pp-ld-ftextarea" required rows="2"></textarea>
                        </div>

                        <div class="pp-ld-fg">
                            <label class="pp-ld-flabel">Training Sponsor</label>
                            <input type="text" name="conducted_sponsored_by" id="pp-ld-edit-sponsor" class="pp-ld-finput">
                        </div>

                        <div class="pp-ld-fg">
                            <label class="pp-ld-flabel">Date From</label>
                            <input type="date" name="date_from" id="pp-ld-edit-date-from" class="pp-ld-finput">
                        </div>
                        <div class="pp-ld-fg">
                            <label class="pp-ld-flabel">Date To</label>
                            <input type="date" name="date_to" id="pp-ld-edit-date-to" class="pp-ld-finput">
                        </div>

                        <div class="pp-ld-fg span-2">
                            <label class="pp-ld-flabel">Division / Province</label>
                            <input type="text" name="division_province" id="pp-ld-edit-division" class="pp-ld-finput">
                        </div>

                    </div>
                </div>
                <div class="pp-ld-modal-foot">
                    <button type="button" class="pp-ld-btn pp-ld-btn-cancel" onclick="ppLdClose('pp-ld-edit-modal')">Cancel</button>
                    <button type="button" class="pp-ld-btn pp-ld-btn-save" onclick="ppLdSubmitEdit()">
                        <span class="material-icons">save</span>
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
/* ── ES5 polyfills ── */
if (!Array.prototype.find) {
    Array.prototype.find = function(cb) {
        for (var i = 0; i < this.length; i++) { if (cb(this[i], i, this)) return this[i]; }
    };
}
if (!Array.prototype.findIndex) {
    Array.prototype.findIndex = function(cb) {
        for (var i = 0; i < this.length; i++) { if (cb(this[i], i, this)) return i; }
        return -1;
    };
}
if (!Array.prototype.includes) {
    Array.prototype.includes = function(v) { return this.indexOf(v) !== -1; };
}
if (!String.prototype.includes) {
    String.prototype.includes = function(v) { return this.indexOf(v) !== -1; };
}
</script>
<script>
/* ES5 polyfills for Array.prototype.find and Array.prototype.findIndex */
if (!Array.prototype.find) {
    Array.prototype.find = function(cb) {
        for (var i = 0; i < this.length; i++) { if (cb(this[i], i, this)) return this[i]; }
        return undefined;
    };
}
if (!Array.prototype.findIndex) {
    Array.prototype.findIndex = function(cb) {
        for (var i = 0; i < this.length; i++) { if (cb(this[i], i, this)) return i; }
        return -1;
    };
}
if (!Array.prototype.includes) {
    Array.prototype.includes = function(val) { return this.indexOf(val) !== -1; };
}
</script>
<script>
    (function () {
        var baseEditUrl = @json($isAdmin ? url('admin/learning-development') : url('employee/learning-development'));
        var storeUrl    = @json(route($ldStoreRoute));
        var destroyBase = @json($isAdmin ? url('admin/learning-development') : url('employee/learning-development'));

        /* ── Pagination state ── */
        var PER_PAGE = 15;
        window.ppLdState = { page: 1 };

        /* ── Helper: re-number visible rows ── */
        function ppLdRenumber() {
            var rows = document.querySelectorAll('#pp-ld-tbody .pp-ld-row');
            rows.forEach(function (row, idx) {
                var numCell = row.querySelector('.pp-ld-row-num');
                if (numCell) numCell.textContent = idx + 1;
            });
        }

        /* ── Helper: update total badge ── */
        function ppLdUpdateBadge() {
            var count = document.querySelectorAll('#pp-ld-tbody .pp-ld-row').length;
            var badge = document.getElementById('pp-ld-total-badge');
            if (badge) badge.textContent = count;

            var wrap  = document.getElementById('pp-ld-table-wrap');
            var empty = document.getElementById('pp-ld-empty');
            if (wrap)  wrap.style.display  = count > 0 ? '' : 'none';
            if (empty) empty.style.display = count > 0 ? 'none' : '';
        }

        /* ── Format a date string yyyy-mm-dd → mm/dd/yyyy ── */
        function fmtDate(val) {
            if (!val) return '—';

            // Strip time portion if ISO string (e.g. "2025-05-05T00:00:00.000000Z")
            var clean = val.split('T')[0];

            // Now clean should be "yyyy-mm-dd"
            var p = clean.split('-');
            if (p.length !== 3) return val;

            var year  = p[0];
            var month = p[1];
            var day   = p[2];

            // Validate it looks like a real date
            if (year.length !== 4 || !month || !day) return val;

            return month + '/' + day + '/' + year;
        }

        /* ── Build a <tr> from field values ── */
        function ppLdBuildRow(data) {
            var idx  = document.querySelectorAll('#pp-ld-tbody .pp-ld-row').length + 1;
            var delRoute = destroyBase + '/' + data.id;
            var tr = document.createElement('tr');
            tr.className = 'pp-ld-row';
            tr.setAttribute('data-id', data.id);
            tr.setAttribute('data-title', data.title_of_learning_development || '');
            tr.setAttribute('data-sponsor', data.conducted_sponsored_by || '');
            tr.setAttribute('data-date-from', data.date_from || '');
            tr.setAttribute('data-date-to', data.date_to || '');
            tr.setAttribute('data-division', data.division_province || '');
            tr.innerHTML =
                '<td class="td-check"><input type="checkbox" class="pp-ld-cb pp-ld-row-cb" data-id="' + data.id + '"></td>' +
                '<td style="color:rgba(255,255,255,0.28);font-size:10.5px;" class="pp-ld-row-num">' + idx + '</td>' +
                '<td class="td-title">'  + (data.title_of_learning_development || '—') + '</td>' +
                '<td class="td-sponsor">'+ (data.conducted_sponsored_by || '—') + '</td>' +
                '<td>' + fmtDate(data.date_from) + '</td>' +
                '<td>' + fmtDate(data.date_to)   + '</td>' +
                '<td style="color:rgba(255,255,255,0.55);font-size:11.5px;">' + (data.division_province || '—') + '</td>' +
                '<td><div class="pp-ld-actions">' +
                    '<button type="button" class="pp-ld-btn-icon pp-ld-btn-edit" title="Edit" onclick="ppLdOpenEditFromRow(this.closest(\'tr\'))">' +
                        '<span class="material-icons">edit</span>' +
                    '</button>' +
                    '<button type="button" class="pp-ld-btn-icon pp-ld-btn-del" title="Delete" ' +
                        'onclick="ModalDelete(\'' + delRoute + '\',\'Delete this record?\',\'This will permanently remove this L&amp;D record.\')">' +
                        '<span class="material-icons">delete</span>' +
                    '</button>' +
                '</div></td>';
            return tr;
        }

        function ppLdRefreshTable() {
            ppLdUpdateBadge();
            ppLdPopulateFilters();
            ppLdRenderPagination();
        }

        /* ── AJAX submit: Add form ── */
        var addForm = document.getElementById('pp-ld-add-form');
        if (addForm) {
            addForm.addEventListener('submit', function (e) {
                e.preventDefault();
                var btn = document.getElementById('pp-ld-submit-btn');
                if (btn) { btn.disabled = true; btn.style.opacity = '0.6'; }

                var fd = new FormData(addForm);
                fetch(storeUrl, {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    body: fd,
                })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data && data.id) {
                        var tbody = document.getElementById('pp-ld-tbody');
                        tbody.prepend(ppLdBuildRow(data));
                        ppLdRenumber();
                        ppLdRefreshTable();
                        addForm.reset();
                    }
                })
                .catch(function (err) { console.error('Save failed:', err); })
                .finally(function () {
                    if (btn) { btn.disabled = false; btn.style.opacity = ''; }
                });
            });
        }

        /* ── AJAX submit: Edit form ── */
        window.ppLdSubmitEdit = function () {
            var form = document.getElementById('pp-ld-edit-form');
            var fd   = new FormData(form);
            fd.set('_method', 'PUT');

            fetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                body: fd,
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data && data.id) {
                    var row = document.querySelector('#pp-ld-tbody tr[data-id="' + data.id + '"]');
                    if (row) {
                        var newRow = ppLdBuildRow(data);
                        row.replaceWith(newRow);
                    }
                    ppLdClose('pp-ld-edit-modal');
                    ppLdRefreshTable();
                }
            })
            .catch(function (err) { console.error('Update failed:', err); });
        };

        /* ── Open edit modal from row data-attributes ── */
        window.ppLdOpenEditFromRow = function (row) {
            var id      = row.dataset.id;
            var form    = document.getElementById('pp-ld-edit-form');
            form.action = baseEditUrl + '/' + id;

            document.getElementById('pp-ld-edit-title').value     = row.dataset.title    || '';
            document.getElementById('pp-ld-edit-sponsor').value   = row.dataset.sponsor  || '';
            document.getElementById('pp-ld-edit-date-from').value = row.dataset.dateFrom || '';
            document.getElementById('pp-ld-edit-date-to').value   = row.dataset.dateTo   || '';
            document.getElementById('pp-ld-edit-division').value  = row.dataset.division || '';

            document.getElementById('pp-ld-edit-modal').classList.add('active');
            document.body.style.overflow = 'hidden';
        };

        /* ── Kept for backward compat (called from old onclick) ── */
        window.ppLdOpenEdit = function (data) {
            var form    = document.getElementById('pp-ld-edit-form');
            form.action = baseEditUrl + '/' + data.id;

            document.getElementById('pp-ld-edit-title').value     = data.title_of_learning_development || '';
            document.getElementById('pp-ld-edit-sponsor').value   = data.conducted_sponsored_by || '';
            document.getElementById('pp-ld-edit-date-from').value = data.date_from || '';
            document.getElementById('pp-ld-edit-date-to').value   = data.date_to   || '';
            document.getElementById('pp-ld-edit-division').value  = data.division_province || '';

            document.getElementById('pp-ld-edit-modal').classList.add('active');
            document.body.style.overflow = 'hidden';
        };

        window.ppLdClose = function (id) {
            document.getElementById(id).classList.remove('active');
            if (!document.querySelector('.pp-ld-modal-backdrop.active, .pp-modal-backdrop.active, #pp-avatar-modal.active')) {
                document.body.style.overflow = '';
            }
        };

        window.ppLdBackdropClose = function (e, id) {
            if (e.target === document.getElementById(id)) ppLdClose(id);
        };

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.pp-ld-modal-backdrop.active').forEach(function (m) {
                    ppLdClose(m.id);
                });
            }
        });

        /* ── Pagination ── */
        function ppLdRenderPagination() {
            var allRows = document.querySelectorAll('#pp-ld-tbody .pp-ld-row');
            if (!allRows.length) return;

            var rows  = [].slice.call(allRows).filter(function (r) { return !r.classList.contains('pp-ld-filtered-hide'); });
            var total = rows.length;
            var pages = Math.max(1, Math.ceil(total / PER_PAGE));
            var page  = ppLdState.page;

            if (page < 1) page = 1;
            if (page > pages) page = pages;
            ppLdState.page = page;

            // Hide all rows first (both filtered-out and out-of-page ones)
            allRows.forEach(function (row) { row.style.display = 'none'; });
            // Show only the current page's non-filtered rows
            rows.forEach(function (row, idx) {
                if (idx >= (page - 1) * PER_PAGE && idx < page * PER_PAGE) {
                    row.style.display = '';
                }
            });

            var prevBtn = document.getElementById('pp-ld-pg-prev');
            var nextBtn = document.getElementById('pp-ld-pg-next');
            if (prevBtn) prevBtn.disabled = page <= 1;
            if (nextBtn) nextBtn.disabled = page >= pages;

            var numWrap = document.getElementById('pp-ld-pg-numbers');
            if (!numWrap) return;
            numWrap.innerHTML = '';

            function makePill(n) {
                var btn = document.createElement('button');
                btn.className = 'pp-ld-pg-num' + (n === page ? ' active' : '');
                btn.textContent = n;
                btn.onclick = function () { ppLdGoPage(n); };
                return btn;
            }
            function makeDots() {
                var s = document.createElement('span');
                s.className = 'pp-ld-pg-dots';
                s.textContent = '…';
                return s;
            }

            if (pages <= 7) {
                for (var i = 1; i <= pages; i++) numWrap.appendChild(makePill(i));
            } else {
                numWrap.appendChild(makePill(1));
                if (page > 3) numWrap.appendChild(makeDots());
                for (var j = Math.max(2, page - 1); j <= Math.min(pages - 1, page + 1); j++) {
                    numWrap.appendChild(makePill(j));
                }
                if (page < pages - 2) numWrap.appendChild(makeDots());
                numWrap.appendChild(makePill(pages));
            }

            var infoEl = document.getElementById('pp-ld-pg-info');
            if (infoEl) {
                var from = (page - 1) * PER_PAGE + 1;
                var to   = Math.min(page * PER_PAGE, total);
                infoEl.textContent = total > 0 ? from + '–' + to + ' of ' + total : '';
            }

            var paginationBar = document.getElementById('pp-ld-pagination');
            if (paginationBar) paginationBar.style.display = pages <= 1 ? 'none' : '';
        }

        window.ppLdGoPage = function (n) {
            ppLdState.page = n;
            ppLdRenderPagination();
        };

        /* ── Filter logic ── */
        function ppLdPopulateFilters() {
            var rows = document.querySelectorAll('#pp-ld-tbody .pp-ld-row');
            var years = new Set(), divisions = new Set();
            rows.forEach(function (row) {
                var cells = row.querySelectorAll('td');
                // cols: #(0), title(1), sponsor(2), dateFrom(3), dateTo(4), division(5), actions(6)
                var df  = cells[3] ? cells[3].textContent.trim() : '';
                if (df && df !== '—') {
                    var yr = df.split('/')[2];
                    if (yr) years.add(yr.trim());
                }
                var div = cells[5] ? cells[5].textContent.trim() : '';
                if (div && div !== '—') divisions.add(div.trim());
            });

            var yearSel = document.getElementById('pp-ld-filter-year');
            var divSel  = document.getElementById('pp-ld-filter-division');
            if (!yearSel || !divSel) return;

            var curYear = yearSel.value, curDiv = divSel.value;
            yearSel.innerHTML = '<option value="">All Years</option>';
            divSel.innerHTML  = '<option value="">All Divisions</option>';

            [].slice.call(years).sort().reverse().forEach(function (y) {
                var o = document.createElement('option');
                o.value = y; o.textContent = y;
                if (y === curYear) o.selected = true;
                yearSel.appendChild(o);
            });
            [].slice.call(divisions).sort().forEach(function (d) {
                var o = document.createElement('option');
                o.value = d; o.textContent = d;
                if (d === curDiv) o.selected = true;
                divSel.appendChild(o);
            });
        }

        window.ppLdApplyFilters = function () {
            var search   = ((document.getElementById('pp-ld-search') ? document.getElementById('pp-ld-search').value : '') || '').toLowerCase().trim();
            var year     = (document.getElementById('pp-ld-filter-year') ? document.getElementById('pp-ld-filter-year').value : '')   || '';
            var division = (document.getElementById('pp-ld-filter-division') ? document.getElementById('pp-ld-filter-division').value : '') || '';
            var rows     = document.querySelectorAll('#pp-ld-tbody .pp-ld-row');
            var visible  = 0;

            rows.forEach(function (row) {
                var cells   = row.querySelectorAll('td');
                var title   = cells[1] ? cells[1].textContent.toLowerCase() : '';
                var sponsor = cells[2] ? cells[2].textContent.toLowerCase() : '';
                var df      = cells[3] ? cells[3].textContent.trim() : '';
                var divText = cells[5] ? cells[5].textContent.trim() : '';

                var matchSearch   = !search   || (title.indexOf(search) !== -1) || (sponsor.indexOf(search) !== -1);
                var matchYear     = !year     || (df.split('/')[2] || '').trim() === year;
                var matchDivision = !division || divText === division;

                var show = matchSearch && matchYear && matchDivision;
                row.classList.toggle('pp-ld-filtered-hide', !show);
                if (show) visible++;
            });

            var countEl = document.getElementById('pp-ld-filter-count');
            if (countEl) countEl.textContent = (search || year || division) ? visible + ' result' + (visible !== 1 ? 's' : '') : '';

            ppLdState.page = 1;
            ppLdRenderPagination();
        };

        window.ppLdClearFilters = function () {
            var s = document.getElementById('pp-ld-search');
            var y = document.getElementById('pp-ld-filter-year');
            var d = document.getElementById('pp-ld-filter-division');
            if (s) s.value = '';
            if (y) y.value = '';
            if (d) d.value = '';
            ppLdApplyFilters();
        };

        /* ── Select-all checkbox ── */
        document.addEventListener('change', function (e) {
            if (e.target && e.target.id === 'pp-ld-select-all') {
                var checked = e.target.checked;
                document.querySelectorAll('#pp-ld-tbody .pp-ld-row-cb').forEach(function (cb) {
                    cb.checked = checked;
                    cb.closest('tr').classList.toggle('pp-ld-selected', checked);
                });
                ppLdUpdateBulkBar();
            }
        });

        /* ── Row checkbox ── */
        document.addEventListener('change', function (e) {
            if (e.target && e.target.classList.contains('pp-ld-row-cb')) {
                e.target.closest('tr').classList.toggle('pp-ld-selected', e.target.checked);
                var all  = document.querySelectorAll('#pp-ld-tbody .pp-ld-row-cb');
                var chkd = document.querySelectorAll('#pp-ld-tbody .pp-ld-row-cb:checked');
                var sa   = document.getElementById('pp-ld-select-all');
                if (sa) {
                    sa.checked       = chkd.length === all.length && all.length > 0;
                    sa.indeterminate = chkd.length > 0 && chkd.length < all.length;
                }
                ppLdUpdateBulkBar();
            }
        });

        function ppLdUpdateBulkBar() {
            var count   = document.querySelectorAll('#pp-ld-tbody .pp-ld-row-cb:checked').length;
            var bar     = document.getElementById('pp-ld-bulk-bar');
            var countEl = document.getElementById('pp-ld-bulk-count');
            if (bar)     bar.classList.toggle('visible', count > 0);
            if (countEl) countEl.textContent = count + ' selected';
        }

        window.ppLdClearSelection = function () {
            document.querySelectorAll('#pp-ld-tbody .pp-ld-row-cb').forEach(function (cb) {
                cb.checked = false;
                cb.closest('tr').classList.remove('pp-ld-selected');
            });
            var sa = document.getElementById('pp-ld-select-all');
            if (sa) { sa.checked = false; sa.indeterminate = false; }
            ppLdUpdateBulkBar();
        };

        window.ppLdBulkDelete = function () {
    var ids = [].slice.call(document.querySelectorAll('#pp-ld-tbody .pp-ld-row-cb:checked'))
                  .map(function (cb) { return cb.dataset.id; });
    if (!ids.length) return;

    var count = ids.length;
    var modal = document.getElementById('pp-bulk-confirm-modal');
    document.getElementById('pp-bulk-confirm-title').textContent =
        'Delete ' + count + ' record' + (count > 1 ? 's' : '') + '?';
    document.getElementById('pp-bulk-confirm-msg').textContent =
        'This will permanently remove ' + (count > 1 ? 'these ' + count + ' L&D records' : 'this L&D record') + '. This action cannot be undone.';

    var confirmBtn = document.getElementById('pp-bulk-confirm-btn');
    confirmBtn.onclick = function () {
        ppBulkConfirmClose();
        ppLdDoBulkDelete(ids);
    };

    modal.style.display = 'flex';
    document.body.style.overflow = 'hidden';
};

window.ppBulkConfirmClose = function () {
    var modal = document.getElementById('pp-bulk-confirm-modal');
    if (modal) modal.style.display = 'none';
    if (!document.querySelector('.pp-modal-backdrop.active, #pp-upload-modal.active, #pp-file-modal.active, #pp-avatar-modal.active, .pp-ld-modal-backdrop.active')) {
        document.body.style.overflow = '';
    }
};

var bulkConfirmModal = document.getElementById('pp-bulk-confirm-modal');
if (bulkConfirmModal) {
    bulkConfirmModal.addEventListener('click', function (e) {
        if (e.target === this) ppBulkConfirmClose();
    });
}

function ppLdDoBulkDelete(ids) {
    var csrfMeta  = document.querySelector('meta[name="csrf-token"]');
    var csrfInput = document.querySelector('input[name="_token"]');
    var csrfToken = csrfMeta  ? csrfMeta.content
                  : csrfInput ? csrfInput.value
                  : '';

    var bulkUrl = destroyBase + '/bulk-delete';

    var delBtn = document.querySelector('.pp-ld-bulk-del-btn');
    if (delBtn) { delBtn.disabled = true; delBtn.style.opacity = '0.6'; }

    fetch(bulkUrl, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
        },
        body: JSON.stringify({ ids: ids }),
    })
    .then(function (res) {
        if (!res.ok) {
            return res.json().then(function (err) { throw err; });
        }
        return res.json();
    })
    .then(function () {
        ids.forEach(function (id) {
            var row = document.querySelector('#pp-ld-tbody tr[data-id="' + id + '"]');
            if (row) row.remove();
        });
        ppLdClearSelection();
        ppLdRenumber();
        ppLdRefreshTable();

        if (typeof Modal !== 'undefined' && typeof Modal.success === 'function') {
            Modal.success({
                title:   'Deleted Successfully',
                message: ids.length + ' L&D record' + (ids.length > 1 ? 's have' : ' has') + ' been permanently deleted.',
            });
        }
    })
    .catch(function (err) {
        console.error('Bulk delete failed:', err);
        if (typeof Modal !== 'undefined' && typeof Modal.error === 'function') {
            Modal.error({
                title:   'Delete Failed',
                message: err.message || 'Server error. Please try again.',
            });
        } else {
            alert('Delete failed: ' + (err.message || 'Server error. Please try again.'));
        }
    })
    .finally(function () {
        if (delBtn) { delBtn.disabled = false; delBtn.style.opacity = ''; }
    });
}

        document.addEventListener('DOMContentLoaded', function () {
            ppLdPopulateFilters();
            ppLdRenderPagination();
            ppLdUpdateBadge();
        });
        if (document.readyState !== 'loading') {
            ppLdPopulateFilters();
            ppLdRenderPagination();
            ppLdUpdateBadge();
        }

    }());
    </script>



</div>
</div>{{-- /.pp-content-wrap --}}


{{-- ══ Edit Profile Modal ══ --}}
<div id="pp-modal" class="pp-modal-backdrop" onclick="ppBackdrop(event)">
    <div class="pp-modal-box">

        <div class="pp-modal-head">
            <div class="pp-modal-head-left">
                <span class="pp-modal-title">Edit User</span>
                @if($role === 'admin')
                    <span class="pp-modal-role-badge admin">Admin</span>
                @else
                    <span class="pp-modal-role-badge employee">Employee</span>
                @endif
            </div>
            <button class="pp-modal-close" onclick="closeProfileModal()">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        <div class="pp-modal-body">
            <form id="pp-form" action="{{ route($updateRoute) }}" method="POST" enctype="multipart/form-data">
                @csrf @method('PUT')
                <div class="pp-form-grid">

                    <div class="pp-fgroup pp-fgroup-full">
                        <label>Full Name <span class="pp-req">*</span></label>
                        <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}" placeholder="Enter full name">
                        @error('full_name')<div class="pp-ferr">{{ $message }}</div>@enderror
                    </div>

                    <div class="pp-fgroup">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="email@example.com">
                        @error('email')<div class="pp-ferr">{{ $message }}</div>@enderror
                    </div>

                    <div class="pp-fgroup">
                        <label>Phone Number</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" placeholder="09XXXXXXXXX">
                    </div>

                    <div class="pp-fgroup">
                        <label>Gender</label>
                        <select name="gender">
                            <option value="">— Select —</option>
                            <option value="Male"   {{ old('gender', $user->gender ?? '') === 'Male'   ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', $user->gender ?? '') === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other"  {{ old('gender', $user->gender ?? '') === 'Other'  ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="pp-fgroup">
                        <label>Department</label>
                        <select name="department_id">
                            <option value="">— Select Department —</option>
                            @foreach(\App\Models\Department::orderBy('name')->get() as $dept)
                                <option value="{{ $dept->id }}"
                                    {{ old('department_id', $user->department_id ?? '') == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @php
                        $allPositions = \App\Models\Position::where('status','active')
                            ->orderBy('name')
                            ->get(['id','department_id','name'])
                            ->groupBy('department_id')
                            ->map(fn($g) => $g->pluck('name')->values())
                            ->toArray();
                    @endphp
                    <div class="pp-fgroup pp-fgroup-full">
                        <label>Position</label>
                        <select name="position" id="pp-pos-select">
                            <option value="">— Select a Department first —</option>
                        </select>
                    </div>
                    <script>
                        window._ppPos     = @json($allPositions);
                        window._ppCurPos  = @json(old('position', $user->position ?? ''));
                        window._ppCurDept = @json((string)(old('department_id', $user->department_id ?? '')));
                    </script>

                    <div class="pp-fgroup pp-fgroup-full">
                        <label>Status <span class="pp-req">*</span></label>
                        <select name="status">
                            <option value="active"   {{ old('status', $user->status ?? 'active') === 'active'   ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $user->status ?? 'active') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                    </div>

                    <div class="pp-pw-section-label">
                        <span>Change Password</span>
                        <small>&nbsp;leave blank to keep current</small>
                    </div>

                    <div class="pp-fgroup pp-fgroup-full">
                        <label>New Password</label>
                        <input type="password" name="password" placeholder="New password">
                        @error('password')<div class="pp-ferr">{{ $message }}</div>@enderror
                    </div>

                    <div class="pp-fgroup pp-fgroup-full">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" placeholder="Repeat password">
                    </div>

                </div>
            </form>
        </div>

        <div class="pp-modal-foot">
            <button class="pp-cancel-btn" onclick="closeProfileModal()">Cancel</button>
            <button class="pp-save-btn" onclick="document.getElementById('pp-form').submit()">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                Save Changes
            </button>
        </div>

    </div>
</div>

<script>
    function openProfileModal()  {
        document.getElementById('pp-modal').classList.add('active');
        document.body.style.overflow = 'hidden';
    }
    function closeProfileModal() {
        document.getElementById('pp-modal').classList.remove('active');
        if (!document.querySelector('.pp-modal-backdrop.active, #pp-upload-modal.active, #pp-file-modal.active')) {
            document.body.style.overflow = '';
        }
    }
    function ppBackdrop(e) { if (e.target === document.getElementById('pp-modal')) closeProfileModal(); }
    document.addEventListener('keydown', function(e) { if (e.key === 'Escape') { closeProfileModal(); (typeof ppCloseUpload === 'function' && ppCloseUpload()); (typeof ppCloseFileModal === 'function' && ppCloseFileModal()); } });

    // ── Global modal notifications (replaces inline pp-alert divs) ──
    document.addEventListener('DOMContentLoaded', function () {
        @if(session('success'))
            Modal.success({
                title:   'Profile Updated',
                message: '{{ session('success') }}',
            });
        @elseif($errors->any())
            Modal.error({
                title:   'Please fix the following errors',
                message: '{!! implode('<br>', $errors->all()) !!}',
            });
            // Re-open the edit modal so the user can correct the fields
            openProfileModal();
        @endif
    });

    var jsCatMap = {
        personal:    ['pds','wes'],
        financial:   ['saln'],
        performance: ['ipcr','ld','fts'],
        leave:       ['leave','elc'],
        legal:       ['sworn','odp'],
    };
    function ppResolveCategory(cell) {
        var phpCat = (cell.dataset.category || 'all').toLowerCase();
        if (phpCat !== 'all') return phpCat;
        var name = (cell.dataset.key || '').toLowerCase().trim();
        for (var cat in jsCatMap) {
            var keys = jsCatMap[cat];
            for (var i = 0; i < keys.length; i++) {
                if (name === keys[i] || name.startsWith(keys[i])) return cat;
            }
        }
        return 'all';
    }
    function ppFilter(cat, btn) {
        document.querySelectorAll('.pp-tab').forEach(function(t) { t.classList.remove('active'); });
        btn.classList.add('active');
        document.querySelectorAll('.pp-fcell').forEach(function(c) {
            var show = (cat === 'all' || ppResolveCategory(c) === cat);
            c.classList.toggle('pp-hidden', !show);
        });
    }

    window.ppTogglePassword = function(btn) {
        var dots   = document.getElementById('pp-pw-dots');
        var text   = document.getElementById('pp-pw-text');
        var label  = document.getElementById('pp-pw-label');
        var eyeOn  = document.getElementById('pp-pw-eye');
        var eyeOff = document.getElementById('pp-pw-eye-off');
        var isHidden = dots.style.display !== 'none';
        if (isHidden) {
            dots.style.display='none'; text.style.display='inline';
            eyeOn.style.display='none'; eyeOff.style.display='block';
            label.textContent='Hide'; btn.classList.add('hiding');
        } else {
            dots.style.display='inline'; text.style.display='none';
            eyeOn.style.display='block'; eyeOff.style.display='none';
            label.textContent='View'; btn.classList.remove('hiding');
        }
    };

    /* ── Position dropdown driven by department selection ── */
    (function () {
        var posMap    = window._ppPos     || {};
        var curPos    = window._ppCurPos  || '';
        var curDeptId = window._ppCurDept || '';

        var deptSel = document.querySelector('#pp-form select[name="department_id"]');
        var posSel  = document.getElementById('pp-pos-select');

        if (!deptSel || !posSel) return;

        function populate(deptId) {
            var id        = String(deptId || '');
            var positions = posMap[id] || [];
            posSel.innerHTML = '';

            var blank = document.createElement('option');
            blank.value = '';
            blank.textContent = positions.length ? '— Select Position —' : '— No positions for this department —';
            posSel.appendChild(blank);

            positions.forEach(function(name) {
                var opt = document.createElement('option');
                opt.value = name;
                opt.textContent = name;
                if (name === curPos) opt.selected = true;
                posSel.appendChild(opt);
            });
        }

        deptSel.addEventListener('change', function() { populate(this.value); });
        populate(curDeptId || deptSel.value);
    }());
</script>
<script>function ppFrameLoaded() {}</script>

{{-- ══ Hover Preview Card ══ --}}
<div id="pp-hover-preview">
    <div class="pp-hp-box">
        <div class="pp-hp-preview-area" id="pp-hp-preview-area">
            <div class="pp-hp-preview-bg" id="pp-hp-preview-bg"></div>
            <div class="pp-hp-preview-icon" id="pp-hp-preview-icon">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                <span class="pp-hp-preview-icon-type" id="pp-hp-preview-type"></span>
            </div>
            <div class="pp-hp-preview-label" id="pp-hp-preview-label"></div>
            <div class="pp-hp-preview-hint">Hover · click ··· for options</div>
        </div>
        <div class="pp-hp-footer">
            <div class="pp-hp-footer-icon" id="pp-hp-icon"></div>
            <div class="pp-hp-footer-info">
                <div class="pp-hp-footer-name" id="pp-hp-name"></div>
                <div class="pp-hp-footer-sub"  id="pp-hp-sub"></div>
            </div>
            <span class="pp-hp-type-badge" id="pp-hp-type"></span>
        </div>
    </div>
</div>

{{-- ══ Full-Content File Preview Modal ══ --}}
<div id="pp-file-modal" onclick="ppFileModalBackdrop(event)">
    <div class="pp-file-modal-box">
        <div class="pp-file-modal-head">
            <div class="pp-file-modal-icon" id="pp-fm-icon"></div>
            <div class="pp-file-modal-titles">
                <div class="pp-file-modal-title" id="pp-fm-title"></div>
                <div class="pp-file-modal-sub"   id="pp-fm-sub"></div>
            </div>
            <div class="pp-file-modal-actions">
                <a class="pp-file-modal-btn pp-file-modal-btn-outline" id="pp-fm-edit" href="#" target="_blank">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    Edit
                </a>
                <a class="pp-file-modal-btn pp-file-modal-btn-primary" id="pp-fm-dl" href="#" download>
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Download
                </a>
                <button class="pp-file-modal-close" onclick="ppCloseFileModal()">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
        </div>
        <div class="pp-file-modal-body">
            <div class="pp-file-modal-loading" id="pp-fm-loading">
                <div class="pp-file-modal-spinner"></div>
                <span>Loading preview…</span>
            </div>
            <iframe 
    class="pp-file-modal-frame" 
    id="pp-fm-frame" 
    src="about:blank" 
    onload="ppFrameLoaded()"
    onerror="ppFrameError()"
    allow="accelerometer; camera; clipboard-read; clipboard-write; encrypted-media; fullscreen; geolocation; gyroscope; magnetometer; microphone; midi; payment; picture-in-picture"
    title="Document Preview">
</iframe>
        </div>
    </div>
</div>

<script>
    var ppHp = document.getElementById('pp-hover-preview');
    var ppHpTimer = null, ppHpCurrent = null;

    window.ppHoverShow = function(e, item) {
        var url = item.dataset.url;
        if (!url) return;
        clearTimeout(ppHpTimer);
        ppHpTimer = setTimeout(function() {
            if (item.querySelector('.pp-sb-dropdown.open')) return;
            ppHpCurrent = item;
            var type = item.dataset.type.toLowerCase();
            document.getElementById('pp-hp-icon').textContent = item.dataset.icon;
            document.getElementById('pp-hp-name').textContent = item.dataset.name;
            document.getElementById('pp-hp-sub').textContent  = item.dataset.sub;
            document.getElementById('pp-hp-type').textContent = item.dataset.type;
            var colorMap = {
                xlsx:{ bg:'linear-gradient(145deg,#22c55e,#15803d)', fg:'rgba(22,101,52,0.25)', text:'#22c55e' },
                xls: { bg:'linear-gradient(145deg,#22c55e,#15803d)', fg:'rgba(22,101,52,0.25)', text:'#22c55e' },
                docx:{ bg:'linear-gradient(145deg,#60a5fa,#2563eb)', fg:'rgba(37,99,235,0.2)',  text:'#3b82f6' },
                doc: { bg:'linear-gradient(145deg,#60a5fa,#2563eb)', fg:'rgba(37,99,235,0.2)',  text:'#3b82f6' },
                pdf: { bg:'linear-gradient(145deg,#f87171,#dc2626)', fg:'rgba(220,38,38,0.2)',  text:'#ef4444' },
            };
            var c = colorMap[type] || { bg:'linear-gradient(145deg,#a78bfa,#7c3aed)', fg:'rgba(124,58,237,0.2)', text:'#8b5cf6' };
            document.getElementById('pp-hp-preview-area').style.background = c.fg;
            document.getElementById('pp-hp-preview-bg').style.color = c.text;
            document.getElementById('pp-hp-preview-icon').style.background = c.bg;
            document.getElementById('pp-hp-preview-type').textContent  = item.dataset.type;
            document.getElementById('pp-hp-preview-label').textContent = item.dataset.sub;
            var rect = item.getBoundingClientRect();
            var left = rect.left - 270 - 12, top = rect.top + rect.height/2 - 115;
            if (left < 8) left = rect.right + 12;
            if (top + 230 > window.innerHeight - 8) top = window.innerHeight - 230 - 8;
            if (top < 8) top = 8;
            ppHp.style.left = left + 'px'; ppHp.style.top = top + 'px';
            ppHp.classList.add('visible');
        }, 250);
    };
    window.ppHoverHide = function() {
        clearTimeout(ppHpTimer);
        ppHpTimer = setTimeout(function() { ppHp.classList.remove('visible'); ppHpCurrent = null; }, 120);
    };

    window.ppToggleDots = function(e, btn) {
        e.stopPropagation();
        var item = btn.closest('.pp-sb-item');
        var dropdown = item.querySelector('.pp-sb-dropdown');
        var isOpen = dropdown.classList.contains('open');
        ppCloseAllDots();
        if (!isOpen) { dropdown.classList.add('open'); item.classList.add('pp-dots-open'); }
    };
    window.ppCloseAllDots = function() {
        document.querySelectorAll('.pp-sb-dropdown.open').forEach(function(d) { d.classList.remove('open'); });
        document.querySelectorAll('.pp-sb-item.pp-dots-open').forEach(function(i) { i.classList.remove('pp-dots-open'); });
    };
    document.addEventListener('click', function(e) { if (!e.target.closest('.pp-sb-item')) ppCloseAllDots(); });

    window.ppFileAction = function(action, item) {
        ppCloseAllDots();
        if (action === 'edit') { 
            // Open user's personal template
            if (item.dataset.editor) { 
                window.open(item.dataset.editor, '_blank'); 
            } else {
                alert('No template found for this type. Please upload one first.');
            }
            return; 
        }
        if (action === 'view') ppOpenFileModal({ url: item.dataset.url, file: item.dataset.file, editor: item.dataset.editor, viewer: item.dataset.viewer, name: item.dataset.name, sub: item.dataset.sub, type: item.dataset.type, icon: item.dataset.icon, bgColor: item.dataset.bg });
    };

    // ── User Template Management ─────────────────────────────────────────────

    window.ppUploadTemplate = function(templateKey) {
        // Trigger file input for template upload
        var input = document.createElement('input');
        input.type = 'file';
        input.accept = getTemplateAccept(templateKey);
        input.onchange = function(e) {
            var file = e.target.files[0];
            if (file) {
                // Upload functionality removed
                alert('Template upload is not available.');
            }
        };
        input.click();
    };

    window.ppDeleteTemplate = function(templateKey) {
        alert('Template delete is not available.');
    };

    function getTemplateAccept(templateKey) {
        // Return appropriate file types for each template
        var acceptMap = {
            'PDS': '.xlsx,.xls',
            'WES': '.xlsx,.xls',
            'SALN-1A': '.docx,.doc',
            'SALN-1B': '.docx,.doc',
            'SALN-1C': '.docx,.doc',
            'IPCR': '.xlsx,.xls',
            'LEAVE': '.xlsx,.xls',
            'ELC': '.xlsx,.xls',
            'SWORN': '.docx,.doc',
            'LD': '.xlsx,.xls',
            'ODP': '.pdf',
            'FTS': '.docx,.doc',
        };
        return acceptMap[templateKey] || '.xlsx,.xls,.docx,.doc,.pdf';
    }

    function showTemplateUploadProgress(templateKey) {
        // Simple progress indicator
        var item = document.querySelector('.pp-sb-item[data-name="' + (templateKey) + '"]');
        if (item) {
            item.style.opacity = '0.7';
            item.innerHTML += '<div style="position:absolute;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.5);display:flex;align-items:center;justify-content:center;color:white;">Uploading...</div>';
        }
        return item;
    }

    function hideTemplateUploadProgress(item) {
        if (item) {
            item.style.opacity = '';
            var overlay = item.querySelector('div[style*="background"]');
            if (overlay) overlay.remove();
        }
    }
    window.ppOpenFileModal = function(opts) {
        var url = opts.url, editor = opts.editor, viewer = opts.viewer,
            name = opts.name, sub = opts.sub, type = opts.type,
            icon = opts.icon, bgColor = opts.bgColor;
        var url = opts.url, editor = opts.editor, viewer = opts.viewer,
            name = opts.name, sub = opts.sub, type = opts.type,
            icon = opts.icon, bgColor = opts.bgColor;
        document.getElementById('pp-fm-icon').textContent = icon;
        document.getElementById('pp-fm-icon').style.background = bgColor;
        document.getElementById('pp-fm-title').textContent = name + ' — ' + sub;
        document.getElementById('pp-fm-sub').textContent   = type + ' Template';
        document.getElementById('pp-fm-dl').href   = url;
        document.getElementById('pp-fm-edit').href = editor || url;
        document.getElementById('pp-fm-edit').setAttribute('target', '_blank');
        var frame = document.getElementById('pp-fm-frame');
        var loading = document.getElementById('pp-fm-loading');
        frame.style.opacity = '0'; 
        frame.src = 'about:blank';
        loading.innerHTML = '<div class="pp-file-modal-spinner"></div><span>Loading preview…</span>';
        loading.style.display = 'flex';
        var isPdf = type.toLowerCase() === 'pdf';
        var previewUrl = viewer || (isPdf ? url : (editor || url));
        
        // Validate URL before setting it
        if (previewUrl && typeof previewUrl === 'string') {
            setTimeout(function() { 
                try {
                    frame.src = previewUrl; 
                } catch (e) {
                    console.error('Error loading preview:', e);
                    ppFrameError();
                }
            }, 30);
        } else {
            ppFrameError();
        }
        
        document.getElementById('pp-file-modal').classList.add('active');
        document.body.style.overflow = 'hidden';
    };
    window.ppFrameLoaded = function() {
        var frame = document.getElementById('pp-fm-frame');
        var loading = document.getElementById('pp-fm-loading');
        if (!frame || !frame.src || frame.src === 'about:blank' || frame.src === window.location.href) return;
        try {
            loading.style.display = 'none'; 
            frame.style.opacity = '1';
        } catch (e) {
            console.error('Error hiding loading state:', e);
        }
    };
    
    window.ppFrameError = function() {
        var loading = document.getElementById('pp-fm-loading');
        if (loading) {
            loading.innerHTML = '<div style="text-align:center; padding:20px; color:#ef4444;"><strong>Failed to load preview</strong><br>The document could not be loaded. Please try downloading it instead.</div>';
            loading.style.display = 'flex';
        }
    };
    window.ppCloseFileModal = function() {
        document.getElementById('pp-file-modal').classList.remove('active');
        setTimeout(function() { document.getElementById('pp-fm-frame').src = ''; }, 300);
        if (!document.querySelector('.pp-modal-backdrop.active, #pp-upload-modal.active, #pp-file-modal.active')) {
            document.body.style.overflow = '';
        }
    };
    window.ppFileModalBackdrop = function(e) { if (e.target === document.getElementById('pp-file-modal')) ppCloseFileModal(); };
</script>

{{-- ══ Upload Document Modal ══ --}}
<style>
#pp-upload-modal {
    display: none; position: fixed; inset: 0;
    background: rgba(4,12,40,0.72);
    backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
    z-index: 10200; align-items: center; justify-content: center; padding: 20px;
}
#pp-upload-modal.active { display: flex; }
.pp-upload-box {
    background: rgba(9,26,74,0.96);
    backdrop-filter: blur(28px);
    border: 1px solid rgba(255,255,255,0.18);
    border-radius: 14px; width: 100%; max-width: 820px;
    box-shadow: 0 32px 80px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.12);
    display: flex; flex-direction: column; overflow: hidden;
    animation: ppUpIn .26s cubic-bezier(.34,1.2,.64,1) both;
}
@keyframes ppUpIn { from { opacity:0; transform:translateY(22px) scale(.95); } to { opacity:1; transform:translateY(0) scale(1); } }
.pp-upload-head { display: flex; align-items: center; gap: 10px; padding: 18px 20px 14px; border-bottom: 1px solid rgba(255,255,255,0.10); }
.pp-upload-head-icon { width: 40px; height: 40px; border-radius: 11px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; background: linear-gradient(135deg, var(--gold), var(--gold-dark)); }
.pp-upload-head-title { font-family: 'TrajanPro', Georgia, serif; font-size: 13px; font-weight: 700; color: var(--txt-primary); letter-spacing: 0.5px; }
.pp-upload-head-sub   { font-size: 11px; color: var(--txt-muted); font-style: italic; margin-top: 2px; }
.pp-upload-close { width: 30px; height: 30px; border-radius: 7px; border: 1px solid rgba(255,255,255,0.15); background: rgba(255,255,255,0.07); color: var(--txt-secondary); cursor: pointer; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: all .13s; margin-left: auto; }
.pp-upload-close:hover { background: rgba(239,68,68,0.2); border-color: rgba(239,68,68,0.3); color: #fca5a5; }
/* Two-column body */
.pp-upload-body { display: grid; grid-template-columns: 1fr 1fr; min-height: 0; }
.pp-upload-left  { padding: 20px; display: flex; flex-direction: column; gap: 14px; border-right: 1px solid rgba(255,255,255,0.08); }
.pp-upload-right { padding: 20px; display: flex; flex-direction: column; gap: 10px; overflow: hidden; }
.pp-upload-right-label { font-size: 10px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: rgba(255,255,255,0.35); margin-bottom: 2px; }
.pp-upload-file-list { flex: 1; overflow-y: auto; display: flex; flex-direction: column; gap: 8px; }
.pp-upload-file-list::-webkit-scrollbar { width: 3px; }
.pp-upload-file-list::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 4px; }
.pp-upload-file-entry { display: flex; align-items: flex-start; gap: 10px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.10); border-radius: 10px; padding: 10px 12px; }
.pp-upload-file-entry-icon { font-size: 20px; flex-shrink: 0; line-height: 1; margin-top: 2px; }
.pp-upload-file-entry-info { flex: 1; min-width: 0; }
.pp-upload-file-entry-name { font-size: 12px; font-weight: 700; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pp-upload-file-entry-meta { font-size: 10px; color: rgba(255,255,255,0.35); margin-top: 2px; }
.pp-upload-file-entry-actions { display: flex; align-items: center; gap: 5px; margin-top: 7px; }
.pp-upload-file-action-btn { display: inline-flex; align-items: center; gap: 4px; padding: 4px 9px; border-radius: 6px; font-size: 10px; font-weight: 700; cursor: pointer; border: none; text-decoration: none; transition: all .15s; line-height: 1; font-family: inherit; }
.pp-upload-file-action-btn.view { background: rgba(99,140,255,0.15); color: #93c5fd; border: 1px solid rgba(99,140,255,0.25); }
.pp-upload-file-action-btn.view:hover { background: rgba(99,140,255,0.28); color: #fff; }
.pp-upload-file-action-btn.dl { background: rgba(245,197,24,0.13); color: #f5c518; border: 1px solid rgba(245,197,24,0.25); }
.pp-upload-file-action-btn.dl:hover { background: rgba(245,197,24,0.25); color: #fff; }
.pp-upload-file-action-btn.del { background: rgba(239,68,68,0.12); color: #f87171; border: 1px solid rgba(239,68,68,0.25); }
.pp-upload-file-action-btn.del:hover { background: rgba(239,68,68,0.25); color: #fca5a5; }
.pp-upload-file-action-btn.del { background: rgba(239,68,68,0.12); color: #f87171; border: 1px solid rgba(239,68,68,0.25); }
.pp-upload-file-action-btn.del:hover { background: rgba(239,68,68,0.25); color: #fca5a5; border-color: rgba(239,68,68,0.45); }
.pp-upload-empty { display: flex; flex-direction: column; align-items: center; justify-content: center; flex: 1; gap: 8px; color: rgba(255,255,255,0.25); text-align: center; padding: 20px 0; }
.pp-upload-empty svg { opacity: 0.3; }
.pp-upload-empty-txt { font-size: 12px; font-style: italic; }
/* Upload side elements */
.pp-drop-zone { border: 2px dashed rgba(255,255,255,0.2); border-radius: 14px; padding: 28px 16px; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; cursor: pointer; transition: border-color .18s, background .18s; background: rgba(255,255,255,0.04); text-align: center; position: relative; }
.pp-drop-zone:hover, .pp-drop-zone.dragover { border-color: var(--gold); background: rgba(245,197,24,0.06); }
.pp-drop-zone input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%; }
.pp-drop-icon { width: 46px; height: 46px; background: rgba(245,197,24,0.12); border: 1px solid rgba(245,197,24,0.25); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin-bottom: 4px; }
.pp-drop-icon svg { color: var(--gold); }
.pp-drop-title { font-size: 13px; font-weight: 700; color: var(--txt-primary); }
.pp-drop-hint  { font-size: 11px; color: var(--txt-muted); font-style: italic; }
.pp-upload-file-chip { display: none; align-items: center; gap: 10px; background: rgba(245,197,24,0.08); border: 1.5px solid rgba(245,197,24,0.25); border-radius: 11px; padding: 10px 14px; }
.pp-upload-file-chip.show { display: flex; }
.pp-upload-chip-icon { font-size: 22px; flex-shrink: 0; line-height: 1; }
.pp-upload-chip-name { font-size: 13px; font-weight: 700; color: var(--txt-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pp-upload-chip-size { font-size: 11px; color: var(--txt-muted); margin-top: 2px; }
.pp-upload-chip-remove { width: 24px; height: 24px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.15); background: rgba(255,255,255,0.08); color: var(--txt-secondary); cursor: pointer; display: flex; align-items: center; justify-content: center; flex-shrink: 0; transition: all .13s; }
.pp-upload-chip-remove:hover { background: rgba(239,68,68,0.2); color: #fca5a5; }
.pp-upload-validate { display: none; align-items: center; gap: 7px; padding: 10px 14px; border-radius: 10px; font-size: 13px; font-weight: 600; }
.pp-upload-validate.show { display: flex; }
.pp-upload-validate.ok  { background: rgba(16,185,129,0.12); color: #34d399; border: 1px solid rgba(16,185,129,0.25); }
.pp-upload-validate.err { background: rgba(239,68,68,0.10); color: #fca5a5; border: 1px solid rgba(239,68,68,0.22); }
.pp-upload-progress { display: none; flex-direction: column; gap: 5px; }
.pp-upload-progress.show { display: flex; }
.pp-upload-progress-bar { height: 6px; background: rgba(255,255,255,0.10); border-radius: 99px; overflow: hidden; }
.pp-upload-progress-fill { height: 100%; background: linear-gradient(90deg, var(--gold), #fde68a); border-radius: 99px; width: 0%; transition: width .3s ease; }
.pp-upload-progress-label { font-size: 11px; color: var(--txt-muted); text-align: right; }
.pp-upload-foot { display: flex; align-items: center; justify-content: flex-end; gap: 10px; padding: 14px 20px 18px; border-top: 1px solid rgba(255,255,255,0.10); }
.pp-upload-cancel { padding: 7px 16px; border-radius: 6px; border: 1px solid rgba(255,255,255,0.16); background: rgba(255,255,255,0.07); color: var(--txt-secondary); font-size: 13px; font-weight: 600; cursor: pointer; transition: all 0.18s cubic-bezier(0.4,0,0.2,1); }
.pp-upload-cancel:hover { background: rgba(255,255,255,0.12); color: #fff; }
.pp-upload-submit { padding: 7px 20px; border-radius: 6px; border: none; background: var(--gold); color: var(--navy-deep); font-size: 13px; font-weight: 700; cursor: pointer; box-shadow: 0 2px 10px rgba(245,197,24,0.28); transition: all 0.18s cubic-bezier(0.4,0,0.2,1); display: inline-flex; align-items: center; gap: 6px; }
.pp-upload-submit:disabled { opacity: 0.40; cursor: not-allowed; }
.pp-upload-submit:not(:disabled):hover { background: #fde68a; transform: translateY(-1px); }
@media (max-width: 600px) {
    .pp-upload-box { max-width: 100%; }
    .pp-upload-body { grid-template-columns: 1fr; }
    .pp-upload-left { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.08); }
}
</style>




{{-- ══ SERVICE RECORDS MODAL STYLES ══ --}}
<style>
/* ── Backdrop ── */
#pp-service-records-modal {
    display: none; position: fixed; inset: 0;
    background: rgba(4,12,40,0.72);
    backdrop-filter: blur(8px); -webkit-backdrop-filter: blur(8px);
    z-index: 10200; align-items: center; justify-content: center; padding: 20px;
}
#pp-service-records-modal.active { display: flex; }

/* ── Outer box — same dimensions as pp-upload-box ── */
.pp-srm-box {
    background: rgba(9,26,74,0.96);
    backdrop-filter: blur(28px);
    border: 1px solid rgba(255,255,255,0.18);
    border-radius: 14px; width: 100%; max-width: 860px;
    max-height: 90vh;
    box-shadow: 0 32px 80px rgba(0,0,0,0.6), inset 0 1px 0 rgba(255,255,255,0.12);
    display: flex; flex-direction: column; overflow: hidden;
    animation: ppUpIn .26s cubic-bezier(.34,1.2,.64,1) both;
}

/* ── Header ── */
.pp-srm-head {
    display: flex; align-items: center; gap: 10px;
    padding: 18px 20px 14px;
    border-bottom: 1px solid rgba(255,255,255,0.10);
    flex-shrink: 0;
}
.pp-srm-head-icon {
    width: 40px; height: 40px; border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    background: linear-gradient(135deg, #8b5cf6, #6366f1);
    box-shadow: 0 4px 14px rgba(139,92,246,0.35);
}
.pp-srm-head-icon svg { display: block; }
.pp-srm-head-title {
    font-family: 'TrajanPro', Georgia, serif;
    font-size: 13px; font-weight: 700;
    color: var(--txt-primary); letter-spacing: 0.5px;
}
.pp-srm-head-sub { font-size: 11px; color: var(--txt-muted); font-style: italic; margin-top: 2px; }
.pp-srm-head-badge {
    font-size: 11px; font-weight: 700;
    padding: 3px 11px; border-radius: 100px;
    background: rgba(139,92,246,0.15);
    color: #a78bfa;
    border: 1px solid rgba(139,92,246,0.35);
    flex-shrink: 0;
}
.pp-srm-close {
    width: 30px; height: 30px; border-radius: 7px;
    border: 1px solid rgba(255,255,255,0.15);
    background: rgba(255,255,255,0.07);
    color: var(--txt-secondary); cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; transition: all .13s; margin-left: auto;
}
.pp-srm-close:hover { background: rgba(239,68,68,0.2); border-color: rgba(239,68,68,0.3); color: #fca5a5; }

/* ── Three-column body: records | drop zone | file list ── */
.pp-srm-body {
    display: grid;
    grid-template-columns: 220px 1fr 1fr;
    min-height: 0;
    flex: 1;
    overflow: hidden;
}

/* ── LEFT panel: records list + create form ── */
.pp-srm-left {
    padding: 18px 16px;
    display: flex; flex-direction: column; gap: 12px;
    border-right: 1px solid rgba(255,255,255,0.08);
    overflow: hidden;
}
.pp-srm-left-label {
    font-size: 10px; font-weight: 700;
    letter-spacing: 1px; text-transform: uppercase;
    color: rgba(255,255,255,0.35);
    flex-shrink: 0;
}
.pp-srm-new-btn {
    display: flex; align-items: center; gap: 7px;
    padding: 8px 14px; border-radius: 8px; border: none; cursor: pointer;
    background: rgba(139,92,246,0.13);
    border: 1px solid rgba(139,92,246,0.28);
    color: #a78bfa; font-size: 12px; font-weight: 700;
    font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    transition: all .15s; width: 100%; justify-content: center;
    flex-shrink: 0;
}
.pp-srm-new-btn:hover { background: rgba(139,92,246,0.22); color: #c4b5fd; transform: translateY(-1px); }
.pp-srm-new-btn svg { display: block; }

/* Inline create form */
.pp-srm-create-form {
    display: none; flex-direction: column; gap: 9px;
    background: rgba(139,92,246,0.07);
    border: 1px solid rgba(139,92,246,0.22);
    border-radius: 10px; padding: 14px;
    flex-shrink: 0;
}
.pp-srm-create-form.visible { display: flex; }
.pp-srm-create-form-title {
    font-size: 11px; font-weight: 700; color: #a78bfa;
    text-transform: uppercase; letter-spacing: 0.7px;
}
.pp-srm-finput {
    width: 100%; padding: 8px 11px;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.14);
    border-radius: 8px; color: #fff; font-size: 12.5px;
    outline: none; box-sizing: border-box;
    font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    transition: border-color .15s;
}
.pp-srm-finput:focus { border-color: rgba(139,92,246,0.55); }
.pp-srm-ftextarea {
    width: 100%; padding: 8px 11px;
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.14);
    border-radius: 8px; color: #fff; font-size: 12.5px;
    outline: none; resize: vertical; box-sizing: border-box;
    font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    transition: border-color .15s;
}
.pp-srm-ftextarea:focus { border-color: rgba(139,92,246,0.55); }
.pp-srm-flabel {
    font-size: 11px; color: rgba(255,255,255,0.45);
    display: block; margin-bottom: 3px;
    text-transform: uppercase; letter-spacing: 0.5px;
}
.pp-srm-form-actions {
    display: flex; gap: 7px; justify-content: flex-end; margin-top: 2px;
}
.pp-srm-form-cancel {
    padding: 6px 14px; border-radius: 6px;
    border: 1px solid rgba(255,255,255,0.16);
    background: rgba(255,255,255,0.07);
    color: rgba(255,255,255,0.60);
    font-size: 12px; font-weight: 600; cursor: pointer;
    font-family: inherit; transition: all .13s;
}
.pp-srm-form-cancel:hover { background: rgba(255,255,255,0.12); color: #fff; }
.pp-srm-form-save {
    padding: 6px 16px; border-radius: 6px; border: none;
    background: linear-gradient(135deg,#8b5cf6,#6366f1);
    color: #fff; font-size: 12px; font-weight: 700; cursor: pointer;
    font-family: inherit; display: inline-flex; align-items: center; gap: 6px;
    box-shadow: 0 2px 10px rgba(139,92,246,0.28); transition: all .13s;
}
.pp-srm-form-save:disabled { opacity: 0.45; cursor: not-allowed; }
.pp-srm-form-save:not(:disabled):hover { opacity: 0.88; transform: translateY(-1px); }

/* Records list (scrollable) */
.pp-srm-records-list {
    flex: 1; overflow-y: auto; display: flex; flex-direction: column; gap: 7px;
}
.pp-srm-records-list::-webkit-scrollbar { width: 3px; }
.pp-srm-records-list::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 4px; }

/* Record card */
.pp-srm-record-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 10px; padding: 10px 12px;
    cursor: pointer; transition: all .15s;
    position: relative;
}
.pp-srm-record-card:hover { background: rgba(255,255,255,0.08); border-color: rgba(139,92,246,0.30); }
.pp-srm-record-card.active {
    background: rgba(139,92,246,0.10);
    border-color: rgba(139,92,246,0.45);
    box-shadow: 0 0 0 1px rgba(139,92,246,0.25);
}
.pp-srm-record-top { display: flex; align-items: flex-start; gap: 8px; }
.pp-srm-record-icon {
    width: 34px; height: 34px; border-radius: 8px; flex-shrink: 0;
    background: linear-gradient(135deg,#8b5cf6,#6366f1);
    display: flex; align-items: center; justify-content: center;
    font-size: 15px; box-shadow: 0 2px 8px rgba(139,92,246,0.30);
}
.pp-srm-record-info { flex: 1; min-width: 0; }
.pp-srm-record-name {
    font-size: 13px; font-weight: 700; color: #fff;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    line-height: 1.3;
}
.pp-srm-record-meta { font-size: 11px; color: rgba(255,255,255,0.38); margin-top: 2px; }
.pp-srm-record-actions { display: flex; gap: 5px; flex-shrink: 0; align-items: center; }
.pp-srm-record-del {
    width: 26px; height: 26px; border-radius: 6px;
    border: 1px solid rgba(239,68,68,0.25);
    background: rgba(239,68,68,0.10); color: #f87171;
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    transition: all .13s; flex-shrink: 0;
}
.pp-srm-record-del:hover { background: rgba(239,68,68,0.22); color: #fca5a5; }
.pp-srm-record-del svg { display: block; }
.pp-srm-file-count-badge {
    font-size: 10px; font-weight: 700;
    padding: 2px 8px; border-radius: 100px;
    background: rgba(255,255,255,0.08);
    color: rgba(255,255,255,0.45);
    border: 1px solid rgba(255,255,255,0.12);
    white-space: nowrap;
}
.pp-srm-record-card.active .pp-srm-file-count-badge {
    background: rgba(139,92,246,0.18);
    color: #a78bfa;
    border-color: rgba(139,92,246,0.35);
}

/* Empty records state */
.pp-srm-records-empty {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    flex: 1; gap: 8px; color: rgba(255,255,255,0.22); text-align: center; padding: 28px 0;
}
.pp-srm-records-empty svg { opacity: 0.25; }
.pp-srm-records-empty-txt { font-size: 12px; font-style: italic; }

/* ── MIDDLE panel: drop zone + chip + progress ── */
.pp-srm-mid {
    padding: 18px 16px;
    display: flex; flex-direction: column; gap: 12px;
    border-right: 1px solid rgba(255,255,255,0.08);
    overflow: hidden;
}
.pp-srm-mid-label {
    font-size: 10px; font-weight: 700;
    letter-spacing: 1px; text-transform: uppercase;
    color: rgba(255,255,255,0.35);
    flex-shrink: 0;
}
.pp-srm-mid-context {
    font-size: 11px; color: #c4b5fd;
    font-style: italic; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    margin-top: 1px;
}

/* ── RIGHT panel: file management for selected record ── */
.pp-srm-right {
    padding: 18px 16px;
    display: flex; flex-direction: column; gap: 12px;
    overflow: hidden;
}
.pp-srm-right-label {
    font-size: 10px; font-weight: 700;
    letter-spacing: 1px; text-transform: uppercase;
    color: rgba(255,255,255,0.35);
    flex-shrink: 0;
}
.pp-srm-right-context {
    font-size: 12px; font-weight: 700; color: #c4b5fd;
    font-style: italic; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

/* Drop zone (compact — same design language as pp-drop-zone) */
.pp-srm-drop-zone {
    border: 2px dashed rgba(255,255,255,0.18);
    border-radius: 12px; padding: 20px 14px;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center; gap: 7px;
    cursor: pointer; transition: border-color .18s, background .18s;
    background: rgba(255,255,255,0.04); text-align: center; position: relative;
    flex-shrink: 0;
}
.pp-srm-drop-zone.disabled { opacity: 0.35; pointer-events: none; cursor: default; }
.pp-srm-drop-zone:not(.disabled):hover,
.pp-srm-drop-zone.dragover { border-color: #8b5cf6; background: rgba(139,92,246,0.06); }
.pp-srm-drop-zone input[type=file] {
    position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
}
.pp-srm-drop-icon {
    width: 40px; height: 40px;
    background: rgba(139,92,246,0.12);
    border: 1px solid rgba(139,92,246,0.25);
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center; margin-bottom: 2px;
}
.pp-srm-drop-icon svg { color: #8b5cf6; }
.pp-srm-drop-title { font-size: 12.5px; font-weight: 700; color: var(--txt-primary); }
.pp-srm-drop-hint  { font-size: 11px; color: var(--txt-muted); font-style: italic; }
.pp-srm-drop-no-record { font-size: 12px; color: rgba(255,255,255,0.30); font-style: italic; }

/* Selected file chip (same as pp-upload-file-chip) */
.pp-srm-file-chip {
    display: none; align-items: center; gap: 10px;
    background: rgba(139,92,246,0.08);
    border: 1.5px solid rgba(139,92,246,0.25);
    border-radius: 10px; padding: 9px 13px;
    flex-shrink: 0;
}
.pp-srm-file-chip.show { display: flex; }
.pp-srm-chip-icon { font-size: 20px; flex-shrink: 0; line-height: 1; }
.pp-srm-chip-name {
    font-size: 12px; font-weight: 700; color: var(--txt-primary);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis; flex: 1; min-width: 0;
}
.pp-srm-chip-size { font-size: 11px; color: var(--txt-muted); margin-top: 2px; }
.pp-srm-chip-remove {
    width: 24px; height: 24px; border-radius: 6px;
    border: 1px solid rgba(255,255,255,0.15);
    background: rgba(255,255,255,0.08); color: var(--txt-secondary);
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; transition: all .13s;
}
.pp-srm-chip-remove:hover { background: rgba(239,68,68,0.2); color: #fca5a5; }

/* Progress bar */
.pp-srm-progress { display: none; flex-direction: column; gap: 5px; flex-shrink: 0; }
.pp-srm-progress.show { display: flex; }
.pp-srm-progress-bar { height: 5px; background: rgba(255,255,255,0.10); border-radius: 99px; overflow: hidden; }
.pp-srm-progress-fill { height: 100%; background: linear-gradient(90deg,#8b5cf6,#a78bfa); border-radius: 99px; width: 0%; transition: width .3s ease; }
.pp-srm-progress-label { font-size: 10px; color: var(--txt-muted); text-align: right; }

/* Uploaded files list */
.pp-srm-file-list {
    flex: 1; overflow-y: auto; display: flex; flex-direction: column; gap: 7px;
}
.pp-srm-file-list::-webkit-scrollbar { width: 3px; }
.pp-srm-file-list::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 4px; }
.pp-srm-file-list-label {
    font-size: 10px; font-weight: 700;
    letter-spacing: 1px; text-transform: uppercase;
    color: rgba(255,255,255,0.28); flex-shrink: 0; margin-top: 2px;
}

/* File entry — same as pp-upload-file-entry */
.pp-srm-fentry {
    display: flex; align-items: flex-start; gap: 9px;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 9px; padding: 9px 11px;
}
.pp-srm-fentry-icon { font-size: 18px; flex-shrink: 0; line-height: 1; margin-top: 2px; }
.pp-srm-fentry-info { flex: 1; min-width: 0; }
.pp-srm-fentry-name { font-size: 12px; font-weight: 700; color: #fff; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pp-srm-fentry-meta { font-size: 10px; color: rgba(255,255,255,0.32); margin-top: 2px; }
.pp-srm-fentry-actions { display: flex; align-items: center; gap: 5px; margin-top: 6px; }

/* File empty state */
.pp-srm-file-empty {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    flex: 1; gap: 8px; color: rgba(255,255,255,0.22); text-align: center; padding: 20px 0;
}
.pp-srm-file-empty svg { opacity: 0.25; }
.pp-srm-file-empty-txt { font-size: 12px; font-style: italic; }

/* ── Footer ── */
.pp-srm-foot {
    display: flex; align-items: center; justify-content: flex-end; gap: 10px;
    padding: 14px 20px 18px;
    border-top: 1px solid rgba(255,255,255,0.10);
    flex-shrink: 0;
}
.pp-srm-upload-btn {
    padding: 7px 20px; border-radius: 6px; border: none;
    background: linear-gradient(135deg,#8b5cf6,#6366f1);
    color: #fff; font-size: 13px; font-weight: 700; cursor: pointer;
    box-shadow: 0 2px 10px rgba(139,92,246,0.28);
    transition: all 0.18s cubic-bezier(0.4,0,0.2,1);
    display: inline-flex; align-items: center; gap: 6px;
    font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
}
.pp-srm-upload-btn:disabled { opacity: 0.38; cursor: not-allowed; }
.pp-srm-upload-btn:not(:disabled):hover { opacity: 0.88; transform: translateY(-1px); }

/* ── Responsive ── */
@media (max-width: 700px) {
    .pp-srm-box { max-width: 100%; }
    .pp-srm-body { grid-template-columns: 1fr; }
    .pp-srm-left { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.08); max-height: 220px; }
    .pp-srm-mid  { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.08); }
}
</style>

{{-- ══ SERVICE RECORDS MODAL HTML ══ --}}
<div id="pp-service-records-modal" onclick="ppSrmBackdrop(event)">
    <div class="pp-srm-box">

        {{-- Header --}}
        <div class="pp-srm-head">
            <div class="pp-srm-head-icon">
                <svg width="18" height="18" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/></svg>
            </div>
            <div>
                <div class="pp-srm-head-title">Service Records</div>
                <div class="pp-srm-head-sub">Manage records and upload supporting files</div>
            </div>
            <span class="pp-srm-head-badge" id="pp-srm-count-badge">0 records</span>
            <button class="pp-srm-close" onclick="ppCloseServiceRecordsModal()">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        {{-- Two-panel body: Drop Zone | Uploaded Files --}}
        <div class="pp-srm-body" style="grid-template-columns:1fr 1fr;">

            {{-- LEFT: Drop zone --}}
            <div class="pp-srm-mid">
                <div class="pp-srm-mid-label">Upload File</div>



                {{-- Drop zone --}}
                <div class="pp-srm-drop-zone" id="pp-srm-drop-zone">
                    <input type="file" id="pp-srm-file-input" onchange="ppSrmFileChosen(this.files[0])" style="position:absolute;width:1px;height:1px;opacity:0;pointer-events:none;">
                    <div class="pp-srm-drop-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    </div>
                    <div class="pp-srm-drop-title" id="pp-srm-drop-title">Drop file here or click to browse</div>
                    <div class="pp-srm-drop-hint"  id="pp-srm-drop-hint">All file types accepted</div>
                </div>

                {{-- Selected file chip --}}
                <div class="pp-srm-file-chip" id="pp-srm-file-chip">
                    <div class="pp-srm-chip-icon" id="pp-srm-chip-icon">📄</div>
                    <div style="flex:1;min-width:0;">
                        <div class="pp-srm-chip-name" id="pp-srm-chip-name">—</div>
                        <div class="pp-srm-chip-size" id="pp-srm-chip-size">—</div>
                    </div>
                    <button class="pp-srm-chip-remove" onclick="ppSrmRemoveFile()">
                        <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>

                {{-- Progress bar --}}
                <div class="pp-srm-progress" id="pp-srm-progress">
                    <div class="pp-srm-progress-bar"><div class="pp-srm-progress-fill" id="pp-srm-progress-fill"></div></div>
                    <div class="pp-srm-progress-label" id="pp-srm-progress-pct">0%</div>
                </div>
            </div>

            {{-- RIGHT: Uploaded files for selected record --}}
            <div class="pp-srm-right">
                <div class="pp-srm-right-label">Uploaded Files</div>
                <div class="pp-srm-file-list" id="pp-srm-file-list">
                    <div class="pp-srm-file-empty" id="pp-srm-file-empty">
                        <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <span class="pp-srm-file-empty-txt">No files uploaded yet</span>
                    </div>
                </div>
            </div>

        </div>{{-- /.pp-srm-body --}}

        {{-- Footer --}}
        <div class="pp-srm-foot">
            <button class="pp-upload-cancel" onclick="ppCloseServiceRecordsModal()">Close</button>
            <button class="pp-srm-upload-btn" id="pp-srm-upload-btn" disabled onclick="ppSrmDoUpload()">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                Upload File
            </button>
        </div>

    </div>{{-- /.pp-srm-box --}}
</div>{{-- /#pp-service-records-modal --}}


{{-- ══ SERVICE RECORDS MODAL — JavaScript ══ --}}
<script>
(function () {
    'use strict';

    /* ── API & CSRF ── */
    var API  = @json($isAdmin ? url('admin/service-records') : url('employee/service-records'));
    var CSRF = function () {
        return (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
    };

    /* ── State ── */
    var _selectedRecordId    = null;
    var _selectedRecordTitle = '';
    var _pendingFile         = null;
    var _allRecords          = [];

    /* ── Helpers ── */
    function fmtSize(b) {
        if (!b || b < 1024) return b + ' B';
        if (b < 1048576)    return (b / 1024).toFixed(1) + ' KB';
        return (b / 1048576).toFixed(2) + ' MB';
    }
    function ppEsc(s) {
        return String(s || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
    function fileIcon(mime) {
        if (!mime) return '📄';
        if ((mime.indexOf('pdf') !== -1))   return '📕';
        if ((mime.indexOf('spreadsheet') !== -1) || (mime.indexOf('excel') !== -1)) return '📊';
        if ((mime.indexOf('word') !== -1) || (mime.indexOf('document') !== -1))     return '📝';
        if ((mime.indexOf('image') !== -1)) return '🖼️';
        return '📄';
    }
    function chipIcon(name) {
        var ext = (name || '').split('.').pop().toLowerCase();
        if (['pdf'].indexOf(ext) !== -1)               return '📕';
        if (['xlsx','xls'].indexOf(ext) !== -1)        return '📊';
        if (['docx','doc'].indexOf(ext) !== -1)        return '📝';
        if (['png','jpg','jpeg','gif','webp'].indexOf(ext) !== -1) return '🖼️';
        return '📄';
    }
    function toast(msg, ok) {
        if (typeof Modal !== 'undefined') {
            ok ? Modal.success({ title: 'Done', message: msg })
               : Modal.error({ title: 'Error', message: msg });
        } else { alert(msg); }
    }

    /* ── Open / Close ── */
    window.ppOpenServiceRecordsModal = function () {
        document.getElementById('pp-service-records-modal').classList.add('active');
        document.body.style.overflow = 'hidden';
        ppSrmLoad();
    };
    window.ppCloseServiceRecordsModal = function () {
        document.getElementById('pp-service-records-modal').classList.remove('active');
        ppSrmRemoveFile();
        _selectedRecordId = null;
        if (!document.querySelector('.pp-modal-backdrop.active, #pp-upload-modal.active, #pp-file-modal.active, #pp-avatar-modal.active, .pp-ld-modal-backdrop.active')) {
            document.body.style.overflow = '';
        }
    };
    window.ppSrmBackdrop = function (e) {
        if (e.target === document.getElementById('pp-service-records-modal')) ppCloseServiceRecordsModal();
    };

    /* ── Helpers: drop-zone state & file list loading indicators ── */
    function ppSrmActivateDropZone() {
        var dz = document.getElementById('pp-srm-drop-zone');
        if (dz) dz.classList.remove('disabled');
        var title = document.getElementById('pp-srm-drop-title');
        if (title) title.textContent = 'Drop file here or click to browse';
    }
    function ppSrmShowFilesLoading() {
        var list  = document.getElementById('pp-srm-file-list');
        var empty = document.getElementById('pp-srm-file-empty');
        if (!list) return;
        [].slice.call(list.children).forEach(function(c){ if(c.id!=='pp-srm-file-empty') c.remove(); });
        if (empty) empty.style.display = 'none';
        var loader = document.createElement('div');
        loader.id = 'pp-srm-file-loader';
        loader.style.cssText = 'display:flex;align-items:center;justify-content:center;padding:28px 0;color:rgba(255,255,255,0.35);font-size:13px;gap:10px;';
        loader.innerHTML = '<svg style="animation:ppSpin .7s linear infinite;" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-opacity=".25"/><path d="M21 12a9 9 0 00-9-9" stroke-linecap="round"/></svg><span>Loading files…</span>';
        list.insertBefore(loader, empty);
    }
    function ppSrmRenderFilesError() {
        var list  = document.getElementById('pp-srm-file-list');
        var empty = document.getElementById('pp-srm-file-empty');
        if (!list) return;
        [].slice.call(list.children).forEach(function(c){ if(c.id!=='pp-srm-file-empty') c.remove(); });
        if (empty) { empty.style.display = 'none'; }
        var err = document.createElement('div');
        err.style.cssText = 'text-align:center;padding:20px;color:#f87171;font-size:12px;';
        err.textContent = 'Failed to load files.';
        list.appendChild(err);
    }

    /* ── Load: fetch or auto-create a default record, then render files flat ── */
    function ppSrmLoad() {
        ppSrmShowFilesLoading();

        fetch(API, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { return r.json(); })
        .then(function (data) {
            _allRecords = data.records || [];

            /* update header badge — show total file count */
            var totalFiles = _allRecords.reduce(function(sum,r){ return sum+(r.file_count||0); }, 0);
            var badge = document.getElementById('pp-srm-count-badge');
            if (badge) badge.textContent = totalFiles + ' file' + (totalFiles !== 1 ? 's' : '');
            var tileBadge = document.querySelector('.service-records-cell .pp-freplace-badge');
            if (tileBadge) tileBadge.textContent = totalFiles + ' file' + (totalFiles !== 1 ? 's' : '');

            if (_allRecords.length > 0) {
                /* keep the same record selected if possible */
                var rec = _selectedRecordId
                    ? (_allRecords.find(function(r){ return r.id===_selectedRecordId; }) || _allRecords[0])
                    : _allRecords[0];
                _selectedRecordId = rec.id;
                ppSrmActivateDropZone();
                /* Show all files from all records in a single flat list */
                var allFiles = _allRecords.reduce(function(arr,r){ return arr.concat(r.files||[]); }, []);
                ppSrmRenderFiles(allFiles);
            } else {
                /* No records yet — silently create the default container record */
                fetch(API, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': CSRF() },
                    body: JSON.stringify({ title: 'Service Records', description: null, date_issued: null }),
                })
                .then(function(r){ return r.json(); })
                .then(function(d){
                    _selectedRecordId = d.id || (d.record && d.record.id);
                    ppSrmActivateDropZone();
                    ppSrmRenderFiles([]);
                })
                .catch(function(){ ppSrmRenderFiles([]); });
            }
        })
        .catch(ppSrmRenderFilesError);
    }
    window.ppSrmLoadGlobal = ppSrmLoad;

    /* ── Render records list ── */

    /* ── Render file list in right panel ── */
    function ppSrmRenderFiles(files) {
        var list  = document.getElementById('pp-srm-file-list');
        var empty = document.getElementById('pp-srm-file-empty');

        [].slice.call(list.children).forEach(function (c) {
            if (c.id !== 'pp-srm-file-empty') c.remove();
        });

        if (!files || files.length === 0) {
            empty.style.display = 'flex';
            return;
        }
        empty.style.display = 'none';

        var dlSvg    = '<svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>';
        var viewSvg  = '<svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
        var trashSvg = '<svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>';

        files.forEach(function (f) {
            var entry = document.createElement('div');
            entry.className = 'pp-srm-fentry';
            var meta = [f.formatted_size || fmtSize(f.size), f.created_at].filter(Boolean).join(' · ');

            entry.innerHTML =
                '<div class="pp-srm-fentry-icon">' + fileIcon(f.mime_type) + '</div>' +
                '<div class="pp-srm-fentry-info">' +
                    '<div class="pp-srm-fentry-name">' + ppEsc(f.original_name) + '</div>' +
                    (meta ? '<div class="pp-srm-fentry-meta">' + ppEsc(meta) + '</div>' : '') +
                    '<div class="pp-srm-fentry-actions">' +
                        (f.id ? '<button class="pp-upload-file-action-btn view" data-view-id="' + f.id + '">' + viewSvg + ' View</button>' : '') +
                        (f.id ? '<a     class="pp-upload-file-action-btn dl"   data-dl-id="'   + f.id + '" href="#">' + dlSvg + ' Download</a>' : '') +
                        (f.id ? '<button class="pp-upload-file-action-btn del" data-del-id="'  + f.id + '">' + trashSvg + ' Delete</button>' : '') +
                    '</div>' +
                '</div>';

            /* Wire with addEventListener so filenames with quotes/apostrophes never break JS */
            if (f.id) {
                var viewBtn = entry.querySelector('[data-view-id]');
                var dlBtn   = entry.querySelector('[data-dl-id]');
                var delBtn  = entry.querySelector('[data-del-id]');

                /* View — opens in the Collabora iframe modal (same as the main upload modal) */
                if (viewBtn) (function(file){ viewBtn.addEventListener('click', function () {
                    var viewUrl = file.view_url || file.download_url || null;
                    if (!viewUrl) { alert('No preview available for this file.'); return; }
                    window.open(viewUrl, '_blank');
                }); }(f));

                /* Download — safe programmatic anchor click */
                if (dlBtn) (function(file){ dlBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    var a = document.createElement('a');
                    a.href     = file.download_url || '#';
                    a.download = file.original_name;
                    document.body.appendChild(a); a.click(); document.body.removeChild(a);
                }); }(f));

                /* Delete */
                if (delBtn) (function(id){ delBtn.addEventListener('click', function () {
                    ppSrmDeleteFile(id);
                }); }(f.id));
            }

            list.insertBefore(entry, empty);
        });
    }

    /* ── File chosen via input or drop ── */
    window.ppSrmFileChosen = function (file) {
        if (!file) return;
        _pendingFile = file;
        var chip = document.getElementById('pp-srm-file-chip');
        chip.classList.add('show');
        document.getElementById('pp-srm-chip-icon').textContent = chipIcon(file.name);
        document.getElementById('pp-srm-chip-name').textContent = file.name;
        document.getElementById('pp-srm-chip-size').textContent = fmtSize(file.size);

        var btn = document.getElementById('pp-srm-upload-btn');
        if (btn) btn.disabled = false;
    };

    window.ppSrmRemoveFile = function () {
        _pendingFile = null;
        var chip = document.getElementById('pp-srm-file-chip');
        if (chip) chip.classList.remove('show');
        var input = document.getElementById('pp-srm-file-input');
        if (input) input.value = '';
        var btn = document.getElementById('pp-srm-upload-btn');
        if (btn) btn.disabled = true;
        // hide progress
        var prog = document.getElementById('pp-srm-progress');
        if (prog) prog.classList.remove('show');
    };

    /* ── Drag & drop on the drop zone ── */
    (function () {
        var dz = document.getElementById('pp-srm-drop-zone');
        if (!dz) return;
        dz.addEventListener('dragover', function (e) {
            if (dz.classList.contains('disabled')) return;
            e.preventDefault(); dz.classList.add('dragover');
        });
        dz.addEventListener('dragleave', function () { dz.classList.remove('dragover'); });
        dz.addEventListener('drop', function (e) {
            if (dz.classList.contains('disabled')) return;
            e.preventDefault(); dz.classList.remove('dragover');
            var file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
            if (file) ppSrmFileChosen(file);
        });
        // also handle click → file input
        dz.addEventListener('click', function (e) {
            if (dz.classList.contains('disabled')) return;
            if (e.target.tagName === 'INPUT') return;
            document.getElementById('pp-srm-file-input').click();
        });
    }());

    /* ── Save new record ── */


    /* ── Upload file to selected record ── */
    window.ppSrmDoUpload = function () {
        if (!_pendingFile) return;

        var btn = document.getElementById('pp-srm-upload-btn');
        btn.disabled = true;
        btn.innerHTML = '<svg style="animation:ppSpin .6s linear infinite;" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-opacity=".2"/><path d="M21 12a9 9 0 00-9-9" stroke-linecap="round"/></svg> Uploading…';

        /* show progress bar */
        var prog = document.getElementById('pp-srm-progress');
        var fill = document.getElementById('pp-srm-progress-fill');
        var pct  = document.getElementById('pp-srm-progress-pct');
        prog.classList.add('show');

        var fd = new FormData();
        fd.append('file', _pendingFile);
        fd.append('file_type', 'document');

        var xhr = new XMLHttpRequest();
        xhr.open('POST', API + '/' + _selectedRecordId + '/files');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Accept',           'application/json');
        xhr.setRequestHeader('X-CSRF-TOKEN',     CSRF());

        xhr.upload.onprogress = function (e) {
            if (e.lengthComputable) {
                var p = Math.round((e.loaded / e.total) * 100);
                fill.style.width = p + '%';
                pct.textContent  = p + '%';
            }
        };
        xhr.onload = function () {
            prog.classList.remove('show');
            fill.style.width = '0%';
            btn.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg> Upload File';

            try {
                var data = JSON.parse(xhr.responseText);
                if (xhr.status >= 200 && xhr.status < 300) {
                    ppSrmRemoveFile();
                    ppSrmLoad(); // reload to refresh file list and badges
                    toast('File uploaded successfully.', true);
                } else {
                    btn.disabled = false;
                    toast(data.message || 'Upload failed.', false);
                }
            } catch (e) {
                btn.disabled = false;
                toast('Upload failed.', false);
            }
        };
        xhr.onerror = function () {
            prog.classList.remove('show');
            btn.disabled = false;
            btn.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg> Upload File';
            toast('Network error. Please try again.', false);
        };
        xhr.send(fd);
    };

    /* ── Delete file ── */
    window.ppSrmDeleteFile = function (fileId) {
        if (!confirm('Delete this file? This cannot be undone.')) return;
        fetch(API + '/files/' + fileId, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': CSRF() },
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
        .then(function (res) {
            if (!res.ok) throw new Error(res.d.message || 'Delete failed.');
            ppSrmLoad();
            if (typeof ppFetchFileListGlobal === 'function') ppFetchFileListGlobal();
            toast('File deleted.', true);
        })
        .catch(function (e) { toast(e.message || 'Delete failed.', false); });
    };

    /* ── Delete record ── */
    window.ppSrmDeleteRecord = function (recordId) {
        if (!confirm('Delete this record and all its files? This cannot be undone.')) return;
        fetch(API + '/' + recordId, {
            method: 'DELETE',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': CSRF() },
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
        .then(function (res) {
            if (!res.ok) throw new Error(res.d.message || 'Delete failed.');
            if (_selectedRecordId === recordId) {
                _selectedRecordId = null;
                _selectedRecordId = null;
            }
            ppSrmLoad();
            toast('Record deleted.', true);
        })
        .catch(function (e) { toast(e.message || 'Delete failed.', false); });
    };

    /* ppSrmOpenUpload: simplified — just open the modal */
    window.ppSrmOpenUpload = function () { ppOpenServiceRecordsModal(); };


}());
</script>


{{-- UPLOAD MODAL --}}
<div id="pp-upload-modal" onclick="ppUploadBackdrop(event)">
    <div class="pp-upload-box">
        <div class="pp-upload-head">
            <div class="pp-upload-head-icon" id="pp-up-icon">📄</div>
            <div class="pp-upload-head-info">
                <div class="pp-upload-head-title" id="pp-up-title">Upload Document</div>
                <div class="pp-upload-head-sub"   id="pp-up-sub">—</div>
            </div>
            <button class="pp-upload-close" onclick="ppCloseUpload()">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="pp-upload-body">
            {{-- LEFT: upload zone --}}
            <div class="pp-upload-left">
                <div class="pp-drop-zone" id="pp-drop-zone">
                    <input type="file" id="pp-up-input" onchange="ppFileChosen(this.files[0])">
                    <div class="pp-drop-icon">
                        <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                    </div>
                    <div class="pp-drop-title">Drop file here or click to browse</div>
                    <div class="pp-drop-hint" id="pp-up-hint">Accepted: —</div>
                </div>
                <div class="pp-upload-file-chip" id="pp-up-chip">
                    <div class="pp-upload-chip-icon" id="pp-up-chip-icon">📄</div>
                    <div style="flex:1;min-width:0;">
                        <div class="pp-upload-chip-name" id="pp-up-chip-name">—</div>
                        <div class="pp-upload-chip-size" id="pp-up-chip-size">—</div>
                    </div>
                    <button class="pp-upload-chip-remove" onclick="ppRemoveFile()">
                        <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    </button>
                </div>
                <div class="pp-upload-validate" id="pp-up-validate"></div>
                <div class="pp-upload-progress" id="pp-up-progress">
                    <div class="pp-upload-progress-bar"><div class="pp-upload-progress-fill" id="pp-up-fill"></div></div>
                    <div class="pp-upload-progress-label" id="pp-up-pct">0%</div>
                </div>
            </div>{{-- end .pp-upload-left --}}

            {{-- RIGHT: uploaded files list --}}
            <div class="pp-upload-right">
                <div class="pp-upload-right-label">Uploaded Files</div>
                <div class="pp-upload-file-list" id="pp-up-file-list">
                    <div class="pp-upload-empty" id="pp-up-empty">
                        <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                        <span class="pp-upload-empty-txt">No files uploaded yet</span>
                    </div>
                </div>
            </div>{{-- end .pp-upload-right --}}
        </div>{{-- end .pp-upload-body --}}
        <div class="pp-upload-foot">
            <button class="pp-upload-cancel" onclick="ppCloseUpload()">Cancel</button>
            <button class="pp-upload-submit" id="pp-up-submit" disabled onclick="ppDoUpload()">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                Upload
            </button>
        </div>
    </div>{{-- end .pp-upload-box --}}
</div>{{-- end #pp-upload-modal --}}

<script>
function ppFmtSize(bytes) {
    if (!bytes || bytes < 1024) return bytes + ' B';
    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / 1048576).toFixed(2) + ' MB';
}
 
(function () {
    /* ── state ──────────────────────────────────────────────── */
    var _key    = '';
    var _accept = '';
    var _type   = '';
    var _file   = null;
    var _valid  = false;
    var _cell   = null;
    var _readOnlyDocumentKeys = ['ELC'];

    function ppIsReadOnlyDocumentKey(key) {
        return _readOnlyDocumentKeys.indexOf(String(key || '').toUpperCase()) !== -1;
    }
 
    /*
     * Base URL for the "list files for this slot" API.
     * PHP renders the correct prefix (admin vs employee) at
     * page-generation time; JS appends  "/{key}/files"  at run time.
     *
     * Routes to register (routes/web.php):
     *   Employee guard:
     *     Route::get('employee/profile/documents/{key}/files',
     *                [ProfileController::class, 'getDocumentFiles'])
     *                ->name('employee.profile.document.files')
     *                ->middleware('auth:employee');
     *   Admin guard:
     *     Route::get('admin/profile/documents/{key}/files',
     *                [ProfileController::class, 'getDocumentFilesAdmin'])
     *                ->name('admin.profile.document.files')
     *                ->middleware('auth:admin');
     */
    var _deleteApiBase = @json($isAdmin ? url('admin/profile/documents') : url('employee/profile/documents'));
    var _filesApiBase = @json(
        $isAdmin
            ? url('admin/profile/documents')
            : url('employee/profile/documents')
    );
 
    /* upload endpoint (unchanged) */
    var _uploadUrl = @json(
        $isAdmin
            ? route('admin.profile.document.upload')
            : route('employee.profile.document.upload')
    );

    /* service-records upload base — used when _key starts with 'srm_' */
    var _srmApiBase = @json($isAdmin ? url('admin/service-records') : url('employee/service-records'));
 
    /* ── render right panel ─────────────────────────────────── */
    function ppRenderFileList(versions) {
        var list  = document.getElementById('pp-up-file-list');
        var empty = document.getElementById('pp-up-empty');
 
        /* Clear all children except the empty-state placeholder */
        [].slice.call(list.children).forEach(function (child) {
            if (child.id !== 'pp-up-empty') child.remove();
        });
 
        if (!versions || versions.length === 0) {
            empty.style.display = 'flex';
            return;
        }
 
        empty.style.display = 'none';
 
        versions.forEach(function (v) {
            var ext = (v.name || '').split('.').pop().toLowerCase();
            var icon = '📄';
            if (['xlsx', 'xls'].indexOf(ext) !== -1) icon = '📊';
            else if (['docx', 'doc'].indexOf(ext) !== -1) icon = '📝';
            else if (ext === 'pdf') icon = '📕';
 
            var eyeSvg = '<svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
            var dlSvg    = '<svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>';
            var trashSvg = '<svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>';
            var safeName = (v.name || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
 
            var viewBtn = v.view_url
                ? '<button class="pp-upload-file-action-btn view" onclick="event.stopPropagation();ppViewUploadedFile(\'' + v.view_url + '\',\'' + safeName + '\',\'' + (v.mime || '') + '\')">' + eyeSvg + ' View</button>'
                : '';
            var dlBtn = v.download_url
                ? '<a class="pp-upload-file-action-btn dl" href="' + v.download_url + '" download onclick="event.stopPropagation()">' + dlSvg + ' Download</a>'
                : '';
            /* SRM files must use the service-record delete endpoint, not the profile-document one */
            var delBtn = v.id && !ppIsReadOnlyDocumentKey(_key)
                ? (v.is_srm
                    ? '<button class="pp-upload-file-action-btn del" onclick="event.stopPropagation();ppSrmDeleteFile(' + v.id + ')" title="Delete">' + trashSvg + ' Delete</button>'
                    : '<button class="pp-upload-file-action-btn del" onclick="event.stopPropagation();ppConfirmDeleteFile(' + v.id + ',\'' + safeName + '\')">' + trashSvg + ' Delete</button>')
                : '';
            var sizeStr = v.size ? ppFmtSize(parseInt(v.size, 10)) : '';
            var meta    = [sizeStr, v.created_at].filter(Boolean).join(' · ');
 
            var entry = document.createElement('div');
            entry.className = 'pp-upload-file-entry';
            entry.setAttribute('data-doc-id', v.id || '');
            entry.innerHTML =
                '<div class="pp-upload-file-entry-icon">' + icon + '</div>' +
                '<div class="pp-upload-file-entry-info">' +
                    '<div class="pp-upload-file-entry-name">' + (v.name || '—') + '</div>' +
                    (meta ? '<div class="pp-upload-file-entry-meta">' + meta + '</div>' : '') +
                    ((viewBtn || dlBtn || delBtn) ? '<div class="pp-upload-file-entry-actions">' + viewBtn + dlBtn + delBtn + '</div>' : '') +
                '</div>';
 
            /* Insert before the empty-state placeholder (keeps DOM order clean) */
            list.insertBefore(entry, empty);
        });
    }
 
    /* ── show a "loading…" skeleton in the right panel ─────── */
    function ppShowFileListLoading() {
        var list  = document.getElementById('pp-up-file-list');
        var empty = document.getElementById('pp-up-empty');
        [].slice.call(list.children).forEach(function (child) {
            if (child.id !== 'pp-up-empty') child.remove();
        });
        empty.style.display = 'none';
 
        var loader = document.createElement('div');
        loader.id  = 'pp-up-file-loader';
        loader.style.cssText = 'display:flex;align-items:center;justify-content:center;padding:28px 0;color:rgba(255,255,255,0.35);font-size:13px;gap:10px;';
        loader.innerHTML =
            '<svg style="animation:ppSpin .7s linear infinite;" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" stroke-opacity=".25"/><path d="M21 12a9 9 0 00-9-9" stroke-linecap="round"/></svg>' +
            '<span>Loading files…</span>';
        list.insertBefore(loader, empty);
    }
 
    /* ── fetch files for the current slot from the database ─── */
    function ppFetchFileList(key, onDone) {
        ppShowFileListLoading();

        /* SERVICE_RECORDS tile — fetch all files across all records and display them */
        if (key === 'SERVICE_RECORDS') {
            fetch(_srmApiBase, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            })
            .then(function (res) {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .then(function (data) {
                var allFiles = [];
                (data.records || []).forEach(function (r) {
                    (r.files || []).forEach(function (f) {
                        allFiles.push({
                            id:           f.id,
                            name:         f.original_name,
                            size:         f.size,
                            created_at:   f.created_at,
                            mime:         f.mime_type,
                            download_url: f.download_url,
                            view_url:     f.view_url,
                            is_srm:       true,
                        });
                    });
                });
                ppRenderFileList(allFiles);
                if (onDone) onDone(allFiles);
            })
            .catch(function (err) {
                console.error('[ppFetchFileList] SERVICE_RECORDS fetch failed:', err);
                ppRenderFileList([]);
                if (onDone) onDone([]);
            });
            return;
        }

        /* Service-record file upload (key = 'srm_{recordId}'):
           Fetch the files for that specific record from the SR API
           so the right panel shows what was actually uploaded.      */
        if (key && key.indexOf('srm_') === 0) {
            var recordId = key.slice(4); // strip 'srm_'
            fetch(_srmApiBase + '/' + recordId + '/files', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept':           'application/json',
                },
            })
            .then(function (res) {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .then(function (data) {
                /* Controller returns { files: [...] } */
                var files = (data.files || []).map(function (f) {
                    return {
                        id:           f.id,
                        name:         f.original_name,
                        size:         f.size,
                        created_at:   f.created_at,
                        mime:         f.mime_type,
                        download_url: f.download_url,
                        view_url:     f.view_url,
                        is_srm:       true,   // ← flag so ppRenderFileList uses the correct delete endpoint
                    };
                });
                ppRenderFileList(files);
                if (onDone) onDone(files);
            })
            .catch(function (err) {
                console.error('[ppFetchFileList] SRM fetch failed:', err);
                ppRenderFileList([]);
                if (onDone) onDone([]);
            });
            return;
        }

        var url = _filesApiBase + '/' + encodeURIComponent(key) + '/files';
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
            },
        })
        .then(function (res) {
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        })
        .then(function (data) {
            ppRenderFileList(Array.isArray(data) ? data : []);
            if (onDone) onDone(data);
        })
        .catch(function () {
            ppRenderFileList([]);
        });
    }
 
    /* ── open modal ─────────────────────────────────────────── */
    window.ppOpenUpload = function (cell) {
        _key    = cell.dataset.key;
        _accept = cell.dataset.accept;
        _type   = cell.dataset.type;
        _cell   = cell;
        var isReadOnlyDocument = ppIsReadOnlyDocumentKey(_key);

        /* Expose the current-key fetch so external code (e.g. ppSrmDeleteFile)
           can refresh the right-panel file list without knowing the key. */
        window.ppFetchFileListGlobal = function () { ppFetchFileList(_key); };
 
        var exts = _accept.replace(/\./g, '').split(',');
        var icon = '📄';
        if (_key === 'SERVICE_RECORDS') {
            icon = '🗂️';
        } else if (exts.some(function (e) { return ['xlsx', 'xls'].indexOf(e) !== -1; })) {
            icon = '📊';
        } else if (exts.some(function (e) { return ['docx', 'doc'].indexOf(e) !== -1; })) {
            icon = '📝';
        } else if ((exts.indexOf('pdf') !== -1)) {
            icon = '📕';
        }

        document.getElementById('pp-up-icon').textContent  = icon;
        document.getElementById('pp-up-title').textContent = (isReadOnlyDocument ? 'View — ' : 'Upload — ') + cell.dataset.label;
        document.getElementById('pp-up-sub').textContent   = cell.dataset.sub;
        document.getElementById('pp-up-hint').textContent  = _key === 'SERVICE_RECORDS'
            ? 'Accepted: PDF, DOCX, XLSX, PNG, JPG and more'
            : 'Accepted: ' + _accept.replace(/\./g, '').toUpperCase().split(',').join(', ');
        document.getElementById('pp-up-input').setAttribute('accept', _accept);
 
        ppResetUploadState();

        document.querySelector('#pp-upload-modal .pp-upload-left').style.display = isReadOnlyDocument ? 'none' : '';
        document.getElementById('pp-up-submit').style.display = isReadOnlyDocument ? 'none' : '';
 
        /* Always fetch the latest list from the DB — never rely on DOM attributes */
        ppFetchFileList(_key);
 
        document.getElementById('pp-upload-modal').classList.add('active');
        document.body.style.overflow = 'hidden';
    };
 
    /* ── close modal ────────────────────────────────────────── */
    window.ppCloseUpload = function () {
        document.getElementById('pp-upload-modal').classList.remove('active');
        ppResetUploadState();
        window.ppFetchFileListGlobal = null; // clear the global reference
        if (!document.querySelector('.pp-modal-backdrop.active, #pp-file-modal.active, #pp-avatar-modal.active')) {
            document.body.style.overflow = '';
        }
    };
    window.ppUploadBackdrop = function (e) {
        if (e.target === document.getElementById('pp-upload-modal')) ppCloseUpload();
    };
 
    /* ── reset upload-side state (left panel only) ──────────── */
    function ppResetUploadState() {
        _file  = null;
        _valid = false;
        document.querySelector('#pp-upload-modal .pp-upload-left').style.display = '';
        document.getElementById('pp-up-submit').style.display = '';
        var inp = document.getElementById('pp-up-input');
        if (inp) inp.value = '';
        document.getElementById('pp-up-chip').classList.remove('show');
        document.getElementById('pp-up-validate').className = 'pp-upload-validate';
        document.getElementById('pp-up-validate').innerHTML = '';
        document.getElementById('pp-up-progress').classList.remove('show');
        document.getElementById('pp-up-fill').style.width   = '0%';
        document.getElementById('pp-up-pct').textContent    = '0%';
        document.getElementById('pp-up-submit').disabled    = true;
        document.getElementById('pp-drop-zone').classList.remove('dragover');
    }
 
    /* ── file chosen via input / drop ───────────────────────── */
    window.ppFileChosen = function (file) {
        if (!file) return;
        if (ppIsReadOnlyDocumentKey(_key)) return;
        _file = file;
 
        var ext      = file.name.split('.').pop().toLowerCase();
        var chipIcon = '📄';
        if (['xlsx', 'xls'].indexOf(ext) !== -1) chipIcon = '📊';
        if (['docx', 'doc'].indexOf(ext) !== -1) chipIcon = '📝';
        if (ext === 'pdf') chipIcon = '📕';
 
        document.getElementById('pp-up-chip-icon').textContent = chipIcon;
        document.getElementById('pp-up-chip-name').textContent = file.name;
        document.getElementById('pp-up-chip-size').textContent = ppFmtSize(file.size);
        document.getElementById('pp-up-chip').classList.add('show');
 
        var validateEl = document.getElementById('pp-up-validate');
 
        if (_accept !== '*') {
            var allowed = _accept.replace(/\./g, '').toLowerCase().split(',');
            if (!(allowed.indexOf(ext) !== -1)) {
                validateEl.className = 'pp-upload-validate show err';
                validateEl.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>&nbsp;Wrong file type — requires <strong>' + _type + '</strong>, got <strong>' + ext.toUpperCase() + '</strong>.';
                _valid = false;
                document.getElementById('pp-up-submit').disabled = true;
                return;
            }
        }
 
        validateEl.className = 'pp-upload-validate show ok';
        validateEl.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>&nbsp;File looks good — ready to upload.';
        _valid = true;
        document.getElementById('pp-up-submit').disabled = false;
    };
 
    window.ppRemoveFile = function () { ppResetUploadState(); };
 
    /* drag-and-drop on the drop zone */
    var dz = document.getElementById('pp-drop-zone');
    dz.addEventListener('dragover',  function (e) { e.preventDefault(); dz.classList.add('dragover'); });
    dz.addEventListener('dragleave', function (e) { if (!dz.contains(e.relatedTarget)) dz.classList.remove('dragover'); });
    dz.addEventListener('drop',      function (e) { e.preventDefault(); dz.classList.remove('dragover'); var f = e.dataTransfer.files[0]; if (f) ppFileChosen(f); });
 
    /* ── perform upload ─────────────────────────────────────── */
    window.ppDoUpload = function () {
        if (!_file || !_valid) return;
        if (ppIsReadOnlyDocumentKey(_key)) return;

        /* Detect whether this is a service-record file upload */
        var isSrm        = _key && _key.indexOf('srm_') === 0;
        var isSrmTile    = _key === 'SERVICE_RECORDS';
        var postUrl      = _uploadUrl;

        var fd = new FormData();
        fd.append('_token', (document.querySelector('meta[name="csrf-token"]') || {}).content || '');

        /* DOM refs — declared here so every branch below can use them */
        var progressWrap = document.getElementById('pp-up-progress');
        var fill         = document.getElementById('pp-up-fill');
        var pct          = document.getElementById('pp-up-pct');
        var submitBtn    = document.getElementById('pp-up-submit');
        var validateEl   = document.getElementById('pp-up-validate');

        if (isSrmTile) {
            /* Tile click — no existing record ID.
               Step 1: create a service record using the filename as title.
               Step 2: upload the file to the new record.                  */
            var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

            progressWrap.classList.add('show');
            submitBtn.disabled = true;
            fill.style.width   = '10%';
            pct.textContent    = 'Creating record…';

            fetch(_srmApiBase, {
                method:  'POST',
                headers: {
                    'Content-Type':     'application/json',
                    'Accept':           'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN':     csrf,
                },
                body: JSON.stringify({
                    title:       _file.name.replace(/\.[^.]+$/, ''), // filename without ext
                    description: null,
                    date_issued: null,
                }),
            })
            .then(function (r) {
                if (!r.ok) return r.json().then(function (e) { throw new Error(e.message || 'Could not create record.'); });
                return r.json();
            })
            .then(function (res) {
                fill.style.width = '40%';
                pct.textContent  = 'Uploading file…';

                var fileFd = new FormData();
                fileFd.append('_token', csrf);
                fileFd.append('file', _file);

                return fetch(_srmApiBase + '/' + res.id + '/files', {
                    method:  'POST',
                    headers: {
                        'Accept':           'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN':     csrf,
                    },
                    body: fileFd,
                });
            })
            .then(function (r) {
                if (!r.ok) return r.json().then(function (e) { throw new Error(e.message || 'Upload failed.'); });
                return r.json();
            })
            .then(function () {
                fill.style.width = '100%';
                pct.textContent  = '100%';
                validateEl.className = 'pp-upload-validate show ok';
                validateEl.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>&nbsp;Service record created and file uploaded!';

                if (_cell) {
                    _cell.dataset.done = '1';
                    _cell.classList.add('is-done');
                    var wrap = _cell.querySelector('.pp-ficon-wrap');
                    if (wrap && !wrap.querySelector('.pp-fcheck')) {
                        var chk = document.createElement('div');
                        chk.className = 'pp-fcheck';
                        chk.innerHTML = '<svg width="9" height="9" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>';
                        wrap.appendChild(chk);
                    }
                    var fnameRow = _cell.querySelector('.pp-fname-row');
                    var chev     = fnameRow && fnameRow.querySelector('.pp-fchev');
                    if (chev) {
                        var badge = document.createElement('span');
                        badge.className   = 'pp-freplace-badge';
                        badge.textContent = 'Records';
                        chev.replaceWith(badge);
                    }
                }

                if (typeof window.ppSrmLoadGlobal === 'function') window.ppSrmLoadGlobal();
                setTimeout(function () { ppResetUploadState(); }, 900);
            })
            .catch(function (e) {
                fill.style.width = '0%';
                validateEl.className = 'pp-upload-validate show err';
                validateEl.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>&nbsp;' + (e.message || 'Upload failed.');
                submitBtn.disabled = false;
            });
            return; // skip the XHR block below
        }

        if (isSrm) {
            /* ServiceRecordController::uploadFile expects the field 'file',
               posted to  /service-records/{recordId}/files              */
            var recordId = _key.slice(4);            // strip the leading 'srm_'
            postUrl = _srmApiBase + '/' + recordId + '/files';
            fd.append('file', _file);
        } else {
            fd.append('document',     _file);
            fd.append('document_key', _key);
        }
 
        progressWrap.classList.add('show');
        submitBtn.disabled = true;
 
        var xhr = new XMLHttpRequest();
 
        xhr.upload.addEventListener('progress', function (e) {
            if (e.lengthComputable) {
                var p = Math.round(e.loaded / e.total * 100);
                fill.style.width = p + '%';
                pct.textContent  = p + '%';
            }
        });
 
        xhr.addEventListener('load', function () {
            if (xhr.status >= 200 && xhr.status < 300) {
                fill.style.width = '100%';
                pct.textContent  = '100%';
                validateEl.className = 'pp-upload-validate show ok';
                validateEl.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>&nbsp;Uploaded successfully!';
 
                /* Update the grid cell state */
                if (_cell) {
                    var wasNew = _cell.dataset.done !== '1';
                    _cell.dataset.done = '1';
                    _cell.classList.add('is-done');
 
                    var wrap = _cell.querySelector('.pp-ficon-wrap');
                    if (wrap && !wrap.querySelector('.pp-fcheck')) {
                        var chk = document.createElement('div');
                        chk.className = 'pp-fcheck';
                        chk.innerHTML = '<svg width="9" height="9" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>';
                        wrap.appendChild(chk);
                    }
                    var fnameRow = _cell.querySelector('.pp-fname-row');
                    var chev     = fnameRow && fnameRow.querySelector('.pp-fchev');
                    if (chev) {
                        var badge = document.createElement('span');
                        badge.className   = 'pp-freplace-badge';
                        badge.textContent = 'Upload';
                        chev.replaceWith(badge);
                    }
 
                    if (wasNew) {
                        var uploadedEl = document.getElementById('stat-uploaded');
                        var missingEl  = document.getElementById('stat-missing');
                        if (uploadedEl && missingEl) {
                            var newUploaded = parseInt(uploadedEl.textContent, 10) + 1;
                            var newMissing  = parseInt(missingEl.textContent,  10) - 1;
                            uploadedEl.textContent = newUploaded;
                            missingEl.textContent  = Math.max(0, newMissing);
                            missingEl.style.color  = newMissing <= 0 ? '#34d399' : '#f87171';
                            uploadedEl.classList.remove('pp-stat-flash');
                            missingEl.classList.remove('pp-stat-flash');
                            void uploadedEl.offsetWidth;
                            uploadedEl.classList.add('pp-stat-flash');
                            missingEl.classList.add('pp-stat-flash');
                        }
                    }
                }
 
                /*
                 * Re-fetch the file list from the API so the right panel
                 * reflects the database and not just the in-memory state.
                 */
                ppFetchFileList(_key);

                /* If this was a service-record upload, reload the SR modal list */
                if (isSrm && typeof window.ppSrmLoadGlobal === 'function') {
                    window.ppSrmLoadGlobal();
                }

                setTimeout(function () { ppResetUploadState(); }, 900);
 
            } else {
                var msg = 'Upload failed. Please try again.';
                try { msg = JSON.parse(xhr.responseText).message || msg; } catch (e) {}
                validateEl.className = 'pp-upload-validate show err';
                validateEl.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>&nbsp;' + msg;
                submitBtn.disabled = false;
            }
        });
 
        xhr.addEventListener('error', function () {
            validateEl.className = 'pp-upload-validate show err';
            validateEl.innerHTML = 'Network error. Please try again.';
            submitBtn.disabled = false;
        });
 
        xhr.open('POST', postUrl);
        xhr.send(fd);
    };

    /* ── Delete: show confirmation modal ────────────────────── */
    window.ppConfirmDeleteFile = function (docId, fileName) {
        if (ppIsReadOnlyDocumentKey(_key)) return;
        var modal = document.getElementById('pp-doc-delete-modal');
        document.getElementById('pp-doc-del-filename').textContent = fileName || 'this file';
        document.getElementById('pp-doc-del-confirm-btn').onclick = function () {
            ppDoDeleteFile(docId);
        };
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    window.ppCloseDocDeleteModal = function () {
        document.getElementById('pp-doc-delete-modal').classList.remove('active');
        if (!document.querySelector('.pp-modal-backdrop.active, #pp-upload-modal.active, #pp-file-modal.active, #pp-avatar-modal.active, .pp-ld-modal-backdrop.active')) {
            document.body.style.overflow = '';
        }
    };

    function ppDoDeleteFile(docId) {
        ppCloseDocDeleteModal();
        var csrf = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
        var url  = _deleteApiBase + '/' + docId;

        fetch(url, {
            method: 'DELETE',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
        })
        .then(function (res) {
            if (!res.ok) return res.json().then(function (e) { throw e; });
            return res.json();
        })
        .then(function () {
            var entry = document.querySelector('#pp-up-file-list [data-doc-id="' + docId + '"]');
            if (entry) entry.remove();

            var remaining = document.querySelectorAll('#pp-up-file-list .pp-upload-file-entry').length;
            if (remaining === 0) {
                document.getElementById('pp-up-empty').style.display = 'flex';

                if (_cell) {
                    _cell.dataset.done = '0';
                    _cell.classList.remove('is-done');
                    var chk = _cell.querySelector('.pp-fcheck');
                    if (chk) chk.remove();
                    var badge = _cell.querySelector('.pp-freplace-badge');
                    if (badge) {
                        var chev = document.createElement('span');
                        chev.className   = 'pp-fchev';
                        chev.textContent = '›';
                        badge.replaceWith(chev);
                    }

                    var uploadedEl = document.getElementById('stat-uploaded');
                    var missingEl  = document.getElementById('stat-missing');
                    if (uploadedEl && missingEl) {
                        var newUploaded = Math.max(0, parseInt(uploadedEl.textContent, 10) - 1);
                        var newMissing  = parseInt(missingEl.textContent, 10) + 1;
                        uploadedEl.textContent = newUploaded;
                        missingEl.textContent  = newMissing;
                        missingEl.style.color  = '#f87171';
                        uploadedEl.classList.remove('pp-stat-flash');
                        missingEl.classList.remove('pp-stat-flash');
                        void uploadedEl.offsetWidth;
                        uploadedEl.classList.add('pp-stat-flash');
                        missingEl.classList.add('pp-stat-flash');
                    }
                }
            }
        })
        .catch(function (err) {
            if (typeof Modal !== 'undefined') {
                Modal.error({ title: 'Delete Failed', message: (err && err.message) || 'Server error. Please try again.' });
            } else {
                alert('Delete failed: ' + ((err && err.message) || 'Server error.'));
            }
        });
    }

}());
 


    window.ppDeleteUploadedFile = function (btn, docId) {

        if (!confirm('Delete this file? This cannot be undone.')) return;

        var csrfToken = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

        var url = _deleteApiBase + '/' + docId;

        btn.disabled = true;

        btn.style.opacity = '0.5';

        fetch(url, {

            method: 'DELETE',

            headers: {

                'X-Requested-With': 'XMLHttpRequest',

                'Accept': 'application/json',

                'X-CSRF-TOKEN': csrfToken,

            },

        })

        .then(function (res) {

            if (!res.ok) return res.json().then(function (e) { throw e; });

            return res.json();

        })

        .then(function () {

            var entry = btn.closest('.pp-upload-file-entry');

            if (entry) {

                entry.style.transition = 'opacity 0.2s, transform 0.2s';

                entry.style.opacity = '0';

                entry.style.transform = 'translateX(10px)';

                setTimeout(function () {

                    entry.remove();

                    var list = document.getElementById('pp-up-file-list');

                    var empty = document.getElementById('pp-up-empty');

                    var remaining = list.querySelectorAll('.pp-upload-file-entry');

                    if (remaining.length === 0 && empty) empty.style.display = 'flex';

                }, 220);

            }

            ppFetchFileList(_key, function (data) {

                if (_cell && (!data || data.length === 0)) {

                    _cell.dataset.done = '0';

                    _cell.classList.remove('is-done');

                    var chk = _cell.querySelector('.pp-fcheck');

                    if (chk) chk.remove();

                    var badge = _cell.querySelector('.pp-freplace-badge');

                    if (badge) {

                        var chev = document.createElement('span');

                        chev.className = 'pp-fchev';

                        chev.textContent = '›';

                        badge.replaceWith(chev);

                    }

                    var uploadedEl = document.getElementById('stat-uploaded');

                    var missingEl = document.getElementById('stat-missing');

                    if (uploadedEl && missingEl) {

                        var u = Math.max(0, parseInt(uploadedEl.textContent, 10) - 1);

                        var m = parseInt(missingEl.textContent, 10) + 1;

                        uploadedEl.textContent = u;

                        missingEl.textContent = m;

                        missingEl.style.color = m > 0 ? '#f87171' : '#34d399';

                    }

                }

            });

        })

        .catch(function (err) {

            btn.disabled = false;

            btn.style.opacity = '';

            alert('Delete failed: ' + (err.message || 'Server error.'));

        });

    };
window.ppViewUploadedFile = function (url, name, mime) {
    window.open(url, '_blank');
};
</script>

{{-- ══ Avatar Upload Modal ══ --}}
<div id="pp-avatar-modal" onclick="ppAvatarBackdrop(event)">
    <div class="pp-avatar-box">
        <div class="pp-avatar-head">
            <span class="pp-avatar-head-title">Change Profile Photo</span>
            <button class="pp-avatar-head-close" onclick="ppCloseAvatarModal()">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="pp-avatar-body">

            {{-- Live preview --}}
            <div class="pp-avatar-preview-wrap">
                <div class="pp-avatar-preview" id="pp-av-preview">
                    @if($user->profile_image)
                        <img src="{{ asset('storage/' . $user->profile_image) }}" id="pp-av-preview-img" alt="preview">
                    @else
                        <div class="pp-avatar-preview-initials" id="pp-av-preview-initials">{{ $initials }}</div>
                        <img src="" id="pp-av-preview-img" alt="preview" style="display:none;">
                    @endif
                </div>
            </div>

            {{-- Drop zone --}}
            <div class="pp-avatar-drop" id="pp-av-drop">
                <input type="file" id="pp-av-input" accept="image/jpeg,image/png,image/webp,image/gif"
                       onchange="ppAvatarFileChosen(this.files[0])">
                <div class="pp-avatar-drop-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                </div>
                <div class="pp-avatar-drop-title">Drop image here or click to browse</div>
                <div class="pp-avatar-drop-hint">JPG, PNG, WEBP — max 10 MB</div>
            </div>

            <div class="pp-avatar-validate" id="pp-av-validate"></div>
            <div class="pp-avatar-progress" id="pp-av-progress">
                <div class="pp-avatar-progress-bar">
                    <div class="pp-avatar-progress-fill" id="pp-av-fill"></div>
                </div>
                <div class="pp-avatar-progress-pct" id="pp-av-pct">0%</div>
            </div>
        </div>
        <div class="pp-avatar-foot">
            <button class="pp-avatar-cancel" onclick="ppCloseAvatarModal()">Cancel</button>
            <button class="pp-avatar-submit" id="pp-av-submit" disabled onclick="ppDoAvatarUpload()">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                Save Photo
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    var _file = null;
    var _valid = false;

    window.ppOpenAvatarModal = function () {
        ppResetAvatarState();
        document.getElementById('pp-avatar-modal').classList.add('active');
        document.body.style.overflow = 'hidden';
    };
    window.ppCloseAvatarModal = function () {
        document.getElementById('pp-avatar-modal').classList.remove('active');
        ppResetAvatarState();
        if (!document.querySelector('.pp-modal-backdrop.active, #pp-upload-modal.active, #pp-file-modal.active, #pp-avatar-modal.active')) {
            document.body.style.overflow = '';
        }
    };
    window.ppAvatarBackdrop = function (e) {
        if (e.target === document.getElementById('pp-avatar-modal')) ppCloseAvatarModal();
    };

    function ppResetAvatarState() {
        _file = null; _valid = false;
        document.getElementById('pp-av-input').value = '';
        document.getElementById('pp-av-validate').className = 'pp-avatar-validate';
        document.getElementById('pp-av-validate').innerHTML = '';
        document.getElementById('pp-av-progress').classList.remove('show');
        document.getElementById('pp-av-fill').style.width = '0%';
        document.getElementById('pp-av-pct').textContent = '0%';
        document.getElementById('pp-av-submit').disabled = true;
        document.getElementById('pp-av-drop').classList.remove('dragover');
    }

    window.ppAvatarFileChosen = function (file) {
        if (!file) return;
        var allowed = ['image/jpeg','image/png','image/webp','image/gif'];
        var validateEl = document.getElementById('pp-av-validate');
        var maxSize = 10 * 1024 * 1024; // 10MB

        if (!(allowed.indexOf(file.type) !== -1)) {
            validateEl.className = 'pp-avatar-validate show err';
            validateEl.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>&nbsp;Only JPG, PNG or WEBP images are allowed.';
            _valid = false;
            document.getElementById('pp-av-submit').disabled = true;
            return;
        }
        if (file.size > maxSize) {
            validateEl.className = 'pp-avatar-validate show err';
            validateEl.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>&nbsp;Image must be under 10 MB.';
            _valid = false;
            document.getElementById('pp-av-submit').disabled = true;
            return;
        }

        _file = file;
        _valid = true;

        // Live preview
        var reader = new FileReader();
        reader.onload = function (e) {
            var img = document.getElementById('pp-av-preview-img');
            var initials = document.getElementById('pp-av-preview-initials');
            img.src = e.target.result;
            img.style.display = 'block';
            if (initials) initials.style.display = 'none';
        };
        reader.readAsDataURL(file);

        validateEl.className = 'pp-avatar-validate show ok';
        validateEl.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>&nbsp;Image ready — click Save Photo to update.';
        document.getElementById('pp-av-submit').disabled = false;
    };

    window.ppDoAvatarUpload = function () {
        if (!_file || !_valid) return;

        var fd = new FormData();
        fd.append('_token', (document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '') || '');
        fd.append('_method', 'PUT');
        fd.append('profile_image', _file);

        // Send full_name so validation passes (it's required)
        // but the controller will only update profile_image since
        // the other fields are guarded with $request->has() checks.
        var fullNameInput = document.querySelector('#pp-form input[name="full_name"]');
        if (fullNameInput) fd.append('full_name', fullNameInput.value);

        var progressWrap = document.getElementById('pp-av-progress');
        var fill         = document.getElementById('pp-av-fill');
        var pct          = document.getElementById('pp-av-pct');
        var submitBtn    = document.getElementById('pp-av-submit');
        var validateEl   = document.getElementById('pp-av-validate');

        progressWrap.classList.add('show');
        submitBtn.disabled = true;

        var xhr = new XMLHttpRequest();
        xhr.upload.addEventListener('progress', function (e) {
            if (e.lengthComputable) {
                var p = Math.round(e.loaded / e.total * 100);
                fill.style.width = p + '%';
                pct.textContent  = p + '%';
            }
        });
        xhr.addEventListener('load', function () {
            if (xhr.status >= 200 && xhr.status < 400) {
                fill.style.width = '100%';
                pct.textContent  = '100%';
      
          validateEl.className = 'pp-avatar-validate show ok';
                validateEl.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>&nbsp;Photo updated successfully!';

                // Update the avatar ring on the page immediately
                var previewSrc = document.getElementById('pp-av-preview-img').src;
                var ringImg = document.getElementById('pp-avatar-img');
                if (ringImg && ringImg.tagName === 'IMG') {
                    ringImg.src = previewSrc;
                } else {
                    // was initials div — replace with img
                    var newImg = document.createElement('img');
                    newImg.src = previewSrc;
                    newImg.id  = 'pp-avatar-img';
                    newImg.alt = 'Profile photo';
                    newImg.style.cssText = 'width:82px;height:82px;border-radius:50%;display:block;object-fit:cover;';
                    if (ringImg) ringImg.replaceWith(newImg);
                }
                setTimeout(function () { ppCloseAvatarModal(); }, 900);
            } else {
                var msg = 'Upload failed. Please try again.';
                try { msg = (function(){ var _p; try { _p = JSON.parse(xhr.responseText); } catch(e){} return (_p && _p.message) ? _p.message : msg; }()); } catch(e) {}
                validateEl.className = 'pp-avatar-validate show err';
                validateEl.innerHTML = '<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>&nbsp;' + msg;
                submitBtn.disabled = false;
            }
        });
        xhr.addEventListener('error', function () {
            validateEl.className = 'pp-avatar-validate show err';
            validateEl.innerHTML = 'Network error. Please try again.';
            submitBtn.disabled = false;
        });
        xhr.open('POST', '{{ route($updateRoute) }}');
        xhr.send(fd);
    };

    // Drag and drop
    var dz = document.getElementById('pp-av-drop');
    dz.addEventListener('dragover',  function (e) { e.preventDefault(); dz.classList.add('dragover'); });
    dz.addEventListener('dragleave', function (e) { if (!dz.contains(e.relatedTarget)) dz.classList.remove('dragover'); });
    dz.addEventListener('drop',      function (e) { e.preventDefault(); dz.classList.remove('dragover'); var f = e.dataTransfer.files[0]; if (f) ppAvatarFileChosen(f); });

    // Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && document.getElementById('pp-avatar-modal').classList.contains('active')) {
            ppCloseAvatarModal();
        }
    });
}());
</script>
{{-- ══ Bulk Delete Confirmation Modal ══ --}}
<div id="pp-bulk-confirm-modal" style="
    display:none; position:fixed; inset:0; z-index:10400;
    background:rgba(4,12,40,0.75);
    backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px);
    align-items:center; justify-content:center; padding:20px;
">
    <div style="
        background:rgba(9,26,74,0.96);
        backdrop-filter:blur(28px);
        border:1px solid rgba(255,255,255,0.18);
        border-radius:16px; width:100%; max-width:400px;
        box-shadow:0 32px 80px rgba(0,0,0,0.6);
        overflow:hidden;
        animation: ppUpIn .22s cubic-bezier(.34,1.2,.64,1) both;
    ">
        {{-- Header --}}
        <div style="display:flex;align-items:center;gap:12px;padding:20px 20px 16px;">
            <div style="
                width:40px;height:40px;border-radius:10px;flex-shrink:0;
                background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.3);
                display:flex;align-items:center;justify-content:center;
            ">
                <svg width="18" height="18" fill="none" stroke="#f87171" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2"/>
                </svg>
            </div>
            <div style="flex:1;min-width:0;">
                <div id="pp-bulk-confirm-title" style="font-size:15px;font-weight:700;color:#fff;letter-spacing:0.2px;"></div>
            </div>
            <button onclick="ppBulkConfirmClose()" style="
                width:28px;height:28px;border-radius:7px;
                border:1px solid rgba(255,255,255,0.15);background:rgba(255,255,255,0.07);
                color:rgba(255,255,255,0.5);cursor:pointer;
                display:flex;align-items:center;justify-content:center;flex-shrink:0;
            ">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>

        {{-- Body --}}
        <div style="padding:0 20px 20px;">
            <div id="pp-bulk-confirm-msg" style="
                font-size:13px;color:rgba(255,255,255,0.65);
                line-height:1.6;padding:14px;border-radius:10px;
                background:rgba(239,68,68,0.08);
                border:1px solid rgba(239,68,68,0.18);
            "></div>
        </div>

        {{-- Footer --}}
        <div style="
            display:flex;align-items:center;justify-content:flex-end;gap:10px;
            padding:14px 20px 18px;
            border-top:1px solid rgba(255,255,255,0.08);
        ">
            <button onclick="ppBulkConfirmClose()" style="
                padding:8px 18px;border-radius:8px;
                border:1px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.07);
                color:rgba(255,255,255,0.65);font-size:13px;font-weight:600;cursor:pointer;
                font-family:'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
                transition:all .15s;
            " onmouseover="this.style.background='rgba(255,255,255,0.12)';this.style.color='#fff'"
               onmouseout="this.style.background='rgba(255,255,255,0.07)';this.style.color='rgba(255,255,255,0.65)'">
                Cancel
            </button>
            <button id="pp-bulk-confirm-btn" style="
                padding:8px 22px;border-radius:8px;border:none;
                background:linear-gradient(135deg,#ef4444,#dc2626);
                color:#fff;font-size:13px;font-weight:700;cursor:pointer;
                font-family:'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
                display:inline-flex;align-items:center;gap:7px;
                box-shadow:0 2px 10px rgba(239,68,68,0.35);transition:all .15s;
            " onmouseover="this.style.opacity='0.88';this.style.transform='translateY(-1px)'"
               onmouseout="this.style.opacity='1';this.style.transform='translateY(0)'">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                </svg>
                Delete
            </button>
        </div>
    </div>
</div>
{{-- ══ Delete Confirmation Modal ══ --}}
<div id="pp-del-modal" style="display:none;position:fixed;inset:0;z-index:10500;background:rgba(4,12,40,0.78);backdrop-filter:blur(8px);align-items:center;justify-content:center;padding:20px;">
    <div style="background:rgba(9,26,74,0.96);backdrop-filter:blur(28px) saturate(1.5);border:1px solid rgba(255,255,255,0.18);border-radius:16px;width:100%;max-width:380px;box-shadow:0 32px 80px rgba(0,0,0,0.6),inset 0 1px 0 rgba(255,255,255,0.10);overflow:hidden;animation:ppUpIn .24s cubic-bezier(.34,1.2,.64,1) both;position:relative;">
        <div style="position:absolute;top:0;left:10%;right:10%;height:1px;background:linear-gradient(to right,transparent,rgba(255,255,255,0.3),transparent);pointer-events:none;z-index:2;"></div>
        <div style="display:flex;align-items:center;gap:12px;padding:18px 18px 14px;border-bottom:1px solid rgba(255,255,255,0.08);">
            <div style="width:38px;height:38px;border-radius:10px;flex-shrink:0;background:rgba(239,68,68,0.15);border:1px solid rgba(239,68,68,0.28);display:flex;align-items:center;justify-content:center;">
                <svg width="17" height="17" fill="none" stroke="#f87171" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4h6v2"/></svg>
            </div>
            <span id="pp-del-title" style="flex:1;font-size:14px;font-weight:700;color:#fff;font-family:'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;"></span>
            <button onclick="ppDelClose()" style="width:26px;height:26px;border-radius:7px;border:1px solid rgba(255,255,255,0.15);background:rgba(255,255,255,0.07);color:rgba(255,255,255,0.5);cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .13s;" onmouseover="this.style.background='rgba(239,68,68,0.2)';this.style.color='#fca5a5'" onmouseout="this.style.background='rgba(255,255,255,0.07)';this.style.color='rgba(255,255,255,0.5)'">
                <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div style="padding:16px 18px 18px;display:flex;flex-direction:column;gap:10px;">
            <div id="pp-del-msg" style="background:rgba(239,68,68,0.07);border:1px solid rgba(239,68,68,0.16);border-radius:10px;padding:12px 14px;font-size:13px;color:rgba(255,255,255,0.65);line-height:1.6;font-family:'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;"></div>
            <div style="display:flex;align-items:center;gap:6px;font-size:11.5px;color:#f87171;font-family:'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                This action cannot be undone.
            </div>
        </div>
        <div style="display:flex;justify-content:flex-end;gap:8px;padding:12px 18px 16px;border-top:1px solid rgba(255,255,255,0.08);">
            <button onclick="ppDelClose()" style="padding:7px 16px;border-radius:8px;border:1px solid rgba(255,255,255,0.18);background:rgba(255,255,255,0.07);color:rgba(255,255,255,0.65);font-size:13px;font-weight:600;cursor:pointer;font-family:'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;transition:all .15s;" onmouseover="this.style.background='rgba(255,255,255,0.12)';this.style.color='#fff'" onmouseout="this.style.background='rgba(255,255,255,0.07)';this.style.color='rgba(255,255,255,0.65)'">Cancel</button>
            <button id="pp-del-confirm" style="padding:7px 20px;border-radius:8px;border:none;background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;font-size:13px;font-weight:700;cursor:pointer;font-family:'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;display:inline-flex;align-items:center;gap:6px;box-shadow:0 2px 10px rgba(239,68,68,0.35);transition:all .15s;" onmouseover="this.style.opacity='0.88';this.style.transform='translateY(-1px)'" onmouseout="this.style.opacity='1';this.style.transform='translateY(0)'">
                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                Delete
            </button>
        </div>
    </div>
</div>

<script>
(function () {
    var modal = document.getElementById('pp-del-modal');
    var csrf  = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

    window.ModalDelete = function (url, title, msg) {
        document.getElementById('pp-del-title').textContent = title || 'Delete this record?';
        document.getElementById('pp-del-msg').textContent   = msg   || 'This will be permanently removed.';
        var btn = document.getElementById('pp-del-confirm');
        var fresh = btn.cloneNode(true);
        btn.replaceWith(fresh);
        fresh.addEventListener('mouseover', function () { this.style.opacity='0.88'; this.style.transform='translateY(-1px)'; });
        fresh.addEventListener('mouseout',  function () { this.style.opacity='1';    this.style.transform='translateY(0)'; });
        fresh.addEventListener('click', function () { ppDelClose(); ppDelSubmit(url); });
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
    };

    window.ppDelClose = function () {
        modal.style.display = 'none';
        document.body.style.overflow = '';
    };

    modal.addEventListener('click', function (e) { if (e.target === this) ppDelClose(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && modal.style.display === 'flex') ppDelClose(); });

    function ppDelSubmit(url) {
        fetch(url, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
            body: JSON.stringify({ _method: 'DELETE' }),
        })
        .then(function (r) { if (!r.ok) return r.json().then(function (e) { throw e; }); return r.json(); })
        .then(function () {
            document.querySelectorAll('#pp-ld-tbody .pp-ld-row').forEach(function (row) {
                var b = row.querySelector('.pp-ld-btn-del');
                if (b && (b.getAttribute('onclick') || '').includes(url)) row.remove();
            });
            document.querySelectorAll('#pp-ld-tbody .pp-ld-row').forEach(function (r, i) {
                var c = r.querySelector('.pp-ld-row-num'); if (c) c.textContent = i + 1;
            });
            var count = document.querySelectorAll('#pp-ld-tbody .pp-ld-row').length;
            var badge = document.getElementById('pp-ld-total-badge'); if (badge) badge.textContent = count;
            var wrap  = document.getElementById('pp-ld-table-wrap');  if (wrap)  wrap.style.display  = count ? '' : 'none';
            var empty = document.getElementById('pp-ld-empty');       if (empty) empty.style.display = count ? 'none' : '';
            if (typeof ppLdApplyFilters === 'function') ppLdApplyFilters();
            if (typeof Modal !== 'undefined') Modal.success({ title: 'Deleted', message: 'Record permanently deleted.' });
        })
        .catch(function (e) {
            if (typeof Modal !== 'undefined') Modal.error({ title: 'Failed', message: (e && e.message) || 'Server error.' });
        });
    }
}());
</script>


{{-- ══ Document Delete Confirmation Modal ══ --}}
<style>
#pp-doc-delete-modal {
    display: none; position: fixed; inset: 0; z-index: 10600;
    background: rgba(4,12,40,0.80);
    backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);
    align-items: center; justify-content: center; padding: 20px;
}
#pp-doc-delete-modal.active { display: flex; }
.pp-doc-del-box {
    background: linear-gradient(160deg, rgba(15,28,80,0.98) 0%, rgba(9,20,58,0.98) 100%);
    border: 1px solid rgba(255,255,255,0.14);
    border-radius: 20px; width: 100%; max-width: 400px;
    box-shadow: 0 40px 100px rgba(0,0,0,0.7), inset 0 1px 0 rgba(255,255,255,0.10);
    overflow: hidden;
    animation: ppDocDelIn .28s cubic-bezier(.34,1.3,.64,1) both;
    position: relative;
}
@keyframes ppDocDelIn {
    from { opacity:0; transform: scale(0.88) translateY(20px); }
    to   { opacity:1; transform: scale(1)    translateY(0);    }
}
.pp-doc-del-box::before {
    content: '';
    position: absolute; top: 0; left: 0; right: 0; height: 2px;
    background: linear-gradient(90deg, transparent 0%, rgba(239,68,68,0.7) 50%, transparent 100%);
}
.pp-doc-del-head {
    display: flex; align-items: flex-start; gap: 14px;
    padding: 26px 22px 18px;
}
.pp-doc-del-icon-wrap {
    width: 52px; height: 52px; border-radius: 14px; flex-shrink: 0;
    background: rgba(239,68,68,0.14);
    border: 1px solid rgba(239,68,68,0.30);
    display: flex; align-items: center; justify-content: center;
    box-shadow: 0 4px 20px rgba(239,68,68,0.20);
}
.pp-doc-del-icon-wrap svg { display: block; }
.pp-doc-del-titles { flex: 1; min-width: 0; padding-top: 2px; }
.pp-doc-del-title {
    font-size: 16px; font-weight: 700; color: #fff;
    letter-spacing: 0.2px; line-height: 1.3;
    font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
}
.pp-doc-del-subtitle {
    font-size: 12.5px; color: rgba(255,255,255,0.45);
    margin-top: 4px; line-height: 1.5; font-style: italic;
}
.pp-doc-del-close {
    width: 28px; height: 28px; border-radius: 8px; flex-shrink: 0;
    border: 1px solid rgba(255,255,255,0.13);
    background: rgba(255,255,255,0.06);
    color: rgba(255,255,255,0.40); cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    transition: all .15s; margin-top: 2px;
}
.pp-doc-del-close:hover { background: rgba(239,68,68,0.18); border-color: rgba(239,68,68,0.35); color: #fca5a5; }
.pp-doc-del-body { padding: 0 22px 20px; }
.pp-doc-del-file-chip {
    display: flex; align-items: center; gap: 10px;
    background: rgba(239,68,68,0.07);
    border: 1px solid rgba(239,68,68,0.18);
    border-radius: 12px; padding: 12px 14px;
}
.pp-doc-del-file-chip-icon { font-size: 22px; flex-shrink: 0; line-height: 1; }
.pp-doc-del-file-chip-info { flex: 1; min-width: 0; }
.pp-doc-del-file-name {
    font-size: 13px; font-weight: 700; color: #fff;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.pp-doc-del-warn {
    display: flex; align-items: center; gap: 7px;
    margin-top: 12px; padding: 10px 14px; border-radius: 10px;
    background: rgba(251,191,36,0.08);
    border: 1px solid rgba(251,191,36,0.18);
    font-size: 12px; color: #fbbf24; line-height: 1.5;
}
.pp-doc-del-warn svg { flex-shrink: 0; }
.pp-doc-del-foot {
    display: flex; align-items: center; justify-content: flex-end; gap: 10px;
    padding: 14px 22px 22px;
    border-top: 1px solid rgba(255,255,255,0.07);
}
.pp-doc-del-cancel {
    padding: 9px 20px; border-radius: 9px;
    border: 1px solid rgba(255,255,255,0.16);
    background: rgba(255,255,255,0.07);
    color: rgba(255,255,255,0.65);
    font-size: 13px; font-weight: 600; cursor: pointer;
    font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    transition: all .15s;
}
.pp-doc-del-cancel:hover { background: rgba(255,255,255,0.13); color: #fff; border-color: rgba(255,255,255,0.28); }
.pp-doc-del-confirm {
    padding: 9px 22px; border-radius: 9px; border: none;
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: #fff; font-size: 13px; font-weight: 700; cursor: pointer;
    font-family: 'HelveticaNow','Helvetica Neue',Helvetica,Arial,sans-serif;
    display: inline-flex; align-items: center; gap: 7px;
    box-shadow: 0 3px 14px rgba(239,68,68,0.40); transition: all .15s;
}
.pp-doc-del-confirm:hover { opacity: 0.88; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(239,68,68,0.50); }
.pp-doc-del-confirm svg { display: block; }
</style>

<div id="pp-doc-delete-modal" onclick="if(event.target===this)ppCloseDocDeleteModal()">
    <div class="pp-doc-del-box">
        <div class="pp-doc-del-head">
            <div class="pp-doc-del-icon-wrap">
                <svg width="22" height="22" fill="none" stroke="#f87171" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/>
                    <path d="M10 11v6M14 11v6"/>
                    <path d="M9 6V4h6v2"/>
                </svg>
            </div>
            <div class="pp-doc-del-titles">
                <div class="pp-doc-del-title">Delete Document</div>
                <div class="pp-doc-del-subtitle">This will permanently remove the file from the system.</div>
            </div>
            <button class="pp-doc-del-close" onclick="ppCloseDocDeleteModal()">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
        </div>
        <div class="pp-doc-del-body">
            <div class="pp-doc-del-file-chip">
                <div class="pp-doc-del-file-chip-icon">&#128196;</div>
                <div class="pp-doc-del-file-chip-info">
                    <div class="pp-doc-del-file-name" id="pp-doc-del-filename">&#8212;</div>
                </div>
            </div>
            <div class="pp-doc-del-warn">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                This action cannot be undone. The uploaded file will be permanently deleted.
            </div>
        </div>
        <div class="pp-doc-del-foot">
            <button class="pp-doc-del-cancel" onclick="ppCloseDocDeleteModal()">Cancel</button>
            <button class="pp-doc-del-confirm" id="pp-doc-del-confirm-btn">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6"/></svg>
                Delete File
            </button>
        </div>
    </div>
</div>



@endsection
