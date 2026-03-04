<?php

namespace App\Models\Restaurant;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_id', 'customer_name', 'customer_phone', 'date',
        'time', 'guests', 'status', 'notes', 'business_id',
    ];

    protected $casts = ['date' => 'date'];

    public function table() { return $this->belongsTo(Table::class); }
}
