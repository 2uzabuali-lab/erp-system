<?php

namespace App\Http\Controllers\Api\University;

use App\Http\Controllers\Controller;
use App\Models\University\Semester;
use Illuminate\Http\Request;

class SemesterController extends Controller
{
    public function index(Request $request)
    {
        $query = Semester::query();
        if ($request->business_id) $query->where('business_id', $request->business_id);
        return response()->json($query->orderByDesc('start_date')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(Semester::create($request->all()), 201);
    }

    public function show(Semester $semester)
    {
        return response()->json($semester);
    }

    public function update(Request $request, Semester $semester)
    {
        $semester->update($request->all());
        return response()->json($semester);
    }

    public function destroy(Semester $semester)
    {
        $semester->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
