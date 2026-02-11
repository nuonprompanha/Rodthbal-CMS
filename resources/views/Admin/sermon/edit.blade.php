@extends('layouts.AdminLTE')
@section('title', 'Edit Sermon | Web Controller Dashboard')
@section('sidebar')
    @include('layouts.web-controll-sidebar')
@endsection
@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">Edit Sermon</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="/Admin">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('Admin.sermon') }}">Sermons</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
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
                            <h5 class="card-title mb-0">Update sermon details</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('sermons.update', $sermon) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="mb-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $sermon->title) }}" required>
                                    @error('title')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3 row">
                                    <div class="col-12">
                                        <label for="speaker" class="form-label">Speaker</label>
                                        <input type="text" class="form-control" id="speaker" name="speaker" value="{{ old('speaker', $sermon->speaker) }}" required>
                                        @error('speaker')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="sermon_date" class="form-label mt-3">Date</label>
                                        <input type="date" class="form-control" id="sermon_date" name="sermon_date" value="{{ old('sermon_date', optional($sermon->sermon_date)->format('Y-m-d')) }}" required>
                                        @error('sermon_date')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="youtube_url" class="form-label">YouTube URL</label>
                                    <input type="url" class="form-control" id="youtube_url" name="youtube_url" value="{{ old('youtube_url', $sermon->youtube_url) }}" placeholder="https://www.youtube.com/watch?v=..." required>
                                    @error('youtube_url')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $sermon->description) }}</textarea>
                                    @error('description')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Current Cover</label>
                                    <div class="mb-2">
                                        @if ($sermon->image_cover)
                                            <img src="{{ asset($sermon->image_cover) }}" alt="Cover" width="140" class="img-thumbnail">
                                        @else
                                            <span class="text-muted">No image</span>
                                        @endif
                                    </div>
                                    <label for="image_cover" class="form-label">Replace Cover (optional)</label>
                                    <input type="file" class="form-control" id="image_cover" name="image_cover" accept="image/*">
                                    <div class="form-text">JPEG, PNG, JPG, or GIF up to 2 MB.</div>
                                    @error('image_cover')
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex gap-2">
                                    <a href="{{ route('Admin.sermon') }}" class="btn btn-outline-secondary">Cancel</a>
                                    <button type="submit" class="btn btn-primary">Update sermon</button>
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
