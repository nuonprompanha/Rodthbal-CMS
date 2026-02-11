@extends('layouts.AdminLTE')
@section('title', 'Web Controller Dashboard')
@section('sidebar')
    @include('layouts.web-controll-sidebar')
@endsection
@section('content')
    <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0">Web Controller Dashboard</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item"><a href="/Admin">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Web Controller Dashboard</li>
                        </ol>
                    </div>
                </div>
                <!--end::Row-->
            </div>
            <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Row-->
                <div class="row">
                    <div class="col-12">
                        <div class="card mb-4">
                            <div class="card-header align-items-center">
                                <h5 class="card-title mb-0">Home Carousel Management</h5>
                            </div>
                            <div class="card-body">
                                @if (session('success'))
                                    <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                                @endif
                                <table id="dataTable" class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Image</th>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($carousels as $carousel)
                                            <tr>
                                                <td>{{ $carousel->id }}</td>
                                                <td><img src="{{ asset('storage/' . $carousel->image_path) }}" alt="Carousel Image" width="100"></td>
                                                <td>{{ $carousel->title }}</td>
                                                <td>{{ $carousel->description }}</td>
                                                <td class="d-flex gap-2">
                                                    <a href="{{ route('admin.web-controll.home-carousel.edit', $carousel->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="text-center">No carousel items found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end::App Content-->
    </main>
@endsection
