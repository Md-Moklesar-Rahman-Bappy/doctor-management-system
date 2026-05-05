@extends('layouts.dashboard')

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Prescriptions', 'url' => route('prescriptions.index')],
    ['label' => 'Create Prescription'],
];
@endphp

<div>
    <div class="mb-4" data-aos="fade-down">
        <div class="d-flex align-items-center gap-3 mb-3">
            <a href="{{ route('prescriptions.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
            <h1 class="fw-bold text-dark mb-0">Create Prescription</h1>
        </div>
        <p class="text-muted">Search or create patient, then add problems, tests, and medicines</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10" data-aos="fade-up">
            <form method="POST" action="{{ route('prescriptions.store') }}" id="prescription-form" class="d-flex flex-column gap-4">
                @csrf

                <!-- Doctor Info -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center bg-primary" style="width: 48px; height: 48px;">
                                <i class="fas fa-user-md text-white"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $doctor->name ?? 'No doctor profile' }}</div>
                                <div class="small text-muted">{{ auth()->user()->email }}</div>
                            </div>
                        </div>
                        <input type="hidden" name="doctor_id" value="{{ $doctor->id ?? '' }}">
                    </div>
                </div>

                <!-- Patient Search & Info -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title fw-semibold mb-0">Patient Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3 position-relative">
                            <label for="patient-search" class="form-label fw-medium d-flex align-items-center gap-2">
                                <i class="fas fa-search"></i> Search Patient by ID *
                            </label>
                            <input type="text" id="patient-search" class="form-control"
                                   placeholder="Type patient unique ID (e.g. PAT-12345678)..." autocomplete="off">
                            <input type="hidden" name="patient_id" id="patient-id" value="{{ $selectedPatientId ?? '' }}">
                            <div id="patient-dropdown" class="position-absolute w-100 bg-white border rounded shadow-lg mt-1 d-none" style="z-index: 1000; max-height: 200px; overflow-y: auto;"></div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" id="new-patient-toggle" class="form-check-input">
                                <label class="form-check-label small" for="new-patient-toggle">Create new patient</label>
                            </div>
                        </div>

                        <!-- Existing Patient Info -->
                        <div id="existing-patient-info" class="{{ $selectedPatientId ? '' : 'd-none' }}">
                            <div class="bg-light rounded p-3">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-3">
                                        <label class="small text-muted">Unique ID</label>
                                        <p class="fw-medium mb-0" id="info-unique-id">-</p>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small text-muted">Patient Name</label>
                                        <input type="text" id="info-name" class="form-control" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small text-muted">Age</label>
                                        <input type="text" id="info-age" class="form-control" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="small text-muted">Sex</label>
                                        <input type="text" id="info-sex" class="form-control" readonly>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="prescription-date" class="form-label fw-medium d-flex align-items-center gap-2">
                                        <i class="fas fa-calendar"></i> Prescription Date *
                                    </label>
                                    <input type="date" name="prescription_date" id="prescription-date" class="form-control"
                                           value="{{ date('Y-m-d') }}" required>
                                </div>
                            </div>
                        </div>

                        <!-- New Patient Form -->
                        <div id="new-patient-form" class="d-none">
                            <div class="border rounded p-3 bg-success-subtle border-success">
                                <h6 class="fw-semibold mb-3">New Patient Details</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="new-patient-name" class="form-label fw-medium d-flex align-items-center gap-2">
                                            <i class="fas fa-user"></i> Patient Name
                                        </label>
                                        <input type="text" name="new_patient_name" id="new-patient-name" class="form-control" placeholder="Enter patient name">
                                    </div>
                                    <div class="col-md-3">
                                        <x-input name="new_patient_age" label="Age" icon="fas fa-birthday-cake" type="number" min="0" max="150" />
                                    </div>
                                    <div class="col-md-3">
                                        <label for="new-patient-sex" class="form-label fw-medium d-flex align-items-center gap-2">
                                            <i class="fas fa-venus-mars"></i> Sex
                                        </label>
                                        <select name="new_patient_sex" id="new-patient-sex" class="form-select">
                                            <option value="">Select Sex</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <x-input name="new_patient_date" label="Date" icon="fas fa-calendar" type="date" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Problems -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title fw-semibold mb-0 d-flex align-items-center gap-2">
                            <i class="fas fa-stethoscope"></i> Problems
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="problems-container">
                            <div class="input-group mb-2 problem-row">
                                <input type="text" name="problem[]" class="form-control"
                                       placeholder="e.g., Fever, Cough, Headache">
                                <button type="button" class="btn btn-outline-danger" onclick="removeProblem(this)" disabled>
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addProblem()">
                            <i class="fas fa-plus me-1"></i> Add Problem
                        </button>
                    </div>
                </div>

                <!-- Tests -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title fw-semibold mb-0 d-flex align-items-center gap-2">
                            <i class="fas fa-vial"></i> Tests
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="tests-container">
                            <div class="input-group mb-2 test-row">
                                <input type="text" name="tests[]" class="form-control"
                                       placeholder="e.g., Blood Test, X-Ray">
                                <button type="button" class="btn btn-outline-danger" onclick="removeTest(this)" disabled>
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>

                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addTest()">
                            <i class="fas fa-plus me-1"></i> Add Test
                        </button>
                    </div>
                </div>

                <!-- Medicines -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title fw-semibold mb-0 d-flex align-items-center gap-2">
                            <i class="fas fa-pills"></i> Medicines
                        </h5>
                    </div>
                    <div class="card-body">
                        <div id="medicines-container"></div>

                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addMedicineSearch()">
                            <i class="fas fa-plus me-1"></i> Add Medicine
                        </button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3" id="action-buttons">
                    <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" id="submit-btn" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>
                        <span id="btn-text">Generate Prescription</span>
                        <span id="btn-spinner" class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
                    </button>
                </div>
            </form>

            <!-- Error Display -->
            <div id="error-display" class="alert alert-danger d-none mt-3">
                <h5><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h5>
                <ul id="error-list"></ul>
            </div>

            <!-- Print/Download Options -->
            <div id="print-options" class="d-none mt-4">
                <div class="card shadow-sm border-success">
                    <div class="card-body text-center">
                        <i class="fas fa-check-circle text-success mb-3" style="font-size: 3rem;"></i>
                        <h5 class="fw-semibold">Prescription Created Successfully!</h5>
                        <div class="d-flex justify-content-center gap-2 mt-3">
                            <button onclick="window.print()" class="btn btn-primary">
                                <i class="fas fa-print me-1"></i> Print Prescription
                            </button>
                            <a href="#" id="download-pdf" class="btn btn-secondary">
                                <i class="fas fa-download me-1"></i> Download PDF
                            </a>
                            <button onclick="resetForm()" class="btn btn-outline-secondary">
                                Create New Prescription
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.hover-bg-light:hover { background-color: #f8f9fa; }
.cursor-pointer { cursor: pointer; }
#patient-dropdown { top: 100%; left: 0; right: 0; }
</style>
@endpush

@push('scripts')
    @vite(['resources/js/pages/prescriptions-create.js'])
@endpush
