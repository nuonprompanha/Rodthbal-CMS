@extends('layouts.AdminLTE')
@section('title', 'Create Sermon | Web Controller Dashboard')
@section('sidebar')
    @include('layouts.web-controll-sidebar')
@endsection
@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Add New Sermon</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="/Admin">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('Admin.sermon') }}">Sermons</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Create</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Sermon details</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('sermons.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                                    @error('title')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="speaker" class="form-label">Speaker</label>
                                            <input type="text" class="form-control" id="speaker" name="speaker" value="{{ old('speaker') }}" required>
                                            @error('speaker')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
    
                                        </div>
                                        <div class="col-6">
                                            <label for="sermon_date" class="form-label">Date</label>
                                            <input type="date" class="form-control" id="sermon_date" name="sermon_date" value="{{ old('sermon_date') }}" required>
                                            @error('sermon_date')
                                                <div class="text-danger small">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                </div>

                                <div class="mb-3">
                                    <label for="youtube_url" class="form-label">YouTube URL</label>
                                    <input type="url" class="form-control" id="youtube_url" name="youtube_url" value="{{ old('youtube_url') }}" placeholder="https://www.youtube.com/watch?v=..." required>
                                    @error('youtube_url')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="image_cover" class="form-label">Cover Image</label>
                                    <input type="file" class="form-control" id="image_cover" name="image_cover" accept="image/*" required>
                                    <div class="form-text">JPEG, PNG, JPG, or GIF up to 2 MB.</div>
                                    @error('image_cover')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex gap-2">
                                    <a href="{{ route('Admin.sermon') }}" class="btn btn-outline-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Create sermon</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
