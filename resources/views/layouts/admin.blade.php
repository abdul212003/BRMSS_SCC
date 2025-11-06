<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SCC BRMS</title>

    <!-- Load Bootstrap CSS first -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" />

    <!-- Scripts - Load Vite assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --info: #4895ef;
            --warning: #f72585;
            --danger: #7209b7;
            --light: #f8f9fa;
            --dark: #212529;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .dashboard-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 2rem;
            margin-bottom: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .section-title {
            position: relative;
            padding-bottom: 10px;
            margin-bottom: 25px;
            font-weight: 600;
            color: var(--primary);
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background: var(--primary);
            border-radius: 3px;
        }

        .card-item {
            transition: all 0.3s ease;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            height: 100%;
            border: none;
        }

        .card-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        .card-content {
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            height: 100%;
        }

        .card-icon {
            font-size: 2rem;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .card-title {
            font-weight: 600;
            font-size: 1.1rem;
            line-height: 1.3;
        }

        .card-description {
            font-size: 0.85rem;
            opacity: 0.8;
            margin-top: 8px;
        }

        .department-btn {
            transition: all 0.3s ease;
            border-radius: 8px;
            padding: 12px 8px;
            font-weight: 600;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .department-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .department-btn:before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: 0.5s;
        }

        .department-btn:hover:before {
            left: 100%;
        }

        .badge-new {
            position: absolute;
            top: -8px;
            right: -8px;
            background: var(--warning);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .section-divider {
            margin: 3rem 0;
            border-top: 1px solid #dee2e6;
        }

        .sidebar-custom {
            background: #f8f9fa;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .nav-link-custom {
            color: #2C3E50 !important;
            transition: all 0.3s ease;
            border-radius: 5px;
            margin-bottom: 5px;
        }

        .nav-link-custom:hover {
            background-color: rgba(255, 255, 255, 0.2);
            color: #000 !important;
        }

        .nav-link-custom.active {
            background-color: rgba(255, 255, 255, 0.3);
            color: #000 !important;
            font-weight: 600;
        }

        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .logout-btn {
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            margin-top: auto;
        }

        .sidebar-header {
            border-bottom: 2px solid rgba(255, 255, 255, 0.3);
        }

        /* Mobile sidebar styles */
        .mobile-sidebar {
            background: #f8f9fa;
        }

        .mobile-sidebar .nav-link-custom {
            padding: 12px 15px;
        }

        .mobile-sidebar .nav-link-custom i {
            font-size: 1.5rem;
            margin-right: 10px;
            width: 24px;
            text-align: center;
        }

        .table-container {
            overflow-x: auto;
        }

        .table th,
        .table td {
            border: 1px solid #dee2e6 !important;
            vertical-align: middle;
        }

        .table th {
            background-color: #e9ecef;
            font-weight: bold;
        }

        .section-header {
            background-color: #d4edda !important;
        }

        .total-row {
            background-color: #fff3cd !important;
        }

        /* Mobile header */
        .mobile-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
        }

        /* New styles for logo and profile */
        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 10px 0;
        }

        .logo {
            width: 40px;
            height: 40px;
            margin-right: 10px;
            background-color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .brand-text {
            font-size: 1.25rem;
            font-weight: bold;
            color: #2C3E50;
        }

        .profile-section {
            background-color: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            text-align: center;
        }

        .profile-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: white;
            margin: 0 auto 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #20B2AA;
            font-size: 24px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        }

        .profile-name {
            font-weight: bold;
            color: #2C3E50;
            margin-bottom: 5px;
        }

        .profile-department {
            font-size: 0.85rem;
            color: #2C3E50;
            opacity: 0.8;
        }

        .profile-settings-btn {
            background-color: rgba(255, 255, 255, 0.3);
            border: none;
            color: #2C3E50;
            padding: 8px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-top: 10px;
            width: 100%;
            transition: all 0.3s ease;
        }

        .profile-settings-btn:hover {
            background-color: rgba(255, 255, 255, 0.5);
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .card-content {
                padding: 20px 10px;
            }

            .card-title {
                font-size: 1rem;
            }

            .dashboard-header {
                padding: 1.5rem;
            }

            .profile-section {
                padding: 10px;
            }

            .profile-avatar {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
        }
    </style>
</head>

<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Desktop Sidebar (hidden on mobile) -->
            <div class="col-lg-2 col-md-3 d-none d-md-block sidebar-custom">
                <div class="d-flex flex-column h-100 p-3">
                    <!-- Brand Header with Logo -->
                    <div class="sidebar-header pb-3 mb-3">
                        <div class="logo-container d-flex align-items-center">
                            <div class="logo">
                                <img src="{{ asset('img/SCC-LOGO.png') }}" alt="Scc Logo"
                                    style="width: 60px; height: 60px; object-fit: contain;">
                            </div>
                            <span class="brand-text ms-2">SCC BRMS</span>
                        </div>
                    </div>

                    <!-- Profile Section -->
                    <div class="profile-section">
                        <div class="profile-avatar">
                            @if (Auth::user()->profile_photo_path)
                                <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}"
                                    class="rounded-circle object-fit-cover" style="width: 60px; height: 60px;">
                            @else
                                <i class="bi bi-person-circle"></i>
                            @endif
                        </div>
                        <div class="profile-name">{{ Auth::user()->name }}</div>
                        <div class="profile-department">{{ Auth::user()->department }}</div>
                        <a href="{{ route('profile.user-profile') }}"
                            class="profile-settings-btn text-decoration-none d-flex align-items-center justify-content-center">
                            <i class="bi bi-gear me-2"></i>Profile Settings
                        </a>
                    </div>

                    <!-- Navigation Menu -->
                    <div class="flex-grow-1">
                        <ul class="nav nav-pills flex-column mb-4">
                            @if (Auth::user()->role == 'admin')
                                <li class="nav-item mb-2">
                                    <a href="/admin.dashboard"
                                        class="nav-link nav-link-custom {{ request()->is('admin.dashboard') ? 'active' : '' }}">
                                        <i class="bi bi-speedometer2 me-2"></i>
                                        Dashboard
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->role == 'executive')
                                <li class="nav-item mb-2">
                                    <a href="/exe/dashboard"
                                        class="nav-link nav-link-custom {{ request()->is('exe/dashboard') ? 'active' : '' }}">
                                        <i class="bi bi-speedometer2 me-2"></i>
                                        Dashboard
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->role == 'admin')
                                <li class="nav-item mb-2">
                                    <a href="/admin.budget"
                                        class="nav-link nav-link-custom {{ request()->is('admin.budget') ? 'active' : '' }}">
                                        <i class="bi bi-wallet2 me-2"></i>
                                        Budget History
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->role == 'dean')
                                <li class="nav-item mb-2">
                                    <a href="/department/budget"
                                        class="nav-link nav-link-custom {{ request()->is('department/budget') ? 'active' : '' }}">
                                        <i class="bi bi-wallet2 me-2"></i>
                                        Department Budget
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->role == 'admin' ||
                                    Auth::user()->role == 'staff' ||
                                    Auth::user()->role == 'dean' ||
                                    Auth::user()->role == 'executive')
                                <li class="nav-item mb-2">
                                    <a href="/admin.admin-request"
                                        class="nav-link nav-link-custom {{ request()->is('admin.admin-request') ? 'active' : '' }}">
                                        <i class="bi bi-clipboard-plus me-2"></i>
                                        Request Form
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->role == 'admin')
                                <li class="nav-item mb-2">
                                    <a href="/admin.manage-request"
                                        class="nav-link nav-link-custom {{ request()->is('admin.manage-request') ? 'active' : '' }}">
                                        <i class="bi bi-gear me-2"></i>
                                        Manage Request
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->role == 'admin')
                                <li class="nav-item mb-2">
                                    <a href="/admin.transmittal-of-request"
                                        class="nav-link nav-link-custom {{ request()->is('admin.transmittal-of-request') ? 'active' : '' }}">
                                        <i class="bi bi-send me-2"></i>
                                        Transmittal of Request
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->role == 'admin' ||
                                    Auth::user()->role == 'staff' ||
                                    Auth::user()->role == 'dean' ||
                                    Auth::user()->role == 'executive')
                                <li class="nav-item mb-2">
                                    <a href="/user-transaction-history"
                                        class="nav-link nav-link-custom {{ request()->is('user-transaction-history') ? 'active' : '' }}">
                                        <i class="bi bi-clock-history me-2"></i>
                                        Transaction History
                                    </a>
                                </li>
                            @endif

                            @if (Auth::user()->role == 'admin')
                                <li class="nav-item mb-2">
                                    <a href="/admin.manage-user"
                                        class="nav-link nav-link-custom {{ request()->is('admin.manage-user') ? 'active' : '' }}">
                                        <i class="bi bi-people me-2"></i>
                                        User Account Settings
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <!-- Sign Out Section -->
                    <div class="logout-btn pt-3 mt-auto">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-dark w-100">
                                <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-10 col-md-9 ms-auto main-content">
                <!-- Mobile Header -->
                <div class="d-md-none mobile-header text-white p-3 shadow-sm">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <button class="btn btn-light me-3" type="button" data-bs-toggle="offcanvas"
                                data-bs-target="#mobileSidebar">
                                <i class="bi bi-list"></i>
                            </button>
                            <h5 class="mb-0">SCC BRMS</h5>
                        </div>
                    </div>
                </div>

                <!-- Page Content -->
                <div class="p-4">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Sidebar (Offcanvas) -->
    <div class="offcanvas offcanvas-start mobile-sidebar" tabindex="-1" id="mobileSidebar">
        <div class="offcanvas-header">
            <div class="d-flex align-items-center">
                <div class="logo">
                    <img src="{{ asset('img/SCC-LOGO.png') }}" alt="Scc Logo"
                        style="width: 60px; height: 60px; object-fit: contain;">
                </div>
                <h5 class="offcanvas-title text-dark fw-bold mb-0 ms-2">SCC BRMS</h5>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body p-0">
            <div class="d-flex flex-column h-100 p-3">
                <!-- Profile Section -->
                <div class="profile-section">
                    <div class="profile-avatar">
                        @if (Auth::user()->profile_photo_path)
                            <img src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}"
                                class="rounded-circle object-fit-cover" style="width: 60px; height: 60px;">
                        @else
                            <i class="bi bi-person-circle"></i>
                        @endif
                    </div>
                    <div class="profile-name">{{ Auth::user()->name }}</div>
                    <div class="profile-department">{{ Auth::user()->department }}</div>
                    <a href="{{ route('profile.user-profile') }}"
                        class="profile-settings-btn text-decoration-none d-flex align-items-center justify-content-center">
                        <i class="bi bi-gear me-2"></i>Profile Settings
                    </a>
                </div>

                <!-- Navigation Menu -->
                <div class="flex-grow-1">
                    <ul class="nav nav-pills flex-column mb-4">
                        @if (Auth::user()->role == 'admin')
                            <li class="nav-item mb-2">
                                <a href="/admin.dashboard"
                                    class="nav-link nav-link-custom {{ request()->is('admin.dashboard') ? 'active' : '' }}">
                                    <i class="bi bi-speedometer2 me-2"></i>
                                    Dashboard
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'executive')
                            <li class="nav-item mb-2">
                                <a href="/exe/dashboard"
                                    class="nav-link nav-link-custom {{ request()->is('exe/dashboard') ? 'active' : '' }}">
                                    <i class="bi bi-speedometer2 me-2"></i>
                                    Dashboard
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'admin' ||
                                Auth::user()->role == 'staff' ||
                                Auth::user()->role == 'dean' ||
                                Auth::user()->role == 'executive')
                            <li class="nav-item mb-2">
                                <a href="/admin.admin-request"
                                    class="nav-link nav-link-custom {{ request()->is('admin.admin-request') ? 'active' : '' }}">
                                    <i class="bi bi-clipboard-plus me-2"></i>
                                    Request Form
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'admin')
                            <li class="nav-item mb-2">
                                <a href="/admin.budget"
                                    class="nav-link nav-link-custom {{ request()->is('admin.budget') ? 'active' : '' }}">
                                    <i class="bi bi-wallet2 me-2"></i>
                                    Budget History
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'dean')
                            <li class="nav-item mb-2">
                                <a href="/department/budget"
                                    class="nav-link nav-link-custom {{ request()->is('department/budget') ? 'active' : '' }}">
                                    <i class="bi bi-wallet2 me-2"></i>
                                    Department Budget
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'admin')
                            <li class="nav-item mb-2">
                                <a href="/admin.manage-request"
                                    class="nav-link nav-link-custom {{ request()->is('admin.manage-request') ? 'active' : '' }}">
                                    <i class="bi bi-gear me-2"></i>
                                    Manage Request
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'admin')
                            <li class="nav-item mb-2">
                                <a href="/admin.transmittal-of-request"
                                    class="nav-link nav-link-custom {{ request()->is('admin.transmittal-of-request') ? 'active' : '' }}">
                                    <i class="bi bi-send me-2"></i>
                                    Transmittal of Request
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'admin' ||
                                Auth::user()->role == 'staff' ||
                                Auth::user()->role == 'dean' ||
                                Auth::user()->role == 'executive')
                            <li class="nav-item mb-2">
                                <a href="/user-transaction-history"
                                    class="nav-link nav-link-custom {{ request()->is('user-transaction-history') ? 'active' : '' }}">
                                    <i class="bi bi-clock-history me-2"></i>
                                    Transaction History
                                </a>
                            </li>
                        @endif

                        @if (Auth::user()->role == 'admin')
                            <li class="nav-item mb-2">
                                <a href="admin.manage-user"
                                    class="nav-link nav-link-custom {{ request()->is('admin.manage-user') ? 'active' : '' }}">
                                    <i class="bi bi-people me-2"></i>
                                    User Account Settings
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>

                <!-- Sign Out Section -->
                <div class="logout-btn pt-3 mt-auto">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-dark w-100">
                            <i class="bi bi-box-arrow-right me-2"></i>Sign Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')
    @livewireScripts

    <!-- Load Bootstrap JS before Livewire scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>

</html>
