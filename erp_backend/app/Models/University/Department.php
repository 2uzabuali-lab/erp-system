<?php

namespace App\Models\University;

use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'description', 'business_id'];

    public function business() { return $this->belongsTo(Business::class); }
    public function courses() { return $this->hasMany(Course::class); }
    public function professors() { return $this->hasMany(Professor::class); }
    public function students() { return $this->hasMany(Student::class); }
}
