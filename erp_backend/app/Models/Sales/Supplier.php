<?php

namespace App\Models\Sales;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'email', 'phone', 'address', 'city', 'tax_number', 'notes', 'business_id'];

    public function business() { return $this->belongsTo(Business::class); }
    public function purchases() { return $this->hasMany(Purchase::class); }
}
