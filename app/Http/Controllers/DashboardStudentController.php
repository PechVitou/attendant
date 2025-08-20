<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardStudentController extends Controller
{
    public function index()
    {
        // Get logged-in student
        $user = Auth::user();

        // Join to get student profile info
        $profile = DB::table('user_profiles')
            ->join('users', 'user_profiles.user_id', '=', 'users.id')
            ->join('user_types', 'user_profiles.user_type_id', '=', 'user_types.id')
            ->where('users.id', $user->id)
            ->select('users.username', 'users.email', 'user_profiles.*', 'user_types.user_type')
            ->first();

        // Count attendance stats
        $presentCount = DB::table('attendance_user_profile')
            ->where('user_profile_id', $profile->id)
            ->where('status', 'present')
            ->count();

        $absentCount = DB::table('attendance_user_profile')
            ->where('user_profile_id', $profile->id)
            ->where('status', 'absent')
            ->count();

        $lateCount = DB::table('attendance_user_profile')
            ->where('user_profile_id', $profile->id)
            ->where('status', 'late')
            ->count();

        // Calculate percentage (optional)
        $totalAttendance = $presentCount + $absentCount + $lateCount;
        $presentPercent = $totalAttendance > 0 ? round(($presentCount / $totalAttendance) * 100) : 0;

        return view('dashboardStudent.index', compact(
            'profile',
            'presentCount',
            'absentCount',
            'lateCount',
            'presentPercent'
        ));
    }
}
