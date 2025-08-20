@extends('layouts.template')

@section('pageTitle')
Edit Student
@endsection

@section('rightTitle')
Edit Student
@endsection

@section('headerBlock')
<link rel="stylesheet" href="{{ URL::asset('css/addstudent.css') }}">
@endsection

@section('content')
<div class="form-container">
  <form action="{{ route('students.update', $student->user_id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" autocomplete="off" required
        value="{{ old('username', $student->user->username ?? '') }}" />
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" autocomplete="off" required
        value="{{ old('email', $student->user->email ?? '') }}" />
    </div>

    <!-- Password and Confirm Password in same row -->
    <div class="form-row">
      <div class="form-group half-width">
        <label for="password">Password <small>(Leave blank to keep current)</small></label>
        <input type="password" id="password" name="password" autocomplete="off" />
      </div>

      <div class="form-group half-width">
        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="off" />
      </div>
    </div>

    <!-- Group and User Role in same row -->
    <div class="form-row">
      <div class="form-group half-width">
        <label for="group">Group</label>
        <select id="group" name="group" required>
          <option value="">-- Select Group --</option>
          @foreach($groups as $group)
          <option value="{{ $group->id }}" {{ old('group', $student->group_id ?? '') == $group->id ? 'selected' : '' }}>
            {{ $group->group_name }}
          </option>
          @endforeach
        </select>
      </div>

      <div class="form-group half-width">
        <label for="user_role">User Role</label>
        <select id="user_role" name="user_role" required>
          <option value="">-- Select Role --</option>
          @foreach($userTypes as $type)
          <option value="{{ $type->id }}"
            {{ old('user_role', $student->user_type_id ?? '') == $type->id ? 'selected' : '' }}>
            {{ ucwords($type->user_type) }}
          </option>
          @endforeach
        </select>
      </div>
    </div>

    <!-- Gender and DOB in same row -->
    <div class="form-row">
      <div class="form-group half-width">
        <label for="gender">Gender</label>
        <select id="gender" name="gender" required>
          <option value="">-- Select Gender --</option>
          <option value="male" {{ old('gender', $student->user->gender ?? '') == 'male' ? 'selected' : '' }}>
            Male
          </option>
          <option value="female" {{ old('gender', $student->user->gender ?? '') == 'female' ? 'selected' : '' }}>
            Female
          </option>
          <option value="other" {{ old('gender', $student->user->gender ?? '') == 'other' ? 'selected' : '' }}>
            Other
          </option>
        </select>
      </div>

      <div class="form-group half-width">
        <label for="date_of_birth">Date of Birth</label>
        <input type="date" name="date_of_birth"
          value="{{ old('date_of_birth', optional($student->user)->date_of_birth) }}">
      </div>
    </div>

    <div class="form-group">
      <label for="phone_number">Phone Number</label>
      <input type="text" id="phone_number" name="phone_number" autocomplete="off" placeholder="Optional"
        value="{{ old('phone_number', $student->user->phones->first()->phone_number ?? '') }}" />
    </div>

    <div class="form-group">
      <label for="address">Address</label>
      <textarea id="address" name="address" rows="3" placeholder="Street, City, etc."
        required>{{ old('address', $student->address->street ?? '') }}</textarea>
    </div>

    <button type="submit" class="btn-submit">Save Changes</button>
  </form>
</div>
@endsection