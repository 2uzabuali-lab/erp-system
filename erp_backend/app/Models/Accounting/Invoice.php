<?php

namespace App\Models\Accounting;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number', 'type', 'reference_type', 'reference_id',
        'subtotal', 'tax', 'total', 'status', 'due_date', 'paid_date',
        'notes', 'business_id',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2', 'tax' => 'decimal:2', 'total' => 'decimal:2',
        'due_date' => 'date', 'paid_date' => 'date',
    ];

    public function business() { return $this->belongsTo(Business::class); }
}
