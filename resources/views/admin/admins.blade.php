@extends('layouts.admin')
@section('title', 'Admins - Admin Dashboard')
@section('page-title', 'Admin Accounts')
@section('breadcrumb', 'Admin Accounts')

@section('content')
<div class="page-header">
    <div class="heading-group"><h2>Authorized Administrators</h2><p>Manage admin accounts, credentials, and access privileges.</p></div>
    @can('manage-admins')
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAdminModal"><i class="fas fa-user-plus"></i> Add Admin</button>
    @endcan
</div>

    <!-- Stats Row -->
    <div class="stats-grid grid-3">
        <div class="stat-card {{ !request()->has('status') || request('status') == '' ? 'active-filter' : '' }}" onclick="window.location.href='{{ route('admin.admins.index') }}'" style="cursor: pointer;" title="View All Admins">
            <div class="stat-icon-wrap blue"><i class="fas fa-shield-halved"></i></div>
            <div class="stat-info">
                <div class="stat-label">Total Admins</div>
                <div class="stat-number">{{ $totalAdmins ?? 0 }}</div>
                <div class="stat-trend up"><i class="fas fa-users"></i> Authorized</div>
            </div>
        </div>
        <div class="stat-card {{ request('status') == 'active' ? 'active-filter' : '' }}" onclick="window.location.href='{{ route('admin.admins.index', ['status' => 'active']) }}'" style="cursor: pointer;" title="View Active Admins">
            <div class="stat-icon-wrap emerald"><i class="fas fa-user-check"></i></div>
            <div class="stat-info">
                <div class="stat-label">Active Admins</div>
                <div class="stat-number">{{ $activeAdmins ?? 0 }}</div>
                <div class="stat-trend neutral"><i class="fas fa-check"></i> Active</div>
            </div>
        </div>
        <div class="stat-card {{ request('status') == 'inactive' ? 'active-filter' : '' }}" onclick="window.location.href='{{ route('admin.admins.index', ['status' => 'inactive']) }}'" style="cursor: pointer;" title="View Inactive Admins">
            <div class="stat-icon-wrap amber"><i class="fas fa-user-times"></i></div>
            <div class="stat-info">
                <div class="stat-label">Inactive</div>
                <div class="stat-number">{{ $inactiveAdmins ?? 0 }}</div>
                <div class="stat-trend down"><i class="fas fa-clock"></i> Suspended/Inactive</div>
            </div>
        </div>
    </div>

<div class="data-card">
    <div class="card-header">
        <div><h5 class="card-title"><i class="fas fa-shield-halved"></i> Admin Accounts</h5><p class="card-subtitle">All users with administrative access</p></div>
        <form action="{{ route('admin.admins.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-wrap" id="searchForm">
            @if(request()->has('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif

            <select name="role_filter" class="form-select m-0" style="width: auto; min-width: 150px; height: 38px;" onchange="this.form.submit()">
                <option value="">All Roles</option>
                <option value="super_admin" {{ request('role_filter') == 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                <option value="admin" {{ request('role_filter') == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>

            <div class="search-box position-relative m-0" style="height: 38px;">
                <i class="fas fa-search search-icon" style="top: 50%; transform: translateY(-50%);"></i>
                <input type="text" name="search" id="searchInput" placeholder="Search any field..." value="{{ request('search') }}" style="height: 100%; border-radius: var(--radius-md); padding-right: 30px;">
            </div>
            
            <button type="submit" class="btn btn-primary m-0" style="padding: 0 16px; font-weight: 500; height: 38px; display: flex; align-items: center;">Search</button>

            @if(request('search') || request('role_filter'))
                <a href="{{ route('admin.admins.index', request()->has('status') ? ['status' => request('status')] : []) }}" class="btn-reset-filter m-0" title="Clear Filters">
                    <i class="fas fa-rotate-left"></i> Reset
                </a>
            @endif
        </form>
    </div>
    <div class="card-body"><div class="table-wrap">
        <table class="premium-table">
            <thead>
                <tr>
                    <th><div style="min-width: 200px; display: inline-block;">Admin Name</div></th>
                    <th><div style="min-width: 130px; display: inline-block; text-align: center;">Role</div></th>
                    <th><div style="min-width: 180px; display: inline-block; text-align: center;">Email Address</div></th>
                    <th><div style="min-width: 140px; display: inline-block; text-align: center;">Contact</div></th>
                    <th><div style="min-width: 120px; display: inline-block; text-align: center;">Status</div></th>
                    @can('manage-admins')
                    <th class="text-center">Action</th>
                    @endcan
                </tr>
            </thead>
            <tbody>
                @forelse($users as $admin)
                <tr>
                    <td>
                        <div class="user-cell" style="min-width: 200px;">
                            @if($admin->profile_image)
                                <img src="{{ asset('storage/' . $admin->profile_image) }}" alt="{{ $admin->name }}" class="avatar-sm" style="object-fit: cover; border-radius: var(--radius-md); flex-shrink: 0;">
                            @else
                                @php $colors = ['blue', 'purple', 'emerald', 'amber', 'rose', 'cyan', 'indigo', 'slate']; @endphp
                                <div class="avatar-sm {{ $colors[strlen($admin->name) % 8] }} d-flex align-items-center justify-content-center text-white fw-bold">{{ strtoupper(substr($admin->name, 0, 2)) }}</div>
                            @endif
                            <div>
                                <div class="user-name">{{ $admin->name }}</div>
                                <div class="user-sub">{{ $admin->role === 'super_admin' ? 'Super Admin' : 'Admin' }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div style="min-width: 130px; display: inline-block; text-align: center;">
                            <span class="badge {{ $admin->role === 'super_admin' ? 'primary' : 'neutral' }}">{{ $admin->role === 'super_admin' ? 'Super Admin' : 'Admin' }}</span>
                        </div>
                    </td>
                    <td>
                        <div style="min-width: 180px; display: inline-block; text-align: center;">
                            <span style="color:var(--text-secondary);font-size:0.82rem;">{{ $admin->email }}</span>
                        </div>
                    </td>
                    <td>
                        <div style="min-width: 140px; display: inline-block; text-align: center;">
                            @if($admin->contact_number)
                                <span class="badge neutral"><i class="fas fa-phone"></i> {{ $admin->contact_number }}</span>
                            @else
                                <span class="text-muted small">Not provided</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div style="min-width: 120px; display: inline-block; text-align: center;">
                            @if($admin->is_active)
                                <span class="badge success"><i class="fas fa-check-circle"></i> Active</span>
                            @else
                                <span class="badge danger"><i class="fas fa-times-circle"></i> Inactive</span>
                            @endif
                        </div>
                    </td>
                    @can('manage-admins')
                    <td>
                        <div class="action-group">
                            <button class="action-btn edit edit-admin-btn" data-bs-toggle="modal" data-bs-target="#editAdminModal"
                                data-id="{{ $admin->id }}"
                                data-name="{{ $admin->name }}"
                                data-email="{{ $admin->email }}"
                                data-contact="{{ $admin->contact_number }}"
                                data-role="{{ $admin->role }}"
                                data-active="{{ $admin->is_active ? 1 : 0 }}">
                                <i class="fas fa-pen"></i>
                            </button>
                            <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST" class="m-0 p-0 delete-form d-flex align-items-center">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="action-btn delete delete-btn"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                    @endcan
                </tr>
                @empty
                <tr>
                    <td colspan="{{ auth()->user()->can('manage-admins') ? '6' : '5' }}" class="text-center py-5">
                        <div class="empty-state">
                            @if(request('search'))
                                <i class="fas fa-search fa-3x text-muted mb-3" style="opacity: 0.2;"></i>
                                <h6 class="text-heading fw-bold">No results found for "{{ request('search') }}"</h6>
                                <p class="text-muted small">We couldn't find any admin matching your search criteria.</p>
                                <a href="{{ route('admin.admins.index') }}" class="btn btn-sm btn-primary mt-3">Clear Search</a>
                            @else
                                <i class="fas fa-user-shield fa-3x text-muted mb-3" style="opacity: 0.2;"></i>
                                <h6 class="text-heading fw-bold">No admins found</h6>
                                <p class="text-muted small">Add your first admin to see them listed here.</p>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
        @if($users->hasPages())
            <div class="mt-3 px-3 pb-3 border-top pt-3">
                {{ $users->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('modals')
<div class="modal fade" id="addAdminModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content premium"><div class="modal-head gradient"><h5 class="modal-title"><i class="fas fa-user-plus"></i> Register Admin</h5><button type="button" class="close-btn" data-bs-dismiss="modal"><i class="fas fa-xmark"></i></button></div><div class="modal-body-content"><form action="{{ route('admin.admins.store') }}" method="POST">@csrf
        <div class="form-group"><label class="form-label">Role <span class="text-danger">*</span></label><select name="role" class="form-select" required><option value="admin">Admin</option><option value="super_admin">Super Admin</option></select></div>
        <div class="form-group"><label class="form-label">Full Name <span class="text-danger">*</span></label><input type="text" name="name" class="form-input" placeholder="Enter admin name" required maxlength="255"></div>
        <div class="form-group"><label class="form-label">Email Address <span class="text-danger">*</span></label><input type="email" name="email" class="form-input" placeholder="admin@system.com" required maxlength="255"></div>
        <div class="form-group"><label class="form-label">Contact Number</label><input type="tel" name="contact_number" class="form-input phone-validate" placeholder="+880 1XXX-XXXXXX" pattern="[+]?[0-9\s\-\(\)]{7,20}" maxlength="20" title="Only digits, +, -, (), and spaces are allowed (7-20 characters)"><small class="text-danger phone-error-msg" style="display:none; font-size:0.78rem; margin-top:4px;"></small></div>
        <div class="form-group">
            <label class="form-label">Create Password <span class="text-danger">*</span></label>
            <div style="position: relative;">
                <input type="password" name="password" class="form-input" placeholder="Set a secure password" required minlength="8" style="padding-right: 40px;" maxlength="255">
                <i class="fas fa-eye toggle-pwd" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--text-muted);"></i>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Account Status</label>
            <div class="custom-switch-container" style="margin-top: 8px;">
                <label class="custom-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" checked>
                    <span class="switch-slider"></span>
                </label>
                <span class="switch-label text-muted small fw-bold">Active</span>
            </div>
        </div>
        <div class="form-actions">
            <button type="button" class="btn btn-ghost" data-bs-dismiss="modal"><i class="fas fa-times"></i> Cancel</button>
            <button type="submit" class="btn btn-primary" ><i class="fas fa-check-circle"></i> Register Admin</button>
        </div>
    </form></div></div></div></div>

    <!-- EDIT ADMIN -->
    <div class="modal fade" id="editAdminModal" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content premium"><div class="modal-head dark-grad"><h5 class="modal-title"><i class="fas fa-pen"></i> Update Admin</h5><button type="button" class="close-btn" data-bs-dismiss="modal"><i class="fas fa-xmark"></i></button></div><div class="modal-body-content"><form id="editAdminForm" action="" method="POST">@csrf @method('PUT')
        <div class="form-group"><label class="form-label">Role <span class="text-danger">*</span></label><select name="role" id="edit_role" class="form-select" required><option value="admin">Admin</option><option value="super_admin">Super Admin</option></select></div>
        <div class="form-group"><label class="form-label">Full Name <span class="text-danger">*</span></label><input type="text" name="name" id="edit_name" class="form-input" required maxlength="255"></div>
        <div class="form-group"><label class="form-label">Email <span class="text-danger">*</span></label><input type="email" name="email" id="edit_email" class="form-input" required maxlength="255"></div>
        <div class="form-group"><label class="form-label">Contact</label><input type="tel" name="contact_number" id="edit_contact" class="form-input phone-validate" placeholder="+880 1XXX-XXXXXX" pattern="[+]?[0-9\s\-\(\)]{7,20}" maxlength="20" title="Only digits, +, -, (), and spaces are allowed (7-20 characters)"><small class="text-danger phone-error-msg" style="display:none; font-size:0.78rem; margin-top:4px;"></small></div>
        <div class="form-group">
            <label class="form-label">New Password</label>
            <div style="position: relative;">
                <input type="password" name="password" class="form-input" placeholder="Leave blank to keep current" minlength="8" style="padding-right: 40px;" maxlength="255">
                <i class="fas fa-eye toggle-pwd" style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: var(--text-muted);"></i>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Account Status</label>
            <div class="custom-switch-container" style="margin-top: 8px;">
                <label class="custom-switch">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" id="edit_is_active" value="1">
                    <span class="switch-slider"></span>
                </label>
                <span class="switch-label text-muted small fw-bold">Active</span>
            </div>
        </div>
        <div class="form-actions"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-success"><i class="fas fa-check"></i> Save</button></div>
    </form></div></div></div></div>
@endpush

@push('scripts')
<style>
    /* Switch styles */
    .custom-switch-container { display: flex; align-items: center; gap: 10px; }
    .custom-switch { position: relative; display: inline-block; width: 48px; height: 24px; }
    .custom-switch input { opacity: 0; width: 0; height: 0; }
    .switch-slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #cbd5e1; transition: .4s; border-radius: 24px; }
    .switch-slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; transition: .4s; border-radius: 50%; box-shadow: 0 1px 2px rgba(0,0,0,0.1); }
    input:checked + .switch-slider { background-color: var(--primary); }
    input:checked + .switch-slider:before { transform: translateX(24px); }
</style>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Password Visibility Toggle
        const togglePwds = document.querySelectorAll('.toggle-pwd');
        togglePwds.forEach(icon => {
            icon.addEventListener('click', function() {
                const input = this.previousElementSibling;
                if (input.type === 'password') {
                    input.type = 'text';
                    this.classList.remove('fa-eye');
                    this.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    this.classList.remove('fa-eye-slash');
                    this.classList.add('fa-eye');
                }
            });
        });

        // Edit Modal Population
        const editButtons = document.querySelectorAll('.edit-admin-btn');
        const editForm = document.getElementById('editAdminForm');
        
        editButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                document.getElementById('edit_name').value = this.getAttribute('data-name');
                document.getElementById('edit_email').value = this.getAttribute('data-email');
                document.getElementById('edit_contact').value = this.getAttribute('data-contact');
                document.getElementById('edit_role').value = this.getAttribute('data-role');
                document.getElementById('edit_is_active').checked = this.getAttribute('data-active') === '1';
                
                let actionUrl = "{{ route('admin.admins.update', ':id') }}";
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
                    text: "This admin account will be permanently deleted!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#94a3b8',
                    confirmButtonText: 'Yes, delete!'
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


        document.querySelectorAll('.phone-validate').forEach(function(input) {
            let timer;
            input.addEventListener('input', function() {
                const cleaned = this.value.replace(/[^0-9+\-\s()]/g, '');
                if (this.value !== cleaned) {
                    this.value = cleaned;
                    const err = this.parentElement.querySelector('.phone-error-msg');
                    if (err) {
                        err.innerHTML = '<i class="fas fa-exclamation-circle me-1"></i> Only digits, +, -, (), and spaces are allowed.';
                        err.style.display = 'block';
                        clearTimeout(timer);
                        timer = setTimeout(function() { err.style.display = 'none'; }, 5000);
                    }
                }
            });
        });

    });
</script>
@endpush

