<?php

namespace App\Http\Controllers;

use App\Models\Phone;
use App\Models\UserType;
use App\Models\User;
use App\Models\Address;
use App\Models\GroupModel;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function addStudent()
    {
        $groups = GroupModel::all();
        $userTypes = UserType::all();
        return view('student.addStudent', compact('groups', 'userTypes'));
    }

    // // Show a list of students (index)
    // public function index()
    // {
    //     $groups = GroupModel::all();
    //     // Join users with user_profiles, groups, user_types, and addresses (you can adjust as needed)
    //     $students = UserProfile::with(['user', 'group', 'userType', 'address'])->get();

    //     return view('student.index', compact('students'));
    // }
    public function index()
    {
        $request = request();  // global helper

        $groups = GroupModel::all();

        $query = UserProfile::with(['user.phones', 'group', 'userType', 'address']);

        if ($request->filled('group')) {
            $query->where('group_id', $request->group);
        }

        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->whereHas('user', function ($q) use ($searchTerm) {
                $q->where('username', 'like', '%' . $searchTerm . '%');
            });
        }

        $students = $query->get();

        return view('student.index', compact('students', 'groups'));
    }

    public function edit($id)
    {
        $student = UserProfile::with(['user.phones', 'group', 'userType', 'address'])
            ->where('user_id', $id)
            ->firstOrFail();

        $groups = GroupModel::all();
        $userTypes = UserType::all();

        return view('student.editStudent', compact('student', 'groups', 'userTypes'));
    }


    // Handle the update request
    public function update(Request $request, $id)
    {
        // Get UserProfile with related user and address
        $student = UserProfile::with('user', 'address')->where('user_id', $id)->firstOrFail();

        // Validate inputs
        $validated = $request->validate([
            'username' => 'required|string|max:255|unique:users,username,' . $student->user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $student->user->id,
            'password' => 'nullable|string|confirmed|min:6',
            'group' => 'required|exists:group_name,id',
            'user_role' => 'required|exists:user_types,id',
            'gender' => 'required|in:male,female,other',
            'date_of_birth' => 'required|date',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'required|string|max:500',
        ]);

        // Update User info
        $user = $student->user;
        $user->username = $validated['username'];
        $user->email = $validated['email'];
        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }
        $user->gender = $validated['gender'];
        $user->date_of_birth = $validated['date_of_birth'];
        $user->save();

        // Delete all existing phones and create new if phone_number is provided
        $user->phones()->delete();

        if (!empty($validated['phone_number'])) {
            $user->phones()->create([
                'phone_number' => $validated['phone_number'],
            ]);
        }

        // Update UserProfile info
        $student->group_id = $validated['group'];
        $student->user_type_id = $validated['user_role'];

        // Update or create Address
        if ($student->address) {
            $student->address->street = $validated['address'];
            $student->address->save();
        } else {
            $address = new Address();
            $address->street = $validated['address'];
            $address->save();
            $student->address_id = $address->id;
        }

        $student->save();

        return redirect()->route('students.index')->with('success', 'Student updated successfully.');
    }

    public function destroy($id)
    {
        $student = UserProfile::where('user_id', $id)->first();

        if (!$student) {
            return redirect()->route('students.index')->with('error', 'Student not found.');
        }

        // Delete related phones
        if ($student->user) {
            $student->user->phones()->delete();
        }

        // Delete the student profile first (this removes the FK link)
        $student->delete();

        // Now delete the user (FK is gone, so no constraint violation)
        $student->user()->delete();

        // Optionally delete address as before
        if ($student->address) {
            $student->address()->delete();
        }

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    public function storeStudent(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'gender' => 'required|string',
            'date_of_birth' => 'required|date',
            'group' => 'required|exists:group_name,id',
            'user_role' => 'required|exists:user_types,id',
            'address' => 'required|string',
            'phone_number' => 'nullable|string',
            'class_id' => 'nullable|exists:class_models,id',
        ]);

        // Create user
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'gender' => $request->gender,
            'date_of_birth' => $request->date_of_birth,
        ]);

        // Create address
        $address = Address::create([
            'street' => $request->address,
        ]);

        // Create user profile
        UserProfile::create([
            'user_id' => $user->id,
            'class_id' => $request->class_id ?? null,
            'group_id' => $request->group,
            'address_id' => $address->id,
            'user_type_id' => $request->user_role,
        ]);

        // Optional phone number
        if ($request->filled('phone_number')) {
            Phone::create([
                'user_id' => $user->id,
                'phone_number' => $request->phone_number,
            ]);
        }

        return redirect()->route('students.index')->with('success', 'Student added successfully');
    }
}