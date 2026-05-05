@extends('layouts.dashboard')

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Dashboard', 'url' => route('dashboard')],
];
@endphp

<div class="animate__animated animate__fadeIn">
    <!-- Welcome Banner with Gradient -->
    <div class="welcome-banner mb-4" data-aos="fade-down">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center position-relative" style="z-index: 1;">
            <div>
                <h2 class="fw-bold mb-2">Welcome back, {{ auth()->user()->name ?? 'User' }}! 👋</h2>
                <p class="mb-0 opacity-90">Here's what's happening with your medical practice today.</p>
            </div>
            <div class="mt-3 mt-md-0">
                <span class="date-badge">
                    <i class="fas fa-calendar-alt me-2"></i>{{ now()->format('l, F j, Y') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Stats Cards Row with Colorful Design -->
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

    <!-- Quick Actions & Recent Activity Row (Moved to Front) -->
    <div class="row g-4 mb-4">
        <!-- Quick Actions -->
        <div class="col-lg-8" data-aos="fade-up">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title fw-semibold mb-0">
                        <i class="fas fa-bolt text-warning me-2"></i>Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6 col-xl-3">
                            <a href="{{ route('doctors.create') }}" class="action-card h-100">
                                <div class="action-icon" style="background: linear-gradient(135deg, var(--primary-50), var(--primary-100)); color: var(--primary);">
                                    <i class="fas fa-user-md"></i>
                                </div>
                                <h6 class="fw-semibold mb-1">Add Doctor</h6>
                                <p class="small text-muted mb-0">Register new doctor</p>
                            </a>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <a href="{{ route('patients.create') }}" class="action-card h-100">
                                <div class="action-icon" style="background: linear-gradient(135deg, var(--success-50), var(--success-100)); color: var(--success);">
                                    <i class="fas fa-user-plus"></i>
                                </div>
                                <h6 class="fw-semibold mb-1">Add Patient</h6>
                                <p class="small text-muted mb-0">Register new patient</p>
                            </a>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <a href="{{ route('prescriptions.create') }}" class="action-card h-100">
                                <div class="action-icon" style="background: linear-gradient(135deg, var(--info-50), var(--info-100)); color: var(--info);">
                                    <i class="fas fa-file-medical"></i>
                                </div>
                                <h6 class="fw-semibold mb-1">New Prescription</h6>
                                <p class="small text-muted mb-0">Create prescription</p>
                            </a>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <a href="{{ route('lab_test_reports.create') }}" class="action-card h-100">
                                <div class="action-icon" style="background: linear-gradient(135deg, var(--warning-50), var(--warning-100)); color: var(--warning);">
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
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title fw-semibold mb-0">
                        <i class="fas fa-clock text-primary me-2"></i>Recent Activity
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="activity-item">
                        <div class="activity-icon" style="background: linear-gradient(135deg, var(--primary-50), var(--primary-100)); color: var(--primary);">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="activity-content">
                            <p class="fw-medium mb-0">New patient registered</p>
                            <p class="activity-time">2 minutes ago</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon" style="background: linear-gradient(135deg, var(--success-50), var(--success-100)); color: var(--success);">
                            <i class="fas fa-file-medical"></i>
                        </div>
                        <div class="activity-content">
                            <p class="fw-medium mb-0">Prescription created</p>
                            <p class="activity-time">1 hour ago</p>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon" style="background: linear-gradient(135deg, var(--info-50), var(--info-100)); color: var(--info);">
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

    <!-- Charts Row -->
    <div class="row g-4">
        <div class="col-lg-8" data-aos="fade-right">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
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
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom">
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
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
fetch('/api/dashboard-chart-data')
    .then(res => res.json())
    .then(data => {
        // Prescriptions Chart - Colorful Gradient
        const ctx1 = document.getElementById('prescriptionsChart').getContext('2d');
        const gradient = ctx1.createLinearGradient(0, 0, 0, 300);
        gradient.addColorStop(0, 'rgba(99, 102, 241, 0.2)');
        gradient.addColorStop(1, 'rgba(139, 92, 246, 0.05)');
        
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: data.prescriptions.labels,
                datasets: [{
                    label: 'Prescriptions',
                    data: data.prescriptions.data,
                    borderColor: '#6366f1',
                    backgroundColor: gradient,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointHoverRadius: 8,
                    pointBackgroundColor: '#6366f1',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    borderWidth: 3
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: { 
                        beginAtZero: true,
                        grid: {
                            color: '#f1f5f9'
                        }
                    },
                    x: { 
                        grid: { display: false } 
                    }
                }
            }
        });

        // Gender Chart - Vibrant Colors
        const ctx2 = document.getElementById('genderChart').getContext('2d');
        new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Male', 'Female', 'Other'],
                datasets: [{
                    data: [data.gender.male, data.gender.female, data.gender.other],
                    backgroundColor: ['#6366f1', '#10b981', '#f59e0b'],
                    borderWidth: 0,
                    hoverOffset: 8,
                    hoverBorderWidth: 2,
                    hoverBorderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                            font: {
                                size: 13,
                                weight: '500'
                            }
                        }
                    }
                }
            }
        });
    })
    .catch(err => console.error('Chart data error:', err));
</script>
@endpush
@endsection
