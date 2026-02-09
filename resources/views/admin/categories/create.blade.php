@extends('layouts.app')

@section('title', 'Add Category')

@section('content')
    <div class="container my-5">
        <div class="row">
            <div class="col-lg-6">
                <h1 class="mb-4">Add Category</h1>

                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('admin.categories.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label">Category Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name') }}"
                                       placeholder="e.g., Plumbing" required autofocus>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Save Category</button>
                                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-link">&larr; Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>
@endsection
