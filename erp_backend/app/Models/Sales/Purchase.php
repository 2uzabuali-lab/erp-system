<?php

namespace App\Models\Sales;

use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_number', 'supplier_id', 'subtotal', 'tax', 'discount',
        'total', 'status', 'payment_method', 'payment_status', 'notes',
        'due_date', 'business_id', 'created_by',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2', 'tax' => 'decimal:2',
        'discount' => 'decimal:2', 'total' => 'decimal:2',
        'due_date' => 'date',
    ];

    public function supplier() { return $this->belongsTo(Supplier::class); }
    public function business() { return $this->belongsTo(Business::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
    public function items() { return $this->hasMany(PurchaseItem::class); }
}
