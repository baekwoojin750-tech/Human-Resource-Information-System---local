{{--
    Shared modal styles — included once by the first modal partial (create.blade.php).
    All modals on this page reuse these classes.
--}}
<style>
/* ── Backdrop ──────────────────────────────────────────────────── */
.um-modal-backdrop {
    display: none !important;
    position: fixed !important;
    inset: 0;
    background: rgba(4, 10, 30, 0.55);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    z-index: 9000;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-y: auto;
}
.um-modal-backdrop.is-open {
    display: flex !important;
}

/* ── Panel ─────────────────────────────────────────────────────── */
.um-modal {
    background: rgba(13, 36, 97, 0.55);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.14);
    border-radius: 16px;
    box-shadow:
        0 8px 32px rgba(0, 0, 0, 0.45),
        inset 0 1px 0 rgba(255, 255, 255, 0.10);
    width: 100%;
    max-width: 560px;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    animation: modalIn .2s ease;
}

.um-modal.sm { max-width: 420px; }

@keyframes modalIn {
    from { opacity: 0; transform: translateY(14px) scale(.97); }
    to   { opacity: 1; transform: translateY(0)    scale(1); }
}

/* ── Header ────────────────────────────────────────────────────── */
.um-modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 22px 16px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.10);
    flex-shrink: 0;
}

.um-modal-title {
    font-size: 16px;
    font-weight: 700;
    color: #ffffff;
}

.um-modal-close {
    width: 30px;
    height: 30px;
    border-radius: 6px;
    border: none;
    background: rgba(255, 255, 255, 0.07);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    color: rgba(255, 255, 255, 0.5);
    font-size: 18px;
    transition: background .12s, color .12s;
}
.um-modal-close:hover {
    background: rgba(255, 255, 255, 0.15);
    color: #ffffff;
}

/* ── Body ──────────────────────────────────────────────────────── */
.um-modal-body {
    padding: 20px 22px;
    overflow-y: auto;
    flex: 1;
}

/* custom scrollbar to match theme */
.um-modal-body::-webkit-scrollbar { width: 5px; }
.um-modal-body::-webkit-scrollbar-track { background: transparent; }
.um-modal-body::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 99px; }

/* ── Footer ────────────────────────────────────────────────────── */
.um-modal-footer {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 8px;
    padding: 14px 22px;
    border-top: 1px solid rgba(255, 255, 255, 0.10);
    flex-shrink: 0;
}

/* ── Form elements ─────────────────────────────────────────────── */
.um-form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.um-form-group {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.um-form-group.full { grid-column: 1 / -1; }

.um-form-label {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .06em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.90);
}

.um-form-input,
.um-form-select {
    padding: 9px 12px;
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 8px;
    font-size: 13px;
    color: #ffffff;
    background: rgba(255, 255, 255, 0.08);
    outline: none;
    transition: border-color .15s, background .15s, box-shadow .15s;
    width: 100%;
}

.um-form-input::placeholder { color: rgba(255, 255, 255, 0.28); }

.um-form-select option,
select.um-form-input option { background: #0d2461; color: #fff; }

.um-form-input:focus,
.um-form-select:focus {
    border-color: rgba(245, 197, 24, 0.6);
    background: rgba(255, 255, 255, 0.13);
    box-shadow: 0 0 0 3px rgba(245, 197, 24, 0.12);
}

.um-form-input.is-invalid,
.um-form-select.is-invalid { border-color: #f87171; }

.um-invalid-feedback {
    font-size: 11px;
    color: #fca5a5;
    margin-top: 2px;
}

/* ── Type badge (in edit modal header) ────────────────────────── */
.um-type-badge {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 700;
    background: rgba(245, 197, 24, 0.18);
    color: #f5c518;
    margin-left: 8px;
    vertical-align: middle;
}

/* ── Section divider inside modal ─────────────────────────────── */
.um-modal-section {
    margin-top: 16px;
    padding-top: 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.09);
}

.um-modal-section-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .1em;
    text-transform: uppercase;
    color: rgba(245, 197, 24, 0.7);
    margin-bottom: 12px;
}

/* ── Buttons ───────────────────────────────────────────────────── */
.um-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 9px 18px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    border: 1px solid rgba(255, 255, 255, 0.18);
    background: rgba(255, 255, 255, 0.08);
    color: rgba(255, 255, 255, 0.75);
    transition: background .12s, border-color .12s, color .12s;
}
.um-btn:hover {
    background: rgba(255, 255, 255, 0.14);
    border-color: rgba(255, 255, 255, 0.28);
    color: #fff;
}

.um-btn-primary {
    background: rgba(30, 58, 95, 0.85);
    color: #fff;
    border-color: rgba(255, 255, 255, 0.20);
}
.um-btn-primary:hover {
    background: rgba(22, 45, 74, 0.95);
    border-color: rgba(245, 197, 24, 0.40);
}

.um-btn-danger {
    background: rgba(220, 38, 38, 0.80);
    color: #fff;
    border-color: rgba(248, 113, 113, 0.30);
}
.um-btn-danger:hover {
    background: rgba(185, 28, 28, 0.95);
    border-color: rgba(248, 113, 113, 0.50);
}

.um-btn-warning {
    background: rgba(245, 158, 11, 0.80);
    color: #fff;
    border-color: rgba(252, 211, 77, 0.30);
}
.um-btn-warning:hover {
    background: rgba(217, 119, 6, 0.95);
    border-color: rgba(252, 211, 77, 0.50);
}

/* ── View modal: info rows ─────────────────────────────────────── */
.um-view-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: rgba(245, 197, 24, 0.18);
    border: 2px solid rgba(245, 197, 24, 0.35);
    color: #f5c518;
    font-size: 20px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.um-view-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.um-view-info-item { display: flex; flex-direction: column; gap: 3px; }

.um-view-info-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .07em;
    text-transform: uppercase;
    color: rgba(255, 255, 255, 0.40);
}

.um-view-info-value {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.88);
    font-weight: 500;
}

/* ── Confirm modal icon circle ─────────────────────────────────── */
.um-confirm-icon {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 16px;
    flex-shrink: 0;
}
.um-confirm-icon.danger  {
    background: rgba(220, 38, 38, 0.18);
    color: #fca5a5;
    border: 1px solid rgba(220, 38, 38, 0.30);
}
.um-confirm-icon.warning {
    background: rgba(245, 158, 11, 0.18);
    color: #fcd34d;
    border: 1px solid rgba(245, 158, 11, 0.30);
}

.um-confirm-title {
    font-size: 16px;
    font-weight: 700;
    color: #ffffff;
    text-align: center;
    margin-bottom: 8px;
}

.um-confirm-message {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.60);
    text-align: center;
    line-height: 1.6;
}

.um-confirm-message strong { color: rgba(255, 255, 255, 0.90); }

/* ── Validation error box ──────────────────────────────────────── */
.um-modal-body [style*="background:#fef2f2"] {
    background: rgba(220, 38, 38, 0.15) !important;
    border-color: rgba(248, 113, 113, 0.35) !important;
    color: #fca5a5 !important;
}

@media (max-width: 480px) {
    .um-form-grid { grid-template-columns: 1fr; }
    .um-view-info-grid { grid-template-columns: 1fr; }
    .um-modal { border-radius: 12px; }
}
</style>
