@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container my-5">
        <h1 class="mb-4">Admin Dashboard</h1>

        <!-- Statistics Cards -->
        <div class="row mb-5">
            <div class="col-md-4 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted">Pending Approval</h6>
                        <h2 class="text-warning">{{ $pendingCount }}</h2>
                        <a href="{{ route('admin.pending') }}" class="btn btn-sm btn-outline-warning">
                            Review
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted">Approved Listings</h6>
                        <h2 class="text-success">{{ $approvedCount }}</h2>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <h6 class="card-title text-muted">Suspended Listings</h6>
                        <h2 class="text-danger">{{ $suspendedCount }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Quick Actions</h5>
                <div class="list-group">
                    <a href="{{ route('admin.pending') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-hourglass-split"></i> Review Pending Listings
                        @if($pendingCount > 0)
                            <span class="badge bg-warning float-end">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.logs') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-journal-text"></i> View Moderation Logs
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="list-group-item list-group-item-action">
                        <i class="bi bi-tags"></i> Category Master
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
