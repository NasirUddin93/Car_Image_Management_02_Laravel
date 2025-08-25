@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">{{ $car->title }}</h1>

<div class="mb-4">
    <p><strong>VIN:</strong> {{ $car->vin }}</p>
    <p><strong>Status:</strong> {{ $car->status }}</p>
    <p><strong>Price:</strong> {{ number_format($car->price ?? 0, 2) }}</p>
    <p><strong>Description:</strong> {{ $car->description ?? 'N/A' }}</p>
</div>

<div class="mb-4">
    <h2 class="text-xl font-semibold mb-2">Photos</h2>
    @if($car->photos->count())
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($car->photos as $photo)
                <img src="{{ $photo->url }}" class="w-full h-40 object-cover rounded border" alt="Car photo">
            @endforeach
        </div>
    @else
        <p class="text-gray-500">No photos available.</p>
    @endif
</div>

<div class="flex gap-2">
    <a href="{{ route('cars.index') }}" class="px-4 py-2 bg-green-500 text-white rounded">All</a>
    <a href="{{ route('cars.edit', $car) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">Edit</a>
    <form action="{{ route('cars.destroy', $car) }}" method="POST" onsubmit="return confirm('Are you sure?')">
        @csrf
        @method('DELETE')
        <button class="px-4 py-2 bg-red-600 text-white rounded">Delete</button>
    </form>
</div>

@endsection
