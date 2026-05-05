@extends('layouts.dashboard')

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Prescriptions', 'url' => route('prescriptions.index')],
    ['label' => 'Create Prescription'],
];
@endphp

<div class="prescription-create-wrapper">
    <!-- Header Section -->
    <div class="page-header mb-4" data-aos="fade-down">
        <div class="d-flex align-items-center gap-3 mb-2">
            <a href="{{ route('prescriptions.index') }}" class="btn-back">
                <i class="fas fa-arrow-left"></i>
            </a>
            <div>
                <h1 class="page-title">Create Prescription</h1>
                <p class="page-subtitle">Search or create patient, then add problems, tests, and medicines</p>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10" data-aos="fade-up">
            <form method="POST" action="{{ route('prescriptions.store') }}" id="prescription-form" class="prescription-form">
                @csrf

                <!-- Doctor Info Card -->
                <div class="form-card doctor-card">
                    <div class="form-card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="doctor-avatar">
                                <i class="fas fa-user-md"></i>
                            </div>
                            <div class="doctor-info">
                                <div class="doctor-name">{{ $doctor->name ?? 'No doctor profile' }}</div>
                                <div class="doctor-email">{{ auth()->user()->email }}</div>
                            </div>
                        </div>
                        <input type="hidden" name="doctor_id" value="{{ $doctor->id ?? '' }}">
                    </div>
                </div>

                <!-- Patient Information Card -->
                <div class="form-card">
                    <div class="form-card-header">
                        <div class="header-icon">
                            <i class="fas fa-user-injured"></i>
                        </div>
                        <div>
                            <h5 class="header-title">Patient Information</h5>
                            <p class="header-subtitle">Search existing patient or register new one</p>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <!-- Patient Search -->
                        <div class="mb-4">
                            <label for="patient-search" class="form-label-custom">
                                <i class="fas fa-search"></i> Search Patient by ID
                                <span class="required-star">*</span>
                            </label>
                            <div class="search-input-wrapper position-relative">
                                <input type="text" id="patient-search" class="form-control-custom"
                                       placeholder="Type patient unique ID (e.g. PAT-12345678)..." autocomplete="off">
                                <input type="hidden" name="patient_id" id="patient-id" value="{{ $selectedPatientId ?? '' }}">
                                <div id="patient-dropdown" class="search-dropdown d-none"></div>
                            </div>
                        </div>

                        <!-- New Patient Toggle -->
                        <div class="toggle-wrapper mb-4">
                            <label class="toggle-label" for="new-patient-toggle">
                                <input type="checkbox" id="new-patient-toggle" class="toggle-input">
                                <span class="toggle-slider"></span>
                                <span class="toggle-text">Create new patient</span>
                            </label>
                        </div>

                        <!-- Existing Patient Info -->
                        <div id="existing-patient-info" class="{{ $selectedPatientId ? '' : 'd-none' }}">
                            <div class="patient-info-card">
                                <div class="patient-info-header">
                                    <i class="fas fa-info-circle"></i>
                                    <span>Selected Patient Details</span>
                                </div>
                                <div class="row g-3 mb-3">
                                    <div class="col-md-3">
                                        <label class="info-label">Unique ID</label>
                                        <p class="info-value" id="info-unique-id">-</p>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="info-label">Patient Name</label>
                                        <input type="text" id="info-name" class="form-control-custom readonly" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="info-label">Age</label>
                                        <input type="text" id="info-age" class="form-control-custom readonly" readonly>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="info-label">Sex</label>
                                        <input type="text" id="info-sex" class="form-control-custom readonly" readonly>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="prescription-date" class="form-label-custom">
                                        <i class="fas fa-calendar-alt"></i> Prescription Date
                                        <span class="required-star">*</span>
                                    </label>
                                    <input type="date" name="prescription_date" id="prescription-date" class="form-control-custom"
                                           value="{{ date('Y-m-d') }}" required>
                                </div>

                                <!-- Patient History Section -->
                                <div id="patient-history-wrapper"></div>
                            </div>
                        </div>

                        <!-- New Patient Form -->
                        <div id="new-patient-form" class="d-none">
                            <div class="new-patient-card">
                                <div class="new-patient-header">
                                    <i class="fas fa-user-plus"></i>
                                    <span>New Patient Registration</span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="new-patient-name" class="form-label-custom">
                                            <i class="fas fa-user"></i> Patient Name
                                        </label>
                                        <input type="text" name="new_patient_name" id="new-patient-name" class="form-control-custom" placeholder="Enter patient full name">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="new-patient-age" class="form-label-custom">
                                            <i class="fas fa-birthday-cake"></i> Age
                                        </label>
                                        <input type="number" name="new_patient_age" id="new-patient-age" class="form-control-custom" min="0" max="150" placeholder="Years">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="new-patient-sex" class="form-label-custom">
                                            <i class="fas fa-venus-mars"></i> Sex
                                        </label>
                                        <select name="new_patient_sex" id="new-patient-sex" class="form-control-custom">
                                            <option value="">Select Sex</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label for="new-patient-date" class="form-label-custom">
                                            <i class="fas fa-calendar"></i> Date
                                        </label>
                                        <input type="date" name="new_patient_date" id="new-patient-date" class="form-control-custom">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Problems Card -->
                <div class="form-card">
                    <div class="form-card-header">
                        <div class="header-icon icon-stethoscope">
                            <i class="fas fa-stethoscope"></i>
                        </div>
                        <div>
                            <h5 class="header-title">Problems / Diagnosis</h5>
                            <p class="header-subtitle">Add patient's symptoms or diagnosis</p>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div id="problems-container">
                            <div class="dynamic-row problem-row">
                                <div class="row g-2 align-items-center">
                                    <div class="col">
                                        <input type="text" name="problem[]" class="form-control-custom"
                                               placeholder="e.g., Fever, Cough, Headache">
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn-remove" onclick="removeProblem(this)" disabled>
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn-add" onclick="addProblem()">
                            <i class="fas fa-plus"></i> Add Problem
                        </button>
                    </div>
                </div>

                <!-- Tests Card -->
                <div class="form-card">
                    <div class="form-card-header">
                        <div class="header-icon icon-lab">
                            <i class="fas fa-vial"></i>
                        </div>
                        <div>
                            <h5 class="header-title">Lab Tests</h5>
                            <p class="header-subtitle">Prescribe necessary laboratory tests</p>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div id="tests-container">
                            <div class="dynamic-row test-row">
                                <div class="row g-2 align-items-center">
                                    <div class="col">
                                        <input type="text" name="tests[]" class="form-control-custom"
                                               placeholder="e.g., Blood Test, X-Ray, MRI">
                                    </div>
                                    <div class="col-auto">
                                        <button type="button" class="btn-remove" onclick="removeTest(this)" disabled>
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn-add" onclick="addTest()">
                            <i class="fas fa-plus"></i> Add Test
                        </button>
                    </div>
                </div>

                <!-- Medicines Card -->
                <div class="form-card">
                    <div class="form-card-header">
                        <div class="header-icon icon-medicine">
                            <i class="fas fa-pills"></i>
                        </div>
                        <div>
                            <h5 class="header-title">Medicines</h5>
                            <p class="header-subtitle">Search and add prescribed medicines</p>
                        </div>
                    </div>
                    <div class="form-card-body">
                        <div id="medicines-container"></div>
                        <button type="button" class="btn-add" onclick="addMedicineSearch()">
                            <i class="fas fa-plus"></i> Add Medicine
                        </button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="action-buttons" id="action-buttons">
                    <a href="{{ route('prescriptions.index') }}" class="btn-cancel">Cancel</a>
                    <button type="submit" id="submit-btn" class="btn-submit">
                        <i class="fas fa-save me-2"></i>
                        <span id="btn-text">Generate Prescription</span>
                        <span id="btn-spinner" class="spinner-border spinner-border-sm d-none ms-2" role="status"></span>
                    </button>
                </div>
            </form>

            <!-- Error Display -->
            <div id="error-display" class="alert-custom alert-error d-none mt-3">
                <div class="alert-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="alert-content">
                    <h6>Please fix the following errors:</h6>
                    <ul id="error-list"></ul>
                </div>
            </div>

            <!-- Success Section -->
            <div id="print-options" class="d-none mt-4">
                <div class="success-card">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h5 class="success-title">Prescription Created Successfully!</h5>
                    <p class="success-text">Your prescription has been generated and saved.</p>
                    <div class="success-actions">
                        <button onclick="printPrescription()" class="btn-action btn-print">
                            <i class="fas fa-print me-2"></i> Print Prescription
                        </button>
                        <a href="#" id="download-pdf" class="btn-action btn-download">
                            <i class="fas fa-download me-2"></i> Download PDF
                        </a>
                        <button onclick="resetForm()" class="btn-action btn-new">
                            <i class="fas fa-plus me-2"></i> Create New
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
/* ==========================================
   PRESCRIPTION CREATE PAGE - ELEGANT DESIGN
   ========================================== */

.prescription-create-wrapper {
    --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    --card-shadow: 0 4px 24px rgba(0, 0, 0, 0.06);
    --card-hover-shadow: 0 8px 40px rgba(0, 0, 0, 0.12);
    --border-radius: 16px;
    --border-radius-sm: 10px;
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

/* Page Header */
.page-header {
    padding: 1.5rem 0;
}

.btn-back {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: 12px;
    color: #64748b;
    text-decoration: none;
    transition: var(--transition);
}

.btn-back:hover {
    background: #f8fafc;
    border-color: #667eea;
    color: #667eea;
    transform: translateX(-3px);
}

.page-title {
    font-size: 1.875rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0;
    letter-spacing: -0.025em;
}

.page-subtitle {
    color: #94a3b8;
    font-size: 0.95rem;
    margin: 0.25rem 0 0;
}

/* Form Cards */
.form-card {
    background: white;
    border-radius: var(--border-radius);
    box-shadow: var(--card-shadow);
    margin-bottom: 1.5rem;
    overflow: hidden;
    transition: var(--transition);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.form-card:hover {
    box-shadow: var(--card-hover-shadow);
}

.form-card-header {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1.25rem 1.5rem;
    background: linear-gradient(to right, #f8fafc, white);
    border-bottom: 1px solid #f1f5f9;
}

.header-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-gradient);
    border-radius: 12px;
    color: white;
    font-size: 1.1rem;
    flex-shrink: 0;
}

.header-icon.icon-stethoscope {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
}

.header-icon.icon-lab {
    background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
}

.header-icon.icon-medicine {
    background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
}

.header-title {
    font-size: 1.1rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0;
}

.header-subtitle {
    color: #94a3b8;
    font-size: 0.85rem;
    margin: 0.15rem 0 0;
}

.form-card-body {
    padding: 1.5rem;
}

/* Doctor Card */
.doctor-card {
    background: var(--primary-gradient);
    border: none;
}

.doctor-card .form-card-body {
    padding: 1.25rem 1.5rem;
}

.doctor-avatar {
    width: 52px;
    height: 52px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 14px;
    color: white;
    font-size: 1.3rem;
    backdrop-filter: blur(10px);
}

.doctor-name {
    color: white;
    font-weight: 600;
    font-size: 1.1rem;
}

.doctor-email {
    color: rgba(255, 255, 255, 0.8);
    font-size: 0.9rem;
}

/* Form Controls */
.form-label-custom {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    font-weight: 500;
    color: #475569;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
}

.form-label-custom i {
    color: #667eea;
    font-size: 0.85rem;
}

.required-star {
    color: #ef4444;
    margin-left: 2px;
}

.form-control-custom {
    width: 100%;
    padding: 0.75rem 1rem;
    border: 2px solid #e2e8f0;
    border-radius: var(--border-radius-sm);
    font-size: 0.95rem;
    color: #1e293b;
    background: white;
    transition: var(--transition);
    font-family: 'Inter', sans-serif;
}

.form-control-custom:focus {
    outline: none;
    border-color: #667eea;
    box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
}

.form-control-custom.readonly {
    background: #f8fafc;
    cursor: not-allowed;
}

.form-control-custom::placeholder {
    color: #cbd5e1;
}

select.form-control-custom {
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%2364748b' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    padding-right: 2.5rem;
}

/* Search Input */
.search-input-wrapper {
    position: relative;
}

.search-dropdown {
    position: absolute;
    top: calc(100% + 4px);
    left: 0;
    right: 0;
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: var(--border-radius-sm);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
    max-height: 200px;
    overflow-y: auto;
    z-index: 1000;
}

.search-dropdown .dropdown-item {
    padding: 0.75rem 1rem;
    cursor: pointer;
    transition: var(--transition);
    border-bottom: 1px solid #f1f5f9;
}

.search-dropdown .dropdown-item:hover {
    background: #f8fafc;
}

.search-dropdown .dropdown-item:last-child {
    border-bottom: none;
}

/* Toggle Switch */
.toggle-wrapper {
    display: flex;
    align-items: center;
}

.toggle-label {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    cursor: pointer;
    user-select: none;
}

.toggle-input {
    display: none;
}

.toggle-slider {
    width: 48px;
    height: 26px;
    background: #e2e8f0;
    border-radius: 13px;
    position: relative;
    transition: var(--transition);
}

.toggle-slider::before {
    content: '';
    position: absolute;
    width: 20px;
    height: 20px;
    background: white;
    border-radius: 50%;
    top: 3px;
    left: 3px;
    transition: var(--transition);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.toggle-input:checked + .toggle-slider {
    background: var(--success-gradient);
}

.toggle-input:checked + .toggle-slider::before {
    transform: translateX(22px);
}

.toggle-text {
    font-size: 0.9rem;
    color: #64748b;
    font-weight: 500;
}

/* Patient Info Card */
.patient-info-card {
    background: linear-gradient(to right, #f0f9ff, #e0f2fe);
    border: 2px solid #bae6fd;
    border-radius: var(--border-radius-sm);
    padding: 1.25rem;
}

.patient-info-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #0369a1;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid #bae6fd;
}

.info-label {
    font-size: 0.8rem;
    color: #64748b;
    font-weight: 500;
    margin-bottom: 0.25rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.info-value {
    font-weight: 600;
    color: #1e293b;
    margin: 0;
    font-size: 0.95rem;
}

/* New Patient Card */
.new-patient-card {
    background: linear-gradient(to right, #f0fdf4, #dcfce7);
    border: 2px solid #86efac;
    border-radius: var(--border-radius-sm);
    padding: 1.25rem;
}

.new-patient-header {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #16a34a;
    font-weight: 600;
    font-size: 0.9rem;
    margin-bottom: 1rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid #86efac;
}

/* Dynamic Rows */
.dynamic-row {
    margin-bottom: 0.75rem;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.btn-remove {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fee2e2;
    border: 2px solid #fecaca;
    border-radius: var(--border-radius-sm);
    color: #ef4444;
    cursor: pointer;
    transition: var(--transition);
}

.btn-remove:hover:not(:disabled) {
    background: #ef4444;
    border-color: #ef4444;
    color: white;
    transform: scale(1.05);
}

.btn-remove:disabled {
    opacity: 0.4;
    cursor: not-allowed;
}

.btn-add {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.6rem 1.25rem;
    background: #f8fafc;
    border: 2px dashed #cbd5e1;
    border-radius: var(--border-radius-sm);
    color: #64748b;
    font-weight: 500;
    font-size: 0.9rem;
    cursor: pointer;
    transition: var(--transition);
    margin-top: 0.5rem;
}

.btn-add:hover {
    background: #667eea;
    border-color: #667eea;
    border-style: solid;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
}

/* Medicine Search Row */
.medicine-search-row {
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: var(--border-radius-sm);
    padding: 1rem;
    margin-bottom: 1rem;
    transition: var(--transition);
}

.medicine-search-row:hover {
    border-color: #667eea;
    box-shadow: 0 4px 16px rgba(102, 126, 234, 0.1);
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 1rem;
    justify-content: flex-end;
    padding: 1.5rem 0;
}

.btn-cancel {
    padding: 0.75rem 2rem;
    background: white;
    border: 2px solid #e2e8f0;
    border-radius: var(--border-radius-sm);
    color: #64748b;
    font-weight: 600;
    text-decoration: none;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
}

.btn-cancel:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #475569;
    transform: translateY(-2px);
}

.btn-submit {
    padding: 0.75rem 2.5rem;
    background: var(--primary-gradient);
    border: none;
    border-radius: var(--border-radius-sm);
    color: white;
    font-weight: 600;
    cursor: pointer;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    box-shadow: 0 4px 16px rgba(102, 126, 234, 0.3);
}

.btn-submit:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
}

.btn-submit:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Alert Custom */
.alert-custom {
    display: flex;
    align-items: flex-start;
    gap: 1rem;
    padding: 1.25rem;
    border-radius: var(--border-radius-sm);
    border: 2px solid;
}

.alert-error {
    background: #fef2f2;
    border-color: #fecaca;
}

.alert-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fee2e2;
    border-radius: 10px;
    color: #ef4444;
    flex-shrink: 0;
}

.alert-content h6 {
    color: #991b1b;
    font-weight: 600;
    margin: 0 0 0.5rem;
}

.alert-content ul {
    color: #b91c1c;
    margin: 0;
    padding-left: 1.25rem;
}

.alert-content ul li {
    margin-bottom: 0.25rem;
}

/* Success Card */
.success-card {
    background: white;
    border: 2px solid #86efac;
    border-radius: var(--border-radius);
    padding: 3rem 2rem;
    text-align: center;
    box-shadow: 0 10px 40px rgba(16, 185, 129, 0.1);
    animation: fadeInUp 0.5s ease;
}

@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.success-icon {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    border-radius: 50%;
    margin: 0 auto 1.5rem;
    font-size: 2.5rem;
    color: #10b981;
    animation: scaleIn 0.5s ease 0.3s both;
}

@keyframes scaleIn {
    from {
        transform: scale(0);
    }
    to {
        transform: scale(1);
    }
}

.success-title {
    color: #065f46;
    font-weight: 700;
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.success-text {
    color: #6b7280;
    margin-bottom: 2rem;
}

.success-actions {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
}

.btn-action {
    padding: 0.75rem 1.5rem;
    border-radius: var(--border-radius-sm);
    font-weight: 600;
    font-size: 0.95rem;
    cursor: pointer;
    transition: var(--transition);
    display: inline-flex;
    align-items: center;
    text-decoration: none;
    border: 2px solid;
}

.btn-print {
    background: var(--primary-gradient);
    border-color: transparent;
    color: white;
}

.btn-print:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(102, 126, 234, 0.3);
    color: white;
}

.btn-download {
    background: white;
    border-color: #e2e8f0;
    color: #475569;
}

.btn-download:hover {
    background: #f8fafc;
    border-color: #667eea;
    color: #667eea;
    transform: translateY(-2px);
}

.btn-new {
    background: white;
    border-color: #e2e8f0;
    color: #475569;
}

.btn-new:hover {
    background: #f0fdf4;
    border-color: #86efac;
    color: #16a34a;
    transform: translateY(-2px);
}

/* Patient History */
.patient-history {
    margin-top: 1rem;
    padding-top: 1rem;
    border-top: 1px solid #bae6fd;
}

.history-section {
    margin-bottom: 1rem;
}

.history-section:last-child {
    margin-bottom: 0;
}

.history-label {
    font-size: 0.8rem;
    color: #0369a1;
    font-weight: 600;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.history-items {
    background: white;
    border: 1px solid #e0f2fe;
    border-radius: 8px;
    max-height: 150px;
    overflow-y: auto;
}

.history-item {
    padding: 0.5rem 0.75rem;
    border-bottom: 1px solid #f0f9ff;
    font-size: 0.85rem;
    color: #475569;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.history-item:last-child {
    border-bottom: none;
}

.history-item i {
    color: #667eea;
    font-size: 0.75rem;
}

/* Medicine Display Badges */
.selected-medicine {
    margin-top: 0.75rem;
    padding: 0.75rem;
    background: #f8fafc;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

.medicine-display-name {
    background: var(--primary-gradient) !important;
    padding: 0.35rem 0.75rem !important;
    font-size: 0.85rem !important;
}

.medicine-display-dose {
    background: #6366f1 !important;
    padding: 0.35rem 0.75rem !important;
    font-size: 0.85rem !important;
}

.medicine-display-timing {
    padding: 0.35rem 0.75rem !important;
    font-size: 0.85rem !important;
}

.medicine-display-duration {
    background: #06b6d4 !important;
    padding: 0.35rem 0.75rem !important;
    font-size: 0.85rem !important;
}

/* Medicine Row Selects */
.medicine-search-row select.form-control-custom {
    padding: 0.4rem 0.5rem;
    font-size: 0.9rem;
}

.medicine-search-row input[type="number"] {
    text-align: center;
}

/* Scrollbar Styling */
.search-dropdown::-webkit-scrollbar,
.history-items::-webkit-scrollbar {
    width: 6px;
}

.search-dropdown::-webkit-scrollbar-track,
.history-items::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
}

.search-dropdown::-webkit-scrollbar-thumb,
.history-items::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.search-dropdown::-webkit-scrollbar-thumb:hover,
.history-items::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* ==========================================
   RESPONSIVE DESIGN - MOBILE FIRST APPROACH
   ========================================== */

/* Large Desktop (1200px+) */
@media (min-width: 1200px) {
    .prescription-create-wrapper {
        max-width: 1400px;
        margin: 0 auto;
    }
}

/* Tablet Landscape (992px - 1199px) */
@media (max-width: 1199px) {
    .medicine-search-row .row {
        gap: 1rem;
    }

    .medicine-search-row .col-md-3 {
        flex: 0 0 calc(33.333% - 0.667rem);
    }

    .medicine-search-row .col-md-2 {
        flex: 0 0 calc(25% - 0.75rem);
    }
}

/* Tablet Portrait (768px - 991px) */
@media (max-width: 991px) {
    .page-title {
        font-size: 1.625rem;
    }

    .form-card-header {
        padding: 1rem 1.25rem;
    }

    .form-card-body {
        padding: 1.25rem;
    }

    .header-icon {
        width: 44px;
        height: 44px;
        font-size: 1rem;
    }

    /* Medicine row - 2 columns on tablet */
    .medicine-search-row .row {
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .medicine-search-row .col-md-3 {
        flex: 0 0 calc(50% - 0.375rem);
    }

    .medicine-search-row .col-md-2 {
        flex: 0 0 calc(33.333% - 0.5rem);
    }

    .medicine-search-row .col-md-2:last-child {
        flex: 0 0 calc(100% - 0.375rem);
    }
}

/* Mobile Landscape (576px - 767px) */
@media (max-width: 767px) {
    .page-header {
        padding: 1rem 0;
    }

    .page-title {
        font-size: 1.375rem;
    }

    .page-subtitle {
        font-size: 0.875rem;
    }

    .btn-back {
        width: 38px;
        height: 38px;
    }

    .form-card {
        border-radius: 12px;
        margin-bottom: 1rem;
    }

    .form-card-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 0.75rem;
        padding: 1rem;
    }

    .form-card-body {
        padding: 1rem;
    }

    .header-icon {
        width: 40px;
        height: 40px;
        font-size: 0.9rem;
    }

    .header-title {
        font-size: 1rem;
    }

    .header-subtitle {
        font-size: 0.8rem;
    }

    /* Form controls mobile */
    .form-control-custom {
        padding: 0.65rem 0.875rem;
        font-size: 16px; /* Prevents zoom on iOS */
    }

    select.form-control-custom {
        padding-right: 2.25rem;
        font-size: 16px;
    }

    /* Patient info card mobile */
    .patient-info-card,
    .new-patient-card {
        padding: 1rem;
    }

    .patient-info-card .row,
    .new-patient-card .row {
        gap: 0.75rem;
    }

    .patient-info-card .col-md-3,
    .new-patient-card .col-md-3,
    .patient-info-card .col-md-6,
    .new-patient-card .col-md-6 {
        flex: 0 0 100%;
    }

    /* Medicine row mobile */
    .medicine-search-row {
        padding: 0.875rem;
    }

    .medicine-search-row .row {
        flex-direction: column;
        gap: 0.75rem;
    }

    .medicine-search-row [class*="col-md-"] {
        flex: 0 0 100%;
        max-width: 100%;
    }

    .medicine-search-row .d-flex.align-items-center {
        flex-wrap: wrap;
        gap: 0.5rem;
        justify-content: center;
    }

    .medicine-search-row .d-flex.align-items-center select {
        flex: 1;
        min-width: 60px;
    }

    /* Action buttons mobile */
    .action-buttons {
        flex-direction: column;
        gap: 0.75rem;
        position: sticky;
        bottom: 1rem;
        background: white;
        padding: 1rem;
        border-radius: 12px;
        box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
        z-index: 100;
    }

    .btn-cancel,
    .btn-submit {
        width: 100%;
        justify-content: center;
        padding: 0.875rem 2rem;
        font-size: 1rem;
        min-height: 48px; /* Touch-friendly */
    }

    /* Dynamic rows mobile */
    .dynamic-row .row {
        gap: 0.5rem;
    }

    .dynamic-row .col {
        flex: 0 0 100%;
    }

    .dynamic-row .col-auto {
        flex: 0 0 auto;
    }

    .btn-remove {
        width: 42px;
        height: 42px;
        min-height: 42px; /* Touch-friendly */
    }

    /* Success card mobile */
    .success-card {
        padding: 2rem 1.25rem;
    }

    .success-icon {
        width: 64px;
        height: 64px;
        font-size: 2rem;
    }

    .success-title {
        font-size: 1.25rem;
    }

    .success-actions {
        flex-direction: column;
        gap: 0.75rem;
    }

    .btn-action {
        width: 100%;
        justify-content: center;
        padding: 0.875rem 1.5rem;
        min-height: 48px; /* Touch-friendly */
    }

    /* Alert mobile */
    .alert-custom {
        flex-direction: column;
        gap: 0.75rem;
    }

    .alert-icon {
        width: 36px;
        height: 36px;
        font-size: 0.9rem;
    }

    /* History items mobile */
    .history-items {
        max-height: 120px;
    }

    .history-item {
        font-size: 0.8rem;
        padding: 0.4rem 0.6rem;
    }

    /* Toggle mobile */
    .toggle-slider {
        width: 44px;
        height: 24px;
    }

    .toggle-slider::before {
        width: 18px;
        height: 18px;
    }

    .toggle-input:checked + .toggle-slider::before {
        transform: translateX(20px);
    }

    .toggle-text {
        font-size: 0.85rem;
    }

    /* Patient history wrapper */
    .patient-history {
        margin-top: 0.75rem;
    }

    .history-label {
        font-size: 0.75rem;
    }
}

/* Mobile Portrait (up to 575px) */
@media (max-width: 575px) {
    .page-title {
        font-size: 1.25rem;
    }

    .page-subtitle {
        font-size: 0.8125rem;
    }

    .doctor-card .form-card-body {
        padding: 1rem;
    }

    .doctor-avatar {
        width: 44px;
        height: 44px;
        font-size: 1.1rem;
    }

    .doctor-name {
        font-size: 1rem;
    }

    .doctor-email {
        font-size: 0.85rem;
    }

    .btn-add {
        width: 100%;
        justify-content: center;
        padding: 0.75rem 1rem;
        font-size: 0.875rem;
    }

    /* Medicine dosage selectors mobile */
    .medicine-search-row .d-flex.align-items-center {
        padding: 0.5rem;
        flex-wrap: wrap;
        gap: 0.375rem;
    }

    .medicine-search-row .d-flex.align-items-center select {
        font-size: 14px;
        padding: 0.25rem;
    }

    .medicine-search-row .d-flex.align-items-center span {
        font-size: 0.875rem;
    }

    /* Selected medicine badges mobile */
    .selected-medicine {
        padding: 0.5rem;
    }

    .selected-medicine .badge {
        font-size: 0.75rem !important;
        padding: 0.25rem 0.5rem !important;
        margin: 0.125rem;
    }

    .selected-medicine .btn-remove {
        width: 36px;
        height: 36px;
        font-size: 0.75rem;
    }
}

/* Very small devices (320px - 375px) */
@media (max-width: 375px) {
    .prescription-create-wrapper {
        padding: 0 0.5rem;
    }

    .page-title {
        font-size: 1.125rem;
    }

    .form-card-header {
        padding: 0.875rem;
    }

    .form-card-body {
        padding: 0.875rem;
    }

    .header-icon {
        width: 36px;
        height: 36px;
        font-size: 0.85rem;
    }

    .form-control-custom {
        padding: 0.5rem 0.75rem;
        font-size: 16px; /* Keep 16px to prevent zoom */
    }

    .btn-submit,
    .btn-cancel,
    .btn-action {
        font-size: 0.9rem;
        padding: 0.75rem 1rem;
    }

    .success-icon {
        width: 56px;
        height: 56px;
        font-size: 1.75rem;
    }
}

/* Landscape mode on mobile */
@media (max-height: 500px) and (orientation: landscape) {
    .page-header {
        padding: 0.5rem 0;
    }

    .page-title {
        font-size: 1.125rem;
    }

    .form-card {
        margin-bottom: 0.75rem;
    }

    .form-card-body {
        padding: 0.75rem;
    }

    .action-buttons {
        position: static;
        box-shadow: none;
        padding: 0.5rem 0;
    }
}

/* Touch device optimizations */
@media (hover: none) {
    .btn-back:active {
        background: #f8fafc;
        border-color: #667eea;
        color: #667eea;
    }

    .form-card:active {
        box-shadow: var(--card-shadow);
    }

    .btn-add:active {
        background: #667eea;
        border-color: #667eea;
        color: white;
    }

    .btn-remove:active:not(:disabled) {
        background: #ef4444;
        border-color: #ef4444;
        color: white;
    }

    .btn-submit:active:not(:disabled) {
        transform: none;
    }

    .btn-action:active {
        transform: none;
    }

    select.form-control-custom,
    input.form-control-custom {
        font-size: 16px; /* Prevents zoom on iOS */
    }
}

/* Print styles */
@media print {
    .page-header,
    .action-buttons,
    .btn-add,
    .btn-remove,
    .medicine-search-row button,
    .alert-custom,
    .toggle-wrapper {
        display: none !important;
    }

    .form-card {
        box-shadow: none;
        border: 1px solid #ddd;
        break-inside: avoid;
    }

    .prescription-create-wrapper {
        max-width: 100%;
    }
}

/* High DPI screens */
@media (-webkit-min-device-pixel-ratio: 2), (min-resolution: 192dpi) {
    .header-icon {
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }
}

/* Reduced motion for accessibility */
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}

/* Dark mode support (optional - if needed) */
@media (prefers-color-scheme: dark) {
    /* Uncomment if dark mode is needed
    .form-card {
        background: #1e293b;
        border-color: #334155;
    }

    .form-control-custom {
        background: #0f172a;
        border-color: #334155;
        color: #e2e8f0;
    }
    */
}
</style>
@endpush

@push('scripts')
    @vite(['resources/js/pages/prescriptions-create.js'])
@endpush
