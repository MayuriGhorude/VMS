<!-- Sidebar Component -->
<nav class="sidebar col-lg-3 col-xl-2 min-vh-100 p-0 collapse d-lg-block" id="sidebarCollapse">
    <div class="sticky-top pt-3 flex-column" style="top: 70px; height: calc(100vh - 70px); overflow-y: auto;">
        
        <!-- SECTION: DASHBOARD -->
        <div class="px-4 mb-2">
            <span class="text-uppercase fw-bold tracking-wider fs-8 text-secondary opacity-75" style="letter-spacing: 0.08em;">Core</span>
        </div>
        <ul class="nav flex-column px-3 mb-4">
            <li class="nav-item mb-1">
                <a href="{{ route('admin.dashboard') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-3 fs-5"></i>
                    <span class="fw-medium">Dashboard</span>
                </a>
            </li>
        </ul>

        <!-- SECTION: MASTERS -->
        <div class="px-4 mb-2">
            <span class="text-uppercase fw-bold tracking-wider fs-8 text-secondary opacity-75" style="letter-spacing: 0.08em;">Masters & Directory</span>
        </div>
        <ul class="nav flex-column px-3 mb-4">
            <!-- Collapsible Master Settings -->
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none" 
                   data-bs-toggle="collapse" 
                   href="#mastersCollapse" 
                   role="button" 
                   aria-expanded="{{ Request::routeIs('admin.master.*') ? 'true' : 'false' }}" 
                   aria-controls="mastersCollapse">
                    <i class="bi bi-gear-wide-connected me-3 fs-5"></i>
                    <span class="fw-medium">Master Settings</span>
                    <i class="bi bi-chevron-down ms-auto fs-7"></i>
                </a>
                <div class="collapse {{ Request::routeIs('admin.master.*') ? 'show' : '' }}" id="mastersCollapse">
                    <ul class="nav flex-column ps-4 ms-2 mt-1 border-start border-secondary border-opacity-25">
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.items.index') }}" class="nav-link py-2 px-3 {{ Request::routeIs('admin.master.items.*') ? 'active-submenu text-white fw-semibold' : 'text-secondary' }} rounded-2 fs-7">Item Master</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.car-companies.index') }}" class="nav-link py-2 px-3 {{ Request::routeIs('admin.master.car-companies.*') ? 'active-submenu text-white fw-semibold' : 'text-secondary' }} rounded-2 fs-7">Car Companies</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.car-models.index') }}" class="nav-link py-2 px-3 {{ Request::routeIs('admin.master.car-models.*') ? 'active-submenu text-white fw-semibold' : 'text-secondary' }} rounded-2 fs-7">Car Models</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.car-sub-models.index') }}" class="nav-link py-2 px-3 {{ Request::routeIs('admin.master.car-sub-models.*') ? 'active-submenu text-white fw-semibold' : 'text-secondary' }} rounded-2 fs-7">Car Sub Models</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.work-masters.index') }}" class="nav-link py-2 px-3 {{ Request::routeIs('admin.master.work-masters.*') ? 'active-submenu text-white fw-semibold' : 'text-secondary' }} rounded-2 fs-7">Labour Master</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.technicians.index') }}" class="nav-link py-2 px-3 {{ Request::routeIs('admin.master.technicians.*') ? 'active-submenu text-white fw-semibold' : 'text-secondary' }} rounded-2 fs-7">Technician Master</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.service-advisors.index') }}" class="nav-link py-2 px-3 {{ Request::routeIs('admin.master.service-advisors.*') ? 'active-submenu text-white fw-semibold' : 'text-secondary' }} rounded-2 fs-7">Service Advisor</a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Vendors -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.vendors.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.vendors.*') ? 'active' : '' }}">
                    <i class="bi bi-building-up me-3 fs-5"></i>
                    <span class="fw-medium">Vendors</span>
                </a>
            </li>

            <!-- Customers -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.customers.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge me-3 fs-5"></i>
                    <span class="fw-medium">Customers</span>
                </a>
            </li>

            <!-- Vehicles -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.vehicles.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.vehicles.*') ? 'active' : '' }}">
                    <i class="bi bi-car-front-fill me-3 fs-5"></i>
                    <span class="fw-medium">Vehicles</span>
                </a>
            </li>
        </ul>

        <!-- SECTION: INVENTORY -->
        <div class="px-4 mb-2">
            <span class="text-uppercase fw-bold tracking-wider fs-8 text-secondary opacity-75" style="letter-spacing: 0.08em;">Inventory</span>
        </div>
        <ul class="nav flex-column px-3 mb-4">
            <!-- Inwards -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.inwards.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.inwards.*') ? 'active' : '' }}">
                    <i class="bi bi-box-arrow-in-right me-3 fs-5"></i>
                    <span class="fw-medium">Inward Entries</span>
                </a>
            </li>

            <!-- Stock Status -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.stocks.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.stocks.*') || Request::routeIs('admin.stock-adjustments.*') ? 'active' : '' }}">
                    <i class="bi bi-boxes me-3 fs-5"></i>
                    <span class="fw-medium">Stock Status</span>
                </a>
            </li>

            <!-- Consumptions -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.consumptions.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.consumptions.*') ? 'active' : '' }}">
                    <i class="bi bi-box-arrow-right me-3 fs-5"></i>
                    <span class="fw-medium">Consumptions</span>
                </a>
            </li>
        </ul>

        <!-- SECTION: WORKSHOP -->
        <div class="px-4 mb-2">
            <span class="text-uppercase fw-bold tracking-wider fs-8 text-secondary opacity-75" style="letter-spacing: 0.08em;">Workshop</span>
        </div>
        <ul class="nav flex-column px-3 mb-4">
            <!-- Job Cards -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.job-cards.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.job-cards.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-spreadsheet me-3 fs-5"></i>
                    <span class="fw-medium">Job Cards</span>
                </a>
            </li>

            <!-- Quotations -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.quotations.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.quotations.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-square-quote me-3 fs-5"></i>
                    <span class="fw-medium">Quotations</span>
                </a>
            </li>
        </ul>

        <!-- SECTION: BILLING -->
        <div class="px-4 mb-2">
            <span class="text-uppercase fw-bold tracking-wider fs-8 text-secondary opacity-75" style="letter-spacing: 0.08em;">Billing</span>
        </div>
        <ul class="nav flex-column px-3 mb-4">
            <!-- GST Invoices -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.invoices.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.invoices.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff me-3 fs-5"></i>
                    <span class="fw-medium">GST Invoices</span>
                </a>
            </li>
        </ul>

        <!-- SECTION: REPORTS & HELP -->
        <div class="px-4 mb-2">
            <span class="text-uppercase fw-bold tracking-wider fs-8 text-secondary opacity-75" style="letter-spacing: 0.08em;">Analytics & Help</span>
        </div>
        <ul class="nav flex-column px-3 mb-4">
            <!-- Reports -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.reports.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up me-3 fs-5"></i>
                    <span class="fw-medium">Reports & Analytics</span>
                </a>
            </li>

            <!-- Settings / Profile -->
            <li class="nav-item mb-1">
                <a href="{{ route('profile.edit') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('profile.edit') ? 'active' : '' }}">
                    <i class="bi bi-person-gear me-3 fs-5"></i>
                    <span class="fw-medium">Configuration</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

<!-- Offcanvas Sidebar for Mobile View -->
<div class="offcanvas offcanvas-start bg-dark text-white border-end border-secondary" tabindex="-1" id="sidebarOffcanvas" aria-labelledby="sidebarOffcanvasLabel" style="width: 280px;">
    <div class="offcanvas-header border-bottom border-secondary py-3">
        <h5 class="offcanvas-title d-flex align-items-center" id="sidebarOffcanvasLabel">
            <div class="brand-icon bg-primary rounded-3 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                <i class="bi bi-shield-lock-fill text-white fs-5"></i>
            </div>
            <span class="fw-bold tracking-tight text-white fs-5">VMS <span class="text-primary fs-6">ERP</span></span>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0 flex-column" style="overflow-y: auto; background-color: var(--erp-bg-sidebar) !important;">
        
        <!-- Mobile Navigation List -->
        <div class="px-4 py-3">
            <span class="text-uppercase fw-bold tracking-wider fs-8 text-secondary opacity-75" style="letter-spacing: 0.08em;">Navigation</span>
        </div>
        <ul class="nav flex-column px-3 mb-4">
            <li class="nav-item mb-1">
                <a href="{{ route('admin.dashboard') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-3 fs-5"></i>
                    <span class="fw-medium">Dashboard</span>
                </a>
            </li>
            
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none" 
                   data-bs-toggle="collapse" 
                   href="#mobileMastersCollapse" 
                   role="button" 
                   aria-expanded="{{ Request::routeIs('admin.master.*') ? 'true' : 'false' }}">
                    <i class="bi bi-gear-wide-connected me-3 fs-5"></i>
                    <span class="fw-medium">Master Settings</span>
                    <i class="bi bi-chevron-down ms-auto fs-7"></i>
                </a>
                <div class="collapse {{ Request::routeIs('admin.master.*') ? 'show' : '' }}" id="mobileMastersCollapse">
                    <ul class="nav flex-column ps-4 ms-2 mt-1 border-start border-secondary border-opacity-25">
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.items.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.items.*') ? 'text-white' : 'text-secondary' }} rounded-2 fs-7">Item Master</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.car-companies.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.car-companies.*') ? 'text-white' : 'text-secondary' }} rounded-2 fs-7">Car Companies</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.car-models.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.car-models.*') ? 'text-white' : 'text-secondary' }} rounded-2 fs-7">Car Models</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.work-masters.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.work-masters.*') ? 'text-white' : 'text-secondary' }} rounded-2 fs-7">Labour Master</a>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item mb-1">
                <a href="{{ route('admin.vendors.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.vendors.*') ? 'active' : '' }}">
                    <i class="bi bi-building-up me-3 fs-5"></i>
                    <span class="fw-medium">Vendors</span>
                </a>
            </li>

            <li class="nav-item mb-1">
                <a href="{{ route('admin.customers.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.customers.*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge me-3 fs-5"></i>
                    <span class="fw-medium">Customers</span>
                </a>
            </li>

            <li class="nav-item mb-1">
                <a href="{{ route('admin.vehicles.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.vehicles.*') ? 'active' : '' }}">
                    <i class="bi bi-car-front-fill me-3 fs-5"></i>
                    <span class="fw-medium">Vehicles</span>
                </a>
            </li>

            <li class="nav-item mb-1">
                <a href="{{ route('admin.inwards.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.inwards.*') ? 'active' : '' }}">
                    <i class="bi bi-box-arrow-in-right me-3 fs-5"></i>
                    <span class="fw-medium">Inwards</span>
                </a>
            </li>

            <li class="nav-item mb-1">
                <a href="{{ route('admin.stocks.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.stocks.*') ? 'active' : '' }}">
                    <i class="bi bi-boxes me-3 fs-5"></i>
                    <span class="fw-medium">Stock Status</span>
                </a>
            </li>

            <li class="nav-item mb-1">
                <a href="{{ route('admin.job-cards.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.job-cards.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-spreadsheet me-3 fs-5"></i>
                    <span class="fw-medium">Job Cards</span>
                </a>
            </li>

            <li class="nav-item mb-1">
                <a href="{{ route('admin.quotations.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.quotations.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-square-quote me-3 fs-5"></i>
                    <span class="fw-medium">Quotations</span>
                </a>
            </li>

            <li class="nav-item mb-1">
                <a href="{{ route('admin.invoices.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.invoices.*') ? 'active' : '' }}">
                    <i class="bi bi-receipt-cutoff me-3 fs-5"></i>
                    <span class="fw-medium">GST Invoices</span>
                </a>
            </li>

            <li class="nav-item mb-1">
                <a href="{{ route('admin.reports.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.reports.*') ? 'active' : '' }}">
                    <i class="bi bi-graph-up me-3 fs-5"></i>
                    <span class="fw-medium">Reports</span>
                </a>
            </li>
        </ul>
    </div>
</div>

<style>
/* Submenu Active item highlight */
.active-submenu {
    background-color: rgba(var(--erp-primary-rgb), 0.15) !important;
    color: var(--erp-primary) !important;
}
.sidebar {
    background-color: var(--erp-bg-sidebar) !important;
}
.sidebar .nav-link {
    transition: all 0.2s ease;
    font-size: 0.875rem;
}
.sidebar .nav-link .bi-chevron-down {
    transition: transform 0.2s ease;
}
.sidebar .nav-link[aria-expanded="true"] .bi-chevron-down {
    transform: rotate(180deg);
}
</style>
