@extends('layouts.app')

@section('title', 'Enquiry - ' . $enquiry->subject)

@section('content')
    <div class="container my-5">
        <div class="row">
            <div class="col-lg-8 offset-lg-2">
                <div class="card mb-3">
                    <div class="card-header">
                        <h4 class="mb-0">{{ $enquiry->subject }}</h4>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <p class="text-muted mb-1"><small>From</small></p>
                                <h6>{{ $enquiry->customer->name }}</h6>
                            </div>
                            <div class="col-md-6">
                                <p class="text-muted mb-1"><small>To</small></p>
                                <h6>{{ $enquiry->provider->name }}</h6>
                            </div>
                        </div>

                        <div class="mb-3">
                            <p class="text-muted mb-1"><small>Regarding Listing</small></p>
                            <h6>
                                <a href="{{ route('listings.show', $enquiry->listing) }}">
                                    {{ $enquiry->listing->title }}
                                </a>
                            </h6>
                        </div>

                        <hr>

                        <p>{{ $enquiry->message }}</p>

                        <div class="mb-3">
                            <p class="text-muted">
                                <small>Sent {{ $enquiry->created_at->format('M d, Y \a\t h:i A') }}</small>
                            </p>
                        </div>

                        <hr>

                        <!-- Status -->
                        <div class="mb-3">
                            <p class="text-muted mb-1"><small>Status</small></p>
                            <span class="badge @if($enquiry->status === 'open') bg-warning @elseif($enquiry->status === 'replied') bg-success @else bg-secondary @endif" style="font-size: 14px;">
                                {{ ucfirst($enquiry->status) }}
                            </span>
                            @if($enquiry->replied_at)
                                <p class="text-muted mt-2"><small>Replied on {{ $enquiry->replied_at->format('M d, Y \a\t h:i A') }}</small></p>
                            @endif
                        </div>

                        <!-- Actions -->
                        <div class="mt-4">
                            @auth
                                @if(auth()->id() === $enquiry->provider_id && $enquiry->status === 'open')
                                    <form action="{{ route('enquiries.mark-replied', $enquiry) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success">
                                            <i class="bi bi-check-circle"></i> Mark as Replied
                                        </button>
                                    </form>
                                @endif

                                @if(auth()->id() === $enquiry->customer_id || auth()->id() === $enquiry->provider_id)
                                    <form action="{{ route('enquiries.close', $enquiry) }}" method="POST" style="display: inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger">
                                            <i class="bi bi-x-circle"></i> Close Enquiry
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('enquiries.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Back to Enquiries
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
