<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="VMS - Visitor & Vehicle Management System ERP Portal">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'ERP Dashboard') - VMS</title>

    <!-- Google Fonts (Outfit & Inter) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom ERP Styling (Premium Aesthetics) -->
    <style>
        :root {
            --bs-body-bg: #0f111a;
            --bs-body-color: #e2e8f0;
            --bs-dark-rgb: 15, 17, 26;
            --bs-secondary-bg: #161925;
            --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #312e81 100%);
            --glass-bg: rgba(22, 25, 37, 0.7);
            --glass-border: rgba(255, 255, 255, 0.06);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand, .font-heading {
            font-family: 'Outfit', sans-serif;
        }

        /* Premium glassmorphic cards */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--glass-border);
            border-radius: 16px;
            transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
        }
        
        .glass-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
            border-color: rgba(255, 255, 255, 0.12);
        }

        /* Sidebar custom styles */
        .sidebar {
            background-color: var(--bs-secondary-bg) !important;
            border-color: var(--glass-border) !important;
            transition: all 0.3s ease;
        }

        .hover-bg-secondary:hover {
            background-color: rgba(255, 255, 255, 0.04);
            color: #ffffff !important;
        }

        .nav-link {
            transition: all 0.25s ease;
        }

        .nav-link.active {
            background: var(--primary-gradient) !important;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.45);
        }

        .hover-white:hover {
            color: #ffffff !important;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bs-body-bg);
        }

        ::-webkit-scrollbar-thumb {
            background: #252a3d;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #363d59;
        }

        .shadow-none-focus:focus {
            box-shadow: none !important;
            background-color: rgba(255, 255, 255, 0.07) !important;
            border-color: #6366f1 !important;
        }

        .placeholder-muted::placeholder {
            color: rgba(255, 255, 255, 0.3) !important;
        }

        /* Badge/Color systems */
        .metric-icon-bg-primary {
            background: rgba(99, 102, 241, 0.15);
            color: #818cf8;
        }
        .metric-icon-bg-success {
            background: rgba(16, 185, 129, 0.15);
            color: #34d399;
        }
        .metric-icon-bg-warning {
            background: rgba(245, 158, 11, 0.15);
            color: #fbbf24;
        }
        .metric-icon-bg-info {
            background: rgba(6, 182, 212, 0.15);
            color: #22d3ee;
        }

        .no-caret::after {
            display: none !important;
        }

        .fs-7 {
            font-size: 0.8rem;
        }
    </style>
</head>
<body class="bg-dark">

    <!-- Header Include -->
    @include('admin.layouts.header')

    <!-- Dashboard Main Wrapper -->
    <div class="container-fluid flex-grow-1 d-flex p-0">
        <div class="row w-100 g-0 flex-nowrap flex-grow-1">
            
            <!-- Sidebar Include -->
            @include('admin.layouts.sidebar')

            <!-- Content Area Wrapper -->
            <div class="col-lg-9 col-xl-10 d-flex flex-column min-vh-100 flex-grow-1" style="background-color: #0f111a;">
                <!-- Main Content Yielded -->
                <main class="container-fluid px-4 py-4 flex-grow-1">
                    @yield('content')
                </main>

                <!-- Footer Include -->
                @include('admin.layouts.footer')
            </div>

        </div>
    </div>

    <!-- Status Confirmation Modal -->
    <div class="modal fade" id="statusConfirmModal" tabindex="-1" aria-labelledby="statusConfirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content bg-dark border-secondary border">
                <div class="modal-header border-secondary border-opacity-50 py-2">
                    <h6 class="modal-title text-white fw-bold" id="statusConfirmModalLabel">Confirm Status Change</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-start">
                    <p class="text-white-50 small mb-0" id="statusConfirmModalBody">Are you sure you want to change the status?</p>
                </div>
                <div class="modal-footer border-secondary border-opacity-50 py-2">
                    <button type="button" class="btn btn-outline-secondary btn-xs rounded-pill px-3" data-bs-dismiss="modal">No</button>
                    <button type="button" class="btn btn-warning btn-xs rounded-pill px-3 fw-bold text-dark" id="btnConfirmStatusChange">Yes</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
        <div id="globalToast" class="toast bg-dark border-secondary text-white" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-secondary border-bottom border-dark border-opacity-20 text-white d-flex justify-content-between py-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-bell-fill text-warning"></i>
                    <strong class="me-auto" id="toastTitle">Notification</strong>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body small" id="toastBody">
                Action completed successfully.
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- Global Inline Status Change script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        let pendingStatusUrl = '';
        let pendingStatusValue = '';
        let triggerElement = null;

        const confirmModalEl = document.getElementById('statusConfirmModal');
        const confirmModal = new bootstrap.Modal(confirmModalEl);
        const confirmBody = document.getElementById('statusConfirmModalBody');
        const btnConfirm = document.getElementById('btnConfirmStatusChange');

        const toastEl = document.getElementById('globalToast');
        const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
        const toastTitle = document.getElementById('toastTitle');
        const toastBody = document.getElementById('toastBody');

        function showNotification(title, message, isSuccess = true) {
            toastTitle.innerText = title;
            toastBody.innerText = message;
            toastEl.classList.remove('border-danger', 'border-success');
            toastEl.classList.add(isSuccess ? 'border-success' : 'border-danger');
            toast.show();
        }

        // Show toaster for session flash success/error
        @if(session('success'))
            showNotification('Success', "{{ session('success') }}", true);
        @endif
        @if(session('error'))
            showNotification('Error', "{{ session('error') }}", false);
        @endif

        // Attach listener for dynamic inline status updates
        document.addEventListener('click', function(e) {
            const dropdownItem = e.target.closest('.status-dropdown-item');
            if (dropdownItem) {
                e.preventDefault();
                pendingStatusUrl = dropdownItem.getAttribute('data-url');
                pendingStatusValue = dropdownItem.getAttribute('data-status');
                const moduleName = dropdownItem.getAttribute('data-name') || 'Record';
                triggerElement = dropdownItem;

                confirmBody.innerText = `Are you sure you want to change the status of this ${moduleName} to "${pendingStatusValue}"?`;
                confirmModal.show();
            }
        });

        btnConfirm.addEventListener('click', function() {
            confirmModal.hide();
            if (!pendingStatusUrl || !pendingStatusValue) return;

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
                    
                    // Reload page after a delay to reflect new records and list updates
                    setTimeout(() => {
                        window.location.reload();
                    }, 1500);
                } else {
                    showNotification('Action Failed', data.message || 'Could not update status.', false);
                }
            })
            .catch(error => {
                console.error('Error changing status:', error);
                showNotification('Connection Error', 'Failed to communicate with server.', false);
            });
        });
    });
    </script>
    
    @yield('scripts')
</body>
</html>
