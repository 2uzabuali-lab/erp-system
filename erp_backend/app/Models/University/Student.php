<?php

namespace App\Models\University;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'student_number', 'department_id', 'enrollment_date', 'gpa', 'level'];

    protected $casts = ['enrollment_date' => 'date', 'gpa' => 'decimal:2'];

    public function user() { return $this->belongsTo(User::class); }
    public function department() { return $this->belongsTo(Department::class); }
    public function enrollments() { return $this->hasMany(Enrollment::class); }
}
