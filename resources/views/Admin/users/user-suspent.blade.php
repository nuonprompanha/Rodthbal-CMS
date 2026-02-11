@extends('layouts.AdminLTE')
@section('title', 'Suspended Users | Rodthbal Kromchomnoum CMS')
@section('sidebar')
    @include('layouts.admin-sidebar')
@endsection

@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h3 class="mb-0">Suspended Users</h3>
                </div>
                <div class="col-sm-6 text-end">
                    <ol class="breadcrumb float-sm-end mb-0">
                        <li class="breadcrumb-item"><a href="/Admin">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('Admin.users.index') }}">Users</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Suspended</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title mb-0">Suspended accounts</h3>
                    <span class="ms-3 badge text-bg-secondary">{{ $suspendedUsers->count() }}</span>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-striped align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Department</th>
                                <th>Approved on</th>
                                <th>Suspended on</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suspendedUsers as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td>{{ $user->department?->name ?? '-' }}</td>
                                    <td>{{ optional($user->approved_at)->format('Y-m-d H:i') ?? '-' }}</td>
                                    <td>{{ $user->updated_at->format('Y-m-d H:i') }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('Admin.users.approve', $user) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-success btn-sm">Approve</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">No suspended users.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
