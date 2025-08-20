<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class ScanQrController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $userProfile = DB::table('user_profiles')->where('user_id', $user->id)->first();

        $checkedAttendances = collect();

        if ($userProfile) {
            $checkedAttendances = DB::table('attendance_user_profile as aup')
                ->join('attendances as a', 'aup.attendance_id', '=', 'a.id')
                ->join('academic_sessions as s', 'a.academic_session_id', '=', 's.id')
                ->join('classes as c', 'a.class_id', '=', 'c.id')
                ->join('subjects as sub', 'a.subject_id', '=', 'sub.id')
                ->join('group_name as g', 'a.group_name_id', '=', 'g.id')
                ->where('aup.user_profile_id', $userProfile->id)
                ->select(
                    's.session_name',
                    'c.class_name',
                    'sub.subject_name',
                    'g.group_name',
                    'a.datetime'
                )
                ->orderBy('a.datetime', 'desc')
                ->limit(3)
                ->get();
        }

        return view('scanQr.index', compact('checkedAttendances'));
    }

    public function check(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',
        ]);

        $attendance = DB::table('attendances')
            ->where('qr_key', $request->qr_code)
            ->where('attendant_status', 'yes')
            ->first();

        if (!$attendance) {
            return back()->withErrors(['qr_code' => 'Invalid QR Code or Attendance not allowed.']);
        }

        $user = Auth::user();

        $userProfile = DB::table('user_profiles')->where('user_id', $user->id)->first();

        if (!$userProfile) {
            return back()->withErrors(['qr_code' => 'User profile not found for logged-in user.']);
        }

        $userProfileId = $userProfile->id;

        $exists = DB::table('attendance_user_profile')
            ->where('attendance_id', $attendance->id)
            ->where('user_profile_id', $userProfileId)
            ->exists();

        if ($exists) {
            return back()->withErrors(['qr_code' => 'You have already been recorded for this attendance.']);
        }

        DB::table('attendance_user_profile')->insert([
            'attendance_id'   => $attendance->id,
            'user_profile_id' => $userProfileId,
            'permission'      => 'no',
            'status'          => 'present',
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return back()->with('success', 'Attendance recorded successfully.');
    }

    public function checkByRoute($qr_key)
    {
        // Reuse the same check logic but based on the URL parameter
        $attendance = DB::table('attendances')
            ->where('qr_key', $qr_key)
            ->where('attendant_status', 'yes')
            ->first();

        if (!$attendance) {
            return redirect()->route('scanQR')->withErrors(['qr_code' => 'Invalid QR Code or Attendance not allowed.']);
        }

        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login'); // Or any guest handling
        }

        $userProfile = DB::table('user_profiles')->where('user_id', $user->id)->first();

        if (!$userProfile) {
            return redirect()->route('scanQR')->withErrors(['qr_code' => 'User profile not found for logged-in user.']);
        }

        $userProfileId = $userProfile->id;

        $exists = DB::table('attendance_user_profile')
            ->where('attendance_id', $attendance->id)
            ->where('user_profile_id', $userProfileId)
            ->exists();

        if ($exists) {
            return redirect()->route('scanQR')->withErrors(['qr_code' => 'You have already been recorded for this attendance.']);
        }

        DB::table('attendance_user_profile')->insert([
            'attendance_id'   => $attendance->id,
            'user_profile_id' => $userProfileId,
            'permission'      => 'no',
            'status'          => 'present',
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);

        return redirect()->route('scanQR')->with('success', 'Attendance recorded successfully.');
    }
}
