@extends('layout')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 75vh;">
    <div class="col-md-5 col-lg-4">
        
        <!-- System Branding -->
        <div class="text-center mb-4">
            <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 60px; height: 60px;">
                <i class="fa-solid fa-heart-pulse fs-3"></i>
            </div>
            <h4 class="fw-bold text-dark">General Hospital</h4>
            <p class="text-muted small">Secure Access Portal</p>
        </div>

        <!-- Login Card -->
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-body p-4">
                <form method="POST" action="{{ url('/login') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label text-secondary small fw-bold text-uppercase">Email Address</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" class="form-control bg-light border-start-0" placeholder="name@hospital.com" required autofocus>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-secondary small fw-bold text-uppercase">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password" class="form-control bg-light border-start-0" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 py-2 fw-bold shadow-sm transition-all">
                        Sign In
                    </button>
                </form>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-4 text-muted small">
            <i class="bi bi-shield-lock me-1"></i> Authorized Personnel Only <br>
            &copy; {{ date('Y') }} General Hospital - All Rights Reserved.
        </div>

    </div>
</div>
@endsection