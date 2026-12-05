@extends('layouts.admin')
@section('title', 'Subcategories - Admin Dashboard')
@section('page-title', 'Subcategories')
@section('breadcrumb', 'Subcategories')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<style>
    /* Ensure TomSelect perfectly matches the standard form-select design */
    .ts-wrapper.form-select {
        padding: 0 !important;
        border: none !important;
        background: transparent !important;
        box-shadow: none !important;
    }
    .ts-control {
        border: 1.5px solid var(--border) !important;
        border-radius: var(--radius-md) !important;
        background: var(--bg-input) !important;
        color: var(--text-body) !important;
        font-size: 0.85rem !important;
        padding: 9px 13px !important;
        min-height: 42px !important;
        box-shadow: var(--shadow-sm) !important;
        display: flex;
        align-items: center;
        transition: all var(--duration-base) var(--ease);
    }
    .ts-wrapper.focus .ts-control {
        border-color: var(--primary) !important;
        box-shadow: 0 0 0 3px var(--primary-glow) !important;
        background: white !important;
        outline: none !important;
    }
    /* TomSelect Placeholders */
    
    .ts-dropdown {
        border: 1px solid var(--border) !important;
        border-radius: var(--radius-md) !important;
        background-color: white !important;
        box-shadow: var(--shadow-md) !important;
        z-index: 9999 !important;
    }
    /* Hide the placeholder option from the dropdown list */
    .ts-dropdown .option[data-value=""] {
        display: none !important;
    }
    .ts-dropdown .option {
        padding: 8px 14px !important;
        color: var(--text-body) !important;
        font-size: 0.85rem !important;
    }
    .ts-dropdown .option:hover, .ts-dropdown .active {
        background-color: var(--bg-muted) !important;
        color: var(--primary) !important;
    }
    .ts-dropdown .dropdown-input-wrap {
        padding: 8px !important;
        border-bottom: 1px solid var(--border-light) !important;
    }
    .ts-dropdown .dropdown-input {
        border: 1px solid var(--border) !important;
        border-radius: var(--radius-sm) !important;
        padding: 6px 12px !important;
        background: var(--bg-muted) !important;
        color: var(--text-body) !important;
        font-size: 0.85rem !important;
    }
    /* Add the dropdown arrow back since we hid the default select */
    .ts-control::after {
        content: "";
        display: block;
        width: 10px;
        height: 10px;
        border-right: 2px solid #888;
        border-bottom: 2px solid #888;
        transform: rotate(45deg);
        position: absolute;
        right: 15px;
        top: 40%;
        transition: transform 0.2s ease;
    }
    .ts-wrapper.dropdown-active .ts-control::after {
        transform: rotate(-135deg);
        top: 45%;
    }
    /* Keep the selected item or placeholder visible when dropdown is open */
    .ts-wrapper.dropdown-active .ts-control .item, 
    .ts-wrapper.has-items .ts-control .item {
        display: block !important;
        opacity: 1 !important;
    }
    /* Ensure the dropdown scroll works for thousands of items */
    .ts-dropdown .ts-dropdown-content {
        max-height: 250px;
        overflow-y: auto;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="heading-group">
        <h2>Subcategory Management</h2>
        <p>Manage minor, allied, and non-technical subcategories.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addSubCategoryModal">
        <i class="fas fa-plus-circle"></i> Add Subcategory
    </button>
</div>

    <!-- Stats Row -->
    <div class="stats-grid grid-3">
        <div class="stat-card {{ !request()->has('status') || request('status') == '' ? 'active-filter' : '' }}" onclick="window.location.href='{{ route('admin.subcategories.index') }}'" style="cursor: pointer;" title="View All Subcategories">
            <div class="stat-icon-wrap blue"><i class="fas fa-layer-group"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Subcategories</div>
                <div class="stat-number">{{ $totalSubcategories ?? 0 }}</div>
                <div class="stat-trend up"><i class="fas fa-list"></i> Minor/Allied</div>
            </div>
        </div>
        <div class="stat-card {{ request('status') == 'active' ? 'active-filter' : '' }}" onclick="window.location.href='{{ route('admin.subcategories.index', ['status' => 'active']) }}'" style="cursor: pointer;" title="Active Subcategories">
            <div class="stat-icon-wrap emerald"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <div class="stat-label">Active Subcategories</div>
                <div class="stat-number">{{ $activeSubcategories ?? 0 }}</div>
                <div class="stat-trend neutral"><i class="fas fa-check"></i> In Use</div>
            </div>
        </div>
        <div class="stat-card {{ request('status') == 'inactive' ? 'active-filter' : '' }}" onclick="window.location.href='{{ route('admin.subcategories.index', ['status' => 'inactive']) }}'" style="cursor: pointer;" title="Inactive Subcategories">
            <div class="stat-icon-wrap amber"><i class="fas fa-ban"></i></div>
            <div class="stat-info">
                <div class="stat-label">Inactive</div>
                <div class="stat-number">{{ $inactiveSubcategories ?? 0 }}</div>
                <div class="stat-trend down"><i class="fas fa-clock"></i> Hidden / Archived</div>
            </div>
        </div>
    </div>

<div class="data-card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h5 class="card-title"><i class="fas fa-layer-group"></i> Minor & Allied Subcategories</h5>
            <p class="card-subtitle">Secondary subjects under main departments</p>
        </div>
        <form action="{{ route('admin.subcategories.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2" id="searchForm">
            @if(request()->has('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <select name="department_filter" class="form-select m-0" style="width: auto; min-width: 150px; height: 38px;" onchange="this.form.submit()">
                <option value="">All Departments</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" {{ request('department_filter') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                @endforeach
            </select>

            <div class="search-box position-relative m-0" style="height: 38px;">
                <i class="fas fa-search search-icon" style="top: 50%; transform: translateY(-50%);"></i>
                <input type="text" name="search" id="searchInput" placeholder="Search Subcategories..." value="{{ request('search') }}" style="height: 100%; border-radius: var(--radius-md); padding-right: 30px;">
            </div>
            
            <button type="submit" class="btn btn-primary m-0" style="padding: 0 16px; font-weight: 500; height: 38px; display: flex; align-items: center;">Search</button>

            @if(request('search') || request('department_filter'))
                <a href="{{ route('admin.subcategories.index', request()->has('status') ? ['status' => request('status')] : []) }}" class="btn-reset-filter m-0" title="Clear Filters">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            @endif
        </form>
    </div>
    <div class="card-body">
        <div class="table-wrap table-responsive">
            <table class="premium-table w-100">
                <thead>
                    <tr>
                        <th><div style="min-width: 250px; display: inline-block;">Subcategory Name</div></th>
                        <th><div style="min-width: 200px; display: inline-block; text-align: center;">Department</div></th>
                        <th><div style="min-width: 120px; display: inline-block; text-align: center;">Courses</div></th>
                        <th><div style="min-width: 120px; display: inline-block; text-align: center;">Status</div></th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subcategories as $subcat)
                    <tr>
                        <td>
                            <div class="icon-cell" style="min-width: 250px;">
                                @php
                                    $gradients = [
                                        'linear-gradient(135deg,#10b981,#34d399)',
                                        'linear-gradient(135deg,#f59e0b,#fbbf24)',
                                        'linear-gradient(135deg,#f43f5e,#fb7185)',
                                        'linear-gradient(135deg,#3b82f6,#60a5fa)',
                                        'linear-gradient(135deg,#8b5cf6,#a78bfa)'
                                    ];
                                    $icons = ['fa-chart-line', 'fa-calculator', 'fa-scale-balanced', 'fa-microscope', 'fa-globe'];
                                    $gradient = $gradients[strlen($subcat->name) % count($gradients)];
                                    $icon = $icons[strlen($subcat->name) % count($icons)];
                                @endphp
                                <div class="icon-wrap" style="background:{{ $gradient }};">
                                    <i class="fas {{ $icon }}" style="font-size:0.7rem;"></i>
                                </div>
                                <div>
                                    <div class="user-name">{{ $subcat->name }}</div>
                                    @if($subcat->description)
                                        <div class="user-sub" style="font-size: 0.75rem; color: var(--text-muted);">{{ Str::limit($subcat->description, 30) }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="min-width: 200px; display: inline-block; text-align: center;">
                                <span style="font-size:0.85rem; font-weight: 500; color: var(--text-body);">{{ $subcat->department->name ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td>
                            <div style="min-width: 120px; display: inline-block; text-align: center;">
                                <span class="badge" style="background: rgba(59, 130, 246, 0.1); color: var(--primary);">
                                    <i class="fas fa-book"></i> {{ $subcat->courses_count ?? 0 }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <div style="min-width: 120px; display: inline-block; text-align: center;">
                                @if($subcat->is_active)
                                    <span class="badge success"><span class="status-indicator active"></span> Active</span>
                                @else
                                    <span class="badge danger"><span class="status-indicator inactive" style="background: var(--danger)"></span> Inactive</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="action-group justify-content-center">
                                <button class="action-btn edit edit-btn" data-bs-toggle="modal" data-bs-target="#editSubCategoryModal"
                                    data-id="{{ $subcat->id }}"
                                    data-department="{{ $subcat->department_id }}"
                                    data-name="{{ $subcat->name }}"
                                    data-description="{{ $subcat->description }}"
                                    data-status="{{ $subcat->is_active ? '1' : '0' }}">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <form action="{{ route('admin.subcategories.destroy', $subcat->id) }}" method="POST" class="m-0 p-0 delete-form d-flex align-items-center">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="action-btn delete delete-btn"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-layer-group fa-3x text-muted mb-3" style="opacity: 0.2;"></i>
                                <h6 class="text-heading fw-bold">No Subcategories found</h6>
                                <p class="text-muted small">Add your first subcategory to get started.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($subcategories->hasPages())
            <div class="mt-3 px-3 pb-3 border-top pt-3">
                {{ $subcategories->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('modals')
<!-- ADD SUBCATEGORY MODAL -->
<div class="modal fade" id="addSubCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content premium">
            <div class="modal-head gradient">
                <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Add Subcategory</h5>
                <button type="button" class="close-btn" data-bs-dismiss="modal"><i class="fas fa-xmark"></i></button>
            </div>
            <div class="modal-body-content">
                <form action="{{ route('admin.subcategories.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Department <span class="text-danger">*</span> <button type="button" class="quick-add-btn" onclick="openQuickAdd('department', '#add_department, #edit_department')"><i class="fas fa-plus"></i> Add</button></label>
                        <select name="department_id" id="add_department" class="form-select" required>
                            <option value="">Choose Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subcategory Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-input" placeholder="e.g. English, Sociology" required maxlength="255">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description (Optional)</label>
                        <input type="text" name="description" class="form-input" placeholder="e.g. Minor or Allied subject" maxlength="500">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_active" id="add_status" value="1" checked style="width: 2.5em; height: 1.25em; cursor: pointer;">
                            <label class="form-check-label ms-2" for="add_status" style="cursor: pointer; padding-top: 3px;">Active Subcategory</label>
                        </div>
                    </div>
                    <div class="form-actions mt-3">
                        <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-check-circle"></i> Add Subcategory</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- EDIT SUBCATEGORY MODAL -->
<div class="modal fade" id="editSubCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content premium">
            <div class="modal-head dark-grad">
                <h5 class="modal-title"><i class="fas fa-pen"></i> Edit Subcategory</h5>
                <button type="button" class="close-btn" data-bs-dismiss="modal"><i class="fas fa-xmark"></i></button>
            </div>
            <div class="modal-body-content">
                <form id="editSubCategoryForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="form-label">Department <span class="text-danger">*</span> <button type="button" class="quick-add-btn" onclick="openQuickAdd('department', '#add_department, #edit_department')"><i class="fas fa-plus"></i> Add</button></label>
                        <select name="department_id" id="edit_department" class="form-select" required>
                            <option value="">Choose Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subcategory Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_name" class="form-input" required maxlength="255">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" id="edit_description" class="form-input" maxlength="500">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_active" id="edit_status" value="1" style="width: 2.5em; height: 1.25em; cursor: pointer;">
                            <label class="form-check-label ms-2" for="edit_status" style="cursor: pointer; padding-top: 3px;">Active Subcategory</label>
                        </div>
                    </div>
                    <div class="form-actions mt-3">
                        <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/js/tom-select.complete.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize TomSelect for Departments
        let tsConfig = {
            create: false,
            controlInput: null,
            maxOptions: null,
            allowEmptyOption: true,
            wrapperClass: 'ts-wrapper form-select',
            plugins: ['dropdown_input'],
            sortField: { field: "text", direction: "asc" },
            onDelete: function(values, e) { return e ? false : true; }
        };

        if(document.getElementById('add_department')) {
            let addDeptSelect = new TomSelect('#add_department', Object.assign({}, tsConfig, {wrapperClass: 'ts-wrapper form-select ts-department'}));
            let searchInputAdd = addDeptSelect.dropdown.querySelector('input');
            if(searchInputAdd) searchInputAdd.setAttribute('placeholder', 'Search department...');
        }
        
        if(document.getElementById('edit_department')) {
            window.editDeptSelect = new TomSelect('#edit_department', Object.assign({}, tsConfig, {wrapperClass: 'ts-wrapper form-select ts-department'}));
            let searchInputEdit = window.editDeptSelect.dropdown.querySelector('input');
            if(searchInputEdit) searchInputEdit.setAttribute('placeholder', 'Search department...');
        }

        // Edit Modal Population
        const editButtons = document.querySelectorAll('.edit-btn');
        const editForm = document.getElementById('editSubCategoryForm');
        
        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                
                document.getElementById('edit_name').value = this.getAttribute('data-name');
                document.getElementById('edit_description').value = this.getAttribute('data-description') || '';
                
                if(window.editDeptSelect) {
                    window.editDeptSelect.setValue(this.getAttribute('data-department'));
                } else {
                    document.getElementById('edit_department').value = this.getAttribute('data-department');
                }
                
                const status = this.getAttribute('data-status');
                document.getElementById('edit_status').checked = (status === '1');
                
                let actionUrl = "{{ route('admin.subcategories.update', ':id') }}";
                editForm.action = actionUrl.replace(':id', id);
            });
        });

        // Delete Confirmation
        const deleteButtons = document.querySelectorAll('.delete-btn');
        deleteButtons.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const form = this.closest('form');
                
                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#94a3b8',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Toast Notifications
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            background: 'var(--bg-card)',
            color: 'var(--text-heading)',
            customClass: { popup: 'premium-toast' }
        });


    });
</script>
@endpush

