<?php

namespace App\Models\Delivery;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'tracking_number', 'driver_id', 'delivery_zone_id', 'customer_name',
        'customer_phone', 'pickup_address', 'delivery_address', 'status',
        'estimated_delivery', 'actual_delivery', 'delivery_fee', 'notes', 'business_id',
    ];

    protected $casts = [
        'estimated_delivery' => 'datetime',
        'actual_delivery' => 'datetime',
        'delivery_fee' => 'decimal:2',
    ];

    public function driver() { return $this->belongsTo(Driver::class); }
    public function zone() { return $this->belongsTo(DeliveryZone::class, 'delivery_zone_id'); }
    public function business() { return $this->belongsTo(Business::class); }
}
