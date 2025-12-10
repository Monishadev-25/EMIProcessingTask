@extends('layouts.app')
@section('content')
<h2>Loan Details</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<a href="{{ route('admin.loan.create') }}" class="btn btn-success mb-2">Add Loan</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Client ID</th>
            <th>Num of Payments</th>
            <th>First Payment</th>
            <th>Last Payment</th>
            <th>Loan Amount</th>
        </tr>
    </thead>
    <tbody>
        @forelse($loans as $loan)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $loan->clientid }}</td>
            <td>{{ $loan->num_of_payment }}</td>
            <td>{{ $loan->first_payment_date }}</td>
            <td>{{ $loan->last_payment_date }}</td>
            <td>{{ number_format($loan->loan_amount, 2) }}</td>
        </tr>
        @empty
        <tr><td colspan="6">No loans found</td></tr>
        @endforelse
    </tbody>
</table>
@endsection
