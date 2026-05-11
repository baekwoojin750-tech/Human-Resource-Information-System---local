{{--
    resources/views/employee/archived/index.blade.php
    ─────────────────────────────────────────────────
    Full glassmorphism redesign — ported from admin archived version.
    Identical visual language to the employee File Management page.
    Features:
      • Dark navy/gold glassmorphism theme + bg.jpg overlay
      • Hero-header delete-confirm modal (hero-del)
      • Desktop glass table + sticky thead
      • Mobile glass cards (≤767px)
      • Client-side pagination (table rows + mobile cards)
      • Live search across both views
      • Auto-dismiss flash alerts
      • ESC closes modal
    ─────────────────────────────────────────────────
--}}

@extends('layouts.app')
@section('title', 'Archived Files')

@php
    $routePfx = 'employee.';

    $iconClass = function (?string $mime): string {
        if (!$mime) return 'misc';
        if (str_contains($mime, 'pdf'))                                      return 'pdf';
        if (str_contains($mime, 'image'))                                    return 'img';
        if (str_contains($mime, 'word') || str_contains($mime, 'document')) return 'doc';
        if (str_contains($mime, 'sheet') || str_contains($mime, 'excel'))   return 'xls';
        if (str_contains($mime, 'zip')  || str_contains($mime, 'compress')) return 'zip';
        if (str_contains($mime, 'video'))                                    return 'vid';
        if (str_contains($mime, 'audio'))                                    return 'aud';
        return 'misc';
    };

    $iconEmoji = function (?string $mime): string {
        if (!$mime) return '📄';
        if (str_contains($mime, 'pdf'))                                      return '📕';
        if (str_contains($mime, 'image'))                                    return '🖼️';
        if (str_contains($mime, 'word') || str_contains($mime, 'document')) return '📝';
        if (str_contains($mime, 'sheet') || str_contains($mime, 'excel'))   return '📊';
        if (str_contains($mime, 'zip')  || str_contains($mime, 'compress')) return '🗜️';
        if (str_contains($mime, 'video'))                                    return '🎥';
        if (str_contains($mime, 'audio'))                                    return '🎵';
        return '📄';
    };

    $fmtSize = function (int $bytes): string {
        if ($bytes < 1024)          return $bytes . ' B';
        if ($bytes < 1_048_576)     return round($bytes / 1_024, 1)       . ' KB';
        if ($bytes < 1_073_741_824) return round($bytes / 1_048_576, 1)   . ' MB';
        return                             round($bytes / 1_073_741_824, 2) . ' GB';
    };
@endphp

@push('styles')
<style>
/* ── Fonts ── */
@font-face{font-family:'Helvetica';src:url('{{asset("fonts/Helvetica.ttf")}}')format('truetype');font-weight:400;font-style:normal;font-display:swap}
@font-face{font-family:'Helvetica';src:url('{{asset("fonts/Helvetica-Oblique.ttf")}}')format('truetype');font-weight:400;font-style:italic;font-display:swap}
@font-face{font-family:'Helvetica';src:url('{{asset("fonts/Helvetica-Bold.ttf")}}')format('truetype');font-weight:700;font-style:normal;font-display:swap}
@font-face{font-family:'Helvetica';src:url('{{asset("fonts/Helvetica-BoldOblique.ttf")}}')format('truetype');font-weight:700;font-style:italic;font-display:swap}
@font-face{font-family:'Helvetica Light';src:url('{{asset("fonts/helvetica-light-587ebe5a59211.ttf")}}')format('truetype');font-weight:300;font-display:swap}

/* ── Global background — identical to File Management ── */
html, body {
    background: #091a4a !important;
    min-height: 100% !important;
}
body::before {
    content: '';
    position: fixed; inset: 0; z-index: 0;
    background: url("{{ asset('images/bg.jpg') }}") center / cover no-repeat;
    pointer-events: none;
}
body::after {
    content: '';
    position: fixed; inset: 0; z-index: 1;
    background: linear-gradient(135deg,rgba(4,12,40,0.93) 0%,rgba(7,20,60,0.91) 50%,rgba(10,28,80,0.89) 100%);
    pointer-events: none;
}
body > * { position: relative; z-index: 2; background: transparent !important; }

/* ── Root — mirrors .fm wrapper ── */
.ar {
    --ff-ui:        'Helvetica', Arial, sans-serif;
    --ff-lt:        'Helvetica Light', 'Helvetica', Arial, sans-serif;
    --navy-deep:    #091a4a;
    --navy-mid:     #163080;
    --gold:         #f5c518;
    --glass-bg:     rgba(255,255,255,0.10);
    --glass-border: rgba(255,255,255,0.20);
    --glass-hover:  rgba(255,255,255,0.16);
    --text-main:    #ffffff;
    --text-muted:   rgba(255,255,255,0.65);
    --text-dim:     rgba(255,255,255,0.40);
    --blue:         #60a5fa;
    --blue-d:       rgba(96,165,250,0.13);
    --er:           #f87171;
    --er-d:         rgba(248,113,113,0.12);
    --r1: 8px; --r2: 12px; --r3: 16px; --r4: 20px;
    --t:  all .18s cubic-bezier(.4,0,.2,1);
    font-family: var(--ff-ui);
    min-height: 100vh;
    background: transparent !important;
}

/* ── Page body padding — mirrors .fm-body ── */
.ar-body { padding: 16px 20px 24px; }

/* ── Page header ── */
.ar-page-header {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px; margin-bottom: 20px;
}
.ar-page-title {
    font-family: var(--ff-ui); font-size: 22px;
    font-weight: 700; color: #fff; letter-spacing: -0.3px;
}
.ar-page-sub {
    font-family: var(--ff-lt); font-size: 13px;
    color: var(--text-muted); margin-top: 3px;
}

/* ── Toolbar ── */
.ar-toolbar {
    display: flex; align-items: center;
    gap: 12px; margin-bottom: 14px; flex-wrap: nowrap;
}
.ar-toolbar-left { display: flex; align-items: center; gap: 8px; flex: 1; min-width: 0; }

/* ── Search — identical to .fm-search-inp ── */
.ar-search-wrap { position: relative; width: 220px; flex-shrink: 0; }
.ar-search-ico  {
    position: absolute; left: 11px; top: 50%; transform: translateY(-50%);
    color: var(--text-dim); pointer-events: none;
}
.ar-search-inp {
    width: 100%; box-sizing: border-box; padding: 8px 14px 8px 33px;
    background: var(--glass-bg); border: 1px solid var(--glass-border);
    border-radius: var(--r2); font-family: var(--ff-lt); font-size: 13px; color: #fff;
    outline: none; transition: var(--t);
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
}
.ar-search-inp::placeholder { color: var(--text-dim); }
.ar-search-inp:focus {
    border-color: rgba(245,197,24,.5);
    box-shadow: 0 0 0 3px rgba(245,197,24,.10);
    background: rgba(255,255,255,.14);
}

/* ── Buttons ── */
.ar-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 9px 16px; border-radius: var(--r1);
    font-family: var(--ff-ui); font-size: 13px; font-weight: 600;
    cursor: pointer; border: none; text-decoration: none;
    transition: var(--t); white-space: nowrap; line-height: 1; flex-shrink: 0;
}
.ar-btn svg { width: 14px; height: 14px; }
.ar-btn-o {
    background: var(--glass-bg); color: var(--text-muted);
    border: 1px solid var(--glass-border);
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
}
.ar-btn-o:hover { background: var(--glass-hover); color: #fff; border-color: rgba(255,255,255,.32); }
.ar-btn-restore { background: rgba(52,211,153,.13); color: #34d399; border: 1px solid rgba(52,211,153,.25); }
.ar-btn-restore:hover { background: rgba(52,211,153,.22); color: #6ee7b7; }
.ar-btn-danger  { background: rgba(248,113,113,.10); color: #f87171; border: 1px solid rgba(248,113,113,.20); }
.ar-btn-danger:hover  { background: rgba(248,113,113,.20); color: #fca5a5; }
.ar-btn-sm { padding: 5px 12px; font-size: 12px; border-radius: 7px; }

/* ── Flash alerts ── */
.ar-alert {
    display: flex; align-items: center; gap: 9px;
    padding: 11px 14px; border-radius: var(--r1);
    font-family: var(--ff-lt); font-size: 13px; margin-bottom: 16px;
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
    transition: opacity .5s ease;
}
.ar-alert svg { flex-shrink: 0; }
.ar-alert-ok { background: rgba(52,211,153,.10); color: #6ee7b7; border: 1px solid rgba(52,211,153,.25); }
.ar-alert-er { background: rgba(248,113,113,.10); color: #f87171; border: 1px solid rgba(248,113,113,.25); }

/* ── Table wrapper — glass card ── */
.ar-table-wrap {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--r4);
    backdrop-filter: blur(22px) saturate(160%);
    -webkit-backdrop-filter: blur(22px) saturate(160%);
    box-shadow: 0 4px 24px rgba(0,0,0,.28), inset 0 1px 0 rgba(255,255,255,.10);
    overflow-x: auto; overflow-y: auto;
    max-height: calc(100vh - 220px);
}

/* ── Table ── */
.ar-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.ar-table thead tr {
    background: rgba(255,255,255,.05);
    border-bottom: 1px solid rgba(255,255,255,.10);
    position: sticky; top: 0; z-index: 2;
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
}
.ar-table th {
    font-family: var(--ff-ui); font-size: 10px; font-weight: 700;
    letter-spacing: 0.8px; text-transform: uppercase;
    color: var(--text-dim); padding: 10px 14px;
    text-align: left; white-space: nowrap;
}
.ar-table tbody tr { border-bottom: 1px solid rgba(255,255,255,.06); transition: background .14s ease; }
.ar-table tbody tr:last-child { border-bottom: none; }
.ar-table tbody tr:hover { background: rgba(255,255,255,.06); }
.ar-table td { padding: 9px 14px; color: var(--text-muted); vertical-align: middle; line-height: 1.3; }

/* ── File cell ── */
.ar-file-cell { display: flex; align-items: center; gap: 10px; }
.ar-file-icon {
    width: 32px; height: 32px; border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-size: 15px; flex-shrink: 0;
}
.ar-icon-pdf  { background: rgba(248,113,113,.18); }
.ar-icon-img  { background: rgba(14,20,50,.50); }
.ar-icon-doc  { background: rgba(96,165,250,.18); }
.ar-icon-xls  { background: rgba(52,211,153,.18); }
.ar-icon-zip  { background: rgba(245,197,24,.18); }
.ar-icon-vid  { background: rgba(167,139,250,.18); }
.ar-icon-aud  { background: rgba(244,114,182,.18); }
.ar-icon-misc { background: rgba(255,255,255,.08); }

.ar-file-name     { font-family: var(--ff-ui); font-weight: 600; color: #fff; font-size: 13px; }
.ar-file-original { font-size: 11px; color: var(--text-dim); margin-top: 1px; }

/* ── Gold archived badge ── */
.ar-badge-archived {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 9px; border-radius: 100px;
    font-family: var(--ff-ui); font-size: 11px; font-weight: 600;
    background: rgba(245,197,24,.13); color: #f5c518;
    border: 1px solid rgba(245,197,24,.25); white-space: nowrap;
}

.ar-row-actions { display: flex; gap: 5px; justify-content: flex-end; align-items: center; }

/* ── Empty state ── */
.ar-empty {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; padding: 80px 20px 90px;
    text-align: center; gap: 0; margin-top: 8px;
    background: var(--glass-bg); border: 1px solid var(--glass-border);
    border-radius: var(--r4);
    backdrop-filter: blur(22px) saturate(160%);
    -webkit-backdrop-filter: blur(22px) saturate(160%);
    box-shadow: 0 4px 24px rgba(0,0,0,.28);
}
.ar-empty-illus { width: 190px; height: 170px; margin-bottom: 28px; flex-shrink: 0; }
.ar-empty-title { font-family: var(--ff-ui); font-size: 18px; font-weight: 700; color: #fff; margin-bottom: 8px; }
.ar-empty-sub   { font-family: var(--ff-lt); font-size: 13.5px; color: var(--text-dim); max-width: 280px; line-height: 1.75; margin-bottom: 22px; }

/* ── Pagination ── */
.ar-pg {
    width: 100%;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    gap: 8px; margin-top: 16px; padding: 4px 0 8px;
    font-family: var(--ff-lt); font-size: 12.5px;
    color: var(--text-muted); text-align: center;
}
.ar-pg-info  { white-space: nowrap; text-align: center; width: 100%; }
.ar-pg-btns  { display: flex; align-items: center; gap: 4px; flex-wrap: wrap; justify-content: center; width: 100%; }
.ar-pg-btn {
    display: inline-flex; align-items: center; justify-content: center;
    min-width: 32px; height: 32px; padding: 0 10px;
    border-radius: var(--r1); border: 1px solid var(--glass-border);
    background: var(--glass-bg); font-family: var(--ff-ui);
    font-size: 12px; color: var(--text-muted); cursor: pointer; transition: var(--t);
}
.ar-pg-btn:hover    { border-color: rgba(245,197,24,.4); color: #fff; background: rgba(255,255,255,.10); }
.ar-pg-btn.active   { background: var(--gold); border-color: var(--gold); color: var(--navy-deep); font-weight: 700; }
.ar-pg-btn:disabled { opacity: .35; cursor: not-allowed; pointer-events: none; }
.ar-pg-ellipsis     { padding: 0 2px; color: var(--text-dim); font-size: 13px; line-height: 32px; display: inline-flex; align-items: center; height: 32px; }

/* ══════════════════════════════════════
   MODAL — HERO HEADER STYLE (hero-del)
══════════════════════════════════════ */
.ar-bd {
    position: fixed; inset: 0;
    background: rgba(4,12,40,.78);
    backdrop-filter: blur(14px) saturate(1.6);
    -webkit-backdrop-filter: blur(14px) saturate(1.6);
    z-index: 900;
    display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none;
    transition: opacity .22s cubic-bezier(.4,0,.2,1);
    padding: 20px; box-sizing: border-box;
}
.ar-bd.open { opacity: 1; pointer-events: auto; }

.ar-modal {
    background: rgba(8,22,68,0.97);
    backdrop-filter: blur(32px) saturate(180%);
    -webkit-backdrop-filter: blur(32px) saturate(180%);
    border: 1px solid rgba(255,255,255,.20);
    border-radius: 22px;
    width: 100%; max-width: 460px;
    box-shadow:
        0 0 0 1px rgba(255,255,255,.07),
        0 24px 64px rgba(0,0,0,.60),
        inset 0 1px 0 rgba(255,255,255,.14);
    transform: scale(.94) translateY(16px);
    opacity: 0;
    transition: transform .30s cubic-bezier(.34,1.35,.64,1), opacity .22s cubic-bezier(.4,0,.2,1);
    max-height: calc(100vh - 40px);
    overflow: hidden;
    box-sizing: border-box;
    display: flex; flex-direction: column;
}
.ar-bd.open .ar-modal { transform: scale(1) translateY(0); opacity: 1; }

/* Hero header */
.ar-modal-hero {
    position: relative; overflow: hidden;
    border-radius: 22px 22px 0 0; min-height: 90px;
    display: flex; align-items: flex-end;
    padding: 0 24px 18px; flex-shrink: 0;
    background: linear-gradient(135deg,#7f1d1d 0%,#991b1b 60%,#7f1d1d 100%);
}
.ar-modal-hero::before {
    content: ''; position: absolute; inset: 0;
    background: repeating-linear-gradient(45deg,transparent,transparent 20px,rgba(255,255,255,.025) 20px,rgba(255,255,255,.025) 40px);
    pointer-events: none;
}
.ar-modal-hero::after {
    content: ''; position: absolute; right: -40px; top: -40px;
    width: 160px; height: 160px; border-radius: 50%;
    background: rgba(255,255,255,.07); pointer-events: none;
}
.ar-modal-hero-content {
    position: relative; z-index: 1;
    display: flex; align-items: center; justify-content: space-between;
    width: 100%; gap: 14px;
}
.ar-modal-hero-left { display: flex; align-items: center; gap: 14px; }
.ar-modal-hero-icon {
    width: 44px; height: 44px; border-radius: 13px;
    background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.26);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; box-shadow: 0 2px 12px rgba(0,0,0,.30);
}
.ar-modal-hero-icon svg { width: 20px; height: 20px; }
.ar-modal-title { font-family: var(--ff-ui); font-size: 18px; font-weight: 700; color: #fff; letter-spacing: -.2px; line-height: 1.2; }
.ar-modal-sub   { font-family: var(--ff-lt); font-size: 13px; color: rgba(255,255,255,.70); margin-top: 4px; line-height: 1.4; }

.ar-modal-close-btn {
    width: 34px; height: 34px; border-radius: 10px;
    border: 1px solid rgba(255,255,255,.24); background: rgba(255,255,255,.12);
    cursor: pointer; display: flex; align-items: center; justify-content: center;
    font-size: 14px; color: rgba(255,255,255,.80); transition: var(--t); flex-shrink: 0; line-height: 1;
}
.ar-modal-close-btn:hover { background: rgba(255,255,255,.24); border-color: rgba(255,255,255,.45); color: #fff; transform: rotate(90deg); }

/* Modal body / foot */
.ar-modal-body { padding: 26px 28px 20px; overflow-y: auto; flex: 1; }
.ar-modal-foot {
    padding: 16px 28px 22px; border-top: 1px solid rgba(255,255,255,.10);
    display: flex; align-items: center; justify-content: center;
    gap: 10px; flex-shrink: 0;
    background: rgba(0,0,0,.15); border-radius: 0 0 22px 22px;
}

/* Delete body text */
.ar-del-text {
    font-family: var(--ff-lt); font-size: 15px; color: rgba(255,255,255,.75);
    line-height: 1.70; margin: 0; text-align: center;
}
.ar-del-text strong {
    font-family: var(--ff-ui); color: #fff; font-weight: 700;
    display: block; margin-top: 6px; font-size: 16px; word-break: break-all;
}

/* Warning box */
.ar-del-warn {
    display: flex; align-items: center; gap: 10px;
    background: rgba(239,68,68,.10); border: 1px solid rgba(239,68,68,.25);
    border-radius: 10px; padding: 12px 14px; margin-top: 18px;
}
.ar-del-warn-ico {
    width: 28px; height: 28px; border-radius: 8px;
    background: rgba(239,68,68,.20); display: flex;
    align-items: center; justify-content: center; flex-shrink: 0;
}
.ar-del-warn-ico svg { width: 14px; height: 14px; color: #f87171; }
.ar-del-warn-txt { font-family: var(--ff-lt); font-size: 13px; color: rgba(248,113,113,.90); line-height: 1.5; }

/* Modal buttons */
.ar-modal-btn {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 11px 22px; border-radius: 10px;
    font-family: 'Helvetica', Arial, sans-serif; font-size: 14px; font-weight: 700;
    cursor: pointer; border: none;
    transition: all .18s cubic-bezier(.4,0,.2,1);
    white-space: nowrap; line-height: 1; text-decoration: none;
}
.ar-modal-btn svg { width: 15px; height: 15px; }
.ar-modal-btn-cancel {
    background: rgba(255,255,255,.09); color: rgba(255,255,255,.75);
    border: 1px solid rgba(255,255,255,.18);
}
.ar-modal-btn-cancel:hover { background: rgba(255,255,255,.16); color: #fff; border-color: rgba(255,255,255,.32); }
.ar-modal-btn-danger {
    background: #ef4444; color: #fff;
    box-shadow: 0 2px 14px rgba(239,68,68,.35);
}
.ar-modal-btn-danger:hover { background: #dc2626; transform: translateY(-1px); box-shadow: 0 6px 22px rgba(239,68,68,.50); }

/* ── Mobile glass cards (≤767px) ── */
.ar-cards { display: none; flex-direction: column; gap: 10px; }
.ar-card {
    background: var(--glass-bg); border: 1px solid var(--glass-border);
    border-radius: var(--r4); padding: 14px 16px;
    backdrop-filter: blur(22px) saturate(160%);
    -webkit-backdrop-filter: blur(22px) saturate(160%);
    box-shadow: 0 4px 20px rgba(0,0,0,.22), inset 0 1px 0 rgba(255,255,255,.10);
    transition: var(--t);
}
.ar-card:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,0,0,.32); }

.ar-card-top { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
.ar-card-file-icon {
    width: 40px; height: 40px; border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.ar-card-identity { flex: 1; min-width: 0; }
.ar-card-name     { font-family: var(--ff-ui); font-weight: 700; color: #fff; font-size: 13.5px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ar-card-original { font-size: 11px; color: var(--text-dim); margin-top: 1px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

.ar-card-meta {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 8px 12px; margin-bottom: 12px;
    padding: 10px 12px; border-radius: var(--r2);
    background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.08);
}
.ar-card-meta-label { font-family: var(--ff-ui); font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.6px; color: var(--text-dim); margin-bottom: 2px; }
.ar-card-meta-val   { font-family: var(--ff-lt); font-size: 12px; color: var(--text-muted); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

.ar-card-actions {
    display: flex; gap: 7px;
    padding-top: 11px; border-top: 1px solid rgba(255,255,255,.08);
}
.ar-card-actions .ar-btn { flex: 1; justify-content: center; font-size: 12.5px; padding: 8px 10px; }

/* ── Responsive ── */
@media(max-width:767px) {
    .ar-body         { padding: 12px !important; }
    .ar-table-wrap   { display: none; }
    .ar-cards        { display: flex; }
    .ar-search-wrap  { width: 100%; }
    .ar-page-title   { font-size: 18px; }
    .ar-toolbar      { flex-wrap: wrap; gap: 8px; }
    .ar-toolbar-left { width: 100%; }
    /* Modal responsive */
    .ar-modal        { border-radius: 18px; max-width: 100%; }
    .ar-modal-hero   { border-radius: 18px 18px 0 0; min-height: 80px; }
    .ar-modal-body   { padding: 20px 20px 16px; }
    .ar-modal-foot   { padding: 14px 20px 20px; }
    .ar-modal-title  { font-size: 16px; }
    .ar-modal-sub    { font-size: 12px; }
    .ar-modal-btn    { padding: 10px 18px; font-size: 13px; }
}
@media(max-width:539px) {
    .ar-modal        { max-width: 100%; }
    .ar-modal-hero-icon { width: 38px; height: 38px; }
}
</style>
@endpush

@section('content')

{{-- SVG icon sprite --}}
<svg xmlns="http://www.w3.org/2000/svg" style="display:none">
    <symbol id="ari-search"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></symbol>
    <symbol id="ari-restore" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.5"/></symbol>
    <symbol id="ari-trash"   viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></symbol>
    <symbol id="ari-ok"      viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></symbol>
    <symbol id="ari-xc"      viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></symbol>
    <symbol id="ari-back"    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></symbol>
    <symbol id="ari-warn"    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></symbol>
</svg>

<div class="ar">
  <div class="ar-body">

    {{-- ── Flash alerts ── --}}
    @if(session('success'))
        <div id="ar-flash-ok">
            <div class="ar-alert ar-alert-ok">
                <svg width="15" height="15"><use href="#ari-ok"/></svg>
                {{ session('success') }}
            </div>
        </div>
    @endif
    @if(session('error'))
        <div id="ar-flash-er">
            <div class="ar-alert ar-alert-er">
                <svg width="15" height="15"><use href="#ari-xc"/></svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- ── Page Header ── --}}
    <div class="ar-page-header">
        <div>
            <div class="ar-page-title">Archived Files</div>
            <div class="ar-page-sub">Files you've archived — restore or permanently delete them</div>
        </div>
    </div>

    {{-- ── Toolbar ── --}}
    <div class="ar-toolbar">
        <div class="ar-toolbar-left">
            <div class="ar-search-wrap">
                <svg class="ar-search-ico" width="14" height="14"><use href="#ari-search"/></svg>
                <input class="ar-search-inp" id="ar-search-inp" type="text"
                       placeholder="Search archived files…" autocomplete="off">
            </div>
        </div>
    </div>

    @if($files->count() > 0)

    {{-- ══ DESKTOP TABLE ══ --}}
    <div class="ar-table-wrap">
        <table class="ar-table" id="ar-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Size</th>
                    <th>Type</th>
                    <th>Archived</th>
                    <th>Status</th>
                    <th style="width:175px;text-align:right;padding-right:18px;">Actions</th>
                </tr>
            </thead>
            <tbody id="ar-tbody">
                @foreach($files as $file)
                    @php
                        $archivedAt = $file->archived_at
                            ? \Carbon\Carbon::parse($file->archived_at)
                            : $file->updated_at;
                        $mime     = $file->mime_type ?? '';
                        $iconType = $iconClass($mime);
                        $emoji    = $iconEmoji($mime);
                    @endphp
                    <tr class="ar-file-row"
                        data-id="{{ $file->id }}"
                        data-name="{{ strtolower($file->name) }} {{ strtolower($file->original_name ?? '') }}">

                        <td>
                            <div class="ar-file-cell">
                                <div class="ar-file-icon ar-icon-{{ $iconType }}">{{ $emoji }}</div>
                                <div>
                                    <div class="ar-file-name">{{ $file->name }}</div>
                                    @if(($file->original_name ?? '') && $file->original_name !== $file->name)
                                        <div class="ar-file-original">{{ $file->original_name }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>

                        <td style="white-space:nowrap;font-family:var(--ff-lt);">
                            {{ $fmtSize($file->size ?? 0) }}
                        </td>

                        <td style="font-family:var(--ff-lt);font-size:11.5px;max-width:130px;
                                   overflow:hidden;text-overflow:ellipsis;white-space:nowrap;
                                   color:var(--text-dim);">
                            {{ $mime ?: '—' }}
                        </td>

                        <td style="white-space:nowrap;">
                            <div style="font-family:var(--ff-ui);font-size:12.5px;color:var(--text-muted);">
                                {{ $archivedAt->format('M d, Y') }}
                            </div>
                            <div style="font-family:var(--ff-lt);font-size:11px;color:var(--text-dim);">
                                {{ $archivedAt->diffForHumans() }}
                            </div>
                        </td>

                        <td><span class="ar-badge-archived">Archived</span></td>

                        <td onclick="event.stopPropagation()">
                            <div class="ar-row-actions">
                                <form method="POST"
                                      action="{{ route($routePfx . 'archived.restore', $file->id) }}"
                                      style="display:inline;">
                                    @csrf
                                    <button type="submit" class="ar-btn ar-btn-restore ar-btn-sm">
                                        <svg><use href="#ari-restore"/></svg>Restore
                                    </button>
                                </form>
                                <button type="button"
                                        class="ar-btn ar-btn-danger ar-btn-sm"
                                        onclick="arConfirmDelete({{ $file->id }}, '{{ addslashes($file->name) }}')">
                                    <svg><use href="#ari-trash"/></svg>Delete
                                </button>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ══ MOBILE CARDS ══ --}}
    <div class="ar-cards" id="ar-cards">
        @foreach($files as $file)
            @php
                $archivedAt = $file->archived_at
                    ? \Carbon\Carbon::parse($file->archived_at)
                    : $file->updated_at;
                $mime     = $file->mime_type ?? '';
                $iconType = $iconClass($mime);
                $emoji    = $iconEmoji($mime);
            @endphp
            <div class="ar-card ar-file-card"
                 data-id="{{ $file->id }}"
                 data-name="{{ strtolower($file->name) }} {{ strtolower($file->original_name ?? '') }}">

                <div class="ar-card-top">
                    <div class="ar-card-file-icon ar-icon-{{ $iconType }}">{{ $emoji }}</div>
                    <div class="ar-card-identity">
                        <div class="ar-card-name">{{ $file->name }}</div>
                        @if(($file->original_name ?? '') && $file->original_name !== $file->name)
                            <div class="ar-card-original">{{ $file->original_name }}</div>
                        @endif
                    </div>
                    <span class="ar-badge-archived">Archived</span>
                </div>

                <div class="ar-card-meta">
                    <div>
                        <div class="ar-card-meta-label">Size</div>
                        <div class="ar-card-meta-val">{{ $fmtSize($file->size ?? 0) }}</div>
                    </div>
                    <div>
                        <div class="ar-card-meta-label">Type</div>
                        <div class="ar-card-meta-val" title="{{ $mime ?: '—' }}">
                            {{ $mime ? (explode('/', $mime)[1] ?? $mime) : '—' }}
                        </div>
                    </div>
                    <div>
                        <div class="ar-card-meta-label">Archived</div>
                        <div class="ar-card-meta-val">{{ $archivedAt->format('M d, Y') }}</div>
                    </div>
                    <div>
                        <div class="ar-card-meta-label">When</div>
                        <div class="ar-card-meta-val">{{ $archivedAt->diffForHumans() }}</div>
                    </div>
                </div>

                <div class="ar-card-actions">
                    <form method="POST"
                          action="{{ route($routePfx . 'archived.restore', $file->id) }}"
                          style="flex:1;display:flex;">
                        @csrf
                        <button type="submit" class="ar-btn ar-btn-restore"
                                style="flex:1;justify-content:center;">
                            <svg><use href="#ari-restore"/></svg>Restore
                        </button>
                    </form>
                    <button type="button"
                            class="ar-btn ar-btn-danger"
                            style="flex:1;justify-content:center;"
                            onclick="arConfirmDelete({{ $file->id }}, '{{ addslashes($file->name) }}')">
                        <svg><use href="#ari-trash"/></svg>Delete
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ── Pagination bar ── --}}
    <div id="ar-pg" class="ar-pg" style="display:none"></div>

    @else

    {{-- ══ EMPTY STATE ══ --}}
    <div class="ar-empty">
        <div class="ar-empty-illus">
            <svg viewBox="0 0 190 170" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%">
                <rect x="55" y="80" width="86" height="62" rx="8" fill="rgba(245,197,24,0.10)" stroke="rgba(245,197,24,0.28)" stroke-width="1.2" transform="rotate(-6 55 80)"/>
                <rect x="58" y="75" width="86" height="62" rx="8" fill="rgba(245,197,24,0.12)" stroke="rgba(245,197,24,0.32)" stroke-width="1.2" transform="rotate(-2 58 75)"/>
                <rect x="52" y="68" width="88" height="64" rx="8" fill="rgba(255,255,255,0.10)" stroke="rgba(255,255,255,0.28)" stroke-width="1.2"/>
                <rect x="46" y="60" width="100" height="16" rx="6" fill="rgba(245,197,24,0.20)" stroke="rgba(245,197,24,0.45)" stroke-width="1.2"/>
                <rect x="83" y="56" width="26" height="10" rx="5" fill="rgba(245,197,24,0.35)" stroke="rgba(245,197,24,0.55)" stroke-width="1.2"/>
                <line x1="68" y1="90" x2="124" y2="90" stroke="rgba(255,255,255,0.18)" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="68" y1="100" x2="112" y2="100" stroke="rgba(255,255,255,0.12)" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="68" y1="110" x2="118" y2="110" stroke="rgba(255,255,255,0.12)" stroke-width="1.5" stroke-linecap="round"/>
                <circle cx="42" cy="48" r="14" fill="rgba(52,211,153,0.12)" stroke="rgba(52,211,153,0.28)" stroke-width="1"/>
                <polyline points="37,48 41,52 48,44" fill="none" stroke="rgba(52,211,153,0.75)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                <rect x="146" y="44" width="16" height="16" rx="4" fill="rgba(245,197,24,0.25)" stroke="rgba(245,197,24,0.45)" stroke-width="1"/>
                <circle cx="138" cy="148" r="4" fill="rgba(167,139,250,0.30)"/>
                <circle cx="48" cy="146" r="3" fill="rgba(96,165,250,0.28)"/>
                <circle cx="158" cy="100" r="5" fill="rgba(244,114,182,0.22)"/>
            </svg>
        </div>
        <div class="ar-empty-title">No archived files</div>
        <div class="ar-empty-sub">
            Files you archive from File Management will appear here.
            You can restore or permanently delete them.
        </div>
        <a href="{{ route($routePfx . 'files.index') }}" class="ar-btn ar-btn-o">
            <svg><use href="#ari-back"/></svg>Go to File Management
        </a>
    </div>

    @endif

  </div>{{-- /ar-body --}}
</div>{{-- /ar --}}


{{-- ══ DELETE CONFIRM MODAL — HERO STYLE ══ --}}
<div class="ar-bd" id="ar-modal-delete">
    <div class="ar-modal">

        {{-- Hero header --}}
        <div class="ar-modal-hero">
            <div class="ar-modal-hero-content">
                <div class="ar-modal-hero-left">
                    <div class="ar-modal-hero-icon">
                        <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <polyline points="3 6 5 6 21 6"/>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                        </svg>
                    </div>
                    <div>
                        <div class="ar-modal-title">Delete Permanently</div>
                        <div class="ar-modal-sub">This action cannot be undone</div>
                    </div>
                </div>
                <button class="ar-modal-close-btn" onclick="arClose('ar-modal-delete')" type="button">✕</button>
            </div>
        </div>

        {{-- Body --}}
        <div class="ar-modal-body" style="text-align:center;padding-top:28px;padding-bottom:8px;">
            <p class="ar-del-text" id="ar-delete-text"></p>
            <div class="ar-del-warn">
                <div class="ar-del-warn-ico"><svg><use href="#ari-warn"/></svg></div>
                <div class="ar-del-warn-txt">Once deleted, this file cannot be recovered. Make sure you have a backup if needed.</div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="ar-modal-foot">
            <button type="button" class="ar-modal-btn ar-modal-btn-cancel"
                    onclick="arClose('ar-modal-delete')">Cancel</button>
            <form id="ar-delete-form" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="ar-modal-btn ar-modal-btn-danger">
                    <svg><use href="#ari-trash"/></svg>Delete Permanently
                </button>
            </form>
        </div>

    </div>
</div>

@endsection


@push('scripts')
<script>
(function () {
'use strict';

const $ = id => document.getElementById(id);
const DESTROY_BASE = @json(url('employee/archived'));

/* ─── MODAL ───────────────────────────────────────── */
window.arOpen  = id => $(id).classList.add('open');
window.arClose = id => $(id).classList.remove('open');

/* Close on backdrop click */
document.querySelectorAll('.ar-bd').forEach(el =>
    el.addEventListener('click', e => { if (e.target === el) el.classList.remove('open'); })
);

/* Delete confirm modal */
window.arConfirmDelete = function (id, name) {
    $('ar-delete-text').innerHTML =
        `Are you sure you want to permanently delete<strong>"${name}"</strong>?`;
    $('ar-delete-form').action = DESTROY_BASE + '/' + id;
    arOpen('ar-modal-delete');
};

/* ESC closes modals */
document.addEventListener('keydown', e => {
    if (e.key === 'Escape')
        document.querySelectorAll('.ar-bd.open').forEach(m => m.classList.remove('open'));
});

/* ─── AUTO-DISMISS FLASH ──────────────────────────── */
['ar-flash-ok', 'ar-flash-er'].forEach(function (id) {
    const el = $(id);
    if (!el) return;
    setTimeout(() => {
        el.style.transition = 'opacity .6s ease';
        el.style.opacity = '0';
        setTimeout(() => el.style.display = 'none', 650);
    }, 2500);
});

/* ═══════════════════════════════════════════════════
   PAGINATION ENGINE — table rows + mobile cards
═══════════════════════════════════════════════════ */
const PG = { page: 1, all: [], cards: [] };
const MOBILE_BP = 767;

function isMobile() { return window.innerWidth <= MOBILE_BP; }
function pgPerPage() { return isMobile() ? 8 : 15; }

function pgCollect() {
    PG.all   = Array.from(document.querySelectorAll('#ar-tbody .ar-file-row'));
    PG.cards = Array.from(document.querySelectorAll('#ar-cards .ar-file-card'));
}

function pgRender() {
    const perPage = pgPerPage();
    const bar     = $('ar-pg');
    const mobile  = isMobile();

    const all = mobile ? PG.cards : PG.all;
    if (!all.length) { if (bar) bar.style.display = 'none'; return; }

    const q = ($('ar-search-inp').value || '').toLowerCase().trim();
    const visible = q
        ? all.filter(el => (el.dataset.name || '').includes(q))
        : all.slice();

    const totalPages = Math.max(1, Math.ceil(visible.length / perPage));
    if (PG.page > totalPages) PG.page = totalPages;
    if (PG.page < 1)          PG.page = 1;
    const page = PG.page;

    /* hide everything from both sets first */
    PG.all.forEach(el   => { el.style.display = 'none'; });
    PG.cards.forEach(el => { el.style.display = 'none'; });

    const start = (page - 1) * perPage;
    const end   = Math.min(page * perPage, visible.length);
    visible.slice(start, end).forEach(el => { el.style.display = ''; });

    if (!bar) return;
    if (totalPages <= 1) { bar.style.display = 'none'; return; }

    bar.style.display = 'flex';
    let btns = `<button class="ar-pg-btn" onclick="pgGo(${page - 1})" ${page === 1 ? 'disabled' : ''}>‹</button>`;
    pgPageRange(page, totalPages).forEach(p => {
        if (p === '…') btns += `<span class="ar-pg-ellipsis">…</span>`;
        else           btns += `<button class="ar-pg-btn${p === page ? ' active' : ''}" onclick="pgGo(${p})">${p}</button>`;
    });
    btns += `<button class="ar-pg-btn" onclick="pgGo(${page + 1})" ${page === totalPages ? 'disabled' : ''}>›</button>`;

    bar.innerHTML =
        `<span class="ar-pg-info">Showing ${start + 1}–${end} of ${visible.length} files</span>` +
        `<div class="ar-pg-btns">${btns}</div>`;
}

function pgPageRange(cur, total) {
    if (total <= 4) return Array.from({ length: total }, (_, i) => i + 1);
    const p = [];
    p.push(1, 2, 3);
    if (cur <= 3)          { p.push('…'); p.push(total); }
    else if (cur >= total - 1) { p.push('…'); if (cur === total - 1) p.push(total - 1); p.push(total); }
    else                   { p.push('…'); p.push(cur); p.push('…'); p.push(total); }
    return p;
}

window.pgGo = function (page) {
    PG.page = page;
    pgRender();
    const wrap = document.querySelector('.ar-table-wrap');
    if (wrap) wrap.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

/* ─── SEARCH ──────────────────────────────────────── */
$('ar-search-inp').addEventListener('input', function () {
    PG.page = 1;
    pgRender();
});

/* ─── RESIZE — re-render on breakpoint cross ─────── */
let _rzTimer, _lastPP = pgPerPage();
window.addEventListener('resize', function () {
    clearTimeout(_rzTimer);
    _rzTimer = setTimeout(() => {
        const newPP = pgPerPage();
        if (newPP !== _lastPP) { _lastPP = newPP; PG.page = 1; }
        pgRender();
    }, 200);
});

/* ─── BOOT ────────────────────────────────────────── */
pgCollect();
pgRender();

})();
</script>
@endpush