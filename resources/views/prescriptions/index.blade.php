@extends('layouts.dashboard')

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Prescriptions', 'url' => route('prescriptions.index')],
];
@endphp

<div>
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-3" data-aos="fade-down">
        <div>
            <h3 class="fw-bold mb-1" style="font-family: var(--font-display);">Prescriptions</h3>
            <p class="text-muted mb-0">Manage patient prescriptions</p>
        </div>
        <a href="{{ route('prescriptions.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <i class="fas fa-file-prescription me-2"></i>
            Create Prescription
        </a>
    </div>

    <div class="card" data-aos="fade-up">
        <div class="card-header bg-white border-bottom">
            <form method="GET" action="{{ route('prescriptions.index') }}" class="d-flex align-items-center gap-2 flex-wrap position-relative">
                <div class="input-group" style="max-width: 400px;">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" id="prescription-search" name="search" value="{{ $search ?? '' }}"
                           class="form-control border-start-0" placeholder="Search prescriptions..." autocomplete="off">
                    <div id="prescription-dropdown" class="position-absolute start-0 top-100 mt-1 w-100 shadow-lg bg-white rounded-3 border d-none" style="z-index: 1050; max-height: 300px; overflow-y: auto;"></div>
                </div>
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-search me-2"></i>Search
                </button>
                @if($search)
                    <a href="{{ route('prescriptions.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i>Clear
                    </a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Medicines</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prescriptions as $index => $prescription)
                    <tr>
                        <td class="text-muted">{{ $prescriptions->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-emerald-100 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                    <span class="fw-semibold text-emerald small text-uppercase">{{ substr($prescription->patient->patient_name ?? 'NA', 0, 2) }}</span>
                                </div>
                                <div>
                                    <a href="{{ route('patients.show', $prescription->patient->id) }}" class="fw-medium text-gray-800 text-decoration-none">
                                        {{ $prescription->patient->patient_name ?? 'N/A' }}
                                    </a>
                                </div>
                            </div>
                        </td>
                        <td class="text-muted">{{ $prescription->doctor->name ?? 'N/A' }}</td>
                        <td class="text-muted">{{ $prescription->prescription_date ?? $prescription->created_at->format('Y-m-d') }}</td>
                        <td>
                            <span class="badge bg-cyan-100 text-cyan-dark">{{ count($prescription->medicines ?? []) }} items</span>
                        </td>
                        <td>
                            <div class="d-flex gap-2 justify-content-end">
                                <a href="{{ route('prescriptions.show', $prescription->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('prescriptions.edit', $prescription->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('prescriptions.print-view', $prescription->id) }}" class="btn btn-sm btn-outline-info" title="Print" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                                <a href="{{ route('prescriptions.download', $prescription->id) }}" class="btn btn-sm btn-outline-success" title="Download PDF">
                                    <i class="fas fa-download"></i>
                                </a>
                                <form method="POST" action="{{ route('prescriptions.destroy', $prescription->id) }}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-5">
                            <x-empty-state
                                title="No prescriptions found"
                                description="Create your first prescription to get started"
                            >
                                <x-slot:action>
                                    <a href="{{ route('prescriptions.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                                        <i class="fas fa-file-prescription me-2"></i>
                                        Create Prescription
                                    </a>
                                </x-slot:action>
                            </x-empty-state>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($prescriptions->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $prescriptions->links('components.pagination') }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('prescription-search');
    if (!searchInput) return;

    const dropdown = document.getElementById('prescription-dropdown');
    const autocompleteUrl = '{{ route("patients.autocomplete") }}';
    let debounceTimer;

    searchInput.addEventListener('input', function() {
        clearTimeout(debounceTimer);
        const term = this.value.trim();

        if (term.length < 2) {
            dropdown.classList.add('d-none');
            return;
        }

        debounceTimer = setTimeout(() => {
            fetch(autocompleteUrl + '?term=' + encodeURIComponent(term))
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.data.length > 0 && dropdown) {
                        dropdown.innerHTML = data.data.map(item =>
                            '<div class="px-3 py-2 hover-bg-light cursor-pointer border-bottom" onclick="selectPrescriptionPatient(\'' + item.unique_id + '\', \'' + item.patient_name + '\')">' +
                                '<div>' +
                                    '<span class="fw-medium">' + item.unique_id + '</span> - ' + item.patient_name +
                                    (item.age ? '<br><small class="text-muted">Age: ' + item.age + ', ' + item.sex + '</small>' : '') +
                                '</div>' +
                            '</div>'
                        ).join('');
                        dropdown.classList.remove('d-none');
                    } else if (dropdown) {
                        dropdown.innerHTML = '<div class="px-3 py-3 text-muted text-center">No patients found</div>';
                        dropdown.classList.remove('d-none');
                    }
                });
        }, 300);
    });

    window.selectPrescriptionPatient = function(uniqueId, name) {
        searchInput.value = uniqueId;
        dropdown.classList.add('d-none');
    };

    document.addEventListener('click', function(e) {
        if (dropdown && !dropdown.contains(e.target) && e.target !== searchInput) {
            dropdown.classList.add('d-none');
        }
    });
});
</script>
@endpush
@endsection
