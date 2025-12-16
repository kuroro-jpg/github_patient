@extends('layout')
@section('content')
<div class="d-flex align-items-center mb-3">
    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary btn-sm me-3">
        <i class="bi bi-arrow-left"></i> Back
    </a>
    <h3 class="mb-0">System Audit Logs</h3>
</div>

<table class="table table-sm table-striped bg-white">
    <thead>
        <tr><th>Date & Time</th><th>User</th><th>Action</th><th>Target ID</th><th>Details</th></tr>
    </thead>
    <tbody>
        @foreach($logs as $log)
        <tr>
            <td>{{ $log->created_at }}</td>
            <td>{{ $log->user->name }} ({{ $log->user->role }})</td>
            <td>{{ $log->action_type }}</td>
            <td>{{ $log->target_id }}</td>
            <td>{{ $log->details }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
{{ $logs->links() }}
@endsection