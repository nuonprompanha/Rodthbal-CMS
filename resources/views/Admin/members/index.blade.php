@extends('layouts.AdminLTE')
@section('title', 'Members | Rodthbal Kromchomnoum CMS')
@section('sidebar')
    @include('layouts.admin-sidebar')
@endsection
@section('content')
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h3 class="mb-0">Members</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end mb-0">
                        <li class="breadcrumb-item"><a href="/Admin">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Members</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row mb-3 g-3">
                <div class="col-md-3 col-sm-6">
                    <div class="info-box text-bg-primary bg-gradient">
                        <span class="info-box-icon"><i class="fa-solid fa-users"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Total Members</span>
                            <span class="info-box-number h4">{{ $members->count() }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="info-box text-bg-success bg-gradient">
                        <span class="info-box-icon"><i class="fa-solid fa-user-check"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Active</span>
                            <span class="info-box-number h4">{{ $members->where('status', 'active')->count() }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="info-box text-bg-warning bg-gradient">
                        <span class="info-box-icon"><i class="fa-solid fa-user-clock"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">Visitors</span>
                            <span class="info-box-number h4">{{ $members->where('membership_type', 'visitor')->count() }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="info-box text-bg-info bg-gradient">
                        <span class="info-box-icon"><i class="fa-solid fa-user-plus"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text">New This Year</span>
                            <span class="info-box-number h4">{{ $members->where('date_joined', '>=', now()->startOfYear()->toDateString())->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h3 class="card-title mb-0">All Members</h3>
                            <div class="d-flex gap-2">
                                <a href="{{ route('Admin.members.register') }}" class="btn btn-primary"><i class="fa-solid fa-user-plus"></i> Register Member</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="DataTable1" class="table table-bordered table-striped align-middle">
                                    <thead>
                                        <tr>
                                            <th width="8%" class="text-center">Member ID</th>
                                            <th>Name</th>
                                            <th width="12%" class="text-center">Status</th>
                                            <th width="12%" class="text-center">Membership</th>
                                            <th width="12%" class="text-center">Joined</th>
                                            <th width="12%">Phone</th>
                                            <th width="14%">Email</th>
                                            <th width="8%" class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($members as $member)
                                        <tr>
                                            <td class="text-center">{{ $member['member_id'] ?? ('M-' . str_pad($member['id'], 3, '0', STR_PAD_LEFT)) }}</td>
                                            <td>
                                                <div class="fw-semibold">{{ trim(($member['first_name'] ?? '') . ' ' . ($member['last_name'] ?? '')) }}</div>
                                                <div class="text-body-secondary small">{{ $member['city'] ?? '' }} {{ $member['country'] ?? '' }}</div>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-{{ ($member['status'] ?? 'inactive') === 'active' ? 'success' : 'secondary' }} text-uppercase">{{ $member['status'] ?? 'inactive' }}</span>
                                            </td>
                                            <td class="text-center text-capitalize">{{ str_replace('_', ' ', $member['membership_type'] ?? '-') }}</td>
                                            <td class="text-center">{{ $member['date_joined'] ?? '-' }}</td>
                                            <td>{{ $member['phone'] ?? '-' }}</td>
                                            <td>{{ $member['email'] ?? '-' }}</td>
                                            <td class="text-center">
                                                <a href="{{ route('Admin.members.show', $member['id']) }}" class="btn btn-sm btn-outline-primary"><i class="fa-solid fa-eye"></i></a>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
