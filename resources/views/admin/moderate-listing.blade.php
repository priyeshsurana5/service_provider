@extends('layouts.app')

@section('title', 'Moderate Listing')

@section('content')
    <div class="container my-5">
        <h1 class="mb-4">Moderate Listing</h1>

        <div class="row">
            <!-- Listing Details -->
            <div class="col-lg-8 mb-4">
                <!-- Images -->
                <div id="listingCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                    <div class="carousel-inner" style="border-radius: 8px; overflow: hidden; background-color: #f0f0f0;">
                        @forelse($listing->images as $index => $image)
                            <div class="carousel-item @if($index === 0) active @endif" style="height: 400px;">
                                <img src="{{ asset('storage/' . $image->image) }}" 
                                     class="d-block w-100" 
                                     alt="Image" 
                                     style="height: 100%; object-fit: cover;">
                            </div>
                        @empty
                            <div class="carousel-item active" style="height: 400px; display: flex; align-items: center; justify-content: center;">
                                <div class="text-center text-muted">
                                    <i class="bi bi-image" style="font-size: 80px;"></i>
                                </div>
                            </div>
                        @endforelse
                    </div>
                    @if($listing->images->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#listingCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#listingCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    @endif
                </div>

                <!-- Listing Info -->
                <div class="card mb-4">
                    <div class="card-body">
                        <h2>{{ $listing->title }}</h2>
                        <p class="text-muted"><strong>Provider:</strong> {{ $listing->provider->name }} ({{ $listing->provider->email }})</p>
                        <p class="text-muted"><strong>Category:</strong> {{ $listing->category->name }}</p>
                        <p class="text-muted"><strong>Location:</strong> {{ $listing->suburb }}, {{ $listing->city }}</p>
                        <p class="text-muted"><strong>Price:</strong> ${{ number_format($listing->price, 2) }} @if($listing->pricing_type === 'hourly') /hour @endif</p>

                        <hr>

                        <h5>Description</h5>
                        <p style="line-height: 1.8; white-space: pre-wrap;">{{ $listing->description }}</p>
                    </div>
                </div>

                <!-- Moderation History -->
                @if($history->count() > 0)
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Moderation History</h5>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                @foreach($history as $log)
                                    <div class="mb-3 pb-3 border-bottom">
                                        <p class="mb-1">
                                            <strong>{{ ucfirst($log->action) }}</strong> by <strong>{{ $log->admin->name }}</strong>
                                        </p>
                                        <p class="text-muted mb-0">{{ $log->created_at->format('M d, Y h:i A') }}</p>
                                        @if($log->reason)
                                            <p class="small mt-1">Reason: {{ $log->reason }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Moderation Actions -->
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Moderation Actions</h5>
                    </div>
                    <div class="card-body">
                        @if($listing->status === 'pending')
                            <!-- Approve Form -->
                            <form action="{{ route('admin.approve', $listing) }}" method="POST" class="mb-3">
                                @csrf
                                <div class="mb-3">
                                    <label for="reason" class="form-label">Approval Note (optional)</label>
                                    <textarea class="form-control" id="reason" name="reason" rows="3" placeholder="Add a note..."></textarea>
                                </div>
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="bi bi-check-circle"></i> Approve Listing
                                </button>
                            </form>

                            <!-- Reject Form -->
                            <form action="{{ route('admin.reject', $listing) }}" method="POST" class="mb-3">
                                @csrf
                                <div class="mb-3">
                                    <label for="reason" class="form-label">Rejection Reason</label>
                                    <textarea class="form-control" id="reason" name="reason" rows="3" placeholder="Tell provider why it was rejected..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-warning w-100" onclick="return confirm('Reject this listing?')">
                                    <i class="bi bi-exclamation-circle"></i> Reject Listing
                                </button>
                            </form>
                        @endif

                        @if($listing->status !== 'suspended')
                            <!-- Suspend Form -->
                            <form action="{{ route('admin.suspend', $listing) }}" method="POST">
                                @csrf
                                <div class="mb-3">
                                    <label for="reason" class="form-label">Suspension Reason</label>
                                    <textarea class="form-control" id="reason" name="reason" rows="3" placeholder="Reason for suspension..." required></textarea>
                                </div>
                                <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Suspend this listing?')">
                                    <i class="bi bi-ban"></i> Suspend Listing
                                </button>
                            </form>
                        @else
                            <div class="alert alert-danger">
                                <i class="bi bi-ban"></i> This listing is currently suspended.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
