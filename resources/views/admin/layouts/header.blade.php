<header class="navbar navbar-expand-lg border-bottom sticky-top px-3 py-2">
    <div class="container-fluid px-0">
        <!-- Sidebar Toggle for Mobile -->
        <button class="btn btn-outline-secondary d-lg-none me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
            <i class="bi bi-list"></i>
        </button>

        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center me-auto me-lg-4" href="{{ route('admin.dashboard') }}">
            <div class="brand-icon bg-primary rounded-3 p-2 me-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px;">
                <i class="bi bi-shield-lock-fill text-white fs-5"></i>
            </div>
            <span class="fw-bold tracking-tight fs-5">VMS <span class="text-primary fs-6 fw-semibold">ERP</span></span>
        </a>

        <!-- Global Search Bar (ERP-wide search) -->
        <form class="d-none d-md-flex mx-auto col-lg-5 col-md-4 position-relative" role="search">
            <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-secondary">
                <i class="bi bi-search"></i>
            </span>
            <input class="form-control bg-body-tertiary border text-body-emphasis rounded-pill ps-5 py-2 placeholder-muted" 
                   type="search" 
                   placeholder="Search anything..." 
                   aria-label="Search"
                   style="font-size: 0.85rem;">
        </form>

        <!-- Right Side Nav Elements -->
        <div class="d-flex align-items-center ms-auto">
            
            <!-- Live Calendar Date & Time -->
            <div class="d-none d-xl-flex align-items-center me-3 text-secondary fs-7 fw-medium" id="currentDateDisplay">
                <i class="bi bi-calendar3 me-2 text-primary"></i>
                <span>Loading Date...</span>
            </div>

            <!-- Fullscreen Button -->
            <button class="btn btn-link text-secondary p-2 me-2 border-0 d-none d-md-inline-block no-caret" id="fullscreenToggleBtn" type="button" title="Toggle Fullscreen">
                <i class="bi bi-fullscreen fs-5"></i>
            </button>

            <!-- Theme Toggle Button -->
            <button class="btn btn-link text-secondary p-2 me-2 border-0 no-caret" id="themeToggleBtn" type="button" title="Toggle Light/Dark Theme">
                <i class="bi bi-moon-fill fs-5" id="themeBtnIcon"></i>
            </button>

            <!-- Notifications Dropdown -->
            <div class="dropdown me-3">
                <button class="btn btn-link text-secondary position-relative p-2 border-0 dropdown-toggle no-caret" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell-fill fs-5"></i>
                    <span class="position-absolute top-0 start-50 translate-middle-y badge rounded-pill bg-danger border border-white" style="font-size: 0.65rem; padding: 0.25em 0.45em;">
                        3
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border shadow-lg py-2 mt-2 align-middle" aria-labelledby="notificationDropdown" style="width: 290px; font-size: 0.85rem; border-radius: 12px;">
                    <li class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Notifications</span>
                        <a href="#" class="text-primary text-decoration-none" style="font-size: 0.75rem;">Clear all</a>
                    </li>
                    <li>
                        <a class="dropdown-item px-3 py-2.5 d-flex align-items-start border-bottom" href="#">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3 mt-1" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-box-arrow-in-right"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-semibold text-body-emphasis">New Inward vehicle logged</p>
                                <small class="text-muted">Truck DL-3C-5524 - Just now</small>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item px-3 py-2.5 d-flex align-items-start border-bottom" href="#">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3 mt-1" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-shield-exclamation"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-semibold text-body-emphasis">Low Stock Alert</p>
                                <small class="text-muted">Item: Spark Plug - 10m ago</small>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item px-3 py-2.5 d-flex align-items-start" href="#">
                            <div class="bg-success bg-opacity-10 text-success rounded-circle p-2 me-3 mt-1" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">
                                <i class="bi bi-check-circle"></i>
                            </div>
                            <div>
                                <p class="mb-0 fw-semibold text-body-emphasis">Job Card Approved</p>
                                <small class="text-muted">JC-2026-0001 - 25m ago</small>
                            </div>
                        </a>
                    </li>
                    <li class="text-center pt-2">
                        <a class="text-secondary text-decoration-none d-block py-1" href="#" style="font-size: 0.75rem;">View all notifications</a>
                    </li>
                </ul>
            </div>

            <!-- Profile Dropdown -->
            <div class="dropdown">
                <button class="btn btn-link text-decoration-none dropdown-toggle text-body d-flex align-items-center p-0 border-0" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-2 shadow-sm" style="width: 36px; height: 36px; font-size: 0.95rem; border: 2px solid rgba(255,255,255,0.15);">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
                    </div>
                    <span class="d-none d-md-inline text-secondary fs-7 pe-1">{{ Auth::user()->name ?? 'Administrator' }}</span>
                    <i class="bi bi-chevron-down text-secondary d-none d-md-inline ms-1" style="font-size: 0.75rem;"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border shadow-lg py-2 mt-2" aria-labelledby="profileDropdown" style="border-radius: 12px; min-width: 185px;">
                    <li class="px-3 py-2 border-bottom">
                        <p class="mb-0 fw-semibold">{{ Auth::user()->name ?? 'Admin User' }}</p>
                        <small class="text-muted d-block text-truncate" style="font-size: 0.75rem;">{{ Auth::user()->email ?? 'admin@vms.com' }}</small>
                    </li>
                    <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="bi bi-person-fill me-2 text-muted"></i> My Profile</a></li>
                    <li><a class="dropdown-item py-2" href="#"><i class="bi bi-gear-fill me-2 text-muted"></i> System Settings</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <!-- Logout Form -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item py-2 text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i> Log Out
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>

<!-- Client Side Date Display, Fullscreen & Theme Switching Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Current date & time updater
    function updateDateDisplay() {
        const options = { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' };
        const now = new Date();
        const dateStr = now.toLocaleDateString('en-US', options);
        const timeStr = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        const el = document.getElementById('currentDateDisplay');
        if (el) {
            el.querySelector('span').innerText = `${dateStr} | ${timeStr}`;
        }
    }
    updateDateDisplay();
    setInterval(updateDateDisplay, 30000);

    // Fullscreen Toggler
    const fsBtn = document.getElementById('fullscreenToggleBtn');
    if (fsBtn) {
        fsBtn.addEventListener('click', function() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => {
                    console.error(`Error attempting to enable fullscreen: ${err.message}`);
                });
            } else {
                document.exitFullscreen();
            }
        });
    }

    // Theme switching logic
    const themeBtn = document.getElementById('themeToggleBtn');
    const themeIcon = document.getElementById('themeBtnIcon');

    function updateIcon(theme) {
        if (theme === 'dark') {
            themeIcon.className = 'bi bi-sun-fill fs-5 text-warning';
        } else {
            themeIcon.className = 'bi bi-moon-fill fs-5 text-secondary';
        }
    }

    // Check default / current theme
    const activeTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
    updateIcon(activeTheme);

    if (themeBtn) {
        themeBtn.addEventListener('click', function() {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme');
            const targetTheme = currentTheme === 'dark' ? 'light' : 'dark';
            
            document.documentElement.setAttribute('data-bs-theme', targetTheme);
            localStorage.setItem('vms-theme', targetTheme);
            updateIcon(targetTheme);
            
            // Dispatch a global event to notify components (like Chart.js) that theme changed
            window.dispatchEvent(new Event('themeChanged'));
        });
    }
});
</script>
