<?php

namespace App\Http\Controllers;

use App\Models\Salary;
use App\Models\Employee;
use App\Models\Expense;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index()
    {
        $salaries = Salary::with('employee')->latest()->paginate(10);
        return view('salary.index', compact('salaries'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'Active')->get();
        return view('salary.create', compact('employees'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'month' => 'required',
            'year' => 'required',
            'working_days' => 'required|numeric',
            'total_salary' => 'required|numeric',
        ]);

        $salary = Salary::create($request->all());

        if ($request->paid_status == 'Paid') {
            Expense::create([
                'title' => 'Salary Payment - ' . $salary->employee->name . ' (' . $request->month . '/' . $request->year . ')',
                'amount' => $salary->total_salary,
                'date' => date('Y-m-d'),
                'category' => 'Business Expenses',
                'sub_category' => 'Staff salary'
            ]);
        }

        return redirect()->route('salary.index')->with('success', 'Salary record created successfully.');
    }

    public function destroy(Salary $salary)
    {
        $salary->delete();
        return redirect()->route('salary.index')->with('success', 'Salary record deleted successfully.');
    }
}
