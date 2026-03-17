<?php

namespace App\Models\Sales;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'sku', 'barcode', 'product_category_id', 'price', 'cost',
        'description', 'image', 'unit', 'is_active', 'business_id',
    ];

    protected $casts = ['price' => 'decimal:2', 'cost' => 'decimal:2', 'is_active' => 'boolean'];

    public function category() { return $this->belongsTo(ProductCategory::class, 'product_category_id'); }
    public function business() { return $this->belongsTo(Business::class); }
    public function inventories() { return $this->hasMany(\App\Models\Inventory\Inventory::class); }
}
