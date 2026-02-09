@extends('layouts.app')

@section('title', 'Enquiries')

@section('content')
    <div class="container my-5">
        <h1 class="mb-4">
            @if(auth()->user()->isProvider())
                Enquiries Received
            @else
                Enquiries Sent
            @endif
        </h1>

        @if($enquiries->count() > 0)
            <div class="list-group">
                @foreach($enquiries as $enquiry)
                    <a href="{{ route('enquiries.show', $enquiry) }}" class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">
                                {{ $enquiry->subject }}
                                @if($enquiry->status === 'open' && auth()->user()->isProvider())
                                    <span class="badge bg-danger">NEW</span>
                                @endif
                            </h6>
                            <small class="text-muted">{{ $enquiry->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-1 text-muted">
                            @if(auth()->user()->isProvider())
                                From: <strong>{{ $enquiry->customer->name }}</strong>
                            @else
                                To: <strong>{{ $enquiry->provider->name }}</strong>
                            @endif
                            • Listing: <strong>{{ Str::limit($enquiry->listing->title, 40) }}</strong>
                        </p>
                        <small class="text-muted d-block">{{ Str::limit($enquiry->message, 80) }}</small>
                        <div class="mt-2">
                            <span class="badge @if($enquiry->status === 'open') bg-warning @elseif($enquiry->status === 'replied') bg-info @else bg-secondary @endif">
                                {{ ucfirst($enquiry->status) }}
                            </span>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $enquiries->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> No enquiries yet.
            </div>
        @endif
    </div>
@endsection
