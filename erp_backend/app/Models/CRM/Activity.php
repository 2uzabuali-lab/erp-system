<?php

namespace App\Models\CRM;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = ['contact_id', 'type', 'title', 'description', 'date', 'created_by'];

    protected $casts = ['date' => 'datetime'];

    public function contact() { return $this->belongsTo(Contact::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
}
