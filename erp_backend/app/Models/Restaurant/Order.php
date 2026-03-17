<?php

namespace App\Models\Restaurant;

use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'restaurant_orders';

    protected $fillable = [
        'table_id', 'customer_name', 'order_type', 'status',
        'subtotal', 'tax', 'discount', 'total', 'notes',
        'business_id', 'created_by',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2', 'tax' => 'decimal:2',
        'discount' => 'decimal:2', 'total' => 'decimal:2',
    ];

    public function business() { return $this->belongsTo(Business::class); }
    public function table() { return $this->belongsTo(Table::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
    public function items() { return $this->hasMany(OrderItem::class, 'restaurant_order_id'); }
}
