@extends('layouts.dashboard')

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Prescriptions', 'url' => route('prescriptions.index')],
    ['label' => 'Edit Prescription'],
];
@endphp

<div>
    <div class="mb-4" data-aos="fade-down">
        <div class="d-flex align-items-center gap-3 mb-3">
            <a href="{{ route('prescriptions.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
            <h1 class="fw-bold text-dark mb-0">Edit Prescription #{{ $prescription->id }}</h1>
        </div>
        <p class="text-muted">Update prescription details</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10" data-aos="fade-up">
            <form method="POST" action="{{ route('prescriptions.update', $prescription->id) }}" id="prescription-form" class="d-flex flex-column gap-4">
                @csrf
                @method('PUT')

                <!-- Doctor Info -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 d-flex align-items-center justify-content-center bg-primary" style="width: 48px; height: 48px;">
                                <i class="fas fa-user-md text-white"></i>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $prescription->doctor->name ?? 'N/A' }}</div>
                                <div class="small text-muted">{{ auth()->user()->email }}</div>
                            </div>
                        </div>
                        <input type="hidden" name="doctor_id" value="{{ $prescription->doctor->id ?? '' }}">
                    </div>
                </div>

                <!-- Patient Info (Read-only) -->
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="card-title fw-semibold mb-0">Patient Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="small text-muted">Unique ID</label>
                                <p class="fw-medium mb-0">{{ $prescription->patient->unique_id ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted">Patient Name</label>
                                <p class="fw-medium mb-0">{{ $prescription->patient->patient_name ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted">Age</label>
                                <p class="fw-medium mb-0">{{ $prescription->patient->age ?? 'N/A' }}</p>
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted">Sex</label>
                                <p class="fw-medium mb-0">{{ ucfirst($prescription->patient->sex ?? 'N/A') }}</p>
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
                            @php
                                $problems = is_array($prescription->problem) ? $prescription->problem : json_decode($prescription->problem, true) ?? [];
                            @endphp
                            @if(count($problems) > 0)
                                @foreach($problems as $problem)
                                    <div class="input-group mb-2 problem-row">
                                        <input type="text" name="problem[]" class="form-control" value="{{ $problem }}" placeholder="e.g., Fever">
                                        <button type="button" class="btn btn-outline-danger" onclick="removeProblem(this)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                @endforeach
                            @else
                                <div class="input-group mb-2 problem-row">
                                    <input type="text" name="problem[]" class="form-control" placeholder="e.g., Fever">
                                    <button type="button" class="btn btn-outline-danger" onclick="removeProblem(this)" disabled>
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            @endif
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
                            @php
                                $tests = is_array($prescription->tests) ? $prescription->tests : json_decode($prescription->tests, true) ?? [];
                            @endphp
                            @if(count($tests) > 0)
                                @foreach($tests as $test)
                                    <div class="input-group mb-2 test-row">
                                        <input type="text" name="tests[]" class="form-control" value="{{ $test }}" placeholder="e.g., Blood Test">
                                        <button type="button" class="btn btn-outline-danger" onclick="removeTest(this)">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                @endforeach
                            @else
                                <div class="input-group mb-2 test-row">
                                    <input type="text" name="tests[]" class="form-control" placeholder="e.g., Blood Test">
                                    <button type="button" class="btn btn-outline-danger" onclick="removeTest(this)" disabled>
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            @endif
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
                        <div id="medicines-container">
                            @php
                                $medicines = is_array($prescription->medicines) ? $prescription->medicines : json_decode($prescription->medicines, true) ?? [];
                            @endphp
                            @foreach($medicines as $index => $med)
                                @php
                                    $timing = $med['timing'] ?? 'after';
                                    $duration = $med['duration'] ?? '';
                                    $durationParts = explode(' ', $duration);
                                    $durationNum = $durationParts[0] ?? '7';
                                    $durationUnit = $durationParts[1] ?? 'Days';
                                    $dosage = $med['dosage'] ?? '';
                                    $dosageParts = explode('+', $dosage);
                                    $dose1 = $dosageParts[0] ?? '1';
                                    $dose2 = $dosageParts[1] ?? '0';
                                    $dose3 = $dosageParts[2] ?? '1';
                                @endphp
                                <div class="card p-3 border-0 shadow-sm mb-3 bg-white medicine-search-row">
                                    <div class="row g-2 align-items-center">
                                        <div class="col-md-2">
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0"><i class="fas fa-pills text-primary"></i></span>
                                                <input type="text" class="form-control border-start-0 medicine-search-input" value="{{ $med['name'] ?? '' }}" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="d-flex align-items-center border rounded px-2 bg-white" style="height: 38px;">
                                                <select class="form-select form-select-sm border-0 bg-transparent text-center px-1 fw-bold medicine-dose-1">
                                                    <option value="0" {{ $dose1 == '0' ? 'selected' : '' }}>0</option>
                                                    <option value="0.5" {{ $dose1 == '0.5' ? 'selected' : '' }}>1/2</option>
                                                    <option value="1" {{ $dose1 == '1' ? 'selected' : '' }}>1</option>
                                                </select>
                                                <span class="text-muted">+</span>
                                                <select class="form-select form-select-sm border-0 bg-transparent text-center px-1 fw-bold medicine-dose-2">
                                                    <option value="0" {{ $dose2 == '0' ? 'selected' : '' }}>0</option>
                                                    <option value="0.5" {{ $dose2 == '0.5' ? 'selected' : '' }}>1/2</option>
                                                    <option value="1" {{ $dose2 == '1' ? 'selected' : '' }}>1</option>
                                                </select>
                                                <span class="text-muted">+</span>
                                                <select class="form-select form-select-sm border-0 bg-transparent text-center px-1 fw-bold medicine-dose-3">
                                                    <option value="0" {{ $dose3 == '0' ? 'selected' : '' }}>0</option>
                                                    <option value="0.5" {{ $dose3 == '0.5' ? 'selected' : '' }}>1/2</option>
                                                    <option value="1" {{ $dose3 == '1' ? 'selected' : '' }}>1</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <select class="form-select form-select-sm medicine-timing">
                                                <option value="after" {{ $timing === 'after' ? 'selected' : '' }}>After Meal</option>
                                                <option value="before" {{ $timing === 'before' ? 'selected' : '' }}>Before Meal</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-text bg-white small text-muted">For</span>
                                                <input type="number" class="form-control medicine-duration-num" value="{{ $durationNum }}">
                                                <select class="form-select bg-light fw-bold medicine-duration-unit" style="max-width: 90px;">
                                                    <option value="Days" {{ $durationUnit === 'Days' ? 'selected' : '' }}>Days</option>
                                                    <option value="Weeks" {{ $durationUnit === 'Weeks' ? 'selected' : '' }}>Weeks</option>
                                                    <option value="Months" {{ $durationUnit === 'Months' ? 'selected' : '' }}>Months</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-1">
                                            <button type="button" class="btn btn-outline-danger w-100" onclick="removeMedicineRow(this)">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <input type="hidden" class="medicine-id" name="medicines[{{ $index }}][id]" value="{{ $med['id'] ?? '' }}">
                                    <input type="hidden" class="medicine-name" name="medicines[{{ $index }}][name]" value="{{ $med['name'] ?? '' }}">
                                    <input type="hidden" class="medicine-strength" name="medicines[{{ $index }}][strength]" value="{{ $med['strength'] ?? '' }}">
                                    <input type="hidden" class="medicine-generic" name="medicines[{{ $index }}][generic_name]" value="{{ $med['generic_name'] ?? '' }}">
                                    <input type="hidden" class="medicine-dose-hidden" name="medicines[{{ $index }}][dosage]" value="{{ $dosage }}">
                                    <input type="hidden" class="medicine-timing-hidden" name="medicines[{{ $index }}][timing]" value="{{ $timing }}">
                                    <input type="hidden" class="medicine-duration-hidden" name="medicines[{{ $index }}][duration]" value="{{ $duration }}">
                                </div>
                            @endforeach
                        </div>

                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addMedicineSearch()">
                            <i class="fas fa-plus me-1"></i> Add Medicine
                        </button>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-flex gap-3">
                    <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Update Prescription
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.hover-bg-light:hover { background-color: #f8f9fa; }
.cursor-pointer { cursor-pointer: pointer; }
</style>
@endpush

@push('scripts')
<script>
let medicineIndex = {{ count($medicines) }};

function addProblem() {
    const container = document.getElementById('problems-container');
    const div = document.createElement('div');
    div.className = 'input-group mb-2 problem-row';
    div.innerHTML = '<input type="text" name="problem[]" class="form-control" placeholder="e.g., Fever">' +
        '<button type="button" class="btn btn-outline-danger" onclick="removeProblem(this)">' +
        '<i class="fas fa-times"></i></button>';
    container.appendChild(div);
}

function removeProblem(button) {
    button.closest('.problem-row').remove();
}

function addTest() {
    const container = document.getElementById('tests-container');
    const div = document.createElement('div');
    div.className = 'input-group mb-2 test-row';
    div.innerHTML = '<input type="text" name="tests[]" class="form-control" placeholder="e.g., Blood Test">' +
        '<button type="button" class="btn btn-outline-danger" onclick="removeTest(this)">' +
        '<i class="fas fa-times"></i></button>';
    container.appendChild(div);
}

function removeTest(button) {
    button.closest('.test-row').remove();
}

function addMedicineSearch() {
    const container = document.getElementById('medicines-container');
    const div = document.createElement('div');
    div.className = 'card p-3 border-0 shadow-sm mb-3 bg-white medicine-search-row';
    div.innerHTML = '<div class="row g-2 align-items-center">' +
        '<div class="col-md-2">' +
        '    <input type="text" class="form-control" placeholder="Medicine name">' +
        '</div>' +
        '<div class="col-md-2">' +
        '    <div class="d-flex align-items-center border rounded px-2 bg-white" style="height: 38px;">' +
        '        <select class="form-select form-select-sm border-0 bg-transparent text-center px-1 fw-bold medicine-dose-1"><option value="0">0</option><option value="0.5">1/2</option><option value="1" selected>1</option></select>' +
        '        <span class="text-muted">+</span>' +
        '        <select class="form-select form-select-sm border-0 bg-transparent text-center px-1 fw-bold medicine-dose-2"><option value="0" selected>0</option><option value="0.5">1/2</option><option value="1">1</option></select>' +
        '        <span class="text-muted">+</span>' +
        '        <select class="form-select form-select-sm border-0 bg-transparent text-center px-1 fw-bold medicine-dose-3"><option value="0">0</option><option value="0.5">1/2</option><option value="1" selected>1</option></select>' +
        '    </div>' +
        '</div>' +
        '<div class="col-md-2">' +
        '    <select class="form-select form-select-sm medicine-timing"><option value="after">After Meal</option><option value="before">Before Meal</option></select>' +
        '</div>' +
        '<div class="col-md-3">' +
        '    <div class="input-group">' +
        '        <span class="input-group-text bg-white small text-muted">For</span>' +
        '        <input type="number" class="form-control medicine-duration-num" placeholder="7">' +
        '        <select class="form-select bg-light fw-bold medicine-duration-unit" style="max-width: 90px;"><option value="Days" selected>Days</option><option value="Weeks">Weeks</option><option value="Months">Months</option></select>' +
        '    </div>' +
        '</div>' +
        '<div class="col-md-1">' +
        '    <button type="button" class="btn btn-outline-danger w-100" onclick="removeMedicineRow(this)"><i class="fas fa-times"></i></button>' +
        '</div>' +
        '</div>' +
        '<input type="hidden" class="medicine-id" name="medicines[' + medicineIndex + '][id]" value="">' +
        '<input type="hidden" class="medicine-name" name="medicines[' + medicineIndex + '][name]" value="">' +
        '<input type="hidden" class="medicine-strength" name="medicines[' + medicineIndex + '][strength]" value="">' +
        '<input type="hidden" class="medicine-generic" name="medicines[' + medicineIndex + '][generic_name]" value="">' +
        '<input type="hidden" class="medicine-dose-hidden" name="medicines[' + medicineIndex + '][dosage]" value="">' +
        '<input type="hidden" class="medicine-timing-hidden" name="medicines[' + medicineIndex + '][timing]" value="">' +
        '<input type="hidden" class="medicine-duration-hidden" name="medicines[' + medicineIndex + '][duration]" value="">';
    container.appendChild(div);
    medicineIndex++;
}

function removeMedicineRow(button) {
    button.closest('.medicine-search-row').remove();
}

document.getElementById('prescription-form').addEventListener('submit', function() {
    document.querySelectorAll('.medicine-search-row').forEach(row => {
        const dose1 = row.querySelector('.medicine-dose-1')?.value || '1';
        const dose2 = row.querySelector('.medicine-dose-2')?.value || '0';
        const dose3 = row.querySelector('.medicine-dose-3')?.value || '1';
        const doseHidden = row.querySelector('.medicine-dose-hidden');
        if (doseHidden) doseHidden.value = dose1 + '+' + dose2 + '+' + dose3;

        const timingHidden = row.querySelector('.medicine-timing-hidden');
        if (timingHidden) timingHidden.value = row.querySelector('.medicine-timing')?.value || 'after';

        const durNum = row.querySelector('.medicine-duration-num')?.value || '7';
        const durUnit = row.querySelector('.medicine-duration-unit')?.value || 'Days';
        const durHidden = row.querySelector('.medicine-duration-hidden');
        if (durHidden) durHidden.value = durNum + ' ' + durUnit;
    });
});
</script>
@endpush
