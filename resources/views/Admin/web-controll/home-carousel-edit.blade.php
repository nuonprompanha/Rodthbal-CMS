@extends('layouts.AdminLTE')
@section('title', 'Edit Home Carousel')
@section('sidebar')
    @include('layouts.web-controll-sidebar')
@endsection
@section('content')
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Edit Carousel Item</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="/Admin">Home</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.web-controll.home-carousel.index') }}">Home Carousel</a></li>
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
                                <h5 class="card-title mb-0">Update carousel item</h5>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('admin.web-controll.home-carousel.update', $carousel->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label for="title" class="form-label">Title</label>
                                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $carousel->title) }}" placeholder="Optional title">
                                        @error('title')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Optional description">{{ old('description', $carousel->description) }}</textarea>
                                        @error('description')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Current image</label>
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $carousel->image_path) }}" alt="Current carousel image" width="180" class="img-thumbnail">
                                        </div>
                                        <label for="image" class="form-label">Replace image (optional)</label>
                                        <input type="file" class="form-control" id="image" name="image">
                                        <div class="form-text">JPG, JPEG, PNG, or WEBP up to 4 MB.</div>
                                        @error('image')
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.web-controll.home-carousel.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                        <button type="submit" class="btn btn-primary">Update carousel</button>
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
