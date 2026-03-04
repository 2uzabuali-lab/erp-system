<?php

namespace App\Http\Controllers\Api\University;

use App\Http\Controllers\Controller;
use App\Models\University\Schedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = Schedule::with(['course', 'professor.user', 'semester']);
        if ($request->professor_id) $query->where('professor_id', $request->professor_id);
        if ($request->semester_id) $query->where('semester_id', $request->semester_id);
        return response()->json($query->paginate(50));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'professor_id' => 'required|exists:professors,id',
            'semester_id' => 'required|exists:semesters,id',
            'day_of_week' => 'required|in:sunday,monday,tuesday,wednesday,thursday,friday,saturday',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);
        return response()->json(Schedule::create($request->all()), 201);
    }

    public function show(Schedule $schedule)
    {
        return response()->json($schedule->load(['course', 'professor.user', 'semester']));
    }

    public function update(Request $request, Schedule $schedule)
    {
        $schedule->update($request->all());
        return response()->json($schedule);
    }

    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
