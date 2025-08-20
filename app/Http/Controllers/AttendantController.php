<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\GroupModel;
use App\Models\SubjectModel;
use Illuminate\Http\Request;

class AttendantController extends Controller
{
    // Basic listing without filters
    public function list(Request $request)
    {
        $query = Attendance::with(['academicSession', 'groupName', 'class', 'subject', 'teacher.user']);

        if ($request->filled('group')) {
            $query->where('group_name_id', $request->group);
        }
        if ($request->filled('subject')) {
            $query->where('subject_id', $request->subject);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('datetime', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('datetime', '<=', $request->to_date);
        }

        $attendances = $query->orderBy('datetime', 'desc')->paginate(20);

        // Load all data for dropdown selects in the modal
        $groups = GroupModel::all();
        $subjects = SubjectModel::all();

        // Add these models as well:
        $sessions = \App\Models\SessionModel::all();  // adjust model namespace
        $classes = \App\Models\ClassModel::all();
        $teachers = \App\Models\UserProfile::with('user')->get();

        return view('attendant.list', compact('attendances', 'groups', 'subjects', 'sessions', 'classes', 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $attendance = Attendance::findOrFail($id);

        // Validate incoming request data (adjust fields as per your model)
        $validated = $request->validate([
            'datetime' => 'required|date',
            'qr_key' => 'required|string|max:255',
            'academic_session_id' => 'nullable|integer',
            'group_name_id' => 'nullable|integer',
            'class_id' => 'nullable|integer',
            'subject_id' => 'nullable|integer',
            'teacher_id' => 'nullable|integer',
            'attendant_status' => 'required|string|in:yes,no',
        ]);

        $attendance->update($validated);

        return redirect()->route('attendant.list')->with('success', 'Attendance updated successfully.');
    }

    // Delete attendance record
    public function destroy($id)
    {
        $attendance = Attendance::findOrFail($id);
        $attendance->delete();

        return redirect()->route('attendant.list')->with('success', 'Attendance deleted successfully.');
    }
}