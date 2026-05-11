{{--
    resources/views/file-management/index.blade.php
    Extends layouts.app  →  components.sidebar + components.header + components.footer
    Works for both admin (prefix: admin.) and employee (prefix: employee.) guards
--}}

@extends('layouts.app')

@section('title', 'File Management')

@push('styles')
<style>
    /* ── Scoped to .fm-* so we don't fight app.blade.php globals ── */

    /* Token bridge — inherits the light theme from app.blade.php */
    .fm-root {
        --fm-card:        #ffffff;
        --fm-bg:          var(--bg, #f0f2f7);
        --fm-border:      var(--border, #e8ecf4);
        --fm-border-sub:  #f1f4fd;
        --fm-accent:      var(--navy, #2d3a8c);
        --fm-accent-lt:   var(--accent-blue, #60a5fa);
        --fm-accent-dim:  rgba(96,165,250,0.10);
        --fm-accent-ring: rgba(96,165,250,0.22);
        --fm-success:     var(--accent-green,  #34d399);
        --fm-success-dim: rgba(52,211,153,0.12);
        --fm-warning:     var(--accent-amber,  #fbbf24);
        --fm-warning-dim: rgba(251,191,36,0.12);
        --fm-danger:      #f87171;
        --fm-danger-dim:  rgba(248,113,113,0.12);
        --fm-text:        var(--text-primary,   #1e293b);
        --fm-sub:         var(--text-secondary, #64748b);
        --fm-muted:       #94a3b8;
        --fm-navy:        var(--navy-dark, #1e2a6e);
        --fm-r-sm:        8px;
        --fm-r-md:        12px;
        --fm-r-lg:        16px;
        --fm-shadow:      0 2px 12px rgba(30,42,110,0.07);
        --fm-shadow-md:   0 4px 24px rgba(30,42,110,0.12);
        --fm-t:           all 0.17s cubic-bezier(0.4,0,0.2,1);
    }

    /* ── Toolbar ─────────────────────────────────── */
    .fm-toolbar {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 20px;
    }

    .fm-breadcrumb {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: var(--fm-sub);
        flex: 1;
        min-width: 0;
        flex-wrap: wrap;
    }

    .fm-breadcrumb a {
        color: var(--fm-sub);
        text-decoration: none;
        transition: var(--fm-t);
    }

    .fm-breadcrumb a:hover { color: var(--fm-accent); }

    .fm-breadcrumb-sep { opacity: 0.4; }

    .fm-breadcrumb-current {
        color: var(--fm-text);
        font-weight: 600;
    }

    .fm-toolbar-right {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    /* ── Buttons ─────────────────────────────────── */
    .fm-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 15px;
        border-radius: var(--fm-r-sm);
        font-family: 'DM Sans', sans-serif;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        border: none;
        transition: var(--fm-t);
        text-decoration: none;
        white-space: nowrap;
        line-height: 1;
    }

    .fm-btn-primary {
        background: linear-gradient(135deg, var(--navy, #2d3a8c), #3b4fd9);
        color: #fff;
        box-shadow: 0 2px 8px rgba(45,58,140,0.25);
    }

    .fm-btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 16px rgba(45,58,140,0.35);
        color: #fff;
    }

    .fm-btn-outline {
        background: #fff;
        color: var(--fm-sub);
        border: 1px solid var(--fm-border);
    }

    .fm-btn-outline:hover {
        background: var(--fm-bg);
        color: var(--fm-text);
        border-color: #c8d0e0;
    }

    .fm-btn-ghost {
        background: transparent;
        color: var(--fm-sub);
        padding: 6px 8px;
        border-radius: var(--fm-r-sm);
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        transition: var(--fm-t);
        font-family: 'DM Sans', sans-serif;
    }

    .fm-btn-ghost:hover {
        background: var(--fm-bg);
        color: var(--fm-text);
    }

    .fm-btn-danger-ghost {
        background: transparent;
        color: var(--fm-sub);
        padding: 6px 8px;
        border-radius: var(--fm-r-sm);
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        transition: var(--fm-t);
        font-family: 'DM Sans', sans-serif;
    }

    .fm-btn-danger-ghost:hover {
        background: var(--fm-danger-dim);
        color: var(--fm-danger);
    }

    /* View toggle */
    .fm-view-toggle {
        display: flex;
        background: #fff;
        border: 1px solid var(--fm-border);
        border-radius: var(--fm-r-sm);
        overflow: hidden;
    }

    .fm-view-btn {
        padding: 7px 10px;
        background: none;
        border: none;
        color: var(--fm-muted);
        cursor: pointer;
        transition: var(--fm-t);
        display: flex;
        align-items: center;
    }

    .fm-view-btn.active,
    .fm-view-btn:hover {
        background: var(--fm-bg);
        color: var(--fm-navy);
    }

    /* ── Stats row ───────────────────────────────── */
    .fm-stats {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .fm-stat-chip {
        display: flex;
        align-items: center;
        gap: 7px;
        background: #fff;
        border: 1px solid var(--fm-border);
        border-radius: 100px;
        padding: 6px 14px;
        font-size: 12.5px;
        color: var(--fm-sub);
        box-shadow: var(--fm-shadow);
    }

    .fm-stat-chip strong {
        color: var(--fm-navy);
        font-family: 'Syne', sans-serif;
        font-weight: 700;
    }

    /* ── Section title ───────────────────────────── */
    .fm-section-title {
        font-family: 'Syne', sans-serif;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        color: var(--fm-muted);
        margin-bottom: 12px;
    }

    /* ── Folder grid ─────────────────────────────── */
    .fm-folder-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 10px;
        margin-bottom: 28px;
    }

    .fm-folder-card {
        background: #fff;
        border: 1px solid var(--fm-border);
        border-radius: var(--fm-r-lg);
        padding: 16px 14px 13px;
        cursor: pointer;
        transition: var(--fm-t);
        position: relative;
        display: flex;
        flex-direction: column;
        gap: 7px;
        box-shadow: var(--fm-shadow);
    }

    .fm-folder-card:hover {
        border-color: var(--fm-accent-lt);
        box-shadow: var(--fm-shadow-md), 0 0 0 3px var(--fm-accent-ring);
        transform: translateY(-2px);
    }

    .fm-folder-icon { font-size: 30px; line-height: 1; }

    .fm-folder-name {
        font-size: 13px;
        font-weight: 600;
        color: var(--fm-text);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .fm-folder-meta { font-size: 11px; color: var(--fm-muted); }

    .fm-folder-actions {
        position: absolute;
        top: 8px; right: 8px;
        display: flex;
        gap: 1px;
        opacity: 0;
        transition: var(--fm-t);
    }

    .fm-folder-card:hover .fm-folder-actions { opacity: 1; }

    /* ── File table (list view) ──────────────────── */
    .fm-table-wrap {
        background: #fff;
        border: 1px solid var(--fm-border);
        border-radius: var(--fm-r-lg);
        overflow: hidden;
        box-shadow: var(--fm-shadow);
    }

    .fm-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .fm-table thead tr {
        background: var(--fm-bg);
        border-bottom: 1px solid var(--fm-border);
    }

    .fm-table th {
        font-family: 'Syne', sans-serif;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.8px;
        text-transform: uppercase;
        color: var(--fm-muted);
        padding: 11px 14px;
        text-align: left;
        white-space: nowrap;
    }

    .fm-table th.sortable { cursor: pointer; user-select: none; }
    .fm-table th.sortable:hover { color: var(--fm-navy); }

    .fm-table tbody tr {
        border-bottom: 1px solid var(--fm-border-sub);
        transition: var(--fm-t);
        cursor: default;
    }

    .fm-table tbody tr:last-child { border-bottom: none; }
    .fm-table tbody tr:hover { background: #f8faff; }
    .fm-table tbody tr.fm-selected { background: var(--fm-accent-dim); }

    .fm-table td {
        padding: 11px 14px;
        color: var(--fm-sub);
        vertical-align: middle;
    }

    .fm-file-cell {
        display: flex;
        align-items: center;
        gap: 10px;
        color: var(--fm-text);
    }

    .fm-file-icon-box {
        width: 34px; height: 34px;
        border-radius: var(--fm-r-sm);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .fm-icon-pdf  { background: rgba(248,113,113,0.10); }
    .fm-icon-img  { background: rgba(52,211,153,0.10); }
    .fm-icon-doc  { background: rgba(96,165,250,0.10); }
    .fm-icon-xls  { background: rgba(52,211,153,0.10); }
    .fm-icon-zip  { background: rgba(251,191,36,0.10); }
    .fm-icon-misc { background: var(--fm-bg); }

    .fm-file-original { font-size: 11px; color: var(--fm-muted); margin-top: 1px; }

    /* ── File grid (card view) ───────────────────── */
    .fm-file-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
        gap: 10px;
    }

    .fm-file-card {
        background: #fff;
        border: 1px solid var(--fm-border);
        border-radius: var(--fm-r-lg);
        padding: 16px;
        cursor: default;
        transition: var(--fm-t);
        display: flex;
        flex-direction: column;
        gap: 10px;
        position: relative;
        box-shadow: var(--fm-shadow);
    }

    .fm-file-card:hover {
        border-color: #c8d0e0;
        box-shadow: var(--fm-shadow-md);
        transform: translateY(-1px);
    }

    .fm-file-card.fm-selected {
        border-color: var(--fm-accent-lt);
        background: var(--fm-accent-dim);
    }

    .fm-file-card-icon {
        width: 42px; height: 42px;
        border-radius: var(--fm-r-md);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .fm-file-card-name {
        font-size: 12.5px;
        font-weight: 600;
        color: var(--fm-text);
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fm-file-card-size { font-size: 11px; color: var(--fm-muted); }

    .fm-file-card-actions {
        position: absolute;
        top: 8px; right: 8px;
        display: flex;
        gap: 1px;
        opacity: 0;
        transition: var(--fm-t);
    }

    .fm-file-card:hover .fm-file-card-actions { opacity: 1; }

    /* ── Badges ──────────────────────────────────── */
    .fm-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 9px;
        border-radius: 100px;
        font-size: 11px;
        font-weight: 600;
    }

    .fm-badge-active   { background: var(--fm-success-dim); color: #059669; }
    .fm-badge-archived { background: var(--fm-warning-dim); color: #b45309; }

    /* ── Checkbox ────────────────────────────────── */
    .fm-check {
        width: 15px; height: 15px;
        border-radius: 4px;
        border: 1.5px solid #c8d0e0;
        background: #fff;
        cursor: pointer;
        appearance: none;
        -webkit-appearance: none;
        transition: var(--fm-t);
        flex-shrink: 0;
        vertical-align: middle;
    }

    .fm-check:checked {
        background: var(--fm-accent);
        border-color: var(--fm-accent);
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 10 8' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M1 4l3 3 5-6' stroke='white' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
        background-size: 10px;
        background-repeat: no-repeat;
        background-position: center;
    }

    /* ── Bulk bar ────────────────────────────────── */
    .fm-bulk-bar {
        display: none;
        position: fixed;
        bottom: 28px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--navy-dark, #1e2a6e);
        border-radius: 100px;
        padding: 8px 8px 8px 18px;
        align-items: center;
        gap: 8px;
        box-shadow: 0 8px 40px rgba(30,42,110,0.35);
        z-index: 500;
        animation: fmSlideUp 0.2s ease;
    }

    .fm-bulk-bar.visible { display: flex; }

    @keyframes fmSlideUp {
        from { opacity: 0; transform: translateX(-50%) translateY(10px); }
        to   { opacity: 1; transform: translateX(-50%) translateY(0); }
    }

    .fm-bulk-count {
        font-size: 13px;
        color: rgba(255,255,255,0.6);
        padding-right: 10px;
        border-right: 1px solid rgba(255,255,255,0.15);
    }

    .fm-bulk-count strong {
        color: var(--accent-blue, #60a5fa);
        font-family: 'Syne', sans-serif;
    }

    .fm-bulk-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 12px;
        border-radius: 100px;
        font-family: 'DM Sans', sans-serif;
        font-size: 12px;
        font-weight: 500;
        cursor: pointer;
        border: none;
        background: rgba(255,255,255,0.10);
        color: rgba(255,255,255,0.85);
        transition: var(--fm-t);
    }

    .fm-bulk-btn:hover { background: rgba(255,255,255,0.20); color: #fff; }

    .fm-bulk-btn-danger {
        background: rgba(248,113,113,0.20);
        color: #fca5a5;
    }

    .fm-bulk-btn-danger:hover { background: rgba(248,113,113,0.35); }

    .fm-bulk-close {
        padding: 6px 8px;
        border-radius: 100px;
        background: transparent;
        border: none;
        color: rgba(255,255,255,0.4);
        cursor: pointer;
        font-size: 13px;
        line-height: 1;
        transition: var(--fm-t);
    }

    .fm-bulk-close:hover { color: #fff; }

    /* ── Drop overlay ────────────────────────────── */
    .fm-drop-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(30,42,110,0.75);
        backdrop-filter: blur(4px);
        z-index: 600;
        align-items: center;
        justify-content: center;
        flex-direction: column;
    }

    .fm-drop-overlay.active { display: flex; }

    .fm-drop-box {
        border: 2px dashed #60a5fa;
        border-radius: var(--fm-r-lg);
        width: 440px;
        max-width: 90vw;
        height: 240px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        background: rgba(96,165,250,0.08);
        animation: fmPulse 1.5s ease-in-out infinite;
    }

    @keyframes fmPulse {
        0%, 100% { box-shadow: 0 0 30px rgba(96,165,250,0.2); }
        50%       { box-shadow: 0 0 60px rgba(96,165,250,0.35); }
    }

    .fm-drop-icon  { font-size: 44px; }
    .fm-drop-title { font-family: 'Syne', sans-serif; font-size: 17px; font-weight: 700; color: #60a5fa; }
    .fm-drop-sub   { font-size: 13px; color: rgba(255,255,255,0.55); }

    /* ── Modals ──────────────────────────────────── */
    .fm-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15,23,42,0.50);
        backdrop-filter: blur(2px);
        z-index: 700;
        align-items: center;
        justify-content: center;
    }

    .fm-backdrop.open { display: flex; }

    .fm-modal {
        background: #fff;
        border: 1px solid var(--fm-border);
        border-radius: var(--fm-r-lg);
        padding: 28px;
        width: 400px;
        max-width: 92vw;
        box-shadow: 0 20px 60px rgba(15,23,42,0.18);
        animation: fmModalIn 0.2s cubic-bezier(0.34,1.56,0.64,1);
    }

    @keyframes fmModalIn {
        from { opacity: 0; transform: scale(0.93) translateY(8px); }
        to   { opacity: 1; transform: scale(1)    translateY(0); }
    }

    .fm-modal-title {
        font-family: 'Syne', sans-serif;
        font-size: 17px;
        font-weight: 700;
        color: var(--fm-navy);
        margin-bottom: 20px;
    }

    .fm-form-group { margin-bottom: 16px; }

    .fm-label {
        display: block;
        font-size: 11px;
        font-weight: 600;
        color: var(--fm-sub);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 6px;
    }

    .fm-input {
        width: 100%;
        background: var(--fm-bg);
        border: 1px solid var(--fm-border);
        border-radius: var(--fm-r-sm);
        padding: 9px 12px;
        font-family: 'DM Sans', sans-serif;
        font-size: 13.5px;
        color: var(--fm-text);
        outline: none;
        transition: var(--fm-t);
    }

    .fm-input:focus {
        border-color: var(--fm-accent-lt);
        background: #fff;
        box-shadow: 0 0 0 3px var(--fm-accent-ring);
    }

    .fm-input::placeholder { color: var(--fm-muted); }

    .fm-modal-footer {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
        margin-top: 22px;
    }

    /* ── Empty state ─────────────────────────────── */
    .fm-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 72px 20px;
        text-align: center;
        gap: 12px;
        background: #fff;
        border: 1px solid var(--fm-border);
        border-radius: var(--fm-r-lg);
        box-shadow: var(--fm-shadow);
    }

    .fm-empty-icon  { font-size: 52px; opacity: 0.25; }
    .fm-empty-title { font-family: 'Syne', sans-serif; font-size: 17px; font-weight: 700; color: var(--fm-sub); }
    .fm-empty-sub   { font-size: 13px; color: var(--fm-muted); max-width: 280px; line-height: 1.6; }

    /* ── Alert flash ─────────────────────────────── */
    .fm-alert {
        display: flex;
        align-items: center;
        gap: 9px;
        padding: 11px 14px;
        border-radius: var(--fm-r-sm);
        font-size: 13px;
        margin-bottom: 18px;
    }

    .fm-alert-success { background: var(--fm-success-dim); color: #059669; border: 1px solid rgba(52,211,153,0.25); }
    .fm-alert-error   { background: var(--fm-danger-dim);  color: #dc2626; border: 1px solid rgba(248,113,113,0.25); }

    /* ── Upload progress ─────────────────────────── */
    .fm-upload-item { display: flex; flex-direction: column; gap: 6px; }
    .fm-upload-item-row { display: flex; justify-content: space-between; font-size: 12.5px; gap: 8px; }
    .fm-upload-name { color: var(--fm-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 270px; }
    .fm-progress-wrap { height: 4px; background: var(--fm-bg); border-radius: 4px; overflow: hidden; }
    .fm-progress-bar  { height: 100%; border-radius: 4px; transition: width 0.2s ease; background: linear-gradient(90deg, var(--navy, #2d3a8c), #60a5fa); }

    /* ── Pagination ──────────────────────────────── */
    .fm-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 18px;
        font-size: 12px;
        color: var(--fm-sub);
    }

    .hidden { display: none !important; }

    @media (max-width: 600px) {
        .fm-folder-grid { grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); }
        .fm-file-grid   { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); }
        .fm-toolbar-right { width: 100%; }
    }
</style>
@endpush


@section('content')
@php
    /* Detect guard from sidebar/header context — same pattern used in header.blade.php */
    $isAdmin  = auth('admin')->check();
    $prefix   = $isAdmin ? 'admin' : 'employee';
    $routePfx = $prefix . '.';
@endphp

<div class="fm-root">

    {{-- ── FLASH MESSAGES ─────────────────────────── --}}
    @if(session('success'))
        <div class="fm-alert fm-alert-success">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="fm-alert fm-alert-error">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <line x1="15" y1="9" x2="9" y2="15"/>
                <line x1="9" y1="9" x2="15" y2="15"/>
            </svg>
            {{ session('error') }}
        </div>
    @endif

    {{-- ── TOOLBAR ──────────────────────────────────── --}}
    <div class="fm-toolbar">

        {{-- Breadcrumb --}}
        <nav class="fm-breadcrumb">
            <a href="{{ route($routePfx . 'files.index') }}">Files</a>
            @foreach($breadcrumbs ?? [] as $crumb)
                <span class="fm-breadcrumb-sep">›</span>
                @if(!$loop->last)
                    <a href="{{ route($routePfx . 'files.index', ['folder' => $crumb->id]) }}">{{ $crumb->name }}</a>
                @else
                    <span class="fm-breadcrumb-current">{{ $crumb->name }}</span>
                @endif
            @endforeach
            @if(empty($breadcrumbs))
                <span class="fm-breadcrumb-sep">›</span>
                <span class="fm-breadcrumb-current">All Files</span>
            @endif
        </nav>

        {{-- Right controls --}}
        <div class="fm-toolbar-right">

            {{-- Search --}}
            <div style="position:relative;">
                <svg style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#94a3b8;pointer-events:none;"
                     width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/>
                </svg>
                <input id="fm-search" type="text" placeholder="Search files…"
                       style="padding:8px 12px 8px 32px;border:1px solid var(--fm-border);border-radius:var(--fm-r-sm);font-family:'DM Sans',sans-serif;font-size:13px;color:var(--fm-text);background:#fff;outline:none;width:200px;transition:var(--fm-t);"
                       onfocus="this.style.borderColor='#60a5fa';this.style.boxShadow='0 0 0 3px rgba(96,165,250,0.18)'"
                       onblur="this.style.borderColor='';this.style.boxShadow=''">
            </div>

            {{-- View toggle --}}
            <div class="fm-view-toggle">
                <button class="fm-view-btn active" id="fm-btn-list" onclick="fmSetView('list')" title="List view">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <line x1="8"  y1="6"  x2="21" y2="6" />
                        <line x1="8"  y1="12" x2="21" y2="12"/>
                        <line x1="8"  y1="18" x2="21" y2="18"/>
                        <line x1="3"  y1="6"  x2="3.01" y2="6"/>
                        <line x1="3"  y1="12" x2="3.01" y2="12"/>
                        <line x1="3"  y1="18" x2="3.01" y2="18"/>
                    </svg>
                </button>
                <button class="fm-view-btn" id="fm-btn-grid" onclick="fmSetView('grid')" title="Grid view">
                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3"  y="3"  width="7" height="7"/>
                        <rect x="14" y="3"  width="7" height="7"/>
                        <rect x="3"  y="14" width="7" height="7"/>
                        <rect x="14" y="14" width="7" height="7"/>
                    </svg>
                </button>
            </div>

            {{-- New Folder --}}
            <button class="fm-btn fm-btn-outline" onclick="fmOpen('fm-modal-folder')">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
                    <line x1="12" y1="11" x2="12" y2="17"/>
                    <line x1="9"  y1="14" x2="15" y2="14"/>
                </svg>
                New Folder
            </button>

            {{-- Upload --}}
            <button class="fm-btn fm-btn-primary" onclick="document.getElementById('fm-file-input').click()">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <polyline points="16 16 12 12 8 16"/>
                    <line x1="12" y1="12" x2="12" y2="21"/>
                    <path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/>
                </svg>
                Upload Files
            </button>
            <input type="file" id="fm-file-input" multiple class="hidden"
                   onchange="fmHandleUpload(this.files)">
        </div>
    </div>

    {{-- ── STATS ────────────────────────────────────── --}}
    <div class="fm-stats">
        <div class="fm-stat-chip">
            <svg width="13" height="13" fill="none" stroke="#94a3b8" stroke-width="2" viewBox="0 0 24 24">
                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                <polyline points="14 2 14 8 20 8"/>
            </svg>
            <strong>{{ $totalFilesCount ?? 0 }}</strong> files
        </div>
        <div class="fm-stat-chip">
            <svg width="13" height="13" fill="none" stroke="#94a3b8" stroke-width="2" viewBox="0 0 24 24">
                <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>
            </svg>
            <strong>{{ $foldersCount ?? 0 }}</strong> folders
        </div>
        <div class="fm-stat-chip">
            <svg width="13" height="13" fill="none" stroke="#94a3b8" stroke-width="2" viewBox="0 0 24 24">
                <polyline points="21 8 21 21 3 21 3 8"/>
                <rect x="1" y="3" width="22" height="5"/>
                <line x1="10" y1="12" x2="14" y2="12"/>
            </svg>
            <strong>{{ $archivedCount ?? 0 }}</strong> archived
        </div>
        @if(isset($storageUsedFormatted))
            <div class="fm-stat-chip">
                <svg width="13" height="13" fill="none" stroke="#94a3b8" stroke-width="2" viewBox="0 0 24 24">
                    <ellipse cx="12" cy="5" rx="9" ry="3"/>
                    <path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/>
                    <path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/>
                </svg>
                <strong>{{ $storageUsedFormatted }}</strong>
                @if(isset($storageQuotaFormatted)) / {{ $storageQuotaFormatted }} @endif
            </div>
        @endif
    </div>

    {{-- ── FOLDERS ──────────────────────────────────── --}}
    @if(isset($folders) && $folders->count() > 0)
        <div class="fm-section-title">Folders</div>
        <div class="fm-folder-grid">
            @foreach($folders as $folder)
                <div class="fm-folder-card" ondblclick="fmNavigate({{ $folder->id }})">
                    <div class="fm-folder-actions">
                        <button class="fm-btn-ghost"
                                onclick="event.stopPropagation(); fmRenameFolder({{ $folder->id }}, '{{ addslashes($folder->name) }}')"
                                title="Rename">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </button>
                        <button class="fm-btn-danger-ghost"
                                onclick="event.stopPropagation(); fmDeleteFolder({{ $folder->id }}, '{{ addslashes($folder->name) }}')"
                                title="Delete folder">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                            </svg>
                        </button>
                    </div>
                    <div class="fm-folder-icon">📁</div>
                    <div class="fm-folder-name" title="{{ $folder->name }}">{{ $folder->name }}</div>
                    <div class="fm-folder-meta">
                        {{ $folder->files_count ?? 0 }} files · {{ $folder->created_at->diffForHumans() }}
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- ── FILES — LIST VIEW ───────────────────────── --}}
    <div id="fm-view-list">
        @if(isset($files) && $files->count() > 0)
            <div class="fm-section-title">
                Files
                <span style="font-weight:400;text-transform:none;letter-spacing:0;font-size:11px;color:var(--fm-muted);margin-left:6px;">
                    — click row to select &nbsp;·&nbsp; Ctrl+A to select all
                </span>
            </div>

            <div class="fm-table-wrap">
                <table class="fm-table" id="fm-files-table">
                    <thead>
                        <tr>
                            <th style="width:38px; padding-left:16px;">
                                <input type="checkbox" class="fm-check" id="fm-select-all"
                                       onchange="fmSelectAll(this)">
                            </th>
                            <th class="sortable" onclick="fmSort('name')">
                                Name
                                <span id="fm-sort-name" style="opacity:0.3;margin-left:3px;font-size:9px;">↑</span>
                            </th>
                            <th class="sortable" onclick="fmSort('size')">
                                Size
                                <span id="fm-sort-size" style="opacity:0.3;margin-left:3px;font-size:9px;">↑</span>
                            </th>
                            <th>Type</th>
                            <th class="sortable" onclick="fmSort('date')">
                                Modified
                                <span id="fm-sort-date" style="opacity:0.3;margin-left:3px;font-size:9px;">↑</span>
                            </th>
                            <th>Status</th>
                            <th style="width:108px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($files as $file)
                            <tr data-id="{{ $file->id }}" onclick="fmToggleRow(this)">
                                <td style="padding-left:16px;" onclick="event.stopPropagation()">
                                    <input type="checkbox" class="fm-check fm-file-cb"
                                           value="{{ $file->id }}" onchange="fmUpdateBulk()">
                                </td>
                                <td>
                                    <div class="fm-file-cell">
                                        <div class="fm-file-icon-box fm-icon-{{ fmIconClass($file->mime_type ?? '') }}">
                                            {{ fmIconEmoji($file->mime_type ?? '') }}
                                        </div>
                                        <div>
                                            <div style="font-weight:500;color:var(--fm-text);">{{ $file->name }}</div>
                                            <div class="fm-file-original">{{ $file->original_name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ fmFormatSize($file->size) }}</td>
                                <td style="font-size:11.5px;max-width:130px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    {{ $file->mime_type ?? '—' }}
                                </td>
                                <td>{{ $file->updated_at->format('M d, Y') }}</td>
                                <td>
                                    @if($file->is_archived)
                                        <span class="fm-badge fm-badge-archived">Archived</span>
                                    @else
                                        <span class="fm-badge fm-badge-active">Active</span>
                                    @endif
                                </td>
                                <td onclick="event.stopPropagation()">
                                    <div style="display:flex;gap:2px;justify-content:flex-end;padding-right:6px;">

                                        {{-- Download --}}
                                        <a href="{{ route($routePfx . 'files.download', $file->id) }}"
                                           title="Download"
                                           style="display:inline-flex;align-items:center;padding:5px 7px;border-radius:var(--fm-r-sm);color:var(--fm-sub);text-decoration:none;transition:var(--fm-t);"
                                           onmouseover="this.style.background='var(--fm-bg)';this.style.color='var(--fm-navy)'"
                                           onmouseout="this.style.background='transparent';this.style.color='var(--fm-sub)'">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                                <polyline points="7 10 12 15 17 10"/>
                                                <line x1="12" y1="15" x2="12" y2="3"/>
                                            </svg>
                                        </a>

                                        {{-- Archive / Restore --}}
                                        @if(!$file->is_archived)
                                            <button title="Archive" onclick="fmArchive({{ $file->id }})"
                                                    style="display:inline-flex;align-items:center;padding:5px 7px;border-radius:var(--fm-r-sm);border:none;cursor:pointer;background:transparent;color:var(--fm-sub);transition:var(--fm-t);"
                                                    onmouseover="this.style.background='var(--fm-bg)';this.style.color='var(--fm-navy)'"
                                                    onmouseout="this.style.background='transparent';this.style.color='var(--fm-sub)'">
                                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <polyline points="21 8 21 21 3 21 3 8"/>
                                                    <rect x="1" y="3" width="22" height="5"/>
                                                    <line x1="10" y1="12" x2="14" y2="12"/>
                                                </svg>
                                            </button>
                                        @else
                                            <button title="Restore" onclick="fmRestore({{ $file->id }})"
                                                    style="display:inline-flex;align-items:center;padding:5px 7px;border-radius:var(--fm-r-sm);border:none;cursor:pointer;background:transparent;color:var(--fm-sub);transition:var(--fm-t);"
                                                    onmouseover="this.style.background='rgba(52,211,153,0.1)';this.style.color='#059669'"
                                                    onmouseout="this.style.background='transparent';this.style.color='var(--fm-sub)'">
                                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <polyline points="1 4 1 10 7 10"/>
                                                    <path d="M3.51 15a9 9 0 1 0 .49-3.5"/>
                                                </svg>
                                            </button>
                                        @endif

                                        {{-- Delete --}}
                                        <button title="Delete"
                                                onclick="fmDeleteFile({{ $file->id }}, '{{ addslashes($file->name) }}')"
                                                style="display:inline-flex;align-items:center;padding:5px 7px;border-radius:var(--fm-r-sm);border:none;cursor:pointer;background:transparent;color:var(--fm-sub);transition:var(--fm-t);"
                                                onmouseover="this.style.background='var(--fm-danger-dim)';this.style.color='var(--fm-danger)'"
                                                onmouseout="this.style.background='transparent';this.style.color='var(--fm-sub)'">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <polyline points="3 6 5 6 21 6"/>
                                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($files instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="fm-pagination">
                    <span>
                        Showing {{ $files->firstItem() }}–{{ $files->lastItem() }}
                        of {{ $files->total() }} files
                    </span>
                    {{ $files->links() }}
                </div>
            @endif

        @else
            <div class="fm-empty">
                <div class="fm-empty-icon">📂</div>
                <div class="fm-empty-title">No files here yet</div>
                <div class="fm-empty-sub">Upload files using the button above, or drag and drop anywhere on the page.</div>
                <button class="fm-btn fm-btn-primary" style="margin-top:4px;"
                        onclick="document.getElementById('fm-file-input').click()">
                    Upload your first file
                </button>
            </div>
        @endif
    </div>

    {{-- ── FILES — GRID VIEW ───────────────────────── --}}
    <div id="fm-view-grid" class="hidden">
        @if(isset($files) && $files->count() > 0)
            <div class="fm-section-title">Files</div>
            <div class="fm-file-grid">
                @foreach($files as $file)
                    <div class="fm-file-card" data-id="{{ $file->id }}">
                        <div class="fm-file-card-actions">
                            <a href="{{ route($routePfx . 'files.download', $file->id) }}"
                               onclick="event.stopPropagation()" title="Download"
                               style="display:inline-flex;align-items:center;padding:5px 6px;border-radius:var(--fm-r-sm);color:var(--fm-sub);text-decoration:none;background:transparent;transition:var(--fm-t);"
                               onmouseover="this.style.background='var(--fm-bg)'"
                               onmouseout="this.style.background='transparent'">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                    <polyline points="7 10 12 15 17 10"/>
                                    <line x1="12" y1="15" x2="12" y2="3"/>
                                </svg>
                            </a>
                            <button title="Delete"
                                    onclick="event.stopPropagation(); fmDeleteFile({{ $file->id }}, '{{ addslashes($file->name) }}')"
                                    style="display:inline-flex;align-items:center;padding:5px 6px;border-radius:var(--fm-r-sm);border:none;cursor:pointer;background:transparent;color:var(--fm-sub);transition:var(--fm-t);"
                                    onmouseover="this.style.background='var(--fm-danger-dim)';this.style.color='var(--fm-danger)'"
                                    onmouseout="this.style.background='transparent';this.style.color='var(--fm-sub)'">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <polyline points="3 6 5 6 21 6"/>
                                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                </svg>
                            </button>
                        </div>
                        <div class="fm-file-card-icon fm-icon-{{ fmIconClass($file->mime_type ?? '') }}">
                            {{ fmIconEmoji($file->mime_type ?? '') }}
                        </div>
                        <div>
                            <div class="fm-file-card-name" title="{{ $file->name }}">{{ $file->name }}</div>
                            <div class="fm-file-card-size">{{ fmFormatSize($file->size) }}</div>
                        </div>
                        @if($file->is_archived)
                            <span class="fm-badge fm-badge-archived" style="align-self:flex-start;">Archived</span>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>

</div>{{-- /fm-root --}}

{{-- ══════════════════════════════════════════════
     BULK ACTION BAR  (fixed, outside fm-root)
     ══════════════════════════════════════════════ --}}
<div class="fm-bulk-bar" id="fm-bulk-bar">
    <span class="fm-bulk-count"><strong id="fm-sel-count">0</strong> selected</span>
    <button class="fm-bulk-btn" onclick="fmBulkDownload()">
        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
            <polyline points="7 10 12 15 17 10"/>
        </svg>
        Download
    </button>
    <button class="fm-bulk-btn" onclick="fmBulkArchive()">
        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <polyline points="21 8 21 21 3 21 3 8"/>
            <rect x="1" y="3" width="22" height="5"/>
        </svg>
        Archive
    </button>
    <button class="fm-bulk-btn fm-bulk-btn-danger" onclick="fmBulkDelete()">
        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <polyline points="3 6 5 6 21 6"/>
            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
        </svg>
        Delete
    </button>
    <button class="fm-bulk-close" onclick="fmClearSel()">✕</button>
</div>

{{-- ══════════════════════════════════════════════
     DRAG-DROP OVERLAY
     ══════════════════════════════════════════════ --}}
<div class="fm-drop-overlay" id="fm-drop-overlay">
    <div class="fm-drop-box">
        <div class="fm-drop-icon">☁️</div>
        <div class="fm-drop-title">Drop files to upload</div>
        <div class="fm-drop-sub">Release to begin uploading</div>
    </div>
</div>

{{-- ══════════════════════════════════════════════
     MODAL — Create Folder
     Route: {prefix}.files.folder.create  (POST)
     ══════════════════════════════════════════════ --}}
<div class="fm-backdrop" id="fm-modal-folder">
    <div class="fm-modal">
        <div class="fm-modal-title">New Folder</div>
        <form method="POST" action="{{ route($routePfx . 'files.folder.create') }}">
            @csrf
            <input type="hidden" name="parent_id" value="{{ request()->query('folder') }}">
            <div class="fm-form-group">
                <label class="fm-label">Folder name</label>
                <input type="text" name="name" class="fm-input"
                       placeholder="e.g. Project Documents" autofocus required maxlength="255">
            </div>
            <div class="fm-modal-footer">
                <button type="button" class="fm-btn fm-btn-outline" onclick="fmClose('fm-modal-folder')">Cancel</button>
                <button type="submit" class="fm-btn fm-btn-primary">Create Folder</button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════════════════════════════
     MODAL — Rename Folder
     Route: {prefix}.files.folder.destroy  (DELETE, reused as PUT)
     ══════════════════════════════════════════════ --}}
<div class="fm-backdrop" id="fm-modal-rename">
    <div class="fm-modal">
        <div class="fm-modal-title">Rename Folder</div>
        <form method="POST" id="fm-rename-form">
            @csrf
            @method('PUT')
            <div class="fm-form-group">
                <label class="fm-label">New name</label>
                <input type="text" name="name" id="fm-rename-input"
                       class="fm-input" required maxlength="255">
            </div>
            <div class="fm-modal-footer">
                <button type="button" class="fm-btn fm-btn-outline" onclick="fmClose('fm-modal-rename')">Cancel</button>
                <button type="submit" class="fm-btn fm-btn-primary">Rename</button>
            </div>
        </form>
    </div>
</div>

{{-- ══════════════════════════════════════════════
     MODAL — Confirm Delete
     (shared for files and folders)
     ══════════════════════════════════════════════ --}}
<div class="fm-backdrop" id="fm-modal-delete">
    <div class="fm-modal">
        <div style="display:flex;align-items:flex-start;gap:14px;margin-bottom:20px;">
            <div style="width:40px;height:40px;border-radius:var(--fm-r-sm);background:var(--fm-danger-dim);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="18" height="18" fill="none" stroke="#f87171" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                </svg>
            </div>
            <div>
                <div class="fm-modal-title" style="margin-bottom:5px;">Confirm Delete</div>
                <p id="fm-delete-text" style="font-size:13.5px;color:var(--fm-sub);line-height:1.6;"></p>
            </div>
        </div>
        <div class="fm-modal-footer">
            <button type="button" class="fm-btn fm-btn-outline" onclick="fmClose('fm-modal-delete')">Cancel</button>
            <form id="fm-delete-form" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit"
                        style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:var(--fm-r-sm);font-family:'DM Sans',sans-serif;font-size:13px;font-weight:600;cursor:pointer;border:none;background:#ef4444;color:#fff;transition:var(--fm-t);"
                        onmouseover="this.style.background='#dc2626'"
                        onmouseout="this.style.background='#ef4444'">
                    Delete permanently
                </button>
            </form>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════
     MODAL — Upload Progress
     ══════════════════════════════════════════════ --}}
<div class="fm-backdrop" id="fm-modal-upload">
    <div class="fm-modal" style="width:380px;">
        <div class="fm-modal-title">Uploading…</div>
        <div id="fm-upload-list" style="display:flex;flex-direction:column;gap:12px;max-height:280px;overflow-y:auto;"></div>
    </div>
</div>

@endsection


@push('scripts')
<script>
(function () {
    'use strict';

    /* ── Route map bridged from PHP ──────────────── */
    const R = {
        index:       @json(route($routePfx . 'files.index')),
        upload:      @json(route($routePfx . 'files.upload')),
        filesBase:   @json(url($prefix . '/files')),
        foldersBase: @json(url($prefix . '/files/folder')),
        csrf:        @json(csrf_token()),
    };

    /* ── View toggle (persisted to localStorage) ─ */
    window.fmSetView = function (v) {
        const list    = document.getElementById('fm-view-list');
        const grid    = document.getElementById('fm-view-grid');
        const btnList = document.getElementById('fm-btn-list');
        const btnGrid = document.getElementById('fm-btn-grid');
        if (v === 'grid') {
            list.classList.add('hidden');    grid.classList.remove('hidden');
            btnGrid.classList.add('active'); btnList.classList.remove('active');
        } else {
            grid.classList.add('hidden');    list.classList.remove('hidden');
            btnList.classList.add('active'); btnGrid.classList.remove('active');
        }
        try { localStorage.setItem('fm_view', v); } catch (_) {}
    };
    try { const s = localStorage.getItem('fm_view'); if (s) fmSetView(s); } catch (_) {}

    /* ── Modal helpers ───────────────────────────── */
    window.fmOpen  = id => document.getElementById(id).classList.add('open');
    window.fmClose = id => document.getElementById(id).classList.remove('open');

    // Close on backdrop click
    document.querySelectorAll('.fm-backdrop').forEach(el =>
        el.addEventListener('click', e => { if (e.target === el) el.classList.remove('open'); })
    );

    /* ── Folder navigation ───────────────────────── */
    window.fmNavigate = folderId =>
        window.location.href = R.index + '?folder=' + folderId;

    /* ── Rename folder modal ─────────────────────── */
    window.fmRenameFolder = function (id, name) {
        document.getElementById('fm-rename-input').value = name;
        document.getElementById('fm-rename-form').action = R.foldersBase + '/' + id;
        fmOpen('fm-modal-rename');
    };

    /* ── Delete confirmation ─────────────────────── */
    window.fmDeleteFile = function (id, name) {
        document.getElementById('fm-delete-text').textContent =
            `Delete "${name}"? This action cannot be undone.`;
        document.getElementById('fm-delete-form').action = R.filesBase + '/' + id;
        fmOpen('fm-modal-delete');
    };

    window.fmDeleteFolder = function (id, name) {
        document.getElementById('fm-delete-text').textContent =
            `Delete folder "${name}" and all its contents? This cannot be undone.`;
        document.getElementById('fm-delete-form').action = R.foldersBase + '/' + id;
        fmOpen('fm-modal-delete');
    };

    /* ── Archive / Restore (POST form submit) ────── */
    function fmPostTo(url, extra) {
        const f = document.createElement('form');
        f.method = 'POST'; f.action = url;
        let h = `<input name="_token" value="${R.csrf}">`;
        if (extra) Object.entries(extra).forEach(([k, v]) => h += `<input name="${k}" value="${v}">`);
        f.innerHTML = h; document.body.appendChild(f); f.submit();
    }

    // Archive/restore use the admin/employee archived routes
    window.fmArchive = id => fmPostTo(R.filesBase + '/' + id + '/archive');
    window.fmRestore = id => fmPostTo(R.filesBase + '/' + id + '/restore');

    /* ── Row selection ───────────────────────────── */
    window.fmToggleRow = function (row) {
        const cb = row.querySelector('.fm-file-cb');
        if (!cb) return;
        cb.checked = !cb.checked;
        row.classList.toggle('fm-selected', cb.checked);
        fmUpdateBulk();
    };

    window.fmSelectAll = function (el) {
        document.querySelectorAll('.fm-file-cb').forEach(cb => {
            cb.checked = el.checked;
            cb.closest('tr').classList.toggle('fm-selected', el.checked);
        });
        fmUpdateBulk();
    };

    window.fmUpdateBulk = function () {
        const n = document.querySelectorAll('.fm-file-cb:checked').length;
        document.getElementById('fm-sel-count').textContent = n;
        document.getElementById('fm-bulk-bar').classList.toggle('visible', n > 0);
    };

    window.fmClearSel = function () {
        document.querySelectorAll('.fm-file-cb').forEach(cb => { cb.checked = false; });
        document.querySelectorAll('.fm-selected').forEach(r => r.classList.remove('fm-selected'));
        const sa = document.getElementById('fm-select-all');
        if (sa) sa.checked = false;
        fmUpdateBulk();
    };

    function fmGetIds() {
        return [...document.querySelectorAll('.fm-file-cb:checked')].map(cb => cb.value);
    }

    function fmPostIds(url, ids) {
        const f = document.createElement('form');
        f.method = 'POST'; f.action = url;
        let h = `<input name="_token" value="${R.csrf}">`;
        ids.forEach(id => h += `<input name="ids[]" value="${id}">`);
        f.innerHTML = h; document.body.appendChild(f); f.submit();
    }

    window.fmBulkArchive = function () {
        const ids = fmGetIds();
        if (!ids.length) return;
        if (confirm(`Archive ${ids.length} file(s)?`)) fmPostIds(R.filesBase + '/bulk-archive', ids);
    };

    window.fmBulkDelete = function () {
        const ids = fmGetIds();
        if (!ids.length) return;
        if (confirm(`Permanently delete ${ids.length} file(s)?`)) fmPostIds(R.filesBase + '/bulk-destroy', ids);
    };

    window.fmBulkDownload = function () {
        const ids = fmGetIds();
        if (!ids.length) return;
        window.location.href = R.filesBase + '/bulk-download?ids=' + ids.join(',');
    };

    /* ── Client-side search filter ───────────────── */
    document.getElementById('fm-search').addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#fm-files-table tbody tr').forEach(row => {
            const name = row.querySelector('.fm-file-cell')?.textContent.toLowerCase() ?? '';
            row.style.display = name.includes(q) ? '' : 'none';
        });
        document.querySelectorAll('#fm-view-grid .fm-file-card').forEach(card => {
            const name = card.querySelector('.fm-file-card-name')?.textContent.toLowerCase() ?? '';
            card.style.display = name.includes(q) ? '' : 'none';
        });
    });

    /* ── Drag-and-drop upload ────────────────────── */
    const overlay = document.getElementById('fm-drop-overlay');
    let dragN = 0;

    document.addEventListener('dragenter', e => {
        if (e.dataTransfer.types.includes('Files')) { dragN++; overlay.classList.add('active'); }
    });
    document.addEventListener('dragleave', () => {
        if (--dragN <= 0) { dragN = 0; overlay.classList.remove('active'); }
    });
    document.addEventListener('dragover', e => e.preventDefault());
    document.addEventListener('drop', e => {
        e.preventDefault(); dragN = 0; overlay.classList.remove('active');
        if (e.dataTransfer.files.length) fmHandleUpload(e.dataTransfer.files);
    });

    /* ── XHR file upload with per-file progress ──── */
    window.fmHandleUpload = function (files) {
        if (!files.length) return;
        fmOpen('fm-modal-upload');
        const list = document.getElementById('fm-upload-list');
        list.innerHTML = '';
        let done = 0;

        Array.from(files).forEach(file => {
            const item = document.createElement('div');
            item.className = 'fm-upload-item';
            item.innerHTML = `
                <div class="fm-upload-item-row">
                    <span class="fm-upload-name">${file.name}</span>
                    <span class="fm-pct" style="color:#2d3a8c;flex-shrink:0;font-size:12px;font-family:'Syne',sans-serif;font-weight:700;">0%</span>
                </div>
                <div class="fm-progress-wrap">
                    <div class="fm-progress-bar" style="width:0%"></div>
                </div>`;
            list.appendChild(item);

            const fd = new FormData();
            fd.append('_token', R.csrf);
            fd.append('file', file);
            const fid = new URLSearchParams(window.location.search).get('folder');
            if (fid) fd.append('folder_id', fid);

            const xhr = new XMLHttpRequest();
            xhr.upload.addEventListener('progress', e => {
                if (!e.lengthComputable) return;
                const pct = Math.round(e.loaded / e.total * 100);
                item.querySelector('.fm-progress-bar').style.width = pct + '%';
                item.querySelector('.fm-pct').textContent = pct + '%';
            });
            xhr.addEventListener('load', () => {
                const ok = xhr.status === 200 || xhr.status === 201;
                item.querySelector('.fm-progress-bar').style.background = ok ? '#34d399' : '#f87171';
                item.querySelector('.fm-pct').textContent  = ok ? '✓' : '✗';
                item.querySelector('.fm-pct').style.color  = ok ? '#059669' : '#ef4444';
                if (++done === files.length)
                    setTimeout(() => { fmClose('fm-modal-upload'); location.reload(); }, 900);
            });
            xhr.open('POST', R.upload);
            xhr.send(fd);
        });
    };

    /* ── Keyboard shortcuts ──────────────────────── */
    document.addEventListener('keydown', e => {
        // Esc: close modals & clear selection
        if (e.key === 'Escape') {
            document.querySelectorAll('.fm-backdrop.open').forEach(m => m.classList.remove('open'));
            fmClearSel();
        }
        // Ctrl/Cmd+A: select all visible file rows
        if ((e.ctrlKey || e.metaKey) && e.key === 'a') {
            const cbs = document.querySelectorAll('.fm-file-cb');
            if (!cbs.length) return;
            e.preventDefault();
            cbs.forEach(cb => { cb.checked = true; cb.closest('tr')?.classList.add('fm-selected'); });
            const sa = document.getElementById('fm-select-all');
            if (sa) sa.checked = true;
            fmUpdateBulk();
        }
    });

})();
</script>
@endpush


{{--
╔═══════════════════════════════════════════════════════════════════╗
║  PHP HELPER FUNCTIONS  — add to app/helpers.php and register     ║
║  in composer.json under "autoload" → "files"                     ║
╠═══════════════════════════════════════════════════════════════════╣
║                                                                   ║
║  function fmIconClass(?string $mime): string {                    ║
║      if (!$mime) return 'misc';                                   ║
║      if (str_contains($mime, 'pdf'))    return 'pdf';             ║
║      if (str_contains($mime, 'image'))  return 'img';             ║
║      if (str_contains($mime, 'word') || str_contains($mime, 'document')) return 'doc'; ║
║      if (str_contains($mime, 'sheet') || str_contains($mime, 'excel'))   return 'xls'; ║
║      if (str_contains($mime, 'zip')  || str_contains($mime, 'compress')) return 'zip'; ║
║      return 'misc';                                               ║
║  }                                                                ║
║                                                                   ║
║  function fmIconEmoji(?string $mime): string {                    ║
║      if (!$mime) return '📄';                                     ║
║      if (str_contains($mime, 'pdf'))    return '📕';              ║
║      if (str_contains($mime, 'image'))  return '🖼️';               ║
║      if (str_contains($mime, 'word') || str_contains($mime, 'document')) return '📝'; ║
║      if (str_contains($mime, 'sheet') || str_contains($mime, 'excel'))   return '📊'; ║
║      if (str_contains($mime, 'zip')  || str_contains($mime, 'compress')) return '🗜️'; ║
║      if (str_contains($mime, 'video')) return '🎥';               ║
║      if (str_contains($mime, 'audio')) return '🎵';               ║
║      return '📄';                                                 ║
║  }                                                                ║
║                                                                   ║
║  function fmFormatSize(int $bytes): string {                      ║
║      if ($bytes < 1024)       return $bytes . ' B';               ║
║      if ($bytes < 1048576)    return round($bytes/1024, 1) . ' KB'; ║
║      if ($bytes < 1073741824) return round($bytes/1048576, 1) . ' MB'; ║
║      return round($bytes/1073741824, 2) . ' GB';                  ║
║  }                                                                ║
║                                                                   ║
╠═══════════════════════════════════════════════════════════════════╣
║  EXPECTED CONTROLLER VARIABLES                                    ║
║  ─────────────────────────────                                    ║
║  $files                → paginated File collection                ║
║  $folders              → Folder collection (current level)        ║
║  $breadcrumbs          → Folder[] path trail (optional)           ║
║  $totalFilesCount      → int                                      ║
║  $foldersCount         → int                                      ║
║  $archivedCount        → int                                      ║
║  $storageUsedFormatted → string  e.g. "1.2 GB" (optional)         ║
║  $storageQuotaFormatted→ string  e.g. "10 GB"  (optional)         ║
║                                                                   ║
║  ROUTES MATCHED FROM web.php                                      ║
║  ────────────────────────────                                     ║
║  {p}.files.index            GET  /{prefix}/files                  ║
║  {p}.files.upload           POST /{prefix}/files/upload           ║
║  {p}.files.download         GET  /{prefix}/files/{id}/download    ║
║  {p}.files.folder.create    POST /{prefix}/files/folder           ║
║  {p}.files.folder.destroy   DEL  /{prefix}/files/folder/{id}      ║
║  {p}.files.destroy          DEL  /{prefix}/files/{id}             ║
╚═══════════════════════════════════════════════════════════════════╝
--}}