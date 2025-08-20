<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\GroupModel;
use App\Models\ClassModel;
use App\Models\SessionModel;
use App\Models\SubjectModel;
use App\Models\UserProfile;
use App\Models\Attendance;
use App\Models\User;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Writer;

class QrController extends Controller
{
    private function getOptions()
    {
        $teacherTypeId = 1; // hardcoded teacher user_type_id

        $groups = GroupModel::all();
        $classes = ClassModel::all();
        $sessions = SessionModel::all();
        $subjects = SubjectModel::all();

        $teachers = UserProfile::join('users', 'user_profiles.user_id', '=', 'users.id')
            ->where('user_profiles.user_type_id', $teacherTypeId)
            ->select('users.id', 'users.username')
            ->get();

        return compact('groups', 'classes', 'sessions', 'subjects', 'teachers');
    }

    public function index()
    {
        $options = $this->getOptions();

        // Check for open attendance session (attendant_status = 'yes' means open)
        $openAttendance = Attendance::where('attendant_status', 'yes')->latest()->first();

        if ($openAttendance) {
            // Get app domain from config/app.php or .env APP_URL
            $domain = config('app.url');

            // Build full URL for QR code scanning route
            $fullUrl = rtrim($domain, '/') . '/scanQR/' . $openAttendance->qr_key;

            // Generate QR SVG for full URL
            $renderer = new ImageRenderer(
                new RendererStyle(300),
                new SvgImageBackEnd()
            );
            $writer = new Writer($renderer);
            $svgString = $writer->writeString($fullUrl);

            // Prepare selected data to pre-fill form
            $selected = [
                'group' => $openAttendance->group_name_id,
                'class' => $openAttendance->class_id,
                'subject' => $openAttendance->subject_id,
                'session' => $openAttendance->academic_session_id,
                'teacher' => $openAttendance->user_profile_id ? UserProfile::find($openAttendance->user_profile_id)->user_id : null,
            ];

            return view('qr.index', array_merge($options, [
                'qrCodeSvg' => $svgString,
                'text' => $fullUrl,  // pass full URL here, not just qr_key
                'selected' => $selected,
                'openAttendance' => $openAttendance,
            ]));
        }

        // No open session, just show form empty
        return view('qr.index', $options);
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'group' => 'required|exists:group_name,id',
            'class' => 'required|exists:classes,id',
            'subject' => 'required|exists:subjects,id',
            'session' => 'required|exists:academic_sessions,id',
            'teacher' => 'required|exists:users,id',
        ]);

        // Prevent creating new QR if there's an open session (attendant_status = 'yes')
        $existingOpen = Attendance::where('attendant_status', 'yes')->first();
        if ($existingOpen) {
            return redirect()->route('qr.index')->withErrors(['error' => 'You already have an open QR session. Please close it before creating a new one.']);
        }

        // Find user_profile_id for the selected teacher user id
        $userProfileId = UserProfile::where('user_id', $data['teacher'])->value('id');
        if (!$userProfileId) {
            return back()->withErrors(['teacher' => 'Teacher profile not found']);
        }

        // Generate random 16-character alphanumeric string (hex) for qr_key
        $qrKey = bin2hex(random_bytes(8)); // 16 chars

        // Create attendance record
        $attendance = Attendance::create([
            'datetime' => now(),
            'attendant_status' => 'yes', // 'yes' means open
            'qr_key' => $qrKey,
            'academic_session_id' => $data['session'],
            'user_profile_id' => $userProfileId,
            'class_id' => $data['class'],
            'group_name_id' => $data['group'],
            'subject_id' => $data['subject'],
        ]);

        // Get your app domain from config/app.php or .env APP_URL
        $domain = config('app.url');

        // Build full URL for QR code scanning route
        $fullUrl = rtrim($domain, '/') . '/scanQR/' . $qrKey;

        // Generate QR code SVG for the full URL
        $renderer = new ImageRenderer(
            new RendererStyle(300),
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        $svgString = $writer->writeString($fullUrl);

        $options = $this->getOptions();

        return view('qr.index', array_merge($options, [
            'qrCodeSvg' => $svgString,
            'text' => $fullUrl, // show full URL text as well
            'selected' => $data,
            'openAttendance' => $attendance,
        ]));
    }



    // New method to close attendance session by setting attendant_status to 'no'
    public function closeSession(Request $request)
    {
        $openAttendance = Attendance::where('attendant_status', 'yes')
            ->orderBy('datetime', 'desc')
            ->first();

        if ($openAttendance) {
            $openAttendance->attendant_status = 'no'; // mark as closed
            $openAttendance->save();
        }

        return redirect()->route('qr.index')->with('success', 'QR session closed successfully.');
    }
}
