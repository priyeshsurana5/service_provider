@extends('layouts.app')

@section('title', 'Search Services')

@section('content')
    <div class="container my-5">
        <h1 class="mb-4">Search Services</h1>
        
        <div class="row">
            <!-- Filters Sidebar -->
            <div class="col-lg-3 mb-4">
                <div class="filter-section">
                    <h5 class="mb-3">Filters</h5>
                    
                    <form method="GET" action="{{ route('listings.search') }}" id="filterForm">
                        <!-- Keywords -->
                        <div class="mb-3">
                            <label class="form-label">Search</label>
                            <input type="text" name="keywords" class="form-control" 
                                   value="{{ $filters['keywords'] ?? '' }}" 
                                   placeholder="e.g., plumbing, cleaning">
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" 
                                            @if(($filters['category_id'] ?? 0) == $category->id) selected @endif>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- City -->
                        <div class="mb-3">
                            <label class="form-label">City</label>
                            <input type="text" name="city" class="form-control" 
                                   value="{{ $filters['city'] ?? '' }}" 
                                   placeholder="Enter city">
                        </div>

                        <!-- Suburb -->
                        <div class="mb-3">
                            <label class="form-label">Suburb</label>
                            <input type="text" name="suburb" class="form-control" 
                                   value="{{ $filters['suburb'] ?? '' }}" 
                                   placeholder="Enter suburb">
                        </div>

                        <!-- Price Range -->
                        <div class="mb-3">
                            <label class="form-label">Min Price</label>
                            <input type="number" name="min_price" class="form-control" 
                                   value="{{ $filters['min_price'] ?? '' }}" 
                                   placeholder="0" step="0.01">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Max Price</label>
                            <input type="number" name="max_price" class="form-control" 
                                   value="{{ $filters['max_price'] ?? '' }}" 
                                   placeholder="999999" step="0.01">
                        </div>

                        <!-- Sort -->
                        <div class="mb-3">
                            <label class="form-label">Sort By</label>
                            <select name="sort_by" class="form-select">
                                <option value="newest" @if(($filters['sort_by'] ?? '') === 'newest') selected @endif>Newest First</option>
                                <option value="oldest" @if(($filters['sort_by'] ?? '') === 'oldest') selected @endif>Oldest First</option>
                                <option value="price_asc" @if(($filters['sort_by'] ?? '') === 'price_asc') selected @endif>Price: Low to High</option>
                                <option value="price_desc" @if(($filters['sort_by'] ?? '') === 'price_desc') selected @endif>Price: High to Low</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100 mb-2">
                            <i class="bi bi-search"></i> Apply Filters
                        </button>
                        <a href="{{ route('listings.search') }}" class="btn btn-outline-secondary w-100">
                            Clear Filters
                        </a>
                    </form>
                </div>
            </div>

            <!-- Results -->
            <div class="col-lg-9">
                @if($listings->count() > 0)
                    <div class="mb-3">
                        <p class="text-muted">
                            Showing {{ $listings->count() }} services 
                            @if($listings->total() > 12)
                                out of {{ $listings->total() }} total
                            @endif
                        </p>
                    </div>

                    <div class="row g-4">
                        @foreach($listings as $listing)
                            <div class="col-md-6 col-lg-4">
                                <div class="card listing-card h-100">
                                    @if($listing->getPrimaryImage())
                                        <div style="height: 180px; overflow: hidden; background-color: #f0f0f0;">
                                            <img src="{{ asset('storage/' . $listing->getPrimaryImage()->image) }}" 
                                                 alt="{{ $listing->title }}" 
                                                 class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                    @else
                                        <div style="height: 180px; background-color: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                            <i class="bi bi-image" style="font-size: 36px; color: #ccc;"></i>
                                        </div>
                                    @endif
                                    
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge bg-primary">{{ $listing->category->name }}</span>
                                            <span class="badge badge-status badge-approved">{{ $listing->status }}</span>
                                        </div>
                                        <h5 class="card-title">{{ $listing->title }}</h5>
                                        <p class="card-text text-muted small" style="line-height: 1.4;">
                                            {{ Str::limit($listing->description, 80) }}
                                        </p>
                                        <div class="mb-3">
                                            <p class="fw-bold mb-1">
                                                ${{ number_format($listing->price, 2) }}
                                                @if($listing->pricing_type === 'hourly')
                                                    <small class="text-muted">/hour</small>
                                                @else
                                                    <small class="text-muted">(fixed)</small>
                                                @endif
                                            </p>
                                            <p class="small text-muted mb-0">
                                                <i class="bi bi-geo-alt"></i> {{ $listing->suburb }}, {{ $listing->city }}
                                            </p>
                                            <p class="small text-muted">
                                                <i class="bi bi-person"></i> {{ $listing->provider->name }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="card-footer bg-white border-top">
                                        <a href="{{ route('listings.show', $listing) }}" class="btn btn-primary btn-sm w-100">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-5">
                        {{ $listings->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                @else
                    <div class="alert alert-info" role="alert">
                        <i class="bi bi-info-circle"></i> 
                        <strong>No services found.</strong> Try adjusting your search filters.
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
