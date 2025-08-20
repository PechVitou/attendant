<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendantDetailController extends Controller
{
    public function show($id)
    {
        $attendance = Attendance::with([
            'academicSession',
            'groupName',
            'class',
            'subject',
            'teacher',
            'userProfiles.user'  // eager load userProfiles and their user relation
        ])->findOrFail($id);

        return view('attendant.attendant', compact('attendance'));
    }
    public function update(Request $request, $profileId)
    {
        $request->validate([
            'permission' => 'required|in:yes,no',
            'status' => 'required|in:present,absent,late',
        ]);

        // Update pivot table
        DB::table('attendance_user_profile')
            ->where('user_profile_id', $profileId)
            ->update([
                'permission' => $request->permission,
                'status' => $request->status,
                'updated_at' => now(),
            ]);

        // Find the attendance_id related to this user_profile_id
        $attendanceId = DB::table('attendance_user_profile')
            ->where('user_profile_id', $profileId)
            ->value('attendance_id');

        // Redirect back to the attendance detail page with success message
        return redirect()->route('attendant.detail', ['id' => $attendanceId])
            ->with('success', 'Attendance user updated successfully.');
    }
}
