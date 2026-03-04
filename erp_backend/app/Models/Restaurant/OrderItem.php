<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $table = 'restaurant_order_items';

    protected $fillable = ['restaurant_order_id', 'menu_item_id', 'quantity', 'price', 'notes', 'status'];

    protected $casts = ['price' => 'decimal:2'];

    public function order() { return $this->belongsTo(Order::class, 'restaurant_order_id'); }
    public function menuItem() { return $this->belongsTo(MenuItem::class); }
}
