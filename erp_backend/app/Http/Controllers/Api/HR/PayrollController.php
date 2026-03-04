<?php

namespace App\Http\Controllers\Api\HR;

use App\Http\Controllers\Controller;
use App\Models\HR\Payroll;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $query = Payroll::with('employee.user');
        if ($request->employee_id) $query->where('employee_id', $request->employee_id);
        if ($request->month) $query->where('month', $request->month);
        if ($request->year) $query->where('year', $request->year);
        if ($request->status) $query->where('status', $request->status);
        return response()->json($query->orderByDesc('year')->orderByDesc('month')->paginate(20));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer',
            'basic_salary' => 'required|numeric|min:0',
        ]);

        $data = $request->all();
        $data['net_salary'] = ($data['basic_salary'] + ($data['allowances'] ?? 0) + ($data['overtime'] ?? 0)) - ($data['deductions'] ?? 0);

        return response()->json(Payroll::create($data), 201);
    }

    public function show(Payroll $payroll)
    {
        return response()->json($payroll->load('employee.user'));
    }

    public function update(Request $request, Payroll $payroll)
    {
        $payroll->update($request->all());
        if ($request->has('basic_salary') || $request->has('allowances') || $request->has('deductions') || $request->has('overtime')) {
            $payroll->update([
                'net_salary' => ($payroll->basic_salary + $payroll->allowances + $payroll->overtime) - $payroll->deductions,
            ]);
        }
        return response()->json($payroll);
    }

    public function approve(Payroll $payroll)
    {
        $payroll->update(['status' => 'approved']);
        return response()->json($payroll);
    }

    public function markPaid(Payroll $payroll)
    {
        $payroll->update(['status' => 'paid', 'paid_date' => today()]);
        return response()->json($payroll);
    }

    public function destroy(Payroll $payroll)
    {
        $payroll->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
