{{-- ── modals/toggle-status.blade.php ──────────────────────────────
     Triggered by: toggleStatus(id, newStatus, name)
     Submits to:   PATCH /admin/users/{id}/status  (admin.users.toggleStatus)
     The form action + hidden status value are set dynamically in JS.
──────────────────────────────────────────────────────────────── --}}

<div class="um-modal-backdrop" id="toggleStatusModal">
    <div class="um-modal sm" role="dialog" aria-modal="true" aria-labelledby="toggleStatusModalTitle">

        <div class="um-modal-header">
            <span class="um-modal-title" id="toggleStatusModalTitle">Change User Status</span>
            <button class="um-modal-close" onclick="closeModal('toggleStatusModal')" aria-label="Close">&times;</button>
        </div>

        <div class="um-modal-body" style="text-align:center;padding:28px 24px 20px;">

            <div class="um-confirm-icon warning">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
            </div>

            <p class="um-confirm-title" style="text-transform:capitalize">
                Confirm <span id="ts-action">—</span>
            </p>
            <p class="um-confirm-message">
                Are you sure you want to <strong id="ts-action-repeat" style="color:#1e293b">—</strong>
                the account of <strong id="ts-name" style="color:#1e293b">—</strong>?
            </p>

        </div>

        <div class="um-modal-footer">
            <button type="button" class="um-btn" onclick="closeModal('toggleStatusModal')">Cancel</button>
            <button type="button" class="um-btn um-btn-warning"
                    onclick="syncAndSubmitToggle()">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="9 11 12 14 22 4"/>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
                Confirm
            </button>
        </div>

    </div>
</div>

@push('scripts')
<script>
/* Keep the secondary "ts-action-repeat" span in sync when modal opens */
const _tsObserver = new MutationObserver(() => {
    const el = document.getElementById('ts-action');
    const repeat = document.getElementById('ts-action-repeat');
    if (el && repeat) repeat.textContent = el.textContent;
});
document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('ts-action');
    if (el) _tsObserver.observe(el, { childList: true, characterData: true, subtree: true });
});

function syncAndSubmitToggle() {
    document.getElementById('toggleStatusForm').submit();
}
</script>
@endpush
