<?php

namespace App\Http\Controllers\Api\HR;

use App\Http\Controllers\Controller;
use App\Models\HR\Leave;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $query = Leave::with('employee.user');
        if ($request->employee_id) $query->where('employee_id', $request->employee_id);
        if ($request->status) $query->where('status', $request->status);
        return response()->json($query->orderByDesc('created_at')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'type' => 'required|in:annual,sick,personal,unpaid',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);
        return response()->json(Leave::create($request->all()), 201);
    }

    public function show(Leave $leave)
    {
        return response()->json($leave->load('employee.user'));
    }

    public function approve(Request $request, Leave $leave)
    {
        $leave->update(['status' => 'approved', 'approved_by' => $request->user()?->id]);
        return response()->json($leave);
    }

    public function reject(Leave $leave)
    {
        $leave->update(['status' => 'rejected']);
        return response()->json($leave);
    }

    public function destroy(Leave $leave)
    {
        $leave->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
