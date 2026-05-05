@extends('layouts.auth')

@section('content')
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <!-- Badge -->
                <div class="d-inline-flex align-items-center gap-2 bg-primary-50 border border-primary-200 rounded-pill px-4 py-2 mb-4">
                    <span class="bg-primary rounded-circle d-inline-block" style="width: 8px; height: 8px; animation: pulse 2s infinite;"></span>
                    <span class="text-primary fw-semibold small">Modern Healthcare Management</span>
                </div>

                <!-- Heading -->
                <h1 class="display-5 fw-bold mb-4" style="line-height: 1.2;">
                    Streamline Your<br>
                    <span class="text-gradient">Medical Practice</span>
                </h1>

                <!-- Description -->
                <p class="lead text-muted mb-5" style="line-height: 1.7; max-width: 500px;">
                    Manage patients, prescriptions, medicines, and medical records all in one elegant platform.
                    Built for modern healthcare professionals.
                </p>

                <!-- Action Buttons -->
                <div class="d-flex flex-column flex-sm-row gap-3 mb-5">
                    <a href="/register" class="btn btn-primary btn-lg px-5">
                        Get Started Free
                        <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="/login" class="btn btn-outline-primary btn-lg px-5">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        Sign In
                    </a>
                </div>

                <!-- Stats -->
                <div class="d-flex gap-5 pt-4 border-top border-gray-200">
                    <div>
                        <div class="h3 fw-bold text-gray-900">10K+</div>
                        <div class="small text-muted">Patients</div>
                    </div>
                    <div>
                        <div class="h3 fw-bold text-gray-900">500+</div>
                        <div class="small text-muted">Doctors</div>
                    </div>
                    <div>
                        <div class="h3 fw-bold text-gray-900">99.9%</div>
                        <div class="small text-muted">Uptime</div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Preview Card -->
            <div class="col-lg-6 d-none d-lg-block" data-aos="fade-left" data-aos-delay="200">
                <div class="card shadow-lg border-0" style="border-radius: var(--radius-xl);">
                    <div class="card-body p-4">
                        <!-- Doctor Profile -->
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="bg-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                <i class="fas fa-user-md text-white fa-lg"></i>
                            </div>
                            <div>
                                <div class="fw-semibold text-gray-900">Dr. Sarah Mitchell</div>
                                <div class="small text-muted">Cardiologist</div>
                            </div>
                            <div class="ms-auto">
                                <span class="badge bg-success-subtle text-success-emphasis">
                                    <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                                    Online
                                </span>
                            </div>
                        </div>

                        <!-- Stats Cards -->
                        <div class="d-flex flex-column gap-3">
                            <div class="bg-gray-50 rounded-3 p-4" style="border-radius: var(--radius-md);">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-medium text-gray-600">Today's Patients</span>
                                    <span class="text-emerald fw-semibold small d-flex align-items-center gap-1">
                                        <i class="fas fa-arrow-up"></i>
                                        +12%
                                    </span>
                                </div>
                                <div class="display-6 fw-bold text-gray-900">24</div>
                            </div>

                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="bg-gray-50 rounded-3 p-4 h-100" style="border-radius: var(--radius-md);">
                                        <div class="small text-gray-500 mb-1">Prescriptions</div>
                                        <div class="h3 fw-bold text-gray-900">18</div>
                                        <div class="small text-emerald mt-1">
                                            <i class="fas fa-check-circle me-1"></i>
                                            On track
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="bg-gray-50 rounded-3 p-4 h-100" style="border-radius: var(--radius-md);">
                                        <div class="small text-gray-500 mb-1">Lab Tests</div>
                                        <div class="h3 fw-bold text-gray-900">7</div>
                                        <div class="small text-amber mt-1">
                                            <i class="fas fa-clock me-1"></i>
                                            3 pending
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Recent Activity -->
                        <div class="mt-4 pt-4 border-top border-gray-100">
                            <div class="small fw-semibold text-gray-700 mb-3">Recent Activity</div>
                            <div class="d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle bg-emerald-100 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="fas fa-plus text-emerald" style="font-size: 0.75rem;"></i>
                                    </div>
                                    <div>
                                        <div class="small fw-medium text-gray-700">New patient registered</div>
                                        <div class="small text-gray-400">2 minutes ago</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});
</script>
@endpush
@endsection
