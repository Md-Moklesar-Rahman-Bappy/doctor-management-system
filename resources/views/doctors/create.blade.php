@extends('layouts.dashboard')

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Doctors', 'url' => route('doctors.index')],
    ['label' => 'Add New Doctor'],
];
@endphp

<div>
    <div class="mb-4" data-aos="fade-down">
        <div class="d-flex align-items-center gap-3 mb-3">
            <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                Back
            </a>
            <h3 class="fw-bold mb-0" style="font-family: var(--font-display);">Add New Doctor</h3>
        </div>
        <p class="text-muted">Enter doctor details below</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8" data-aos="fade-up">
            <div class="card">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('doctors.store') }}" class="d-flex flex-column gap-4">
                        @csrf

                        <div>
                            <h6 class="fw-semibold text-gray-700 mb-3 d-flex align-items-center gap-2">
                                <i class="fas fa-user-md text-primary"></i>
                                Basic Information
                            </h6>
                            <div class="ms-4">
                                <x-input name="name" label="Full Name" icon="fas fa-user-md" required />
                                <x-input name="license" label="License Number" icon="fas fa-id-card" required />
                            </div>
                        </div>

                        <div class="border-top pt-4">
                            <h6 class="fw-semibold text-gray-700 mb-3 d-flex align-items-center gap-2">
                                <i class="fas fa-address-book text-primary"></i>
                                Contact Information
                            </h6>
                            <div class="ms-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <x-input name="email" label="Email Address" icon="fas fa-envelope" type="email" required />
                                    </div>
                                    <div class="col-md-6">
                                        <x-input name="phone" label="Phone Number" icon="fas fa-phone" type="tel" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="border-top pt-4">
                            <h6 class="fw-semibold text-gray-700 mb-3 d-flex align-items-center gap-2">
                                <i class="fas fa-graduation-cap text-primary"></i>
                                Professional Details
                            </h6>
                            <div class="ms-4">
                                <label class="form-label fw-medium d-flex align-items-center gap-2">
                                    Degrees
                                </label>

                                <div id="degrees-container">
                                    <!-- First degree input (default) -->
                                    <div class="input-group mb-2 degree-row">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-certificate text-muted"></i>
                                        </span>
                                        <input type="text" name="degrees[]" class="form-control border-start-0"
                                               placeholder="e.g., MBBS" value="{{ old('degrees.0') }}">
                                        <button type="button" class="btn btn-outline-danger" onclick="removeDegree(this)" disabled>
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addDegree()">
                                    <i class="fas fa-plus me-1"></i> Add Degree
                                </button>

                                <div class="form-text mt-2"><i class="fas fa-info-circle me-1"></i>Add all degrees one by one</div>
                                @error('degrees')
                                    <div class="invalid-feedback d-block"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                @enderror
                                @error('degrees.*')
                                    <div class="invalid-feedback d-block"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="border-top pt-4">
                            <h6 class="fw-semibold text-gray-700 mb-3 d-flex align-items-center gap-2">
                                <i class="fas fa-map-marker-alt text-primary"></i>
                                Address
                            </h6>
                            <div class="ms-4">
                                <label for="address" class="form-label fw-medium d-flex align-items-center gap-2">
                                    Address <span class="text-danger">*</span>
                                </label>
                                <textarea id="address" name="address" class="form-control"
                                          rows="3" placeholder="Enter doctor's address" required>{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback d-block"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        @push('scripts')
                            @vite(['resources/js/pages/doctors-create.js'])
                        @endpush

                        <div class="d-flex gap-3 pt-4 border-top">
                            <a href="{{ route('doctors.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>
                                Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                Save Doctor
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
