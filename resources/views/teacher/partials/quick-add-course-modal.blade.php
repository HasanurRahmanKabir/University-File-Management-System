<!-- Teacher Quick Add Course Modal -->
<div class="modal fade" id="teacherQuickAddCourseModal" tabindex="-1" aria-hidden="true" style="z-index: 1080;">
    <div class="modal-dialog modal-dialog-centered modal-sm" style="max-width: 420px;">
        <div class="modal-content" style="border: none; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.15);">
            <div class="modal-header" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #fff; border-top-left-radius: 16px; border-top-right-radius: 16px; padding: 1.1rem 1.4rem; border-bottom: none;">
                <h5 class="modal-title" style="color: #fff !important; font-weight: 700; font-size: 1.05rem; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-book"></i> Quick Add Course
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="padding: 1.4rem;">
                <form id="teacherQuickAddForm">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small mb-1">Course Code <span class="text-danger">*</span></label>
                        <input type="text" name="course_code" class="form-control" placeholder="e.g. CSE-101" required maxlength="50">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small mb-1">Course Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Programming" required maxlength="255">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark small mb-1">Semester <span class="text-danger">*</span></label>
                        <select name="semester_id" class="form-select" required>
                            <option value="">Select Semester</option>
                            @foreach(\App\Models\Semester::orderBy('name')->get(['id', 'name']) as $s)
                                <option value="{{ $s->id }}">{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div id="tqa_error" class="text-danger small mb-2" style="display:none;"></div>
                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal"><i class="fas fa-times"></i> Cancel</button>
                        <button type="submit" class="btn btn-success" id="tqa_submit_btn"><i class="fas fa-check-circle"></i> Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .tqa-btn {
        background: #10b981;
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
    .tqa-btn:hover {
        background: rgba(16, 185, 129, 0.12);
        color: #059669;
    }
</style>

<script>
    let tqaTargetSelector = null;
    let tqaParentModal = null;

    function openTeacherQuickAddCourse(targetSelector) {
        tqaTargetSelector = targetSelector;
        tqaParentModal = document.querySelector('.modal.show:not(#teacherQuickAddCourseModal)');
        if (tqaParentModal) {
            bootstrap.Modal.getOrCreateInstance(tqaParentModal).hide();
        }
        document.getElementById('tqa_error').style.display = 'none';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('teacherQuickAddCourseModal')).show();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const tqaEl = document.getElementById('teacherQuickAddCourseModal');
        if (tqaEl) {
            tqaEl.addEventListener('hidden.bs.modal', function() {
                if (tqaParentModal) {
                    bootstrap.Modal.getOrCreateInstance(tqaParentModal).show();
                    tqaParentModal = null;
                }
            });
        }

        const tqaForm = document.getElementById('teacherQuickAddForm');
        if (!tqaForm) return;
        tqaForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            e.stopPropagation();
            const btn = document.getElementById('tqa_submit_btn');
            const errEl = document.getElementById('tqa_error');
            errEl.style.display = 'none';
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Saving...';

            try {
                const res = await fetch("{{ route('teacher.quick-add-course') }}", {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: new FormData(tqaForm)
                });
                const data = await res.json();
                if (!res.ok) {
                    const msg = data.errors ? Object.values(data.errors).flat()[0] : (data.message || 'Validation failed.');
                    errEl.textContent = msg;
                    errEl.style.display = 'block';
                } else {
                    if (tqaTargetSelector) {
                        document.querySelectorAll(tqaTargetSelector).forEach(function(sel) {
                            if (sel.tomselect) {
                                sel.tomselect.addOption({ value: String(data.id), text: data.name });
                                sel.tomselect.setValue(String(data.id));
                            } else {
                                sel.add(new Option(data.name, data.id, true, true));
                                sel.value = data.id;
                            }
                        });
                    }
                    bootstrap.Modal.getInstance(tqaEl).hide();
                    tqaForm.reset();
                }
            } catch (err) {
                errEl.textContent = 'Network error. Please try again.';
                errEl.style.display = 'block';
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-check-circle"></i> Save';
                tqaForm.dataset.submitting = 'false';
            }
        });
    });
</script>
