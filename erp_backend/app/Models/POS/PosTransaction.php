<?php

namespace App\Models\POS;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'pos_session_id', 'items', 'subtotal', 'tax', 'discount',
        'total', 'payment_method', 'customer_name', 'notes',
    ];

    protected $casts = [
        'items' => 'array',
        'subtotal' => 'decimal:2', 'tax' => 'decimal:2',
        'discount' => 'decimal:2', 'total' => 'decimal:2',
    ];

    public function session() { return $this->belongsTo(PosSession::class, 'pos_session_id'); }
}
