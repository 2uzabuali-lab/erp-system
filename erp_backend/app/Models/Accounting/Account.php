<?php

namespace App\Models\Accounting;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'type', 'parent_id', 'balance', 'description', 'is_active', 'business_id'];

    protected $casts = ['balance' => 'decimal:2', 'is_active' => 'boolean'];

    public function business() { return $this->belongsTo(Business::class); }
    public function parent() { return $this->belongsTo(Account::class, 'parent_id'); }
    public function children() { return $this->hasMany(Account::class, 'parent_id'); }
    public function transactions() { return $this->hasMany(Transaction::class); }
}
