<?php

namespace App\Models\Restaurant;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'description', 'image', 'sort_order', 'is_active', 'business_id'];
    protected $casts = ['is_active' => 'boolean'];

    public function business() { return $this->belongsTo(Business::class); }
    public function menuItems() { return $this->hasMany(MenuItem::class); }
}
