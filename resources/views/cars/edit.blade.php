@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Car</h1>

<form method="POST" action="{{ route('cars.update', $car) }}" enctype="multipart/form-data" class="space-y-4">
    @csrf
    @method('PUT')

    <!-- Title -->
    <div>
        <label class="block font-medium">Title</label>
        <input name="title" value="{{ old('title', $car->title) }}" class="mt-1 w-full border rounded-lg p-2" required />
        @error('title')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>

    <!-- VIN -->
    <div>
        <label class="block font-medium">VIN</label>
        <input name="vin" value="{{ old('vin', $car->vin) }}" class="mt-1 w-full border rounded-lg p-2" required />
        @error('vin')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>

    <!-- Price -->
    <div>
        <label class="block font-medium">Price</label>
        <input name="price" type="number" step="0.01" value="{{ old('price', $car->price) }}" class="mt-1 w-full border rounded-lg p-2" />
        @error('price')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>

    <!-- Status -->
    <div>
        <label class="block font-medium">Status</label>
        <select name="status" class="mt-1 w-full border rounded-lg p-2" required>
            <option value="Active" {{ old('status', $car->status)=='Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status', $car->status)=='Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>

    <!-- Description -->
    <div>
        <label class="block font-medium">Description</label>
        <textarea name="description" class="mt-1 w-full border rounded-lg p-2" rows="3">{{ old('description', $car->description) }}</textarea>
        @error('description')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>

    <!-- Existing Photos -->
    {{-- <div>
        <label class="block font-medium">Existing Photos</label>
        <div class="flex flex-wrap gap-2 mt-2">
            @foreach($car->photos as $photo)
                <div class="relative">
                    <img src="{{ $photo->url }}" class="w-20 h-20 object-cover rounded border" />
                    <label class="absolute top-0 right-0 bg-red-600 text-white rounded-full w-5 h-5 flex items-center justify-center cursor-pointer">
                        <input type="checkbox" name="delete_photos[]" value="{{ $photo->id }}" class="hidden" />
                        &times;
                    </label>
                </div>
            @endforeach
        </div>
        <p class="text-sm text-gray-500 mt-1">Check images to delete</p>
    </div> --}}
    
        <!-- Existing photos -->
    <h2>Existing Photos</h2>
    <div class="grid grid-cols-3 gap-4">
        @foreach($car->photos as $photo)
            <div class="relative">
                <img src="{{ Storage::url($photo->path) }}" class="w-32 h-32 object-cover rounded border">
                <label class="absolute top-1 right-1 bg-red-600 text-white px-2 rounded cursor-pointer">
                    <input type="checkbox" name="delete_photos[]" value="{{ $photo->id }}">
                    X
                </label>
            </div>
        @endforeach
    </div> 

    
    <!-- Add New Photos -->
    <div>
        <label class="block font-medium">Add New Photos</label>
        <input id="new_photos" name="photos[]" type="file" multiple accept="image/*" class="mt-1 w-full border rounded-lg p-2" />
        <div id="new_preview" class="mt-3 flex flex-wrap gap-2"></div>
    </div>

    <button class="px-4 py-2 rounded-lg bg-blue-600 text-white">Update</button>
</form>

<script>
// Preview new images before upload
$('#new_photos').on('change', function(){
    const preview = $('#new_preview');
    preview.empty();
    const files = Array.from(this.files || []);

    files.forEach(file => {
        if(!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = function(e){
            preview.append(`<img src="${e.target.result}" class="w-20 h-20 object-cover rounded border" />`);
        }
        reader.readAsDataURL(file);
    });
});
</script>
@endsection
