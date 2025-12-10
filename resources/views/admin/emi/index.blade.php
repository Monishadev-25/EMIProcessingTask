@extends('layouts.app')
@section('content')
<h2>EMI Processing</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<form method="POST" action="{{ route('admin.emi.process') }}">
    @csrf
    <button type="submit" class="btn btn-primary">Process Data</button>
</form>

<hr/>

@if($emiTableExists && count($rows) > 0)
    <h4>emi_details Table</h4>
    <div class="table-responsive">
        <table class="table table-bordered table-sm">
            <thead>
                <tr>
                    @foreach($columns as $col)
                        <th>{{ $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $row)
                    <tr>
                        @foreach($columns as $col)
                            <td>
                                @if($col === 'clientid')
                                    {{ $row->$col }}
                                @elseif(is_numeric($row->$col ?? null))
                                    {{ number_format($row->$col, 2) }}
                                @else
                                    {{ $row->$col }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p><em>No EMI data processed yet.</em></p>
@endif
@endsection
