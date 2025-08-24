<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CarPhotos;

class Car extends Model
{
    use HasFactory;
        // Allow mass assignment for these fields
    protected $fillable = [
        'title',
        'vin',
        'price',
        'status',
        'description',
    ];

    // Relationship with photos
    public function photos()
    {
        return $this->hasMany(CarPhotos::class)->orderBy('position');
    }
}
