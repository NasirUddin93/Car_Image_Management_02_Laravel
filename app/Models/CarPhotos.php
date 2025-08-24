<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Car;
use Illuminate\Support\Facades\Storage;

class CarPhotos extends Model
{
    protected $fillable = [
    'car_id',
    'path',
    'position',
    ];
        /**
     * Relationship: each photo belongs to a car
     */
    public function car()
    {
        return $this->belongsTo(Car::class);
    }

    /**
     * Accessor: get public URL for the image
     */
    public function getUrlAttribute(): string
    {
        return Storage::url($this->path);
    }
}
