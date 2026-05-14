{{--
    admin/users/modals/view.blade.php
    ─────────────────────────────────
    View-Details modal with two tabs:
      • Info      – user profile fields
      • Documents – per-user document grid fetched via AJAX

    FIX: All modal JS (vmSwitchTab, vmResetDocsTab, fetchUserDocuments,
         openViewModal) is defined HERE so it is always available when
         the modal HTML is present, regardless of @push('scripts') order.
--}}
<div id="viewModal" class="um-modal-backdrop">
    <div class="um-modal" style="max-width:700px; background:#0d2461; border-radius:14px; overflow:hidden;">

        {{-- ── Header ── --}}
        <div style="display:flex;align-items:center;gap:14px;padding:20px 22px 16px;border-bottom:1px solid rgba(255,255,255,0.10);">
            <div id="view-avatar"
                 style="width:46px;height:46px;border-radius:50%;background:#1e3a5f;display:flex;align-items:center;
                        justify-content:center;font-size:16px;font-weight:700;color:#fff;flex-shrink:0;">
            </div>
            <div style="flex:1;min-width:0;">
                <div id="view-name"
                     style="font-size:16px;font-weight:700;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"></div>
                <div id="view-type"
                     style="font-size:12px;color:rgba(255,255,255,0.45);margin-top:2px;"></div>
            </div>
            <button onclick="closeModal('viewModal')"
                    style="width:30px;height:30px;border-radius:8px;border:1px solid rgba(255,255,255,0.15);
                           background:rgba(255,255,255,0.07);color:rgba(255,255,255,0.6);cursor:pointer;
                           display:flex;align-items:center;justify-content:center;flex-shrink:0;
                           transition:background .13s;">
                <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        {{-- ── Tab Bar ── --}}
        <div style="display:flex;border-bottom:1px solid rgba(255,255,255,0.10);padding:0 22px;background:rgba(0,0,0,0.15);">
            <button class="vm-tab active" data-tab="info" onclick="vmSwitchTab('info', this)">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"
                     style="display:inline-block;vertical-align:middle;margin-right:5px;">
                    <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                Info
            </button>
            <button class="vm-tab" data-tab="docs" onclick="vmSwitchTab('docs', this)">
                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"
                     style="display:inline-block;vertical-align:middle;margin-right:5px;">
                    <path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                </svg>
                Documents
                <span id="vm-doc-badge"
                      style="margin-left:7px;font-size:10px;padding:2px 8px;border-radius:99px;
                             background:rgba(255,255,255,0.10);color:rgba(255,255,255,0.5);
                             font-weight:700;vertical-align:middle;">
                </span>
            </button>
        </div>

        {{-- ══════════════════════════════════════════════════════════
             TAB: INFO
        ══════════════════════════════════════════════════════════ --}}
        <div id="vm-tab-info" style="padding:20px 22px;">

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px 20px;">
                <div>
                    <div class="vm-field-lbl">Email</div>
                    <div id="view-email" class="vm-field-val"></div>
                </div>
                <div>
                    <div class="vm-field-lbl">Phone</div>
                    <div id="view-phone" class="vm-field-val"></div>
                </div>
                <div>
                    <div class="vm-field-lbl">Gender</div>
                    <div id="view-gender" class="vm-field-val"></div>
                </div>
                <div>
                    <div class="vm-field-lbl">Status</div>
                    <span id="view-status" class="um-status-badge"></span>
                </div>
                <div>
                    <div class="vm-field-lbl">Department</div>
                    <div id="view-dept" class="vm-field-val"></div>
                </div>
                <div>
                    <div class="vm-field-lbl">Position</div>
                    <div id="view-position" class="vm-field-val"></div>
                </div>
            </div>

            {{-- Employee-only block --}}
            <div id="view-work-fields"
                 style="display:none;margin-top:18px;padding-top:16px;
                        border-top:1px solid rgba(255,255,255,0.09);">
                <div style="font-size:10px;font-weight:700;letter-spacing:.7px;text-transform:uppercase;
                            color:rgba(255,255,255,0.35);margin-bottom:12px;">
                    Employment Details
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px 20px;">
                    <div>
                        <div class="vm-field-lbl">Emp. Status</div>
                        <div id="view-emp-status" class="vm-field-val"></div>
                    </div>
                    <div>
                        <div class="vm-field-lbl">Salary Grade</div>
                        <div id="view-salary" class="vm-field-val"></div>
                    </div>
                    <div>
                        <div class="vm-field-lbl">Contract Date</div>
                        <div id="view-contract" class="vm-field-val"></div>
                    </div>
                    <div>
                        <div class="vm-field-lbl">T-Shirt Size</div>
                        <div id="view-tshirt" class="vm-field-val"></div>
                    </div>
                </div>
            </div>

            {{-- Action row --}}
            <div style="display:flex;justify-content:flex-end;gap:10px;
                        margin-top:20px;padding-top:16px;
                        border-top:1px solid rgba(255,255,255,0.09);">
                <button class="btn-add" id="view-edit-btn">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                        <path d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                        <path d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Edit User
                </button>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════
             TAB: DOCUMENTS
        ══════════════════════════════════════════════════════════ --}}
        <div id="vm-tab-docs" style="display:none;padding:18px 22px 22px;">

            {{-- Stats row --}}
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:16px;">
                <div class="vm-stat-box">
                    <div class="vm-stat-lbl">Total Required</div>
                    <div id="vm-doc-total" class="vm-stat-val" style="color:#fff;"></div>
                </div>
                <div class="vm-stat-box" style="background:rgba(34,197,94,0.07);border-color:rgba(34,197,94,0.18);">
                    <div class="vm-stat-lbl" style="color:rgba(34,197,94,0.65);">Uploaded</div>
                    <div id="vm-doc-uploaded" class="vm-stat-val" style="color:#4ade80;"></div>
                </div>
                <div class="vm-stat-box" style="background:rgba(245,158,11,0.07);border-color:rgba(245,158,11,0.18);">
                    <div class="vm-stat-lbl" style="color:rgba(245,158,11,0.65);">Missing</div>
                    <div id="vm-doc-missing" class="vm-stat-val" style="color:#fbbf24;"></div>
                </div>
            </div>

            {{-- Loading spinner --}}
            <div id="vm-doc-loading"
                 style="display:flex;flex-direction:column;align-items:center;justify-content:center;
                        padding:32px 20px;gap:12px;color:rgba(255,255,255,0.35);font-size:13px;">
                <div class="vm-spinner"></div>
                Loading documents…
            </div>

            {{-- Document grid (populated by JS) --}}
            <div id="vm-doc-grid"
                 style="display:none;grid-template-columns:repeat(3,1fr);gap:9px;
                        max-height:360px;overflow-y:auto;padding-right:2px;">
            </div>

            {{-- Error state --}}
            <div id="vm-doc-error"
                 style="display:none;padding:20px;border-radius:10px;
                        background:rgba(239,68,68,0.08);border:1px solid rgba(239,68,68,0.18);
                        color:#fca5a5;font-size:13px;text-align:center;">
            </div>

        </div>

    </div>{{-- /.um-modal --}}
</div>{{-- /#viewModal --}}

{{-- ── Scoped styles ── --}}
<style>
.vm-tab {
    padding: 12px 16px;
    background: none;
    border: none;
    border-bottom: 2px solid transparent;
    margin-bottom: -1px;
    color: rgba(255,255,255,0.55);
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: color .14s, border-color .14s;
    display: inline-flex;
    align-items: center;
    white-space: nowrap;
}
.vm-tab:hover  { color: rgba(255,255,255,0.85); }
.vm-tab.active { color: #f5c518; border-bottom-color: #f5c518; }

.vm-field-lbl {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .7px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.38);
    margin-bottom: 4px;
}
.vm-field-val {
    font-size: 13px;
    color: rgba(255,255,255,0.80);
    line-height: 1.4;
}

.vm-stat-box {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 10px;
    padding: 12px 14px;
}
.vm-stat-lbl {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .7px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.38);
    margin-bottom: 3px;
}
.vm-stat-val {
    font-size: 22px;
    font-weight: 700;
    line-height: 1;
}

.vm-spinner {
    width: 26px;
    height: 26px;
    border: 3px solid rgba(255,255,255,0.10);
    border-top-color: #f5c518;
    border-radius: 50%;
    animation: vmSpin .7s linear infinite;
}
@keyframes vmSpin { to { transform: rotate(360deg); } }

.vm-doc-card {
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.10);
    border-radius: 10px;
    padding: 12px;
    display: flex;
    flex-direction: column;
    gap: 7px;
    transition: background .13s, border-color .13s;
    min-height: 110px;
}
.vm-doc-card:hover        { background: rgba(255,255,255,0.09); border-color: rgba(255,255,255,0.18); }
.vm-doc-card.vm-uploaded  { border-color: rgba(34,197,94,0.22); background: rgba(34,197,94,0.04); }

.vm-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 8px;
    border-radius: 99px;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
    white-space: nowrap;
}
.vm-pill-done    { background:rgba(34,197,94,0.14);  color:#4ade80; border:1px solid rgba(34,197,94,0.24); }
.vm-pill-missing { background:rgba(245,158,11,0.11); color:#fbbf24; border:1px solid rgba(245,158,11,0.22); }

.vm-type-chip {
    display: inline-block;
    padding: 2px 7px;
    border-radius: 5px;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .5px;
    text-transform: uppercase;
    color: #fff;
}

.vm-dl-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 6px;
    border: 1px solid rgba(245,197,24,0.25);
    background: rgba(245,197,24,0.10);
    color: #f5c518;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all .13s;
    margin-top: auto;
}
.vm-dl-btn:hover {
    background: rgba(245,197,24,0.22);
    border-color: rgba(245,197,24,0.45);
    color: #fde68a;
}

#vm-doc-grid::-webkit-scrollbar       { width: 4px; }
#vm-doc-grid::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.12); border-radius: 4px; }
</style>

{{--
    ══════════════════════════════════════════════════════════════
    FIX: All view-modal JS lives HERE (not in @push('scripts'))
    so these functions are guaranteed to exist when the modal's
    onclick attributes fire, regardless of script-stack order.
    ══════════════════════════════════════════════════════════════
--}}
<script>
/* ── shared micro-helpers (safe to re-declare; same values as index) ── */
(function () {
    /* only define once — index.blade.php may already have defined these */
    if (typeof window._vmHelpersLoaded !== 'undefined') return;
    window._vmHelpersLoaded = true;

    window._vmInitials = function (name) {
        if (!name) return '';
        const parts = name.trim().split(' ');
        return (parts[0][0] + (parts[1]?.[0] ?? '')).toUpperCase();
    };
    window._vmUcfirst = function (s) {
        return s ? s.charAt(0).toUpperCase() + s.slice(1) : '';
    };
    window._vmFmtBytes = function (bytes) {
        if (!bytes || bytes < 1024)  return bytes + ' B';
        if (bytes < 1048576)         return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / 1048576).toFixed(2) + ' MB';
    };
    window._vmCsrf = function () {
        return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    };
    window._vmShowToast = function (msg, type) {
        /* falls back to index's showToast if already defined */
        if (typeof showToast === 'function') { showToast(msg, type); return; }
        alert((type === 'error' ? '✖ ' : '✔ ') + msg);
    };
})();

/* ── module-level state ── */
let currentViewUserId   = null;
let currentViewUserType = 'employee';
const _vmAvatarColors   = ['#1e3a5f','#7c3aed','#0f766e','#b45309','#be185d','#0369a1'];

/* ══════════════════════════════════════════════════════════════
   vmSwitchTab  — switches Info / Documents tabs
══════════════════════════════════════════════════════════════ */
function vmSwitchTab(tab, btn) {
    document.querySelectorAll('.vm-tab').forEach(t => t.classList.remove('active'));
    if (btn) btn.classList.add('active');

    const infoPanel = document.getElementById('vm-tab-info');
    const docsPanel = document.getElementById('vm-tab-docs');
    if (infoPanel) infoPanel.style.display = tab === 'info' ? '' : 'none';
    if (docsPanel) docsPanel.style.display = tab === 'docs' ? '' : 'none';

    if (tab === 'docs' && currentViewUserId) {
        const grid     = document.getElementById('vm-doc-grid');
        const cacheKey = `${currentViewUserType}:${currentViewUserId}`;
        if (grid && grid.dataset.loadedFor !== cacheKey) {
            fetchUserDocuments(currentViewUserId, currentViewUserType);
        }
    }
}

/* ══════════════════════════════════════════════════════════════
   vmResetDocsTab  — clears document tab back to loading state
══════════════════════════════════════════════════════════════ */
function vmResetDocsTab() {
    const badge   = document.getElementById('vm-doc-badge');
    const loading = document.getElementById('vm-doc-loading');
    const grid    = document.getElementById('vm-doc-grid');
    const errEl   = document.getElementById('vm-doc-error');

    if (badge)   badge.textContent = '';
    if (loading) { loading.style.display = 'flex'; loading.innerHTML = '<div class="vm-spinner"></div>Loading documents…'; }
    if (grid)    { grid.style.display = 'none'; grid.innerHTML = ''; delete grid.dataset.loadedFor; }
    if (errEl)   errEl.style.display = 'none';

    ['vm-doc-total','vm-doc-uploaded','vm-doc-missing'].forEach(elId => {
        const el = document.getElementById(elId);
        if (el) el.textContent = '—';
    });
}

/* ══════════════════════════════════════════════════════════════
   fetchUserDocuments  — AJAX load for the Documents tab
══════════════════════════════════════════════════════════════ */
function fetchUserDocuments(userId, userType) {
    userType = userType || 'employee';
    const loading = document.getElementById('vm-doc-loading');
    const grid    = document.getElementById('vm-doc-grid');
    const errEl   = document.getElementById('vm-doc-error');

    if (loading) { loading.style.display = 'flex'; loading.innerHTML = '<div class="vm-spinner"></div>Loading documents…'; }
    if (grid)    grid.style.display = 'none';
    if (errEl)   errEl.style.display = 'none';

    fetch(`/admin/users/${userId}/files?type=${userType}`, {
        headers: {
            'Accept':           'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN':     _vmCsrf(),
        }
    })
    .then(r => r.ok ? r.json() : r.json().then(e => { throw new Error(e.message || `HTTP ${r.status}`); }))
    .then(data => {
        const totalEl    = document.getElementById('vm-doc-total');
        const uploadedEl = document.getElementById('vm-doc-uploaded');
        const missingEl  = document.getElementById('vm-doc-missing');
        const badge      = document.getElementById('vm-doc-badge');

        if (totalEl)    totalEl.textContent    = data.total    ?? '—';
        if (uploadedEl) uploadedEl.textContent = data.uploaded ?? '—';
        if (missingEl)  missingEl.textContent  = data.missing  ?? '—';
        if (badge)      badge.textContent      = `${data.uploaded ?? 0}/${data.total ?? 0}`;

        const typeColors = {
            XLSX:'#22c55e', XLS:'#22c55e',
            DOCX:'#3b82f6', DOC:'#3b82f6',
            PDF: '#ef4444',
        };

        grid.innerHTML = '';
        (data.documents ?? []).forEach(doc => {
            const files = doc.files ?? [];
            const firstFile = files[0] ?? null;
            let ext = firstFile && firstFile.name ? firstFile.name.split('.').pop().toUpperCase() : null;
            const color = ext ? (typeColors[ext] ?? '#6366f1') : null;

            const card = document.createElement('div');
            card.className = `vm-doc-card${doc.uploaded ? ' vm-uploaded' : ''}`;
            if (doc.uploaded) {
                card.style.cursor = 'pointer';
                card.title = 'Click to view all files';
                card.addEventListener('click', () => openVmFilesModal(doc.key, files));
            }

            const checkSvg = `<svg width="8" height="8" fill="none" stroke="currentColor"
                stroke-width="3" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <polyline points="20 6 9 17 4 12"/>
            </svg>`;

            const folderSvg = `<svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                <path d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
            </svg>`;

            card.innerHTML = doc.uploaded ? `
                <div style="display:flex;align-items:center;justify-content:space-between;gap:5px;">
                    <div style="font-size:13px;font-weight:700;color:#fff;">${doc.key}</div>
                    <span class="vm-pill vm-pill-done">${checkSvg} Done</span>
                </div>
                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-top:2px;">
                    <span class="vm-type-chip" style="background:${color}20;color:${color};border:1px solid ${color}40;">
                        ${ext}
                    </span>
                    <span style="display:inline-flex;align-items:center;gap:3px;font-size:10px;
                                 color:rgba(255,255,255,0.5);background:rgba(255,255,255,0.08);
                                 border-radius:99px;padding:2px 7px;">
                        ${folderSvg}
                        ${files.length} file${files.length !== 1 ? 's' : ''}
                    </span>
                </div>
                <div style="font-size:10px;color:rgba(255,255,255,0.28);font-style:italic;margin-top:2px;">
                    Latest: ${firstFile?.created_at ?? ''}
                </div>
                <div style="margin-top:auto;padding-top:6px;font-size:10px;font-weight:600;
                            color:rgba(245,197,24,0.7);display:flex;align-items:center;gap:4px;">
                    <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" viewBox="0 0 24 24">
                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    Click to view all
                </div>
            ` : `
                <div style="display:flex;align-items:center;justify-content:space-between;gap:5px;">
                    <div style="font-size:13px;font-weight:700;color:#fff;">${doc.key}</div>
                    <span class="vm-pill vm-pill-missing">— Missing</span>
                </div>
                <div style="font-size:11px;color:rgba(255,255,255,0.28);font-style:italic;padding:4px 0;">
                    Not yet uploaded
                </div>
            `;
            grid.appendChild(card);
        });

        grid.dataset.loadedFor = `${userType}:${userId}`;
        if (loading) loading.style.display = 'none';
        grid.style.display = 'grid';
    })
    .catch(err => {
        if (loading) loading.style.display = 'none';
        if (errEl) {
            errEl.textContent   = 'Failed to load documents: ' + err.message;
            errEl.style.display = 'block';
        }
    });
}

/* ══════════════════════════════════════════════════════════════
   openViewModal  — main entry point called from user cards
   FIX: type is now ALWAYS passed explicitly from card onclick,
        so admin ID 3 and employee ID 3 never collide.
══════════════════════════════════════════════════════════════ */
function openViewModal(id, type) {
    type = type || 'employee';   // default safe

    /* close any open kebab dropdowns */
    if (typeof closeDropdowns === 'function') closeDropdowns();

    currentViewUserId   = id;
    currentViewUserType = type;

    /* reset fields to "loading" state */
    ['view-name','view-type','view-email','view-phone',
     'view-gender','view-dept','view-position'].forEach(elId => {
        const el = document.getElementById(elId);
        if (el) el.textContent = '…';
    });

    const avatarEl = document.getElementById('view-avatar');
    if (avatarEl) { avatarEl.textContent = '…'; avatarEl.style.background = '#1e3a5f'; }

    const sb = document.getElementById('view-status');
    if (sb) { sb.textContent = '…'; sb.className = 'um-status-badge'; }

    const workBlock = document.getElementById('view-work-fields');
    if (workBlock) workBlock.style.display = 'none';

    vmResetDocsTab();
    vmSwitchTab('info', document.querySelector('.vm-tab[data-tab="info"]'));

    if (typeof openModal === 'function') {
        openModal('viewModal');
    } else {
        /* fallback if openModal from index.blade.php isn't ready yet */
        const modal = document.getElementById('viewModal');
        if (modal) { modal.classList.add('is-open'); document.body.style.overflow = 'hidden'; }
    }

    /* ── AJAX fetch — type is explicit so no ID collision ── */
    fetch(`/admin/users/${id}?type=${type}`, {
        headers: {
            'Accept':           'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN':     _vmCsrf(),
        }
    })
    .then(r => r.ok ? r.json() : r.json().then(e => { throw new Error(e.message || `HTTP ${r.status}`); }))
    .then(d => {
        const set = (elId, val) => {
            const el = document.getElementById(elId);
            if (el) el.textContent = val || '—';
        };

        if (avatarEl) {
            avatarEl.textContent      = _vmInitials(d.full_name);
            avatarEl.style.background = _vmAvatarColors[d.id % _vmAvatarColors.length];
        }

        set('view-name',     d.full_name);
        set('view-type',     _vmUcfirst(d.type));
        set('view-email',    d.email);
        set('view-phone',    d.phone_number);
        set('view-gender',   d.gender ? _vmUcfirst(d.gender) : null);
        set('view-dept',     d.department?.name || d.department);
        set('view-position', d.position);

        if (sb) {
            sb.textContent = _vmUcfirst(d.status);
            sb.className   = 'um-status-badge ' + d.status;
        }

        if (d.type === 'employee' && workBlock) {
            set('view-emp-status', d.employment_status);
            set('view-salary',     d.salary_grade);
            set('view-contract',   d.contract_date);
            set('view-tshirt',     d.tshirt_size);
            workBlock.style.display = '';
        }

        const editBtn = document.getElementById('view-edit-btn');
        if (editBtn) {
            editBtn.onclick = () => {
                if (typeof closeModal === 'function') closeModal('viewModal');
                if (typeof openEditModal === 'function') openEditModal(id, type);
            };
        }
    })
    .catch(err => {
        _vmShowToast('Error loading user: ' + err.message, 'error');
        if (typeof closeModal === 'function') closeModal('viewModal');
        else {
            const modal = document.getElementById('viewModal');
            if (modal) { modal.classList.remove('is-open'); document.body.style.overflow = ''; }
        }
    });
}
</script>
<div id="vm-files-modal-backdrop"
     style="position:fixed;inset:0;background:rgba(0,0,0,0.7);backdrop-filter:blur(4px);
            z-index:99999;display:none;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#0d2461;border:1px solid rgba(255,255,255,0.15);border-radius:14px;
                max-width:480px;width:100%;max-height:80vh;overflow-y:auto;position:relative;">
        <div style="display:flex;align-items:center;justify-content:space-between;
                    padding:18px 20px 14px;border-bottom:1px solid rgba(255,255,255,0.10);">
            <div>
                <div id="vm-files-modal-title"
                     style="font-size:15px;font-weight:700;color:#fff;"></div>
                <div id="vm-files-modal-sub"
                     style="font-size:11px;color:rgba(255,255,255,0.4);margin-top:2px;"></div>
            </div>
            <button onclick="closeVmFilesModal()"
                    style="width:28px;height:28px;border-radius:7px;border:1px solid rgba(255,255,255,0.15);
                           background:rgba(255,255,255,0.07);color:rgba(255,255,255,0.6);
                           cursor:pointer;display:flex;align-items:center;justify-content:center;">
                <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div id="vm-files-modal-body" style="padding:16px 20px 20px;display:flex;flex-direction:column;gap:10px;">
        </div>
    </div>
</div>

<script>
function openVmFilesModal(key, files) {
    const backdrop = document.getElementById('vm-files-modal-backdrop');
    const title    = document.getElementById('vm-files-modal-title');
    const sub      = document.getElementById('vm-files-modal-sub');
    const body     = document.getElementById('vm-files-modal-body');

    title.textContent = key + ' — Uploaded Files';
    sub.textContent   = files.length + ' file' + (files.length !== 1 ? 's' : '') + ' uploaded';
    body.innerHTML    = '';

    if (files.length === 0) {
        body.innerHTML = '<div style="color:rgba(255,255,255,0.35);font-size:13px;text-align:center;padding:20px;">No files uploaded yet.</div>';
    } else {
        const typeColors = { XLSX:'#22c55e', XLS:'#22c55e', DOCX:'#3b82f6', DOC:'#3b82f6', PDF:'#ef4444' };
        files.forEach((file, idx) => {
            const ext   = file.name ? file.name.split('.').pop().toUpperCase() : '—';
            const color = typeColors[ext] ?? '#6366f1';
            const row   = document.createElement('div');
            row.style.cssText = 'background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.10);' +
                'border-radius:10px;padding:12px 14px;display:flex;align-items:center;gap:12px;';
            const editButton = file.can_edit && file.edit_url ? `
                    <button onclick="window.open('${file.edit_url}', '_blank')"
                       style="display:flex;align-items:center;gap:4px;padding:6px 10px;border-radius:7px;
                              border:1px solid rgba(34,197,94,0.35);background:rgba(34,197,94,0.12);
                              color:#86efac;font-size:11px;font-weight:600;cursor:pointer;
                              white-space:nowrap;transition:all .13s;"
                       onmouseover="this.style.background='rgba(34,197,94,0.25)'"
                       onmouseout="this.style.background='rgba(34,197,94,0.12)'">
                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.12 2.12 0 013 3L7 19l-4 1 1-4 12.5-12.5z"/>
                        </svg>
                        Edit
                    </button>
            ` : '';

            row.innerHTML = `
                <div style="width:36px;height:36px;border-radius:8px;background:${color}20;border:1px solid ${color}40;
                            display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <span style="font-size:9px;font-weight:800;color:${color};">${ext}</span>
                </div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:13px;font-weight:600;color:#fff;white-space:nowrap;
                                overflow:hidden;text-overflow:ellipsis;">${file.name ?? '—'}</div>
                    <div style="font-size:10px;color:rgba(255,255,255,0.35);margin-top:2px;">
                        ${file.size ? _vmFmtBytes(parseInt(file.size)) : ''} · ${file.created_at ?? ''}
                    </div>
                </div>
                <div style="display:flex;gap:6px;flex-shrink:0;">
                    ${editButton}
                    <button onclick="openVmPreview('${file.preview_url}', '${file.name}', '${file.collabora_url}')"
                       style="display:flex;align-items:center;gap:4px;padding:6px 10px;border-radius:7px;
                              border:1px solid rgba(99,102,241,0.35);background:rgba(99,102,241,0.12);
                              color:#a5b4fc;font-size:11px;font-weight:600;cursor:pointer;
                              white-space:nowrap;transition:all .13s;"
                       onmouseover="this.style.background='rgba(99,102,241,0.25)'"
                       onmouseout="this.style.background='rgba(99,102,241,0.12)'">
                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        View
                    </button>
                    <a href="${file.download_url}" download
                       style="display:flex;align-items:center;gap:4px;padding:6px 10px;border-radius:7px;
                              border:1px solid rgba(245,197,24,0.25);background:rgba(245,197,24,0.10);
                              color:#f5c518;font-size:11px;font-weight:600;text-decoration:none;
                              white-space:nowrap;transition:all .13s;"
                       onmouseover="this.style.background='rgba(245,197,24,0.22)'"
                       onmouseout="this.style.background='rgba(245,197,24,0.10)'">
                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" viewBox="0 0 24 24">
                            <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        Download
                    </a>
                </div>
            `;
            body.appendChild(row);
        });
    }

    backdrop.style.display = 'flex';
}

function closeVmFilesModal() {
    document.getElementById('vm-files-modal-backdrop').style.display = 'none';
}

document.getElementById('vm-files-modal-backdrop').addEventListener('click', function(e) {
    if (e.target === this) closeVmFilesModal();
});
</script>

<div id="vm-preview-backdrop"
     style="position:fixed;inset:0;background:rgba(0,0,0,0.85);backdrop-filter:blur(6px);
            z-index:999999;display:none;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#0d2461;border:1px solid rgba(255,255,255,0.15);border-radius:14px;
                width:100%;max-width:860px;height:90vh;display:flex;flex-direction:column;overflow:hidden;">
        <div style="display:flex;align-items:center;justify-content:space-between;
                    padding:14px 18px;border-bottom:1px solid rgba(255,255,255,0.10);flex-shrink:0;">
            <div id="vm-preview-title"
                 style="font-size:13px;font-weight:600;color:#fff;white-space:nowrap;
                        overflow:hidden;text-overflow:ellipsis;max-width:80%;"></div>
            <button onclick="closeVmPreview()"
                    style="width:28px;height:28px;border-radius:7px;border:1px solid rgba(255,255,255,0.15);
                           background:rgba(255,255,255,0.07);color:rgba(255,255,255,0.6);
                           cursor:pointer;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5"
                     stroke-linecap="round" viewBox="0 0 24 24">
                    <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>
        <div style="flex:1;position:relative;background:#000;">
            <div id="vm-preview-loading"
                 style="position:absolute;inset:0;display:flex;flex-direction:column;
                        align-items:center;justify-content:center;gap:12px;
                        color:rgba(255,255,255,0.4);font-size:13px;">
                <div class="vm-spinner"></div>
                Loading preview…
            </div>
            <iframe id="vm-preview-iframe"
                    style="width:100%;height:100%;border:none;display:none;"
                    sandbox="allow-scripts allow-same-origin allow-forms allow-popups">
            </iframe>
            <div id="vm-preview-unsupported"
                 style="display:none;position:absolute;inset:0;align-items:center;
                        justify-content:center;flex-direction:column;gap:12px;
                        color:rgba(255,255,255,0.5);font-size:13px;text-align:center;padding:20px;">
                <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5"
                     viewBox="0 0 24 24" style="color:rgba(255,255,255,0.2);">
                    <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                    <polyline points="14 2 14 8 20 8"/>
                </svg>
                <div>Preview not available for this file type.</div>
                <div style="font-size:11px;color:rgba(255,255,255,0.3);">Please download the file to view it.</div>
            </div>
        </div>
    </div>
</div>

<script>
function openVmPreview(url, name) {
    const backdrop     = document.getElementById('vm-preview-backdrop');
    const iframe       = document.getElementById('vm-preview-iframe');
    const title        = document.getElementById('vm-preview-title');
    const loading      = document.getElementById('vm-preview-loading');
    const unsupported  = document.getElementById('vm-preview-unsupported');

    title.textContent      = name;
    iframe.style.display   = 'none';
    loading.style.display  = 'flex';
    unsupported.style.display = 'none';
    backdrop.style.display = 'flex';

    const ext = name ? name.split('.').pop().toLowerCase() : '';
    const officeExts = ['xlsx','xls','docx','doc','pptx','ppt'];
    const imageExts  = ['pdf','jpg','jpeg','png','gif','webp','bmp','svg'];

    const pdfExts = ['pdf'];
    if ((officeExts.includes(ext) || pdfExts.includes(ext)) && (arguments[2] || url)) {
        // Open Office files in Collabora via a new tab (avoids iframe sandbox issues)
        loading.style.display     = 'none';
        unsupported.style.display = 'none';
        backdrop.style.display    = 'none';
        window.open(arguments[2] || url, '_blank');
    } else if (imageExts.includes(ext)) {
        iframe.onload = () => {
            loading.style.display = 'none';
            iframe.style.display  = 'block';
        };
        iframe.src = url;
    } else {
        loading.style.display     = 'none';
        unsupported.style.display = 'flex';
    }
}

function closeVmPreview() {
    const iframe = document.getElementById('vm-preview-iframe');
    iframe.src   = '';
    document.getElementById('vm-preview-backdrop').style.display = 'none';
}

document.getElementById('vm-preview-backdrop').addEventListener('click', function(e) {
    if (e.target === this) closeVmPreview();
});
</script>

