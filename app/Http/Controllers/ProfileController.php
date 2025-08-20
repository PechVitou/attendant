<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $userProfile = DB::table('user_profiles as up')
            ->join('users as u', 'up.user_id', '=', 'u.id')
            ->leftJoin('group_name as g', 'up.group_id', '=', 'g.id')
            ->leftJoin('addresses as a', 'up.address_id', '=', 'a.id')
            ->leftJoin('user_types as ut', 'up.user_type_id', '=', 'ut.id')
            ->where('up.user_id', $user->id)
            ->select(
                'up.*',
                'u.username',
                'u.email',
                'u.gender',           // <--- add here
                'u.date_of_birth',    // <--- add here
                'g.group_name',
                'a.street',
                'ut.user_type'
            )
            ->first();

        $phones = DB::table('phones')
            ->where('user_id', $user->id)
            ->pluck('phone_number');

        return view('profile.index', compact('userProfile', 'phones'));
    }

    public function resetPassword(Request $request)
    {
        $user = Auth::user();

        $validator = Validator::make($request->all(), [
            'new_password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Password updated successfully.');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'username' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
        ]);

        // Update users table fields
        $user->username = $request->username;
        $user->email = $request->email;
        $user->gender = $request->gender;
        $user->date_of_birth = $request->date_of_birth;
        $user->save();

        // Update address in related table (assuming user_profiles and addresses linked)
        $profile = DB::table('user_profiles')->where('user_id', $user->id)->first();

        if ($profile && $profile->address_id) {
            DB::table('addresses')->where('id', $profile->address_id)->update([
                'street' => $request->address,
            ]);
        } else {
            // Optionally create address if missing and link to profile
        }

        // Update phone (assuming just one phone for now)
        if ($request->phone) {
            $existingPhone = DB::table('phones')->where('user_id', $user->id)->first();
            if ($existingPhone) {
                DB::table('phones')->where('user_id', $user->id)->update(['phone_number' => $request->phone]);
            } else {
                DB::table('phones')->insert([
                    'user_id' => $user->id,
                    'phone_number' => $request->phone,
                ]);
            }
        }

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }
}