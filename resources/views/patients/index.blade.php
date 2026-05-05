@extends('layouts.dashboard')

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Patients', 'url' => route('patients.index')],
];
@endphp

<div>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-3" data-aos="fade-down">
        <div>
            <h3 class="fw-bold mb-1" style="font-family: var(--font-display);">Patients</h3>
            <p class="text-muted mb-0">Manage patient records</p>
        </div>
        <a href="{{ route('patients.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <i class="fas fa-user-plus"></i>
            Add Patient
        </a>
    </div>

    <div class="card" data-aos="fade-up">
        <!-- Filter/Search Header -->
        <div class="card-header bg-white border-bottom">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 position-relative">
                <form method="GET" action="{{ route('patients.index') }}" class="d-flex align-items-center gap-2 flex-1" style="max-width: 400px;">
                    <div class="input-group flex-1 position-relative">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" id="patient-search-index" name="search" value="{{ $search ?? '' }}"
                               class="form-control border-start-0" placeholder="Search by Unique ID or Name..." autocomplete="off">
                        <div id="patient-dropdown-index" class="position-absolute start-0 top-100 mt-1 w-100 shadow-lg bg-white rounded-3 border d-none" style="z-index: 1050; max-height: 300px; overflow-y: auto;"></div>
                    </div>
                    <button type="submit" class="btn btn-secondary">
                        <i class="fas fa-search me-1"></i>Search
                    </button>
                    @if($search)
                        <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Clear
                        </a>
                    @endif
                </form>

                <div class="d-flex gap-2">
                    <a href="{{ route('patients.template') }}" class="btn btn-outline-secondary btn-sm" title="Download Template">
                        <i class="fas fa-download me-1"></i>Template
                    </a>
                    <button onclick="document.getElementById('exportModal').classList.remove('d-none')" class="btn btn-outline-secondary btn-sm" title="Export CSV">
                        <i class="fas fa-file-export me-1"></i>Export
                    </button>
                    <button onclick="document.getElementById('importModal').classList.remove('d-none')" class="btn btn-outline-secondary btn-sm" title="Import CSV">
                        <i class="fas fa-file-import me-1"></i>Import
                    </button>
                </div>
            </div>
        </div>

    <div class="card" data-aos="fade-up">
        <!-- Filter/Search Header -->
        <div class="card-header bg-white border-bottom">
            <form method="GET" action="{{ route('patients.index') }}" class="d-flex align-items-center gap-2 flex-wrap position-relative">
                <div class="input-group" style="max-width: 400px;">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" id="patient-search-index" name="search" value="{{ $search ?? '' }}"
                           class="form-control border-start-0" placeholder="Search by Unique ID or Name..." autocomplete="off">
                    <div id="patient-dropdown-index" class="position-absolute start-0 top-100 mt-1 w-100 shadow-lg bg-white rounded-3 border d-none" style="z-index: 1050; max-height: 300px; overflow-y: auto;"></div>
                </div>
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-search me-1"></i>Search
                </button>
                @if($search)
                    <a href="{{ route('patients.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-1"></i>Clear
                    </a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>SL</th>
                        <th>Unique ID</th>
                        <th>Name</th>
                        <th>Age</th>
                        <th>Sex</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($patients as $index => $patient)
                    <tr>
                        <td class="text-muted">{{ $patients->firstItem() + $index }}</td>
                        <td><span class="fw-medium text-primary">{{ $patient->unique_id }}</span></td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-emerald-100 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                    <span class="fw-semibold text-emerald small text-uppercase">{{ substr($patient->patient_name, 0, 2) }}</span>
                                </div>
                                <div>
                                    <div class="fw-medium text-gray-800">{{ $patient->patient_name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-muted">{{ $patient->age }}</td>
                        <td class="text-muted">{{ ucfirst($patient->sex) }}</td>
                        <td class="text-muted">{{ $patient->date }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('patients.show', $patient->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('prescriptions.create') }}?patient_id={{ $patient->id }}" class="btn btn-sm btn-outline-success" title="Create Prescription">
                                    <i class="fas fa-file-prescription"></i>
                                </a>
                                <button onclick="confirmDelete('{{ route('patients.destroy', $patient->id) }}', '{{ $patient->patient_name }}')" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-5">
                            <x-empty-state
                                title="No patients found"
                                description="Add your first patient or import from Excel to get started"
                            >
                                <x-slot:action>
                                    <div class="d-flex gap-2 justify-content-center flex-wrap">
                                        <a href="{{ route('patients.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                                            <i class="fas fa-user-plus me-1"></i> Add Patient
                                        </a>
                                        <button onclick="document.getElementById('importModal').classList.remove('d-none')" class="btn btn-outline-secondary d-flex align-items-center gap-2">
                                            <i class="fas fa-file-import me-1"></i> Import
                                        </button>
                                    </div>
                                </x-slot:action>
                            </x-empty-state>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($patients->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $patients->links('components.pagination') }}
            </div>
        @endif
    </div>

    <!-- Import Modal -->
    <div id="importModal" class="d-none">
        <div class="modal-backdrop fade show"></div>
        <div class="modal fade show d-block" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Import Patients</h5>
                        <button onclick="document.getElementById('importModal').classList.add('d-none')" class="btn-close"></button>
                    </div>
                    <form action="{{ route('patients.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-3 p-4">
                        @csrf
                        <div>
                            <label class="form-label fw-medium">Select File (CSV or XLSX)</label>
                            <input type="file" name="file" accept=".csv,.xlsx,.xls" class="form-control" required>
                            <div class="form-text">Format: patient_name, age, sex, date</div>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" onclick="document.getElementById('importModal').classList.add('d-none')" class="btn btn-secondary">Cancel</button>
                            <button type="submit" class="btn btn-primary">Import</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Export Modal -->
    <div id="exportModal" class="d-none">
        <div class="modal-backdrop fade show"></div>
        <div class="modal fade show d-block" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Export Patients</h5>
                        <button onclick="document.getElementById('exportModal').classList.add('d-none')" class="btn-close"></button>
                    </div>
                    <form action="{{ route('patients.export') }}" method="GET" class="d-flex flex-column gap-3 p-4">
                        <div>
                            <p class="small text-muted mb-2">Current filters will be applied:</p>
                            <p class="small">Search: <span class="fw-medium">{{ $search ?? 'None' }}</span></p>
                            <p class="small">Total: <span class="fw-medium">{{ $patients->total() }} patients</span></p>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" onclick="document.getElementById('exportModal').classList.add('d-none')" class="btn btn-secondary">Cancel</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-download me-1"></i>Download CSV
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('patient-search-index');
    if (!searchInput) return;

    const dropdown = document.getElementById('patient-dropdown-index');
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
                            '<div class="px-3 py-2 hover-bg-light cursor-pointer border-bottom" onclick="selectPatientIndex(\'' + item.unique_id + '\', \'' + item.patient_name + '\')">' +
                                '<div class="d-flex justify-content-between align-items-start">' +
                                    '<div>' +
                                        '<span class="fw-medium">' + item.unique_id + '</span> - ' + item.patient_name +
                                        (item.age ? '<br><small class="text-muted">Age: ' + item.age + ', ' + item.sex + '</small>' : '') +
                                    '</div>' +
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

    window.selectPatientIndex = function(uniqueId, name) {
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
