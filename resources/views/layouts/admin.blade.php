<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ $globalSettings['seo_meta_description'] ?? 'Admin Dashboard — University File Management System' }}">
    <title>@yield('page-title', 'Admin') — {{ $globalSettings['admin_tab_title'] ?? 'Admin Dashboard - File Management System' }}</title>
    @if(isset($globalSettings['admin_favicon']) && $globalSettings['admin_favicon'])
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $globalSettings['admin_favicon']) }}">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ file_exists(public_path('css/dashboard.css')) ? filemtime(public_path('css/dashboard.css')) : '1.0' }}">
    @stack('styles')
    <script>
        if (localStorage.getItem('sidebar-collapsed-{{ auth()->id() ?? "guest" }}-{{ auth()->user()->role ?? "admin" }}') === 'true' && window.innerWidth > 992) {
            document.documentElement.classList.add('sidebar-preload-collapsed');
        }
    </script>
    <style>
        html.sidebar-preload-collapsed .sidebar,
        html.sidebar-preload-collapsed .sidebar *,
        html.sidebar-preload-collapsed .main-content {
            transition: none !important;
        }
    </style>
</head>
<body>

    
    <div class="sidebar-overlay" id="overlay"></div>

    <!-- ====== SIDEBAR ====== -->
    <div class="sidebar" id="sidebar" style="position: fixed;">
    <script>
        if (document.documentElement.classList.contains('sidebar-preload-collapsed')) {
            document.getElementById('sidebar').classList.add('collapsed');
        }
    </script>
        
        <div class="sidebar-brand d-flex align-items-start w-100" style="padding: 20px 15px;">
            <div class="brand-logo" style="{{ isset($globalSettings['admin_logo']) && $globalSettings['admin_logo'] ? 'background: transparent; box-shadow: none;' : '' }}">
                @if(isset($globalSettings['admin_logo']) && $globalSettings['admin_logo'])
                    <img src="{{ asset('storage/' . $globalSettings['admin_logo']) }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
                @else
                    <i class="fas fa-graduation-cap"></i>
                @endif
            </div>
            <div class="brand-text" style="flex: 1; min-width: 0; word-wrap: break-word; padding-top: 2px;">
                <span class="brand-name nav-text" style="display: block; line-height: 1.2; margin-bottom: 2px;">{{ $globalSettings['admin_dashboard_name'] ?? 'UniAdmin' }}</span>
                <span class="brand-tagline nav-text" style="display: block; line-height: 1.2;">{{ $globalSettings['brand_tagline'] ?? 'File Management System' }}</span>
            </div>
            <!-- Desktop Inline Toggler -->
            <button class="desktop-toggler" id="toggleBtn" title="Toggle Sidebar" style="display: flex; flex-shrink: 0; margin-top: 2px; align-self: flex-start; margin-left: auto; color: rgba(255, 255, 255, 0.7); background: transparent; border: none; font-size: 1.25rem; width: 32px; height: 32px; cursor: pointer; align-items: center; justify-content: center; transition: color 0.2s ease;">
                <i class="fas fa-bars" id="toggleIcon"></i>
            </button>
        </div>

        <nav class="sidebar-nav">
            <span class="nav-group-label nav-text">Overview</span>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-th-large" title="Dashboard
                    "></i> <span class="nav-text">Dashboard
                    </span>
                    </a>
                </li>
            </ul>

            <span class="nav-group-label nav-text">User Management</span>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.student-info.index') }}" class="nav-link {{ request()->routeIs('admin.students.*', 'admin.student-info.*') ? 'active' : '' }}">
                        <i class="fas fa-user-graduate" title="Students 
                    "></i> <span class="nav-text">Students 
                    </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.teacher-info.index') }}" class="nav-link {{ request()->routeIs('admin.teachers.*', 'admin.teacher-info.*') ? 'active' : '' }}">
                        <i class="fas fa-chalkboard-teacher" title="Teachers
                    "></i> <span class="nav-text">Teachers
                    </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.admins.index') }}" class="nav-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                        <i class="fas fa-user-shield" title="Admins
                    "></i> <span class="nav-text">Admins
                    </span>
                    </a>
                </li>
            </ul>

            <span class="nav-group-label nav-text">Academics</span>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ Route::has('admin.departments.index') ? route('admin.departments.index') : '#' }}" class="nav-link {{ request()->routeIs('admin.departments.*') ? 'active' : '' }}">
                        <i class="fas fa-building-columns" title="Departments
                    "></i> <span class="nav-text">Departments
                    </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.semesters.index') }}" class="nav-link {{ request()->routeIs('admin.semesters.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt" title="Semesters
                    "></i> <span class="nav-text">Semesters
                    </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="fas fa-tags" title="Categories
                    "></i> <span class="nav-text">Categories
                    </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.subcategories.index') }}" class="nav-link {{ request()->routeIs('admin.subcategories.*') ? 'active' : '' }}">
                        <i class="fas fa-layer-group" title="Subcategories
                    "></i> <span class="nav-text">Subcategories
                    </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.courses.index') }}" class="nav-link {{ request()->routeIs('admin.courses.*') ? 'active' : '' }}">
                        <i class="fas fa-book-open" title="Courses
                    "></i> <span class="nav-text">Courses
                    </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.course-files.index') }}" class="nav-link {{ request()->routeIs('admin.course-files.*') ? 'active' : '' }}">
                        <i class="fas fa-file-alt" title="Course Files
                    "></i> <span class="nav-text">Course Files
                    </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.announcements.index') }}" class="nav-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                        <i class="fas fa-bullhorn" title="Announcements
                    "></i> <span class="nav-text">Announcements
                    </span>
                    </a>
                </li>
            </ul>
            
            <span class="nav-group-label nav-text">System</span>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('admin.system-settings') }}" class="nav-link {{ request()->routeIs('admin.system-settings') ? 'active' : '' }}">
                        <i class="fas fa-gear" title="Settings
                    "></i> <span class="nav-text">Settings
                    </span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="javascript:void(0)" class="nav-link" onclick="document.getElementById('clearCacheForm').submit();">
                        <i class="fas fa-broom" title="Clear Cache"></i> <span class="nav-text">Clear Cache</span>
                    </a>
                    <form id="clearCacheForm" action="{{ route('admin.clear-cache') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                @csrf
                <button type="submit" class="logout-btn w-100 border-0 bg-transparent text-start" title="Log Out">
                    <i class="fas fa-arrow-right-from-bracket"></i> <span class="nav-text">Log Out</span>
                </button>
            </form>
        </div>
    </div>

    <!-- ====== MAIN CONTENT ====== -->
    <div class="main-content">
        <!-- Top Header -->
        <div class="top-header">
            <div class="header-left">
                <button class="sidebar-toggler mobile-toggler d-lg-none" id="mobileToggleBtn"><i class="fas fa-bars"></i></button>
                <div>
                    <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                    <div class="breadcrumb-trail">
                        <a href="{{ route('admin.dashboard') }}">Home</a>
                        <span>/</span>
                        <span>@yield('breadcrumb', 'Dashboard')</span>
                    </div>
                </div>
            </div>
            <div class="header-right">
                
                <!-- Global Search -->
                <div class="header-search dropdown" id="globalSearchContainer">
                    <form onsubmit="event.preventDefault(); window.performGlobalSearch();" class="d-flex align-items-center m-0">
                        <div class="search-input-wrapper position-relative" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" id="globalSearchInput" placeholder="Search..." autocomplete="off" style="padding-right: 30px; width: 100%;">
                            <button type="button" id="globalSearchClearBtn" title="Clear" style="display:none; position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background:none; border:none; color:var(--text-muted); padding: 0; z-index: 10;">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <button type="button" onclick="window.performGlobalSearch()" id="globalSearchSubmitBtn" class="btn btn-primary btn-sm ms-2" style="display:none; padding: 6px 14px; border-radius: 6px;">
                            Search
                        </button>
                    </form>
                    <div class="dropdown-menu dropdown-menu-end premium-dropdown search-dropdown" id="globalSearchDropdown" style="max-height: 400px; overflow-y: auto; min-width: 320px;">
                        <div class="p-3 text-center text-muted" id="globalSearchInitialState">
                            <i class="fas fa-search fa-2x mb-2" style="opacity: 0.2;"></i>
                            <p class="mb-0" style="font-size: 0.85rem;">Type at least 2 characters to search...</p>
                        </div>
                        <div id="globalSearchResults"></div>
                    </div>
                </div>

                <!-- Notifications Dropdown -->
                <div class="dropdown" id="globalNotificationContainer">
                    <button class="header-icon-btn dropdown-toggle-hide-arrow" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications" id="notificationDropdownBtn">
                        <i class="fas fa-bell"></i>
                        <span class="notif-badge d-none" id="notificationBadgeCount"></span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end premium-dropdown notif-dropdown">
                        <div class="dropdown-header d-flex justify-content-between align-items-center">
                            <span>Notifications</span>
                            <span class="badge bg-primary rounded-pill d-none" id="notificationHeaderCount"></span>
                        </div>
                        <div class="dropdown-body" id="notificationBody">
                            <div class="text-center py-4 text-muted">
                                <div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div>
                                <p class="mb-0" style="font-size: 0.85rem;">Loading...</p>
                            </div>
                        </div>
                        <div class="dropdown-footer text-center">
                            <a href="javascript:void(0)" onclick="markNotificationsAsRead()" class="text-primary text-decoration-none" style="font-size: 0.8rem; font-weight: 500;">Mark all as read</a>
                        </div>
                    </div>
                </div>


                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <div class="header-profile" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                        @php
                            $user = Auth::user();
                            $name = $user ? $user->name : 'Admin User';
                            $initials = strtoupper(substr($name, 0, 2));
                            $role = $user ? ucfirst($user->role) : 'Administrator';
                        @endphp
                        <div class="avatar">{{ $initials }}</div>
                        <div class="profile-text">
                            <div class="name">{{ Str::limit($name, 15) }}</div>
                            <div class="role">{{ $role }}</div>
                        </div>
                    </div>
                    <div class="dropdown-menu dropdown-menu-end premium-dropdown profile-dropdown">
                        <div class="profile-header text-center p-3">
                            <div class="avatar-lg mx-auto mb-2">{{ $initials }}</div>
                            <h6 class="mb-0 fw-bold">{{ $name }}</h6>
                            <span class="text-muted small">{{ $user ? $user->email : '' }}</span>
                        </div>
                        <div class="dropdown-divider m-0"></div>
                        <a class="dropdown-item" href="{{ route('admin.profile') }}"><i class="fas fa-user-circle me-2"></i> My Profile</a>
                        <a class="dropdown-item" href="{{ route('admin.account-settings') }}"><i class="fas fa-cog me-2"></i> Account Settings</a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content-wrapper">
            @yield('content')
        </div>

        <!-- Footer -->
        @include('layouts.partials.footer')
    </div>

    <style>
        /* BACK TO TOP BUTTON (Circular Progress) */
        .scroll-top-btn { position: fixed; bottom: 30px; right: 30px; width: 48px; height: 48px; border-radius: 50%; background: #ffffff; box-shadow: 0 4px 15px rgba(0,0,0,0.1), 0 0 0 1px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: center; cursor: pointer; z-index: 999; opacity: 0; visibility: hidden; transform: translateY(20px); transition: all 0.3s ease; }
        .scroll-top-btn.show { opacity: 1; visibility: visible; transform: translateY(0); }
        .scroll-top-btn:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(13,110,253,0.2), 0 0 0 1px rgba(13,110,253,0.1); }
        .scroll-top-btn:active { transform: translateY(0); }
        .scroll-top-icon { position: relative; z-index: 2; color: var(--primary); font-size: 1.1rem; display: flex; align-items: center; justify-content: center; transition: transform 0.3s ease; }
        .scroll-top-btn:hover .scroll-top-icon { transform: translateY(-2px); }
        .progress-ring { position: absolute; top: 0; left: 0; transform: rotate(-90deg); }
        .progress-ring__bg { stroke: rgba(13,110,253,0.2); transition: stroke 0.3s; }
        .progress-ring__circle { transition: stroke-dashoffset 0.1s linear; transform-origin: 50% 50%; stroke-linecap: round; }
        @media (max-width: 768px) {
            .scroll-top-btn { bottom: 20px; right: 10px; width: 42px; height: 42px; }
            .scroll-top-icon { font-size: 1rem; }
            .progress-ring { width: 42px; height: 42px; }
        }
    </style>

    <!-- BACK TO TOP BUTTON -->
    <div class="scroll-top-btn" id="scrollTopBtn">
        <svg class="progress-ring" viewBox="0 0 48 48" style="width: 100%; height: 100%;">
            <circle class="progress-ring__bg" stroke-width="3" fill="transparent" r="22" cx="24" cy="24"/>
            <circle class="progress-ring__circle" stroke="var(--primary)" stroke-width="3" fill="transparent" r="22" cx="24" cy="24"/>
        </svg>
        <div class="scroll-top-icon">
            <i class="fas fa-arrow-up"></i>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const scrollBtn = document.getElementById('scrollTopBtn');
            const circle = document.querySelector('.progress-ring__circle');
            
            if (scrollBtn && circle) {
                const radius = circle.r.baseVal.value;
                const circumference = radius * 2 * Math.PI;
                
                circle.style.strokeDasharray = `${circumference} ${circumference}`;
                circle.style.strokeDashoffset = circumference;
                
                const updateProgress = () => {
                    const scrollTop = window.scrollY;
                    const docHeight = Math.max(
                        document.body.scrollHeight, document.documentElement.scrollHeight,
                        document.body.offsetHeight, document.documentElement.offsetHeight,
                        document.body.clientHeight, document.documentElement.clientHeight
                    ) - window.innerHeight;
                    
                    if (scrollTop > 150) {
                        scrollBtn.classList.add('show');
                    } else {
                        scrollBtn.classList.remove('show');
                    }
                    
                    if (docHeight > 0) {
                        const scrollPercent = scrollTop / docHeight;
                        const offset = circumference - (scrollPercent * circumference);
                        circle.style.strokeDashoffset = offset;
                    }
                };

                window.addEventListener('scroll', updateProgress, { passive: true });
                updateProgress();

                scrollBtn.addEventListener('click', () => {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                });
            }
        });
    </script>

    @stack('modals')

    <script>
        document.addEventListener('click', function (e) {
            if (e.target.closest('[data-bs-dismiss="modal"]') && document.activeElement) {
                document.activeElement.blur();
            }
        }, true);
        document.addEventListener('hide.bs.modal', function (e) {
            if (document.activeElement && e.target.contains(document.activeElement)) {
                document.activeElement.blur();
            }
        });
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form || form.method.toUpperCase() === 'GET' || e.defaultPrevented) return;
            if (form.dataset.submitting === 'true') { e.preventDefault(); return; }
            form.dataset.submitting = 'true';
            const btn = form.querySelector('button[type="submit"], input[type="submit"]');
            if (btn && !btn.disabled) {
                btn.disabled = true;
                if (btn.tagName === 'BUTTON') {
                    const txt = btn.textContent.trim().toLowerCase();
                    let label = 'Processing...';
                    if (txt.includes('upload')) label = 'Uploading...';
                    else if (txt.includes('update') || txt.includes('edit')) label = 'Updating...';
                    else if (txt.includes('delete') || txt.includes('remove')) label = 'Deleting...';
                    else if (txt.includes('save') || txt.includes('register') || txt.includes('add') || txt.includes('create')) label = 'Saving...';
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> ' + label;
                }
            }
        });

        // Sidebar toggle logic
        const desktopToggleBtn = document.getElementById('toggleBtn');
        const mobileToggleBtn = document.getElementById('mobileToggleBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        
        if(sidebar) {
            // Restore state for desktop
            const sidebarKey = 'sidebar-collapsed-{{ auth()->id() ?? "guest" }}-{{ auth()->user()->role ?? "admin" }}';
            if(localStorage.getItem(sidebarKey) === 'true' && window.innerWidth > 992) {
                sidebar.classList.add('collapsed');
            }
            requestAnimationFrame(() => document.documentElement.classList.remove('sidebar-preload-collapsed'));

            if(desktopToggleBtn) {
                desktopToggleBtn.onclick = () => {
                    if (window.innerWidth <= 992) {
                        sidebar.classList.remove('show');
                        if(overlay) overlay.classList.remove('show');
                    } else {
                        sidebar.classList.toggle('collapsed');
                        localStorage.setItem(sidebarKey, sidebar.classList.contains('collapsed'));
                    }
                };
            }

            if(mobileToggleBtn) {
                mobileToggleBtn.onclick = () => {
                    sidebar.classList.toggle('show');
                    if(overlay) overlay.classList.toggle('show');
                };
            }
            
            if(overlay) {
                overlay.onclick = () => { 
                    sidebar.classList.remove('show'); 
                    overlay.classList.remove('show'); 
                };
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Include SweetAlert partial if exists -->
    @if(view()->exists('partials.sweetalert'))
        @include('partials.sweetalert')
    @endif
    
    @stack('scripts')
    <script>
        // Global Search Logic
        const searchInput = document.getElementById('globalSearchInput');
        const clearBtn = document.getElementById('globalSearchClearBtn');
        const submitBtn = document.getElementById('globalSearchSubmitBtn');
        const resultsContainer = document.getElementById('globalSearchResults');
        const initialState = document.getElementById('globalSearchInitialState');
        let searchTimeout = null;

        if (searchInput) {
            searchInput.addEventListener('focus', function() {
                const dropdownMenu = document.getElementById('globalSearchDropdown');
                if (dropdownMenu) {
                    dropdownMenu.classList.add('show');
                }
            });

            searchInput.addEventListener('input', function() {
                const val = this.value.trim();
                if (val.length > 0) {
                    clearBtn.style.display = 'block';
                    submitBtn.style.display = 'block';
                    
                    if (val.length < 2) {
                        initialState.style.display = 'block';
                        initialState.innerHTML = '<p class="mb-0 text-muted" style="font-size: 0.85rem;">Keep typing...</p>';
                        resultsContainer.innerHTML = '';
                    } else {
                        initialState.style.display = 'block';
                        initialState.innerHTML = '<p class="mb-0 text-muted" style="font-size: 0.85rem;">Press Search or Enter to find results.</p>';
                        resultsContainer.innerHTML = '';
                    }
                } else {
                    clearBtn.style.display = 'none';
                    submitBtn.style.display = 'none';
                    resetSearch();
                }
            });

            clearBtn.addEventListener('click', function() {
                searchInput.value = '';
                clearBtn.style.display = 'none';
                submitBtn.style.display = 'none';
                resetSearch();
                searchInput.focus();
            });
        }

        function resetSearch() {
            resultsContainer.innerHTML = '';
            initialState.style.display = 'block';
            initialState.innerHTML = '<i class="fas fa-search fa-2x mb-2" style="opacity: 0.2;"></i><p class="mb-0" style="font-size: 0.85rem;">Type at least 2 characters to search...</p>';
        }

        window.performGlobalSearch = function() {
            const val = searchInput.value.trim();
            if (val.length < 2) return;
            
            initialState.style.display = 'block';
            initialState.innerHTML = '<div class="spinner-border spinner-border-sm text-primary mb-2" role="status"></div><p class="mb-0" style="font-size: 0.85rem;">Searching...</p>';
            resultsContainer.innerHTML = '';
            
            // Ensure dropdown is open safely
            try {
                const dropdownMenu = document.getElementById('globalSearchDropdown');
                if (dropdownMenu) {
                    dropdownMenu.classList.add('show');
                }
            } catch (e) {
                console.error(e);
            }

            fetch("{{ route('admin.global-search') }}?q=" + encodeURIComponent(val))
                .then(response => response.json())
                .then(data => {
                    initialState.style.display = 'none';
                    resultsContainer.innerHTML = '';

                    if (Object.keys(data).length === 0) {
                        resultsContainer.innerHTML = `
                            <div class="p-4 text-center">
                                <i class="fas fa-box-open fa-3x text-muted mb-3" style="opacity: 0.2;"></i>
                                <h6 class="text-heading fw-bold">No Results Found</h6>
                                <p class="text-muted small mb-0">We couldn't find anything matching "${val}".<br>Try checking your spelling or using different keywords.</p>
                            </div>
                        `;
                        return;
                    }

                    let html = '';
                    for (const [group, items] of Object.entries(data)) {
                        html += `<div class="dropdown-header" style="font-weight:700; color:var(--text-heading); background:var(--bg-muted); padding:6px 16px;">${group}</div>`;
                        items.forEach(item => {
                            html += `
                                <a class="dropdown-item d-flex align-items-center py-2" href="${item.url}">
                                    <div class="icon-wrap me-3 d-flex justify-content-center align-items-center" style="width:32px; height:32px; border-radius:8px; background:var(--bg-light); border:1px solid var(--border-light);">
                                        <i class="fas ${item.icon} ${item.color}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-bold" style="font-size:0.85rem; color:var(--text-body);">${item.title}</div>
                                        <div class="text-muted" style="font-size:0.75rem;">${item.subtitle}</div>
                                    </div>
                                </a>
                            `;
                        });
                    }
                    resultsContainer.innerHTML = html;
                })
                .catch(error => {
                    initialState.style.display = 'none';
                    resultsContainer.innerHTML = `
                        <div class="p-3 text-center text-danger">
                            <i class="fas fa-exclamation-circle mb-2"></i>
                            <p class="mb-0" style="font-size: 0.85rem;">An error occurred while searching.</p>
                        </div>
                    `;
                });
        };

        // --- Notification System JS ---
        document.addEventListener("DOMContentLoaded", function() {
            fetchNotifications();
            // Fetch periodically every 60 seconds
            setInterval(fetchNotifications, 60000);
        });

        function fetchNotifications() {
            fetch("{{ route('admin.notifications.fetch') }}")
                .then(response => response.json())
                .then(data => {
                    if(data.error) return;
                    
                    const badgeCount = document.getElementById('notificationBadgeCount');
                    const headerCount = document.getElementById('notificationHeaderCount');
                    const body = document.getElementById('notificationBody');
                    
                    if(data.count > 0) {
                        // Keep badge empty (just a red dot)
                        badgeCount.textContent = '';
                        badgeCount.classList.remove('d-none');
                        headerCount.textContent = data.count + ' New';
                        headerCount.classList.remove('d-none');
                    } else {
                        badgeCount.classList.add('d-none');
                        headerCount.classList.add('d-none');
                    }
                    
                    if(data.notifications.length === 0) {
                        body.innerHTML = '<div class="text-center py-4 text-muted" style="font-size:0.85rem;">No notifications found</div>';
                        return;
                    }
                    
                    let html = '';
                    data.notifications.forEach(notif => {
                        const icon = notif.data.icon || 'fa-info-circle';
                        const color = notif.data.color || 'primary';
                        // Format time
                        const date = new Date(notif.created_at);
                        const timeString = date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
                        
                        // Check if unread
                        const unreadClass = notif.read_at === null ? 'unread' : '';
                        
                        const url = notif.data.url || 'javascript:void(0)';
                        
                        html += `
                            <a class="dropdown-item notif-item ${unreadClass}" href="javascript:void(0)" onclick="markSingleAsReadAndRedirect('${notif.id}', '${url}')">
                                <div class="notif-icon bg-light-${color} text-${color}"><i class="fas ${icon}"></i></div>
                                <div class="notif-content">
                                    <div class="notif-title">${notif.data.title}</div>
                                    <div class="notif-desc">${notif.data.description}</div>
                                    <div class="notif-time">${timeString}</div>
                                </div>
                            </a>
                        `;
                    });
                    body.innerHTML = html;
                })
                .catch(err => console.error(err));
        }

        window.markSingleAsReadAndRedirect = function(id, url) {
            fetch(`/admin/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                if(url && url !== 'javascript:void(0)') {
                    window.location.href = url;
                }
            })
            .catch(err => {
                if(url && url !== 'javascript:void(0)') window.location.href = url;
            });
        };

        window.markNotificationsAsRead = function() {
            fetch("{{ route('admin.notifications.read') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    fetchNotifications();
                }
            });
        };
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.body.addEventListener('mousedown', function(e) {
                if (e.target.classList && e.target.classList.contains('form-select')) {
                    e.target.classList.toggle('arrow-up');
                }
            });
            document.body.addEventListener('change', function(e) {
                if (e.target.classList && e.target.classList.contains('form-select')) {
                    e.target.classList.remove('arrow-up');
                }
            });
            document.body.addEventListener('blur', function(e) {
                if (e.target.classList && e.target.classList.contains('form-select')) {
                    e.target.classList.remove('arrow-up');
                }
            }, true);
            // Click outside to close form-select
            document.addEventListener('click', function(e) {
                if (!e.target.classList || !e.target.classList.contains('form-select')) {
                    document.querySelectorAll('.form-select.arrow-up').forEach(function(el) {
                        el.classList.remove('arrow-up');
                    });
                }
                
                // Close global search dropdown when clicking outside
                const searchContainer = document.getElementById('globalSearchContainer');
                const searchDropdown = document.getElementById('globalSearchDropdown');
                if (searchContainer && searchDropdown && !searchContainer.contains(e.target)) {
                    searchDropdown.classList.remove('show');
                }
            });
        });
    </script>
@include('admin.partials.quick-add-modal')
</body>
</html>
