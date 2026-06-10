<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSalaryRequest;
use App\Http\Requests\UpdateSalaryRequest;
use App\Models\Salary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Salary::with('user');
        
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        if ($request->has('month')) {
            $query->where('month', $request->month);
        }
        
        if ($request->has('year')) {
            $query->where('year', $request->year);
        }
        
        $salaries = $query->orderBy('year', 'desc')->orderBy('month', 'desc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $salaries
        ]);
    }

    public function store(StoreSalaryRequest $request): JsonResponse
    {
        $salary = Salary::create($request->validated());
        $salary->load('user');
        
        return response()->json([
            'success' => true,
            'message' => 'Salary record created successfully',
            'data' => $salary
        ], 201);
    }

    public function show(Salary $salary): JsonResponse
    {
        $salary->load('user');
        
        return response()->json([
            'success' => true,
            'data' => $salary
        ]);
    }

    public function update(UpdateSalaryRequest $request, Salary $salary): JsonResponse
    {
        $salary->update($request->validated());
        $salary->load('user');
        
        return response()->json([
            'success' => true,
            'message' => 'Salary record updated successfully',
            'data' => $salary
        ]);
    }

    public function destroy(Salary $salary): JsonResponse
    {
        $salary->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Salary record deleted successfully'
        ]);
    }
}
