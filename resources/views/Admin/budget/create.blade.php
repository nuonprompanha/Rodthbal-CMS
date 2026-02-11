@extends('layouts.AdminLTE')

@section('title', 'Create Budget')

@section('content')
<main class="app-main">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Create Budget</h3>
                        <a href="{{ route('budgets.index') }}" class="btn btn-sm btn-secondary">Back to list</a>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('budgets.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Date</label>
                                    <input type="date" name="budget_date" class="form-control" value="{{ old('budget_date', now()->toDateString()) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Holder</label>
                                    <input type="text" name="holder" class="form-control" value="{{ old('holder') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Type</label>
                                    <select name="budget_type" class="form-select" required>
                                        <option value="" disabled {{ old('budget_type') ? '' : 'selected' }}>Select type</option>
                                        <option value="income" {{ old('budget_type') === 'income' ? 'selected' : '' }}>Income</option>
                                        <option value="expend" {{ old('budget_type') === 'expend' ? 'selected' : '' }}>Expend</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="budget_title" class="form-control" value="{{ old('budget_title') }}" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea name="budget_description" class="form-control" rows="3">{{ old('budget_description') }}</textarea>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Amount (KHR)</label>
                                    <input type="number" name="budget_amount_khr" step="0.01" class="form-control" value="{{ old('budget_amount_khr') }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Amount (USD)</label>
                                    <input type="number" name="budget_amount_usd" step="0.01" class="form-control" value="{{ old('budget_amount_usd') }}">
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Attach File</label>
                                    <input type="file" name="budget_attach" class="form-control">
                                </div>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-success">Submit</button>
                                <a href="{{ route('budgets.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
