@extends('layouts.dashboard')

@section('styles')
<style>
    @media print {
        /* Hide non-print elements */
        nav.navbar, aside.sidebar, .no-print, .breadcrumb, .alert, #toast-container,
        nav, .d-flex.justify-content-between.align-items-start.mb-4 {
            display: none !important;
        }
        /* Reset main content area */
        .main-content, .flex-grow-1, div[class*="main-content"] {
            margin: 0 !important;
            padding: 0 !important;
            max-width: 100% !important;
            width: 100% !important;
        }
        /* Make card print-friendly */
        .card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
            page-break-inside: avoid;
        }
        body {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
            margin: 0;
            padding: 0;
        }
    }
</style>
@endsection

@section('scripts')
<script>
    function printPrescription() {
        const printContent = document.getElementById('print-area').innerHTML;
        const originalContent = document.body.innerHTML;
        
        // Get the base styles
        const styles = `
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .card { border: 1px solid #dee2e6; margin-bottom: 15px; }
                .card-header { background: #f8f9fa; padding: 15px; border-bottom: 1px solid #dee2e6; }
                .card-body { padding: 15px; }
                .card-footer { background: #f8f9fa; padding: 15px; border-top: 1px solid #dee2e6; text-align: center; }
                .row { display: flex; flex-wrap: wrap; margin: -5px; }
                .col-md-3, .col-md-4, .col-md-6 { padding: 5px; }
                .col-md-3 { width: 25%; }
                .col-md-4 { width: 33.333%; }
                .col-md-6 { width: 50%; }
                .text-md-end { text-align: right; }
                .bg-light { background-color: #f8f9fa !important; }
                .rounded { border-radius: 5px; }
                .p-3 { padding: 15px; }
                .mb-4 { margin-bottom: 20px; }
                .mb-0 { margin-bottom: 0; }
                .mt-4 { margin-top: 20px; }
                .gap-2 { gap: 10px; }
                .d-flex { display: flex; }
                .align-items-center { align-items: center; }
                .justify-content-between { justify-content: space-between; }
                .fw-bold { font-weight: bold; }
                .fw-semibold { font-weight: 600; }
                .fw-medium { font-weight: 500; }
                .text-muted { color: #6c757d; }
                .text-primary { color: #007bff; }
                .small { font-size: 0.875em; }
                .badge { display: inline-block; padding: 5px 10px; border-radius: 3px; font-size: 0.75em; }
                .bg-secondary { background-color: #6c757d; color: white; }
                .bg-info { background-color: #17a2b8; color: white; }
                .bg-light { background-color: #f8f9fa; }
                .border-bottom { border-bottom: 1px solid #dee2e6; }
                .border-top { border-top: 1px solid #dee2e6; }
                .gap-3 { gap: 15px; }
                .d-flex.flex-column { flex-direction: column; }
                .d-flex.flex-wrap { flex-wrap: wrap; }
                .shadow-sm { box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
                .bg-white { background-color: white !important; }
                .text-uppercase { text-transform: uppercase; }
                .mb-1 { margin-bottom: 5px; }
                .mb-3 { margin-bottom: 15px; }
                .pb-2 { padding-bottom: 10px; }
                .p-3 { padding: 15px; }
                .g-2 { gap: 10px; }
                .g-3 { gap: 15px; }
                .bg-primary-subtle { background-color: #cfe2ff !important; }
                .text-primary-emphasis { color: #084298 !important; }
                .bg-info-subtle { background-color: #cff4fc !important; }
                .text-info-emphasis { color: #055160 !important; }
                .page-break { page-break-before: always; }
                @media print {
                    body { margin: 0; padding: 15px; }
                    .card { page-break-inside: avoid; }
                }
            </style>
        `;
        
        document.body.innerHTML = styles + '<div id="print-content">' + printContent + '</div>';
        window.print();
        document.body.innerHTML = originalContent;
        // Re-initialize any scripts if needed
        if (window.AOS) {
            AOS.init();
        }
    }
</script>
@endsection

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Prescriptions', 'url' => route('prescriptions.index')],
    ['label' => 'Prescription #' . ($prescription->id ?? '')],
];
@endphp

<!-- Printable Area -->
    <div id="print-area">
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Prescription #{{ $prescription->id }}</h2>
                <p class="text-muted mb-0">Created: {{ $prescription->created_at->format('F d, Y') }}</p>
            </div>
            <div class="d-flex gap-2 no-print">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print me-1"></i> Print
                </button>
                <a href="{{ route('prescriptions.download', $prescription->id) }}" class="btn btn-secondary">
                    <i class="fas fa-download me-1"></i> Download PDF
                </a>
                <a href="{{ route('prescriptions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </a>
            </div>
        </div>

        <div class="card shadow-sm">
            <!-- Header -->
                <div class="card-header bg-white border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="fw-bold text-primary mb-0">
                                <i class="fas fa-hospital me-2"></i>Medical Center
                            </h4>
                            <p class="small text-muted mb-0">123 Health Street, Medical District</p>
                            <p class="small text-muted">Phone: (555) 123-4567 | Email: info@medicalcenter.com</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <div class="d-inline-block p-3 bg-light rounded">
                                <div class="fw-semibold">{{ $prescription->doctor->name ?? 'N/A' }}</div>
                                <div class="small text-muted">
                                    @if($prescription->doctor->degrees)
                                        {{ implode(', ', $prescription->doctor->degrees ?? []) }}
                                    @endif
                                </div>
                                @if($prescription->doctor->license)
                                    <div class="small text-muted">License #: {{ $prescription->doctor->license }}</div>
                                @endif
                                @if($prescription->doctor->phone)
                                    <div class="small text-muted">Phone: {{ $prescription->doctor->phone }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            <div class="card-body">
                <!-- Patient Info -->
                <div class="row g-3 mb-4 p-3 bg-light rounded">
                    <div class="col-md-3">
                        <label class="small text-muted text-uppercase">Unique ID</label>
                        <p class="fw-medium mb-0">{{ $prescription->patient->unique_id ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-3">
                        <label class="small text-muted text-uppercase">Patient Name</label>
                        <p class="fw-medium mb-0">{{ $prescription->patient->patient_name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-3">
                        <label class="small text-muted text-uppercase">Age</label>
                        <p class="fw-medium mb-0">{{ $prescription->patient->age ?? 'N/A' }} years</p>
                    </div>
                    <div class="col-md-3">
                        <label class="small text-muted text-uppercase">Sex</label>
                        <p class="fw-medium mb-0">{{ ucfirst($prescription->patient->sex ?? 'N/A') }}</p>
                    </div>
                    <div class="col-md-3">
                        <label class="small text-muted text-uppercase">Date</label>
                        <p class="fw-medium mb-0">{{ $prescription->created_at->format('d M Y') }}</p>
                    </div>
                </div>

                <!-- Problems -->
                @if($prescription->problems)
                    <div class="mb-4">
                        <h5 class="fw-semibold mb-3 border-bottom pb-2">
                            <i class="fas fa-stethoscope text-primary me-2"></i>Diagnoses/Problems
                        </h5>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($prescription->problems ?? [] as $problem)
                                <span class="badge bg-primary-subtle text-primary-emphasis p-2">{{ $problem }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Medicines -->
                <div class="mb-4">
                    <h5 class="fw-semibold mb-3 border-bottom pb-2">
                        <i class="fas fa-pills text-primary me-2"></i>Prescribed Medicines
                    </h5>
                    <div class="d-flex flex-column gap-3">
                        @php
                            $meds = $prescription->medicines ?? [];
                        @endphp
                        @foreach($meds as $index => $med)
                            <div class="card p-3 border-0 shadow-sm bg-white">
                                <div class="row g-2 align-items-center">
                                    <!-- Medicine Name -->
                                    <div class="col-md-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="fas fa-pills text-primary"></i>
                                            <div>
                                                <div class="fw-medium">
                                                    {{ $med['name'] ?? 'N/A' }}
                                                    @if(isset($med['generic_name']) && $med['generic_name'])
                                                        ({{ $med['generic_name'] }})
                                                    @endif
                                                </div>
                                                @if(isset($med['strength']) && $med['strength'])
                                                    <div class="small text-muted">{{ $med['strength'] }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Dosage (1+0+1 Style) -->
                                    <div class="col-md-3">
                                        <span class="badge bg-secondary">
                                            {{ $med['dosage'] ?? 'N/A' }}
                                        </span>
                                    </div>

                                    <!-- Duration -->
                                    <div class="col-md-3">
                                        <span class="badge bg-info">
                                            {{ $med['duration'] ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Tests -->
                @if($prescription->tests)
                    <div class="mb-4">
                        <h5 class="fw-semibold mb-3 border-bottom pb-2">
                            <i class="fas fa-flask text-primary me-2"></i>Recommended Tests
                        </h5>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($prescription->tests ?? [] as $test)
                                <span class="badge bg-info-subtle text-info-emphasis p-2">{{ $test }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Footer -->
            <div class="card-footer bg-white border-top text-center">
                <p class="small text-muted mb-0">This is a computer-generated prescription. Please consult your doctor for any clarifications.</p>
                <p class="small text-muted mb-0">Generated on {{ now()->format('F d, Y h:i A') }}</p>
            </div>
        </div>
    </div>
@endsection
