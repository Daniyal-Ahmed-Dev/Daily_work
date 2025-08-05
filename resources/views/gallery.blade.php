@extends('template')

@section('gallery')
<hr class="mb-2 mt-2 container">
<h2 class="mt-3 text-center bg-dark text-light rounded p-3 container">Compact Students Details</h2>
<table class="table table-bordered table-stripped table-hover table-dark mt-2 container p-2">

    <tr>
        <th>Name </th>
        <th>Email</th>
        <th>City</th>
        <th>Roll No</th>
    </tr>
    <tr>
        @forelse($students_details as $records)

        <td>{{ $records }}</td>
        @empty
        <h3>Records are not found</h3>
        @endforelse

    </tr>
    <tr>
        @forelse($students_details_2 as $records_2)

        <td>{{ $records_2 }}</td>
        @empty
        <h3>Records are not found</h3>
        @endforelse

    </tr>
    <tr>
        @forelse($students_details_3 as $records_3)

        <td>{{ $records_3 }}</td>
        @empty
        <h3>Records are not found</h3>
        @endforelse

    </tr>
</table>

@endsection
<hr class="mb-4 mt-4 container">