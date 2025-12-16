@extends('layout')
@section('content')

{{-- Back Button Area --}}
<div class="mb-3">
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Back to Directory
    </a>
</div>

<div class="row">
    <!-- Sidebar: Demographics -->
    <div class="col-md-4">
        <div class="card mb-3 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center bg-light">
                <span class="fw-bold text-uppercase text-secondary">Patient Profile</span>
                @if(Auth::user()->role !== 'physician')
                <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-sm btn-outline-primary">
                    <i class="bi bi-pencil-square"></i> Edit
                </a>
                @endif
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px; font-size: 24px;">
                        {{ substr($patient->first_name, 0, 1) }}{{ substr($patient->last_name, 0, 1) }}
                    </div>
                    <h5 class="mt-2 mb-0">{{ $patient->last_name }}, {{ $patient->first_name }}</h5>
                    <small class="text-muted">{{ $patient->unique_patient_id }}</small>
                </div>
                
                <ul class="list-group list-group-flush small">
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <strong>Date of Birth (Age):</strong> 
                        <span>{{ $patient->dob }} ({{ \Carbon\Carbon::parse($patient->dob)->age }})</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between px-0">
                        <strong>Gender:</strong> 
                        <span>{{ ucfirst($patient->gender ?? '-') }}</span>
                    </li>
                    <li class="list-group-item px-0">
                        <strong>Contact:</strong> <br> {{ $patient->contact_number }}
                    </li>
                    <li class="list-group-item px-0">
                        <strong>Address:</strong> <br> {{ $patient->address }}
                    </li>
                    <li class="list-group-item px-0">
                        <strong>Emergency Contact Person:</strong> <br> 
                        {{ $patient->next_of_kin_name }} <br>
                        <span class="text-muted">{{ $patient->next_of_kin_contact }}</span>
                    </li>
                </ul>

                <div class="mt-3">
                    @if(Auth::user()->role === 'medical_staff' && $patient->status === 'active')
                        <form action="{{ route('patients.archive', $patient->id) }}" method="POST" onsubmit="return confirm('Archive this patient?');">
                            @csrf
                            <button class="btn btn-outline-danger btn-sm w-100 mb-2">
                                <i class="bi bi-archive"></i> Archive Patient
                            </button>
                        </form>
                    @endif
                    
                    @if(Auth::user()->role === 'medical_staff' || Auth::user()->role === 'admin')
                        <a href="{{ route('patients.print', $patient->id) }}" target="_blank" class="btn btn-secondary btn-sm w-100">
                            <i class="bi bi-printer"></i> Print Summary
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Medical Conditions -->
        <div class="card shadow-sm">
            <div class="card-header bg-light fw-bold text-secondary">Medical Conditions</div>
            <div class="card-body">
                @forelse($patient->medicalHistories as $history)
                    <div class="alert alert-warning p-2 mb-2">
                        <div class="fw-bold">{{ $history->condition_name }}</div>
                        <p class="mb-0 small text-dark">{{ $history->notes }}</p>
                        <div class="text-end text-muted" style="font-size: 0.75rem">
                            Recorded: {{ $history->created_at->format('Y-m-d') }}
                        </div>
                    </div>
                @empty
                    <p class="text-muted small text-center">No chronic conditions recorded.</p>
                @endforelse
                
                @if(Auth::user()->role === 'medical_staff' || Auth::user()->role === 'physician')
                <hr>
                <form action="{{ route('history.store', $patient->id) }}" method="POST">
                    @csrf
                    <h6 class="small fw-bold">Add Condition</h6>
                    <input type="text" name="condition_name" placeholder="Condition Name" class="form-control form-control-sm mb-2" required>
                    <textarea name="notes" placeholder="Notes (Optional)" class="form-control form-control-sm mb-2"></textarea>
                    <button class="btn btn-sm btn-primary w-100">Add Record</button>
                </form>
                @endif
            </div>
        </div>
    </div>

    <!-- Main: Visits -->
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Visit Record</h4>
            @if(Auth::user()->role === 'medical_staff')
                <button type="button" class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#addVisitModal">
                  <i class="bi bi-plus-circle"></i> New Visit
                </button>
            @endif
        </div>

        {{-- Sorted by Date AND Time (using standard ISO string sorting or Carbon instance comparison) --}}
        @forelse($patient->visits->sortByDesc('visit_date') as $visit)
            @php
                $isAttending = (Auth::user()->role === 'physician' && $visit->attending_physician_id === Auth::id());
            @endphp

            <div class="card mb-4 shadow-sm border-0 visit-card">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                    <div>
                        {{-- Display Format: Oct 15, 2023 2:30 PM --}}
                        <span class="badge bg-primary me-2">
                            {{ \Carbon\Carbon::parse($visit->visit_date)->format('M d, Y h:i A') }}
                        </span>
                        <span class="fw-bold text-dark">{{ $visit->physician->name }}</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="text-muted small fst-italic me-3">Reason: {{ $visit->reason_for_visit }}</span>
                        
                        {{-- Delete Button for Medical Staff --}}
                        @if(Auth::user()->role === 'medical_staff')
                        <form action="{{ route('visits.destroy', $visit->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this visit record? This cannot be undone.');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger border-0" title="Delete Record">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                <div class="card-body bg-light bg-opacity-25">
                    <form action="{{ route('visits.update', $visit->id) }}" method="POST" class="visit-form">
                        @csrf @method('PUT')
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Diagnosis</label>
                                <textarea name="diagnosis" rows="2" 
                                    class="form-control {{ !$isAttending ? 'bg-secondary bg-opacity-10 text-secondary' : 'editable-field' }}"
                                    {{ !$isAttending ? 'readonly' : '' }}>{{ $visit->diagnosis }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Treatment Plan</label>
                                <textarea name="treatment_plan" rows="2" 
                                    class="form-control {{ !$isAttending ? 'bg-secondary bg-opacity-10 text-secondary' : 'editable-field' }}"
                                    {{ !$isAttending ? 'readonly' : '' }}>{{ $visit->treatment_plan }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Prescription</label>
                                <textarea name="prescription" rows="2" 
                                    class="form-control {{ !$isAttending ? 'bg-secondary bg-opacity-10 text-secondary' : 'editable-field' }}"
                                    {{ !$isAttending ? 'readonly' : '' }}>{{ $visit->prescription }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">Follow Up Instructions</label>
                                <textarea name="follow_up_instructions" rows="2" 
                                    class="form-control {{ !$isAttending ? 'bg-secondary bg-opacity-10 text-secondary' : 'editable-field' }}"
                                    {{ !$isAttending ? 'readonly' : '' }}>{{ $visit->follow_up_instructions }}</textarea>
                            </div>
                        </div>
                        
                        @if($isAttending)
                            <div class="mt-3 text-end save-btn-container d-none">
                                <button class="btn btn-primary">
                                    <i class="bi bi-save"></i> Save Medical Record
                                </button>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        @empty
            <div class="alert alert-info text-center">
                No visit records found for this patient.
            </div>
        @endforelse
    </div>
</div>

<!-- Modal for New Visit -->
<div class="modal fade" id="addVisitModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" action="{{ route('visits.store', $patient->id) }}" method="POST">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Schedule New Visit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
            <label class="form-label">Date & Time of Visit</label>
            {{-- CHANGED: Input type datetime-local to support time sorting --}}
            <input type="datetime-local" name="visit_date" class="form-control" required value="{{ date('Y-m-d\TH:i') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Attending Physician</label>
            <select name="attending_physician_id" class="form-select" required>
                <option value="">Select Doctor...</option>
                @foreach($physicians as $doc)
                    <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Reason for Visit</label>
            <textarea name="reason_for_visit" class="form-control" rows="3" required placeholder="e.g. High fever, annual checkup..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary">Create Visit Record</button>
      </div>
    </form>
  </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const editableFields = document.querySelectorAll('.editable-field');
        
        editableFields.forEach(field => {
            field.addEventListener('focus', function() {
                const form = this.closest('.visit-form');
                if (form) {
                    const btnContainer = form.querySelector('.save-btn-container');
                    if (btnContainer) {
                        btnContainer.classList.remove('d-none');
                    }
                }
            });
        });
    });
</script>

@endsection