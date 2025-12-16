@extends('layout')
@section('content')
<div class="card">
    <div class="card-header d-flex align-items-center">
        {{-- Back Button (Returns to Patient Profile) --}}
        <a href="{{ route('patients.show', $patient->id) }}" class="btn btn-light btn-sm me-2 text-primary border">
            <i class="bi bi-arrow-left"></i>
        </a>
        <span class="h6 mb-0">Edit Patient</span>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('patients.update', $patient->id) }}">
            @csrf @method('PUT')
            
            @if(Auth::user()->role === 'medical_staff')
            <h5>Demographics</h5>
            <div class="row">
                <div class="col-md-6 mb-3"><label>First Name</label><input type="text" name="first_name" value="{{ $patient->first_name }}" class="form-control"></div>
                <div class="col-md-6 mb-3"><label>Last Name</label><input type="text" name="last_name" value="{{ $patient->last_name }}" class="form-control"></div>
                <div class="col-md-6 mb-3"><label>Date of Birth</label><input type="date" name="dob" value="{{ $patient->dob }}" class="form-control"></div>
                <div class="col-md-6 mb-3">
                    <label>Gender</label>
                    <select name="gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="other">Other</option>
                    </select>
                </div>
            </div>
            @endif

            <h5 class="mt-3">Contact Information</h5>
            <div class="row">
                <div class="col-md-6 mb-3"><label>Contact Number</label><input type="text" name="contact_number" value="{{ $patient->contact_number }}" class="form-control"></div>
                <div class="col-md-6 mb-3"><label>Address</label><input type="text" name="address" value="{{ $patient->address }}" class="form-control"></div>
                <div class="col-md-6 mb-3"><label>Emergency Contact Person</label><input type="text" name="next_of_kin_name" value="{{ $patient->next_of_kin_name }}" class="form-control"></div>
                <div class="col-md-6 mb-3"><label>Emergency Contact Number</label><input type="text" name="next_of_kin_contact" value="{{ $patient->next_of_kin_contact }}" class="form-control"></div>
            </div>

            <button class="btn btn-primary mt-3">Save Changes</button>
        </form>
    </div>
</div>
@endsection