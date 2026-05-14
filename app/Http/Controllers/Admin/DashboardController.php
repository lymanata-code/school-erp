<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Company;
use App\Models\Staff;
use App\Models\Student;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'totalCompanies' => Company::count(),
            'totalBranches' => Branch::count(),
            'totalStudents' => Student::count(),
            'totalStaff' => Staff::count(),
            'totalUsers' => User::count(),
        ]);
    }
}
