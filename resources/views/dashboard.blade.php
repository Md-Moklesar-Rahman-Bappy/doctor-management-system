@extends('layouts.dashboard')

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
];
@endphp

<div>
    <!-- Welcome Banner -->
    <div class="welcome-banner mb-4" data-aos="fade-down">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center position-relative" style="z-index: 1;">
            <div>
                <h2 class="fw-bold mb-2">Welcome back, {{ auth()->user()->name ?? 'User' }}!</h2>
                <p class="mb-0 opacity-90">Here's what's happening with your medical practice today.</p>
            </div>
            <div class="mt-3 mt-md-0">
                <span class="date-badge">
                    <i class="fas fa-calendar-alt me-2"></i>{{ now()->format('l, F j, Y') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="100">
            <div class="stat-card primary h-100">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <span class="stat-trend up">
                        <i class="fas fa-arrow-up me-1"></i>+12%
                    </span>
                </div>
                <div class="stat-value">{{ $stats['doctors'] ?? 0 }}</div>
                <div class="stat-label">Total Doctors</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="200">
            <div class="stat-card success h-100">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <span class="stat-trend up">
                        <i class="fas fa-arrow-up me-1"></i>+8%
                    </span>
                </div>
                <div class="stat-value">{{ $stats['patients'] ?? 0 }}</div>
                <div class="stat-label">Total Patients</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="300">
            <div class="stat-card info h-100">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon">
                        <i class="fas fa-file-prescription"></i>
                    </div>
                    <span class="stat-trend up">
                        <i class="fas fa-arrow-up me-1"></i>+15%
                    </span>
                </div>
                <div class="stat-value">{{ $stats['prescriptions'] ?? 0 }}</div>
                <div class="stat-label">Prescriptions</div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3" data-aos="fade-up" data-aos-delay="400">
            <div class="stat-card warning h-100">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon">
                        <i class="fas fa-vial"></i>
                    </div>
                    <span class="stat-trend down">
                        <i class="fas fa-arrow-down me-1"></i>-3%
                    </span>
                </div>
                <div class="stat-value">{{ $stats['labReports'] ?? 0 }}</div>
                <div class="stat-label">Lab Reports</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Recent Activity -->
    <div class="row g-4 mb-4">
        <!-- Quick Actions -->
        <div class="col-lg-8" data-aos="fade-up">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title fw-semibold mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 col-xl-3">
                            <a href="{{ route('doctors.create') }}" class="action-card h-100">
                                <div class="action-icon">
                                    <i class="fas fa-user-md"></i>
                                </div>
                                <h6 class="fw-semibold mb-1">Add Doctor</h6>
                                <p class="small text-muted mb-0">Register new doctor</p>
                            </a>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <a href="{{ route('patients.create') }}" class="action-card h-100">
                                <div class="action-icon">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <h6 class="fw-semibold mb-1">Add Patient</h6>
                                <p class="small text-muted mb-0">Register new patient</p>
                            </a>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <a href="{{ route('prescriptions.create') }}" class="action-card h-100">
                                <div class="action-icon">
                                    <i class="fas fa-file-medical"></i>
                                </div>
                                <h6 class="fw-semibold mb-1">New Prescription</h6>
                                <p class="small text-muted mb-0">Create prescription</p>
                            </a>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <a href="{{ route('lab_test_reports.create') }}" class="action-card h-100">
                                <div class="action-icon">
                                    <i class="fas fa-vial"></i>
                                </div>
                                <h6 class="fw-semibold mb-1">Lab Report</h6>
                                <p class="small text-muted mb-0">Add lab report</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title fw-semibold mb-0">
                        <i class="fas fa-clock text-primary me-2"></i>Recent Activity
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="activity-item">
                        <div class="activity-icon bg-emerald-100 text-emerald">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="activity-content">
                            <p class="fw-medium mb-0">New patient registered</p>
                            <p class="activity-time">2 minutes ago</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon bg-primary-100 text-primary">
                            <i class="fas fa-file-medical"></i>
                        </div>
                        <div class="activity-content">
                            <p class="fw-medium mb-0">Prescription created</p>
                            <p class="activity-time">1 hour ago</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon bg-cyan-100 text-cyan">
                            <i class="fas fa-vial"></i>
                        </div>
                        <div class="activity-content">
                            <p class="fw-medium mb-0">Lab report added</p>
                            <p class="activity-time">3 hours ago</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-4">
        <div class="col-lg-8" data-aos="fade-right">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title fw-semibold mb-0">
                        <i class="fas fa-chart-line text-primary me-2"></i>Prescriptions Trend
                    </h5>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-primary active">Week</button>
                        <button type="button" class="btn btn-outline-primary">Month</button>
                        <button type="button" class="btn btn-outline-primary">Year</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="chart-container">
                        <canvas id="prescriptionsChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4" data-aos="fade-left">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="card-title fw-semibold mb-0">
                        <i class="fas fa-chart-pie text-primary me-2"></i>Patients by Gender
                    </h5>
                </div>
                <div class="card-body d-flex align-items-center">
                    <canvas id="genderChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    @vite(['resources/js/pages/dashboard.js'])
@endpush
@endsection
