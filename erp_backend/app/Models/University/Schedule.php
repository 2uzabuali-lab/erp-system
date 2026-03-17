<?php

namespace App\Models\University;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $fillable = ['course_id', 'professor_id', 'semester_id', 'day_of_week', 'start_time', 'end_time', 'room'];

    public function course() { return $this->belongsTo(Course::class); }
    public function professor() { return $this->belongsTo(Professor::class); }
    public function semester() { return $this->belongsTo(Semester::class); }
}
