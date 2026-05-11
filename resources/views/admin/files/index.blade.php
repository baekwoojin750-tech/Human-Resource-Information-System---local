{{--
    resources/views/file-management/index.blade.php
    — Glassmorphism redesign
    — FIXED: Kebab / 3-dot menus REMOVED from all file cards and list rows.
      Left-click OR right-click on a file now opens the context menu.
      Double-click opens the file preview as before.
--}}

@extends('layouts.app')
@section('title', 'File Management')

@push('styles')
<style>
@font-face{font-family:'Helvetica';src:url('{{asset("fonts/Helvetica.ttf")}}')format('truetype');font-weight:400;font-style:normal;font-display:swap}
@font-face{font-family:'Helvetica';src:url('{{asset("fonts/Helvetica-Oblique.ttf")}}')format('truetype');font-weight:400;font-style:italic;font-display:swap}
@font-face{font-family:'Helvetica';src:url('{{asset("fonts/Helvetica-Bold.ttf")}}')format('truetype');font-weight:700;font-style:normal;font-display:swap}
@font-face{font-family:'Helvetica';src:url('{{asset("fonts/Helvetica-BoldOblique.ttf")}}')format('truetype');font-weight:700;font-style:italic;font-display:swap}
@font-face{font-family:'Helvetica Light';src:url('{{asset("fonts/helvetica-light-587ebe5a59211.ttf")}}')format('truetype');font-weight:300;font-display:swap}

:root {
    --fm-gold:       #f5c518;
    --fm-navy-deep:  #091a4a;
    --fm-er:         #f87171;
    --fm-er-d:       rgba(248,113,113,0.12);
    --fm-t:          all .18s cubic-bezier(.4,0,.2,1);
    --fm-r1: 8px; --fm-r2: 12px; --fm-r3: 16px; --fm-r4: 20px;
}

html, body { background: #091a4a !important; min-height: 100% !important; }
body::before { content:''; position:fixed; inset:0; z-index:0; background:url("{{ asset('images/bg.jpg') }}") center / cover no-repeat; pointer-events:none; }
body::after  { content:''; position:fixed; inset:0; z-index:1; background:linear-gradient(135deg,rgba(4,12,40,0.93) 0%,rgba(7,20,60,0.91) 50%,rgba(10,28,80,0.89) 100%); pointer-events:none; }
body > * { position:relative; z-index:2; background:transparent !important; }

.fm {
    --ff-ui: 'Helvetica', Arial, sans-serif;
    --ff-lt: 'Helvetica Light', 'Helvetica', Arial, sans-serif;
    --navy:         #0d2461;
    --navy-deep:    #091a4a;
    --navy-mid:     #163080;
    --gold:         #f5c518;
    --gold-dark:    #d4a017;
    --white:        #ffffff;
    --glass-bg:     rgba(255,255,255,0.10);
    --glass-border: rgba(255,255,255,0.20);
    --glass-hover:  rgba(255,255,255,0.16);
    --text-main:    #ffffff;
    --text-muted:   rgba(255,255,255,0.75);
    --text-dim:     rgba(255,255,255,0.50);
    --blue:         #60a5fa;
    --blue-r:       rgba(96,165,250,0.25);
    --blue-d:       rgba(96,165,250,0.13);
    --ok-d:         rgba(52,211,153,0.12);
    --wa-d:         rgba(251,191,36,0.12);
    --er:           #f87171;
    --er-d:         rgba(248,113,113,0.12);
    --r1: 8px; --r2: 12px; --r3: 16px; --r4: 20px;
    --t: all .18s cubic-bezier(.4,0,.2,1);
    font-family: var(--ff-ui);
    min-height: 100vh;
}

.fm-body { padding: 16px 20px 24px; }

.fm-page-header { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; margin-bottom:20px; }
.fm-page-title  { font-family:var(--ff-ui); font-size:22px; font-weight:700; color:#fff; letter-spacing:-0.3px; }
.fm-page-sub    { font-family:var(--ff-lt); font-size:13px; color:var(--text-muted); margin-top:3px; }

.fm-toolbar { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:14px; flex-wrap:nowrap; }
.fm-breadcrumb { display:flex; align-items:center; gap:6px; flex:1; min-width:0; font-family:var(--ff-lt); font-size:13px; color:var(--text-muted); flex-wrap:wrap; overflow:hidden; }
.fm-breadcrumb a { color:var(--text-muted); text-decoration:none; transition:var(--t); white-space:nowrap; }
.fm-breadcrumb a:hover { color:#fff; }
.fm-breadcrumb-sep { opacity:.3; }
.fm-breadcrumb-cur { font-family:var(--ff-ui); font-weight:700; color:#fff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:200px; }
.fm-toolbar-right { display:flex; align-items:center; gap:8px; flex-shrink:0; }

.fm-search-wrap { position:relative; width:220px; flex-shrink:0; }
.fm-search-ico  { position:absolute; left:11px; top:50%; transform:translateY(-50%); color:var(--text-dim); pointer-events:none; }
.fm-search-inp  { width:100%; box-sizing:border-box; padding:8px 14px 8px 33px; background:var(--glass-bg); border:1px solid var(--glass-border); border-radius:var(--r2); font-family:var(--ff-lt); font-size:13px; color:#fff; outline:none; transition:var(--t); backdrop-filter:blur(20px); -webkit-backdrop-filter:blur(20px); }
.fm-search-inp::placeholder { color:var(--text-dim); }
.fm-search-inp:focus { border-color:rgba(245,197,24,.5); box-shadow:0 0 0 3px rgba(245,197,24,.10); background:rgba(255,255,255,.14); }

.fm-vt { display:flex; background:var(--glass-bg); border:1px solid var(--glass-border); border-radius:var(--r1); overflow:hidden; flex-shrink:0; backdrop-filter:blur(20px); -webkit-backdrop-filter:blur(20px); }
.fm-vb { padding:7px 10px; background:none; border:none; color:var(--text-dim); cursor:pointer; transition:var(--t); display:flex; align-items:center; }
.fm-vb.on,.fm-vb:hover { background:rgba(255,255,255,.12); color:#fff; }

.fm-btn { display:inline-flex; align-items:center; gap:7px; padding:9px 16px; border-radius:var(--r1); font-family:var(--ff-ui); font-size:13px; font-weight:600; cursor:pointer; border:none; transition:var(--t); text-decoration:none; white-space:nowrap; line-height:1; flex-shrink:0; }
.fm-btn svg { width:14px; height:14px; }
.fm-btn-p { background:var(--gold); color:var(--navy-deep); box-shadow:0 2px 10px rgba(245,197,24,.30); }
.fm-btn-p:hover { background:#fde68a; transform:translateY(-1px); box-shadow:0 4px 18px rgba(245,197,24,.45); color:var(--navy-deep); }
.fm-btn-o { background:rgba(255,255,255,.08); color:var(--text-muted); border:1px solid var(--glass-border); }
.fm-btn-o:hover { background:rgba(255,255,255,.15); color:#fff; }
.fm-btn-g { background:transparent; color:var(--text-muted); padding:7px 8px; border-radius:var(--r1); border:none; cursor:pointer; display:inline-flex; align-items:center; transition:var(--t); }
.fm-btn-g:hover { background:rgba(255,255,255,.10); color:#fff; }
.fm-btn-txt { display:inline; }

.fm-section { margin-bottom:12px; }
.fm-section-header { display:flex; align-items:center; gap:6px; padding:6px 4px; cursor:pointer; user-select:none; width:100%; border:none; background:none; border-radius:var(--r1); transition:background .14s; margin-bottom:0; text-align:left; }
.fm-section-header:hover { background:rgba(255,255,255,.06); }
.fm-section-chev { width:18px; height:18px; color:var(--text-muted); transition:transform .22s cubic-bezier(.4,0,.2,1); flex-shrink:0; }
.fm-section-chev.open { transform:rotate(0deg); }
.fm-section-chev.closed { transform:rotate(-90deg); }
.fm-section-title { font-family:var(--ff-ui); font-size:13.5px; font-weight:700; color:#fff; letter-spacing:.01em; }
.fm-section-body { overflow:hidden; transition:max-height .28s cubic-bezier(.4,0,.2,1),opacity .22s ease; max-height:6000px; opacity:1; margin-top:8px; }
.fm-section-body.collapsed { max-height:0 !important; opacity:0; margin-top:0; pointer-events:none; }

.fm-folder-row { display:grid; grid-template-columns:repeat(auto-fill,minmax(180px,1fr)); gap:8px; }
.fm-fc { background:var(--glass-bg); border:1px solid var(--glass-border); border-radius:var(--r2); padding:10px 12px; display:flex; align-items:center; gap:10px; cursor:pointer; transition:var(--t); position:relative; backdrop-filter:blur(22px) saturate(160%); -webkit-backdrop-filter:blur(22px) saturate(160%); box-shadow:0 4px 20px rgba(0,0,0,.22),inset 0 1px 0 rgba(255,255,255,.10); -webkit-tap-highlight-color:transparent; min-width:0; }
.fm-fc:hover { border-color:rgba(245,197,24,.45); box-shadow:0 8px 30px rgba(0,0,0,.35),0 0 0 1px rgba(245,197,24,.25); transform:translateY(-2px); }
.fm-fc:active { transform:scale(.99); }
.fm-fc-ico { width:36px; height:36px; flex-shrink:0; border-radius:var(--r2); background:rgba(245,158,11,.15); display:flex; align-items:center; justify-content:center; }
.fm-fc-ico svg { width:20px; height:20px; color:#f5c518; }
.fm-fc-info { flex:1; min-width:0; overflow:hidden; }
.fm-fc-name { font-family:var(--ff-ui); font-weight:700; font-size:13px; color:#fff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.fm-fc-meta { font-family:var(--ff-lt); font-size:11px; color:var(--text-dim); margin-top:1px; white-space:nowrap; }
.fm-fc-dots { flex-shrink:0; opacity:0; transition:var(--t); }
.fm-fc:hover .fm-fc-dots { opacity:1; }
@media(hover:none){ .fm-fc-dots { opacity:1; } }

.fm-gd { display:grid; grid-template-columns:repeat(8,1fr); gap:8px; align-items:start; }
.fm-card {
    background:var(--glass-bg);
    border:1px solid var(--glass-border);
    border-radius:var(--r2);
    overflow: visible;
    cursor: context-menu; /* hint that clicking opens a menu */
    transition:var(--t);
    position:relative;
    backdrop-filter:blur(22px) saturate(160%);
    -webkit-backdrop-filter:blur(22px) saturate(160%);
    box-shadow:0 4px 20px rgba(0,0,0,.22),inset 0 1px 0 rgba(255,255,255,.10);
    -webkit-tap-highlight-color:transparent;
    min-width:0;
}
.fm-card:hover { border-color:rgba(245,197,24,.35); box-shadow:0 10px 32px rgba(0,0,0,.35),0 0 0 1px rgba(245,197,24,.20); transform:translateY(-2px); }
.fm-card.sel { border-color:#60a5fa; background:var(--blue-d); }

.fm-thumb {
    width:100%;
    aspect-ratio:4/3;
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
    overflow:hidden;
    border-bottom:1px solid rgba(255,255,255,.08);
    border-radius: var(--r2) var(--r2) 0 0;
}
.fm-thumb-img-el { width:100%; height:100%; object-fit:cover; transition:transform .32s ease; display:block; }
.fm-card:hover .fm-thumb-img-el { transform:scale(1.05); }
.fm-thumb-icon { width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; box-shadow:0 2px 10px rgba(0,0,0,.25); }
.fm-thumb-icon svg { width:22px; height:22px; }

.ft-pdf .fm-thumb { background:rgba(248,113,113,.08); }  .fi-pdf { background:rgba(248,113,113,.18); color:#f87171; }
.ft-img .fm-thumb { background:rgba(14,20,50,.5); }      .fi-img { background:rgba(52,211,153,.18); color:#34d399; }
.ft-doc .fm-thumb { background:rgba(59,130,246,.08); }   .fi-doc { background:rgba(96,165,250,.18); color:#60a5fa; }
.ft-xls .fm-thumb { background:rgba(16,185,129,.08); }   .fi-xls { background:rgba(16,185,129,.18); color:#34d399; }
.ft-zip .fm-thumb { background:rgba(245,197,24,.08); }   .fi-zip { background:rgba(245,197,24,.18); color:#f5c518; }
.ft-vid .fm-thumb { background:rgba(124,58,237,.08); }   .fi-vid { background:rgba(167,139,250,.18); color:#c4b5fd; }
.ft-aud .fm-thumb { background:rgba(219,39,119,.08); }   .fi-aud { background:rgba(244,114,182,.18); color:#f472b6; }
.ft-misc .fm-thumb { background:rgba(255,255,255,.04); } .fi-misc { background:rgba(255,255,255,.08); color:var(--text-dim); }

/* ── Card click hint overlay (shows on hover to indicate clickability) ── */
.fm-card::after {
    content: 'Click for options  •  Double-click to open';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(9,26,74,0.88);
    color: rgba(255,255,255,0.65);
    font-family: var(--ff-lt);
    font-size: 10px;
    text-align: center;
    padding: 5px 4px;
    border-radius: 0 0 var(--r2) var(--r2);
    opacity: 0;
    transition: opacity .18s ease;
    pointer-events: none;
    z-index: 5;
}
.fm-card:hover::after { opacity: 1; }

.fm-card-foot { padding:7px 8px; display:flex; align-items:center; gap:6px; }
.fm-card-foot-ico { width:22px; height:22px; border-radius:5px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.fm-card-foot-ico svg { width:11px; height:11px; }
.fm-card-info { flex:1; min-width:0; }
.fm-card-name { font-family:var(--ff-ui); font-weight:700; font-size:11px; color:#fff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.fm-card-meta { font-family:var(--ff-lt); font-size:9.5px; color:var(--text-dim); margin-top:1px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }

.fm-drive-list { background:var(--glass-bg); border:1px solid var(--glass-border); border-radius:var(--r4); overflow:hidden; backdrop-filter:blur(22px) saturate(160%); -webkit-backdrop-filter:blur(22px) saturate(160%); box-shadow:0 4px 24px rgba(0,0,0,.28),inset 0 1px 0 rgba(255,255,255,.10); }
.fm-dl-header { display:flex; align-items:center; padding:9px 0; border-bottom:1px solid rgba(255,255,255,.08); background:rgba(255,255,255,.04); }
.fm-dl-header-spacer { width:60px; flex-shrink:0; }
.fm-dl-hname  { flex:1; min-width:0; }
.fm-dl-htype  { width:220px; flex-shrink:0; }
.fm-dl-hmod   { width:130px; flex-shrink:0; }
.fm-dl-hstat  { width:100px; flex-shrink:0; }
.fm-dl-hdots  { width:44px; flex-shrink:0; }
.fm-dl-hbtn { background:none; border:none; outline:none; cursor:pointer; font-family:var(--ff-ui); font-size:11px; font-weight:700; letter-spacing:0.3px; text-transform:uppercase; color:var(--text-dim); padding:3px 0; border-radius:4px; transition:color .12s; white-space:nowrap; -webkit-appearance:none; appearance:none; display:inline-flex; align-items:center; gap:3px; }
.fm-dl-hbtn:hover { color:#fff; }
.fm-dl-hbtn:focus { outline:none; box-shadow:none; }
.fm-dl-row { display:flex; align-items:center; border-bottom:1px solid rgba(255,255,255,.06); cursor:context-menu; transition:background .14s ease; position:relative; -webkit-tap-highlight-color:transparent; min-width:0; }
.fm-dl-row:last-child { border-bottom:none; }
.fm-dl-row:hover { background:rgba(255,255,255,.06); }
.fm-dl-row.sel  { background:var(--blue-d); }
.fm-dl-row:active { background:rgba(245,197,24,.05); }
.fm-dl-icon { width:32px; height:32px; border-radius:7px; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin:10px 12px 10px 16px; }
.fm-dl-icon svg { width:16px; height:16px; }
.fm-dl-badge { width:44px; height:44px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; margin:10px 12px 10px 14px; display:none; }
.fm-dl-badge-lbl { font-family:var(--ff-ui); font-weight:900; font-size:11px; letter-spacing:.5px; line-height:1; }
.fm-dl-badge.bt-pdf  { background:#c0392b; color:#fff; } .fm-dl-badge.bt-img  { background:#1a8a6e; color:#fff; }
.fm-dl-badge.bt-doc  { background:#1a73e8; color:#fff; } .fm-dl-badge.bt-xls  { background:#188038; color:#fff; }
.fm-dl-badge.bt-zip  { background:#b8920d; color:#fff; } .fm-dl-badge.bt-vid  { background:#6d28d9; color:#fff; }
.fm-dl-badge.bt-aud  { background:#be185d; color:#fff; } .fm-dl-badge.bt-misc { background:#4b5563; color:#fff; }
.fm-dl-name-col { flex:1; min-width:0; padding:10px 8px 10px 0; }
.fm-dl-name  { font-family:var(--ff-ui); font-weight:600; font-size:13px; color:#fff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; line-height:1.3; }
.fm-dl-orig  { font-family:var(--ff-lt); font-size:11px; color:var(--text-dim); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; margin-top:2px; }
.fm-dl-sub   { display:none; align-items:center; gap:5px; margin-top:3px; }
.fm-dl-sub-ico { color:var(--text-dim); flex-shrink:0; display:flex; align-items:center; }
.fm-dl-sub-txt { font-family:var(--ff-lt); font-size:11.5px; color:var(--text-dim); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.fm-dl-type { width:220px; flex-shrink:0; font-family:var(--ff-lt); font-size:12px; color:var(--text-muted); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; padding-right:12px; }
.fm-dl-mod  { width:130px; flex-shrink:0; font-family:var(--ff-lt); font-size:12px; color:var(--text-muted); white-space:nowrap; }
.fm-dl-stat { width:100px; flex-shrink:0; }
.fm-dl-stat-pill { display:inline-flex; align-items:center; padding:3px 10px; border-radius:100px; font-family:var(--ff-ui); font-size:11px; font-weight:600; white-space:nowrap; }
.fm-dl-stat-pill.active { background:rgba(52,211,153,.13); color:#34d399; border:1px solid rgba(52,211,153,.25); }
.fm-dl-stat-pill.arch   { background:rgba(245,197,24,.13); color:#f5c518; border:1px solid rgba(245,197,24,.25); }
.fm-dl-arch-pill { display:inline-flex; align-items:center; padding:2px 7px; border-radius:100px; font-family:var(--ff-ui); font-size:11px; font-weight:600; background:rgba(245,197,24,.13); color:#f5c518; margin-left:6px; vertical-align:middle; white-space:nowrap; }

.fm-badge  { display:inline-flex; align-items:center; padding:3px 9px; border-radius:100px; font-family:var(--ff-ui); font-size:11px; font-weight:600; white-space:nowrap; }
.fm-active { background:rgba(52,211,153,.13); color:#34d399; border:1px solid rgba(52,211,153,.25); }
.fm-arch   { background:rgba(245,197,24,.13); color:#f5c518; border:1px solid rgba(245,197,24,.25); }

.fm-alert { display:flex; align-items:flex-start; gap:10px; padding:12px 15px; border-radius:var(--r1); font-family:var(--ff-lt); font-size:13px; line-height:1.55; margin-bottom:18px; }
.fm-alert svg { flex-shrink:0; margin-top:1px; }
.fm-alert-ok { background:rgba(52,211,153,.10); color:#6ee7b7; border:1px solid rgba(52,211,153,.25); }
.fm-alert-er { background:rgba(248,113,113,.10); color:#f87171; border:1px solid rgba(248,113,113,.25); }

.fm-ui { display:flex; flex-direction:column; gap:7px; }
.fm-ui-row { display:flex; justify-content:space-between; font-size:12.5px; gap:8px; }
.fm-un { font-family:var(--ff-lt); color:#fff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; min-width:0; flex:1; }
.fm-pw { height:3px; background:rgba(255,255,255,.10); border-radius:4px; overflow:hidden; }
.fm-pb { height:100%; border-radius:4px; transition:width .2s ease; background:linear-gradient(90deg,var(--navy-mid),var(--gold)); }

.fm-pg { width:100%; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:8px; margin-top:16px; padding:4px 0 8px; font-family:var(--ff-lt); font-size:12.5px; color:var(--text-muted); text-align:center; }
.fm-pg-info { white-space:nowrap; text-align:center; width:100%; }
.fm-pg-btns { display:flex; align-items:center; gap:4px; flex-wrap:wrap; justify-content:center; width:100%; }
.fm-pg-btn { display:inline-flex; align-items:center; justify-content:center; min-width:32px; height:32px; padding:0 10px; border-radius:var(--r1); border:1px solid var(--glass-border); background:var(--glass-bg); font-family:var(--ff-ui); font-size:12px; color:var(--text-muted); cursor:pointer; transition:var(--t); }
.fm-pg-btn:hover { border-color:rgba(245,197,24,.4); color:#fff; background:rgba(255,255,255,.10); }
.fm-pg-btn.active { background:var(--gold); border-color:var(--gold); color:var(--navy-deep); font-weight:700; }
.fm-pg-btn:disabled { opacity:.35; cursor:not-allowed; pointer-events:none; }
.fm-pg-ellipsis { padding:0 2px; color:var(--text-dim); font-size:13px; line-height:32px; display:inline-flex; align-items:center; height:32px; }

.fm-empty { display:flex; flex-direction:column; align-items:center; justify-content:center; padding:80px 20px 90px; text-align:center; gap:0; background:var(--glass-bg); border:1px solid var(--glass-border); border-radius:var(--r4); backdrop-filter:blur(22px) saturate(160%); -webkit-backdrop-filter:blur(22px) saturate(160%); box-shadow:0 4px 24px rgba(0,0,0,.28); }
.fm-empty-illus { width:190px; height:170px; position:relative; margin-bottom:30px; flex-shrink:0; }
.fm-empty-t { font-family:var(--ff-ui); font-size:18px; font-weight:700; color:#fff; margin-bottom:8px; }
.fm-empty-s { font-family:var(--ff-lt); font-size:13.5px; color:var(--text-dim); max-width:260px; line-height:1.75; margin-bottom:22px; }

/* ════ MODALS ════ */
.fm-bd {
    position: fixed; inset: 0;
    background: rgba(4,12,40,.78);
    backdrop-filter: blur(14px) saturate(1.6);
    -webkit-backdrop-filter: blur(14px) saturate(1.6);
    z-index: 700;
    display: flex; align-items: center; justify-content: center;
    opacity: 0; pointer-events: none;
    transition: opacity .22s cubic-bezier(.4,0,.2,1);
    padding: 20px; box-sizing: border-box;
}
.fm-bd.open { opacity: 1; pointer-events: auto; }
.fm-modal {
    background: rgba(8,22,68,0.97);
    backdrop-filter: blur(32px) saturate(180%);
    -webkit-backdrop-filter: blur(32px) saturate(180%);
    border: 1px solid rgba(255,255,255,.20);
    border-radius: 22px;
    width: 100%; max-width: 460px;
    box-shadow: 0 0 0 1px rgba(255,255,255,.07), 0 24px 64px rgba(0,0,0,.60), inset 0 1px 0 rgba(255,255,255,.14);
    transform: scale(.94) translateY(16px);
    opacity: 0;
    transition: transform .30s cubic-bezier(.34,1.35,.64,1), opacity .22s cubic-bezier(.4,0,.2,1);
    max-height: calc(100vh - 40px);
    overflow: hidden;
    box-sizing: border-box;
    display: flex; flex-direction: column;
}
.fm-bd.open .fm-modal { transform: scale(1) translateY(0); opacity: 1; }
.fm-modal-hero {
    position: relative; overflow: hidden;
    border-radius: 22px 22px 0 0;
    min-height: 90px;
    display: flex; align-items: flex-end;
    padding: 0 24px 18px;
    flex-shrink: 0;
}
.fm-modal-hero.hero-default { background: linear-gradient(135deg, #1e2a6e 0%, #0d1a4a 100%); }
.fm-modal-hero.hero-del     { background: linear-gradient(135deg, #7f1d1d 0%, #991b1b 60%, #7f1d1d 100%); }
.fm-modal-hero.hero-rename  { background: linear-gradient(135deg, #14532d 0%, #166534 60%, #14532d 100%); }
.fm-modal-hero.hero-folder  { background: linear-gradient(135deg, #1e3a5f 0%, #1e40af 60%, #1e3a5f 100%); }
.fm-modal-hero.hero-upload  { background: linear-gradient(135deg, #0f3460 0%, #1e429f 60%, #0f3460 100%); }
.fm-modal-hero::before { content:''; position:absolute; inset:0; background:repeating-linear-gradient(45deg,transparent,transparent 20px,rgba(255,255,255,.025) 20px,rgba(255,255,255,.025) 40px); pointer-events:none; }
.fm-modal-hero::after { content:''; position:absolute; right:-40px; top:-40px; width:160px; height:160px; border-radius:50%; background:rgba(255,255,255,.07); pointer-events:none; }
.fm-modal-hero-content { position:relative; z-index:1; display:flex; align-items:center; justify-content:space-between; width:100%; gap:14px; }
.fm-modal-hero-left { display:flex; align-items:center; gap:14px; }
.fm-modal-hero-icon { width:44px; height:44px; border-radius:13px; background:rgba(255,255,255,.16); border:1px solid rgba(255,255,255,.26); display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 2px 12px rgba(0,0,0,.30); }
.fm-modal-hero-icon svg { width:20px; height:20px; }
.fm-mt  { font-family:var(--ff-ui); font-size:18px; font-weight:700; color:#fff; letter-spacing:-.2px; line-height:1.2; }
.fm-msb { font-family:var(--ff-lt); font-size:13px; color:rgba(255,255,255,.70); margin-top:4px; line-height:1.4; }
.fm-modal-close-btn { width:34px; height:34px; border-radius:10px; border:1px solid rgba(255,255,255,.24); background:rgba(255,255,255,.12); cursor:pointer; display:flex; align-items:center; justify-content:center; font-size:14px; color:rgba(255,255,255,.80); transition:var(--t); flex-shrink:0; line-height:1; }
.fm-modal-close-btn:hover { background:rgba(255,255,255,.24); border-color:rgba(255,255,255,.45); color:#fff; transform:rotate(90deg); }
.fm-modal-body { padding:26px 28px 20px; overflow-y:auto; flex:1; }
.fm-modal-foot { padding:16px 28px 22px; border-top:1px solid rgba(255,255,255,.10); display:flex; align-items:center; justify-content:flex-end; gap:10px; flex-shrink:0; background:rgba(0,0,0,.15); border-radius:0 0 22px 22px; }
.fm-fg { margin-bottom:20px; }
.fm-fg:last-child { margin-bottom:0; }
.fm-lbl { display:block; font-family:var(--ff-ui); font-size:12px; font-weight:700; color:rgba(255,255,255,.60); text-transform:uppercase; letter-spacing:0.7px; margin-bottom:10px; }
.fm-inp { width:100%; box-sizing:border-box; background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.18); border-radius:10px; padding:13px 16px; font-family:var(--ff-ui); font-size:15px; color:#fff; outline:none; transition:var(--t); }
.fm-inp:hover { border-color:rgba(255,255,255,.30); background:rgba(255,255,255,.12); }
.fm-inp:focus { border-color:rgba(245,197,24,.60); background:rgba(255,255,255,.12); box-shadow:0 0 0 3px rgba(245,197,24,.12); }
.fm-inp::placeholder { color:rgba(255,255,255,.35); font-family:var(--ff-lt); font-size:14px; }
.fm-modal-btn { display:inline-flex; align-items:center; gap:8px; padding:11px 22px; border-radius:10px; font-family:'Helvetica',Arial,sans-serif; font-size:14px; font-weight:700; cursor:pointer; border:none; transition:all .18s cubic-bezier(.4,0,.2,1); white-space:nowrap; line-height:1; text-decoration:none; }
.fm-modal-btn svg { width:15px; height:15px; }
.fm-modal-btn-cancel { background:rgba(255,255,255,.09); color:rgba(255,255,255,.75); border:1px solid rgba(255,255,255,.18); }
.fm-modal-btn-cancel:hover { background:rgba(255,255,255,.16); color:#fff; border-color:rgba(255,255,255,.32); }
.fm-modal-btn-primary { background:#f5c518; color:#091a4a; box-shadow:0 2px 14px rgba(245,197,24,.35); }
.fm-modal-btn-primary:hover { background:#fde68a; transform:translateY(-1px); box-shadow:0 6px 22px rgba(245,197,24,.50); color:#091a4a; }
.fm-modal-btn-danger { background:#ef4444; color:#fff; box-shadow:0 2px 14px rgba(239,68,68,.35); }
.fm-modal-btn-danger:hover { background:#dc2626; transform:translateY(-1px); box-shadow:0 6px 22px rgba(239,68,68,.50); }
.fm-modal-btn-green { background:#22c55e; color:#fff; box-shadow:0 2px 14px rgba(34,197,94,.30); }
.fm-modal-btn-green:hover { background:#16a34a; transform:translateY(-1px); box-shadow:0 6px 22px rgba(34,197,94,.45); }
.fm-del-text { font-family:var(--ff-lt); font-size:15px; color:rgba(255,255,255,.75); line-height:1.70; margin:0; text-align:center; }
.fm-del-text strong { font-family:var(--ff-ui); color:#fff; font-weight:700; display:block; margin-top:6px; font-size:16px; word-break:break-all; }
.fm-del-warn { display:flex; align-items:center; gap:10px; background:rgba(239,68,68,.10); border:1px solid rgba(239,68,68,.25); border-radius:10px; padding:12px 14px; margin-top:18px; }
.fm-del-warn-ico { width:28px; height:28px; border-radius:8px; background:rgba(239,68,68,.20); display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.fm-del-warn-ico svg { width:14px; height:14px; color:#f87171; }
.fm-del-warn-txt { font-family:var(--ff-lt); font-size:13px; color:rgba(248,113,113,.90); line-height:1.5; }
.fm-modal-up-body { padding:24px 28px; overflow-y:auto; flex:1; max-height:300px; }
#up-list { display:flex; flex-direction:column; gap:16px; }

/* ── Right-click / left-click context menu ── */
#fm-rctx { position:fixed; z-index:9997; background:rgba(8,22,68,.97); backdrop-filter:blur(28px) saturate(200%); -webkit-backdrop-filter:blur(28px) saturate(200%); border:1px solid rgba(255,255,255,.18); border-radius:14px; box-shadow:0 12px 40px rgba(0,0,0,.55),0 0 0 1px rgba(255,255,255,.06); min-width:220px; max-width:calc(100vw - 16px); padding:7px 0; opacity:0; transform:scale(.95) translateY(-4px); transform-origin:top left; transition:opacity .15s ease,transform .18s cubic-bezier(.34,1.4,.64,1); pointer-events:none; visibility:hidden; }
#fm-rctx.open { opacity:1; transform:scale(1) translateY(0); pointer-events:auto; visibility:visible; }
.fm-ci,.fm-ri { display:flex; align-items:center; gap:11px; padding:10px 16px; font-family:var(--ff-ui); font-size:14px; color:rgba(255,255,255,.85); cursor:pointer; transition:background .12s; text-decoration:none; border:none; background:none; width:100%; text-align:left; white-space:nowrap; box-sizing:border-box; }
.fm-ci:hover,.fm-ri:hover { background:rgba(255,255,255,.09); color:#fff; }
.fm-ci svg,.fm-ri svg { width:14px; height:14px; flex-shrink:0; }
.fm-ci-d,.fm-ri-d { color:#f87171 !important; }
.fm-ci-d:hover,.fm-ri-d:hover { background:rgba(248,113,113,.12) !important; }
.fm-ri-ico { width:30px; height:30px; border-radius:8px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.fm-ri-ico svg { width:15px; height:15px; }
.fm-rsep { height:1px; background:rgba(255,255,255,.10); margin:5px 0; }
.fm-rl { flex:1; }

/* ── Mobile bottom sheet ── */
.fm-sbd { position:fixed; inset:0; background:rgba(4,12,40,.65); z-index:8000; display:none; align-items:flex-end; backdrop-filter:blur(6px); -webkit-backdrop-filter:blur(6px); }
.fm-sbd.open { display:flex; }
.fm-sheet {
    background: rgba(10,24,80,0.99);
    backdrop-filter: blur(36px) saturate(200%);
    -webkit-backdrop-filter: blur(36px) saturate(200%);
    border: 1px solid rgba(255,255,255,.22);
    border-top: 1px solid rgba(255,255,255,.28);
    border-radius: 22px 22px 0 0;
    padding: 8px 0 env(safe-area-inset-bottom,20px);
    width: 100%;
    box-shadow: 0 -16px 56px rgba(0,0,0,.55), 0 -1px 0 rgba(255,255,255,.08);
    animation: sin .26s cubic-bezier(.34,1.2,.64,1);
    max-height: 80vh;
    overflow-y: auto;
}
@keyframes sin { from { transform:translateY(100%); } to { transform:translateY(0); } }
.fm-shandle { width:40px; height:4px; background:rgba(255,255,255,.28); border-radius:4px; margin:12px auto 16px; }
.fm-stitle {
    font-family: var(--ff-ui);
    font-size: 15px;
    font-weight: 700;
    color: #ffffff;
    padding: 4px 20px 14px;
    border-bottom: 1px solid rgba(255,255,255,.14);
    margin-bottom: 6px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    letter-spacing: -0.1px;
}
.fm-si {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 14px 20px;
    font-family: var(--ff-ui);
    font-size: 16px;
    font-weight: 600;
    color: #ffffff;
    background: transparent;
    border: none;
    cursor: pointer;
    text-decoration: none;
    width: 100%;
    text-align: left;
    box-sizing: border-box;
    -webkit-tap-highlight-color: transparent;
    letter-spacing: 0.01em;
    line-height: 1.3;
}
.fm-si:active { background: rgba(255,255,255,.09); }
.fm-si-ico {
    width: 44px;
    height: 44px;
    border-radius: 13px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.10);
}
.fm-si-ico svg { width:21px; height:21px; }
.fm-si-d { color: #ff6b6b !important; }
.fm-si-d .fm-si-ico { background: rgba(248,113,113,.18) !important; border-color: rgba(248,113,113,.25) !important; }

.fm-drop { display:none; position:fixed; inset:0; background:rgba(4,12,40,.88); backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px); z-index:600; align-items:center; justify-content:center; flex-direction:column; padding:20px; }
.fm-drop.on { display:flex; }
.fm-drop-box { border:2px dashed rgba(245,197,24,.6); border-radius:var(--r4); width:100%; max-width:480px; height:240px; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:16px; background:rgba(245,197,24,.05); animation:pulse 1.5s ease-in-out infinite; }
@keyframes pulse { 0%,100% { box-shadow:0 0 30px rgba(245,197,24,.15); } 50% { box-shadow:0 0 60px rgba(245,197,24,.35); } }
.fm-drop-box svg { width:56px; height:56px; color:rgba(245,197,24,.75); }
.fm-drop-t { font-family:var(--ff-ui); font-size:15px; font-weight:700; color:var(--gold); text-align:center; }
.fm-drop-s { font-family:var(--ff-lt); font-size:13px; color:rgba(255,255,255,.45); text-align:center; }

.fm-prev-bd { position:fixed; inset:0; background:rgba(4,12,40,.92); backdrop-filter:blur(8px); -webkit-backdrop-filter:blur(8px); z-index:99999; display:flex; flex-direction:column; align-items:center; justify-content:flex-start; opacity:0; pointer-events:none; transition:opacity .22s cubic-bezier(.4,0,.2,1); }
.fm-prev-bd.open { opacity:1; pointer-events:auto; }
.fm-prev-bar { width:100%; display:flex; align-items:center; justify-content:space-between; padding:14px 22px; background:rgba(9,26,74,.88); backdrop-filter:blur(20px); flex-shrink:0; gap:12px; min-width:0; box-sizing:border-box; }
.fm-prev-name { font-family:var(--ff-ui); font-size:15px; font-weight:700; color:#fff; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; flex:1; min-width:0; }
.fm-prev-actions { display:flex; align-items:center; gap:8px; flex-shrink:0; }
.fm-prev-btn { display:inline-flex; align-items:center; gap:6px; padding:8px 16px; border-radius:var(--r1); font-family:var(--ff-ui); font-size:13px; font-weight:700; cursor:pointer; border:none; transition:var(--t); white-space:nowrap; text-decoration:none; }
.fm-prev-btn svg { width:13px; height:13px; }
.fm-prev-btn-dl { background:var(--gold); color:var(--navy-deep); }
.fm-prev-btn-dl:hover { opacity:.88; color:var(--navy-deep); }
.fm-prev-btn-cl { background:rgba(255,255,255,.12); color:#fff; border:1px solid rgba(255,255,255,.2); }
.fm-prev-btn-cl:hover { background:rgba(255,255,255,.22); color:#fff; }
.fm-prev-body { flex:1; width:100%; display:flex; align-items:center; justify-content:center; overflow:auto; min-height:0; padding:20px; box-sizing:border-box; position:relative; }
.fm-prev-img { max-width:100%; max-height:calc(100vh - 120px); object-fit:contain; border-radius:var(--r2); box-shadow:0 8px 48px rgba(0,0,0,.6); display:block; transform:scale(.94); transition:transform .28s cubic-bezier(.34,1.4,.64,1); }
.fm-prev-bd.open .fm-prev-img { transform:scale(1); }
.fm-prev-frame { width:min(1000px,calc(100vw - 40px)); height:calc(100vh - 120px); border:none; border-radius:var(--r2); background:#fff; box-shadow:0 8px 48px rgba(0,0,0,.6); transform:scale(.94); transition:transform .28s cubic-bezier(.34,1.4,.64,1); }
.fm-prev-bd.open .fm-prev-frame { transform:scale(1); }
.fm-prev-video { max-width:min(900px,calc(100vw - 40px)); max-height:calc(100vh - 120px); border-radius:var(--r2); box-shadow:0 8px 48px rgba(0,0,0,.6); outline:none; }
.fm-prev-audio { width:min(520px,calc(100vw - 40px)); margin:auto; }
.fm-prev-unsup { display:flex; flex-direction:column; align-items:center; gap:16px; padding:48px 32px; text-align:center; }
.fm-prev-unsup-ico { width:80px; height:80px; border-radius:20px; display:flex; align-items:center; justify-content:center; background:rgba(255,255,255,.08); }
.fm-prev-unsup-ico svg { width:40px; height:40px; color:rgba(255,255,255,.45); }
.fm-prev-unsup-t { font-family:var(--ff-ui); font-size:15px; font-weight:700; color:rgba(255,255,255,.65); }
.fm-prev-unsup-s { font-family:var(--ff-lt); font-size:13px; color:rgba(255,255,255,.38); max-width:260px; line-height:1.7; }
.fm-prev-spinner { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:12px; background:rgba(4,12,40,.65); z-index:1; pointer-events:none; border-radius:var(--r2); }
.fm-prev-spinner-ring { width:36px; height:36px; border:3px solid rgba(255,255,255,.15); border-top-color:#f5c518; border-radius:50%; animation:fmSpin .7s linear infinite; }
.fm-prev-spinner-txt  { font-family:var(--ff-lt); font-size:12px; color:rgba(255,255,255,.5); }
@keyframes fmSpin { to { transform:rotate(360deg); } }

#fm-vgrid, #fm-vlist { min-height:0; }
#fm-vgrid.fm-hidden, #fm-vlist.fm-hidden { display:none !important; }
.hidden { display:none !important; }

@media(max-width:1279px){ .fm-folder-row{grid-template-columns:repeat(auto-fill,minmax(180px,1fr))} .fm-gd{grid-template-columns:repeat(6,1fr)} }
@media(max-width:1023px){ .fm-gd{grid-template-columns:repeat(5,1fr)} }
@media(min-width:768px){
    .fm-dl-icon{display:flex} .fm-dl-badge{display:none!important}
    .fm-dl-type,.fm-dl-mod,.fm-dl-stat{display:flex;align-items:center}
    .fm-dl-header{display:flex} .fm-dl-sub{display:none!important} .fm-dl-orig{display:block}
}
@media(max-width:767px){
    .fm-body{padding:12px} .fm-toolbar{flex-wrap:wrap;gap:8px} .fm-breadcrumb{width:100%;order:0}
    .fm-toolbar-right{width:100%;justify-content:flex-end;order:1;flex-wrap:wrap}
    .fm-search-wrap{width:100%;order:-1} .fm-btn-txt{display:none} .fm-btn{padding:8px 10px}
    .fm-folder-row{grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:8px}
    .fm-gd{grid-template-columns:repeat(4,1fr);gap:7px}
    .fm-dl-header{display:none!important} .fm-dl-icon{display:none!important}
    .fm-dl-type,.fm-dl-mod,.fm-dl-stat{display:none!important} .fm-dl-orig{display:none!important}
    .fm-dl-badge{display:flex!important;width:44px;height:44px;margin:10px 12px 10px 12px}
    .fm-dl-sub{display:flex!important}
    .fm-drive-list{border-radius:var(--r2)}
    .fm-dl-name-col{padding:10px 6px 10px 0} .fm-dl-name{font-size:13.5px;font-weight:600}
    .fm-modal{border-radius:18px;max-width:100%}
    .fm-modal-hero{border-radius:18px 18px 0 0;min-height:80px}
    .fm-modal-body{padding:20px 20px 16px} .fm-modal-foot{padding:14px 20px 20px}
    .fm-mt{font-size:16px} .fm-msb{font-size:12px}
    .fm-card::after { display: none; }
}
@media(max-width:539px){
    .fm-folder-row{grid-template-columns:1fr} .fm-gd{grid-template-columns:repeat(2,1fr);gap:6px}
    .fm-modal{max-width:100%}
    .fm-dl-badge{width:40px!important;height:40px!important;border-radius:9px!important;margin:9px 10px 9px 12px!important;font-size:10px!important}
    .fm-modal-hero-icon{width:38px;height:38px} .fm-modal-btn{padding:10px 18px;font-size:13px}
}
</style>
@endpush

@section('content')
@php
  $isAdmin  = auth('admin')->check();
  $prefix   = $isAdmin ? 'admin' : 'employee';
  $rp       = $prefix.'.';

  $badgeClass = function($mime) {
    $m = strtolower($mime ?? '');
    if (str_contains($m,'pdf'))    return 'bt-pdf';
    if (str_contains($m,'image')) return 'bt-img';
    if (str_contains($m,'word')||str_contains($m,'document')) return 'bt-doc';
    if (str_contains($m,'sheet')||str_contains($m,'excel'))   return 'bt-xls';
    if (str_contains($m,'zip')||str_contains($m,'compress'))  return 'bt-zip';
    if (str_contains($m,'video')) return 'bt-vid';
    if (str_contains($m,'audio')) return 'bt-aud';
    return 'bt-misc';
  };
  $badgeLabel = function($mime, $name) {
    $m = strtolower($mime ?? '');
    $ext = strtolower(pathinfo($name ?? '', PATHINFO_EXTENSION));
    if ($ext) return strtoupper($ext);
    if (str_contains($m,'pdf'))   return 'PDF';
    if (str_contains($m,'image')) return 'IMG';
    if (str_contains($m,'word')||str_contains($m,'document')) return 'DOC';
    if (str_contains($m,'sheet')||str_contains($m,'excel'))   return 'XLS';
    if (str_contains($m,'zip'))   return 'ZIP';
    if (str_contains($m,'video')) return 'VID';
    if (str_contains($m,'audio')) return 'AUD';
    return 'FILE';
  };
  $mimeIco = function($mime) {
    $m = strtolower($mime ?? '');
    if (str_contains($m,'pdf'))   return 'pdf';
    if (str_contains($m,'image')) return 'img';
    if (str_contains($m,'word')||str_contains($m,'document')) return 'doc';
    if (str_contains($m,'sheet')||str_contains($m,'excel'))   return 'xls';
    if (str_contains($m,'zip')||str_contains($m,'compress'))  return 'zip';
    if (str_contains($m,'video')) return 'vid';
    if (str_contains($m,'audio')) return 'aud';
    return 'misc';
  };
@endphp

{{-- SVG Sprite --}}
<svg xmlns="http://www.w3.org/2000/svg" style="display:none">
  <symbol id="si-search"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></symbol>
  <symbol id="si-list"    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></symbol>
  <symbol id="si-grid"    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></symbol>
  <symbol id="si-fplus"   viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/><line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/></symbol>
  <symbol id="si-upload"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></symbol>
  <symbol id="si-edit"    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></symbol>
  <symbol id="si-trash"   viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></symbol>
  <symbol id="si-dl"      viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></symbol>
  <symbol id="si-copy"    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></symbol>
  <symbol id="si-arch"    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="21 8 21 21 3 21 3 8"/><rect x="1" y="3" width="22" height="5"/><line x1="10" y1="12" x2="14" y2="12"/></symbol>
  <symbol id="si-eye"     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></symbol>
  <symbol id="si-ok"      viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></symbol>
  <symbol id="si-xc"      viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></symbol>
  <symbol id="si-warn"    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></symbol>
  <symbol id="si-dots"    viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="5" r="1.5"/><circle cx="12" cy="12" r="1.5"/><circle cx="12" cy="19" r="1.5"/></symbol>
  <symbol id="si-chev"    viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></symbol>
  <symbol id="si-fopen"   viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/><polyline points="2 10 22 10"/></symbol>
  <symbol id="si-person"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></symbol>
  <symbol id="if-pdf"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="9" y1="13" x2="15" y2="13"/><line x1="9" y1="17" x2="11" y2="17"/></symbol>
  <symbol id="if-img"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></symbol>
  <symbol id="if-doc"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></symbol>
  <symbol id="if-xls"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></symbol>
  <symbol id="if-zip"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><circle cx="12" cy="14" r="1"/><line x1="12" y1="11" x2="12" y2="13"/><line x1="12" y1="15" x2="12" y2="17"/></symbol>
  <symbol id="if-vid"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><polygon points="23 7 16 12 23 17 23 7"/><rect x="1" y="5" width="15" height="14" rx="2"/></symbol>
  <symbol id="if-aud"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></symbol>
  <symbol id="if-misc" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></symbol>
</svg>

<div class="fm">
  @if(session('success'))
    <div style="padding:16px 24px 0" id="fm-flash-ok">
      <div class="fm-alert fm-alert-ok" style="transition:opacity .5s ease"><svg width="15" height="15"><use href="#si-ok"/></svg>{{ session('success') }}</div>
    </div>
  @endif
  @if(session('error'))
    <div style="padding:16px 24px 0" id="fm-flash-er">
      <div class="fm-alert fm-alert-er" style="transition:opacity .5s ease"><svg width="15" height="15"><use href="#si-xc"/></svg>{{ session('error') }}</div>
    </div>
  @endif

  <div class="fm-body">
    <div class="fm-page-header">
      <div>
        <div class="fm-page-title">File Management</div>
        <div class="fm-page-sub">Upload, organise and manage your documents</div>
      </div>
    </div>

    <div class="fm-toolbar">
      <nav class="fm-breadcrumb">
        <a href="{{ route($rp.'files.index') }}">Files</a>
        @foreach($breadcrumbs ?? [] as $c)
          <span class="fm-breadcrumb-sep">›</span>
          @if(!$loop->last)
            <a href="{{ route($rp.'files.index',['folder'=>$c->id]) }}">{{ $c->name }}</a>
          @else
            <span class="fm-breadcrumb-cur">{{ $c->name }}</span>
          @endif
        @endforeach
        @if(empty($breadcrumbs))
          <span class="fm-breadcrumb-sep">›</span>
          <span class="fm-breadcrumb-cur">All Files</span>
        @endif
      </nav>
      <div class="fm-toolbar-right">
        <div class="fm-search-wrap">
          <svg class="fm-search-ico" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
          <input id="fm-search" type="text" class="fm-search-inp" placeholder="Search files…">
        </div>
        <div class="fm-vt">
          <button class="fm-vb" id="fm-vbl" onclick="fmView('list')" title="List view"><svg width="14" height="14"><use href="#si-list"/></svg></button>
          <button class="fm-vb on" id="fm-vbg" onclick="fmView('grid')" title="Grid view"><svg width="14" height="14"><use href="#si-grid"/></svg></button>
        </div>
        <button class="fm-btn fm-btn-o" onclick="fmOpen('fm-mod-folder')"><svg><use href="#si-fplus"/></svg><span class="fm-btn-txt">New Folder</span></button>
        <button class="fm-btn fm-btn-p" onclick="document.getElementById('fm-finp').click()"><svg><use href="#si-upload"/></svg><span class="fm-btn-txt">Upload Files</span></button>
        <input type="file" id="fm-finp" multiple class="hidden" onchange="fmUpload(this.files)">
      </div>
    </div>

    {{-- Folders --}}
    @if(isset($folders) && $folders->count() > 0)
      <div class="fm-section">
        <button class="fm-section-header" id="hdr-folders" onclick="fmToggleSection('folders')" aria-expanded="true">
          <svg class="fm-section-chev open" id="chev-folders" width="18" height="18"><use href="#si-chev"/></svg>
          <span class="fm-section-title">Suggested folders</span>
        </button>
        <div class="fm-section-body" id="body-folders">
          <div class="fm-folder-row">
            @foreach($folders as $folder)
              <div class="fm-fc"
                   ondblclick="fmNav({{ $folder->id }})"
                   onclick="fmFolderTap(event,{{ $folder->id }},'{{ addslashes($folder->name) }}')"
                   data-fid="{{ $folder->id }}"
                   data-fname="{{ addslashes($folder->name) }}">
                <div class="fm-fc-ico">
                  <svg fill="currentColor" viewBox="0 0 24 24"><path d="M10 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-8l-2-2z"/></svg>
                </div>
                <div class="fm-fc-info">
                  <div class="fm-fc-name" title="{{ $folder->name }}">{{ $folder->name }}</div>
                  <div class="fm-fc-meta">in My Drive</div>
                </div>
                <div class="fm-fc-dots">
                  <button class="fm-btn-g"
                          onclick="fmFolderDots(event,this,{{ $folder->id }},'{{ addslashes($folder->name) }}')"
                          style="padding:5px 6px">
                    <svg width="14" height="14"><use href="#si-dots"/></svg>
                  </button>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    {{-- ══ GRID VIEW ══ --}}
    <div id="fm-vgrid">
      @if(isset($files) && $files->count() > 0)
        <div class="fm-section">
          <button class="fm-section-header" id="hdr-files" onclick="fmToggleSection('files')" aria-expanded="true">
            <svg class="fm-section-chev open" id="chev-files" width="18" height="18"><use href="#si-chev"/></svg>
            <span class="fm-section-title">Suggested files</span>
          </button>
          <div class="fm-section-body" id="body-files">
            <div class="fm-gd" id="fm-gd-inner">
              @foreach($files as $f)
                @php
                  $ico = fmIconClass($f->mime_type ?? '');
                  $isImg = str_contains($f->mime_type ?? '', 'image');
                  $fileId = 'id:' . $f->id;
                  $viewerUrl = route('collabora.viewer.by.id', ['id' => $f->id]);
                  $editorUrl = route('collabora.editor.by.id', ['id' => $f->id]);
                @endphp
                {{-- LEFT-CLICK opens menu; DOUBLE-CLICK opens preview --}}
                <div class="fm-card ft-{{ $ico }} fm-file-card"
                     data-id="{{ $f->id }}"
                     data-name="{{ addslashes($f->name) }}"
                     data-mime="{{ $f->mime_type ?? '' }}"
                     data-viewer="{{ $viewerUrl }}"
                     data-editor="{{ $editorUrl }}"
                     onclick="fmFileTap(event,this)"
                     ondblclick="fmPreview({{ $f->id }},'{{ addslashes($f->name) }}','{{ $f->mime_type ?? '' }}')">
                  <div class="fm-thumb">
                    @if($isImg)
                      <img class="fm-thumb-img-el"
                           src="{{ route($rp.'files.download',$f->id) }}"
                           alt="{{ $f->name }}"
                           loading="lazy"
                           onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                      <div class="fm-thumb-icon fi-{{ $ico }}" style="display:none"><svg><use href="#if-{{ $ico }}"/></svg></div>
                    @else
                      <div class="fm-thumb-icon fi-{{ $ico }}"><svg><use href="#if-{{ $ico }}"/></svg></div>
                    @endif
                  </div>
                  <div class="fm-card-foot">
                    <div class="fm-card-foot-ico fi-{{ $ico }}"><svg><use href="#if-{{ $ico }}"/></svg></div>
                    <div class="fm-card-info">
                      <div class="fm-card-name" title="{{ $f->name }}">{{ $f->name }}</div>
                      <div class="fm-card-meta">{{ $isAdmin ? 'You uploaded' : 'You opened' }} · {{ $f->updated_at->format('M d') }}@if($f->is_archived) · <span style="color:#f5c518">Archived</span>@endif</div>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
            <div id="fm-pg-grid" class="fm-pg" style="display:none"></div>
          </div>
        </div>
      @else
        <div class="fm-empty" style="margin-top:8px">
          <div class="fm-empty-illus">
            <svg viewBox="0 0 190 170" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%">
              <rect x="52" y="72" width="92" height="74" rx="8" fill="rgba(244,114,182,0.18)" stroke="rgba(244,114,182,0.35)" stroke-width="1.2" transform="rotate(-8 52 72)"/>
              <rect x="58" y="68" width="92" height="74" rx="8" fill="rgba(96,165,250,0.18)" stroke="rgba(96,165,250,0.35)" stroke-width="1.2" transform="rotate(-3 58 68)"/>
              <rect x="52" y="62" width="92" height="74" rx="8" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.30)" stroke-width="1.2"/>
              <circle cx="44" cy="52" r="22" fill="rgba(52,211,153,0.15)" stroke="rgba(52,211,153,0.30)" stroke-width="1.2"/>
              <polyline points="44,61 44,44" stroke="rgba(52,211,153,0.85)" stroke-width="2.2" stroke-linecap="round"/>
              <polyline points="38,51 44,44 50,51" fill="none" stroke="rgba(52,211,153,0.85)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="fm-empty-t">Drop files here</div>
          <div class="fm-empty-s">Or use the Upload button above to add your first file.</div>
          <button onclick="document.getElementById('fm-finp').click()"
                  style="display:inline-flex;align-items:center;gap:8px;padding:10px 24px;border-radius:100px;font-family:var(--ff-ui);font-size:14px;font-weight:600;color:rgba(255,255,255,0.70);background:rgba(255,255,255,0.08);border:1px solid rgba(255,255,255,0.18);cursor:pointer;transition:all .18s;"
                  onmouseover="this.style.background='rgba(255,255,255,0.14)';this.style.color='#fff'"
                  onmouseout="this.style.background='rgba(255,255,255,0.08)';this.style.color='rgba(255,255,255,0.70)'">
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>
            Upload Files
          </button>
        </div>
      @endif
    </div>

    {{-- ══ LIST VIEW ══ --}}
    <div id="fm-vlist" class="fm-hidden">
      @if(isset($files) && $files->count() > 0)
        <div class="fm-section">
          <button class="fm-section-header" id="hdr-list" onclick="fmToggleSection('list')" aria-expanded="true">
            <svg class="fm-section-chev open" id="chev-list" width="18" height="18"><use href="#si-chev"/></svg>
            <span class="fm-section-title">Suggested files</span>
          </button>
          <div class="fm-section-body" id="body-list">
            <div class="fm-drive-list" id="fm-drive-list-wrap">
              <div class="fm-dl-header">
                <div class="fm-dl-header-spacer"></div>
                <div class="fm-dl-hname"><button onclick="fmSort('name')" class="fm-dl-hbtn">Name <span id="sn" style="opacity:.4;font-size:9px">↑</span></button></div>
                <div class="fm-dl-htype"><span class="fm-dl-hbtn" style="cursor:default">Type</span></div>
                <div class="fm-dl-hmod"><button onclick="fmSort('date')" class="fm-dl-hbtn">Modified <span id="sd" style="opacity:.4;font-size:9px">↑</span></button></div>
                <div class="fm-dl-hstat"><span class="fm-dl-hbtn" style="cursor:default">Status</span></div>
              </div>
              <div id="fm-dl-body">
                @foreach($files as $f)
                  @php
                    $ico       = fmIconClass($f->mime_type ?? '');
                    $bClass    = $badgeClass($f->mime_type ?? '');
                    $bLabel    = $badgeLabel($f->mime_type ?? '', $f->name ?? '');
                    $fileId = 'id:' . $f->id;
                    $viewerUrl = route('collabora.viewer.by.id', ['id' => $f->id]);
                    $editorUrl = route('collabora.editor.by.id', ['id' => $f->id]);
                    $subLabel  = $isAdmin ? 'Uploaded' : 'Opened';
                  @endphp
                  {{-- LEFT-CLICK opens menu; DOUBLE-CLICK opens preview --}}
                  <div class="fm-dl-row fm-file-card"
                       data-id="{{ $f->id }}"
                       data-name="{{ addslashes($f->name) }}"
                       data-mime="{{ $f->mime_type ?? '' }}"
                       data-viewer="{{ $viewerUrl }}"
                       data-editor="{{ $editorUrl }}"
                       onclick="fmFileTap(event,this)"
                       ondblclick="fmOpen2(this)">
                    <div class="fm-dl-icon fi-{{ $ico }}"><svg><use href="#if-{{ $ico }}"/></svg></div>
                    <div class="fm-dl-badge {{ $bClass }}"><span class="fm-dl-badge-lbl">{{ $bLabel }}</span></div>
                    <div class="fm-dl-name-col">
                      <div class="fm-dl-name">{{ $f->name }}@if($f->is_archived)<span class="fm-dl-arch-pill">Archived</span>@endif</div>
                      <div class="fm-dl-orig">{{ $f->original_name ?? $f->name }}</div>
                      <div class="fm-dl-sub">
                        <span class="fm-dl-sub-ico"><svg width="11" height="11"><use href="#si-person"/></svg></span>
                        <span class="fm-dl-sub-txt">{{ $subLabel }} by me · {{ $f->updated_at->format('M d') }}</span>
                      </div>
                    </div>
                    <div class="fm-dl-type">{{ $f->mime_type ?? '—' }}</div>
                    <div class="fm-dl-mod">{{ $f->updated_at->format('M d, Y') }}</div>
                    <div class="fm-dl-stat">
                      @if($f->is_archived)
                        <span class="fm-dl-stat-pill arch">Archived</span>
                      @else
                        <span class="fm-dl-stat-pill active">Active</span>
                      @endif
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
            <div id="fm-pg-list" class="fm-pg" style="display:none"></div>
          </div>
        </div>
      @else
        <div class="fm-empty" style="margin-top:8px">
          <div class="fm-empty-illus">
            <svg viewBox="0 0 190 170" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%">
              <rect x="52" y="72" width="92" height="74" rx="8" fill="rgba(244,114,182,0.18)" stroke="rgba(244,114,182,0.35)" stroke-width="1.2" transform="rotate(-8 52 72)"/>
              <rect x="58" y="68" width="92" height="74" rx="8" fill="rgba(96,165,250,0.18)" stroke="rgba(96,165,250,0.35)" stroke-width="1.2" transform="rotate(-3 58 68)"/>
              <rect x="52" y="62" width="92" height="74" rx="8" fill="rgba(255,255,255,0.12)" stroke="rgba(255,255,255,0.30)" stroke-width="1.2"/>
              <circle cx="44" cy="52" r="22" fill="rgba(52,211,153,0.15)" stroke="rgba(52,211,153,0.30)" stroke-width="1.2"/>
              <polyline points="44,61 44,44" stroke="rgba(52,211,153,0.85)" stroke-width="2.2" stroke-linecap="round"/>
              <polyline points="38,51 44,44 50,51" fill="none" stroke="rgba(52,211,153,0.85)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <div class="fm-empty-t">Drop files here</div>
          <div class="fm-empty-s">Or use the Upload button above to add your first file.</div>
        </div>
      @endif
    </div>
  </div>
</div>

{{-- ════ RIGHT-CLICK / LEFT-CLICK CONTEXT MENU ════ --}}
<div id="fm-rctx">
  <div id="rctx-area">
    <button class="fm-ri" onclick="rctxFolder()"><span class="fm-ri-ico" style="background:rgba(245,197,24,.12);color:#f5c518"><svg><use href="#si-fplus"/></svg></span><span class="fm-rl">New Folder</span></button>
    <button class="fm-ri" onclick="rctxUpload()"><span class="fm-ri-ico" style="background:rgba(245,197,24,.12);color:#f5c518"><svg><use href="#si-upload"/></svg></span><span class="fm-rl">Upload File</span></button>
  </div>
  <div id="rctx-file" style="display:none">
    <button class="fm-ri" id="rctx-open"><span class="fm-ri-ico" style="background:rgba(96,165,250,.12);color:#60a5fa"><svg><use href="#si-eye"/></svg></span><span class="fm-rl">Open</span></button>
    <button class="fm-ri" id="rctx-dl"><span class="fm-ri-ico" style="background:rgba(96,165,250,.12);color:#60a5fa"><svg><use href="#si-dl"/></svg></span><span class="fm-rl">Download</span></button>
    <button class="fm-ri" id="rctx-ren"><span class="fm-ri-ico" style="background:rgba(96,165,250,.12);color:#60a5fa"><svg><use href="#si-edit"/></svg></span><span class="fm-rl">Rename</span></button>
    <button class="fm-ri" id="rctx-cp"><span class="fm-ri-ico" style="background:rgba(96,165,250,.12);color:#60a5fa"><svg><use href="#si-copy"/></svg></span><span class="fm-rl">Make a copy</span></button>
    <div class="fm-rsep"></div>
    <button class="fm-ri" id="rctx-arc"><span class="fm-ri-ico" style="background:rgba(245,197,24,.12);color:#f5c518"><svg><use href="#si-arch"/></svg></span><span class="fm-rl">Archive</span></button>
    <button class="fm-ri fm-ri-d" id="rctx-del"><span class="fm-ri-ico" style="background:rgba(248,113,113,.12)"><svg><use href="#si-trash"/></svg></span><span class="fm-rl">Delete</span></button>
  </div>
</div>

{{-- ════ MOBILE BOTTOM SHEET ════ --}}
<div class="fm-sbd" id="fm-sbd" onclick="shClose()">
  <div class="fm-sheet" onclick="event.stopPropagation()">
    <div class="fm-shandle"></div>
    <div class="fm-stitle" id="sh-title">Options</div>
    <div id="sh-body"></div>
  </div>
</div>

{{-- ════ DRAG DROP OVERLAY ════ --}}
<div class="fm-drop" id="fm-drop">
  <div class="fm-drop-box">
    <svg><use href="#si-upload"/></svg>
    <div class="fm-drop-t">Drop Files to Upload</div>
    <div class="fm-drop-s">Release to begin uploading</div>
  </div>
</div>

{{-- ════ PREVIEW OVERLAY ════ --}}
<div class="fm-prev-bd" id="fm-prev-bd">
  <div class="fm-prev-bar">
    <span class="fm-prev-name" id="fm-prev-name">Preview</span>
    <div class="fm-prev-actions">
      <a id="fm-prev-edit" href="#" target="_blank" class="fm-prev-btn fm-prev-btn-cl" style="display:none">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="13" height="13"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>Edit
      </a>
      <a id="fm-prev-dl" href="#" class="fm-prev-btn fm-prev-btn-dl" download>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" width="13" height="13"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>Download
      </a>
      <button class="fm-prev-btn fm-prev-btn-cl" onclick="fmPrevClose()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" width="13" height="13"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>Close
      </button>
    </div>
  </div>
  <div class="fm-prev-body" id="fm-prev-body"></div>
</div>

{{-- ════ MODALS ════ --}}

{{-- New Folder --}}
<div class="fm-bd" id="fm-mod-folder">
  <div class="fm-modal">
    <div class="fm-modal-hero hero-folder">
      <div class="fm-modal-hero-content">
        <div class="fm-modal-hero-left">
          <div class="fm-modal-hero-icon">
            <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/><line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/></svg>
          </div>
          <div><div class="fm-mt">New Folder</div><div class="fm-msb">Create a folder to organise your files</div></div>
        </div>
        <button class="fm-modal-close-btn" onclick="fmClose('fm-mod-folder')" type="button">✕</button>
      </div>
    </div>
    <form method="POST" action="{{ route($rp.'files.folder.create') }}">
      @csrf
      <input type="hidden" name="parent_id" value="{{ request()->query('folder') }}">
      <div class="fm-modal-body">
        <div class="fm-fg">
          <label class="fm-lbl">Folder Name</label>
          <input type="text" name="name" class="fm-inp" placeholder="e.g. Project Documents" autofocus required maxlength="255">
        </div>
      </div>
      <div class="fm-modal-foot">
        <button type="button" class="fm-modal-btn fm-modal-btn-cancel" onclick="fmClose('fm-mod-folder')">Cancel</button>
        <button type="submit" class="fm-modal-btn fm-modal-btn-primary"><svg><use href="#si-fplus"/></svg>Create Folder</button>
      </div>
    </form>
  </div>
</div>

{{-- Rename Folder --}}
<div class="fm-bd" id="fm-mod-rfolder">
  <div class="fm-modal">
    <div class="fm-modal-hero hero-rename">
      <div class="fm-modal-hero-content">
        <div class="fm-modal-hero-left">
          <div class="fm-modal-hero-icon">
            <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          </div>
          <div><div class="fm-mt">Rename Folder</div><div class="fm-msb">Enter a new name for this folder</div></div>
        </div>
        <button class="fm-modal-close-btn" onclick="fmClose('fm-mod-rfolder')" type="button">✕</button>
      </div>
    </div>
    <form method="POST" id="fm-rfform">
      @csrf @method('PUT')
      <div class="fm-modal-body">
        <div class="fm-fg">
          <label class="fm-lbl">New Name</label>
          <input type="text" name="name" id="fm-rfinp" class="fm-inp" required maxlength="255">
        </div>
      </div>
      <div class="fm-modal-foot">
        <button type="button" class="fm-modal-btn fm-modal-btn-cancel" onclick="fmClose('fm-mod-rfolder')">Cancel</button>
        <button type="submit" class="fm-modal-btn fm-modal-btn-green"><svg><use href="#si-edit"/></svg>Rename</button>
      </div>
    </form>
  </div>
</div>

{{-- Rename File --}}
<div class="fm-bd" id="fm-mod-rfile">
  <div class="fm-modal">
    <div class="fm-modal-hero hero-rename">
      <div class="fm-modal-hero-content">
        <div class="fm-modal-hero-left">
          <div class="fm-modal-hero-icon">
            <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
          </div>
          <div><div class="fm-mt">Rename File</div><div class="fm-msb">Enter a new name for this file</div></div>
        </div>
        <button class="fm-modal-close-btn" onclick="fmClose('fm-mod-rfile')" type="button">✕</button>
      </div>
    </div>
    <form method="POST" id="fm-rffile">
      @csrf
      <div class="fm-modal-body">
        <div class="fm-fg">
          <label class="fm-lbl">New Name</label>
          <input type="text" name="name" id="fm-rfinp2" class="fm-inp" required maxlength="255">
        </div>
      </div>
      <div class="fm-modal-foot">
        <button type="button" class="fm-modal-btn fm-modal-btn-cancel" onclick="fmClose('fm-mod-rfile')">Cancel</button>
        <button type="submit" class="fm-modal-btn fm-modal-btn-green"><svg><use href="#si-edit"/></svg>Rename</button>
      </div>
    </form>
  </div>
</div>

{{-- Delete Confirm --}}
<div class="fm-bd" id="fm-mod-del">
  <div class="fm-modal">
    <div class="fm-modal-hero hero-del">
      <div class="fm-modal-hero-content">
        <div class="fm-modal-hero-left">
          <div class="fm-modal-hero-icon">
            <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
          </div>
          <div><div class="fm-mt">Delete Permanently</div><div class="fm-msb">This action cannot be undone</div></div>
        </div>
        <button class="fm-modal-close-btn" onclick="fmClose('fm-mod-del')" type="button">✕</button>
      </div>
    </div>
    <div class="fm-modal-body" style="text-align:center;padding-top:28px;padding-bottom:8px;">
      <p class="fm-del-text" id="del-txt"></p>
      <div class="fm-del-warn">
        <div class="fm-del-warn-ico"><svg><use href="#si-warn"/></svg></div>
        <div class="fm-del-warn-txt">Once deleted, this file cannot be recovered. Make sure you have a backup if needed.</div>
      </div>
    </div>
    <div class="fm-modal-foot" style="justify-content:center;gap:10px;">
      <button type="button" class="fm-modal-btn fm-modal-btn-cancel" onclick="fmClose('fm-mod-del')">Cancel</button>
      <form id="del-form" method="POST" style="display:inline;">
        @csrf @method('DELETE')
        <button type="submit" class="fm-modal-btn fm-modal-btn-danger"><svg><use href="#si-trash"/></svg>Delete Permanently</button>
      </form>
    </div>
  </div>
</div>

{{-- Upload Progress --}}
<div class="fm-bd" id="fm-mod-up">
  <div class="fm-modal">
    <div class="fm-modal-hero hero-upload">
      <div class="fm-modal-hero-content">
        <div class="fm-modal-hero-left">
          <div class="fm-modal-hero-icon">
            <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>
          </div>
          <div><div class="fm-mt">Uploading Files</div><div class="fm-msb">Please wait while your files upload…</div></div>
        </div>
      </div>
    </div>
    <div class="fm-modal-up-body"><div id="up-list"></div></div>
  </div>
</div>

@endsection

@push('scripts')
<script>
(function(){
'use strict';

const R = {
  index:   @json(route($rp.'files.index')),
  upload:  @json(route($rp.'files.upload')),
  files:   @json(url($prefix.'/files')),
  folders: @json(url($prefix.'/files/folder')),
  csrf:    @json(csrf_token()),
};

const isMobile = () => window.matchMedia('(pointer:coarse)').matches;
const $ = id => document.getElementById(id);

/* ── Section collapse/expand ── */
window.fmToggleSection = function(key) {
  const body = $('body-' + key), chev = $('chev-' + key), hdr = $('hdr-' + key);
  if (!body) return;
  const isOpen = !body.classList.contains('collapsed');
  body.classList.toggle('collapsed', isOpen);
  chev?.classList.toggle('open', !isOpen);
  chev?.classList.toggle('closed', isOpen);
  hdr?.setAttribute('aria-expanded', String(!isOpen));
  try { localStorage.setItem('fmsec-' + key, isOpen ? '0' : '1'); } catch(_) {}
};
['folders','files','list'].forEach(k => {
  try {
    if (localStorage.getItem('fmsec-' + k) === '0') {
      const body = $('body-' + k), chev = $('chev-' + k), hdr = $('hdr-' + k);
      if (body) { body.classList.add('collapsed'); chev?.classList.remove('open'); chev?.classList.add('closed'); hdr?.setAttribute('aria-expanded','false'); }
    }
  } catch(_) {}
});

/* ── View toggle ── */
let _curView = 'grid';
window.fmView = function(v) {
  _curView = v;
  const gEl = $('fm-vgrid'), lEl = $('fm-vlist'), bgEl = $('fm-vbg'), blEl = $('fm-vbl');
  if (v === 'grid') {
    gEl.classList.remove('fm-hidden'); lEl.classList.add('fm-hidden');
    bgEl.classList.add('on'); blEl.classList.remove('on');
    PG.grid.page = 1; pgRender('grid');
  } else {
    lEl.classList.remove('fm-hidden'); gEl.classList.add('fm-hidden');
    blEl.classList.add('on'); bgEl.classList.remove('on');
    PG.list.page = 1; pgRender('list');
  }
  try { localStorage.setItem('fmv', v); } catch(_) {}
};

/* ── Pagination ── */
const PG = { grid: { page:1, all:[] }, list: { page:1, all:[] } };
function pgPerPage(v) {
  if (v === 'list') return 15;
  if (window.innerWidth >= 1280) return 24;
  if (window.innerWidth >= 1024) return 18;
  if (window.innerWidth >= 768)  return 15;
  if (window.innerWidth >= 540)  return 12;
  return 6;
}
function pgCollect() {
  PG.grid.all = Array.from(document.querySelectorAll('#fm-gd-inner .fm-file-card'));
  PG.list.all = Array.from(document.querySelectorAll('#fm-dl-body .fm-dl-row'));
}
function pgRender(view) {
  const perPage = pgPerPage(view), bar = $('fm-pg-' + view), all = PG[view].all;
  if (!all.length || !bar) return;
  const q = ($('fm-search').value || '').toLowerCase().trim();
  const ns = view === 'grid' ? '.fm-card-name' : '.fm-dl-name';
  const visible = q ? all.filter(el => (el.querySelector(ns)?.textContent || '').toLowerCase().includes(q)) : all.slice();
  const totalPages = Math.max(1, Math.ceil(visible.length / perPage));
  if (PG[view].page > totalPages) PG[view].page = totalPages;
  if (PG[view].page < 1) PG[view].page = 1;
  const page = PG[view].page;
  all.forEach(el => el.style.display = 'none');
  const start = (page - 1) * perPage, end = Math.min(page * perPage, visible.length);
  visible.slice(start, end).forEach(el => el.style.display = '');
  if (totalPages <= 1) { bar.style.display = 'none'; return; }
  bar.style.display = 'flex';
  let btns = `<button class="fm-pg-btn" onclick="pgGo('${view}',${page-1})" ${page===1?'disabled':''}>‹</button>`;
  pgPageRange(page, totalPages).forEach(p => {
    if (p === '…') btns += `<span class="fm-pg-ellipsis">…</span>`;
    else btns += `<button class="fm-pg-btn${p===page?' active':''}" onclick="pgGo('${view}',${p})">${p}</button>`;
  });
  btns += `<button class="fm-pg-btn" onclick="pgGo('${view}',${page+1})" ${page===totalPages?'disabled':''}>›</button>`;
  bar.innerHTML = `<span class="fm-pg-info">Showing ${start+1}–${end} of ${visible.length} files</span><div class="fm-pg-btns">${btns}</div>`;
}
function pgPageRange(cur, total) {
  if (total <= 4) return Array.from({length:total}, (_,i) => i+1);
  const p = []; p.push(1,2,3);
  if (cur <= 3) { p.push('…'); p.push(total); }
  else if (cur >= total - 1) { p.push('…'); if (cur === total-1) p.push(total-1); p.push(total); }
  else { p.push('…'); p.push(cur); p.push('…'); p.push(total); }
  return p;
}
window.pgGo = function(view, page) {
  PG[view].page = page; pgRender(view);
  const el = $(_curView === 'grid' ? 'fm-vgrid' : 'fm-vlist');
  if (el) el.scrollIntoView({ behavior:'smooth', block:'start' });
};
let _pgRT;
window.addEventListener('resize', () => { clearTimeout(_pgRT); _pgRT = setTimeout(() => { PG[_curView].page = 1; pgRender(_curView); }, 200); });

pgCollect(); pgRender('grid'); pgRender('list');
try { const s = localStorage.getItem('fmv'); if (s === 'list') fmView('list'); else fmView('grid'); } catch(_) { fmView('grid'); }

/* ── Modal helpers ── */
window.fmOpen  = id => $(id).classList.add('open');
window.fmClose = id => $(id).classList.remove('open');
document.querySelectorAll('.fm-bd').forEach(el => el.addEventListener('click', e => { if (e.target === el) el.classList.remove('open'); }));
window.fmNav   = id => window.location.href = R.index + '?folder=' + id;

/* ══════════════════════════════════════════════════════════════════
   UNIFIED FILE TAP — Left-click OR right-click shows the context menu.
   Double-click (ondblclick) opens the file preview (handled on the element).
   On mobile (coarse pointer) → bottom sheet instead.
══════════════════════════════════════════════════════════════════ */

/*
  Double-click guard: browsers fire onclick THEN ondblclick.
  We use a short timer to distinguish single vs double clicks.
  If a second click arrives within 280 ms we cancel the menu and
  let ondblclick handle the open. This keeps dblclick working naturally.
*/
let _tapTimer  = null;
let _tapTarget = null;

window.fmFileTap = function(e, el) {
  /* Don't intercept clicks inside the context menu itself */
  if (e.target.closest('#fm-rctx')) return;

  e.preventDefault();
  e.stopPropagation();

  const id   = el.dataset.id;
  const name = el.dataset.name || '';
  const mime = el.dataset.mime || '';

  if (isMobile()) {
    /* Mobile: single tap opens bottom sheet */
    if (_tapTimer && _tapTarget === el) {
      clearTimeout(_tapTimer);
      _tapTimer = null;
      _tapTarget = null;
      fmOpen2(el);
      return;
    }
    _tapTarget = el;
    _tapTimer = setTimeout(() => {
      _tapTimer = null; _tapTarget = null;
      shShow('file', id, name, mime);
    }, 280);
    return;
  }

  /* Desktop: show context menu at click position */
  if (_tapTimer && _tapTarget === el) {
    /* Second click quickly → treat as double-click → open preview */
    clearTimeout(_tapTimer);
    _tapTimer = null; _tapTarget = null;
    fmPreview(id, name, mime);
    return;
  }
  _tapTarget = el;
  _tapTimer = setTimeout(() => {
    _tapTimer = null; _tapTarget = null;
    rctxShowFile(e.clientX, e.clientY, id, name, mime);
  }, 220);
};

/* ── Show file context menu at (x,y) ── */
function rctxShowFile(x, y, id, name, mime) {
  const menu  = $('fm-rctx');
  const aM    = $('rctx-area');
  const fM    = $('rctx-file');

  aM.style.display = 'none';
  fM.style.display = 'block';

  $('rctx-open').onclick = () => { rctxHide(); fmPreview(id, name, mime); };
  $('rctx-dl').onclick   = () => { rctxHide(); window.location.href = R.files + '/' + id + '/download'; };
  $('rctx-ren').onclick  = () => { rctxHide(); fmRename(id, name); };
  $('rctx-cp').onclick   = () => { rctxHide(); fmCopy(id); };
  $('rctx-arc').onclick  = () => { rctxHide(); fmArchive(id); };
  $('rctx-del').onclick  = () => { rctxHide(); fmDel(id, name); };

  /* Position off-screen first for measurement */
  menu.style.left = '-9999px'; menu.style.top = '-9999px';
  menu.classList.add('open');

  requestAnimationFrame(() => {
    const mw = menu.offsetWidth  || 220;
    const mh = menu.offsetHeight || 240;
    const vw = window.innerWidth, vh = window.innerHeight;
    const margin = 8;
    let left = x, top = y;
    if (left + mw > vw - margin) left = vw - mw - margin;
    if (top  + mh > vh - margin) top  = vh - mh - margin;
    if (left < margin) left = margin;
    if (top  < margin) top  = margin;
    menu.style.left = left + 'px';
    menu.style.top  = top  + 'px';
  });
}

function rctxHide() { $('fm-rctx').classList.remove('open'); }

/* ── Folder dots (kept for folders only) ── */
window.fmFolderDots = function(e, btn, id, name) {
  e.stopPropagation(); e.preventDefault();
  if (isMobile()) { shShow('folder', id, name); }
  else { rctxShowFolder(e.clientX, e.clientY, id, name); }
};

function rctxShowFolder(x, y, id, name) {
  const menu = $('fm-rctx'), aM = $('rctx-area'), fM = $('rctx-file');
  /* Reuse the area section with folder-specific items */
  aM.style.display = 'block';
  fM.style.display = 'none';
  aM.innerHTML = `
    <button class="fm-ri" onclick="rctxHide();fmRF(${id},'${name.replace(/'/g,"\\'")}')"><span class="fm-ri-ico" style="background:rgba(96,165,250,.12);color:#60a5fa"><svg><use href="#si-edit"/></svg></span><span class="fm-rl">Rename</span></button>
    <button class="fm-ri fm-ri-d" onclick="rctxHide();fmDF(${id},'${name.replace(/'/g,"\\'")}')"><span class="fm-ri-ico" style="background:rgba(248,113,113,.12)"><svg><use href="#si-trash"/></svg></span><span class="fm-rl">Delete</span></button>
  `;
  menu.style.left = '-9999px'; menu.style.top = '-9999px';
  menu.classList.add('open');
  requestAnimationFrame(() => {
    const mw = menu.offsetWidth || 220, mh = menu.offsetHeight || 120;
    const vw = window.innerWidth, vh = window.innerHeight, margin = 8;
    let left = x, top = y;
    if (left + mw > vw - margin) left = vw - mw - margin;
    if (top  + mh > vh - margin) top  = vh - mh - margin;
    if (left < margin) left = margin; if (top < margin) top = margin;
    menu.style.left = left + 'px'; menu.style.top = top + 'px';
  });
}

/* ── Folder tap (double-tap to navigate, single tap for menu on mobile) ── */
let _ftTimer = null, _ftCount = 0;
window.fmFolderTap = function(e, id, name) {
  if (e.target.closest('.fm-fc-dots')) return;
  if (!isMobile()) return;
  _ftCount++;
  if (_ftCount === 1) { _ftTimer = setTimeout(() => { _ftCount = 0; shShow('folder', id, name); }, 280); }
  else { clearTimeout(_ftTimer); _ftCount = 0; fmNav(id); }
};

/* ── Mobile bottom sheet ── */
window.shClose = () => $('fm-sbd').classList.remove('open');
const sico = (id, bg, cl) => `<span class="fm-si-ico" style="background:${bg};border-color:rgba(255,255,255,.12)"><svg width="21" height="21" style="color:${cl}"><use href="#si-${id}"/></svg></span>`;

window.shShow = function(type, id, name, mime) {
  $('sh-title').textContent = name || 'Options';
  const esc = (s) => (s || '').replace(/'/g, "\\'");
  if (type === 'file') {
    $('sh-body').innerHTML = `
      <button class="fm-si" onclick="shClose();fmPreview(${id},'${esc(name)}','${esc(mime)}')">${sico('eye','rgba(96,165,250,.18)','#60a5fa')}Open</button>
      <a href="${R.files}/${id}/download" class="fm-si" onclick="shClose()">${sico('dl','rgba(96,165,250,.18)','#60a5fa')}Download</a>
      <button class="fm-si" onclick="shClose();fmRename(${id},'${esc(name)}')">${sico('edit','rgba(96,165,250,.18)','#60a5fa')}Rename</button>
      <button class="fm-si" onclick="shClose();fmCopy(${id})">${sico('copy','rgba(96,165,250,.18)','#60a5fa')}Make a copy</button>
      <button class="fm-si" onclick="shClose();fmArchive(${id})">${sico('arch','rgba(245,197,24,.18)','#f5c518')}Archive</button>
      <button class="fm-si fm-si-d" onclick="shClose();fmDel(${id},'${esc(name)}')">${sico('trash','rgba(248,113,113,.18)','#f87171')}Delete</button>`;
  } else {
    $('sh-body').innerHTML = `
      <button class="fm-si" onclick="shClose();fmNav(${id})">${sico('fopen','rgba(96,165,250,.18)','#60a5fa')}Open Folder</button>
      <button class="fm-si" onclick="shClose();fmRF(${id},'${esc(name)}')">${sico('edit','rgba(96,165,250,.18)','#60a5fa')}Rename</button>
      <button class="fm-si fm-si-d" onclick="shClose();fmDF(${id},'${esc(name)}')">${sico('trash','rgba(248,113,113,.18)','#f87171')}Delete</button>`;
  }
  $('fm-sbd').classList.add('open');
};

/* ── File/Folder actions ── */
window.fmRF = function(id, name) {
  $('fm-rfinp').value = name;
  $('fm-rfform').action = R.folders + '/' + id;
  fmOpen('fm-mod-rfolder');
};
window.fmDel = function(id, name) {
  $('del-txt').innerHTML = `Are you sure you want to permanently delete<strong>"${name}"</strong>?`;
  $('del-form').action = R.files + '/' + id;
  fmOpen('fm-mod-del');
};
window.fmDF = function(id, name) {
  $('del-txt').innerHTML = `Are you sure you want to delete folder<strong>"${name}"</strong> and all its contents?`;
  $('del-form').action = R.folders + '/' + id;
  fmOpen('fm-mod-del');
};
function post(url, extra) {
  const f = document.createElement('form'); f.method = 'POST'; f.action = url;
  let h = `<input name="_token" value="${R.csrf}">`;
  if (extra) Object.entries(extra).forEach(([k,v]) => h += `<input name="${k}" value="${v}">`);
  f.innerHTML = h; document.body.appendChild(f); f.submit();
}
window.fmArchive = id => post(R.files + '/' + id + '/archive');
window.fmCopy    = id => post(R.files + '/' + id + '/copy');
window.fmRename  = function(id, name) {
  $('fm-rfinp2').value = name;
  $('fm-rffile').action = R.files + '/' + id + '/rename';
  fmOpen('fm-mod-rfile');
};
window.fmOpen2 = function(row) {
  const id = row.dataset.id, name = row.dataset.name || '', mime = row.dataset.mime || '';
  if (id) fmPreview(id, name, mime);
};

/* ── Preview overlay ── */
window.fmPreview = function(id, name, mime) {
  const bd = $('fm-prev-bd'), body = $('fm-prev-body'),
        dlBtn = $('fm-prev-dl'), editBtn = $('fm-prev-edit'), nameEl = $('fm-prev-name');
  let viewerUrl = '', editorUrl = '';
  const card = document.querySelector(`.fm-file-card[data-id="${id}"]`);
  if (!mime && card) mime = card.dataset.mime || '';
  if (card) { viewerUrl = card.dataset.viewer || ''; editorUrl = card.dataset.editor || ''; }
  const downloadUrl = R.files + '/' + id + '/download';
  nameEl.textContent = name || 'Preview';
  dlBtn.href = downloadUrl; dlBtn.setAttribute('download', name || 'file');
  if (editBtn) { if (editorUrl) { editBtn.href = editorUrl; editBtn.style.display = ''; } else { editBtn.href = '#'; editBtn.style.display = 'none'; } }
  body.innerHTML = '';
  const m = (mime || '').toLowerCase();
  const isOffice = m.includes('word') || m.includes('document') || m.includes('sheet') || m.includes('excel') ||
                   m.includes('presentation') || m.includes('powerpoint') || m.includes('officedocument') ||
                   /\.(xlsx|xls|docx|doc|pptx|ppt|csv|odt|ods|odp)$/i.test(name || '');
  function showSpinner() { const s = document.createElement('div'); s.className = 'fm-prev-spinner'; s.innerHTML = '<div class="fm-prev-spinner-ring"></div><span class="fm-prev-spinner-txt">Loading preview…</span>'; body.appendChild(s); return s; }
  function hideSpinner(s) { if (s && s.parentNode) s.parentNode.removeChild(s); }
  if (m.startsWith('image/') || /\.(jpe?g|png|gif|webp|svg|bmp|ico)$/i.test(name || '')) {
    const img = document.createElement('img'); img.className = 'fm-prev-img'; img.src = downloadUrl; img.alt = name; body.appendChild(img);
  } else if (m === 'application/pdf' || m.includes('pdf') || /\.pdf$/i.test(name || '')) {
    const sp = showSpinner(), fr = document.createElement('iframe'); fr.className = 'fm-prev-frame'; fr.title = name; fr.style.background = '#fff'; fr.onload = () => hideSpinner(sp); fr.src = viewerUrl || (downloadUrl + '#toolbar=1&navpanes=0'); body.appendChild(fr);
  } else if (m.startsWith('video/') || /\.(mp4|webm|ogv|mov)$/i.test(name || '')) {
    const v = document.createElement('video'); v.className = 'fm-prev-video'; v.controls = true; const s = document.createElement('source'); s.src = downloadUrl; s.type = mime; v.appendChild(s); body.appendChild(v);
  } else if (m.startsWith('audio/') || /\.(mp3|wav|ogg|flac|aac)$/i.test(name || '')) {
    const wrap = document.createElement('div'); wrap.className = 'fm-prev-audio'; const a = document.createElement('audio'); a.controls = true; a.style.width = '100%'; const s = document.createElement('source'); s.src = downloadUrl; s.type = mime; a.appendChild(s); wrap.appendChild(a); body.appendChild(wrap);
  } else if (isOffice) {
    if (viewerUrl) {
      window.open(viewerUrl, '_blank');
      body.innerHTML = `<div class="fm-prev-unsup"><div class="fm-prev-unsup-ico" style="background:rgba(245,197,24,.15)"><svg width="40" height="40" fill="none" stroke="#f5c518" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div><div class="fm-prev-unsup-t" style="color:rgba(255,255,255,.8)">Opening in Collabora…</div><div class="fm-prev-unsup-s">The file opened in a new tab.</div><a href="${viewerUrl}" target="_blank" class="fm-prev-btn fm-prev-btn-dl" style="margin-top:8px;display:inline-flex;">Open in new tab</a></div>`;
    } else { body.innerHTML = _prevUnsup(fmMimeIco(m)); }
  } else if (!m) {
    const img = document.createElement('img'); img.className = 'fm-prev-img'; img.src = downloadUrl; img.alt = name; img.onerror = () => { body.innerHTML = _prevUnsup('misc'); }; body.appendChild(img);
  } else { body.innerHTML = _prevUnsup(fmMimeIco(m)); }
  bd.classList.add('open');
  bd.onclick = e => { if (e.target === bd) fmPrevClose(); };
};
function _prevUnsup(ico) {
  return `<div class="fm-prev-unsup"><div class="fm-prev-unsup-ico"><svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><use href="#if-${ico}"/></svg></div><div class="fm-prev-unsup-t">Preview not available</div><div class="fm-prev-unsup-s">This file type cannot be previewed. Download the file to open it.</div></div>`;
}
window.fmPrevClose = function() {
  const bd = $('fm-prev-bd'); bd.classList.remove('open');
  setTimeout(() => {
    const body = $('fm-prev-body');
    body.querySelectorAll('video,audio').forEach(m => { m.pause(); m.src = ''; });
    body.querySelectorAll('iframe').forEach(f => { f.src = ''; });
    body.innerHTML = '';
    const eb = $('fm-prev-edit'); if (eb) { eb.href = '#'; eb.style.display = 'none'; }
  }, 240);
};
document.addEventListener('keydown', e => { if (e.key === 'Escape' && $('fm-prev-bd').classList.contains('open')) fmPrevClose(); });
function fmMimeIco(mime) {
  if (mime.includes('pdf'))   return 'pdf';
  if (mime.includes('image')) return 'img';
  if (mime.includes('word') || mime.includes('document')) return 'doc';
  if (mime.includes('sheet') || mime.includes('excel'))   return 'xls';
  if (mime.includes('zip') || mime.includes('compress'))  return 'zip';
  if (mime.includes('video')) return 'vid';
  if (mime.includes('audio')) return 'aud';
  return 'misc';
}

/* ── Flash auto-dismiss ── */
['fm-flash-ok','fm-flash-er'].forEach(function(id) {
  const el = $(id); if (!el) return;
  setTimeout(() => { el.style.transition = 'opacity .6s ease'; el.style.opacity = '0'; setTimeout(() => el.style.display = 'none', 650); }, 2500);
});

/* ── Search ── */
$('fm-search').addEventListener('input', function() {
  PG.grid.page = 1; PG.list.page = 1; pgRender('grid'); pgRender('list');
  const q = this.value.toLowerCase();
  document.querySelectorAll('.fm-fc').forEach(c => { c.style.display = (!q || (c.querySelector('.fm-fc-name')?.textContent || '').toLowerCase().includes(q)) ? '' : 'none'; });
  if (q) {
    ['folders','files','list'].forEach(k => {
      const body = $('body-' + k), chev = $('chev-' + k), hdr = $('hdr-' + k);
      if (body && body.classList.contains('collapsed')) { body.classList.remove('collapsed'); chev?.classList.add('open'); chev?.classList.remove('closed'); hdr?.setAttribute('aria-expanded','true'); }
    });
  }
});

/* ── Drag & drop upload ── */
const _dropEl = $('fm-drop'); let _dn = 0;
document.addEventListener('dragenter', e => { if (e.dataTransfer.types.includes('Files')) { _dn++; _dropEl.classList.add('on'); } });
document.addEventListener('dragleave', () => { if (--_dn <= 0) { _dn = 0; _dropEl.classList.remove('on'); } });
document.addEventListener('dragover', e => e.preventDefault());
document.addEventListener('drop', e => { e.preventDefault(); _dn = 0; _dropEl.classList.remove('on'); if (e.dataTransfer.files.length) fmUpload(e.dataTransfer.files); });

/* ── Upload with progress ── */
window.fmUpload = function(files) {
  if (!files.length) return;
  fmOpen('fm-mod-up');
  const list = $('up-list'); list.innerHTML = ''; let done = 0;
  Array.from(files).forEach(file => {
    const item = document.createElement('div'); item.className = 'fm-ui';
    item.innerHTML = `<div class="fm-ui-row"><span class="fm-un">${file.name}</span><span class="up-pct" style="color:#f5c518;flex-shrink:0;font-family:var(--ff-ui);font-weight:700;font-size:13px">0%</span></div><div class="fm-pw"><div class="fm-pb" style="width:0%"></div></div>`;
    list.appendChild(item);
    const fd = new FormData(); fd.append('_token', R.csrf); fd.append('file', file);
    const fid = new URLSearchParams(window.location.search).get('folder');
    if (fid) fd.append('folder_id', fid);
    const xhr = new XMLHttpRequest();
    xhr.upload.addEventListener('progress', e => { if (!e.lengthComputable) return; const p = Math.round(e.loaded/e.total*100); item.querySelector('.fm-pb').style.width = p + '%'; item.querySelector('.up-pct').textContent = p + '%'; });
    xhr.addEventListener('load', () => { const ok = xhr.status === 200 || xhr.status === 201; item.querySelector('.fm-pb').style.background = ok ? '#34d399' : '#f87171'; item.querySelector('.up-pct').textContent = ok ? '✓' : '✗'; item.querySelector('.up-pct').style.color = ok ? '#34d399' : '#f87171'; if (++done === files.length) setTimeout(() => { fmClose('fm-mod-up'); location.reload(); }, 900); });
    xhr.open('POST', R.upload); xhr.send(fd);
  });
};

/* ── Close context menu on outside click / scroll / Escape ── */
(function() {
  function rctxHideAll() { $('fm-rctx').classList.remove('open'); }

  /* Right-click on empty area → area menu (new folder / upload) */
  document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
    if (isMobile()) return;
    const fileEl = e.target.closest('.fm-file-card');
    if (fileEl) {
      /* Right-click on a file card → same as left-click */
      const id = fileEl.dataset.id, name = fileEl.dataset.name || '', mime = fileEl.dataset.mime || '';
      rctxShowFile(e.clientX, e.clientY, id, name, mime);
    } else if (!e.target.closest('#fm-rctx,.fm-bd,.fm-prev-bd,.fm-sbd')) {
      /* Right-click on background → area menu */
      const aM = $('rctx-area'), fM = $('rctx-file');
      aM.style.display = 'block'; fM.style.display = 'none';
      aM.innerHTML = `
        <button class="fm-ri" onclick="rctxHide();fmOpen('fm-mod-folder')"><span class="fm-ri-ico" style="background:rgba(245,197,24,.12);color:#f5c518"><svg><use href="#si-fplus"/></svg></span><span class="fm-rl">New Folder</span></button>
        <button class="fm-ri" onclick="rctxHide();document.getElementById('fm-finp').click()"><span class="fm-ri-ico" style="background:rgba(245,197,24,.12);color:#f5c518"><svg><use href="#si-upload"/></svg></span><span class="fm-rl">Upload File</span></button>
      `;
      const menu = $('fm-rctx');
      menu.style.left = '-9999px'; menu.style.top = '-9999px';
      menu.classList.add('open');
      requestAnimationFrame(() => {
        const mw = menu.offsetWidth || 220, mh = menu.offsetHeight || 100;
        const vw = window.innerWidth, vh = window.innerHeight, margin = 8;
        let left = e.clientX, top = e.clientY;
        if (left + mw > vw - margin) left = vw - mw - margin;
        if (top  + mh > vh - margin) top  = vh - mh - margin;
        menu.style.left = left + 'px'; menu.style.top = top + 'px';
      });
    }
  });

  window.rctxHide   = rctxHideAll;
  window.rctxFolder = () => { rctxHideAll(); fmOpen('fm-mod-folder'); };
  window.rctxUpload = () => { rctxHideAll(); $('fm-finp').click(); };

  document.addEventListener('click',  e => { if (!$('fm-rctx').contains(e.target)) rctxHideAll(); });
  document.addEventListener('scroll', rctxHideAll, true);
  document.addEventListener('keydown', e => { if (e.key === 'Escape') { rctxHideAll(); $('fm-sbd').classList.remove('open'); document.querySelectorAll('.fm-bd.open').forEach(m => m.classList.remove('open')); } });
})();

/* ── Sort ── */
window.fmSort = function(col) {
  const url = new URL(window.location.href), cur = url.searchParams.get('sort');
  const dir = (cur === col) ? (url.searchParams.get('dir') === 'asc' ? 'desc' : 'asc') : 'asc';
  url.searchParams.set('sort', col); url.searchParams.set('dir', dir);
  window.location.href = url.toString();
};

})();
</script>
@endpush

{{--
PHP HELPER → app/helpers.php  (required — add if not present)

function fmIconClass(?string $mime): string {
    if (!$mime) return 'misc';
    if (str_contains($mime,'pdf'))    return 'pdf';
    if (str_contains($mime,'image'))  return 'img';
    if (str_contains($mime,'word')||str_contains($mime,'document')) return 'doc';
    if (str_contains($mime,'sheet')||str_contains($mime,'excel'))   return 'xls';
    if (str_contains($mime,'zip')||str_contains($mime,'compress'))  return 'zip';
    if (str_contains($mime,'video')) return 'vid';
    if (str_contains($mime,'audio')) return 'aud';
    return 'misc';
}
--}}