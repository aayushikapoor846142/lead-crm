<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSalaryRequest;
use App\Http\Requests\UpdateSalaryRequest;
use App\Models\Salary;
use App\Models\User;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index(Request $request)
    {
        $query = Salary::with('user');
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('month') && $request->month != '') {
            $query->where('month', $request->month);
        }
        
        if ($request->has('year') && $request->year != '') {
            $query->where('year', $request->year);
        }
        
        $salaries = $query->orderBy('year', 'desc')->orderBy('month', 'desc')->get();
        return view('salaries.index', compact('salaries'));
    }

    public function create()
    {
        $users = User::where('is_active', true)->orderBy('name')->get();
        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        $years = range(date('Y'), date('Y') - 5);
        
        return view('salaries.create', compact('users', 'months', 'years'));
    }

    public function store(StoreSalaryRequest $request)
    {
        Salary::create($request->validated());
        return redirect()->route('salaries.index')->with('success', 'Salary record created successfully');
    }

    public function edit(Salary $salary)
    {
        $users = User::where('is_active', true)->orderBy('name')->get();
        $months = [
            'January', 'February', 'March', 'April', 'May', 'June',
            'July', 'August', 'September', 'October', 'November', 'December'
        ];
        $years = range(date('Y'), date('Y') - 5);
        
        return view('salaries.edit', compact('salary', 'users', 'months', 'years'));
    }

    public function update(UpdateSalaryRequest $request, Salary $salary)
    {
        $salary->update($request->validated());
        return redirect()->route('salaries.index')->with('success', 'Salary record updated successfully');
    }

    public function destroy(Salary $salary)
    {
        $salary->delete();
        return redirect()->route('salaries.index')->with('success', 'Salary record deleted successfully');
    }
}
