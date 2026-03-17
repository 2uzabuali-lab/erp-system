<?php

namespace App\Http\Controllers\Api\University;

use App\Http\Controllers\Controller;
use App\Models\University\Enrollment;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Enrollment::with(['student.user', 'course', 'semester']);
        if ($request->student_id) $query->where('student_id', $request->student_id);
        if ($request->course_id) $query->where('course_id', $request->course_id);
        if ($request->semester_id) $query->where('semester_id', $request->semester_id);
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'course_id' => 'required|exists:courses,id',
            'semester_id' => 'required|exists:semesters,id',
        ]);
        return response()->json(Enrollment::create($request->all()), 201);
    }

    public function show(Enrollment $enrollment)
    {
        return response()->json($enrollment->load(['student.user', 'course', 'semester']));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $enrollment->update($request->all());
        return response()->json($enrollment);
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
