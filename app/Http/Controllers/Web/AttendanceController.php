<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAttendanceRequest;
use App\Http\Requests\UpdateAttendanceRequest;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('user');
        
        if ($request->has('date') && $request->date != '') {
            $query->whereDate('date', $request->date);
        }
        
        if ($request->has('user_id') && $request->user_id != '') {
            $query->where('user_id', $request->user_id);
        }
        
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        
        $attendances = $query->orderBy('date', 'desc')->orderBy('check_in', 'desc')->get();
        $users = User::where('is_active', true)->orderBy('name')->get();
        
        return view('attendances.index', compact('attendances', 'users'));
    }

    public function create()
    {
        $users = User::where('is_active', true)->orderBy('name')->get();
        return view('attendances.create', compact('users'));
    }

    public function store(StoreAttendanceRequest $request)
    {
        Attendance::create($request->validated());
        return redirect()->route('attendances.index')->with('success', 'Attendance record created successfully');
    }

    public function edit(Attendance $attendance)
    {
        $users = User::where('is_active', true)->orderBy('name')->get();
        return view('attendances.edit', compact('attendance', 'users'));
    }

    public function update(UpdateAttendanceRequest $request, Attendance $attendance)
    {
        $data = $request->validated();
        
        // Clean up time fields - remove if empty or invalid
        if (isset($data['check_in'])) {
            $data['check_in'] = trim($data['check_in']);
            if (empty($data['check_in']) || $data['check_in'] === ':' || !preg_match('/^\d{2}:\d{2}$/', $data['check_in'])) {
                unset($data['check_in']);
            }
        }
        
        if (isset($data['check_out'])) {
            $data['check_out'] = trim($data['check_out']);
            if (empty($data['check_out']) || $data['check_out'] === ':' || !preg_match('/^\d{2}:\d{2}$/', $data['check_out'])) {
                unset($data['check_out']);
            }
        }
        
        $attendance->update($data);
        return redirect()->route('attendances.index')->with('success', 'Attendance record updated successfully');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('attendances.index')->with('success', 'Attendance record deleted successfully');
    }

    public function checkIn(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $today = now()->toDateString();
        
        $attendance = Attendance::firstOrCreate(
            [
                'user_id' => $request->user_id,
                'date' => $today,
            ],
            [
                'check_in' => now()->format('H:i'),
                'status' => 'present',
            ]
        );

        if ($attendance->wasRecentlyCreated) {
            return back()->with('success', 'Checked in successfully');
        }

        return back()->with('error', 'Already checked in today');
    }

    public function checkOut(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $today = now()->toDateString();
        
        $attendance = Attendance::where('user_id', $request->user_id)
            ->where('date', $today)
            ->first();

        if ($attendance && !$attendance->check_out) {
            $attendance->update(['check_out' => now()->format('H:i')]);
            return back()->with('success', 'Checked out successfully');
        }

        return back()->with('error', 'No check-in record found or already checked out');
    }
}
