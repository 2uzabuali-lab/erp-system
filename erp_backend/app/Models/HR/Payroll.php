<?php

namespace App\Models\HR;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'month', 'year', 'basic_salary', 'allowances',
        'deductions', 'overtime', 'net_salary', 'status', 'paid_date',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2', 'allowances' => 'decimal:2',
        'deductions' => 'decimal:2', 'overtime' => 'decimal:2',
        'net_salary' => 'decimal:2', 'paid_date' => 'date',
    ];

    public function employee() { return $this->belongsTo(Employee::class); }
}
