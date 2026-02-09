@extends('layouts.app')

@section('title', $listing->title)

@section('content')
    <div class="container my-5">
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
                                    <p>No images available</p>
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
                        <div class="mb-3">
                            <span class="badge bg-primary fs-6">{{ $listing->category->name }}</span>
                            <span class="badge badge-status badge-approved fs-6">{{ ucfirst($listing->status) }}</span>
                        </div>

                        <h1>{{ $listing->title }}</h1>

                        <div class="mb-3">
                            <p class="text-muted">
                                <i class="bi bi-geo-alt"></i> {{ $listing->suburb }}, {{ $listing->city }}
                            </p>
                        </div>

                        <hr>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <h4 class="mb-0">
                                    ${{ number_format($listing->price, 2) }}
                                </h4>
                                <p class="text-muted">
                                    @if($listing->pricing_type === 'hourly')
                                        Per Hour
                                    @else
                                        Fixed Price
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted">Posted {{ $listing->created_at->diffForHumans() }}</p>
                            </div>
                        </div>

                        <hr>

                        <h5 class="mb-3">Description</h5>
                        <p style="line-height: 1.8; white-space: pre-wrap;">{{ $listing->description }}</p>
                    </div>
                </div>
            </div>

            <!-- Provider & Enquiry Sidebar -->
            <div class="col-lg-4">
                <!-- Provider Card -->
                <div class="card mb-4">
                    <div class="card-body text-center">
                        <div style="width: 80px; height: 80px; margin: 0 auto 15px; background-color: #007bff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 32px;">
                            <i class="bi bi-person"></i>
                        </div>
                        <h5>{{ $listing->provider->name }}</h5>
                        <p class="text-muted small">Service Provider</p>
                        
                        @if($listing->provider->city && $listing->provider->suburb)
                            <p class="text-muted small">
                                <i class="bi bi-geo-alt"></i> {{ $listing->provider->suburb }}, {{ $listing->provider->city }}
                            </p>
                        @endif

                        <hr>

                        @if($canEnquire)
                            @if(!$hasEnquired)
                                <button class="btn btn-primary w-100 mb-2" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                                    <i class="bi bi-chat-dots"></i> Send Enquiry
                                </button>
                            @else
                                <div class="alert alert-info small mb-0">
                                    <i class="bi bi-check-circle"></i> You've already enquired about this listing.
                                </div>
                            @endif
                        @else
                            <p class="text-muted small">
                                @if(auth()->check())
                                    Only customers can send enquiries.
                                @else
                                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm w-100">
                                        Login to Enquire
                                    </a>
                                @endif
                            </p>
                        @endif
                    </div>
                </div>

                <!-- Own Listing Actions -->
                @auth
                    @if(auth()->id() === $listing->user_id)
                        <div class="card">
                            <div class="card-body">
                                <h6 class="card-title">Listing Actions</h6>
                                <a href="{{ route('listings.edit', $listing) }}" class="btn btn-outline-primary btn-sm w-100 mb-2">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('listings.destroy', $listing) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Are you sure?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <!-- Enquiry Modal -->
    @if($canEnquire && !$hasEnquired)
        <div class="modal fade" id="enquiryModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Send Enquiry to {{ $listing->provider->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('enquiries.store', $listing) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                       id="subject" name="subject" 
                                       value="Enquiry about {{ $listing->title }}"
                                       required>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" 
                                          id="message" name="message" rows="4" 
                                          placeholder="Tell the provider about your requirements..." required></textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-primary">Send Enquiry</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('extra-js')
    <script>
        // Prevent double submission
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                if (btn) {
                    btn.disabled = true;
                    btn.classList.add('btn-loading');
                }
            });
        });
    </script>
@endsection
