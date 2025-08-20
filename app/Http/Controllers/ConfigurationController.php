<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\GroupModel;
use App\Models\SessionModel;
use App\Models\SubjectModel;
use Illuminate\Http\Request;

class ConfigurationController extends Controller
{
    public function index()
    {
        // Load existing data to pass to the view
        $classes = ClassModel::all();
        $groups = GroupModel::all();
        $sessions = SessionModel::all();
        $subjects = SubjectModel::all();

        return view('configuration.index', compact('classes', 'groups', 'sessions', 'subjects'));
    }

    public function storeClass(Request $request)
    {
        $request->validate(['class_name' => 'required|string|max:255']);
        ClassModel::create(['class_name' => $request->class_name]);

        return redirect()->back()->with('success', 'Class added successfully');
    }

    public function storeGroup(Request $request)
    {
        $request->validate(['group_name' => 'required|string|max:255']);
        GroupModel::create(['group_name' => $request->group_name]);

        return redirect()->back()->with('success', 'Group added successfully');
    }

    public function storeSession(Request $request)
    {
        $request->validate(['session_name' => 'required|string|max:255']);
        SessionModel::create(['session_name' => $request->session_name]);

        return redirect()->back()->with('success', 'Session added successfully');
    }

    public function storeSubject(Request $request)
    {
        $request->validate(['subject_name' => 'required|string|max:255']);
        SubjectModel::create(['subject_name' => $request->subject_name]);

        return redirect()->back()->with('success', 'Subject added successfully');
    }

    public function deleteClass($id)
    {
        $class = ClassModel::findOrFail($id);
        $class->delete();

        return redirect()->back()->with('success', 'Class deleted successfully');
    }

    public function deleteGroup($id)
    {
        $group = GroupModel::findOrFail($id);
        $group->delete();

        return redirect()->back()->with('success', 'Group deleted successfully');
    }

    public function deleteSession($id)
    {
        $session = SessionModel::findOrFail($id);
        $session->delete();

        return redirect()->back()->with('success', 'Session deleted successfully');
    }

    public function deleteSubject($id)
    {
        $subject = SubjectModel::findOrFail($id);
        $subject->delete();

        return redirect()->back()->with('success', 'Subject deleted successfully');
    }

    public function updateClass(Request $request, $id)
    {
        $request->validate(['class_name' => 'required|string|max:255']);
        $class = ClassModel::findOrFail($id);
        $class->class_name = $request->class_name;
        $class->save();
    
        return redirect()->back()->with('success', 'Class updated successfully');
    }
    
    public function updateGroup(Request $request, $id)
    {
        $request->validate(['group_name' => 'required|string|max:255']);
        $group = GroupModel::findOrFail($id);
        $group->group_name = $request->group_name;
        $group->save();
    
        return redirect()->back()->with('success', 'Group updated successfully');
    }
    
    public function updateSession(Request $request, $id)
    {
        $request->validate(['session_name' => 'required|string|max:255']);
        $session = SessionModel::findOrFail($id);
        $session->session_name = $request->session_name;
        $session->save();
    
        return redirect()->back()->with('success', 'Session updated successfully');
    }
    
    public function updateSubject(Request $request, $id)
    {
        $request->validate(['subject_name' => 'required|string|max:255']);
        $subject = SubjectModel::findOrFail($id);
        $subject->subject_name = $request->subject_name;
        $subject->save();
    
        return redirect()->back()->with('success', 'Subject updated successfully');
    }
    
}