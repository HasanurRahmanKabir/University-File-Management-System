@extends('layouts.admin')
@section('title', 'Categories - Admin Dashboard')
@section('page-title', 'Categories')
@section('breadcrumb', 'Categories')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.2/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<style>
    /* Ensure TomSelect perfectly matches the standard form-select design */
    .ts-wrapper.form-select { padding: 0 !important; border: none !important; background: transparent !important; box-shadow: none !important; }
    .ts-control { border: 1.5px solid var(--border) !important; border-radius: var(--radius-md) !important; background: var(--bg-input) !important; color: var(--text-body) !important; font-size: 0.85rem !important; padding: 9px 13px !important; min-height: 42px !important; box-shadow: var(--shadow-sm) !important; display: flex; flex-wrap: wrap; align-items: center; gap: 4px; transition: all var(--duration-base) var(--ease); }
    .ts-wrapper.focus .ts-control { border-color: var(--primary) !important; box-shadow: 0 0 0 3px var(--primary-glow) !important; background: white !important; outline: none !important; }
    /* TomSelect Placeholders */
    .ts-dropdown { border: 1px solid var(--border) !important; border-radius: var(--radius-md) !important; background-color: white !important; box-shadow: var(--shadow-md) !important; z-index: 9999 !important; }
    .ts-dropdown .ts-dropdown-content { max-height: 250px !important; overflow-y: auto !important; padding-bottom: 5px; }
    .ts-dropdown .option[data-value=""] { display: none !important; }
    .ts-dropdown .option { padding: 8px 14px !important; color: var(--text-body) !important; font-size: 0.85rem !important; }
    .ts-dropdown .option:hover, .ts-dropdown .active { background-color: var(--bg-muted) !important; color: var(--primary) !important; }
    .ts-dropdown .dropdown-input-wrap { padding: 8px !important; border-bottom: 1px solid var(--border-light) !important; }
    .ts-dropdown .dropdown-input { border: 1px solid var(--border) !important; border-radius: var(--radius-sm) !important; padding: 6px 12px !important; background: var(--bg-muted) !important; color: var(--text-body) !important; font-size: 0.85rem !important; }
    .ts-control::after { content: ""; display: block; width: 10px; height: 10px; border-right: 2px solid #888; border-bottom: 2px solid #888; transform: rotate(45deg); position: absolute; right: 15px; top: 40%; transition: transform 0.2s ease; }
    .ts-wrapper.dropdown-active .ts-control::after { transform: rotate(-135deg); top: 45%; }
    .ts-wrapper.dropdown-active .ts-control .item, .ts-wrapper.has-items .ts-control .item { display: block !important; opacity: 1 !important; }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="heading-group">
        <h2>Core Course Categories</h2>
        <p>Manage core course categories and their status.</p>
    </div>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
        <i class="fas fa-plus-circle"></i> Add Category
    </button>
</div>

    <!-- Stats Row -->
    <div class="stats-grid grid-3">
        <div class="stat-card {{ !request()->has('status') || request('status') == '' ? 'active-filter' : '' }}" onclick="window.location.href='{{ route('admin.categories.index') }}'" style="cursor: pointer;" title="View All Categories">
            <div class="stat-icon-wrap blue"><i class="fas fa-tags"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Categories</div>
                <div class="stat-number">{{ $totalCategories ?? 0 }}</div>
                <div class="stat-trend up"><i class="fas fa-list"></i> Core Topics</div>
            </div>
        </div>
        <div class="stat-card {{ request('status') == 'active' ? 'active-filter' : '' }}" onclick="window.location.href='{{ route('admin.categories.index', ['status' => 'active']) }}'" style="cursor: pointer;" title="Active Categories">
            <div class="stat-icon-wrap emerald"><i class="fas fa-check-circle"></i></div>
            <div class="stat-info">
                <div class="stat-label">Active Categories</div>
                <div class="stat-number">{{ $activeCategories ?? 0 }}</div>
                <div class="stat-trend neutral"><i class="fas fa-check"></i> In Use</div>
            </div>
        </div>
        <div class="stat-card {{ request('status') == 'inactive' ? 'active-filter' : '' }}" onclick="window.location.href='{{ route('admin.categories.index', ['status' => 'inactive']) }}'" style="cursor: pointer;" title="Inactive Categories">
            <div class="stat-icon-wrap amber"><i class="fas fa-ban"></i></div>
            <div class="stat-info">
                <div class="stat-label">Inactive</div>
                <div class="stat-number">{{ $inactiveCategories ?? 0 }}</div>
                <div class="stat-trend down"><i class="fas fa-clock"></i> Hidden / Archived</div>
            </div>
        </div>
    </div>

<div class="data-card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h5 class="card-title"><i class="fas fa-tags"></i> Course Categories</h5>
            <p class="card-subtitle">Main academic subject categories</p>
        </div>
        <form action="{{ route('admin.categories.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2" id="searchForm">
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
                <input type="text" name="search" id="searchInput" placeholder="Search category..." value="{{ request('search') }}" style="height: 100%; border-radius: var(--radius-md); padding-right: 30px;">
            </div>
            
            <button type="submit" class="btn btn-primary m-0" style="padding: 0 16px; font-weight: 500; height: 38px; display: flex; align-items: center;">Search</button>

            @if(request('search') || request('department_filter'))
                <a href="{{ route('admin.categories.index', request()->has('status') ? ['status' => request('status')] : []) }}" class="btn-reset-filter m-0" title="Clear Filters">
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
                        <th><div style="min-width: 250px; display: inline-block;">Category Name</div></th>
                        <th><div style="min-width: 200px; display: inline-block; text-align: center;">Core Topic</div></th>
                        <th><div style="min-width: 200px; display: inline-block; text-align: center;">Department</div></th>
                        <th><div style="min-width: 120px; display: inline-block; text-align: center;">Courses</div></th>
                        <th><div style="min-width: 120px; display: inline-block; text-align: center;">Status</div></th>
                        <th style="text-align: center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td>
                            <div class="icon-cell" style="min-width: 250px;">
                                @php
                                    $gradients = [
                                        'linear-gradient(135deg,#3b82f6,#60a5fa)',
                                        'linear-gradient(135deg,#8b5cf6,#a78bfa)',
                                        'linear-gradient(135deg,#f59e0b,#fbbf24)',
                                        'linear-gradient(135deg,#10b981,#34d399)',
                                        'linear-gradient(135deg,#f43f5e,#fb7185)'
                                    ];
                                    $icons = ['fa-code', 'fa-microchip', 'fa-database', 'fa-network-wired', 'fa-laptop-code', 'fa-book'];
                                    $gradient = $gradients[strlen($category->name) % count($gradients)];
                                    $icon = $icons[strlen($category->name) % count($icons)];
                                @endphp
                                <div class="icon-wrap" style="background:{{ $gradient }};">
                                    <i class="fas {{ $icon }}" style="font-size:0.7rem;"></i>
                                </div>
                                <div class="user-name">{{ $category->name }}</div>
                            </div>
                        </td>
                        <td>
                            <div style="min-width: 200px; display: inline-block; text-align: center;">
                                <span style="color:var(--text-secondary);font-size:0.82rem;">{{ $category->description ?? 'No topic description' }}</span>
                            </div>
                        </td>
                        <td>
                            <div style="min-width: 200px; display: inline-block; text-align: center;">
                                <span style="font-size:0.85rem; font-weight: 500; color: var(--text-body);">{{ $category->department->name ?? 'N/A' }}</span>
                            </div>
                        </td>
                        <td>
                            <div style="min-width: 120px; display: inline-block; text-align: center;">
                                <span class="badge" style="background: rgba(59, 130, 246, 0.1); color: var(--primary);">
                                    <i class="fas fa-book"></i> {{ $category->courses_count ?? 0 }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <div style="min-width: 120px; display: inline-block; text-align: center;">
                                @if($category->is_active)
                                    <span class="badge success"><span class="status-indicator active"></span> Active</span>
                                @else
                                    <span class="badge danger"><span class="status-indicator inactive" style="background: var(--danger)"></span> Inactive</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            <div class="action-group justify-content-center">
                                <button class="action-btn edit edit-btn" data-bs-toggle="modal" data-bs-target="#editCategoryModal"
                                    data-id="{{ $category->id }}"
                                    data-name="{{ $category->name }}"
                                    data-department="{{ $category->department_id }}"
                                    data-description="{{ $category->description }}"
                                    data-status="{{ $category->is_active ? '1' : '0' }}">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="m-0 p-0 delete-form d-flex align-items-center">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="action-btn delete delete-btn"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="empty-state">
                                <i class="fas fa-tags fa-3x text-muted mb-3" style="opacity: 0.2;"></i>
                                <h6 class="text-heading fw-bold">No Categories found</h6>
                                <p class="text-muted small">Add your first category to get started.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($categories->hasPages())
            <div class="mt-3 px-3 pb-3 border-top pt-3">
                {{ $categories->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('modals')
<!-- ADD CATEGORY MODAL -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content premium">
            <div class="modal-head gradient">
                <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Add Category</h5>
                <button type="button" class="close-btn" data-bs-dismiss="modal"><i class="fas fa-xmark"></i></button>
            </div>
            <div class="modal-body-content">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Department <button type="button" class="quick-add-btn" onclick="openQuickAdd('department', 'select[name=&quot;department_id&quot;]')"><i class="fas fa-plus"></i> Add</button></label>
                        <select name="department_id" id="add_department" class="form-select">
                            <option value="">Choose Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-input" placeholder="e.g. Networking" required maxlength="255">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Core Topic Description <span class="text-danger">*</span></label>
                        <input type="text" name="description" class="form-input" placeholder="e.g. TCP/IP, Routing" required maxlength="500">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_active" id="add_status" value="1" checked style="width: 2.5em; height: 1.25em; cursor: pointer;">
                            <label class="form-check-label ms-2" for="add_status" style="cursor: pointer; padding-top: 3px;">Active Category</label>
                        </div>
                    </div>
                    <div class="form-actions mt-3">
                        <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-check-circle"></i> Add Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- EDIT CATEGORY MODAL -->
<div class="modal fade" id="editCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content premium">
            <div class="modal-head dark-grad">
                <h5 class="modal-title"><i class="fas fa-pen"></i> Edit Category</h5>
                <button type="button" class="close-btn" data-bs-dismiss="modal"><i class="fas fa-xmark"></i></button>
            </div>
            <div class="modal-body-content">
                <form id="editCategoryForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label class="form-label">Department <button type="button" class="quick-add-btn" onclick="openQuickAdd('department', 'select[name=&quot;department_id&quot;]')"><i class="fas fa-plus"></i> Add</button></label>
                        <select name="department_id" id="edit_department" class="form-select">
                            <option value="">Choose Department</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Category Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_name" class="form-input" required maxlength="255">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Core Topic Description <span class="text-danger">*</span></label>
                        <input type="text" name="description" id="edit_description" class="form-input" required maxlength="500">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" name="is_active" id="edit_status" value="1" style="width: 2.5em; height: 1.25em; cursor: pointer;">
                            <label class="form-check-label ms-2" for="edit_status" style="cursor: pointer; padding-top: 3px;">Active Category</label>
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
        // Initialize TomSelect with dropdown_input plugin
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

        let addDeptSelect = new TomSelect('#add_department', Object.assign({}, tsConfig, {wrapperClass: 'ts-wrapper form-select ts-department'}));
        let searchInputAdd = addDeptSelect.dropdown.querySelector('input');
        if(searchInputAdd) searchInputAdd.setAttribute('placeholder', 'Search department...');
        
        let editDeptSelect = new TomSelect('#edit_department', Object.assign({}, tsConfig, {wrapperClass: 'ts-wrapper form-select ts-department'}));
        let searchInputEdit = editDeptSelect.dropdown.querySelector('input');
        if(searchInputEdit) searchInputEdit.setAttribute('placeholder', 'Search department...');

        // Edit Modal Population
        const editButtons = document.querySelectorAll('.edit-btn');
        const editForm = document.getElementById('editCategoryForm');
        
        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                
                document.getElementById('edit_name').value = this.getAttribute('data-name');
                document.getElementById('edit_description').value = this.getAttribute('data-description') || '';
                
                editDeptSelect.setValue(this.getAttribute('data-department'));
                
                const status = this.getAttribute('data-status');
                document.getElementById('edit_status').checked = (status === '1');
                
                let actionUrl = "{{ route('admin.categories.update', ':id') }}";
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

