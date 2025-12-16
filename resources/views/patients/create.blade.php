@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        
        {{-- Header Area with Back Button --}}
        <div class="d-flex align-items-center mb-3">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm me-3 shadow-sm">
                <i class="bi bi-arrow-left me-1"></i> Back to Directory
            </a>
            <h4 class="mb-0 fw-bold text-dark">Patient Registration</h4>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-person-plus-fill fs-4 me-2"></i>
                    <span class="h6 mb-0 text-uppercase letter-spacing-1">New Patient Profile</span>
                </div>
            </div>
            
            <div class="card-body p-4">
                @if ($errors->has('error'))
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('patients.store') }}">
                    @csrf
                    
                    {{-- SECTION 1: Personal Demographics --}}
                    <h6 class="text-primary text-uppercase fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-person-badge me-2"></i>Personal Information
                    </h6>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">First Name</label>
                            <input type="text" name="first_name" class="form-control" placeholder="e.g. John" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Last Name</label>
                            <input type="text" name="last_name" class="form-control" placeholder="e.g. Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Date of Birth</label>
                            <input type="date" name="dob" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Gender</label>
                            <select name="gender" class="form-select" required>
                                <option value="" selected disabled>Select Gender...</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>

                    {{-- SECTION 2: Contact Details --}}
                    <h6 class="text-primary text-uppercase fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-geo-alt me-2"></i>Contact Details
                    </h6>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Phone Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-telephone"></i></span>
                                <input type="text" name="contact_number" class="form-control" placeholder="(000) 000-0000" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold text-secondary small">Residential Address</label>
                            <input type="text" name="address" class="form-control" placeholder="House No, Street, City, Zip" required>
                        </div>
                    </div>

                    {{-- SECTION 3: Emergency Contact --}}
                    <h6 class="text-primary text-uppercase fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-heart-pulse me-2"></i>Emergency Contact (Next of Kin)
                    </h6>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Contact Person Name</label>
                            <input type="text" name="next_of_kin_name" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-secondary small">Contact Person Number</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-telephone-fill"></i></span>
                                <input type="text" name="next_of_kin_contact" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('dashboard') }}" class="btn btn-light border">Cancel</a>
                        <button class="btn btn-primary px-4 fw-bold shadow-sm">
                            <i class="bi bi-check-circle me-1"></i> Register Patient
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection