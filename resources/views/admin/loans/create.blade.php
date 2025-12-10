@extends('layouts.app')
@section('content')
<h2>Add Loan</h2>

<form method="POST" action="{{ route('admin.loan.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Client ID <span class="text-danger">*</span></label>
        <input type="number" name="clientid" value="{{ old('clientid') }}" class="form-control">
        @error('clientid')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Number of Payments <span class="text-danger">*</span></label>
        <input type="number" name="num_of_payment" value="{{ old('num_of_payment') }}" class="form-control">
        @error('num_of_payment')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">First Payment Date <span class="text-danger">*</span></label>
        <input type="date" name="first_payment_date" value="{{ old('first_payment_date') }}" class="form-control">
        @error('first_payment_date')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Loan Amount <span class="text-danger">*</span></label>
        <input type="number" step="0.01" name="loan_amount" value="{{ old('loan_amount') }}" class="form-control">
        @error('loan_amount')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-primary">Save</button>
    <a href="{{ route('admin.loans') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
