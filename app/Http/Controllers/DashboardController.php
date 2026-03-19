<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();
        $totalPositions = Position::count();
        $totalSalary = Employee::sum('salary');

        $recentEmployees = Employee::with('user')
            ->latest()
            ->take(5)
            ->get();

        $myEmployee = Employee::with('user', 'position.department', 'manager.user')
            ->where('user_id', $user->id)
            ->first();

        return view('dashboard', compact(
            'totalEmployees',
            'totalDepartments',
            'totalPositions',
            'totalSalary',
            'recentEmployees',
            'myEmployee'
        ));
    }
}
