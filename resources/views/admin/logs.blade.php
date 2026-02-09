@extends('layouts.app')

@section('title', 'Moderation Logs')

@section('content')
    <div class="container my-5">
        <h1 class="mb-4">Moderation Logs</h1>

        @if($logs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Admin</th>
                            <th>Action</th>
                            <th>Model</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr>
                                <td>
                                    <small>{{ $log->created_at->format('M d, Y h:i A') }}</small>
                                </td>
                                <td>
                                    <strong>{{ $log->admin->name }}</strong>
                                </td>
                                <td>
                                    <span class="badge @if($log->action === 'approve') bg-success @elseif($log->action === 'suspend') bg-danger @else bg-warning @endif">
                                        {{ ucfirst($log->action) }}
                                    </span>
                                </td>
                                <td>
                                    {{ $log->model_type }} #{{ $log->model_id }}
                                </td>
                                <td>
                                    <small>{{ $log->reason ?? '-' }}</small>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $logs->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No moderation action logs yet.
            </div>
        @endif
    </div>
@endsection
