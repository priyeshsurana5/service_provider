@extends('layouts.app')

@section('title', 'My Listings')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>My Listings</h1>
            <a href="{{ route('listings.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Create New Listing
            </a>
        </div>

        @if($listings->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Location</th>
                            <th>Status</th>
                            <th>Enquiries</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($listings as $listing)
                            <tr>
                                <td>
                                    <strong>{{ $listing->title }}</strong>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $listing->category->name }}</span>
                                </td>
                                <td>
                                    ${{ number_format($listing->price, 2) }}
                                    @if($listing->pricing_type === 'hourly')
                                        <small>/hr</small>
                                    @endif
                                </td>
                                <td>
                                    {{ $listing->suburb }}, {{ $listing->city }}
                                </td>
                                <td>
                                    <span class="badge @if($listing->status === 'approved') badge-approved @elseif($listing->status === 'draft') badge-draft @elseif($listing->status === 'pending') badge-pending @else badge-suspended @endif">
                                        {{ ucfirst($listing->status) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $listing->enquiries()->count() }}</span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $listing->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    <a href="{{ route('listings.show', $listing) }}" class="btn btn-sm btn-outline-primary" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if(in_array($listing->status, ['draft', 'pending']))
                                        <a href="{{ route('listings.edit', $listing) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    @endif
                                    @if($listing->status === 'draft')
                                        <form action="{{ route('listings.destroy', $listing) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Are you sure?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $listings->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> You haven't created any listings yet.
                <a href="{{ route('listings.create') }}" class="btn btn-primary btn-sm ms-2">Create Your First Listing</a>
            </div>
        @endif
    </div>
@endsection
