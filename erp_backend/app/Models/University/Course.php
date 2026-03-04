<?php

namespace App\Models\University;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'code', 'department_id', 'credits', 'description', 'max_students'];

    public function department() { return $this->belongsTo(Department::class); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }
    public function schedules() { return $this->hasMany(Schedule::class); }
}
