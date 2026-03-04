<?php

namespace App\Http\Controllers\Api\University;

use App\Http\Controllers\Controller;
use App\Models\University\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $query = Course::with('department');
        if ($request->department_id) $query->where('department_id', $request->department_id);
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:courses',
            'department_id' => 'required|exists:departments,id',
            'credits' => 'nullable|integer',
        ]);
        return response()->json(Course::create($request->all()), 201);
    }

    public function show(Course $course)
    {
        return response()->json($course->load(['department', 'enrollments', 'schedules']));
    }

    public function update(Request $request, Course $course)
    {
        $course->update($request->all());
        return response()->json($course);
    }

    public function destroy(Course $course)
    {
        $course->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
