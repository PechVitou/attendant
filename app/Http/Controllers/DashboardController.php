<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\GroupModel;
use App\Models\SubjectModel;
use App\Models\SessionModel;
use App\Models\ClassModel;
use App\Models\UserProfile;

class DashboardController extends Controller
{
    public function list(Request $request)
    {
        $attendances = Attendance::with(['academicSession', 'groupName', 'class', 'subject', 'teacher.user'])
            ->orderBy('created_at', 'desc')
            ->limit(8)
            ->get();

        // Total students count
        $totalStudents = UserProfile::count();

        // All groups
        $groups = GroupModel::all();

        // Other data (optional)
        $subjects = SubjectModel::all();
        $sessions = SessionModel::all();
        $classes = ClassModel::all();
        $teachers = UserProfile::with('user')->get();

        return view('dashboard', compact(
            'attendances',
            'totalStudents',
            'groups',
            'subjects',
            'sessions',
            'classes',
            'teachers'
        ));
    }
}