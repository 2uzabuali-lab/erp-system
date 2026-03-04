<?php

namespace App\Http\Controllers\Api\University;

use App\Http\Controllers\Controller;
use App\Models\University\Professor;
use Illuminate\Http\Request;

class ProfessorController extends Controller
{
    public function index(Request $request)
    {
        $query = Professor::with(['user', 'department']);
        if ($request->department_id) $query->where('department_id', $request->department_id);
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'department_id' => 'required|exists:departments,id',
        ]);
        return response()->json(Professor::create($request->all()), 201);
    }

    public function show(Professor $professor)
    {
        return response()->json($professor->load(['user', 'department', 'schedules.course']));
    }

    public function update(Request $request, Professor $professor)
    {
        $professor->update($request->all());
        return response()->json($professor);
    }

    public function destroy(Professor $professor)
    {
        $professor->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
