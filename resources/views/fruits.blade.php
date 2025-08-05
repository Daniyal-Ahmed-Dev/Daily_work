@extends("template")
@section("contact")

<h2 class="text-success m-2">Fruits Name</h2>
@forelse($fruits as $data)
<li class="m-2 text-light bg-secondary w-25 rounded">Fruits are {{ $data }}</li>
@empty
<h2 class="text-center">Error</h2>
<h3>Fruits are not found.</h3>
@endforelse

@endsection