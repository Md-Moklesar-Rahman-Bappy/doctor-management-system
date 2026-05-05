<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Doctor HMS - Modern Healthcare Management System">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Doctor HMS - Healthcare Management')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    <!-- Top Navbar - Glass Morphism Premium -->
    <nav class="navbar navbar-expand fixed-top">
        <div class="container-fluid px-4">
            <!-- Sidebar Toggle Button -->
            <button class="btn btn-link text-dark p-0 me-3 d-lg-none" id="sidebarToggle" aria-label="Toggle sidebar">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Brand Logo -->
            <a class="navbar-brand d-flex align-items-center gap-2" href="/dashboard">
                <div class="user-avatar bg-primary text-white">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <span class="d-none d-sm-inline fw-bold" style="font-family: var(--font-display);">Doctor HMS</span>
            </a>

            <!-- Search Bar (Optional) -->
            <div class="d-none d-md-flex flex-grow-1 mx-4" style="max-width: 400px;">
                <div class="input-group" style="max-width: 400px;">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" class="form-control bg-light border-start-0" placeholder="Search..." aria-label="Search">
                </div>
            </div>

            <div class="d-flex align-items-center gap-3 ms-auto">
                <!-- Notifications -->
                <button class="btn btn-link text-dark p-2 position-relative" aria-label="Notifications">
                    <i class="fas fa-bell"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                        3
                    </span>
                </button>

                <!-- User Menu -->
                @auth
                    <div class="dropdown">
                        <button class="btn btn-link text-decoration-none p-0 d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="user-avatar bg-primary text-white">
                                <span style="font-size: 0.8rem;">{{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 2)) }}</span>
                            </div>
                            <div class="text-start d-none d-md-block">
                                <div class="small fw-semibold text-gray-800">{{ auth()->user()->name ?? 'User' }}</div>
                                <div class="small text-muted">{{ ucfirst(auth()->user()->role ?? 'User') }}</div>
                            </div>
                            <i class="fas fa-chevron-down small text-muted d-none d-md-inline"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0">
                            <li><h6 class="dropdown-header small fw-semibold text-gray-700">{{ auth()->user()->email }}</h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="/profile">
                                    <i class="fas fa-user-cog text-primary"></i>
                                    <span>Profile</span>
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2" href="#">
                                    <i class="fas fa-cog text-gray-500"></i>
                                    <span>Settings</span>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="/logout" class="d-inline">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                        <i class="fas fa-sign-out-alt"></i>
                                        <span>Logout</span>
                                    </button>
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

    <!-- Sidebar - Elegant Design -->
    <aside id="sidebar" class="sidebar">
        <nav class="sidebar-nav">
            <div class="nav-section-title">Main</div>
            <a href="/dashboard" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="/doctors" class="nav-link {{ request()->is('doctors*') ? 'active' : '' }}">
                <i class="fas fa-user-md"></i>
                <span>Doctors</span>
            </a>
            <a href="/patients" class="nav-link {{ request()->is('patients*') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span>Patients</span>
            </a>
            <a href="/prescriptions" class="nav-link {{ request()->is('prescriptions*') ? 'active' : '' }}">
                <i class="fas fa-file-prescription"></i>
                <span>Prescriptions</span>
            </a>

            <div class="nav-section-title">Medical</div>
            <a href="/medicines" class="nav-link {{ request()->is('medicines*') ? 'active' : '' }}">
                <i class="fas fa-pills"></i>
                <span>Medicines</span>
            </a>
            <a href="/lab-tests" class="nav-link {{ request()->is('lab-tests*') ? 'active' : '' }}">
                <i class="fas fa-flask"></i>
                <span>Lab Tests</span>
            </a>
            <a href="/lab-test-reports" class="nav-link {{ request()->is('lab-test-reports*') ? 'active' : '' }}">
                <i class="fas fa-vial"></i>
                <span>Lab Reports</span>
            </a>

            <div class="nav-section-title">Clinical</div>
            <a href="/problems" class="nav-link {{ request()->is('problems*') ? 'active' : '' }}">
                <i class="fas fa-stethoscope"></i>
                <span>Diagnoses</span>
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="sidebar-footer">
            <div class="d-flex align-items-center justify-content-between">
                <div class="small text-muted">
                    © {{ date('Y') }} Doctor HMS
                </div>
                <span class="badge bg-primary-subtle text-primary-emphasis">v1.0</span>
            </div>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Breadcrumbs -->
        @if(isset($breadcrumbs) && count($breadcrumbs) > 0)
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="/dashboard"><i class="fas fa-home me-1"></i>Home</a>
                    </li>
                    @foreach($breadcrumbs as $crumb)
                        @if(isset($crumb['url']))
                            <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a></li>
                        @else
                            <li class="breadcrumb-item active" aria-current="page">{{ $crumb['label'] }}</li>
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

        <!-- Page Content -->
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
