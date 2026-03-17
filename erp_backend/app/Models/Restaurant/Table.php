<?php

namespace App\Models\Restaurant;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    protected $table = 'restaurant_tables';

    protected $fillable = ['number', 'seats', 'status', 'floor', 'business_id'];

    public function business() { return $this->belongsTo(Business::class); }
    public function orders() { return $this->hasMany(Order::class); }
    public function reservations() { return $this->hasMany(Reservation::class); }
}
