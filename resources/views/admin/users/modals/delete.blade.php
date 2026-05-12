{{-- ── modals/delete.blade.php ──────────────────────────────────────
     Triggered by: confirmDelete(id, name)
     Submits to:   DELETE /admin/users/{id}  (admin.users.destroy)
     The form action is set dynamically in JS.
──────────────────────────────────────────────────────────────── --}}

<div class="um-modal-backdrop" id="deleteModal">
    <div class="um-modal sm" role="dialog" aria-modal="true" aria-labelledby="deleteModalTitle">

        <div class="um-modal-header">
            <span class="um-modal-title" id="deleteModalTitle">Delete User</span>
            <button class="um-modal-close" onclick="closeModal('deleteModal')" aria-label="Close">&times;</button>
        </div>

        <div class="um-modal-body" style="text-align:center;padding:28px 24px 20px;">

            <div class="um-confirm-icon danger">
                <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                    <path d="M10 11v6M14 11v6"/>
                    <path d="M9 6V4h6v2"/>
                </svg>
            </div>

            <p class="um-confirm-title">Are you sure?</p>
            <p class="um-confirm-message">
                You are about to permanently delete
                <strong id="delete-name" style="color:#1e293b">—</strong>.
                <br>This action <strong style="color:#dc2626">cannot be undone</strong>.
            </p>

        </div>

        <div class="um-modal-footer">
            <button type="button" class="um-btn" onclick="closeModal('deleteModal')">Cancel</button>
            <button type="button" class="um-btn um-btn-danger" onclick="document.getElementById('deleteForm').submit()">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                    <path d="M10 11v6M14 11v6M9 6V4h6v2"/>
                </svg>
                Yes, Delete
            </button>
        </div>

    </div>
</div>
