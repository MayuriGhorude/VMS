<header class="navbar navbar-expand-lg navbar-dark bg-dark border-bottom border-secondary sticky-top px-3 py-2 shadow-sm">
    <div class="container-fluid px-0">
        <!-- Sidebar Toggle for Mobile -->
        <button class="btn btn-outline-light d-lg-none me-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas" aria-controls="sidebarOffcanvas">
            <i class="bi bi-list"></i>
        </button>

        <!-- Brand Logo -->
        <a class="navbar-brand d-flex align-items-center me-auto me-lg-4" href="{{ route('admin.dashboard') }}">
            <div class="brand-icon bg-primary bg-gradient rounded-3 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                <i class="bi bi-shield-lock-fill text-white fs-5"></i>
            </div>
            <span class="fw-bold tracking-tight text-white fs-5">VMS <span class="text-primary fs-6">ERP</span></span>
        </a>

        <!-- Global Search Bar (ERP-wide search) -->
        <form class="d-none d-md-flex mx-auto col-lg-5 col-md-6 position-relative" role="search">
            <span class="position-absolute top-50 start-0 translate-middle-y ps-3 text-muted">
                <i class="bi bi-search"></i>
            </span>
            <input class="form-control bg-secondary bg-opacity-25 border-0 text-white rounded-pill ps-5 py-2 shadow-none-focus placeholder-muted" 
                   type="search" 
                   placeholder="Search vendors, customers, vehicles or gate logs..." 
                   aria-label="Search"
                   style="font-size: 0.9rem; transition: background 0.25s ease;">
        </form>

        <!-- Right Side Nav Elements -->
        <div class="d-flex align-items-center ms-auto">
            <!-- System Status indicator -->
            <div class="d-none d-xl-flex align-items-center me-4 text-white-50 fs-7">
                <span class="me-2"><i class="bi bi-circle-fill text-success" style="font-size: 0.55rem; animation: pulse 2s infinite;"></i> Gate 1 Active</span>
            </div>

            <!-- Notifications Dropdown -->
            <div class="dropdown me-3">
                <button class="btn btn-link text-white-50 position-relative p-2 border-0 dropdown-toggle no-caret" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bell-fill fs-5"></i>
                    <span class="position-absolute top-0 start-50 translate-middle-y badge rounded-pill bg-danger border border-dark" style="font-size: 0.65rem; padding: 0.25em 0.45em;">
                        4
                    </span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border border-secondary shadow-lg py-2 mt-2 align-middle" aria-labelledby="notificationDropdown" style="width: 290px; font-size: 0.85rem; border-radius: 12px;">
                    <li class="px-3 py-2 border-bottom border-secondary d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-white">System Notifications</span>
                        <a href="#" class="text-primary text-decoration-none" style="font-size: 0.75rem;">Clear all</a>
                    </li>
                    <li>
                        <a class="dropdown-item px-3 py-2.5 d-flex align-items-start border-bottom border-secondary border-opacity-50" href="#">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-3 mt-1">
                                <i class="bi bi-box-arrow-in-right"></i>
                            </div>
                            <div>
                                <p class="mb-0 text-white fw-semibold">New Inward vehicle logged</p>
                                <small class="text-muted">Truck DL-3C-5524 - Just now</small>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item px-3 py-2.5 d-flex align-items-start border-bottom border-secondary border-opacity-50" href="#">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-2 me-3 mt-1">
                                <i class="bi bi-shield-exclamation"></i>
                            </div>
                            <div>
                                <p class="mb-0 text-white fw-semibold">Gate 2 Connection Lost</p>
                                <small class="text-muted">System alert - 10m ago</small>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item px-3 py-2.5 d-flex align-items-start border-bottom border-secondary border-opacity-50" href="#">
                            <div class="bg-info bg-opacity-10 text-info rounded-circle p-2 me-3 mt-1">
                                <i class="bi bi-person-fill-check"></i>
                            </div>
                            <div>
                                <p class="mb-0 text-white fw-semibold">Customer Check-in Complete</p>
                                <small class="text-muted">Alice Smith - 25m ago</small>
                            </div>
                        </a>
                    </li>
                    <li class="text-center pt-2">
                        <a class="text-white-50 text-decoration-none d-block py-1" href="#" style="font-size: 0.75rem;">View all notifications</a>
                    </li>
                </ul>
            </div>

            <!-- Profile Dropdown -->
            <div class="dropdown">
                <button class="btn btn-link text-decoration-none dropdown-toggle text-white d-flex align-items-center p-0 border-0" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="avatar bg-primary bg-gradient text-white rounded-circle d-flex align-items-center justify-content-center fw-bold me-2 shadow-sm" style="width: 36px; height: 36px; font-size: 0.95rem; border: 2px solid rgba(255,255,255,0.1);">
                        {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 2)) }}
                    </div>
                    <span class="d-none d-md-inline text-white-50 fs-7 pe-1">{{ Auth::user()->name ?? 'Administrator' }}</span>
                    <i class="bi bi-chevron-down text-white-50 d-none d-md-inline ms-1" style="font-size: 0.75rem;"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border border-secondary shadow-lg py-2 mt-2" aria-labelledby="profileDropdown" style="border-radius: 12px; min-width: 185px;">
                    <li class="px-3 py-2 border-bottom border-secondary">
                        <p class="mb-0 fw-semibold text-white">{{ Auth::user()->name ?? 'Admin User' }}</p>
                        <small class="text-muted d-block text-truncate" style="font-size: 0.75rem;">{{ Auth::user()->email ?? 'admin@vms.com' }}</small>
                    </li>
                    <li><a class="dropdown-item py-2" href="{{ route('profile.edit') }}"><i class="bi bi-person-fill me-2 text-muted"></i> My Profile</a></li>
                    <li><a class="dropdown-item py-2" href="#"><i class="bi bi-gear-fill me-2 text-muted"></i> System Settings</a></li>
                    <li><hr class="dropdown-divider border-secondary"></li>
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
