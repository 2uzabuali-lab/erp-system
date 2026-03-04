<?php

namespace App\Http\Controllers\Api\HR;

use App\Http\Controllers\Controller;
use App\Models\HR\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('employee.user');
        if ($request->employee_id) $query->where('employee_id', $request->employee_id);
        if ($request->date) $query->whereDate('date', $request->date);
        if ($request->from) $query->whereDate('date', '>=', $request->from);
        if ($request->to) $query->whereDate('date', '<=', $request->to);
        return response()->json($query->orderByDesc('date')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
        ]);
        return response()->json(Attendance::create($request->all()), 201);
    }

    public function checkIn(Request $request)
    {
        $request->validate(['employee_id' => 'required|exists:employees,id']);
        $attendance = Attendance::firstOrCreate(
            ['employee_id' => $request->employee_id, 'date' => today()],
            ['check_in' => now(), 'status' => 'present']
        );
        return response()->json($attendance);
    }

    public function checkOut(Request $request)
    {
        $request->validate(['employee_id' => 'required|exists:employees,id']);
        $attendance = Attendance::where('employee_id', $request->employee_id)
            ->whereDate('date', today())->firstOrFail();
        $attendance->update(['check_out' => now()]);
        return response()->json($attendance);
    }

    public function update(Request $request, Attendance $attendance)
    {
        $attendance->update($request->all());
        return response()->json($attendance);
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
