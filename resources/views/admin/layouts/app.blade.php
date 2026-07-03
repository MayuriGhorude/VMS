<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="VMS - Premium Vehicle Management System ERP Portal">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'ERP Dashboard') - VMS</title>

    <!-- Google Fonts (Outfit & Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Premium Third-Party Plugins CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.7/dist/sweetalert2.min.css">

    <!-- Fast Inline Theme Handler to prevent flashing on load -->
    <script>
        (function () {
            const savedTheme = localStorage.getItem('vms-theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', savedTheme);
        })();
    </script>

    <!-- Custom Premium ERP Theme & Layout Styles -->
    <style>
        :root {
            /* Light theme values (Odoo/Zoho modern clean corporate styling) */
            --erp-bg-body: #f8fafc;
            --erp-bg-card: #ffffff;
            --erp-bg-navbar: #ffffff;
            --erp-bg-sidebar: #0f172a; /* Keep sidebar dark slate for strong professional ERP contrast */
            --erp-text-primary: #1e293b;
            --erp-text-secondary: #64748b;
            --erp-border-color: #e2e8f0;
            
            --erp-primary: #2563eb; /* Corporate Royal Blue */
            --erp-primary-hover: #1d4ed8;
            --erp-primary-rgb: 37, 99, 235;
            
            --erp-success: #10b981; /* Emerald Green */
            --erp-warning: #f59e0b; /* Amber */
            --erp-danger: #ef4444; /* Crimson Red */
            --erp-info: #06b6d4; /* Cyan */
            
            --erp-sidebar-text: #94a3b8;
            --erp-sidebar-active-bg: #1e293b;
            --erp-sidebar-active-text: #ffffff;
            
            --erp-card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            --erp-card-hover-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08), 0 4px 6px -4px rgba(0, 0, 0, 0.08);
            
            --bs-body-bg: var(--erp-bg-body);
            --bs-body-color: var(--erp-text-primary);
        }

        [data-bs-theme="dark"] {
            /* Dark theme values */
            --erp-bg-body: #090d16;
            --erp-bg-card: #151b2c;
            --erp-bg-navbar: #151b2c;
            --erp-bg-sidebar: #090d16;
            --erp-text-primary: #f1f5f9;
            --erp-text-secondary: #94a3b8;
            --erp-border-color: #1e293b;
            
            --erp-primary: #3b82f6;
            --erp-primary-hover: #60a5fa;
            --erp-primary-rgb: 59, 130, 246;
            
            --erp-sidebar-text: #94a3b8;
            --erp-sidebar-active-bg: #1e293b;
            --erp-sidebar-active-text: #ffffff;
            
            --erp-card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.25), 0 2px 4px -2px rgba(0, 0, 0, 0.2);
            --erp-card-hover-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.4), 0 4px 6px -4px rgba(0, 0, 0, 0.4);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--erp-bg-body);
            color: var(--erp-text-primary);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand, .font-heading {
            font-family: 'Outfit', sans-serif;
            color: var(--erp-text-primary);
        }

        /* Glass Card & Standard Card adaptation */
        .glass-card, .card {
            background-color: var(--erp-bg-card) !important;
            border: 1px solid var(--erp-border-color) !important;
            border-radius: 12px !important;
            box-shadow: var(--erp-card-shadow) !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease !important;
            color: var(--erp-text-primary) !important;
        }
        
        .glass-card:hover, .card:hover {
            transform: translateY(-2px) !important;
            box-shadow: var(--erp-card-hover-shadow) !important;
            border-color: rgba(var(--erp-primary-rgb), 0.3) !important;
        }

        /* Sidebar styles override */
        .sidebar {
            background-color: var(--erp-bg-sidebar) !important;
            border-color: var(--erp-border-color) !important;
            box-shadow: 2px 0 8px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar .nav-link {
            color: var(--erp-sidebar-text) !important;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link:hover {
            color: #ffffff !important;
            background-color: rgba(255, 255, 255, 0.05);
        }

        .sidebar .nav-link.active {
            background: var(--erp-primary) !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(var(--erp-primary-rgb), 0.35) !important;
        }

        /* Top Navbar override */
        .navbar {
            background-color: var(--erp-bg-navbar) !important;
            border-color: var(--erp-border-color) !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04) !important;
        }

        /* Tables override (Premium modern design) */
        .table {
            --bs-table-bg: transparent;
            --bs-table-hover-bg: rgba(var(--erp-primary-rgb), 0.04);
            --bs-table-striped-bg: rgba(var(--erp-primary-rgb), 0.015);
            color: var(--erp-text-primary) !important;
        }
        
        .table th {
            background-color: var(--erp-bg-body) !important;
            color: var(--erp-text-secondary) !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.72rem;
            letter-spacing: 0.06em;
            border-bottom: 2px solid var(--erp-border-color) !important;
            padding: 0.85rem 0.75rem !important;
        }

        .table td {
            border-color: var(--erp-border-color) !important;
            color: var(--erp-text-primary);
            padding: 0.85rem 0.75rem !important;
        }

        /* Utility overrides to dynamically adapt legacy dark-specific classes */
        .table-dark {
            --bs-table-bg: var(--erp-bg-card) !important;
            --bs-table-color: var(--erp-text-primary) !important;
            --bs-table-border-color: var(--erp-border-color) !important;
        }
        
        .table-dark th {
            background-color: var(--erp-bg-body) !important;
            color: var(--erp-text-secondary) !important;
        }

        .bg-dark {
            background-color: var(--erp-bg-card) !important;
            color: var(--erp-text-primary) !important;
        }

        .text-white {
            color: var(--erp-text-primary) !important;
        }

        .text-white-50 {
            color: var(--erp-text-secondary) !important;
        }

        /* Rounded form inputs */
        .form-control, .form-select {
            background-color: var(--erp-bg-card) !important;
            border: 1px solid var(--erp-border-color) !important;
            color: var(--erp-text-primary) !important;
            border-radius: 8px !important;
            padding: 0.6rem 0.90rem !important;
            transition: all 0.2s ease !important;
        }

        .form-control:focus, .form-select:focus {
            background-color: var(--erp-bg-card) !important;
            color: var(--erp-text-primary) !important;
            border-color: var(--erp-primary) !important;
            box-shadow: 0 0 0 3px rgba(var(--erp-primary-rgb), 0.15) !important;
        }

        .form-control::placeholder {
            color: var(--erp-text-secondary) !important;
            opacity: 0.6;
        }

        /* Buttons adaptation */
        .btn {
            border-radius: 8px !important;
            font-weight: 500 !important;
            padding: 0.55rem 1.25rem !important;
            transition: all 0.2s ease !important;
        }

        .btn-primary {
            background-color: var(--erp-primary) !important;
            border-color: var(--erp-primary) !important;
            color: #ffffff !important;
        }

        .btn-primary:hover {
            background-color: var(--erp-primary-hover) !important;
            border-color: var(--erp-primary-hover) !important;
            box-shadow: 0 4px 12px rgba(var(--erp-primary-rgb), 0.25) !important;
        }

        .btn-secondary {
            background-color: var(--erp-bg-body) !important;
            border-color: var(--erp-border-color) !important;
            color: var(--erp-text-primary) !important;
        }

        .btn-secondary:hover {
            background-color: var(--erp-border-color) !important;
            color: var(--erp-text-primary) !important;
        }

        /* Badge/Color systems adapt */
        .badge {
            font-weight: 600;
            padding: 0.45em 0.8em;
            border-radius: 9999px;
            font-size: 0.72rem;
            letter-spacing: 0.02em;
        }

        .badge.bg-success {
            background-color: rgba(16, 185, 129, 0.1) !important;
            color: #10b981 !important;
            border: 1px solid rgba(16, 185, 129, 0.2) !important;
        }

        .badge.bg-danger {
            background-color: rgba(239, 68, 68, 0.1) !important;
            color: #ef4444 !important;
            border: 1px solid rgba(239, 68, 68, 0.2) !important;
        }

        .badge.bg-warning {
            background-color: rgba(245, 158, 11, 0.1) !important;
            color: #d97706 !important;
            border: 1px solid rgba(245, 158, 11, 0.2) !important;
        }

        .badge.bg-primary {
            background-color: rgba(37, 99, 235, 0.1) !important;
            color: #2563eb !important;
            border: 1px solid rgba(37, 99, 235, 0.2) !important;
        }

        .badge.bg-info {
            background-color: rgba(6, 182, 212, 0.1) !important;
            color: #0891b2 !important;
            border: 1px solid rgba(6, 182, 212, 0.2) !important;
        }

        .badge.bg-secondary {
            background-color: rgba(100, 116, 139, 0.1) !important;
            color: #475569 !important;
            border: 1px solid rgba(100, 116, 139, 0.2) !important;
        }

        /* Custom scrollbar adjustments */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: var(--erp-bg-body);
        }
        ::-webkit-scrollbar-thumb {
            background: var(--erp-border-color);
            border-radius: 9999px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: var(--erp-text-secondary);
        }

        /* SweetAlert overrides */
        .swal2-popup {
            background-color: var(--erp-bg-card) !important;
            color: var(--erp-text-primary) !important;
            border: 1px solid var(--erp-border-color) !important;
            border-radius: 16px !important;
        }
        .swal2-title, .swal2-html-container {
            color: var(--erp-text-primary) !important;
        }
        .swal2-actions button {
            border-radius: 8px !important;
        }

        /* Page Loader styling */
        #page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: var(--erp-bg-body);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.3s ease;
        }
        
        .spinner-modern {
            width: 45px;
            height: 45px;
            border: 3px solid rgba(var(--erp-primary-rgb), 0.1);
            border-top: 3px solid var(--erp-primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

    <!-- Page Loader -->
    <div id="page-loader">
        <div class="spinner-modern"></div>
    </div>

    <!-- Header Include -->
    @include('admin.layouts.header')

    <!-- Dashboard Main Wrapper -->
    <div class="container-fluid flex-grow-1 d-flex p-0">
        <div class="row w-100 g-0 flex-nowrap flex-grow-1">
            
            <!-- Sidebar Include -->
            @include('admin.layouts.sidebar')

            <!-- Content Area Wrapper -->
            <div class="col-lg-9 col-xl-10 d-flex flex-column min-vh-100 flex-grow-1" style="background-color: var(--erp-bg-body);">
                <!-- Main Content Yielded -->
                <main class="container-fluid px-4 py-4 flex-grow-1">
                    @yield('content')
                </main>

                <!-- Footer Include -->
                @include('admin.layouts.footer')
            </div>

        </div>
    </div>

    <!-- Global Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
        <div id="globalToast" class="toast bg-white border-0 shadow-lg text-dark" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header border-bottom border-light text-dark d-flex justify-content-between py-2.5">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-bell-fill text-primary"></i>
                    <strong class="me-auto" id="toastTitle">Notification</strong>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body small py-2.5" id="toastBody">
                Action completed successfully.
            </div>
        </div>
    </div>

    <!-- JQuery, Bootstrap 5.3 & Third Party Libraries -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Global Loader & Form Initialization script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Page loader fade out
        const loader = document.getElementById('page-loader');
        if (loader) {
            loader.style.opacity = '0';
            setTimeout(() => {
                loader.style.display = 'none';
            }, 300);
        }

        // Initialize Select2 searchable dropdowns
        $('.form-select').select2({
            theme: 'bootstrap-5',
            placeholder: 'Select Option',
            allowClear: true,
            dropdownCssClass: 'select2-custom-dropdown'
        });

        // Initialize Flatpickr on date inputs
        $('input[type="date"]').flatpickr({
            dateFormat: 'Y-m-d',
            allowInput: true
        });

        // Global Alert handler using SweetAlert2
        window.showAlert = function(title, text, icon = 'success') {
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                confirmButtonColor: 'var(--erp-primary)',
                timer: 3000
            });
        };

        // Confirmation handlers using SweetAlert2
        document.addEventListener('submit', function(e) {
            const form = e.target.closest('form');
            if (form && form.classList.contains('confirm-action')) {
                e.preventDefault();
                const msg = form.getAttribute('data-message') || 'Are you sure you want to perform this action?';
                Swal.fire({
                    title: 'Are you sure?',
                    text: msg,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: 'var(--erp-primary)',
                    cancelButtonColor: '#cbd5e1',
                    confirmButtonText: 'Yes, proceed',
                    cancelButtonText: 'Cancel'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.classList.remove('confirm-action');
                        form.submit();
                    }
                });
            }
        });

        // Toast notifications
        const toastEl = document.getElementById('globalToast');
        const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
        const toastTitle = document.getElementById('toastTitle');
        const toastBody = document.getElementById('toastBody');

        function showNotification(title, message, isSuccess = true) {
            toastTitle.innerText = title;
            toastBody.innerText = message;
            toastEl.classList.remove('border-danger', 'border-success', 'border-start', 'border-4');
            toastEl.classList.add('border-start', 'border-4', isSuccess ? 'border-success' : 'border-danger');
            toast.show();
        }

        @if(session('success'))
            showNotification('Success', "{{ session('success') }}", true);
        @endif
        @if(session('error'))
            showNotification('Error', "{{ session('error') }}", false);
        @endif

        // Dynamic inline status update confirmation
        let pendingStatusUrl = '';
        let pendingStatusValue = '';

        document.addEventListener('click', function(e) {
            const dropdownItem = e.target.closest('.status-dropdown-item');
            if (dropdownItem) {
                e.preventDefault();
                pendingStatusUrl = dropdownItem.getAttribute('data-url');
                pendingStatusValue = dropdownItem.getAttribute('data-status');
                const moduleName = dropdownItem.getAttribute('data-name') || 'Record';

                Swal.fire({
                    title: 'Confirm Status Change',
                    text: `Are you sure you want to change the status of this ${moduleName} to "${pendingStatusValue}"?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: 'var(--erp-primary)',
                    cancelButtonColor: '#cbd5e1',
                    confirmButtonText: 'Yes, Change Status',
                    cancelButtonText: 'No'
                }).then((result) => {
                    if (result.isConfirmed && pendingStatusUrl && pendingStatusValue) {
                        fetch(pendingStatusUrl, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({ status: pendingStatusValue })
                        })
                        .then(response => response.json().then(data => ({ status: response.status, data })))
                        .then(({ status, data }) => {
                            if (status === 200 && data.success) {
                                showNotification('Status Changed', data.message, true);
                                setTimeout(() => {
                                    window.location.reload();
                                }, 1200);
                            } else {
                                showNotification('Action Failed', data.message || 'Could not update status.', false);
                            }
                        })
                        .catch(error => {
                            console.error('Error changing status:', error);
                            showNotification('Connection Error', 'Failed to communicate with server.', false);
                        });
                    }
                });
            }
        });
    });
    </script>
    
    @yield('scripts')
</body>
</html>
