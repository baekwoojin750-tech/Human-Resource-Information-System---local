{{-- modals/edit.blade.php --}}
<div class="um-modal-backdrop" id="editModal">
    <div class="um-modal" role="dialog" aria-modal="true" aria-labelledby="editModalTitle"
         style="max-width:860px;width:100%;display:flex;flex-direction:column;max-height:92vh;">

        <div class="um-modal-header" style="flex-shrink:0;">
            <span class="um-modal-title" id="editModalTitle">
                Edit User
                <span class="um-type-badge" id="edit-type-badge" style="margin-left:8px;">—</span>
            </span>
            <button class="um-modal-close" onclick="closeModal('editModal')" aria-label="Close">&times;</button>
        </div>

        <form method="POST" id="editForm" novalidate style="display:flex;flex-direction:column;flex:1;min-height:0;">
            @csrf @method('PUT')

            <div class="um-modal-body" style="flex:1;overflow-y:auto;padding:20px 24px;">

                {{-- Two-column landscape grid --}}
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px 20px;">

                    {{-- Left column --}}
                    <div style="display:flex;flex-direction:column;gap:12px;">

                        <div class="um-form-group">
                            <label class="um-form-label">Full Name <span style="color:#dc2626">*</span></label>
                            <input class="um-form-input" type="text" name="full_name" placeholder="Full name" required>
                        </div>

                        <div class="um-form-group">
                            <label class="um-form-label">Email</label>
                            <input class="um-form-input" type="email" name="email" placeholder="optional">
                        </div>

                        <div class="um-form-group">
                            <label class="um-form-label">Phone Number</label>
                            <input class="um-form-input" type="text" name="phone_number" placeholder="optional">
                        </div>

                        <div class="um-form-group">
                            <label class="um-form-label">Gender</label>
                            <select class="um-form-select" name="gender">
                                <option value="">— select —</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="um-form-group">
                            <label class="um-form-label">Status <span style="color:#dc2626">*</span></label>
                            <select class="um-form-select" name="status" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <div style="border-top:1px solid rgba(255,255,255,0.08);padding-top:12px;margin-top:4px;">
                            <p class="um-modal-section-label" style="margin-bottom:10px;">Change Password <span style="font-size:10px;color:#94a3b8;font-weight:400;text-transform:none;letter-spacing:0;">(leave blank to keep current)</span></p>
                            <div class="um-form-group" style="margin-bottom:10px;">
                                <label class="um-form-label">New Password</label>
                                <input class="um-form-input" type="password" name="password" placeholder="Min. 8 characters">
                            </div>
                            <div class="um-form-group">
                                <label class="um-form-label">Confirm Password</label>
                                <input class="um-form-input" type="password" name="password_confirmation" placeholder="Repeat password">
                            </div>
                        </div>

                    </div>

                    {{-- Right column --}}
                    <div style="display:flex;flex-direction:column;gap:12px;">

                        <div class="um-form-group">
                            <label class="um-form-label">Department</label>
                            <select class="um-form-select" name="department_id" onchange="filterEditPositions(this.value)">
                                <option value="">— select —</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="um-form-group">
                            <label class="um-form-label">Position</label>
                            <select class="um-form-select" id="e-position" name="position">
                                <option value="">— select department first —</option>
                            </select>
                        </div>

                        {{-- Employee-only fields --}}
                        <div id="edit-employee-fields" style="display:none;flex-direction:column;gap:12px;">
                            <div style="border-top:1px solid rgba(255,255,255,0.08);padding-top:12px;">
                                <p class="um-modal-section-label" style="margin-bottom:10px;">Employee Details</p>
                            </div>

                            <div class="um-form-group">
                                <label class="um-form-label">Employment Status</label>
                                <input class="um-form-input" type="text" name="employment_status" placeholder="e.g. Regular, Contractual">
                            </div>

                            <div class="um-form-group">
                                <label class="um-form-label">Salary Grade</label>
                                <input class="um-form-input" type="text" name="salary_grade" placeholder="e.g. SG-15">
                            </div>

                            <div class="um-form-group">
                                <label class="um-form-label">Contract Date</label>
                                <input class="um-form-input" type="date" name="contract_date">
                            </div>

                            <div class="um-form-group">
                                <label class="um-form-label">T-Shirt Size</label>
                                <select class="um-form-select" name="tshirt_size">
                                    <option value="">— select —</option>
                                    @foreach(['XS','S','M','L','XL','2XL','3XL'] as $size)
                                        <option value="{{ $size }}">{{ $size }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="um-form-group">
                                <label class="um-form-label">Allergies</label>
                                <input class="um-form-input" type="text" name="allergy" placeholder="e.g. Peanuts, Shellfish, None">
                            </div>
                        </div>

                    </div>
                </div>
            </div>{{-- /.um-modal-body --}}

            <div class="um-modal-footer" style="flex-shrink:0;">
                <button type="button" class="um-btn" onclick="closeModal('editModal')">Cancel</button>
                <button type="submit" class="um-btn um-btn-primary">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Save Changes
                </button>
            </div>
        </form>

    </div>
</div>

<script>
const editPositions = {!! json_encode($positions->groupBy('department_id')->map(fn($grp) => $grp->pluck('name'))) !!};

function filterEditPositions(deptId, selectedValue) {
    const sel = document.getElementById('e-position');
    sel.innerHTML = '';
    if (!deptId || !editPositions[deptId]) {
        sel.innerHTML = '<option value="">— select department first —</option>';
        return;
    }
    sel.innerHTML = '<option value="">— select position —</option>';
    (editPositions[deptId] || []).forEach(name => {
        const opt = document.createElement('option');
        opt.value = name;
        opt.textContent = name;
        if (selectedValue && name === selectedValue) opt.selected = true;
        sel.appendChild(opt);
    });
}
</script>

