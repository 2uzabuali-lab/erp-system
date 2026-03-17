<?php

namespace App\Models\Delivery;

use App\Models\User;
use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'vehicle_type', 'vehicle_number', 'license_number',
        'is_available', 'current_latitude', 'current_longitude', 'business_id',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'current_latitude' => 'decimal:8',
        'current_longitude' => 'decimal:8',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function business() { return $this->belongsTo(Business::class); }
    public function shipments() { return $this->hasMany(Shipment::class); }
}
