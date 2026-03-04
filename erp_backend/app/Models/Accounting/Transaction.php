<?php

namespace App\Models\Accounting;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'account_id', 'type', 'amount', 'description',
        'reference_type', 'reference_id', 'date', 'created_by',
    ];

    protected $casts = ['amount' => 'decimal:2', 'date' => 'date'];

    public function account() { return $this->belongsTo(Account::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
}
