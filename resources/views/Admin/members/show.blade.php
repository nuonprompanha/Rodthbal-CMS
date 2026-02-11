@extends('layouts.AdminLTE')
@section('title', 'Member Details | Rodthbal Kromchomnoum CMS')
@section('sidebar')
    @include('layouts.admin-sidebar')
@endsection
@section('content')
@php
    $fullName = trim(($member['first_name'] ?? '') . ' ' . ($member['middle_name'] ?? '') . ' ' . ($member['last_name'] ?? ''));
    $status = $member['status'] ?? 'inactive';
@endphp
<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h3 class="mb-0">Member Details</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end mb-0">
                        <li class="breadcrumb-item"><a href="/Admin">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('Admin.members.index') }}">Members</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $fullName ?: 'Member' }}</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row g-3">
                <div class="col-lg-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="rounded-circle bg-primary bg-gradient d-inline-flex align-items-center justify-content-center" style="width: 90px; height: 90px; font-size: 32px; color: #fff;">
                                {{ strtoupper(substr($member['first_name'] ?? 'M', 0, 1) . substr($member['last_name'] ?? 'B', 0, 1)) }}
                            </div>
                            <h4 class="mt-3 mb-1">{{ $fullName ?: 'Unknown Member' }}</h4>
                            <p class="mb-2 text-body-secondary">{{ $member['member_id'] ?? 'N/A' }}</p>
                            <div class="mb-2">
                                <span class="badge bg-{{ $status === 'active' ? 'success' : 'secondary' }} text-uppercase">{{ $status }}</span>
                                <span class="badge bg-info text-dark text-uppercase">{{ str_replace('_', ' ', $member['membership_type'] ?? 'n/a') }}</span>
                            </div>
                            <div class="small text-body-secondary">Joined: {{ $member['date_joined'] ?? '-' }}</div>
                            <div class="d-flex justify-content-center gap-2 mt-3">
                                <a href="mailto:{{ $member['email'] ?? '#' }}" class="btn btn-sm btn-outline-primary" @if(!($member['email'] ?? null)) aria-disabled="true" tabindex="-1" @endif><i class="fa-solid fa-envelope"></i> Email</a>
                                <a href="tel:{{ $member['phone'] ?? '' }}" class="btn btn-sm btn-outline-secondary" @if(!($member['phone'] ?? null)) aria-disabled="true" tabindex="-1" @endif><i class="fa-solid fa-phone"></i> Call</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-8">
                    <div class="card shadow-sm mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Personal & Contact</h5>
                            <a href="{{ route('Admin.members.index') }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-arrow-left"></i> Back to list</a>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="text-body-secondary small">Gender</label>
                                    <div class="fw-semibold text-capitalize">{{ $member['gender'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-body-secondary small">Date of Birth</label>
                                    <div class="fw-semibold">{{ $member['date_of_birth'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-body-secondary small">Marital Status</label>
                                    <div class="fw-semibold text-capitalize">{{ $member['marital_status'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary small">Phone</label>
                                    <div class="fw-semibold">{{ $member['phone'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary small">Email</label>
                                    <div class="fw-semibold">{{ $member['email'] ?? '-' }}</div>
                                </div>
                                <div class="col-12">
                                    <label class="text-body-secondary small">Address</label>
                                    <div class="fw-semibold">{{ $member['street'] ?? '' }} {{ $member['city'] ?? '' }} {{ $member['state'] ?? '' }} {{ $member['postal_code'] ?? '' }} {{ $member['country'] ?? '' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-3">
                        <div class="card-header"><h5 class="mb-0">Family & Household</h5></div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="text-body-secondary small">Spouse</label>
                                    <div class="fw-semibold">{{ $member['spouse_name'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary small">Children</label>
                                    <div class="fw-semibold">{{ $member['children_details'] ?? '-' }}</div>
                                </div>
                                <div class="col-12">
                                    <label class="text-body-secondary small">Household</label>
                                    <div class="fw-semibold">{{ $member['household_info'] ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-3">
                        <div class="card-header"><h5 class="mb-0">Faith & Membership</h5></div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="text-body-secondary small">Baptism Date</label>
                                    <div class="fw-semibold">{{ $member['baptism_date'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-body-secondary small">Confirmation Date</label>
                                    <div class="fw-semibold">{{ $member['confirmation_date'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-body-secondary small">Date Joined</label>
                                    <div class="fw-semibold">{{ $member['date_joined'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary small">Previous Church</label>
                                    <div class="fw-semibold">{{ $member['previous_church'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary small">Denomination</label>
                                    <div class="fw-semibold">{{ $member['denomination'] ?? '-' }}</div>
                                </div>
                                <div class="col-12">
                                    <label class="text-body-secondary small">Ministry Involvement</label>
                                    <div class="fw-semibold">
                                        @if(!empty($member['ministries']))
                                            {{ implode(', ', $member['ministries']) }} @if(!empty($member['ministry_other'])) | {{ $member['ministry_other'] }} @endif
                                        @else
                                            -
                                        @endif
                                    </div>
                                </div>
                                <div class="col-12">
                                    <label class="text-body-secondary small">Service Times</label>
                                    <div class="fw-semibold text-capitalize">{{ !empty($member['service_times']) ? str_replace('_', ' ', implode(', ', $member['service_times'])) : '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-3">
                        <div class="card-header"><h5 class="mb-0">Additional & Spiritual</h5></div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="text-body-secondary small">Preferred Communication</label>
                                    <div class="fw-semibold text-capitalize">{{ $member['preferred_comm'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-body-secondary small">Occupation</label>
                                    <div class="fw-semibold">{{ $member['occupation'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-body-secondary small">Languages</label>
                                    <div class="fw-semibold">{{ $member['languages'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary small">Hobbies & Talents</label>
                                    <div class="fw-semibold">{{ $member['hobbies'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary small">Volunteer Preferences</label>
                                    <div class="fw-semibold">{{ $member['volunteer_preferences'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary small">Special Needs</label>
                                    <div class="fw-semibold">{{ $member['special_needs'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-6">
                                    <label class="text-body-secondary small">Discipleship / Classes</label>
                                    <div class="fw-semibold">{{ $member['discipleship_classes'] ?? '-' }}</div>
                                </div>
                                <div class="col-12">
                                    <label class="text-body-secondary small">Prayer Requests</label>
                                    <div class="fw-semibold">{{ $member['prayer_requests'] ?? '-' }}</div>
                                </div>
                                <div class="col-12">
                                    <label class="text-body-secondary small">Testimony</label>
                                    <div class="fw-semibold">{{ $member['testimony'] ?? '-' }}</div>
                                </div>
                                <div class="col-12">
                                    <label class="text-body-secondary small">Donor / Contribution Notes</label>
                                    <div class="fw-semibold">{{ $member['donor_info'] ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm mb-3">
                        <div class="card-header"><h5 class="mb-0">Emergency Contact</h5></div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="text-body-secondary small">Name</label>
                                    <div class="fw-semibold">{{ $member['emergency_name'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-body-secondary small">Relationship</label>
                                    <div class="fw-semibold">{{ $member['emergency_relationship'] ?? '-' }}</div>
                                </div>
                                <div class="col-md-4">
                                    <label class="text-body-secondary small">Contact</label>
                                    <div class="fw-semibold">{{ $member['emergency_contact'] ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
