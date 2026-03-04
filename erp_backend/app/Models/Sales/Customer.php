<?php

namespace App\Models\Sales;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'address', 'city', 'tax_number', 'notes', 'business_id'];

    public function business() { return $this->belongsTo(Business::class); }
    public function sales() { return $this->hasMany(Sale::class); }
}
