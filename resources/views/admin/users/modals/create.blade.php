ï»¿{{-- Ã¢â€â‚¬Ã¢â€â‚¬ modals/create.blade.php Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬
     Triggered by: openModal('createModal')
     Submits to:   POST /admin/users  (admin.users.store)
Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬Ã¢â€â‚¬ --}}

@include('admin.users.modals._modal-styles')

{{-- Wide create modal override --}}
<style>
#createModal .um-modal {
    max-width: 860px;
}
#createModal .um-form-grid {
    grid-template-columns: 1fr 1fr 1fr;
}
</style>

<div class="um-modal-backdrop" id="createModal">
    <div class="um-modal" role="dialog" aria-modal="true" aria-labelledby="createModalTitle">

        <div class="um-modal-header">
            <span class="um-modal-title" id="createModalTitle">Add New User</span>
            <button class="um-modal-close" onclick="closeModal('createModal')" aria-label="Close">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin.users.store') }}" id="createForm" novalidate>
            @csrf

            <div class="um-modal-body">

                {{-- Validation errors --}}
                @if($errors->any())
                    <div style="background:rgba(220,38,38,0.15);border:1px solid rgba(248,113,113,0.35);border-radius:8px;padding:10px 14px;margin-bottom:16px;font-size:12px;color:#fca5a5;">
                        <ul style="margin:0;padding-left:16px;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Section: Account Information --}}
                <p class="um-modal-section-label" style="margin-bottom:12px;">Account Information</p>
                <div class="um-form-grid">

                    <div class="um-form-group" style="grid-column: span 2;">
                        <label class="um-form-label" for="c-full-name">Full Name <span style="color:#fca5a5">*</span></label>
                        <input class="um-form-input {{ $errors->has('full_name') ? 'is-invalid' : '' }}"
                               type="text" id="c-full-name" name="full_name"
                               value="{{ old('full_name') }}" placeholder="e.g. Juan Dela Cruz" required>
                        @error('full_name') <span class="um-invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="um-form-group">
                        <label class="um-form-label" for="c-type">User Type <span style="color:#fca5a5">*</span></label>
                        <select class="um-form-select {{ $errors->has('type') ? 'is-invalid' : '' }}"
                                id="c-type" name="type" required>
                            <option value="employee" {{ old('type', 'employee') === 'employee' ? 'selected' : '' }}>Employee</option>
                            <option value="admin"    {{ old('type') === 'admin'    ? 'selected' : '' }}>Administrator</option>
                        </select>
                        @error('type') <span class="um-invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="um-form-group">
                        <label class="um-form-label" for="c-email">Email</label>
                        <input class="um-form-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                               type="email" id="c-email" name="email"
                               value="{{ old('email') }}" placeholder="e.g. juan@psa.gov.ph">
                        @error('email') <span class="um-invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="um-form-group">
                        <label class="um-form-label" for="c-phone">Phone Number</label>
                        <input class="um-form-input" type="text" id="c-phone"
                               name="phone_number" value="{{ old('phone_number') }}" placeholder="e.g. 09181234567">
                    </div>

                    <div class="um-form-group">
                        <label class="um-form-label" for="c-gender">Gender</label>
                        <select class="um-form-select" id="c-gender" name="gender">
                            <option value="">— select —</option>
                            <option value="male"   {{ old('gender')==='male'   ? 'selected' : '' }}>Male</option>
                            <option value="female" {{ old('gender')==='female' ? 'selected' : '' }}>Female</option>
                            <option value="other"  {{ old('gender')==='other'  ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>

                    <div class="um-form-group">
                        <label class="um-form-label" for="c-dept">Department</label>
                        <select class="um-form-select" id="c-dept" name="department_id"
                                onchange="filterCreatePositions(this.value)">
                            <option value="">— select —</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id')==$dept->id ? 'selected' : '' }}>
                                    {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="um-form-group">
                        <label class="um-form-label" for="c-status">Status <span style="color:#fca5a5">*</span></label>
                        <select class="um-form-select {{ $errors->has('status') ? 'is-invalid' : '' }}"
                                id="c-status" name="status" required>
                            <option value="active"   {{ old('status','active')==='active'   ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status')==='inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status') <span class="um-invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="um-form-group">
                        <label class="um-form-label" for="c-password">Password <span style="color:#fca5a5">*</span></label>
                        <input class="um-form-input {{ $errors->has('password') ? 'is-invalid' : '' }}"
                               type="password" id="c-password" name="password"
                               placeholder="Min. 8 characters" required>
                        @error('password') <span class="um-invalid-feedback">{{ $message }}</span> @enderror
                    </div>

                    <div class="um-form-group">
                        <label class="um-form-label" for="c-password-confirm">Confirm Password <span style="color:#fca5a5">*</span></label>
                        <input class="um-form-input" type="password" id="c-password-confirm"
                               name="password_confirmation" placeholder="Repeat password" required>
                    </div>

                </div>

                {{-- Section: Work Details Ã¢â‚¬â€ always visible for both admin and employee --}}
                <div class="um-modal-section">
                    <p class="um-modal-section-label">Work Details</p>
                    <div class="um-form-grid">

                        <div class="um-form-group" style="grid-column: span 2;">
                            <label class="um-form-label" for="c-position">Position</label>
                            <select class="um-form-input" id="c-position" name="position">
                                <option value="">— select department first —</option>
                            </select>
                        </div>

                        <div class="um-form-group">
                            <label class="um-form-label" for="c-emp-status">Employment Status</label>
                            <select class="um-form-select" id="c-emp-status" name="employment_status">
                                <option value="">— select —</option>
                                <option value="Permanent"   {{ old('employment_status') === 'Permanent'   ? 'selected' : '' }}>Permanent</option>
                                <option value="Contractual" {{ old('employment_status') === 'Contractual' ? 'selected' : '' }}>Contractual</option>
                                <option value="COSW"        {{ old('employment_status') === 'COSW'        ? 'selected' : '' }}>COSW</option>
                                <option value="JO"          {{ old('employment_status') === 'JO'          ? 'selected' : '' }}>JO</option>
                                <option value="BRAP COSWs"  {{ old('employment_status') === 'BRAP COSWs'  ? 'selected' : '' }}>BRAP COSWs</option>
                                <option value="DVSS"        {{ old('employment_status') === 'DVSS'        ? 'selected' : '' }}>DVSS</option>
                            </select>
                        </div>

                        <div class="um-form-group">
                            <label class="um-form-label" for="c-salary">Salary Grade</label>
                            <input class="um-form-input" type="text" id="c-salary"
                                   name="salary_grade" value="{{ old('salary_grade') }}"
                                   placeholder="e.g. SG-22">
                        </div>

                        <div class="um-form-group">
                            <label class="um-form-label" for="c-contract">Contract Date</label>
                            <input class="um-form-input" type="date" id="c-contract"
                                   name="contract_date" value="{{ old('contract_date') }}">
                        </div>

                        <div class="um-form-group">
                            <label class="um-form-label" for="c-tshirt">T-Shirt Size</label>
                            <select class="um-form-select" id="c-tshirt" name="tshirt_size">
                                <option value="">— select —</option>
                                @foreach(['XS','S','M','L','XL','2XL','3XL'] as $size)
                                    <option value="{{ $size }}" {{ old('tshirt_size') === $size ? 'selected' : '' }}>{{ $size }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="um-form-group" style="grid-column: span 2;">
                            <label class="um-form-label" for="c-allergy">Allergies</label>
                            <input class="um-form-input" type="text" id="c-allergy"
                                   name="allergy" value="{{ old('allergy') }}"
                                   placeholder="e.g. Peanuts, Shellfish, None">
                        </div>

                    </div>
                </div>

            </div>{{-- /.um-modal-body --}}

            <div class="um-modal-footer">
                <button type="button" class="um-btn" onclick="closeModal('createModal')">Cancel</button>
                <button type="submit" class="um-btn um-btn-primary">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                    Create User
                </button>
            </div>
        </form>

    </div>
</div>

<script>
function toggleCreateType(type) {
    const adminLabel = document.getElementById('type-admin-label');
    const empLabel   = document.getElementById('type-employee-label');

    if (type === 'admin') {
        adminLabel.style.cssText = 'display:block;padding:9px;font-size:13px;font-weight:600;background:rgba(30,58,95,0.85);color:#fff;transition:all .15s;';
        empLabel.style.cssText   = 'display:block;padding:9px;font-size:13px;font-weight:600;background:rgba(255,255,255,0.06);color:rgba(255,255,255,0.5);transition:all .15s;';
    } else {
        adminLabel.style.cssText = 'display:block;padding:9px;font-size:13px;font-weight:600;background:rgba(255,255,255,0.06);color:rgba(255,255,255,0.5);transition:all .15s;';
        empLabel.style.cssText   = 'display:block;padding:9px;font-size:13px;font-weight:600;background:rgba(30,58,95,0.85);color:#fff;transition:all .15s;';
    }
}

@if($errors->any() && old('_token'))
    document.addEventListener('DOMContentLoaded', () => openModal('createModal'));
@endif

// Positions data keyed by department_id
const createPositions = {!! json_encode($positions->groupBy('department_id')->map(fn($grp) => $grp->pluck('name'))) !!};

function filterCreatePositions(deptId) {
    const sel = document.getElementById('c-position');
    const old  = sel.dataset.old || '';
    sel.innerHTML = '';

    if (!deptId || !createPositions[deptId]) {
        sel.innerHTML = '<option value="">— select department first —</option>';
        return;
    }

    sel.innerHTML = '<option value="">— select position —</option>';
    (createPositions[deptId] || []).forEach(name => {
        const opt = document.createElement('option');
        opt.value = name;
        opt.textContent = name;
        if (name === old) opt.selected = true;
        sel.appendChild(opt);
    });
}

// Restore state on page reload with validation errors
document.addEventListener('DOMContentLoaded', () => {
    const deptSel = document.getElementById('c-dept');
    const posSel  = document.getElementById('c-position');
    @if(old('position'))
    posSel.dataset.old = {!! json_encode(old('position')) !!};
    @endif
    if (deptSel.value) filterCreatePositions(deptSel.value);
});
</script>

