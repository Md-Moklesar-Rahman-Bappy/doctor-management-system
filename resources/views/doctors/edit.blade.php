@extends('layouts.dashboard')

@section('content')
@php
$breadcrumbs = [
    ['label' => 'Doctors', 'url' => route('doctors.index')],
    ['label' => 'Edit Doctor'],
];
@endphp

<div>
    <div class="mb-4" data-aos="fade-down">
        <div class="d-flex align-items-center gap-3 mb-3">
            <a href="{{ route('doctors.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left me-1"></i> Back
            </a>
            <h3 class="fw-bold text-dark mb-0">Edit Doctor</h3>
        </div>
        <p class="text-muted">Update doctor details</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8" data-aos="fade-up">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('doctors.update', $doctor->id) }}" class="d-flex flex-column gap-3" novalidate>
                        @csrf
                        @method('PUT')

                        <x-input name="name" label="Full Name" icon="fas fa-user-md" :value="$doctor->name" />

                        @if(auth()->user()->role === 'superadmin')
                            <x-input name="license" label="License Number" icon="fas fa-id-card" :value="$doctor->license" />
                        @else
                            <div class="mb-3">
                                <label class="form-label fw-medium d-flex align-items-center gap-2">
                                    <i class="fas fa-id-card"></i> License Number
                                </label>
                                <div class="form-control bg-light">{{ $doctor->license }}</div>
                                <input type="hidden" name="license" value="{{ $doctor->license }}">
                            </div>
                        @endif

                        <div class="row g-3">
                            <div class="col-md-6">
                                @if(auth()->user()->role === 'superadmin')
                                    <x-input name="email" label="Email Address" icon="fas fa-envelope" type="email" :value="$doctor->email" />
                                @else
                                    <label class="form-label fw-medium d-flex align-items-center gap-2">
                                        <i class="fas fa-envelope"></i> Email Address
                                    </label>
                                    <div class="form-control bg-light">{{ $doctor->email }}</div>
                                    <input type="hidden" name="email" value="{{ $doctor->email }}">
                                @endif
                            </div>
                            <div class="col-md-6">
                                <x-input name="phone" label="Phone Number" icon="fas fa-phone" type="tel" :value="$doctor->phone" />
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-medium d-flex align-items-center gap-2">
                                <i class="fas fa-graduation-cap"></i> Degrees
                            </label>

                            <div id="degrees-container">
                                @if($doctor->degrees && count($doctor->degrees) > 0)
                                    @foreach($doctor->degrees as $index => $degree)
                                        <div class="input-group mb-2 degree-row">
                                            <input type="text" name="degrees[]" class="form-control"
                                                   value="{{ $degree }}" placeholder="e.g., MBBS">
                                            <button type="button" class="btn btn-outline-danger" onclick="removeDegree(this)" {{ $loop->first && $loop->count == 1 ? 'disabled' : '' }}>
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="input-group mb-2 degree-row">
                                        <input type="text" name="degrees[]" class="form-control"
                                               placeholder="e.g., MBBS">
                                        <button type="button" class="btn btn-outline-danger" onclick="removeDegree(this)" disabled>
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>

                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addDegree()">
                                <i class="fas fa-plus me-1"></i> Add Degree
                            </button>

                            <div class="form-text"><i class="fas fa-info-circle me-1"></i>Add all degrees one by one</div>
                            @error('degrees')
                                <div class="invalid-feedback d-block"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                            @error('degrees.*')
                                <div class="invalid-feedback d-block"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="address" class="form-label fw-medium d-flex align-items-center gap-2">
                                <i class="fas fa-map-marker-alt"></i> Address
                            </label>
                            <textarea id="address" name="address" class="form-control"
                                      rows="3" placeholder="Enter doctor's address">{{ old('address', $doctor->address) }}</textarea>
                            @error('address')
                                <div class="invalid-feedback d-block"><i class="fas fa-exclamation-circle me-1"></i>{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>
                        <h5 class="fw-bold">Change Password</h5>
                        <p class="text-muted small">Leave blank if you don't want to change the password</p>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <x-input name="password" label="New Password" icon="fas fa-lock" type="password" />
                            </div>
                            <div class="col-md-6">
                                <x-input name="password_confirmation" label="Confirm Password" icon="fas fa-lock" type="password" />
                            </div>
                        </div>

                        @push('scripts')
                            @vite(['resources/js/pages/doctors-edit.js'])
                        @endpush

                        <div class="d-flex gap-3 pt-3 border-top">
                            <a href="{{ route('doctors.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-1"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i> Update Doctor
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
