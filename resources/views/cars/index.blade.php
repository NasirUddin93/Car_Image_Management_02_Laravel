
@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Car List</h1>
<a href="{{ route('cars.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded-lg">+ Add New Car</a>

@if($cars->count())
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($cars as $car)
      <div class="border rounded-lg p-4 bg-white shadow-sm">
        <h2 class="text-xl font-semibold mb-2">{{ $car->title }}</h2>
        <p class="text-sm text-gray-600 mb-1">VIN: {{ $car->vin }}</p>
        <p class="text-sm text-gray-600 mb-2">Status: <span class="font-semibold">{{ $car->status }}</span></p>
        <p class="text-sm mb-3">Price: {{ number_format($car->price ?? 0, 2) }}</p>

        @if($car->photos->count())
          <img src="{{ $car->photos->first()->url }}" class="w-full h-40 object-cover rounded mb-3" alt="Car photo">
        @else
          <div class="w-full h-40 bg-gray-200 flex items-center justify-center rounded mb-3 text-gray-500">No Photo</div>
        @endif

        <a href="{{ route('cars.show', $car) }}" class="px-3 py-1 bg-green-600 text-white rounded">View</a>
        <a href="{{ route('cars.edit', $car) }}" class="px-3 py-1 bg-yellow-500 text-white rounded">Edit</a>
      </div>
    @endforeach
  </div>

  <div class="mt-6">
    {{ $cars->links() }}
  </div>
@else
  <p>No cars available. <a href="{{ route('cars.create') }}" class="text-blue-600 underline">Add one</a>.</p>
@endif
@endsection
