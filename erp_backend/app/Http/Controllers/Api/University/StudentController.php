<?php

namespace App\Http\Controllers\Api\University;

use App\Http\Controllers\Controller;
use App\Models\University\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with(['user', 'department']);
        if ($request->department_id) $query->where('department_id', $request->department_id);
        if ($request->search) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'like', "%{$request->search}%");
            })->orWhere('student_number', 'like', "%{$request->search}%");
        }
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'student_number' => 'required|unique:students',
            'department_id' => 'required|exists:departments,id',
            'enrollment_date' => 'required|date',
        ]);
        return response()->json(Student::create($request->all()), 201);
    }

    public function show(Student $student)
    {
        return response()->json($student->load(['user', 'department', 'enrollments.course']));
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->all());
        return response()->json($student);
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
