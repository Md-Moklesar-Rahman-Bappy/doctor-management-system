@extends('layouts.dashboard')

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Prescriptions', 'url' => route('prescriptions.index')],
    ['label' => 'Prescription #' . ($prescription->id ?? '')],
];
@endphp

<div>
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-down">
        <div>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('prescriptions.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-2"></i>
                    Back
                </a>
                <div>
                    <h1 class="fw-bold mb-0" style="font-family: var(--font-display);">Prescription #{{ str_pad($prescription->id, 6, '0', STR_PAD_LEFT) }}</h1>
                    <p class="text-muted mb-0 small">Created: {{ $prescription->created_at->format('F d, Y \a\t g:i A') }}</p>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="{{ route('prescriptions.print-view', $prescription->id) }}" target="_blank" class="btn btn-outline-primary">
                <i class="fas fa-print me-2"></i>
                Print
            </a>
            <a href="{{ route('prescriptions.download', $prescription->id) }}" class="btn btn-primary">
                <i class="fas fa-download me-2"></i>
                Download PDF
            </a>
        </div>
    </div>

    <div class="card border-0" data-aos="fade-up">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-3 px-4">
            <div class="row g-4 align-items-center">
                <div class="col-md-8">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary-50 rounded-3 d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                            <i class="fas fa-user-md text-primary" style="font-size: 1.25rem;"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold text-gray-900 mb-1" style="font-family: var(--font-display);">Dr. {{ $prescription->doctor->name ?? 'N/A' }}</h4>
                            @if($prescription->doctor->degrees && count($prescription->doctor->degrees) > 0)
                                <p class="text-muted mb-0 small">{{ implode(', ', $prescription->doctor->degrees) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="d-flex flex-column gap-1 text-muted small">
                        @if($prescription->doctor->license)
                            <span><i class="fas fa-certificate me-2"></i>License: {{ $prescription->doctor->license }}</span>
                        @endif
                        @if($prescription->doctor->phone)
                            <span><i class="fas fa-phone me-2"></i>{{ $prescription->doctor->phone }}</span>
                        @endif
                        @if($prescription->doctor->address)
                            <span><i class="fas fa-map-marker-alt me-2"></i>{{ $prescription->doctor->address }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Prescription Banner -->
        <div class="mx-4 px-4 py-3 bg-gray-50 rounded-3 d-flex justify-content-between align-items-center border-bottom border-gray-200">
            <div class="d-flex align-items-center gap-3">
                <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-family: 'Times New Roman', serif; font-weight: bold; font-size: 20px;">
                    Rx
                </div>
                <span class="fw-semibold text-gray-800">Medical Prescription</span>
            </div>
            <span class="text-muted small">{{ $prescription->created_at->format('d M Y') }}</span>
        </div>

        <div class="card-body px-4">
            <!-- Patient Info -->
            <div class="row g-4 mb-4 p-4 bg-gray-50 rounded-3">
                <div class="col-6 col-md-3">
                    <label class="small text-gray-500 text-uppercase fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.8px;">Patient Name</label>
                    <p class="fw-semibold text-gray-800 mb-0">{{ $prescription->patient->patient_name ?? 'N/A' }}</p>
                </div>
                <div class="col-6 col-md-2">
                    <label class="small text-gray-500 text-uppercase fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.8px;">Age</label>
                    <p class="fw-semibold text-gray-800 mb-0">{{ $prescription->patient->age ?? 'N/A' }} years</p>
                </div>
                <div class="col-6 col-md-2">
                    <label class="small text-gray-500 text-uppercase fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.8px;">Sex</label>
                    <p class="fw-semibold text-gray-800 mb-0">{{ ucfirst($prescription->patient->sex ?? 'N/A') }}</p>
                </div>
                @if($prescription->patient->unique_id)
                    <div class="col-6 col-md-3">
                        <label class="small text-gray-500 text-uppercase fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.8px;">Patient ID</label>
                        <p class="fw-semibold text-primary mb-0">{{ $prescription->patient->unique_id }}</p>
                    </div>
                @endif
            </div>

            @php
                $problems = is_array($prescription->problem) ? $prescription->problem : json_decode($prescription->problem, true) ?? [];
            @endphp
            @if(count($problems) > 0)
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom border-gray-200">
                        <div class="bg-amber-100 rounded-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <span class="text-amber-dark fw-bold small">D</span>
                        </div>
                        <h5 class="fw-semibold text-gray-800 mb-0 small text-uppercase" style="letter-spacing: 0.8px;">Diagnosis / Problems</h5>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($problems as $problem)
                            <span class="badge bg-amber-100 text-amber-dark fw-medium px-3 py-2">{{ $problem }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @php
                $medicines = is_array($prescription->medicines) ? $prescription->medicines : json_decode($prescription->medicines, true) ?? [];
            @endphp
            @if(count($medicines) > 0)
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom border-gray-200">
                        <div class="bg-primary-100 rounded-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <span class="text-primary-dark fw-bold small">M</span>
                        </div>
                        <h5 class="fw-semibold text-gray-800 mb-0 small text-uppercase" style="letter-spacing: 0.8px;">Prescribed Medications</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-gray-500 text-uppercase fw-semibold" style="width: 30%; letter-spacing: 0.8px;">Medicine</th>
                                    <th class="small text-gray-500 text-uppercase fw-semibold" style="width: 12%; letter-spacing: 0.8px;">Dosage</th>
                                    <th class="small text-gray-500 text-uppercase fw-semibold" style="width: 18%; letter-spacing: 0.8px;">Timing</th>
                                    <th class="small text-gray-500 text-uppercase fw-semibold" style="width: 20%; letter-spacing: 0.8px;">Duration</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($medicines as $medicine)
                                    @php
                                        $timing = $medicine['timing'] ?? 'after';
                                        $timingLabel = $timing === 'before' ? 'Before Meal' : 'After Meal';
                                        $duration = $medicine['duration'] ?? '';
                                    @endphp
                                    <tr>
                                        <td>
                                            <div class="fw-semibold text-gray-800">{{ $medicine['name'] ?? 'N/A' }}</div>
                                            @if(!empty($medicine['generic_name']))
                                                <div class="small text-gray-500 fst-italic">{{ $medicine['generic_name'] }}</div>
                                            @endif
                                            @if(!empty($medicine['strength']))
                                                <div class="small text-gray-500">{{ $medicine['strength'] }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-primary text-white fw-bold font-monospace px-3 py-2">{{ $medicine['dosage'] ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-amber-100 text-amber-dark fw-medium px-3 py-2">
                                                <i class="fas {{ $timing === 'before' ? 'fa-clock' : 'fa-utensils' }} me-1"></i>{{ $timingLabel }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($duration)
                                                <span class="badge bg-emerald-100 text-emerald-dark fw-medium px-3 py-2">
                                                    <i class="fas fa-calendar-alt me-1"></i>{{ $duration }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

            @php
                $tests = is_array($prescription->tests) ? $prescription->tests : json_decode($prescription->tests, true) ?? [];
            @endphp
            @if(count($tests) > 0)
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-3 border-bottom border-gray-200">
                        <div class="bg-cyan-100 rounded-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                            <span class="text-cyan-dark fw-bold small">T</span>
                        </div>
                        <h5 class="fw-semibold text-gray-800 mb-0 small text-uppercase" style="letter-spacing: 0.8px;">Recommended Tests</h5>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($tests as $test)
                            <span class="badge bg-cyan-100 text-cyan-dark fw-medium px-3 py-2">{{ $test }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Signature -->
        <div class="card-footer bg-white border-top px-4 py-4">
            <div class="d-flex justify-content-end">
                <div class="text-center">
                    <div class="border-top border-gray-800 border-2 pt-3" style="min-width: 220px;">
                        <div class="fw-semibold text-gray-800" style="font-family: var(--font-display);">Dr. {{ $prescription->doctor->name ?? 'N/A' }}</div>
                        @if($prescription->doctor->degrees && count($prescription->doctor->degrees) > 0)
                            <div class="small text-gray-500 mt-1">{{ implode(', ', $prescription->doctor->degrees) }}</div>
                        @endif
                        @if($prescription->doctor->license)
                            <div class="small text-gray-400 mt-1">License: {{ $prescription->doctor->license }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-4">
        <p class="text-gray-400 small mb-0"><i class="fas fa-info-circle me-1"></i>This is a computer-generated prescription. Please consult your doctor for any clarifications.</p>
    </div>
</div>
@endsection
