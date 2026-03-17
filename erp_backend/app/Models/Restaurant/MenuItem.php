<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'menu_category_id', 'price', 'description', 'image',
        'is_available', 'preparation_time', 'calories',
    ];

    protected $casts = ['price' => 'decimal:2', 'is_available' => 'boolean'];

    public function category() { return $this->belongsTo(MenuCategory::class, 'menu_category_id'); }
    public function orderItems() { return $this->hasMany(OrderItem::class); }
}
