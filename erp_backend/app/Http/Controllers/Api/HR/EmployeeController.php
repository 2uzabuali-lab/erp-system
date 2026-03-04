<?php

namespace App\Http\Controllers\Api\HR;

use App\Http\Controllers\Controller;
use App\Models\HR\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('user');
        if ($request->business_id) $query->where('business_id', $request->business_id);
        if ($request->status) $query->where('status', $request->status);
        if ($request->department) $query->where('department', $request->department);
        if ($request->search) {
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$request->search}%"));
        }
        return response()->json($query->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'employee_number' => 'required|unique:employees',
            'hire_date' => 'required|date',
            'business_id' => 'required|exists:businesses,id',
        ]);
        return response()->json(Employee::create($request->all()), 201);
    }

    public function show(Employee $employee)
    {
        return response()->json($employee->load(['user', 'attendances', 'leaves', 'payrolls']));
    }

    public function update(Request $request, Employee $employee)
    {
        $employee->update($request->all());
        return response()->json($employee);
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
