<!-- Reusable Quick Add Modal -->
<div class="modal fade" id="quickAddModal" tabindex="-1" aria-hidden="true" style="z-index: 1080;">
    <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 420px;">
        <div class="modal-content premium">
            <div class="modal-head" style="background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%); color: #fff;">
                <h5 class="modal-title" id="quickAddTitle" style="color: #fff !important;"><i class="fas fa-plus-circle"></i> Quick Add</h5>
                <button type="button" class="close-btn" data-bs-dismiss="modal"><i class="fas fa-xmark"></i></button>
            </div>
            <div class="modal-body-content">
                <form id="quickAddForm">
                    @csrf
                    <input type="hidden" name="type" id="qa_type">
                    <div id="qa_fields"></div>
                    <div id="qa_error" class="text-danger small mb-2" style="display:none;"></div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-ghost" data-bs-dismiss="modal"><i class="fas fa-times"></i> Cancel</button>
                        <button type="submit" class="btn btn-primary" id="qa_submit_btn"><i class="fas fa-check-circle"></i> Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .quick-add-btn {
        background: var(--primary, #6366f1);
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 2px 8px;
        font-size: 0.72rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s ease;
        margin-left: 6px;
        display: inline-flex;
        align-items: center;
        gap: 3px;
    }
    .quick-add-btn:hover {
        background: rgba(99, 102, 241, 0.1);
        color: var(--primary, #6366f1);
    }
</style>

<script>
    let qaTargetSelector = null;
    let qaParentModal = null;
    let qaStack = [];

    function openQuickAdd(type, targetSelector, isNested = false, isRestore = false) {
        if (isNested) {
            const curForm = document.getElementById('quickAddForm');
            const savedValues = {};
            if (curForm) {
                new FormData(curForm).forEach((v, k) => { savedValues[k] = v; });
            }
            qaStack.push({ type: document.getElementById('qa_type').value, targetSelector: qaTargetSelector, savedValues });
        } else if (!isRestore) {
            qaStack = [];
            qaParentModal = document.querySelector('.modal.show:not(#quickAddModal)');
            if (qaParentModal) {
                bootstrap.Modal.getOrCreateInstance(qaParentModal).hide();
            }
        }
        qaTargetSelector = targetSelector;
        document.getElementById('qa_type').value = type;
        document.getElementById('qa_error').style.display = 'none';
        const titleEl = document.getElementById('quickAddTitle');
        const fieldsEl = document.getElementById('qa_fields');

        if (type === 'department') {
            titleEl.innerHTML = '<i class="fas fa-building"></i> Quick Add Department';
            fieldsEl.innerHTML = `
                <div class="form-group"><label class="form-label">Department Name <span class="text-danger">*</span></label><input type="text" name="name" class="form-input" placeholder="e.g. Computer Science" required maxlength="255"></div>
                <div class="form-group"><label class="form-label">Short Code <span class="text-danger">*</span></label><input type="text" name="code" class="form-input" placeholder="e.g. CSE" required maxlength="50"></div>
            `;
        } else if (type === 'semester') {
            titleEl.innerHTML = '<i class="fas fa-calendar-alt"></i> Quick Add Semester';
            fieldsEl.innerHTML = `
                <div class="form-group"><label class="form-label">Semester Name <span class="text-danger">*</span></label><input type="text" name="name" class="form-input" placeholder="e.g. Spring 2026" required maxlength="255"></div>
            `;
        } else if (type === 'category') {
            titleEl.innerHTML = '<i class="fas fa-folder-plus"></i> Quick Add Category';
            fieldsEl.innerHTML = `
                <div class="form-group"><label class="form-label">Category Name <span class="text-danger">*</span></label><input type="text" name="name" class="form-input" placeholder="e.g. Major" required maxlength="255"></div>
                <div class="form-group"><label class="form-label">Description <span class="text-danger">*</span></label><input type="text" name="description" class="form-input" placeholder="Short description" required maxlength="500"></div>
            `;
        } else if (type === 'subcategory') {
            titleEl.innerHTML = '<i class="fas fa-tags"></i> Quick Add Subcategory';
            const deptOpts = `<option value="">Select Department</option>@foreach(\App\Models\Department::orderBy('name')->get(['id', 'name']) as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach`;
            fieldsEl.innerHTML = `
                <div class="form-group"><label class="form-label">Department <span class="text-danger">*</span> <button type="button" class="quick-add-btn" onclick="openQuickAdd('department', '#qa_fields select[name=department_id]', true)"><i class="fas fa-plus"></i> Add</button></label><select name="department_id" class="form-select" required>${deptOpts}</select></div>
                <div class="form-group"><label class="form-label">Subcategory Name <span class="text-danger">*</span></label><input type="text" name="name" class="form-input" placeholder="e.g. Software Engineering" required maxlength="255"></div>
            `;
        } else if (type === 'course') {
            titleEl.innerHTML = '<i class="fas fa-book"></i> Quick Add Course';
            const semOpts = `<option value="">Select Semester</option>@foreach(\App\Models\Semester::orderBy('name')->get(['id', 'name']) as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach`;
            fieldsEl.innerHTML = `
                <div class="form-group"><label class="form-label">Course Code <span class="text-danger">*</span></label><input type="text" name="course_code" class="form-input" placeholder="e.g. CSE-101" required maxlength="50"></div>
                <div class="form-group"><label class="form-label">Course Title <span class="text-danger">*</span></label><input type="text" name="title" class="form-input" placeholder="e.g. Programming" required maxlength="255"></div>
                <div class="form-group"><label class="form-label">Semester <span class="text-danger">*</span> <button type="button" class="quick-add-btn" onclick="openQuickAdd('semester', '#qa_fields select[name=semester_id]', true)"><i class="fas fa-plus"></i> Add</button></label><select name="semester_id" class="form-select" required>${semOpts}</select></div>
            `;
        }

        if (typeof TomSelect !== 'undefined') {
            fieldsEl.querySelectorAll('select').forEach(function(s) {
                const emptyOpt = s.querySelector('option[value=""]');
                const ph = emptyOpt ? emptyOpt.textContent : 'Select...';
                if (emptyOpt) emptyOpt.remove();
                const ts = new TomSelect(s, { maxOptions: 500, placeholder: ph });
                ts.clear(true);
                if (ts.control_input) {
                    ts.control_input.placeholder = ph;
                    ts.control_input.style.cssText = 'min-width: 150px !important; opacity: 1 !important; color: #64748b !important; font-size: 0.9rem !important; display: inline-block !important;';
                }
            });
        }

        bootstrap.Modal.getOrCreateInstance(document.getElementById('quickAddModal')).show();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const qaEl = document.getElementById('quickAddModal');
        if (qaEl) {
            qaEl.addEventListener('hidden.bs.modal', function() {
                if (qaParentModal) {
                    bootstrap.Modal.getOrCreateInstance(qaParentModal).show();
                    qaParentModal = null;
                }
            });
        }

        const qaForm = document.getElementById('quickAddForm');
        if (!qaForm) return;
        qaForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            e.stopPropagation();
            const btn = document.getElementById('qa_submit_btn');
            const errEl = document.getElementById('qa_error');
            errEl.style.display = 'none';
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Saving...';

            try {
                const res = await fetch("{{ route('admin.quick-add') }}", {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: new FormData(qaForm)
                });
                const data = await res.json();
                if (!res.ok) {
                    const msg = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Validation failed.');
                    errEl.textContent = msg;
                    errEl.style.display = 'block';
                } else {
                    if (qaStack.length > 0) {
                        const prev = qaStack.pop();
                        const nestedTarget = qaTargetSelector;
                        openQuickAdd(prev.type, prev.targetSelector, false, true);
                        // Restore previous form values and select the newly added item
                        Object.keys(prev.savedValues || {}).forEach(function(k) {
                            if (k === '_token' || k === 'type') return;
                            const el = qaForm.querySelector('[name="' + k + '"]');
                            if (el) el.value = prev.savedValues[k];
                        });
                        if (nestedTarget) {
                            const newSel = document.querySelector(nestedTarget);
                            if (newSel) {
                                if (newSel.tomselect) {
                                    newSel.tomselect.addOption({ value: String(data.id), text: data.name });
                                    newSel.tomselect.setValue(String(data.id));
                                } else {
                                    newSel.add(new Option(data.name, data.id, true, true));
                                    newSel.value = data.id;
                                }
                            }
                        }
                        qaTargetSelector = prev.targetSelector;
                    } else {
                        if (qaTargetSelector) {
                            document.querySelectorAll(qaTargetSelector).forEach(function(sel) {
                                const val = (sel.name === 'semester') ? data.name : data.id;
                                if (sel.tomselect) {
                                    sel.tomselect.addOption({ value: String(val), text: data.name });
                                    sel.tomselect.setValue(String(val));
                                } else {
                                    const opt = new Option(data.name, val, true, true);
                                    sel.add(opt);
                                    sel.value = val;
                                }
                            });
                        }
                        bootstrap.Modal.getInstance(document.getElementById('quickAddModal')).hide();
                        qaForm.reset();
                    }
                }
            } catch (err) {
                errEl.textContent = 'Network error. Please try again.';
                errEl.style.display = 'block';
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check-circle"></i> Save';
                qaForm.dataset.submitting = 'false';
            }
        });
    });
</script>
