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
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
                <div>
                    <h1 class="fw-bold text-dark mb-0">Prescription #{{ str_pad($prescription->id, 6, '0', STR_PAD_LEFT) }}</h1>
                    <p class="text-muted mb-0 small">Created: {{ $prescription->created_at->format('F d, Y \a\t g:i A') }}</p>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="{{ route('prescriptions.print-view', $prescription->id) }}" target="_blank" class="btn btn-outline-primary">
                <i class="fas fa-print me-1"></i> Print
            </a>
            <a href="{{ route('prescriptions.download', $prescription->id) }}" class="btn btn-primary">
                <i class="fas fa-download me-1"></i> Download PDF
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm" data-aos="fade-up">
        <div class="card-header bg-white border-0 pt-4 pb-0 px-4">
            <div class="row g-4">
                <div class="col-md-8">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary-subtle rounded-3 d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                            <i class="fas fa-user-md text-primary fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold text-primary mb-1">Dr. {{ $prescription->doctor->name ?? 'N/A' }}</h4>
                            @if($prescription->doctor->degrees && count($prescription->doctor->degrees) > 0)
                                <p class="text-muted mb-0 small">{{ implode(', ', $prescription->doctor->degrees) }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <div class="d-flex flex-column gap-1 text-muted small">
                        @if($prescription->doctor->license)
                            <span><i class="fas fa-certificate me-1"></i>License: {{ $prescription->doctor->license }}</span>
                        @endif
                        @if($prescription->doctor->phone)
                            <span><i class="fas fa-phone me-1"></i>{{ $prescription->doctor->phone }}</span>
                        @endif
                        @if($prescription->doctor->address)
                            <span><i class="fas fa-map-marker-alt me-1"></i>{{ $prescription->doctor->address }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="px-4 py-3 mt-3 mx-4 bg-light rounded-2 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-primary text-white rounded-2 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; font-family: 'Times New Roman', serif; font-weight: bold; font-size: 18px;">
                    Rx
                </div>
                <span class="fw-semibold">Medical Prescription</span>
            </div>
            <span class="text-muted small">{{ $prescription->created_at->format('d M Y') }}</span>
        </div>

        <div class="card-body px-4">
            <div class="row g-3 mb-4 p-3 bg-body-tertiary rounded-2">
                <div class="col-6 col-md-3">
                    <label class="small text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Patient Name</label>
                    <p class="fw-semibold mb-0">{{ $prescription->patient->patient_name ?? 'N/A' }}</p>
                </div>
                <div class="col-6 col-md-2">
                    <label class="small text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Age</label>
                    <p class="fw-semibold mb-0">{{ $prescription->patient->age ?? 'N/A' }} years</p>
                </div>
                <div class="col-6 col-md-2">
                    <label class="small text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Sex</label>
                    <p class="fw-semibold mb-0">{{ ucfirst($prescription->patient->sex ?? 'N/A') }}</p>
                </div>
                @if($prescription->patient->unique_id)
                    <div class="col-6 col-md-3">
                        <label class="small text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">Patient ID</label>
                        <p class="fw-semibold mb-0 text-primary">{{ $prescription->patient->unique_id }}</p>
                    </div>
                @endif
            </div>

            @php
                $problems = is_array($prescription->problem) ? $prescription->problem : json_decode($prescription->problem, true) ?? [];
            @endphp
            @if(count($problems) > 0)
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <div class="bg-warning-subtle rounded-1 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                            <span class="text-warning-emphasis fw-bold small">D</span>
                        </div>
                        <h5 class="fw-semibold mb-0 small text-uppercase" style="letter-spacing: 0.5px;">Diagnosis / Problems</h5>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($problems as $problem)
                            <span class="badge bg-warning-subtle text-warning-emphasis fw-medium px-3 py-2">{{ $problem }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @php
                $medicines = is_array($prescription->medicines) ? $prescription->medicines : json_decode($prescription->medicines, true) ?? [];
            @endphp
            @if(count($medicines) > 0)
                <div class="mb-4">
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <div class="bg-primary-subtle rounded-1 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                            <span class="text-primary-emphasis fw-bold small">M</span>
                        </div>
                        <h5 class="fw-semibold mb-0 small text-uppercase" style="letter-spacing: 0.5px;">Prescribed Medications</h5>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="small text-muted text-uppercase fw-semibold" style="width: 30%;">Medicine</th>
                                    <th class="small text-muted text-uppercase fw-semibold" style="width: 12%;">Dosage</th>
                                    <th class="small text-muted text-uppercase fw-semibold" style="width: 18%;">Timing</th>
                                    <th class="small text-muted text-uppercase fw-semibold" style="width: 20%;">Duration</th>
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
                                            <div class="fw-semibold">{{ $medicine['name'] ?? 'N/A' }}</div>
                                            @if(!empty($medicine['generic_name']))
                                                <div class="small text-muted fst-italic">{{ $medicine['generic_name'] }}</div>
                                            @endif
                                            @if(!empty($medicine['strength']))
                                                <div class="small text-muted">{{ $medicine['strength'] }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-dark fw-bold font-monospace">{{ $medicine['dosage'] ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning-subtle text-warning-emphasis fw-medium">
                                                <i class="fas {{ $timing === 'before' ? 'fa-clock' : 'fa-utensils' }} me-1"></i>{{ $timingLabel }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($duration)
                                                <span class="badge bg-success-subtle text-success-emphasis fw-medium">
                                                    <i class="fas fa-calendar-alt me-1"></i>{{ $duration }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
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
                    <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                        <div class="bg-info-subtle rounded-1 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">
                            <span class="text-info-emphasis fw-bold small">T</span>
                        </div>
                        <h5 class="fw-semibold mb-0 small text-uppercase" style="letter-spacing: 0.5px;">Recommended Tests</h5>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($tests as $test)
                            <span class="badge bg-info-subtle text-info-emphasis fw-medium px-3 py-2">{{ $test }}</span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="card-footer bg-white border-top px-4 py-4">
            <div class="d-flex justify-content-end">
                <div class="text-center">
                    <div class="border-top border-dark border-2 pt-3" style="min-width: 200px;">
                        <div class="fw-semibold">Dr. {{ $prescription->doctor->name ?? 'N/A' }}</div>
                        @if($prescription->doctor->degrees && count($prescription->doctor->degrees) > 0)
                            <div class="small text-muted">{{ implode(', ', $prescription->doctor->degrees) }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-3">
        <p class="text-muted small mb-0">This is a computer-generated prescription. Please consult your doctor for any clarifications.</p>
    </div>
</div>
@endsection
