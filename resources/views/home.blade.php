@extends('layouts.app')

@section('content')
<div class="container my-5">
    <!-- Hero Section -->
    <div class="row mb-5">
        <div class="col-lg-8 mx-auto text-center">
            <h1 class="display-4 mb-3">Find the Best Service Providers</h1>
            <p class="lead text-muted mb-4">Browse thousands of verified providers in your area</p>
            <form action="{{ route('listings.search') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="search" class="form-control form-control-lg" placeholder="Search services..." required>
                <button type="submit" class="btn btn-primary btn-lg">Search</button>
            </form>
        </div>
    </div>

    <!-- Featured Listings -->
    <div class="row mb-5">
        <div class="col-12">
            <h2 class="mb-4">Featured Listings</h2>

            <div class="row">
                @forelse($featured as $listing)
                    <div class="col-sm-6 col-md-4 mb-4">
                        <div class="card h-100">
                            @if($listing->images->count() > 0)
                                <img src="{{ asset('storage/' . $listing->images->first()->image_path) }}" class="card-img-top" alt="{{ $listing->title }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <span class="text-muted">No image</span>
                                </div>
                            @endif
                            <div class="card-body">
                                <h5 class="card-title">{{ $listing->title }}</h5>
                                <p class="card-text text-muted small">{{ Str::limit($listing->description, 60) }}</p>
                                <p class="mb-2">
                                    <strong class="text-primary">${{ number_format($listing->price, 2) }}</strong>
                                    @if($listing->price_type)
                                        <span class="badge bg-secondary">{{ ucfirst($listing->price_type) }}</span>
                                    @endif
                                </p>
                                <p class="text-muted small">{{ $listing->city }}, {{ $listing->suburb }}</p>
                                <a href="{{ route('listings.show', $listing) }}" class="btn btn-sm btn-outline-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info">No featured listings available yet.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="row bg-light p-5 rounded">
        <div class="col-lg-8 mx-auto text-center">
            <h3 class="mb-3">Are you a service provider?</h3>
            <p class="text-muted mb-4">Join thousands of providers offering their services on our platform</p>
            @auth
                @if(auth()->user()->role === 'provider' || auth()->user()->role === 'admin')
                    <a href="{{ route('listings.create') }}" class="btn btn-primary btn-lg">
                        Create a Listing
                    </a>
                @else
                    <p class="text-muted">Contact admin to upgrade your account to provider.</p>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                    Get Started - Log In
                </a>
            @endauth
        </div>
    </div>
</div>
@endsection
