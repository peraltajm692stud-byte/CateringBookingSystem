<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Booking;

class CateringPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_name',
        'description',
        'price',
        'max_pax',
        'image',
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}