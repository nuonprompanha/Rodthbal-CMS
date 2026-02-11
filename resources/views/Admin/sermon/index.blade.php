@extends('layouts.AdminLTE')
@section('title', 'Sermon | Web Controller Dashboard')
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
                    <h3 class="mb-0">All Sermons</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="/Admin">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Sermons</li>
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
                    <!-- Default box -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><i class="fa-solid fa-list-ul"></i> Sermon List</h3>
                            <div class="card-tools">
                                <a href="{{ route('sermons.create') }}" class="btn btn-sm btn-primary"><i class="fa-solid fa-circle-plus"></i> Add New Sermon</a>
                            </div>
                        </div>
                        <div class="card-body">
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-striped align-middle">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Cover</th>
                                            <th>Title</th>
                                            <th>Speaker</th>
                                            <th>Date</th>
                                            <th>YouTube</th>
                                            <th>Created</th>
                                            <th class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse ($sermons as $sermon)
                                            <tr>
                                                <td>{{ $sermon->id }}</td>
                                                <td>
                                                    @if ($sermon->image_cover)
                                                        <img src="{{ asset($sermon->image_cover) }}" alt="Cover" width="80" class="img-thumbnail">
                                                    @else
                                                        <span class="text-muted">No image</span>
                                                    @endif
                                                </td>
                                                <td>{{ $sermon->title }}</td>
                                                <td>{{ $sermon->speaker }}</td>
                                                <td>{{ $sermon->sermon_date?->format('M d, Y') }}</td>
                                                <td>
                                                    <a href="{{ $sermon->youtube_url }}" target="_blank" rel="noopener">Watch</a>
                                                </td>
                                                <td>{{ $sermon->created_at?->format('M d, Y') }}</td>
                                                <td class="text-end">
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('sermons.edit', $sermon) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                                        <form action="{{ route('sermons.destroy', $sermon) }}" method="POST" onsubmit="return confirm('Delete this sermon?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center">No sermons found.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                {{ $sermons->links() }}
                            </div>
                        </div>
                        <!-- /.card-body -->

                        <!-- /.card-footer-->
                    </div>
                    <!-- /.card -->
                </div>
            </div>
            <!--end::Row-->
        </div>
        <!--end::Container-->
    </div>
    <!--end::App Content-->
</main>
@endsection