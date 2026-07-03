<!-- Sidebar Component -->
<nav class="sidebar col-lg-3 col-xl-2 bg-dark border-end border-secondary min-vh-100 p-0 collapse d-lg-block" id="sidebarCollapse">
    <div class="sticky-top pt-3 flex-column" style="top: 70px; height: calc(100vh - 70px); overflow-y: auto;">
        
        <!-- Section: Core -->
        <div class="px-3 mb-2">
            <span class="text-uppercase text-white-50 fw-bold tracking-wider" style="font-size: 0.72rem; letter-spacing: 0.08em;">Core Module</span>
        </div>
        <ul class="nav flex-column px-2 mb-4">
            <li class="nav-item mb-1">
                <a href="{{ route('admin.dashboard') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.dashboard') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-speedometer2 me-3 fs-5"></i>
                    <span class="fw-medium">Dashboard</span>
                </a>
            </li>
        </ul>

        <!-- Section: ERP / CRM Modules -->
        <div class="px-3 mb-2">
            <span class="text-uppercase text-white-50 fw-bold tracking-wider" style="font-size: 0.72rem; letter-spacing: 0.08em;">Business Directory</span>
        </div>
        <ul class="nav flex-column px-2 mb-4">
            <!-- Masters Dropdown Menu -->
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none text-white-50 hover-bg-secondary" 
                   data-bs-toggle="collapse" 
                   href="#mastersCollapse" 
                   role="button" 
                   aria-expanded="{{ Request::routeIs('admin.master.items.*') || Request::routeIs('admin.master.car-companies.*') || Request::routeIs('admin.master.car-models.*') || Request::routeIs('admin.master.car-sub-models.*') ? 'true' : 'false' }}" 
                   aria-controls="mastersCollapse">
                    <i class="bi bi-shield-lock me-3 fs-5"></i>
                    <span class="fw-medium">Master Settings</span>
                    <i class="bi bi-chevron-down ms-auto fs-7"></i>
                </a>
                <div class="collapse {{ Request::routeIs('admin.master.items.*') || Request::routeIs('admin.master.car-companies.*') || Request::routeIs('admin.master.car-models.*') || Request::routeIs('admin.master.car-sub-models.*') || Request::routeIs('admin.master.work-masters.*') || Request::routeIs('admin.master.technicians.*') || Request::routeIs('admin.master.service-advisors.*') ? 'show' : '' }}" id="mastersCollapse">
                    <ul class="nav flex-column ps-4 ms-2 mt-1 border-start border-secondary">
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.items.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.items.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Item Master</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.car-companies.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.car-companies.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Car Companies</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.car-models.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.car-models.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Car Models</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.car-sub-models.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.car-sub-models.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Car Sub Models</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.work-masters.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.work-masters.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Labour Master</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.technicians.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.technicians.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Technician Master</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.service-advisors.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.service-advisors.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Service Advisor</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="#" class="nav-link py-1.5 px-3 text-white-50 hover-bg-secondary rounded-2 fs-7">User Accounts</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="#" class="nav-link py-1.5 px-3 text-white-50 hover-bg-secondary rounded-2 fs-7">Facility Gates</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="#" class="nav-link py-1.5 px-3 text-white-50 hover-bg-secondary rounded-2 fs-7">Departments</a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Vendors -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.vendors.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.vendors.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-building-up me-3 fs-5"></i>
                    <span class="fw-medium">Vendors</span>
                </a>
            </li>

            <!-- Customers -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.customers.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.customers.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-person-badge-fill me-3 fs-5"></i>
                    <span class="fw-medium">Customers</span>
                </a>
            </li>

            <!-- Vehicles -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.vehicles.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.vehicles.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-truck me-3 fs-5"></i>
                    <span class="fw-medium">Vehicles</span>
                </a>
            </li>
        </ul>

        <!-- Section: Operations -->
        <div class="px-3 mb-2">
            <span class="text-uppercase text-white-50 fw-bold tracking-wider" style="font-size: 0.72rem; letter-spacing: 0.08em;">Operations</span>
        </div>
        <ul class="nav flex-column px-2 mb-4">
            <!-- Inward Entries -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.inwards.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.inwards.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-box-arrow-in-right me-3 fs-5"></i>
                    <span class="fw-medium">Inward Entries</span>
                </a>
            </li>

            <!-- Stock Status -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.stocks.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.stocks.*') || Request::routeIs('admin.stock-adjustments.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-boxes me-3 fs-5"></i>
                    <span class="fw-medium">Stock Status</span>
                </a>
            </li>

            <!-- Job Cards -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.job-cards.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.job-cards.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-card-checklist me-3 fs-5"></i>
                    <span class="fw-medium">Job Cards</span>
                </a>
            </li>

            <!-- Quotations -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.quotations.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.quotations.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-chat-square-quote me-3 fs-5"></i>
                    <span class="fw-medium">Quotations</span>
                </a>
            </li>

            <!-- Consumptions -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.consumptions.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.consumptions.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-box-arrow-right me-3 fs-5"></i>
                    <span class="fw-medium">Material Consumptions</span>
                </a>
            </li>

            <!-- Invoices -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.invoices.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.invoices.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-file-earmark-ruled me-3 fs-5"></i>
                    <span class="fw-medium">GST Invoices</span>
                </a>
            </li>
            
            <!-- Reports -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.reports.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.reports.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-file-earmark-bar-graph me-3 fs-5"></i>
                    <span class="fw-medium">Reports & Analytics</span>
                </a>
            </li>
        </ul>

        <!-- Section: System -->
        <div class="px-3 mb-2 mt-auto">
            <span class="text-uppercase text-white-50 fw-bold tracking-wider" style="font-size: 0.72rem; letter-spacing: 0.08em;">System Help</span>
        </div>
        <ul class="nav flex-column px-2 mb-3">
            <li class="nav-item mb-1">
                <a href="#" class="nav-link d-flex align-items-center py-2 px-3 rounded-3 text-decoration-none text-white-50 hover-bg-secondary">
                    <i class="bi bi-gear-fill me-3 fs-5"></i>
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
            <div class="brand-icon bg-primary bg-gradient rounded-3 p-2 me-2 d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                <i class="bi bi-shield-lock-fill text-white fs-5"></i>
            </div>
            <span class="fw-bold tracking-tight text-white fs-5">VMS <span class="text-primary fs-6">ERP</span></span>
        </h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0 flex-column" style="overflow-y: auto;">
        
        <!-- Section: Core -->
        <div class="px-3 py-3">
            <span class="text-uppercase text-white-50 fw-bold tracking-wider" style="font-size: 0.72rem;">Core Module</span>
        </div>
        <ul class="nav flex-column px-2 mb-4">
            <li class="nav-item mb-1">
                <a href="{{ route('admin.dashboard') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.dashboard') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-speedometer2 me-3 fs-5"></i>
                    <span class="fw-medium">Dashboard</span>
                </a>
            </li>
        </ul>

        <!-- Section: ERP / CRM Modules -->
        <div class="px-3 mb-2">
            <span class="text-uppercase text-white-50 fw-bold tracking-wider" style="font-size: 0.72rem;">Business Directory</span>
        </div>
        <ul class="nav flex-column px-2 mb-4">
            <!-- Masters Collapse -->
            <li class="nav-item mb-1">
                <a class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none text-white-50 hover-bg-secondary" 
                   data-bs-toggle="collapse" 
                   href="#mobileMastersCollapse" 
                   role="button" 
                    aria-expanded="{{ Request::routeIs('admin.master.items.*') || Request::routeIs('admin.master.car-companies.*') || Request::routeIs('admin.master.car-models.*') || Request::routeIs('admin.master.car-sub-models.*') || Request::routeIs('admin.master.work-masters.*') || Request::routeIs('admin.master.technicians.*') ? 'true' : 'false' }}" 
                    aria-controls="mobileMastersCollapse">
                    <i class="bi bi-shield-lock me-3 fs-5"></i>
                    <span class="fw-medium">Master Settings</span>
                    <i class="bi bi-chevron-down ms-auto fs-7"></i>
                </a>
                    aria-expanded="{{ Request::routeIs('admin.master.items.*') || Request::routeIs('admin.master.car-companies.*') || Request::routeIs('admin.master.car-models.*') || Request::routeIs('admin.master.car-sub-models.*') || Request::routeIs('admin.master.work-masters.*') || Request::routeIs('admin.master.technicians.*') || Request::routeIs('admin.master.service-advisors.*') ? 'true' : 'false' }}" 
                    aria-controls="mobileMastersCollapse">
                    <i class="bi bi-shield-lock me-3 fs-5"></i>
                    <span class="fw-medium">Master Settings</span>
                    <i class="bi bi-chevron-down ms-auto fs-7"></i>
                </a>
                <div class="collapse {{ Request::routeIs('admin.master.items.*') || Request::routeIs('admin.master.car-companies.*') || Request::routeIs('admin.master.car-models.*') || Request::routeIs('admin.master.car-sub-models.*') || Request::routeIs('admin.master.work-masters.*') || Request::routeIs('admin.master.technicians.*') || Request::routeIs('admin.master.service-advisors.*') ? 'show' : '' }}" id="mobileMastersCollapse">
                    <ul class="nav flex-column ps-4 ms-2 mt-1 border-start border-secondary">
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.items.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.items.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Item Master</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.car-companies.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.car-companies.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Car Companies</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.car-models.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.car-models.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Car Models</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.car-sub-models.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.car-sub-models.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Car Sub Models</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.work-masters.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.work-masters.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Labour Master</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.technicians.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.technicians.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Technician Master</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="{{ route('admin.master.service-advisors.index') }}" class="nav-link py-1.5 px-3 {{ Request::routeIs('admin.master.service-advisors.*') ? 'text-white bg-primary bg-opacity-20' : 'text-white-50 hover-bg-secondary' }} rounded-2 fs-7">Service Advisor</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="#" class="nav-link py-1.5 px-3 text-white-50 hover-bg-secondary rounded-2 fs-7">User Accounts</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="#" class="nav-link py-1.5 px-3 text-white-50 hover-bg-secondary rounded-2 fs-7">Facility Gates</a>
                        </li>
                        <li class="nav-item mb-1">
                            <a href="#" class="nav-link py-1.5 px-3 text-white-50 hover-bg-secondary rounded-2 fs-7">Departments</a>
                        </li>
                    </ul>
                </div>
            </li>

            <!-- Vendors -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.vendors.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.vendors.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-building-up me-3 fs-5"></i>
                    <span class="fw-medium">Vendors</span>
                </a>
            </li>

            <!-- Customers -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.customers.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.customers.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-person-badge-fill me-3 fs-5"></i>
                    <span class="fw-medium">Customers</span>
                </a>
            </li>

            <!-- Vehicles -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.vehicles.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.vehicles.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-truck me-3 fs-5"></i>
                    <span class="fw-medium">Vehicles</span>
                </a>
            </li>
        </ul>

        <!-- Section: Operations -->
        <div class="px-3 mb-2">
            <span class="text-uppercase text-white-50 fw-bold tracking-wider" style="font-size: 0.72rem;">Operations</span>
        </div>
        <ul class="nav flex-column px-2 mb-4">
            <!-- Inward Entries -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.inwards.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.inwards.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-box-arrow-in-right me-3 fs-5"></i>
                    <span class="fw-medium">Inward Entries</span>
                </a>
            </li>

            <!-- Stock Status -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.stocks.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.stocks.*') || Request::routeIs('admin.stock-adjustments.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-boxes me-3 fs-5"></i>
                    <span class="fw-medium">Stock Status</span>
                </a>
            </li>

            <!-- Job Cards -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.job-cards.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.job-cards.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-card-checklist me-3 fs-5"></i>
                    <span class="fw-medium">Job Cards</span>
                </a>
            </li>

            <!-- Quotations -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.quotations.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.quotations.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-chat-square-quote me-3 fs-5"></i>
                    <span class="fw-medium">Quotations</span>
                </a>
            </li>

            <!-- Consumptions -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.consumptions.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.consumptions.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-box-arrow-right me-3 fs-5"></i>
                    <span class="fw-medium">Material Consumptions</span>
                </a>
            </li>

            <!-- Invoices -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.invoices.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.invoices.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-file-earmark-ruled me-3 fs-5"></i>
                    <span class="fw-medium">GST Invoices</span>
                </a>
            </li>
            
            <!-- Reports -->
            <li class="nav-item mb-1">
                <a href="{{ route('admin.reports.index') }}" class="nav-link d-flex align-items-center py-2.5 px-3 rounded-3 text-decoration-none {{ Request::routeIs('admin.reports.*') ? 'active bg-primary text-white' : 'text-white-50 hover-bg-secondary' }}">
                    <i class="bi bi-file-earmark-bar-graph me-3 fs-5"></i>
                    <span class="fw-medium">Reports & Analytics</span>
                </a>
            </li>
        </ul>
    </div>
</div>
