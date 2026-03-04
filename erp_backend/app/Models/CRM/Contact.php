<?php

namespace App\Models\CRM;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'company', 'position',
        'source', 'status', 'notes', 'business_id',
    ];

    public function business() { return $this->belongsTo(Business::class); }
    public function deals() { return $this->hasMany(Deal::class); }
    public function activities() { return $this->hasMany(Activity::class); }
}
