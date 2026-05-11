@extends('layouts.app')
@section('title', 'User Management')

@push('styles')
<style>
:root { --navy:#0d2461; --navy-deep:#091a4a; --navy-mid:#163080; --gold:#f5c518; --gold-dark:#d4a017; }
.um-page-bg { position:fixed;inset:0;z-index:0;background:url("{{ asset('images/bg.jpg') }}") center/cover no-repeat;pointer-events:none; }
.um-page-bg::before { content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(4,12,40,0.91) 0%,rgba(7,20,60,0.89) 50%,rgba(10,28,80,0.87) 100%); }
.um-glow-1 { position:absolute;width:600px;height:600px;border-radius:50%;background:radial-gradient(circle,rgba(245,197,24,0.10) 0%,transparent 68%);top:-100px;left:-100px;animation:umDrift1 14s ease-in-out infinite alternate; }
.um-glow-2 { position:absolute;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(99,140,220,0.09) 0%,transparent 65%);bottom:-80px;right:-80px;animation:umDrift2 18s ease-in-out infinite alternate; }
.um-glow-3 { position:absolute;width:350px;height:350px;border-radius:50%;background:radial-gradient(circle,rgba(245,197,24,0.07) 0%,transparent 65%);top:55%;left:48%;transform:translate(-50%,-50%);animation:umDrift1 20s ease-in-out infinite alternate-reverse; }
@keyframes umDrift1 { from{transform:translate(0,0) scale(1)} to{transform:translate(30px,20px) scale(1.05)} }
@keyframes umDrift2 { from{transform:translate(0,0) scale(1)} to{transform:translate(-25px,-15px) scale(1.04)} }
.um-content-layer { position:relative;z-index:1;min-height:100vh;padding:30px 0; }
.um-wrap { max-width:1200px;margin:0 auto;padding:0 24px; }
.um-header { display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;flex-wrap:wrap;gap:14px; }
.um-title { font-size:28px;font-weight:800;color:#fff;letter-spacing:-0.5px;margin:0; }
.um-subtitle { font-size:13px;color:rgba(255,255,255,0.45);margin:4px 0 0; }
.btn-add { display:inline-flex;align-items:center;gap:7px;padding:9px 18px;background:linear-gradient(135deg,#f5c518,#d4a017);color:#0d2461;font-weight:700;font-size:13px;border:none;border-radius:8px;cursor:pointer;transition:opacity .15s; }
.btn-add:hover { opacity:.9; }
.um-filters { display:flex;flex-wrap:wrap;gap:12px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.09);border-radius:10px;padding:16px 20px;margin-bottom:28px; }
.um-filter-group { display:flex;flex-direction:column;gap:5px;min-width:160px;flex:1; }
.um-filter-group.search { min-width:220px;flex:2; }
.um-filter-label { font-size:10px;font-weight:700;color:rgba(255,255,255,0.4);text-transform:uppercase;letter-spacing:.6px; }
.um-search-wrap { position:relative; }
.um-search-icon { position:absolute;left:10px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,0.3);pointer-events:none; }
.um-filter-input { width:100%;padding:8px 10px 8px 32px;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);border-radius:7px;color:#fff;font-size:13px;box-sizing:border-box; }
.um-filter-select { padding:8px 10px;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.12);border-radius:7px;color:#fff;font-size:13px;width:100%; }
.um-filter-input::placeholder { color:rgba(255,255,255,0.25); }
.um-section { margin-bottom:36px; }
.um-section-header { display:flex;align-items:center;gap:10px;margin-bottom:16px; }
.um-section-icon { width:18px;height:18px;color:rgba(245,197,24,0.7); }
.um-section-label { font-size:13px;font-weight:700;color:rgba(255,255,255,0.6);text-transform:uppercase;letter-spacing:.7px; }
.um-section-count { font-size:11px;font-weight:700;padding:2px 9px;border-radius:99px;background:rgba(255,255,255,0.10);color:rgba(255,255,255,0.5); }
.um-grid { display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:16px; }
.um-card { background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.10);border-radius:12px;padding:18px;transition:border-color .15s,background .15s;position:relative; }
.um-card:hover { border-color:rgba(245,197,24,0.3);background:rgba(255,255,255,0.09); }
.um-card.inactive { opacity:.6; }
.um-card-top { display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:14px; }
.um-card-identity { display:flex;align-items:center;gap:11px;min-width:0; }
.um-avatar { width:44px;height:44px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:15px;font-weight:700;color:#fff;flex-shrink:0; }
.um-avatar[data-color="0"] { background:linear-gradient(135deg,#1e40af,#3b82f6); }
.um-avatar[data-color="1"] { background:linear-gradient(135deg,#065f46,#10b981); }
.um-avatar[data-color="2"] { background:linear-gradient(135deg,#7c2d12,#f97316); }
.um-avatar[data-color="3"] { background:linear-gradient(135deg,#581c87,#a855f7); }
.um-avatar[data-color="4"] { background:linear-gradient(135deg,#0c4a6e,#06b6d4); }
.um-avatar[data-color="5"] { background:linear-gradient(135deg,#713f12,#eab308); }
.um-card-name { font-size:14px;font-weight:700;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:160px; }
.um-card-role { font-size:11px;color:rgba(255,255,255,0.4);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:160px; }
.um-kebab-btn { background:none;border:none;color:rgba(255,255,255,0.5);font-size:18px;cursor:pointer;padding:2px 6px;border-radius:5px;line-height:1;transition:background .13s,color .13s; }
.um-kebab-btn:hover { background:rgba(255,255,255,0.10);color:#fff; }
.um-dropdown { display:none;position:absolute;right:0;top:100%;margin-top:4px;background:#0d2461;border:1px solid rgba(255,255,255,0.15);border-radius:9px;min-width:160px;z-index:500;padding:5px;box-shadow:0 8px 24px rgba(0,0,0,0.35); }
.um-dropdown.open { display:block; }
.um-dropdown-item { display:flex;align-items:center;gap:8px;width:100%;padding:8px 10px;background:none;border:none;color:rgba(255,255,255,0.75);font-size:12px;font-weight:500;cursor:pointer;border-radius:6px;text-align:left;transition:background .12s,color .12s; }
.um-dropdown-item:hover { background:rgba(255,255,255,0.08);color:#fff; }
.um-dropdown-item.danger { color:#fca5a5; }
.um-dropdown-item.danger:hover { background:rgba(220,38,38,0.15);color:#f87171; }
.um-dropdown-divider { border:none;border-top:1px solid rgba(255,255,255,0.08);margin:4px 0; }
.um-card-meta { display:flex;flex-direction:column;gap:6px;margin-bottom:14px; }
.um-meta-row { display:flex;align-items:center;gap:8px; }
.um-meta-icon { width:13px;height:13px;color:rgba(255,255,255,0.3);flex-shrink:0; }
.um-meta-text { font-size:12px;color:rgba(255,255,255,0.5);white-space:nowrap;overflow:hidden;text-overflow:ellipsis; }
.um-card-footer { display:flex;align-items:center;justify-content:space-between;border-top:1px solid rgba(255,255,255,0.08);padding-top:12px; }
.um-status-badge { display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:600; }
.um-status-badge::before { content:'';width:6px;height:6px;border-radius:50%;display:inline-block; }
.um-status-badge.active   { background:rgba(22,163,74,0.2);color:#4ade80; }
.um-status-badge.active::before { background:#4ade80; }
.um-status-badge.inactive { background:rgba(202,138,4,0.2);color:#fbbf24; }
.um-status-badge.inactive::before { background:#fbbf24; }
.btn-view-details { display:inline-flex;align-items:center;gap:4px;font-size:12px;font-weight:600;color:rgba(245,197,24,0.85);background:none;border:none;cursor:pointer;padding:0;transition:gap .15s,color .15s; }
.btn-view-details:hover { gap:7px;color:#f5c518; }
.um-empty { grid-column:1/-1;text-align:center;padding:40px 20px;color:rgba(255,255,255,0.35);font-size:14px; }
.um-modal-backdrop { position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.65);backdrop-filter:blur(4px);z-index:9999;display:none;align-items:center;justify-content:center;padding:20px; }
.um-modal-backdrop.is-open { display:flex; }
.um-modal { background:#0d2461;border:1px solid rgba(255,255,255,0.15);border-radius:12px;max-width:500px;width:100%;max-height:90vh;overflow-y:auto;position:relative;z-index:10000; }
@media(max-width:768px){.um-wrap{padding:15px}.um-grid{grid-template-columns:1fr}.um-filters{flex-direction:column}.um-filter-group{min-width:100%}.um-header{flex-direction:column;align-items:flex-start}.btn-add{width:100%;justify-content:center}.um-modal-backdrop{padding:10px}.um-modal{max-width:95%;margin:0 auto}.um-title{font-size:22px}}
@media(max-width:480px){.um-wrap{padding:10px}.um-card{padding:14px}.um-avatar{width:40px;height:40px;font-size:13px}.um-card-name{font-size:13px}.um-card-role{font-size:11px}.um-filters{padding:12px 15px}.um-filter-group.search{min-width:100%}}

.um-modal{display:flex!important;flex-direction:column!important;max-height:88vh!important;}.um-modal-body{overflow-y:auto!important;flex:1 1 auto!important;min-height:0!important;}.um-modal-footer{flex-shrink:0!important;padding:14px 20px;display:flex;justify-content:flex-end;gap:10px;background:#0d2461;border-top:1px solid rgba(255,255,255,0.10);}
</style>
@endpush

@section('content')

<div class="um-page-bg">
    <div class="um-glow-1"></div>
    <div class="um-glow-2"></div>
    <div class="um-glow-3"></div>
</div>

<div class="um-content-layer">
<div class="um-wrap">

    <div class="um-header">
        <div>
            <h1 class="um-title">User Management</h1>
            <p class="um-subtitle">Manage system accounts and employee profiles</p>
        </div>
        <button class="btn-add" onclick="openModal('createModal')">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            Add User
        </button>
    </div>

    @if(session('success'))
        <script>document.addEventListener('DOMContentLoaded', () => showToast(@js(session('success')), 'success'));</script>
    @endif
    @if(session('error'))
        <script>document.addEventListener('DOMContentLoaded', () => showToast(@js(session('error')), 'error'));</script>
    @endif

    <div class="um-filters">
        <div class="um-filter-group search">
            <label class="um-filter-label">Search</label>
            <div class="um-search-wrap">
                <svg class="um-search-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                <input id="um-search" class="um-filter-input" type="text" placeholder="Name, email or username..." oninput="filterCards()">
            </div>
        </div>
        <div class="um-filter-group">
            <label class="um-filter-label">Role</label>
            <select id="um-role" class="um-filter-select" onchange="filterCards()">
                <option value="">All Roles</option>
                <option value="admin">Administrator</option>
                <option value="employee">Employee</option>
            </select>
        </div>
        <div class="um-filter-group">
            <label class="um-filter-label">Status</label>
            <select id="um-status" class="um-filter-select" onchange="filterCards()">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
            </select>
        </div>
        <div class="um-filter-group">
            <label class="um-filter-label">Department</label>
            <select id="um-dept" class="um-filter-select" onchange="filterCards()">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- Administrators --}}
    <div class="um-section" id="section-admin">
        <div class="um-section-header">
            <svg class="um-section-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            <span class="um-section-label">Administrators</span>
            <span class="um-section-count">{{ $admins->count() }}</span>
        </div>
        <div class="um-grid" id="grid-admin">
            @forelse($admins as $i => $admin)
                @php $initials = strtoupper(substr($admin->full_name,0,1)) . strtoupper(substr(strstr($admin->full_name,' '),1,1)); @endphp
                <div class="um-card {{ $admin->status === 'inactive' ? 'inactive' : '' }}"
                     data-name="{{ strtolower($admin->full_name) }}"
                     data-username="{{ strtolower($admin->username) }}"
                     data-email="{{ strtolower($admin->email ?? '') }}"
                     data-role="admin"
                     data-status="{{ $admin->status }}"
                     data-dept="{{ $admin->department_id }}">
                    <div class="um-card-top">
                        <div class="um-card-identity">
                            <div class="um-avatar" data-color="{{ $i % 6 }}">{{ $initials }}</div>
                            <div>
                                <div class="um-card-name">{{ $admin->full_name }}</div>
                                <div class="um-card-role">{{ $admin->position ?? $admin->department?->name ?? 'Administrator' }}</div>
                            </div>
                        </div>
                        <div style="position:relative">
                            <button class="um-kebab-btn" onclick="toggleDropdown(this)" type="button">&#8942;</button>
                            <div class="um-dropdown">
                                <button class="um-dropdown-item" onclick="openViewModal({{ $admin->id }}, 'admin')">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    View Details
                                </button>
                                <button class="um-dropdown-item" onclick="openEditModal({{ $admin->id }}, 'admin')">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    Edit
                                </button>
                                <hr class="um-dropdown-divider">
                                @if($admin->status === 'active')
                                    <button class="um-dropdown-item" onclick="toggleStatus({{ $admin->id }},'inactive','{{ addslashes($admin->full_name) }}','admin')">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                                        Deactivate
                                    </button>
                                @else
                                    <button class="um-dropdown-item" onclick="toggleStatus({{ $admin->id }},'active','{{ addslashes($admin->full_name) }}','admin')">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                        Activate
                                    </button>
                                @endif
                                <hr class="um-dropdown-divider">
                                <button class="um-dropdown-item danger" onclick="confirmDelete({{ $admin->id }},'{{ addslashes($admin->full_name) }}','admin')">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="um-card-meta">
                        <div class="um-meta-row">
                            <svg class="um-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <span class="um-meta-text">{{ $admin->email ?? '—' }}</span>
                        </div>
                        <div class="um-meta-row">
                            <svg class="um-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <span class="um-meta-text">Administrator</span>
                        </div>
                    </div>
                    <div class="um-card-footer">
                        <span class="um-status-badge {{ $admin->status }}">{{ ucfirst($admin->status) }}</span>
                        <button class="btn-view-details" onclick="openViewModal({{ $admin->id }}, 'admin')">
                            View Details
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="um-empty">No administrators found.</div>
            @endforelse
        </div>
    </div>

    {{-- Employees --}}
    <div class="um-section" id="section-employee">
        <div class="um-section-header">
            <svg class="um-section-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="um-section-label">Employees</span>
            <span class="um-section-count">{{ $employees->count() }}</span>
        </div>
        <div class="um-grid" id="grid-employee">
            @forelse($employees as $i => $employee)
                @php $initials = strtoupper(substr($employee->full_name,0,1)) . strtoupper(substr(strstr($employee->full_name,' '),1,1)); @endphp
                <div class="um-card {{ $employee->status === 'inactive' ? 'inactive' : '' }}"
                     data-name="{{ strtolower($employee->full_name) }}"
                     data-username="{{ strtolower($employee->username) }}"
                     data-email="{{ strtolower($employee->email ?? '') }}"
                     data-role="employee"
                     data-status="{{ $employee->status }}"
                     data-dept="{{ $employee->department_id }}">
                    <div class="um-card-top">
                        <div class="um-card-identity">
                            <div class="um-avatar" data-color="{{ $i % 6 }}">{{ $initials }}</div>
                            <div>
                                <div class="um-card-name">{{ $employee->full_name }}</div>
                                <div class="um-card-role">{{ $employee->position ?? '—' }}</div>
                            </div>
                        </div>
                        <div style="position:relative">
                            <button class="um-kebab-btn" onclick="toggleDropdown(this)" type="button">&#8942;</button>
                            <div class="um-dropdown">
                                <button class="um-dropdown-item" onclick="openViewModal({{ $employee->id }}, 'employee')">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                    View Details
                                </button>
                                <button class="um-dropdown-item" onclick="openEditModal({{ $employee->id }}, 'employee')">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                    Edit
                                </button>
                                <hr class="um-dropdown-divider">
                                @if($employee->status === 'active')
                                    <button class="um-dropdown-item" onclick="toggleStatus({{ $employee->id }},'inactive','{{ addslashes($employee->full_name) }}','employee')">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                                        Deactivate
                                    </button>
                                @else
                                    <button class="um-dropdown-item" onclick="toggleStatus({{ $employee->id }},'active','{{ addslashes($employee->full_name) }}','employee')">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                        Activate
                                    </button>
                                @endif
                                <hr class="um-dropdown-divider">
                                <button class="um-dropdown-item danger" onclick="confirmDelete({{ $employee->id }},'{{ addslashes($employee->full_name) }}','employee')">
                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
                                    Delete
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="um-card-meta">
                        <div class="um-meta-row">
                            <svg class="um-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            <span class="um-meta-text">{{ $employee->email ?? '—' }}</span>
                        </div>
                        <div class="um-meta-row">
                            <svg class="um-meta-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                            <span class="um-meta-text">{{ $employee->department?->name ?? '—' }}</span>
                        </div>
                    </div>
                    <div class="um-card-footer">
                        <span class="um-status-badge {{ $employee->status }}">{{ ucfirst($employee->status) }}</span>
                        <button class="btn-view-details" onclick="openViewModal({{ $employee->id }}, 'employee')">
                            View Details
                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </button>
                    </div>
                </div>
            @empty
                <div class="um-empty">No employees found.</div>
            @endforelse
        </div>
    </div>

</div>{{-- /.um-wrap --}}

{{-- Hidden forms --}}
<form id="toggleStatusForm" method="POST" style="display:none;">
    @csrf @method('PATCH')
    <input type="hidden" name="status" id="toggleStatusValue">
    <input type="hidden" name="user_type" id="toggleStatusUserType">
</form>
<form id="deleteForm" method="POST" style="display:none;">
    @csrf @method('DELETE')
    <input type="hidden" name="user_type" id="deleteUserType">
</form>

@include('admin.users.modals.create')
@include('admin.users.modals.edit')
@include('admin.users.modals.view')
@include('admin.users.modals.delete')
@include('admin.users.modals.toggle-status')

</div>{{-- /.um-content-layer --}}
@endsection

@push('scripts')
<script>
function showToast(msg, type) {
    type = type || 'error';
    var bg     = type === 'error' ? '#fef2f2' : '#dcfce7';
    var color  = type === 'error' ? '#991b1b' : '#166534';
    var border = type === 'error' ? '#fecaca' : '#bbf7d0';
    var t = document.createElement('div');
    t.style.cssText = 'position:fixed;bottom:24px;right:24px;z-index:99999;padding:12px 18px;background:'+bg+';color:'+color+';border:1px solid '+border+';border-radius:8px;font-size:13px;font-weight:500;max-width:320px;line-height:1.4;';
    t.textContent = msg;
    document.body.appendChild(t);
    setTimeout(function(){ t.remove(); }, 5000);
}
function csrfToken() {
    var m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.content : '';
}
function ucfirst(s) { return s ? s.charAt(0).toUpperCase() + s.slice(1) : ''; }
function closeDropdowns() {
    document.querySelectorAll('.um-dropdown.open').forEach(function(d){ d.classList.remove('open'); });
}
function toggleDropdown(btn) {
    var drop = btn.nextElementSibling;
    var open = drop.classList.contains('open');
    document.querySelectorAll('.um-dropdown.open').forEach(function(d){ d.classList.remove('open'); });
    if (!open) drop.classList.add('open');
}
document.addEventListener('click', function(e) {
    if (!e.target.closest('.um-kebab-btn'))
        document.querySelectorAll('.um-dropdown.open').forEach(function(d){ d.classList.remove('open'); });
});

function filterCards() {
    var q      = document.getElementById('um-search').value.toLowerCase();
    var role   = document.getElementById('um-role').value;
    var status = document.getElementById('um-status').value;
    var dept   = document.getElementById('um-dept').value;
    document.querySelectorAll('.um-card').forEach(function(card) {
        var match =
            (!q      || card.dataset.name.includes(q) || card.dataset.username.includes(q) || card.dataset.email.includes(q)) &&
            (!role   || card.dataset.role   === role)   &&
            (!status || card.dataset.status === status) &&
            (!dept   || card.dataset.dept   === dept);
        card.style.display = match ? '' : 'none';
    });
    document.getElementById('section-admin').style.display    = role === 'employee' ? 'none' : '';
    document.getElementById('section-employee').style.display = role === 'admin'    ? 'none' : '';
}

function openModal(id) {
    var modal = document.getElementById(id);
    if (modal) { modal.classList.add('is-open'); document.body.style.overflow = 'hidden'; }
}
function closeModal(id) {
    var modal = document.getElementById(id);
    if (modal) { modal.classList.remove('is-open'); document.body.style.overflow = ''; }
}
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.um-modal-backdrop').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (e.target === el) closeModal(el.id);
        });
    });
});

/* ── Edit Modal ── */
function openEditModal(id, type) {
    closeDropdowns();
    var modal = document.getElementById('editModal');
    if (!modal) return;
    var f = document.getElementById('editForm');
    if (f) {
        f.action = '/admin/users/' + id + '?type=' + type;
        var hiddenType = f.querySelector('input[name="user_type"]');
        if (!hiddenType) {
            hiddenType = document.createElement('input');
            hiddenType.type = 'hidden';
            hiddenType.name = 'user_type';
            f.appendChild(hiddenType);
        }
        hiddenType.value = type;
        ['full_name','email','phone_number'].forEach(function(n) {
            var el = f.querySelector('[name="'+n+'"]');
            if (el) el.value = 'Loading...';
        });
        ['gender','department_id','status'].forEach(function(n) {
            var el = f.querySelector('[name="'+n+'"]');
            if (el) el.value = '';
        });
        var empBlock  = document.getElementById('edit-employee-fields');
        var typeBadge = document.getElementById('edit-type-badge');
        if (empBlock)  empBlock.style.display  = 'none';
        if (typeBadge) typeBadge.textContent   = '...';
    }
    openModal('editModal');
    fetch('/admin/users/' + id + '/edit?type=' + type, {
        headers: { 'Accept':'application/json', 'X-Requested-With':'XMLHttpRequest', 'X-CSRF-TOKEN':csrfToken() }
    })
    .then(function(r) { return r.ok ? r.json() : Promise.reject(new Error('HTTP ' + r.status)); })
    .then(function(d) {
        if (!f) return;
        var set = function(name, val) {
            var el = f.querySelector('[name="'+name+'"]');
            if (el) el.value = val != null ? val : '';
        };
        set('full_name',    d.full_name);
        set('email',        d.email);
        set('phone_number', d.phone_number);
        set('gender',       d.gender);
        set('department_id',d.department_id);
        set('status',       d.status || 'active');
        if (typeof filterEditPositions === 'function') {
            filterEditPositions(d.department_id || '', d.position || '');
        }
        var typeBadge = document.getElementById('edit-type-badge');
        if (typeBadge) typeBadge.textContent = ucfirst(d.type);
        var empBlock = document.getElementById('edit-employee-fields');
        if (d.type === 'employee') {
            ['employment_status','salary_grade','contract_date','tshirt_size','allergy']
                .forEach(function(n) { set(n, d[n]); });
            if (empBlock) empBlock.style.display = '';
        } else {
            if (empBlock) empBlock.style.display = 'none';
        }
    })
    .catch(function(err) {
        showToast('Could not load user data: ' + err.message, 'error');
        closeModal('editModal');
    });
}

/* ── Toggle Status ── */
function toggleStatus(id, newStatus, name, type) {
    closeDropdowns();
    var nameEl   = document.getElementById('ts-name');
    var actionEl = document.getElementById('ts-action');
    var statusEl = document.getElementById('toggleStatusValue');
    var typeEl   = document.getElementById('toggleStatusUserType');
    var formEl   = document.getElementById('toggleStatusForm');
    if (nameEl)   nameEl.textContent   = name;
    if (actionEl) actionEl.textContent = newStatus === 'inactive' ? 'deactivate' : 'activate';
    if (statusEl) statusEl.value       = newStatus;
    if (typeEl)   typeEl.value         = type;
    if (formEl)   formEl.action        = '/admin/users/' + id + '/status?type=' + type;
    openModal('toggleStatusModal');
}

/* ── Delete ── */
function confirmDelete(id, name, type) {
    closeDropdowns();
    var nameEl = document.getElementById('delete-name');
    var typeEl = document.getElementById('deleteUserType');
    var formEl = document.getElementById('deleteForm');
    if (nameEl) nameEl.textContent = name;
    if (typeEl) typeEl.value       = type;
    if (formEl) formEl.action      = '/admin/users/' + id + '?type=' + type;
    openModal('deleteModal');
}
</script>
@endpush


