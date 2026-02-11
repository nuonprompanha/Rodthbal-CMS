@extends('layouts.AdminLTE')
@section('title', 'Manage Budget | Rodthbal Kromchomnoum CMS')
@section('sidebar')
    @include('layouts.budget-sidebar')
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
                    <h3 class="mb-0">Manage Budget</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Manage Budget</li>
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
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box text-bg-primary bg-gradient">
                        <span class="info-box-icon"> <i class="bi bi-bookmark-fill"></i> </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Income This Year</span>
                            <span class="info-box-number h4">{{ number_format($income_khr ?? 0, 0) }} KHR | {{ number_format($income_usd ?? 0, 2) }} USD</span>
                            <div class="progress">
                                <div class="progress-bar" style="width: 70%"></div>
                            </div>
                            <span class="progress-description"> Sum of Income </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box text-bg-danger bg-gradient">
                        <span class="info-box-icon"> <i class="bi bi-bookmark-fill"></i> </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Expenses This Year</span>
                            <span class="info-box-number h4">{{ number_format($expend_khr ?? 0, 0) }} KHR | {{ number_format($expend_usd ?? 0, 2) }} USD</span>
                            <div class="progress">
                                <div class="progress-bar" style="width: 70%"></div>
                            </div>
                            <span class="progress-description"> Sum of Expenses </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box text-bg-success bg-gradient">
                        <span class="info-box-icon"> <i class="bi bi-bookmark-fill"></i> </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Balance in KHR</span>
                            <span class="info-box-number h4">{{ number_format($balance_khr ?? 0, 0) }}</span>
                            <div class="progress">
                                <div class="progress-bar" style="width: 70%"></div>
                            </div>
                            <span class="progress-description"> Balance in KHR </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6 col-12">
                    <div class="info-box text-bg-success bg-gradient">
                        <span class="info-box-icon"> <i class="bi bi-bookmark-fill"></i> </span>
                        <div class="info-box-content">
                            <span class="info-box-text">Balance in USD</span>
                            <span class="info-box-number h4">{{ number_format($balance_usd ?? 0, 2) }}</span>
                            <div class="progress">
                                <div class="progress-bar" style="width: 70%"></div>
                            </div>
                            <span class="progress-description"> Balance in USD </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <!-- Default box -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Budget Management</h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#createBudgetModal">
                                    <i class="fa-solid fa-circle-plus"></i> Create Budget
                                </button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table id="DataTable1" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th width="8%" class="text-center">Reference</th>
                                            <th width="5%" class="text-center">Type</th>
                                            <th width="15%" class="text-center">Title</th>
                                            <th width="6%" class="text-center">Date</th>
                                            <th width="5%" class="text-center">Year</th>
                                            <th width="15%" class="text-center">Description</th>
                                            <th class="text-center">Amount (KHR)</th>
                                            <th class="text-center">Amount (USD)</th>
                                            <th class="text-center">Attachment</th>
                                            <th class="text-center">Holder</th>
                                            <th class="text-center">Created By</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($budgets as $b)
                                        <tr>
                                            <td>{{ $b->id_reference }}</td>
                                            <td>{{ ucfirst($b->budget_type) }}</td>
                                            <td>{{ $b->budget_title }}</td>
                                            <td>{{ \Carbon\Carbon::parse($b->budget_date)->toDateString() }}</td>
                                            <td>{{ $b->budget_year }}</td>
                                            <td>{{ $b->budget_description }}</td>
                                            <td class="text-end">
                                                {{ $b->budget_amount_khr ? number_format($b->budget_amount_khr, 2) : '-' }}
                                            </td>
                                            <td class="text-end">
                                                {{ $b->budget_amount_usd ? number_format($b->budget_amount_usd, 2) : '-' }}
                                            </td>
                                            <td class="text-center">
                                                @if($b->budget_attach)
                                                <a href="{{ asset('storage/' . $b->budget_attach) }}" target="_blank"
                                                    rel="noopener"><i class="fa-regular fa-file-lines fa-lg"></i></a>
                                                @else
                                                -
                                                @endif
                                            </td>
                                            <td>{{ $b->holder }}</td>
                                            <td>{{ $b->user ? $b->user->name : $b->created_by }}</td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editBudgetModal-{{ $b->id }}"><i class="fa-solid fa-pen-to-square"></i></button>
                                                <form action="{{ route('budgets.destroy', $b) }}" method="POST"
                                                    class="delete-form" style="display:inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-danger" type="submit"><i class="fa-solid fa-trash-can"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                        <!-- Edit Modal for budget {{ $b->id }} -->
                                        <div class="modal fade" id="editBudgetModal-{{ $b->id }}" tabindex="-1"
                                            aria-labelledby="editBudgetModalLabel-{{ $b->id }}" aria-hidden="true">
                                            <div class="modal-dialog modal-lg">
                                                <form action="{{ route('budgets.update', $b) }}" method="POST"
                                                    enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="editBudgetModalLabel-{{ $b->id }}">Edit Budget</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row g-3">
                                                                <div class="col-md-6">
                                                                    <label class="form-label">Date</label>
                                                                    <input type="date" name="budget_date"
                                                                        class="form-control"
                                                                        value="{{ old('budget_date', $b->budget_date) }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label">Holder</label>
                                                                    <input type="text" name="holder"
                                                                        class="form-control"
                                                                        value="{{ old('holder', $b->holder) }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label">Type</label>
                                                                    <select name="budget_type" class="form-select"
                                                                        required>
                                                                        <option value="income"
                                                                            {{ (old('budget_type', $b->budget_type) === 'income') ? 'selected' : '' }}>
                                                                            Income</option>
                                                                        <option value="expend"
                                                                            {{ (old('budget_type', $b->budget_type) === 'expend') ? 'selected' : '' }}>
                                                                            Expend</option>
                                                                    </select>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label">Title</label>
                                                                    <input type="text" name="budget_title"
                                                                        class="form-control"
                                                                        value="{{ old('budget_title', $b->budget_title) }}"
                                                                        required>
                                                                </div>

                                                                <div class="col-12">
                                                                    <label class="form-label">Description</label>
                                                                    <textarea name="budget_description"
                                                                        class="form-control"
                                                                        rows="3">{{ old('budget_description', $b->budget_description) }}</textarea>
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label">Amount (KHR)</label>
                                                                    <input type="number" name="budget_amount_khr"
                                                                        step="0.01" class="form-control"
                                                                        value="{{ old('budget_amount_khr', $b->budget_amount_khr) }}">
                                                                </div>

                                                                <div class="col-md-6">
                                                                    <label class="form-label">Amount (USD)</label>
                                                                    <input type="number" name="budget_amount_usd"
                                                                        step="0.01" class="form-control"
                                                                        value="{{ old('budget_amount_usd', $b->budget_amount_usd) }}">
                                                                </div>

                                                                <div class="col-12">
                                                                    <label class="form-label">Attachment</label>
                                                                    @if($b->budget_attach)
                                                                    <div class="mb-2"><a
                                                                            href="{{ asset('storage/' . $b->budget_attach) }}"
                                                                            target="_blank">Current file</a></div>
                                                                    @endif
                                                                    <input type="file" name="budget_attach"
                                                                        class="form-control">
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Save
                                                                changes</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <!--end::Row-->
                        </div>
                        <!--end::Container-->
                    </div>
                    <!--end::App Content-->
                    <!-- Modal Create Budget -->
                    <div class="modal fade" id="createBudgetModal" data-bs-backdrop="static" data-bs-keyboard="false"
                        tabindex="-1" aria-labelledby="createBudgetModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <form action="{{ route('budgets.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="createBudgetModalLabel">Create Budget</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Date</label>
                                                <input type="date" name="budget_date" class="form-control"
                                                    value="{{ old('budget_date', now()->toDateString()) }}" required>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">Holder</label>
                                                <input type="text" name="holder" class="form-control"
                                                    value="{{ old('holder') }}" required>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">Type</label>
                                                <select name="budget_type" class="form-select" required>
                                                    <option value="" disabled
                                                        {{ old('budget_type') ? '' : 'selected' }}>Select type</option>
                                                    <option value="income"
                                                        {{ old('budget_type') === 'income' ? 'selected' : '' }}>Income
                                                    </option>
                                                    <option value="expend"
                                                        {{ old('budget_type') === 'expend' ? 'selected' : '' }}>Expend
                                                    </option>
                                                </select>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">Title</label>
                                                <input type="text" name="budget_title" class="form-control"
                                                    value="{{ old('budget_title') }}" required>
                                            </div>

                                            <div class="col-12">
                                                <label class="form-label">Description</label>
                                                <textarea name="budget_description" class="form-control"
                                                    rows="3">{{ old('budget_description') }}</textarea>
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">Amount (KHR)</label>
                                                <input type="number" name="budget_amount_khr" step="0.01"
                                                    class="form-control" value="{{ old('budget_amount_khr') }}">
                                            </div>

                                            <div class="col-md-6">
                                                <label class="form-label">Amount (USD)</label>
                                                <input type="number" name="budget_amount_usd" step="0.01"
                                                    class="form-control" value="{{ old('budget_amount_usd') }}">
                                            </div>

                                            <div class="col-12">
                                                <label class="form-label">Attach File</label>
                                                <input type="file" name="budget_attach" class="form-control">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-s" data-bs-dismiss="modal">Close</button>
                                        <button type="submit" class="btn btn-success">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
</main>
<!-- Removed inline create modal; use separate create page -->

@endsection