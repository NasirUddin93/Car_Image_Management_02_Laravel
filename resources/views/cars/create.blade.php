@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Create Car</h1>

<form method="POST" action="{{ route('cars.store') }}" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <!-- Title -->
    <div>
        <label class="block font-medium">Title</label>
        <input name="title" value="{{ old('title') }}" class="mt-1 w-full border rounded-lg p-2" required />
        @error('title')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>

    <!-- VIN -->
    <div>
        <label class="block font-medium">VIN</label>
        <input name="vin" value="{{ old('vin') }}" class="mt-1 w-full border rounded-lg p-2" required />
        @error('vin')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>

    <!-- Price -->
    <div>
        <label class="block font-medium">Price</label>
        <input name="price" type="number" step="0.01" value="{{ old('price') }}" class="mt-1 w-full border rounded-lg p-2" />
        @error('price')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>

    <!-- Status -->
    <div>
        <label class="block font-medium">Status</label>
        <select name="status" class="mt-1 w-full border rounded-lg p-2" required>
            <option value="Active" {{ old('status')==='Active' ? 'selected' : '' }}>Active</option>
            <option value="Inactive" {{ old('status')==='Inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
        @error('status')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>

    <!-- Description -->
    <div>
        <label class="block font-medium">Description</label>
        <textarea name="description" class="mt-1 w-full border rounded-lg p-2" rows="3">{{ old('description') }}</textarea>
        @error('description')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
    </div>

    <!-- Photos -->
    <div>
        <label class="block font-medium">Photos (multiple)</label>
        <input id="photos" name="photos[]" type="file" multiple accept="image/*" class="mt-1 w-full border rounded-lg p-2" />
        @error('photos')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        @error('photos.*')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror

        <!-- Preview thumbnails -->
        <div id="preview" class="mt-3 flex flex-wrap gap-2"></div>
    </div>

    <button class="px-4 py-2 rounded-lg bg-blue-600 text-white">Save</button>
</form>

<script>
// Client-side image preview
$('#photos').on('change', function(){
    const preview = $('#preview');
    preview.empty();
    const files = Array.from(this.files || []);

    files.forEach((file) => {
        if (!file.type.startsWith('image/')) return;
        const reader = new FileReader();
        reader.onload = function(e){
            preview.append(`<img src="${e.target.result}" class="w-20 h-20 object-cover rounded border" />`);
        }
        reader.readAsDataURL(file);
    });
});
</script>
@endsection
