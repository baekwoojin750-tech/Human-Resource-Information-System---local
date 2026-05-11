{{--
    resources/views/admin/logs/index.blade.php
    — Glassmorphism redesign — identical visual language to Archived Files page
    — IMPORTANT: In your controller, change ->paginate(10) to ->paginate(15)
      to fill the page and remove dead space at the bottom.
      Example: ActivityLog::latest()->paginate(15)
--}}

@extends('layouts.app')
@section('title', 'Activity Logs')

@push('styles')
<style>
/* ── Fonts ── */
@font-face{font-family:'Helvetica';src:url('{{asset("fonts/Helvetica.ttf")}}')format('truetype');font-weight:400;font-style:normal;font-display:swap}
@font-face{font-family:'Helvetica';src:url('{{asset("fonts/Helvetica-Oblique.ttf")}}')format('truetype');font-weight:400;font-style:italic;font-display:swap}
@font-face{font-family:'Helvetica';src:url('{{asset("fonts/Helvetica-Bold.ttf")}}')format('truetype');font-weight:700;font-style:normal;font-display:swap}
@font-face{font-family:'Helvetica Light';src:url('{{asset("fonts/helvetica-light-587ebe5a59211.ttf")}}')format('truetype');font-weight:300;font-display:swap}

/* ── Global background — identical to Archived Files ── */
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

/* ── Root — mirrors .ar ── */
.al {
    --ff-ui:        'Helvetica', Arial, sans-serif;
    --ff-lt:        'Helvetica Light', 'Helvetica', Arial, sans-serif;
    --navy-deep:    #091a4a;
    --gold:         #f5c518;
    --glass-bg:     rgba(255,255,255,0.10);
    --glass-border: rgba(255,255,255,0.20);
    --glass-hover:  rgba(255,255,255,0.16);
    --text-main:    #ffffff;
    --text-muted:   rgba(255,255,255,0.65);
    --text-dim:     rgba(255,255,255,0.40);
    --accent:       #60a5fa;
    --accent-d:     rgba(96,165,250,0.15);
    --accent-b:     rgba(96,165,250,0.28);
    --grn:          #34d399;
    --grn-d:        rgba(52,211,153,0.13);
    --amb:          #fbbf24;
    --amb-d:        rgba(251,191,36,0.13);
    --pur:          #a78bfa;
    --pur-d:        rgba(167,139,250,0.13);
    --er:           #f87171;
    --er-d:         rgba(248,113,113,0.12);
    --r1: 8px; --r2: 12px; --r3: 16px; --r4: 20px;
    --t:  all .18s cubic-bezier(.4,0,.2,1);
    font-family: var(--ff-ui);
    min-height: 100vh;
    background: transparent !important;
}

/* ── Page body padding ── */
.al-body { padding: 16px 20px 24px; }

/* ── Page header ── */
.al-page-header {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 12px; margin-bottom: 20px;
}
.al-page-title {
    font-family: var(--ff-ui) !important; font-size: 26px !important;
    font-weight: 700 !important; color: #fff !important; letter-spacing: -0.3px;
    display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
}
.al-page-sub {
    font-family: var(--ff-lt) !important; font-size: 15px !important;
    color: var(--text-muted) !important; margin-top: 4px;
}
.al-cnt-badge {
    font-family: var(--ff-ui); font-size: 13px; font-weight: 700;
    background: var(--accent-d); border: 1px solid var(--accent-b); color: var(--accent);
    padding: 4px 13px; border-radius: 100px; white-space: nowrap;
}

/* ── Filter card — glass ── */
.al-filter {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--r4);
    backdrop-filter: blur(22px) saturate(160%);
    -webkit-backdrop-filter: blur(22px) saturate(160%);
    box-shadow: 0 4px 24px rgba(0,0,0,.28), inset 0 1px 0 rgba(255,255,255,.10);
    padding: 18px 22px;
    margin-bottom: 14px;
}
.al-frow { display: flex; align-items: flex-end; gap: 12px; flex-wrap: nowrap; }
.al-fgrp { display: flex; flex-direction: column; gap: 5px; flex: 1; min-width: 0; }
.al-flbl {
    font-family: var(--ff-ui); font-size: 11px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.9px; color: var(--text-dim);
}

/* ── Search — identical to .ar-search-inp ── */
.al-search-wrap { position: relative; flex: 1; min-width: 0; }
.al-search-ico  { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: var(--text-dim); pointer-events: none; }
.al-search-inp {
    width: 100%; box-sizing: border-box; padding: 10px 16px 10px 36px;
    background: var(--glass-bg); border: 1px solid var(--glass-border);
    border-radius: var(--r2); font-family: var(--ff-lt); font-size: 15px; color: #fff;
    outline: none; transition: var(--t);
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
    height: 44px;
}
.al-search-inp::placeholder { color: var(--text-dim); }
.al-search-inp:focus {
    border-color: rgba(96,165,250,.5);
    box-shadow: 0 0 0 3px rgba(96,165,250,.10);
    background: rgba(255,255,255,.14);
}

/* ── Select ── */
.al-sel-wrap { position: relative; }
.al-sel-wrap::after {
    content: ''; position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
    width: 0; height: 0; border-left: 4px solid transparent; border-right: 4px solid transparent;
    border-top: 5px solid var(--text-dim); pointer-events: none;
}
.al-select {
    width: 100%; box-sizing: border-box; height: 44px; padding: 0 30px 0 14px;
    background: var(--glass-bg); border: 1px solid var(--glass-border);
    border-radius: var(--r2); font-family: var(--ff-lt); font-size: 15px; color: #fff;
    outline: none; transition: var(--t); appearance: none; -webkit-appearance: none;
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); cursor: pointer;
}
.al-select option { background: #0d1f52; color: #fff; }
.al-select:focus {
    border-color: rgba(96,165,250,.5);
    box-shadow: 0 0 0 3px rgba(96,165,250,.10);
    background: rgba(255,255,255,.14);
}

/* ── Buttons — mirrors .ar-btn ── */
.al-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 10px 18px; border-radius: var(--r1);
    font-family: var(--ff-ui); font-size: 14px; font-weight: 600;
    cursor: pointer; border: none; text-decoration: none;
    transition: var(--t); white-space: nowrap; line-height: 1; flex-shrink: 0;
    height: 44px; box-sizing: border-box;
}
.al-btn svg { width: 15px; height: 15px; }
.al-btn-o {
    background: var(--glass-bg); color: var(--text-muted);
    border: 1px solid var(--glass-border);
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
}
.al-btn-o:hover { background: var(--glass-hover); color: #fff; border-color: rgba(255,255,255,.32); }
.al-btn-danger { background: rgba(248,113,113,.10); color: #f87171; border: 1px solid rgba(248,113,113,.20); }
.al-btn-danger:hover { background: rgba(248,113,113,.20); color: #fca5a5; }

/* ── Active filter pills ── */
.al-pills {
    display: flex; align-items: center; gap: 8px; flex-wrap: wrap;
    margin-top: 14px; padding-top: 14px; border-top: 1px solid rgba(255,255,255,.10);
}
.al-plbl { font-size: 13px; color: var(--text-muted); font-family: var(--ff-lt); }
.al-pill {
    font-family: var(--ff-ui); font-size: 12.5px; font-weight: 500;
    background: var(--accent-d); border: 1px solid var(--accent-b); color: var(--accent);
    padding: 4px 12px; border-radius: 100px;
}

/* ── Action badges ── */
.al-badge {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 5px 13px; border-radius: 100px;
    font-family: var(--ff-ui); font-size: 13px; font-weight: 700; white-space: nowrap;
}
.al-bdot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; flex-shrink: 0; }
.b-uploaded       { background: rgba(52,211,153,.15);  color: #34d399; border: 1px solid rgba(52,211,153,.28); }
.b-downloaded     { background: var(--accent-d);       color: var(--accent); border: 1px solid var(--accent-b); }
.b-archived       { background: rgba(251,191,36,.15);  color: #fbbf24; border: 1px solid rgba(251,191,36,.28); }
.b-restored       { background: rgba(167,139,250,.15); color: var(--pur); border: 1px solid rgba(167,139,250,.28); }
.b-deleted        { background: rgba(248,113,113,.12); color: var(--er); border: 1px solid rgba(248,113,113,.25); }
.b-created_folder { background: var(--accent-d);       color: var(--accent); border: 1px solid var(--accent-b); }
.b-deleted_folder { background: rgba(248,113,113,.12); color: var(--er); border: 1px solid rgba(248,113,113,.25); }
.b-default        { background: rgba(255,255,255,.08); color: var(--text-muted); border: 1px solid rgba(255,255,255,.15); }

/* ── Table wrapper — glass card ── */
.al-table-wrap {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--r4);
    backdrop-filter: blur(22px) saturate(160%);
    -webkit-backdrop-filter: blur(22px) saturate(160%);
    box-shadow: 0 4px 24px rgba(0,0,0,.28), inset 0 1px 0 rgba(255,255,255,.10);
    overflow-x: auto;
}

/* ── Table card header ── */
.al-card-hdr {
    padding: 15px 20px; border-bottom: 1px solid rgba(255,255,255,.10);
    display: flex; align-items: center; justify-content: space-between;
    gap: 12px; flex-wrap: wrap;
    background: rgba(255,255,255,.05);
    border-radius: var(--r4) var(--r4) 0 0;
    position: sticky; top: 0; z-index: 3;
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
}
.al-card-hdr-ttl {
    font-family: var(--ff-ui); font-size: 15px; font-weight: 700;
    color: #fff; display: flex; align-items: center; gap: 8px;
}
.al-hdr-dot {
    width: 9px; height: 9px; border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), var(--pur)); flex-shrink: 0;
}
.al-card-hdr-meta {
    font-family: var(--ff-lt); font-size: 13px; color: var(--text-dim);
}

/* ── Table ── */
.al-tbl { width: 100%; border-collapse: collapse; font-size: 15px; }
.al-tbl thead tr {
    background: rgba(255,255,255,.04);
    border-bottom: 1px solid rgba(255,255,255,.08);
}
.al-tbl th {
    font-family: var(--ff-ui); font-size: 11px; font-weight: 700;
    letter-spacing: 0.8px; text-transform: uppercase;
    color: var(--text-dim); padding: 12px 18px;
    text-align: left; white-space: nowrap;
}
.al-tbl tbody tr { border-bottom: 1px solid rgba(255,255,255,.06); transition: background .14s ease; }
.al-tbl tbody tr:last-child { border-bottom: none; }
.al-tbl tbody tr:hover { background: rgba(255,255,255,.06); }
.al-tbl td { padding: 14px 18px; color: var(--text-muted); vertical-align: middle; line-height: 1.4; }

/* ── Table colgroup widths ── */
.col-action { width: 150px; }
.col-desc   { width: 35%; }
.col-user   { width: 200px; }
.col-time   { width: 160px; }

/* ── Desc cell ── */
.al-desc {
    font-family: var(--ff-lt); font-size: 15px; color: var(--text-muted);
    overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 380px;
}

/* ── User / causer cell ── */
.al-causer { display: flex; align-items: center; gap: 11px; }
.al-cav {
    width: 38px; height: 38px; border-radius: 50%; flex-shrink: 0;
    background: linear-gradient(135deg, rgba(45,58,140,.9), rgba(96,165,250,.8));
    border: 1px solid rgba(255,255,255,.18);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--ff-ui); font-size: 13px; font-weight: 700; color: #fff;
}
.al-cinfo { display: flex; flex-direction: column; justify-content: center; min-width: 0; }
.al-cname {
    font-family: var(--ff-ui); font-size: 14px; font-weight: 700;
    color: #fff; line-height: 1.35; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.al-crole {
    font-family: var(--ff-lt); font-size: 12px; color: var(--text-dim); margin-top: 2px;
}

/* ── Time cell ── */
.al-tdate { font-family: var(--ff-ui); font-size: 14px; font-weight: 700; color: var(--text-muted); white-space: nowrap; }
.al-trel  { font-family: var(--ff-lt); font-size: 12px; color: var(--text-dim); margin-top: 2px; white-space: nowrap; }

/* ── Empty state — matching .ar-empty ── */
.al-empty {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; padding: 80px 20px 90px;
    text-align: center; gap: 0; margin-top: 0;
}
.al-empty-illus { width: 190px; height: 170px; margin-bottom: 28px; flex-shrink: 0; }
.al-empty-title { font-family: var(--ff-ui); font-size: 18px; font-weight: 700; color: #fff; margin-bottom: 8px; }
.al-empty-sub   { font-family: var(--ff-lt); font-size: 13.5px; color: var(--text-dim); max-width: 300px; line-height: 1.75; }

/* ── Pagination ── */
.al-pagination {
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 10px; margin-top: 16px;
    font-family: var(--ff-lt); font-size: 13px; color: var(--text-muted);
}
.al-pag-info { color: var(--text-muted); }
.al-pag-info strong { font-family: var(--ff-ui); color: #fff; font-weight: 700; }
.al-plinks { display: flex; align-items: center; gap: 5px; flex-wrap: wrap; }
.al-pb {
    min-width: 36px; height: 36px; padding: 0 12px;
    display: inline-flex; align-items: center; justify-content: center;
    border-radius: var(--r1); border: 1px solid var(--glass-border);
    font-family: var(--ff-ui); font-size: 13.5px; font-weight: 500;
    color: var(--text-muted); background: var(--glass-bg); text-decoration: none; transition: var(--t);
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
}
.al-pb:hover  { border-color: var(--accent); color: var(--accent); background: var(--accent-d); }
.al-pb.active { background: rgba(96,165,250,.22); border-color: var(--accent-b); color: var(--accent); font-weight: 700; }
.al-pb.off    { opacity: .35; pointer-events: none; cursor: default; }

/* ── Mobile cards ── */
.al-cards { display: none; flex-direction: column; gap: 10px; }
.al-card {
    background: var(--glass-bg); border: 1px solid var(--glass-border);
    border-radius: var(--r4); padding: 14px 16px;
    backdrop-filter: blur(22px) saturate(160%);
    -webkit-backdrop-filter: blur(22px) saturate(160%);
    box-shadow: 0 4px 20px rgba(0,0,0,.22), inset 0 1px 0 rgba(255,255,255,.10);
    transition: var(--t);
}
.al-card:hover { transform: translateY(-2px); box-shadow: 0 8px 28px rgba(0,0,0,.32); }
.al-card-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 8px; margin-bottom: 10px; }
.al-card-time { text-align: right; flex-shrink: 0; }
.al-card-date { font-family: var(--ff-ui); font-size: 13px; font-weight: 700; color: var(--text-muted); white-space: nowrap; }
.al-card-rel  { font-family: var(--ff-lt); font-size: 12px; color: var(--text-dim); margin-top: 1px; white-space: nowrap; }
.al-card-desc {
    font-family: var(--ff-lt); font-size: 15px; color: var(--text-muted);
    line-height: 1.55; word-break: break-word; margin-bottom: 10px;
}
.al-card-meta {
    display: grid; grid-template-columns: 1fr; gap: 0;
    padding: 10px 12px; border-radius: var(--r2);
    background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.08);
}
.al-card-user { display: flex; align-items: center; gap: 10px; }
.al-card-av {
    width: 34px; height: 34px; border-radius: 50%; flex-shrink: 0;
    background: linear-gradient(135deg, rgba(45,58,140,.9), rgba(96,165,250,.8));
    border: 1px solid rgba(255,255,255,.18);
    display: flex; align-items: center; justify-content: center;
    font-family: var(--ff-ui); font-size: 12px; font-weight: 700; color: #fff;
}
.al-card-uname { font-family: var(--ff-ui); font-size: 14px; font-weight: 700; color: #fff; }
.al-card-urole { font-family: var(--ff-lt); font-size: 12px; color: var(--text-dim); margin-top: 1px; }

/* ── Flash alerts ── */
.al-alert {
    display: flex; align-items: center; gap: 9px;
    padding: 11px 14px; border-radius: var(--r1);
    font-family: var(--ff-lt); font-size: 13px; margin-bottom: 16px;
    backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
}
.al-alert-ok { background: rgba(52,211,153,.10); color: #6ee7b7; border: 1px solid rgba(52,211,153,.25); }
.al-alert-er { background: rgba(248,113,113,.10); color: #f87171; border: 1px solid rgba(248,113,113,.25); }

/* ── Responsive ── */
@media(max-width:767px) {
    .al-body { padding: 12px !important; }
    .al-table-wrap { display: none; }
    .al-cards { display: flex; }
    .al-page-title { font-size: 20px !important; }
    .al-frow { flex-wrap: wrap; gap: 8px; }
    .al-fgrp { min-width: 100%; flex: 1 1 100%; }
    .al-filter { padding: 14px; }
    .al-pagination { flex-direction: column; align-items: stretch; gap: 8px; }
    .al-pag-info { text-align: center; }
    .al-plinks { justify-content: center; }
}
@media(max-width:1200px) { .al-body { padding: 14px 32px; } }
@media(max-width:1024px) { .al-body { padding: 14px 20px; } }
@media(max-width:480px)  {
    .al-page-title { font-size: 18px !important; gap: 6px; }
    .al-cnt-badge  { font-size: 12px; padding: 3px 10px; }
    .al-card       { padding: 12px; }
    .al-badge      { font-size: 12px; padding: 4px 10px; }
    .al-search-inp, .al-select { font-size: 14px; height: 42px; }
    .al-btn { height: 42px; font-size: 13px; }
}
</style>
@endpush


@section('content')

{{-- SVG icon sprite --}}
<svg xmlns="http://www.w3.org/2000/svg" style="display:none">
    <symbol id="ali-search" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></symbol>
    <symbol id="ali-ok"     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></symbol>
    <symbol id="ali-xc"     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></symbol>
    <symbol id="ali-close"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></symbol>
    <symbol id="ali-chevl"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></symbol>
    <symbol id="ali-chevr"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></symbol>
</svg>

<div class="al">
  <div class="al-body">

    {{-- ── Flash alerts ── --}}
    @if(session('success'))
        <div id="al-flash-ok" style="transition:opacity .5s ease">
            <div class="al-alert al-alert-ok">
                <svg width="15" height="15"><use href="#ali-ok"/></svg>
                {{ session('success') }}
            </div>
        </div>
    @endif
    @if(session('error'))
        <div id="al-flash-er" style="transition:opacity .5s ease">
            <div class="al-alert al-alert-er">
                <svg width="15" height="15"><use href="#ali-xc"/></svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    {{-- ── Page Header ── --}}
    <div class="al-page-header">
        <div>
            <div class="al-page-title">
                Activity Logs
                <span class="al-cnt-badge">{{ number_format($logs->total()) }} entries</span>
            </div>
            <div class="al-page-sub">Full audit trail of all file and folder actions across the system.</div>
        </div>
    </div>

    {{-- ── Filter card ── --}}
    <div class="al-filter">
        <form id="al-filter-form" method="GET" action="{{ route('admin.logs.index') }}">
            <div class="al-frow">

                <div class="al-fgrp">
                    <label class="al-flbl">Search</label>
                    <div class="al-search-wrap">
                        <svg class="al-search-ico" width="14" height="14"><use href="#ali-search"/></svg>
                        <input type="text" name="search" id="al-search-inp" class="al-search-inp"
                               placeholder="User name or description…"
                               value="{{ request('search') }}" autocomplete="off">
                    </div>
                </div>

                <div class="al-fgrp" style="max-width:220px;flex-shrink:0;">
                    <label class="al-flbl">Action Type</label>
                    <div class="al-sel-wrap">
                        <select name="action" id="al-action-sel" class="al-select">
                            <option value="">All Actions</option>
                            @foreach($actions as $act)
                                <option value="{{ $act }}" {{ request('action') === $act ? 'selected' : '' }}>
                                    {{ ucfirst(str_replace('_', ' ', $act)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @if(request('search') || request('action'))
                    <div style="align-self:flex-end;flex-shrink:0;">
                        <a href="{{ route('admin.logs.index') }}" class="al-btn al-btn-danger">
                            <svg><use href="#ali-close"/></svg>Clear
                        </a>
                    </div>
                @endif

            </div>
        </form>

        @if(request('search') || request('action'))
            <div class="al-pills">
                <span class="al-plbl">Filtering by:</span>
                @if(request('search'))
                    <span class="al-pill">"{{ request('search') }}"</span>
                @endif
                @if(request('action'))
                    <span class="al-pill">{{ ucfirst(str_replace('_', ' ', request('action'))) }}</span>
                @endif
            </div>
        @endif
    </div>

    @if($logs->isEmpty())

    {{-- ══ EMPTY STATE ══ --}}
    <div class="al-table-wrap" style="overflow:visible;max-height:none;">
        <div class="al-empty">
            <div class="al-empty-illus">
                <svg viewBox="0 0 190 170" fill="none" xmlns="http://www.w3.org/2000/svg" style="width:100%;height:100%">
                    <rect x="50" y="55" width="92" height="88" rx="8" fill="rgba(96,165,250,0.08)" stroke="rgba(96,165,250,0.22)" stroke-width="1.2"/>
                    <rect x="46" y="48" width="100" height="16" rx="6" fill="rgba(96,165,250,0.18)" stroke="rgba(96,165,250,0.40)" stroke-width="1.2"/>
                    <rect x="83" y="44" width="26" height="10" rx="5" fill="rgba(96,165,250,0.30)" stroke="rgba(96,165,250,0.50)" stroke-width="1.2"/>
                    <line x1="66" y1="82" x2="126" y2="82" stroke="rgba(255,255,255,0.15)" stroke-width="1.5" stroke-linecap="round"/>
                    <line x1="66" y1="95" x2="110" y2="95" stroke="rgba(255,255,255,0.10)" stroke-width="1.5" stroke-linecap="round"/>
                    <line x1="66" y1="108" x2="118" y2="108" stroke="rgba(255,255,255,0.10)" stroke-width="1.5" stroke-linecap="round"/>
                    <line x1="66" y1="121" x2="102" y2="121" stroke="rgba(255,255,255,0.08)" stroke-width="1.5" stroke-linecap="round"/>
                    <circle cx="42" cy="42" r="14" fill="rgba(96,165,250,0.10)" stroke="rgba(96,165,250,0.28)" stroke-width="1"/>
                    <line x1="38" y1="42" x2="46" y2="42" stroke="rgba(96,165,250,0.70)" stroke-width="1.8" stroke-linecap="round"/>
                    <line x1="42" y1="38" x2="42" y2="46" stroke="rgba(96,165,250,0.70)" stroke-width="1.8" stroke-linecap="round"/>
                    <rect x="144" y="40" width="16" height="16" rx="4" fill="rgba(167,139,250,0.22)" stroke="rgba(167,139,250,0.42)" stroke-width="1"/>
                    <circle cx="140" cy="148" r="4" fill="rgba(167,139,250,0.28)"/>
                    <circle cx="48"  cy="146" r="3" fill="rgba(96,165,250,0.25)"/>
                    <circle cx="158" cy="98"  r="5" fill="rgba(251,191,36,0.18)"/>
                </svg>
            </div>
            <div class="al-empty-title">No activity logs found</div>
            <div class="al-empty-sub">
                @if(request('search') || request('action'))
                    No activity matches your current filters. Try adjusting or clearing them.
                @else
                    No activity has been recorded yet. Actions will appear here as they happen.
                @endif
            </div>
        </div>
    </div>

    @else

    {{-- ══ DESKTOP TABLE ══ --}}
    <div class="al-table-wrap">
        <div class="al-card-hdr">
            <div class="al-card-hdr-ttl">
                <span class="al-hdr-dot"></span>
                Recent Activity
            </div>
            @if($logs->total() > 0)
                <span class="al-card-hdr-meta">
                    Showing {{ $logs->firstItem() }}–{{ $logs->lastItem() }} of {{ number_format($logs->total()) }}
                </span>
            @endif
        </div>

        <table class="al-tbl">
            <colgroup>
                <col class="col-action">
                <col class="col-desc">
                <col class="col-user">
                <col class="col-time">
            </colgroup>
            <thead>
                <tr>
                    <th>Action</th>
                    <th>Description</th>
                    <th>User</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                    @php
                        $act       = $log->action ?? 'default';
                        $bMap      = ['uploaded','downloaded','archived','restored','deleted','created_folder','deleted_folder'];
                        $bCls      = in_array($act, $bMap) ? 'b-'.$act : 'b-default';
                        $cName     = $log->causer_name ?? '—';
                        $parts     = explode(' ', trim($cName));
                        $initials  = strtoupper(substr($parts[0] ?? '?', 0, 1)) . strtoupper(substr($parts[1] ?? '', 0, 1));
                        $cType     = $log->causer_type ?? null;
                        $roleLabel = $cType ? ucfirst(class_basename($cType)) : null;
                    @endphp
                    <tr>
                        <td>
                            <span class="al-badge {{ $bCls }}">
                                <span class="al-bdot"></span>
                                {{ ucfirst(str_replace('_', ' ', $act)) }}
                            </span>
                        </td>
                        <td>
                            <div class="al-desc" title="{{ $log->description ?? '' }}">
                                {{ $log->description ?? '—' }}
                            </div>
                        </td>
                        <td>
                            <div class="al-causer">
                                <div class="al-cav">{{ $initials ?: '?' }}</div>
                                <div class="al-cinfo">
                                    <div class="al-cname">{{ $cName }}</div>
                                    @if($roleLabel)<div class="al-crole">{{ $roleLabel }}</div>@endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="al-tdate">{{ $log->created_at->format('M d, Y') }}</div>
                            <div class="al-trel">{{ $log->created_at->format('h:i A') }} · {{ $log->created_at->diffForHumans() }}</div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- ══ MOBILE CARDS ══ --}}
    <div class="al-cards" id="al-cards">
        @foreach($logs as $log)
            @php
                $act       = $log->action ?? 'default';
                $bMap      = ['uploaded','downloaded','archived','restored','deleted','created_folder','deleted_folder'];
                $bCls      = in_array($act, $bMap) ? 'b-'.$act : 'b-default';
                $cName     = $log->causer_name ?? '—';
                $parts     = explode(' ', trim($cName));
                $initials  = strtoupper(substr($parts[0] ?? '?', 0, 1)) . strtoupper(substr($parts[1] ?? '', 0, 1));
                $cType     = $log->causer_type ?? null;
                $roleLabel = $cType ? ucfirst(class_basename($cType)) : null;
            @endphp
            <div class="al-card">
                <div class="al-card-top">
                    <span class="al-badge {{ $bCls }}">
                        <span class="al-bdot"></span>
                        {{ ucfirst(str_replace('_', ' ', $act)) }}
                    </span>
                    <div class="al-card-time">
                        <div class="al-card-date">{{ $log->created_at->format('M d, Y') }} · {{ $log->created_at->format('h:i A') }}</div>
                        <div class="al-card-rel">{{ $log->created_at->diffForHumans() }}</div>
                    </div>
                </div>

                <div class="al-card-desc">{{ $log->description ?? '—' }}</div>

                <div class="al-card-meta">
                    <div class="al-card-user">
                        <div class="al-card-av">{{ $initials ?: '?' }}</div>
                        <div>
                            <div class="al-card-uname">{{ $cName }}</div>
                            @if($roleLabel)<div class="al-card-urole">{{ $roleLabel }}</div>@endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ── Pagination ── --}}
    @if($logs->hasPages())
        <div class="al-pagination">
            <div class="al-pag-info">
                Showing <strong>{{ $logs->firstItem() }}</strong>–<strong>{{ $logs->lastItem() }}</strong>
                of <strong>{{ number_format($logs->total()) }}</strong> results
                &nbsp;·&nbsp; Page <strong>{{ $logs->currentPage() }}</strong> of <strong>{{ $logs->lastPage() }}</strong>
            </div>
            <div class="al-plinks">
                @if($logs->onFirstPage())
                    <span class="al-pb off"><svg width="13" height="13"><use href="#ali-chevl"/></svg></span>
                @else
                    <a href="{{ $logs->previousPageUrl() }}" class="al-pb"><svg width="13" height="13"><use href="#ali-chevl"/></svg></a>
                @endif

                @if($logs->currentPage() > 3)
                    <a href="{{ $logs->url(1) }}" class="al-pb">1</a>
                    @if($logs->currentPage() > 4)<span class="al-pb off" style="border:none;min-width:20px;">…</span>@endif
                @endif

                @foreach($logs->getUrlRange(max(1, $logs->currentPage()-2), min($logs->lastPage(), $logs->currentPage()+2)) as $page => $url)
                    @if($page == $logs->currentPage())
                        <span class="al-pb active">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="al-pb">{{ $page }}</a>
                    @endif
                @endforeach

                @if($logs->currentPage() < $logs->lastPage() - 2)
                    @if($logs->currentPage() < $logs->lastPage() - 3)<span class="al-pb off" style="border:none;min-width:20px;">…</span>@endif
                    <a href="{{ $logs->url($logs->lastPage()) }}" class="al-pb">{{ $logs->lastPage() }}</a>
                @endif

                @if($logs->hasMorePages())
                    <a href="{{ $logs->nextPageUrl() }}" class="al-pb"><svg width="13" height="13"><use href="#ali-chevr"/></svg></a>
                @else
                    <span class="al-pb off"><svg width="13" height="13"><use href="#ali-chevr"/></svg></span>
                @endif
            </div>
        </div>
    @endif

    @endif

  </div>{{-- /al-body --}}
</div>{{-- /al --}}

@endsection


@push('scripts')
<script>
(function () {
    'use strict';

    const form   = document.getElementById('al-filter-form');
    const search = document.getElementById('al-search-inp');
    const select = document.getElementById('al-action-sel');
    if (!form) return;

    function doSubmit() { form.submit(); }

    /* Dropdown: submit instantly */
    if (select) select.addEventListener('change', doSubmit);

    /* Search: debounced 1200ms, or Enter to submit immediately */
    let timer;
    if (search) {
        search.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(doSubmit, 1200);
        });
        search.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') { e.preventDefault(); clearTimeout(timer); doSubmit(); }
        });
    }

    /* Auto-dismiss flash */
    ['al-flash-ok', 'al-flash-er'].forEach(function (id) {
        const el = document.getElementById(id);
        if (!el) return;
        setTimeout(() => {
            el.style.transition = 'opacity .6s ease';
            el.style.opacity = '0';
            setTimeout(() => el.style.display = 'none', 650);
        }, 2500);
    });

})();
</script>
@endpush