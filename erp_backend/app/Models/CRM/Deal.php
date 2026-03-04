<?php

namespace App\Models\CRM;

use App\Models\Business;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deal extends Model
{
    use HasFactory;

    protected $fillable = [
        'contact_id', 'title', 'value', 'stage', 'probability',
        'expected_close_date', 'assigned_to', 'notes', 'business_id',
    ];

    protected $casts = ['value' => 'decimal:2', 'probability' => 'integer', 'expected_close_date' => 'date'];

    public function contact() { return $this->belongsTo(Contact::class); }
    public function assignedTo() { return $this->belongsTo(User::class, 'assigned_to'); }
    public function business() { return $this->belongsTo(Business::class); }
}
