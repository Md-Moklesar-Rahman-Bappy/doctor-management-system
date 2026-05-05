@extends('layouts.dashboard')

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Doctors', 'url' => route('doctors.index')],
];
@endphp

<div>
    <!-- Page Header -->
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center mb-4 gap-3" data-aos="fade-down">
        <div>
            <h3 class="fw-bold mb-1" style="font-family: var(--font-display);">Doctors</h3>
            <p class="text-muted mb-0">Manage doctor records</p>
        </div>
        <a href="{{ route('doctors.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
            <i class="fas fa-user-md"></i>
            Add Doctor
        </a>
    </div>

    <div class="card" data-aos="fade-up">
        <!-- Filter/Search Header -->
        <div class="card-header bg-white border-bottom">
            <form method="GET" action="{{ route('doctors.index') }}" class="d-flex align-items-center gap-2 flex-wrap position-relative">
                <div class="input-group" style="max-width: 400px;">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" id="doctor-search" name="search" value="{{ $search ?? '' }}"
                           class="form-control border-start-0" placeholder="Search by name, email, phone..." autocomplete="off">
                    <div id="doctor-dropdown" class="position-absolute start-0 top-100 mt-1 w-100 shadow-lg bg-white rounded-3 border d-none" style="z-index: 1050; max-height: 300px; overflow-y: auto;"></div>
                </div>
                <button type="submit" class="btn btn-secondary">
                    <i class="fas fa-search me-1"></i>Search
                </button>
                @if($search)
                    <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary">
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
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Degrees</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($doctors as $index => $doctor)
                    <tr>
                        <td class="text-muted">{{ $doctors->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="rounded-circle bg-primary-100 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                                    <span class="fw-semibold text-primary small text-uppercase">{{ substr($doctor->name, 0, 2) }}</span>
                                </div>
                                <div>
                                    <div class="fw-medium text-gray-800">{{ $doctor->name }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-muted">{{ $doctor->email }}</td>
                        <td class="text-muted">{{ $doctor->phone }}</td>
                        <td>
                            @if($doctor->degrees)
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach($doctor->degrees as $degree)
                                        <span class="badge bg-primary-subtle text-primary-emphasis">{{ $degree }}</span>
                                    @endforeach
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('doctors.show', $doctor->id) }}" class="btn btn-sm btn-outline-primary" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="confirmDelete('/doctors/{{ $doctor->id }}', '{{ $doctor->name }}')" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-5">
                            <x-empty-state
                                title="No doctors found"
                                description="Add your first doctor to get started"
                            >
                                <x-slot:action>
                                    <a href="{{ route('doctors.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                                        <i class="fas fa-user-md me-2"></i>
                                        Add Doctor
                                    </a>
                                </x-slot:action>
                            </x-empty-state>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($doctors->hasPages())
            <div class="card-footer bg-white border-top">
                {{ $doctors->links('components.pagination') }}
            </div>
        @endif
    </div>
</div>

@push('scripts')
    @vite(['resources/js/components/autocomplete.js'])
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('doctor-search');
        if (!searchInput) return;

        const dropdown = document.getElementById('doctor-dropdown');
        const autocompleteUrl = '{{ route("doctors.autocomplete") }}';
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
                                '<div class="px-3 py-2 hover-bg-light cursor-pointer border-bottom" onclick="selectDoctor(\'' + item.id + '\', \'' + item.name.replace(/'/g, "\\'") + '\')">' +
                                    '<div class="d-flex justify-content-between align-items-start">' +
                                        '<div>' +
                                            '<span class="fw-medium">' + item.name + '</span>' +
                                            (item.email ? '<br><small class="text-muted"><i class="fas fa-envelope me-1"></i>' + item.email + '</small>' : '') +
                                            (item.phone ? '<br><small class="text-muted"><i class="fas fa-phone me-1"></i>' + item.phone + '</small>' : '') +
                                        '</div>' +
                                    '</div>' +
                                '</div>'
                            ).join('');
                            dropdown.classList.remove('d-none');
                        } else if (dropdown) {
                            dropdown.innerHTML = '<div class="px-3 py-3 text-muted text-center">No doctors found</div>';
                            dropdown.classList.remove('d-none');
                        }
                    });
            }, 300);
        });

        window.selectDoctor = function(id, name) {
            window.location.href = '/doctors/' + id;
        };
    });
    </script>
@endpush
@endsection
