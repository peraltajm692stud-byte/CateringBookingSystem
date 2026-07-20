<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\CateringPackage;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'catering_package_id',
        'customer_name',
        'event_date',
        'venue',
        'payment_receipt',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cateringPackage()
    {
        return $this->belongsTo(CateringPackage::class);
    }
}