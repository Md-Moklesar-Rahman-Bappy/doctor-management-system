@extends('layouts.dashboard')

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Doctors', 'url' => route('doctors.index')],
    ['label' => $doctor->name ?? 'Doctor Details'],
];
@endphp

<div>
    <div class="mb-4" data-aos="fade-down">
        <div class="d-flex align-items-center gap-3 mb-3">
            <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
            <h3 class="fw-bold text-dark mb-0">{{ $doctor->name }}</h3>
        </div>
        <p class="text-muted">Doctor details and profile</p>
    </div>

    <div class="row g-4">
        <div class="col-lg-4" data-aos="fade-right">
            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                            <i class="fas fa-user-md text-white"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">{{ $doctor->name }}</h5>
                            <p class="text-muted small mb-0">{{ $doctor->email }}</p>
                        </div>
                    </div>
                    @if($doctor->degrees)
                        <div class="d-flex flex-wrap justify-content-center gap-1 mb-3">
                            @foreach($doctor->degrees as $degree)
                                <span class="badge bg-info-subtle text-info-emphasis">{{ $degree }}</span>
                            @endforeach
                        </div>
                    @endif
                    <div class="border-top pt-3">
                         <div class="row g-2 text-start small">
                             <div class="col-6">
                                 <span class="text-muted">License</span>
                             </div>
                             <div class="col-6 text-end">
                                 <span class="fw-medium">{{ $doctor->license ?? 'N/A' }}</span>
                             </div>
                             <div class="col-6">
                                 <span class="text-muted">Phone</span>
                             </div>
                             <div class="col-6 text-end">
                                 <span class="fw-medium">{{ $doctor->phone ?? 'N/A' }}</span>
                             </div>
                         </div>
                     </div>
                    <div class="d-flex gap-2 mt-3">
                         <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-sm btn-outline-secondary flex-1">
                             <i class="fas fa-edit me-1"></i> Edit
                         </a>
                     </div>
                 </div>
             </div>

             <!-- Patients Section -->
             <div class="card shadow-sm mt-4">
                 <div class="card-header bg-white">
                     <h5 class="card-title fw-semibold mb-0">
                         <i class="fas fa-users me-2"></i>Patients
                         <span class="badge bg-primary ms-2">{{ $patients->count() }}</span>
                     </h5>
                 </div>
                 <div class="card-body">
                     @if($patients->count() > 0)
                         <div class="d-flex flex-wrap gap-2">
                             @foreach($patients as $patient)
                                 <a href="{{ route('patients.show', $patient->id) }}" class="badge bg-info-subtle text-info-emphasis p-2 text-decoration-none">
                                     {{ $patient->patient_name }}
                                 </a>
                             @endforeach
                         </div>
                     @else
                         <p class="text-muted mb-0">No patients yet</p>
                     @endif
                 </div>
             </div>
         </div>

         <div class="col-lg-8" data-aos="fade-left">
             <div class="card shadow-sm">
                 <div class="card-header bg-white">
                     <h5 class="card-title fw-semibold mb-0">Recent Prescriptions</h5>
                 </div>
                 <div class="card-body p-0">
                     @if($prescriptions->count() > 0)
                         <div class="list-group list-group-flush">
                             @foreach($prescriptions as $prescription)
                                 <a href="{{ route('prescriptions.show', $prescription->id) }}" class="list-group-item list-group-item-action">
                                     <div class="d-flex justify-content-between align-items-start mb-2">
                                         <div>
                                             <div class="fw-medium">Prescription #{{ $prescription->id }}</div>
                                             <div class="small text-muted">
                                                 <i class="fas fa-user me-1"></i>{{ $prescription->patient->patient_name ?? 'N/A' }}
                                             </div>
                                         </div>
                                         <div class="text-end">
                                             <div class="small text-muted">{{ $prescription->created_at->format('M d, Y') }}</div>
                                             <span class="badge bg-primary-subtle text-primary-emphasis mt-1">
                                                 {{ count($prescription->medicines ?? []) }} medicines
                                             </span>
                                         </div>
                                     </div>
                                     @if($prescription->problems)
                                         <div class="d-flex flex-wrap gap-1 mt-2">
                                             @foreach(array_slice($prescription->problems, 0, 3) as $problem)
                                                 <span class="badge bg-warning-subtle text-warning-emphasis small">{{ $problem }}</span>
                                             @endforeach
                                             @if(count($prescription->problems) > 3)
                                                 <span class="badge bg-secondary-subtle text-secondary-emphasis small">+{{ count($prescription->problems) - 3 }}</span>
                                             @endif
                                         </div>
                                     @endif
                                 </a>
                             @endforeach
                         </div>
                     @else
                         <div class="text-center py-5">
                             <i class="fas fa-file-prescription text-muted mb-3" style="font-size: 2rem; opacity: 0.3;"></i>
                             <p class="text-muted mb-0">No prescriptions yet</p>
                         </div>
                     @endif
                 </div>
             </div>
         </div>
     </div>
 </div>
 @endsection
