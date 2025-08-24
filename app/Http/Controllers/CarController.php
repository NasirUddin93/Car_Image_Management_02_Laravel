<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use Illuminate\Support\Facades\DB;
use App\Models\CarPhotos;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::with('photos')->latest()->paginate(9);
        return view('cars.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('cars.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'make' => 'required|string|max:255',
    //         'model' => 'required|string|max:255',
    //         'year' => 'required|integer|min:1886|max:' . (date('Y') + 1),
    //         'photos.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    //     ]);

    //     $car = Car::create($request->only('make', 'model', 'year'));

    //     if ($request->hasFile('photos')) {
    //         foreach ($request->file('photos') as $photo) {
    //             $path = $photo->store('public/car_photos');
    //             $car->photos()->create(['file_path' => $path]);
    //         }
    //     }

    //     return redirect()->route('cars.index')->with('success', 'Car created successfully.');
    // }

    public function store(Request $request)
    {
        // Validate request
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'vin' => ['required', 'string', 'max:255', 'unique:cars,vin'],
            'price' => ['nullable', 'numeric'],
            'status' => ['required', 'in:Active,Inactive'],
            'description' => ['nullable', 'string'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,gif,webp', 'max:4096'],
        ]);

        $car = null;

        // Use transaction to ensure atomic operation
        DB::transaction(function() use (&$car, $validated, $request) {
            // Create the car
            $car = Car::create([
                'title' => $validated['title'],
                'vin' => $validated['vin'],
                'price' => $validated['price'] ?? null,
                'status' => $validated['status'],
                'description' => $validated['description'] ?? null,
            ]);

            // Handle multiple image uploads
            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $index => $file) {
                    $path = $file->store("cars/{$car->id}", 'public');
                    $car->photos()->create([
                        'path' => $path,
                        'position' => $index,
                    ]);
                }
            }
        });

        return redirect()->route('cars.index', $car)
                        ->with('success', 'Car created successfully.');
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $car = Car::with('photos')->findOrFail($id);
        return view('cars.show', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $car = Car::with('photos')->findOrFail($id);
        return view('cars.edit', compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Car $car)
    {
        // Validate input
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'vin'         => 'required|string|max:255|unique:cars,vin,' . $car->id,
            'price'       => 'required|numeric',
            'status'      => 'required|in:Active,Inactive',
            'description' => 'nullable|string',
            'photos.*'    => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'delete_photos' => 'array' // IDs of photos to delete
        ]);

        // Update car info
        $car->update($validated);

        // Delete selected old photos
        if ($request->has('delete_photos')) {
            foreach ($request->delete_photos as $photoId) {
                $photo = $car->photos()->find($photoId);
                if ($photo) {
                    // Delete file from storage
                    Storage::disk('public')->delete($photo->path);
                    // Delete record from database
                    $photo->delete();
                }
            }
        }

        // Upload and store new photos
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $index => $file) {
                $path = $file->store('cars', 'public');
                $car->photos()->create([
                    'path'     => $path,
                    'position' => $car->photos()->count() + 1 // or use $index if you want sequential
                ]);
            }
        }

        return redirect()->route('cars.show', $car)->with('success', 'Car updated successfully.');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
