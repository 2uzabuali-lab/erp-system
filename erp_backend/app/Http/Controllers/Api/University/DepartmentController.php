<?php

namespace App\Http\Controllers\Api\University;

use App\Http\Controllers\Controller;
use App\Models\University\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Department::with('courses');
        if ($request->business_id) $query->where('business_id', $request->business_id);
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(Department::create($request->all()), 201);
    }

    public function show(Department $department)
    {
        return response()->json($department->load(['courses', 'professors', 'students']));
    }

    public function update(Request $request, Department $department)
    {
        $department->update($request->all());
        return response()->json($department);
    }

    public function destroy(Department $department)
    {
        $department->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
