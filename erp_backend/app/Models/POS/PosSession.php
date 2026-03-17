<?php

namespace App\Models\POS;

use App\Models\User;
use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'opened_at', 'closed_at', 'opening_balance',
        'closing_balance', 'total_sales', 'status', 'business_id',
    ];

    protected $casts = [
        'opened_at' => 'datetime', 'closed_at' => 'datetime',
        'opening_balance' => 'decimal:2', 'closing_balance' => 'decimal:2',
        'total_sales' => 'decimal:2',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function business() { return $this->belongsTo(Business::class); }
    public function transactions() { return $this->hasMany(PosTransaction::class); }
}
