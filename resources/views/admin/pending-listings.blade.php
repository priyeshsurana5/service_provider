@extends('layouts.app')

@section('title', 'Pending Listings')

@section('content')
    <div class="container my-5">
        <h1 class="mb-4">Pending Listings for Approval</h1>

        @if($listings->count() > 0)
            <div class="row g-4">
                @foreach($listings as $listing)
                    <div class="col-md-6 col-lg-4">
                        <div class="card listing-card">
                            @if($listing->getPrimaryImage())
                                <div style="height: 200px; overflow: hidden; background-color: #f0f0f0;">
                                    <img src="{{ asset('storage/' . $listing->getPrimaryImage()->image) }}" 
                                         alt="{{ $listing->title }}" 
                                         class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            @else
                                <div style="height: 200px; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-image" style="font-size: 48px; color: #ccc;"></i>
                                </div>
                            @endif

                            <div class="card-body">
                                <h5 class="card-title">{{ $listing->title }}</h5>
                                <p class="card-text small text-muted">
                                    By <strong>{{ $listing->provider->name }}</strong>
                                </p>
                                <p class="card-text small">{{ Str::limit($listing->description, 80) }}</p>
                                <p class="fw-bold mb-0">
                                    ${{ number_format($listing->price, 2) }}
                                    @if($listing->pricing_type === 'hourly')
                                        <small class="text-muted">/hour</small>
                                    @endif
                                </p>
                                <p class="small text-muted">
                                    {{ $listing->suburb }}, {{ $listing->city }}
                                </p>
                            </div>
                            <div class="card-footer bg-white border-top">
                                <a href="{{ route('admin.moderate-listing', $listing) }}" class="btn btn-primary btn-sm w-100">
                                    Review & Moderate
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $listings->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> No pending listings. All listings have been reviewed!
            </div>
        @endif
    </div>
@endsection
