<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Medical Management System">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Doctor - Medical Management System')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- AOS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <!-- Top Navbar - Skydash Style (White with shadow) -->
    <nav class="navbar navbar-expand fixed-top" style="height: 64px; background: white; border-bottom: 1px solid #e9ecef; box-shadow: 0 0 10px rgba(0,0,0,0.05); padding: 0 1.5rem; z-index: 1030;">
        <div class="container-fluid px-4">
            <!-- Hamburger Menu Button (Mobile Only) -->
            <button class="btn btn-link text-dark p-0 me-3 d-md-none" id="sidebarToggle" style="font-size: 1.25rem;">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Brand Logo -->
            <a class="navbar-brand fw-bold d-flex align-items-center" href="/dashboard">
                <div class="user-avatar" style="background: var(--primary); color: white;">
                    <i class="fas fa-user-md"></i>
                </div>
                <span class="d-none d-sm-inline ms-2">Doctor HMS</span>
            </a>

            <div class="d-flex align-items-center gap-3 ms-auto">
                <!-- Search Bar -->
                <div class="d-none d-md-block position-relative me-3">
                    <input type="text" class="form-control form-control-sm" placeholder="Search..." style="border-radius: 20px; padding-left: 35px; width: 250px;">
                    <i class="fas fa-search position-absolute" style="left: 12px; top: 50%; transform: translateY(-50%); color: var(--gray-400); font-size: 0.875rem;"></i>
                </div>

                <!-- Notifications -->
                <button class="btn btn-link text-dark position-relative p-1" title="Notifications">
                    <i class="fas fa-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                        3
                    </span>
                </button>

                <!-- User Menu -->
                @auth
                    <div class="dropdown">
                        <button class="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-avatar">
                                <span class="fw-semibold" style="font-size: 0.875rem;">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</span>
                            </div>
                            <div class="text-start d-none d-md-block">
                                <div class="small fw-semibold">{{ auth()->user()->name ?? 'User' }}</div>
                                <div class="small text-muted">{{ ucfirst(auth()->user()->role ?? 'User') }}</div>
                            </div>
                            <i class="fas fa-chevron-down small text-muted d-none d-md-inline"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width: 200px;">
                            <li><h6 class="dropdown-header small fw-semibold">{{ auth()->user()->email }}</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/profile"><i class="fas fa-user-cog me-2 text-primary"></i>Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2 text-secondary"></i>Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="/logout" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Sidebar Overlay (for mobile) -->
    <div id="sidebarOverlay" class="sidebar-overlay"></div>

    <!-- Sidebar - Skydash Style (Always visible on desktop) -->
    <aside id="sidebar" class="sidebar">
        <nav class="sidebar-nav">
            <div class="nav-section-title">Main Menu</div>
            <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt fa-fw"></i> <span>Dashboard</span>
            </a>
            <a href="/doctors" class="nav-link {{ request()->is('doctors*') ? 'active' : '' }}">
                <i class="fas fa-user-md fa-fw"></i> <span>Doctors</span>
            </a>
            <a href="/patients" class="nav-link {{ request()->is('patients*') ? 'active' : '' }}">
                <i class="fas fa-users fa-fw"></i> <span>Patients</span>
            </a>
            <a href="/prescriptions" class="nav-link {{ request()->is('prescriptions*') ? 'active' : '' }}">
                <i class="fas fa-file-prescription fa-fw"></i> <span>Prescriptions</span>
            </a>

            <div class="nav-section-title">Inventory</div>
            <a href="/medicines" class="nav-link {{ request()->is('medicines*') ? 'active' : '' }}">
                <i class="fas fa-pills fa-fw"></i> <span>Medicines</span>
            </a>
            <a href="/lab-tests" class="nav-link {{ request()->is('lab-tests*') ? 'active' : '' }}">
                <i class="fas fa-flask fa-fw"></i> <span>Lab Tests</span>
            </a>
            <a href="/lab-test-reports" class="nav-link {{ request()->is('lab-test-reports*') ? 'active' : '' }}">
                <i class="fas fa-vial fa-fw"></i> <span>Lab Reports</span>
            </a>

            <div class="nav-section-title">Other</div>
            <a href="/problems" class="nav-link {{ request()->is('problems*') ? 'active' : '' }}">
                <i class="fas fa-stethoscope fa-fw"></i> <span>Diagnoses</span>
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="sidebar-footer">
            <div class="small text-muted text-center">
                © 2026 Doctor HMS<br>
                <span class="badge bg-primary-subtle text-primary-emphasis">v1.0</span>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Breadcrumbs -->
        @if(isset($breadcrumbs))
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="/dashboard"><i class="fas fa-home me-1"></i>Home</a></li>
                    @foreach($breadcrumbs as $crumb)
                        @if(isset($crumb['url']))
                            <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a></li>
                        @else
                            <li class="breadcrumb-item active">{{ $crumb['label'] }}</li>
                        @endif
                    @endforeach
                </ol>
            </nav>
        @endif

        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Toast Container -->
        <div id="toast-container" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1050;"></div>

        <!-- Page Content -->
        @yield('content')
    </main>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.0/dist/sweetalert2.all.min.js"></script>
    <!-- AOS -->
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>

    <script>
        // Sidebar toggle for mobile
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarToggle = document.getElementById('sidebarToggle');

        function toggleSidebar() {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        }

        sidebarToggle?.addEventListener('click', toggleSidebar);
        sidebarOverlay?.addEventListener('click', toggleSidebar);

        // Initialize AOS
        AOS.init({
            duration: 600,
            once: true,
            offset: 50
        });
    </script>

    @stack('scripts')
</body>
</html>
