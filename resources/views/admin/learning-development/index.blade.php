{{--
  Admin: Learning & Development Page
  Route: admin.learning-development.index
  Extends: layouts.app
--}}

@extends('layouts.app')

@section('title', 'Learning & Development')

@section('content')

@php
    use Illuminate\Support\Facades\Auth;
    $adminUser = Auth::guard('admin')->user();
@endphp

<style>
/* ══════════════════════════════════════════════
   PAGE BACKGROUND
══════════════════════════════════════════════ */
main.app-content {
    padding: 0 !important;
    margin-top: 0 !important;
    padding-top: var(--header-h, 64px) !important;
}
.ld-page-bg {
    position: fixed;
    inset: 0;
    z-index: 0;
    background: url("{{ asset('images/bg.jpg') }}") center / cover no-repeat;
    pointer-events: none;
}
.ld-page-bg::before {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(4,12,40,0.93) 0%, rgba(7,20,60,0.91) 50%, rgba(10,28,80,0.89) 100%);
}
.ld-glow-1 {
    position: absolute;
    width: 700px; height: 700px; border-radius: 50%;
    background: radial-gradient(circle, rgba(245,197,24,0.09) 0%, transparent 68%);
    top: -100px; right: -100px;
    animation: ldDrift1 16s ease-in-out infinite alternate;
}
.ld-glow-2 {
    position: absolute;
    width: 500px; height: 500px; border-radius: 50%;
    background: radial-gradient(circle, rgba(99,140,220,0.08) 0%, transparent 65%);
    bottom: -80px; left: -80px;
    animation: ldDrift2 20s ease-in-out infinite alternate;
}
@keyframes ldDrift1 { from{transform:translate(0,0)} to{transform:translate(-30px,25px)} }
@keyframes ldDrift2 { from{transform:translate(0,0)} to{transform:translate(25px,-20px)} }

/* ══════════════════════════════════════════════
   LAYOUT
══════════════════════════════════════════════ */
.ld-wrap {
    position: relative;
    z-index: 1;
    min-height: calc(100vh - var(--header-h, 64px));
    display: flex;
    flex-direction: column;
    font-family: 'Source Sans 3', sans-serif;
}
.ld-content {
    flex: 1;
    padding: 32px 40px 40px;
    max-width: 1600px;
    width: 100%;
    margin: 0 auto;
}

/* ══════════════════════════════════════════════
   PAGE HEADER
══════════════════════════════════════════════ */
.ld-page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 28px;
    flex-wrap: wrap;
}
.ld-page-eyebrow {
    font-size: 10px;
    font-weight: 700;
    color: #f5c518;
    text-transform: uppercase;
    letter-spacing: 0.18em;
    margin-bottom: 6px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.ld-page-eyebrow::before {
    content: '';
    display: inline-block;
    width: 20px; height: 2px;
    background: #f5c518;
    border-radius: 2px;
}
.ld-page-title {
    font-family: 'Libre Baskerville', serif;
    font-size: 26px;
    font-weight: 700;
    color: #fff;
    line-height: 1.2;
    letter-spacing: -0.01em;
}
.ld-page-subtitle {
    font-size: 13.5px;
    color: rgba(255,255,255,0.50);
    margin-top: 5px;
}
.ld-header-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

/* ══════════════════════════════════════════════
   GLASS CARD BASE
══════════════════════════════════════════════ */
.glass-card {
    background: rgba(255,255,255,0.07);
    backdrop-filter: blur(20px) saturate(150%);
    -webkit-backdrop-filter: blur(20px) saturate(150%);
    border: 1px solid rgba(255,255,255,0.13);
    border-radius: 14px;
    box-shadow: 0 4px 24px rgba(0,0,0,0.25), inset 0 1px 0 rgba(255,255,255,0.08);
}

/* ══════════════════════════════════════════════
   STATS STRIP
══════════════════════════════════════════════ */
.ld-stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}
.ld-stat-card {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 12px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
    transition: background 0.2s, border-color 0.2s;
}
.ld-stat-card:hover { background: rgba(255,255,255,0.09); border-color: rgba(245,197,24,0.20); }
.ld-stat-icon {
    width: 42px; height: 42px;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.ld-stat-icon.gold  { background: rgba(245,197,24,0.15); color: #f5c518; border: 1px solid rgba(245,197,24,0.25); }
.ld-stat-icon.blue  { background: rgba(99,179,237,0.15); color: #63b3ed; border: 1px solid rgba(99,179,237,0.25); }
.ld-stat-icon.green { background: rgba(72,199,142,0.15); color: #48c78e; border: 1px solid rgba(72,199,142,0.25); }
.ld-stat-icon.pink  { background: rgba(237,100,166,0.15); color: #ed64a6; border: 1px solid rgba(237,100,166,0.25); }
.ld-stat-value {
    font-size: 24px; font-weight: 700;
    color: #fff; line-height: 1; margin-bottom: 3px;
}
.ld-stat-label {
    font-size: 11.5px; color: rgba(255,255,255,0.50);
    text-transform: uppercase; letter-spacing: 0.08em;
}

/* ══════════════════════════════════════════════
   FILTERS BAR
══════════════════════════════════════════════ */
.ld-filters {
    padding: 18px 20px;
    margin-bottom: 20px;
    display: flex;
    align-items: flex-end;
    gap: 12px;
    flex-wrap: wrap;
}
.ld-filter-group {
    display: flex; flex-direction: column; gap: 5px;
    flex: 1; min-width: 140px;
}
.ld-filter-group.grow-2 { flex: 2; }
.ld-filter-label {
    font-size: 10px; font-weight: 700;
    color: rgba(255,255,255,0.45);
    text-transform: uppercase; letter-spacing: 0.12em;
}
.ld-input, .ld-select {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.13);
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 13px;
    color: rgba(255,255,255,0.88);
    font-family: 'Source Sans 3', sans-serif;
    transition: border-color 0.18s, background 0.18s;
    outline: none; width: 100%;
}
.ld-input::placeholder { color: rgba(255,255,255,0.30); }
.ld-input:focus, .ld-select:focus {
    border-color: rgba(245,197,24,0.50);
    background: rgba(255,255,255,0.09);
}
.ld-select option { background: #0d2461; color: #fff; }
.ld-filter-actions { display: flex; gap: 8px; align-items: flex-end; }

/* ══════════════════════════════════════════════
   BUTTONS
══════════════════════════════════════════════ */
.btn-ld {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 8px 16px; border-radius: 9px;
    font-size: 13px; font-weight: 600;
    font-family: 'Source Sans 3', sans-serif;
    cursor: pointer; text-decoration: none;
    transition: all 0.18s; border: none;
    white-space: nowrap; line-height: 1.4;
}
.btn-ld .material-icons { font-size: 16px; }
.btn-primary {
    background: linear-gradient(135deg, #f5c518, #d4a017);
    color: #0d2461;
    box-shadow: 0 2px 12px rgba(245,197,24,0.30);
}
.btn-primary:hover { opacity: 0.90; transform: translateY(-1px); box-shadow: 0 4px 16px rgba(245,197,24,0.40); }
.btn-secondary {
    background: rgba(255,255,255,0.08);
    color: rgba(255,255,255,0.80);
    border: 1px solid rgba(255,255,255,0.14);
}
.btn-secondary:hover { background: rgba(255,255,255,0.13); color: #fff; }
.btn-success {
    background: linear-gradient(135deg, #22c55e, #16a34a);
    color: #fff;
    box-shadow: 0 2px 10px rgba(34,197,94,0.25);
}
.btn-success:hover { opacity: 0.90; transform: translateY(-1px); }
.btn-danger {
    background: rgba(239,68,68,0.15);
    color: #f87171;
    border: 1px solid rgba(239,68,68,0.25);
}
.btn-danger:hover { background: rgba(239,68,68,0.25); color: #fca5a5; }
.btn-icon {
    width: 32px; height: 32px;
    padding: 0; border-radius: 7px;
    display: inline-flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.btn-icon .material-icons { font-size: 15px; }
.btn-edit {
    background: rgba(99,179,237,0.12);
    color: #63b3ed;
    border: 1px solid rgba(99,179,237,0.22);
    cursor: pointer;
}
.btn-edit:hover { background: rgba(99,179,237,0.22); color: #90cdf4; }
.btn-del {
    background: rgba(239,68,68,0.10);
    color: #f87171;
    border: 1px solid rgba(239,68,68,0.20);
    cursor: pointer;
}
.btn-del:hover { background: rgba(239,68,68,0.20); color: #fca5a5; }

/* ══════════════════════════════════════════════
   TABLE
══════════════════════════════════════════════ */
.ld-table-wrap { overflow-x: auto; border-radius: 14px; }
.ld-table-card { padding: 0; overflow: hidden; }
.ld-table-head {
    display: flex; align-items: center;
    justify-content: space-between;
    padding: 16px 22px 14px;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    gap: 12px;
}
.ld-table-head-title {
    font-size: 13px; font-weight: 600;
    color: rgba(255,255,255,0.80);
    display: flex; align-items: center; gap: 8px;
}
.ld-table-count {
    font-size: 11px; padding: 2px 9px; border-radius: 20px;
    background: rgba(245,197,24,0.12); color: #f5c518;
    border: 1px solid rgba(245,197,24,0.20); font-weight: 700;
}
table.ld-table {
    width: 100%; border-collapse: collapse; font-size: 12.5px;
}
.ld-table thead tr { background: rgba(13,36,97,0.50); }
.ld-table thead th {
    padding: 10px 14px; text-align: left;
    font-size: 9.5px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 0.13em;
    color: rgba(255,255,255,0.45); white-space: nowrap;
    border-bottom: 1px solid rgba(255,255,255,0.07);
}
.ld-table tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.05);
    transition: background 0.15s;
}
.ld-table tbody tr:last-child { border-bottom: none; }
.ld-table tbody tr:hover { background: rgba(255,255,255,0.04); }
.ld-table tbody td {
    padding: 11px 14px;
    color: rgba(255,255,255,0.78);
    vertical-align: middle;
}
.ld-table tbody td.td-name { font-weight: 600; color: rgba(255,255,255,0.92); }
.ld-table tbody td.td-title { max-width: 320px; line-height: 1.45; }
.ld-table tbody td.td-sponsor { color: rgba(255,255,255,0.55); font-size: 12px; }

.ld-type-badge {
    display: inline-flex; align-items: center;
    padding: 2px 9px; border-radius: 20px;
    font-size: 10.5px; font-weight: 700;
    letter-spacing: 0.05em; white-space: nowrap;
}
.ld-type-badge.Managerial  { background: rgba(245,197,24,0.13); color: #f5c518; border: 1px solid rgba(245,197,24,0.22); }
.ld-type-badge.Supervisory { background: rgba(99,179,237,0.13); color: #63b3ed; border: 1px solid rgba(99,179,237,0.22); }
.ld-type-badge.Technical   { background: rgba(72,199,142,0.13); color: #48c78e; border: 1px solid rgba(72,199,142,0.22); }
.ld-type-badge.Foundation  { background: rgba(237,100,166,0.13); color: #ed64a6; border: 1px solid rgba(237,100,166,0.22); }
.ld-type-badge.none        { background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.35); border: 1px solid rgba(255,255,255,0.10); }

.ld-actions { display: flex; gap: 6px; align-items: center; }

/* ══════════════════════════════════════════════
   CHECKBOX + BULK-ACTION BAR
══════════════════════════════════════════════ */
.ld-table thead th.th-check,
.ld-table tbody td.td-check {
    width: 36px; padding: 10px 0 10px 14px; text-align: center;
}
.ld-cb { width: 15px; height: 15px; accent-color: #f5c518; cursor: pointer; vertical-align: middle; }
.ld-table tbody tr.ld-selected { background: rgba(245,197,24,0.07) !important; }

.ld-bulk-bar {
    display: none; align-items: center; gap: 10px; flex-wrap: wrap;
    padding: 10px 22px;
    background: rgba(245,197,24,0.07);
    border-bottom: 1px solid rgba(245,197,24,0.18);
}
.ld-bulk-bar.visible { display: flex; }
.ld-bulk-count { font-size: 12.5px; font-weight: 700; color: #f5c518; white-space: nowrap; }
.ld-bulk-del-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 6px 14px; border-radius: 7px;
    border: 1px solid rgba(239,68,68,0.35);
    background: rgba(239,68,68,0.12); color: #f87171;
    font-size: 12px; font-weight: 600; cursor: pointer; transition: all .15s;
    font-family: 'Source Sans 3', sans-serif;
}
.ld-bulk-del-btn .material-icons { font-size: 15px; }
.ld-bulk-del-btn:hover { background: rgba(239,68,68,0.22); color: #fca5a5; border-color: rgba(239,68,68,0.55); }
.ld-bulk-cancel-btn {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 6px 12px; border-radius: 7px;
    border: 1px solid rgba(255,255,255,0.13);
    background: rgba(255,255,255,0.06); color: rgba(255,255,255,0.55);
    font-size: 12px; font-weight: 600; cursor: pointer; transition: all .15s;
    font-family: 'Source Sans 3', sans-serif;
}
.ld-bulk-cancel-btn:hover { background: rgba(255,255,255,0.12); color: #fff; }

/* ══════════════════════════════════════════════
   PAGINATION — Profile-blade style
══════════════════════════════════════════════ */
.ld-pagination {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 16px 22px;
    border-top: 1px solid rgba(255,255,255,0.07);
    flex-wrap: wrap;
}

/* Back / Next nav buttons */
.ld-pg-nav {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 14px;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.16);
    background: rgba(255,255,255,0.07);
    color: rgba(255,255,255,0.70);
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.15s, border-color 0.15s, color 0.15s, transform 0.15s;
    line-height: 1;
    user-select: none;
}
.ld-pg-nav svg { display: block; flex-shrink: 0; }
.ld-pg-nav:hover {
    background: rgba(245,197,24,0.15);
    border-color: rgba(245,197,24,0.35);
    color: #f5c518;
    transform: translateY(-1px);
}
.ld-pg-nav.disabled {
    opacity: 0.30;
    cursor: not-allowed;
    pointer-events: none;
}

/* Numbered pill buttons */
.ld-pg-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 32px;
    padding: 0 8px;
    border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.12);
    background: rgba(255,255,255,0.05);
    color: rgba(255,255,255,0.55);
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
    transition: background 0.15s, border-color 0.15s, color 0.15s;
    line-height: 1;
    user-select: none;
}
.ld-pg-num:hover {
    background: rgba(255,255,255,0.10);
    border-color: rgba(255,255,255,0.22);
    color: #fff;
}
.ld-pg-num.active {
    background: #f5c518;
    border-color: #f5c518;
    color: #0d2461;
    font-weight: 700;
    cursor: default;
    pointer-events: none;
}

/* Ellipsis */
.ld-pg-dots {
    display: inline-flex;
    align-items: flex-end;
    justify-content: center;
    min-width: 24px;
    height: 32px;
    padding-bottom: 5px;
    color: rgba(255,255,255,0.25);
    font-size: 13px;
    letter-spacing: 1.5px;
    user-select: none;
}

/* "1–15 of 41" info */
.ld-pg-info {
    font-size: 11.5px;
    color: rgba(255,255,255,0.35);
    white-space: nowrap;
    margin-left: 6px;
    font-style: italic;
}

/* ══════════════════════════════════════════════
   EMPTY STATE
══════════════════════════════════════════════ */
.ld-empty { text-align: center; padding: 60px 20px; }
.ld-empty-icon {
    width: 64px; height: 64px; margin: 0 auto 16px;
    background: rgba(255,255,255,0.06); border-radius: 16px;
    display: flex; align-items: center; justify-content: center;
    color: rgba(255,255,255,0.25); font-size: 28px;
}
.ld-empty-title { font-size: 16px; font-weight: 600; color: rgba(255,255,255,0.60); margin-bottom: 6px; }
.ld-empty-sub   { font-size: 13px; color: rgba(255,255,255,0.35); }

/* ══════════════════════════════════════════════
   ADD / EDIT MODAL
══════════════════════════════════════════════ */
.ld-modal-backdrop {
    position: fixed; inset: 0; z-index: 9000;
    background: rgba(0,0,0,0.70); backdrop-filter: blur(4px);
    display: flex; align-items: center; justify-content: center;
    padding: 20px; opacity: 0; pointer-events: none;
    transition: opacity 0.2s;
}
.ld-modal-backdrop.active { opacity: 1; pointer-events: all; }
.ld-modal-panel {
    background: rgba(10,16,40,0.90);
    backdrop-filter: blur(28px) saturate(1.5);
    border: 1px solid rgba(255,255,255,0.14);
    border-radius: 18px;
    box-shadow: 0 24px 64px rgba(0,0,0,0.55), inset 0 1px 0 rgba(255,255,255,0.08);
    width: 100%; max-width: 640px; max-height: 90vh; overflow-y: auto;
    transform: translateY(-12px) scale(0.97);
    transition: transform 0.22s cubic-bezier(0.34,1.3,0.64,1);
    color: rgba(255,255,255,0.90);
}
.ld-modal-backdrop.active .ld-modal-panel { transform: translateY(0) scale(1); }
.ld-modal-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 20px 24px 16px; border-bottom: 1px solid rgba(255,255,255,0.09); gap: 12px;
}
.ld-modal-title {
    font-size: 16px; font-weight: 700; color: #fff;
    display: flex; align-items: center; gap: 10px;
}
.ld-modal-title .material-icons { color: #f5c518; font-size: 20px; }
.ld-modal-close {
    width: 30px; height: 30px; border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.12); background: transparent;
    color: rgba(255,255,255,0.45); cursor: pointer;
    display: flex; align-items: center; justify-content: center; transition: all 0.15s;
}
.ld-modal-close:hover { background: rgba(255,255,255,0.10); color: #fff; }
.ld-modal-body { padding: 22px 24px; }
.ld-modal-footer {
    padding: 14px 24px 20px; border-top: 1px solid rgba(255,255,255,0.08);
    display: flex; justify-content: flex-end; gap: 10px;
}

/* Form fields inside modal */
.ld-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 18px; }
.ld-form-grid .span-2 { grid-column: 1 / -1; }
.ld-form-group { display: flex; flex-direction: column; gap: 5px; }
.ld-form-label {
    font-size: 10.5px; font-weight: 700;
    color: rgba(255,255,255,0.45);
    text-transform: uppercase; letter-spacing: 0.11em;
}
.ld-form-label span.req { color: #f5c518; margin-left: 2px; }
.ld-form-input, .ld-form-select, .ld-form-textarea {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.13);
    border-radius: 9px; padding: 9px 13px;
    font-size: 13.5px; color: rgba(255,255,255,0.88);
    font-family: 'Source Sans 3', sans-serif;
    transition: border-color 0.18s, background 0.18s;
    outline: none; width: 100%;
}
.ld-form-input:focus, .ld-form-select:focus, .ld-form-textarea:focus {
    border-color: rgba(245,197,24,0.45); background: rgba(255,255,255,0.09);
}
.ld-form-input::placeholder, .ld-form-textarea::placeholder { color: rgba(255,255,255,0.28); }
.ld-form-select option { background: #0d2461; color: #fff; }
.ld-form-textarea { resize: vertical; min-height: 72px; }
.ld-form-input[readonly] { background: rgba(255,255,255,0.03); color: rgba(255,255,255,0.50); cursor: not-allowed; }

/* ══════════════════════════════════════════════
   EXPORT MODAL
══════════════════════════════════════════════ */
#ld-export-modal {
    position: fixed; inset: 0; z-index: 9100;
    background: rgba(0,0,0,0.70); backdrop-filter: blur(4px);
    display: flex; align-items: center; justify-content: center; padding: 20px;
    opacity: 0; pointer-events: none; transition: opacity 0.2s;
}
#ld-export-modal.active { opacity: 1; pointer-events: all; }
.ld-export-panel {
    background: rgba(10,16,40,0.95);
    backdrop-filter: blur(28px) saturate(1.5);
    border: 1px solid rgba(255,255,255,0.14);
    border-radius: 16px;
    box-shadow: 0 24px 64px rgba(0,0,0,0.55);
    width: 100%; max-width: 460px;
    transform: translateY(-10px) scale(0.97);
    transition: transform 0.22s cubic-bezier(0.34,1.3,0.64,1);
    color: rgba(255,255,255,0.90);
}
#ld-export-modal.active .ld-export-panel { transform: translateY(0) scale(1); }
.ld-export-head {
    display: flex; align-items: center; justify-content: space-between;
    padding: 18px 22px 14px; border-bottom: 1px solid rgba(255,255,255,0.09);
}
.ld-export-title {
    font-size: 15px; font-weight: 700; color: #fff;
    display: flex; align-items: center; gap: 9px;
}
.ld-export-title .material-icons { color: #f5c518; font-size: 19px; }
.ld-export-close {
    width: 28px; height: 28px; border-radius: 7px;
    border: 1px solid rgba(255,255,255,0.12); background: transparent;
    color: rgba(255,255,255,0.45); cursor: pointer;
    display: flex; align-items: center; justify-content: center; transition: all .15s;
}
.ld-export-close:hover { background: rgba(255,255,255,0.10); color: #fff; }
.ld-export-body { padding: 20px 22px; display: flex; flex-direction: column; gap: 16px; }
.ld-export-fg { display: flex; flex-direction: column; gap: 5px; }
.ld-export-label {
    font-size: 10px; font-weight: 700; letter-spacing: 0.6px;
    text-transform: uppercase; color: rgba(255,255,255,0.45);
}
.ld-export-select, .ld-export-input {
    width: 100%; padding: 9px 32px 9px 12px; border-radius: 8px;
    border: 1px solid rgba(255,255,255,0.13);
    background: rgba(255,255,255,0.06) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='rgba(255,255,255,0.4)' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E") no-repeat right 10px center;
    color: rgba(255,255,255,0.88); font-size: 13px; outline: none;
    appearance: none; -webkit-appearance: none;
    font-family: 'Source Sans 3', sans-serif;
    transition: border-color .15s, background .15s;
}
.ld-export-input { background: rgba(255,255,255,0.06); padding-right: 12px; }
.ld-export-select option { background: #0d2461; color: #fff; }
.ld-export-select:focus, .ld-export-input:focus {
    border-color: rgba(245,197,24,0.50); background-color: rgba(255,255,255,0.09);
}
.ld-export-foot {
    padding: 12px 22px 18px; border-top: 1px solid rgba(255,255,255,0.08);
    display: flex; justify-content: flex-end; gap: 9px;
}
.ld-export-btn-go {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 8px 18px; border-radius: 8px; border: none;
    background: linear-gradient(135deg, #f5c518, #d4a017);
    color: #0d2461; font-size: 13px; font-weight: 700;
    cursor: pointer; transition: all .15s;
    font-family: 'Source Sans 3', sans-serif; text-decoration: none;
}
.ld-export-btn-go:hover { opacity: 0.88; transform: translateY(-1px); }

/* ══════════════════════════════════════════════
   ALERT (flash)
══════════════════════════════════════════════ */
.ld-flash {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 18px; border-radius: 10px;
    font-size: 13.5px; margin-bottom: 20px; font-weight: 500;
}
.ld-flash.success { background: rgba(34,197,94,0.12); border: 1px solid rgba(34,197,94,0.25); color: #4ade80; }
.ld-flash.error   { background: rgba(239,68,68,0.12);  border: 1px solid rgba(239,68,68,0.25);  color: #f87171; }
.ld-flash .material-icons { font-size: 18px; }

/* ══════════════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════════════ */
@media (max-width: 1024px) {
    .ld-content { padding: 24px 24px 32px; }
    .ld-stats { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 768px) {
    .ld-content { padding: 16px 16px 28px; }
    .ld-stats { grid-template-columns: repeat(2, 1fr); gap: 10px; }
    .ld-page-header { flex-direction: column; align-items: flex-start; }
    .ld-form-grid { grid-template-columns: 1fr; }
    .ld-form-grid .span-2 { grid-column: 1; }
}
@media (max-width: 640px) {
    .ld-pagination { justify-content: center; }
}
@media (max-width: 480px) {
    .ld-stats { grid-template-columns: 1fr; }
}

</style>

{{-- ── Page Background ── --}}
<div class="ld-page-bg">
    <div class="ld-glow-1"></div>
    <div class="ld-glow-2"></div>
</div>

<div class="ld-wrap">
<div class="ld-content">

    {{-- ── Flash Messages ── --}}
    @if(session('success'))
        <div class="ld-flash success">
            <span class="material-icons">check_circle</span>
            {{ session('success') }}
        </div>
    @endif
    @if(session('error') || $errors->any())
        <div class="ld-flash error">
            <span class="material-icons">error</span>
            {{ session('error') ?? $errors->first() }}
        </div>
    @endif

    {{-- ── Page Header ── --}}
    <div class="ld-page-header">
        <div class="ld-page-title-group">
            <div class="ld-page-eyebrow">Human Resource</div>
            <div class="ld-page-title">Learning &amp; Development</div>
            <div class="ld-page-subtitle">All employee training and seminar records across PSA Davao del Sur</div>
        </div>
        <div class="ld-header-actions">
            <button type="button" class="btn-ld btn-secondary" onclick="ldOpenExportModal()">
                <span class="material-icons">download</span>
                Export Excel
            </button>
            <button type="button" class="btn-ld btn-primary" onclick="ldOpenAddModal()">
                <span class="material-icons">add</span>
                Add Record
            </button>
        </div>
    </div>

    {{-- ── Stats Strip ── --}}
    @php
        $totalRecords = \App\Models\LearningDevelopment::count();
        $totalHours   = \App\Models\LearningDevelopment::sum('number_of_hours');
        $totalPeople  = \App\Models\LearningDevelopment::distinct('user_id')->count('user_id');
        $thisYear     = \App\Models\LearningDevelopment::whereYear('date_from', date('Y'))->count();
    @endphp
    <div class="ld-stats">
        <div class="ld-stat-card">
            <div class="ld-stat-icon gold"><span class="material-icons" style="font-size:20px">school</span></div>
            <div>
                <div class="ld-stat-value">{{ number_format($totalRecords) }}</div>
                <div class="ld-stat-label">Total Records</div>
            </div>
        </div>
        <div class="ld-stat-card">
            <div class="ld-stat-icon blue"><span class="material-icons" style="font-size:20px">schedule</span></div>
            <div>
                <div class="ld-stat-value">{{ number_format($totalHours) }}</div>
                <div class="ld-stat-label">Total Hours</div>
            </div>
        </div>
        <div class="ld-stat-card">
            <div class="ld-stat-icon green"><span class="material-icons" style="font-size:20px">people</span></div>
            <div>
                <div class="ld-stat-value">{{ number_format($totalPeople) }}</div>
                <div class="ld-stat-label">Employees</div>
            </div>
        </div>
        <div class="ld-stat-card">
            <div class="ld-stat-icon pink"><span class="material-icons" style="font-size:20px">event</span></div>
            <div>
                <div class="ld-stat-value">{{ number_format($thisYear) }}</div>
                <div class="ld-stat-label">This Year</div>
            </div>
        </div>
    </div>

    {{-- ── Filters ── --}}
    <div class="glass-card ld-filters">
        <form method="GET" action="{{ route('admin.learning-development.index') }}" id="ld-filter-form" style="display:contents">
            <div class="ld-filter-group grow-2">
                <label class="ld-filter-label">Search</label>
                <input type="text" name="search" id="ld-search-input" class="ld-input"
                       placeholder="Title, sponsor…" value="{{ $search }}">
            </div>
            <div class="ld-filter-group">
                <label class="ld-filter-label">Employee</label>
                @php $adminEmails = $admins->pluck('email')->toArray(); @endphp
                <select name="user_id" class="ld-select" onchange="document.getElementById('ld-filter-form').submit()">
                    <option value="">All Employees</option>
                    @foreach($employees as $emp)
                        @if(!in_array($emp->email, $adminEmails))
                            <option value="employee_{{ $emp->id }}" {{ $filterUser == 'employee_'.$emp->id ? 'selected' : '' }}>
                                {{ $emp->full_name }}
                            </option>
                        @endif
                    @endforeach
                    @foreach($admins as $adm)
                        <option value="admin_{{ $adm->id }}" {{ $filterUser == 'admin_'.$adm->id ? 'selected' : '' }}>
                            {{ $adm->full_name }} (Admin)
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="ld-filter-group">
                <label class="ld-filter-label">Date From</label>
                <input type="date" name="date_from" class="ld-input" value="{{ $dateFrom }}"
                       onchange="document.getElementById('ld-filter-form').submit()">
            </div>
            <div class="ld-filter-group">
                <label class="ld-filter-label">Date To</label>
                <input type="date" name="date_to" class="ld-input" value="{{ $dateTo }}"
                       onchange="document.getElementById('ld-filter-form').submit()">
            </div>
            <div class="ld-filter-actions">
                <a href="{{ route('admin.learning-development.index') }}" class="btn-ld btn-secondary">
                    <span class="material-icons" style="font-size:15px;">filter_alt_off</span>
                    Clear Filters
                </a>
            </div>
        </form>
    </div>

    <script>
    (function () {
        var searchInput = document.getElementById('ld-search-input');
        var filterForm  = document.getElementById('ld-filter-form');
        var debounceTimer;
        if (searchInput && filterForm) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () { filterForm.submit(); }, 450);
            });
        }
    }());
    </script>

    {{-- ── Table ── --}}
    <div class="glass-card ld-table-card">
        <div class="ld-table-head">
            <div class="ld-table-head-title">
                <span class="material-icons" style="font-size:17px;color:#f5c518">list_alt</span>
                Records
                <span class="ld-table-count">{{ $records->total() }}</span>
            </div>
        </div>

        <div class="ld-table-wrap">
            @if($records->count() > 0)

            {{-- Bulk-action bar --}}
            <div class="ld-bulk-bar" id="ld-bulk-bar">
                <span class="ld-bulk-count" id="ld-bulk-count">0 selected</span>
                <button type="button" class="ld-bulk-del-btn" onclick="ldBulkDelete()">
                    <span class="material-icons">delete_sweep</span>
                    Delete Selected
                </button>
                <button type="button" class="ld-bulk-cancel-btn" onclick="ldClearSelection()">
                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5"
                         stroke-linecap="round" viewBox="0 0 24 24">
                        <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                    </svg>
                    Deselect All
                </button>
            </div>

            <table class="ld-table" id="ld-main-table">
                <thead>
                    <tr>
                        <th class="th-check">
                            <input type="checkbox" class="ld-cb" id="ld-select-all" title="Select all">
                        </th>
                        <th>#</th>
                        <th>Employee Name</th>
                        <th>Training Title</th>
                        <th>Training Sponsor</th>
                        <th>Date From</th>
                        <th>Date To</th>
                        <th>Division / Province</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($records as $i => $record)
                    <tr data-id="{{ $record->id }}">
                        <td class="td-check">
                            <input type="checkbox" class="ld-cb ld-row-cb" data-id="{{ $record->id }}">
                        </td>
                        <td style="color:rgba(255,255,255,0.30);font-size:11px;">{{ $records->firstItem() + $i }}</td>
                        <td class="td-name">{{ $record->employee->full_name ?? '—' }}</td>
                        <td class="td-title">{{ $record->title_of_learning_development }}</td>
                        <td class="td-sponsor">{{ $record->conducted_sponsored_by ?? '—' }}</td>
                        <td>{{ $record->date_from?->format('m/d/Y') ?? '—' }}</td>
                        <td>{{ $record->date_to?->format('m/d/Y')   ?? '—' }}</td>
                        <td>{{ $record->division_province ?? '—' }}</td>
                        <td>
                            <div class="ld-actions">
                                <button type="button"
                                    class="btn-ld btn-icon btn-edit"
                                    title="Edit"
                                    onclick="ldOpenEditModal({{ json_encode([
                                        'id'                            => $record->id,
                                        'user_id'                       => $record->user_id,
                                        'user_type'                     => $record->user_type,
                                        'title_of_learning_development' => $record->title_of_learning_development,
                                        'type'                          => $record->type,
                                        'conducted_sponsored_by'        => $record->conducted_sponsored_by,
                                        'date_from'                     => $record->date_from?->format('Y-m-d'),
                                        'date_to'                       => $record->date_to?->format('Y-m-d'),
                                        'division_province'             => $record->division_province ?? '',
                                        'number_of_hours'               => $record->number_of_hours,
                                        'employee_name'                 => $record->employee->full_name ?? '—',
                                    ]) }})">
                                    <span class="material-icons">edit</span>
                                </button>
                                <button type="button"
                                    class="btn-ld btn-icon btn-del"
                                    title="Delete"
                                    onclick="ModalDelete('{{ route('admin.learning-development.destroy', $record->id) }}', 'Delete this record?', 'This will permanently remove the L&amp;D record for <strong>{{ addslashes($record->employee->full_name ?? '') }}</strong>.')">
                                    <span class="material-icons">delete</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            @else
                <div class="ld-empty">
                    <div class="ld-empty-icon"><span class="material-icons">school</span></div>
                    <div class="ld-empty-title">No records found</div>
                    <div class="ld-empty-sub">Try adjusting your filters or add a new record.</div>
                </div>
            @endif
        </div>

        {{-- ── Pagination (Profile-style) ── --}}
        @if($records->hasPages())
        @php
            $cur   = $records->currentPage();
            $last  = $records->lastPage();
            $win   = 2;
            $pages = [1];

            if ($cur - $win > 2)             $pages[] = '...';
            for ($p = max(2, $cur - $win); $p <= min($last - 1, $cur + $win); $p++) {
                $pages[] = $p;
            }
            if ($cur + $win < $last - 1)     $pages[] = '...';
            if ($last > 1)                   $pages[] = $last;
        @endphp

        <div class="ld-pagination">

            {{-- Back --}}
            @if($records->onFirstPage())
                <span class="ld-pg-nav disabled">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <polyline points="15 18 9 12 15 6"/>
                    </svg>
                    Back
                </span>
            @else
                <a href="{{ $records->previousPageUrl() }}" class="ld-pg-nav">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <polyline points="15 18 9 12 15 6"/>
                    </svg>
                    Back
                </a>
            @endif

            {{-- Numbered pages --}}
            @foreach($pages as $page)
                @if($page === '...')
                    <span class="ld-pg-dots">···</span>
                @elseif($page == $cur)
                    <span class="ld-pg-num active">{{ $page }}</span>
                @else
                    <a href="{{ $records->url($page) }}" class="ld-pg-num">{{ $page }}</a>
                @endif
            @endforeach

            {{-- Next --}}
            @if($records->hasMorePages())
                <a href="{{ $records->nextPageUrl() }}" class="ld-pg-nav">
                    Next
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </a>
            @else
                <span class="ld-pg-nav disabled">
                    Next
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <polyline points="9 18 15 12 9 6"/>
                    </svg>
                </span>
            @endif

            {{-- "1–15 of 41" info --}}
            <span class="ld-pg-info">
                {{ $records->firstItem() }}–{{ $records->lastItem() }} of {{ $records->total() }}
            </span>

        </div>
        @endif

    </div>{{-- /glass-card --}}

</div>{{-- /ld-content --}}
</div>{{-- /ld-wrap --}}


{{-- ══════════════════════════════════════════════
     ADD MODAL
══════════════════════════════════════════════ --}}
<div class="ld-modal-backdrop" id="ld-add-modal" onclick="ldBackdropClose(event,'ld-add-modal')">
    <div class="ld-modal-panel">
        <div class="ld-modal-header">
            <div class="ld-modal-title">
                <span class="material-icons">add_circle</span>
                Add L&amp;D Record
            </div>
            <button type="button" class="ld-modal-close" onclick="ldCloseModal('ld-add-modal')">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <form id="ld-add-form" method="POST" action="{{ route('admin.learning-development.store') }}">
            @csrf
            <div class="ld-modal-body">
                <div class="ld-form-grid">

                    <div class="ld-form-group">
                        <label class="ld-form-label">Account Type <span class="req">*</span></label>
                        <select name="user_type" class="ld-form-select" id="add-user-type"
                                onchange="ldUpdateUserList('add')">
                            <option value="employee">Employee</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="ld-form-group">
                        <label class="ld-form-label">Name of Participant <span class="req">*</span></label>
                        <select name="user_id" class="ld-form-select" id="add-user-id" required>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" data-type="employee">{{ $emp->full_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="ld-form-group span-2">
                        <label class="ld-form-label">Title of L&D Intervention <span class="req">*</span></label>
                        <textarea name="title_of_learning_development" class="ld-form-textarea"
                                  placeholder="e.g. Seminar on Time Series Analysis…" required rows="2"></textarea>
                    </div>

                    <div class="ld-form-group span-2">
                        <label class="ld-form-label">Conducted / Sponsored By</label>
                        <input type="text" name="conducted_sponsored_by" class="ld-form-input"
                               placeholder="e.g. Philippine Statistics Authority">
                    </div>

                    <div class="ld-form-group span-2">
                        <label class="ld-form-label">Division / Province</label>
                        <input type="text" name="division_province" class="ld-form-input"
                               placeholder="e.g. Central Luzon">
                    </div>

                    <div class="ld-form-group">
                        <label class="ld-form-label">Type</label>
                        <select name="type" class="ld-form-select">
                            <option value="">— Select Type —</option>
                            <option value="Managerial">Managerial</option>
                            <option value="Supervisory">Supervisory</option>
                            <option value="Technical">Technical</option>
                            <option value="Foundation">Foundation</option>
                        </select>
                    </div>

                    <div class="ld-form-group">
                        <label class="ld-form-label">Number of Hours</label>
                        <input type="number" name="number_of_hours" class="ld-form-input"
                               placeholder="e.g. 8" min="0" step="0.5">
                    </div>

                    <div class="ld-form-group">
                        <label class="ld-form-label">Date From</label>
                        <input type="date" name="date_from" class="ld-form-input">
                    </div>
                    <div class="ld-form-group">
                        <label class="ld-form-label">Date To</label>
                        <input type="date" name="date_to" class="ld-form-input">
                    </div>

                </div>
            </div>
            <div class="ld-modal-footer">
                <button type="button" class="btn-ld btn-secondary" onclick="ldCloseModal('ld-add-modal')">Cancel</button>
                <button type="button" class="btn-ld btn-success" onclick="ldSubmitAdd()">
                    <span class="material-icons">save</span>
                    Save Record
                </button>
            </div>
        </form>
    </div>
</div>


{{-- ══════════════════════════════════════════════
     EDIT MODAL
══════════════════════════════════════════════ --}}
<div class="ld-modal-backdrop" id="ld-edit-modal" onclick="ldBackdropClose(event,'ld-edit-modal')">
    <div class="ld-modal-panel">
        <div class="ld-modal-header">
            <div class="ld-modal-title">
                <span class="material-icons">edit</span>
                Edit L&amp;D Record
            </div>
            <button type="button" class="ld-modal-close" onclick="ldCloseModal('ld-edit-modal')">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <form method="POST" id="ld-edit-form" action="">
            @csrf
            @method('PUT')
            <div class="ld-modal-body">
                <div class="ld-form-grid">

                    <div class="ld-form-group">
                        <label class="ld-form-label">Account Type</label>
                        <select name="user_type" class="ld-form-select" id="edit-user-type"
                                onchange="ldUpdateUserList('edit')">
                            <option value="employee">Employee</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div class="ld-form-group">
                        <label class="ld-form-label">Name of Participant <span class="req">*</span></label>
                        <select name="user_id" class="ld-form-select" id="edit-user-id" required>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}" data-type="employee">{{ $emp->full_name }}</option>
                            @endforeach
                            @foreach($admins as $adm)
                                <option value="{{ $adm->id }}" data-type="admin">{{ $adm->full_name }} (Admin)</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="ld-form-group span-2">
                        <label class="ld-form-label">Title of L&D Intervention <span class="req">*</span></label>
                        <textarea name="title_of_learning_development" id="edit-title"
                                  class="ld-form-textarea" required rows="2"></textarea>
                    </div>

                    <div class="ld-form-group span-2">
                        <label class="ld-form-label">Conducted / Sponsored By</label>
                        <input type="text" name="conducted_sponsored_by" id="edit-sponsor" class="ld-form-input">
                    </div>

                    <div class="ld-form-group span-2">
                        <label class="ld-form-label">Division / Province</label>
                        <input type="text" name="division_province" id="edit-division" class="ld-form-input">
                    </div>

                    <div class="ld-form-group">
                        <label class="ld-form-label">Date From</label>
                        <input type="date" name="date_from" id="edit-date-from" class="ld-form-input">
                    </div>
                    <div class="ld-form-group">
                        <label class="ld-form-label">Date To</label>
                        <input type="date" name="date_to" id="edit-date-to" class="ld-form-input">
                    </div>

                    <div class="ld-form-group">
                        <label class="ld-form-label">Type</label>
                        <select name="type" id="edit-type" class="ld-form-select">
                            <option value="">— Select Type —</option>
                            <option value="Managerial">Managerial</option>
                            <option value="Supervisory">Supervisory</option>
                            <option value="Technical">Technical</option>
                            <option value="Foundation">Foundation</option>
                        </select>
                    </div>

                    <div class="ld-form-group">
                        <label class="ld-form-label">Number of Hours</label>
                        <input type="number" name="number_of_hours" id="edit-hours" class="ld-form-input"
                               min="0" step="0.5">
                    </div>

                </div>
            </div>
            <div class="ld-modal-footer">
                <button type="button" class="btn-ld btn-secondary" onclick="ldCloseModal('ld-edit-modal')">Cancel</button>
                <button type="button" class="btn-ld btn-success" onclick="ldSubmitEdit()">
                    <span class="material-icons">save</span>
                    Update Record
                </button>
            </div>
        </form>
    </div>
</div>


{{-- ══════════════════════════════════════════════
     EXPORT MODAL
══════════════════════════════════════════════ --}}
<div id="ld-export-modal" onclick="if(event.target===this)ldCloseExportModal()">
    <div class="ld-export-panel">
        <div class="ld-export-head">
            <div class="ld-export-title">
                <span class="material-icons">download</span>
                Export to Excel
            </div>
            <button type="button" class="ld-export-close" onclick="ldCloseExportModal()">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div class="ld-export-body">

            <div class="ld-export-fg">
                <label class="ld-export-label">Person (optional — leave blank for all)</label>
                @php $adminEmails = $adminEmails ?? $admins->pluck('email')->toArray(); @endphp
                <select id="ld-export-person" class="ld-export-select">
                    <option value="">All Employees &amp; Admins</option>
                    @foreach($employees as $emp)
                        @if(!in_array($emp->email, $adminEmails))
                            <option value="employee_{{ $emp->id }}">{{ $emp->full_name }}</option>
                        @endif
                    @endforeach
                    @foreach($admins as $adm)
                        <option value="admin_{{ $adm->id }}">{{ $adm->full_name }} (Admin)</option>
                    @endforeach
                </select>
            </div>

            <div class="ld-export-fg">
                <label class="ld-export-label">Date From (optional)</label>
                <input type="date" id="ld-export-from" class="ld-export-input">
            </div>

            <div class="ld-export-fg">
                <label class="ld-export-label">Date To (optional)</label>
                <input type="date" id="ld-export-to" class="ld-export-input">
            </div>

        </div>
        <div class="ld-export-foot">
            <button type="button" class="ld-bulk-cancel-btn" onclick="ldCloseExportModal()">Cancel</button>
            <button type="button" class="ld-export-btn-go" onclick="ldDoExport()">
                <span class="material-icons" style="font-size:16px;">download</span>
                Download Excel
            </button>
        </div>
    </div>
</div>


<script>
// ── Employee / Admin data for selects ────────────────────────────
const ldEmployees = @json($employees->map(fn($e) => ['id' => $e->id, 'name' => $e->full_name, 'type' => 'employee']));
const ldAdmins    = @json($admins->map(fn($a)    => ['id' => $a->id, 'name' => $a->full_name . ' (Admin)', 'type' => 'admin']));

function ldUpdateUserList(prefix) {
    const type   = document.getElementById(prefix + '-user-type').value;
    const select = document.getElementById(prefix + '-user-id');
    const curVal = select.value;
    const people = type === 'admin' ? ldAdmins : ldEmployees;

    select.innerHTML = '';
    people.forEach(function (p) {
        const opt = document.createElement('option');
        opt.value = p.id;
        opt.dataset.type = p.type;
        opt.textContent = p.name;
        if (String(p.id) === String(curVal)) opt.selected = true;
        select.appendChild(opt);
    });
}

// ── AJAX helper ───────────────────────────────────────────────────
function ldAjaxSubmit(form, method, url, onSuccess) {
    const data = new FormData(form);
    if (method !== 'POST') data.append('_method', method);
    fetch(url, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: data,
    })
    .then(function (res) {
        if (res.ok || res.redirected) { onSuccess(); }
        else { res.text().then(function (t) { console.error('Server error:', t); }); }
    })
    .catch(function (err) { console.error('Request failed:', err); });
}

function ldRefreshTable() { window.location.replace(window.location.href); }

// ── Add / Edit submit ─────────────────────────────────────────────
function ldSubmitAdd() {
    const form = document.getElementById('ld-add-form');
    ldAjaxSubmit(form, 'POST', form.action, function () {
        ldCloseModal('ld-add-modal');
        form.reset();
        ldRefreshTable();
    });
}

function ldSubmitEdit() {
    const form = document.getElementById('ld-edit-form');
    ldAjaxSubmit(form, 'PUT', form.action, function () {
        ldCloseModal('ld-edit-modal');
        ldRefreshTable();
    });
}

// ── Modal helpers ─────────────────────────────────────────────────
function ldOpenAddModal() {
    ldUpdateUserList('add');
    document.getElementById('ld-add-modal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function ldOpenEditModal(data) {
    const baseUrl = '{{ url('admin/learning-development') }}';
    document.getElementById('ld-edit-form').action = baseUrl + '/' + data.id;

    const typeSelect = document.getElementById('edit-user-type');
    typeSelect.value = data.user_type || 'employee';
    ldUpdateUserList('edit');

    document.getElementById('edit-user-id').value    = data.user_id;
    document.getElementById('edit-title').value      = data.title_of_learning_development || '';
    document.getElementById('edit-sponsor').value    = data.conducted_sponsored_by || '';
    document.getElementById('edit-division').value   = data.division_province || '';
    document.getElementById('edit-date-from').value  = data.date_from || '';
    document.getElementById('edit-date-to').value    = data.date_to   || '';
    document.getElementById('edit-type').value       = data.type            || '';
    document.getElementById('edit-hours').value      = data.number_of_hours || '';

    document.getElementById('ld-edit-modal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function ldCloseModal(id) {
    document.getElementById(id).classList.remove('active');
    if (!document.querySelector('.ld-modal-backdrop.active, #ld-export-modal.active')) {
        document.body.style.overflow = '';
    }
}

function ldBackdropClose(e, id) {
    if (e.target === document.getElementById(id)) ldCloseModal(id);
}

// ── Bulk-delete ───────────────────────────────────────────────────
const ldBulkDestroyUrl = '{{ url('admin/learning-development/bulk-delete') }}';
const ldCsrfToken      = document.querySelector('meta[name="csrf-token"]')?.content || '';

document.addEventListener('change', function (e) {
    if (e.target && e.target.id === 'ld-select-all') {
        var checked = e.target.checked;
        document.querySelectorAll('#ld-main-table tbody .ld-row-cb').forEach(function (cb) {
            cb.checked = checked;
            cb.closest('tr').classList.toggle('ld-selected', checked);
        });
        ldUpdateBulkBar();
    }
});

document.addEventListener('change', function (e) {
    if (e.target && e.target.classList.contains('ld-row-cb')) {
        e.target.closest('tr').classList.toggle('ld-selected', e.target.checked);
        var all  = document.querySelectorAll('#ld-main-table tbody .ld-row-cb');
        var chkd = document.querySelectorAll('#ld-main-table tbody .ld-row-cb:checked');
        var sa   = document.getElementById('ld-select-all');
        if (sa) {
            sa.checked       = chkd.length === all.length && all.length > 0;
            sa.indeterminate = chkd.length > 0 && chkd.length < all.length;
        }
        ldUpdateBulkBar();
    }
});

function ldUpdateBulkBar() {
    var count   = document.querySelectorAll('#ld-main-table tbody .ld-row-cb:checked').length;
    var bar     = document.getElementById('ld-bulk-bar');
    var countEl = document.getElementById('ld-bulk-count');
    if (bar)     bar.classList.toggle('visible', count > 0);
    if (countEl) countEl.textContent = count + ' selected';
}

function ldClearSelection() {
    document.querySelectorAll('#ld-main-table tbody .ld-row-cb').forEach(function (cb) {
        cb.checked = false;
        cb.closest('tr').classList.remove('ld-selected');
    });
    var sa = document.getElementById('ld-select-all');
    if (sa) { sa.checked = false; sa.indeterminate = false; }
    ldUpdateBulkBar();
}

function ldBulkDelete() {
    var ids = Array.from(document.querySelectorAll('#ld-main-table tbody .ld-row-cb:checked'))
                  .map(function (cb) { return cb.dataset.id; });
    if (!ids.length) return;
    if (!confirm('Delete ' + ids.length + ' selected record' + (ids.length > 1 ? 's' : '') + '? This cannot be undone.')) return;

    fetch(ldBulkDestroyUrl, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': ldCsrfToken,
        },
        body: JSON.stringify({ ids: ids }),
    })
    .then(function (res) {
        if (res.ok) { ldRefreshTable(); }
        else { res.text().then(function (t) { console.error('Bulk delete error:', t); }); }
    })
    .catch(function (err) { console.error('Bulk delete failed:', err); });
}

// ── Export modal ──────────────────────────────────────────────────
const ldExportBaseUrl = '{{ route('admin.learning-development.export') }}';

function ldOpenExportModal() {
    document.getElementById('ld-export-modal').classList.add('active');
    document.body.style.overflow = 'hidden';
}

function ldCloseExportModal() {
    document.getElementById('ld-export-modal').classList.remove('active');
    if (!document.querySelector('.ld-modal-backdrop.active')) {
        document.body.style.overflow = '';
    }
}

function ldDoExport() {
    var params = new URLSearchParams();
    var person = document.getElementById('ld-export-person').value;
    var from   = document.getElementById('ld-export-from').value;
    var to     = document.getElementById('ld-export-to').value;
    if (person) params.set('user_id', person);
    if (from)   params.set('date_from', from);
    if (to)     params.set('date_to', to);
    var qs = params.toString();
    window.location.href = ldExportBaseUrl + (qs ? '?' + qs : '');
    ldCloseExportModal();
}

// ── Global keyboard escape ────────────────────────────────────────
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        ldCloseExportModal();
        document.querySelectorAll('.ld-modal-backdrop.active').forEach(function (m) {
            ldCloseModal(m.id);
        });
    }
});
</script>

@endsection