@extends('layout')
@section('content')
<div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            @if(Auth::user()->role === 'physician')
                <i class="bi bi-person-lines-fill me-2"></i> My Assigned Patients
            @else
                <i class="bi bi-folder2-open me-2"></i> Patient Directory
            @endif
        </h5>
        @if(Auth::user()->role === 'medical_staff')
            <a href="{{ route('patients.create') }}" class="btn btn-light btn-sm text-primary fw-bold">
                <i class="bi bi-plus-lg"></i> Add New Patient
            </a>
        @endif
    </div>
    <div class="card-body">
        {{-- Search Form --}}
        <form method="GET" class="mb-3">
            <div class="row">
                <div class="col-md-8 col-lg-6">
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Search by Name or ID" value="{{ request('search') }}">
                        <button class="btn btn-primary">
                            <i class="bi bi-search"></i> Search
                        </button>
                    </div>
                </div>
            </div>
        </form>

        {{-- Toggle Archived Records (Hidden for physicians to keep view clean, usually) --}}
        @if(Auth::user()->role !== 'physician')
        <div class="mb-3">
            @if(request('show_archived') == 'true')
                <a href="{{ route('dashboard', ['search' => request('search')]) }}" class="btn btn-secondary btn-sm">
                    Hide Archived
                </a>
            @else
                <a href="{{ route('dashboard', ['search' => request('search'), 'show_archived' => 'true']) }}" class="btn btn-secondary btn-sm">
                    Show Archived
                </a>
            @endif
        </div>
        @endif

        {{-- Patient Table --}}
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Age</th>
                        <th>Gender</th>
                        <th>Contact Number</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @if($patients->isEmpty())
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-4 d-block mb-2"></i>
                                @if(Auth::user()->role === 'physician')
                                    No patients currently assigned to you.
                                @else
                                    No patients found.
                                @endif
                            </td>
                        </tr>
                    @else
                    @foreach($patients as $p)
                    <tr class="{{ $p->status === 'archived' ? 'table-secondary' : '' }}">
                        <td class="fw-bold">{{ $p->unique_patient_id }}</td>
                        <td>{{ $p->first_name }} {{ $p->last_name }}</td>
                        <td>{{ \Carbon\Carbon::parse($p->dob)->age }}</td>
                        <td>{{ ucfirst($p->gender ?? 'N/A') }}</td>
                        <td>{{ $p->contact_number }}</td>
                        <td>
                            <span class="badge {{ $p->status === 'archived' ? 'bg-secondary' : 'bg-success' }}">
                                {{ ucfirst($p->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('patients.show', $p->id) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i> View Record
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex justify-content-center mt-3">
            {{ $patients->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@endsection