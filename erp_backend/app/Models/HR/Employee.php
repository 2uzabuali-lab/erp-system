<?php

namespace App\Models\HR;

use App\Models\User;
use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'employee_number', 'department', 'position', 'salary',
        'hire_date', 'contract_type', 'status', 'business_id',
    ];

    protected $casts = ['salary' => 'decimal:2', 'hire_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function business() { return $this->belongsTo(Business::class); }
    public function attendances() { return $this->hasMany(Attendance::class); }
    public function leaves() { return $this->hasMany(Leave::class); }
    public function payrolls() { return $this->hasMany(Payroll::class); }
}
