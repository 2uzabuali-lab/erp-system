<?php

namespace App\Models\Delivery;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeliveryZone extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'delivery_fee', 'estimated_time', 'is_active', 'business_id'];

    protected $casts = ['delivery_fee' => 'decimal:2', 'is_active' => 'boolean'];

    public function business() { return $this->belongsTo(Business::class); }
}
