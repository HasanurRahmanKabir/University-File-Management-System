<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <meta name="description" content="{{ $globalSettings['seo_meta_description'] ?? 'Student Dashboard — University File Management System' }}">
    <title>@yield('page-title', 'Student') — {{ $globalSettings['student_tab_title'] ?? 'Student Dashboard - File Management System' }}</title>
    @if(isset($globalSettings['student_favicon']) && $globalSettings['student_favicon'])
        <link rel="icon" type="image/x-icon" href="{{ asset('storage/' . $globalSettings['student_favicon']) }}">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/student.css') }}?v={{ file_exists(public_path('css/student.css')) ? filemtime(public_path('css/student.css')) : '1.0' }}">
    @stack('styles')
    <script>
        if (localStorage.getItem('sidebar-collapsed-{{ auth()->id() ?? "guest" }}-{{ auth()->user()->role ?? "student" }}') === 'true' && window.innerWidth > 992) {
            document.documentElement.classList.add('sidebar-preload-collapsed');
        }
    </script>
    <style>
        html.sidebar-preload-collapsed .sidebar,
        html.sidebar-preload-collapsed .sidebar *,
        html.sidebar-preload-collapsed .main {
            transition: none !important;
        }
    </style>
</head>
<body>

<div class="sb-overlay" id="overlay"></div>

<!-- SIDEBAR -->
@include('layouts.partials.student-sidebar')
<script>
    if (document.documentElement.classList.contains('sidebar-preload-collapsed')) {
        var sb = document.getElementById('sidebar');
        if (sb) sb.classList.add('collapsed');
    }
</script>

<!-- MAIN -->
<div class="main">
    
    <!-- TOPBAR -->
    @include('layouts.partials.student-topbar')

    <!-- PAGE CONTENT -->
    <main class="page-content">
        @yield('content')
    </main>

    <!-- FOOTER -->
    @include('layouts.partials.footer')

</div>

<!-- BACK TO TOP BUTTON -->
<div class="scroll-top-btn" id="scrollTopBtn">
    <svg class="progress-ring" width="48" height="48">
        <circle class="progress-ring__bg" stroke="var(--primary-light)" stroke-width="3" fill="transparent" r="22" cx="24" cy="24"/>
        <circle class="progress-ring__circle" stroke="var(--primary)" stroke-width="3" fill="transparent" r="22" cx="24" cy="24"/>
    </svg>
    <div class="scroll-top-icon">
        <i class="fas fa-arrow-up"></i>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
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
    document.addEventListener("DOMContentLoaded", function() {
        // Sidebar toggle logic
        const desktopToggleBtn = document.getElementById('toggleBtn');
        const mobileToggleBtn = document.getElementById('mobileToggleBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        
        if(sidebar) {
            // Restore state for desktop
            const sidebarKey = 'sidebar-collapsed-{{ auth()->id() ?? "guest" }}-{{ auth()->user()->role ?? "student" }}';
            if(localStorage.getItem(sidebarKey) === 'true' && window.innerWidth > 992) {
                sidebar.classList.add('collapsed');
            }
            requestAnimationFrame(() => document.documentElement.classList.remove('sidebar-preload-collapsed'));

            const syncBodyLock = () => {
                document.body.classList.toggle('sb-open', sidebar.classList.contains('show'));
            };

            if(desktopToggleBtn) {
                desktopToggleBtn.onclick = () => {
                    if (window.innerWidth <= 992) {
                        sidebar.classList.remove('show');
                        if(overlay) overlay.classList.remove('show');
                        syncBodyLock();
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
                    syncBodyLock();
                };
            }
            
            if(overlay) {
                overlay.onclick = () => { 
                    sidebar.classList.remove('show'); 
                    overlay.classList.remove('show');
                    syncBodyLock();
                };
            }

            window.addEventListener('resize', () => {
                if (window.innerWidth > 992) {
                    sidebar.classList.remove('show');
                    if(overlay) overlay.classList.remove('show');
                    document.body.classList.remove('sb-open');
                }
            });
        }
    });

    // Back to Top Logic
    const scrollBtn = document.getElementById('scrollTopBtn');
    const circle = document.querySelector('.progress-ring__circle');
    
    if (scrollBtn && circle) {
        // Only run logic if screen is large enough or if we want it everywhere
        // Get the radius and circumference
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
            
            // Show/hide button
            if (scrollTop > 150) {
                scrollBtn.classList.add('show');
            } else {
                scrollBtn.classList.remove('show');
            }
            
            // Update progress ring
            if (docHeight > 0) {
                const scrollPercent = scrollTop / docHeight;
                const offset = circumference - (scrollPercent * circumference);
                circle.style.strokeDashoffset = offset;
            }
        };

        window.addEventListener('scroll', updateProgress, { passive: true });
        // Initial call in case page is refreshed while scrolled down
        updateProgress();

        scrollBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }
</script>
@include('partials.sweetalert')
@stack('modals')
@stack('scripts')

</body>
</html>
