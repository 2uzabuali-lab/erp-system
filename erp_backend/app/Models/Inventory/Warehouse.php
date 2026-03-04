<?php

namespace App\Models\Inventory;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warehouse extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'location', 'phone', 'manager_name', 'is_active', 'business_id'];

    protected $casts = ['is_active' => 'boolean'];

    public function business() { return $this->belongsTo(Business::class); }
    public function inventories() { return $this->hasMany(Inventory::class); }
}
