@extends('layouts.template')

@section('pageTitle')
Add Student
@endsection

@section('rightTitle')
Add Student
@endsection

@section('headerBlock')
<link rel="stylesheet" href="{{ URL::asset('css/addstudent.css') }}">
@endsection

@section('content')
<div class="form-container">
  <form action="{{ route('students.store') }}" method="POST">
    @csrf
    <div class="form-group">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" autocomplete="off" required />
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" autocomplete="off" required />
    </div>

    <!-- Password and Confirm Password in same row -->
    <div class="form-row">
      <div class="form-group half-width">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" autocomplete="off" required />
      </div>

      <div class="form-group half-width">
        <label for="password_confirmation">Confirm Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="off" required />
      </div>
    </div>

    <!-- Group and User Role in same row -->
    <div class="form-row">
      <div class="form-group half-width">
        <label for="group">Group</label>
        <select id="group" name="group" required>
          <option value="">-- Select Group --</option>
          @foreach($groups as $group)
          <option value="{{ $group->id }}">{{ $group->group_name }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group half-width">
        <label for="user_role">User Role</label>
        <select id="user_role" name="user_role" required>
          <option value="">-- Select Role --</option>
          @foreach($userTypes as $type)
          <option value="{{ $type->id }}">{{ ucwords($type->user_type) }}</option>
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
          <option value="male">Male</option>
          <option value="female">Female</option>
          <option value="other">Other</option>
        </select>
      </div>

      <div class="form-group half-width">
        <label for="date_of_birth">Date of Birth</label>
        <input type="date" id="date_of_birth" name="date_of_birth" autocomplete="off" required />
      </div>
    </div>

    <div class="form-group">
      <label for="phone_number">Phone Number</label>
      <input type="text" id="phone_number" name="phone_number" autocomplete="off" placeholder="Optional" />
    </div>

    <div class="form-group">
      <label for="address">Address</label>
      <textarea id="address" name="address" rows="3" placeholder="Street, City, etc." required></textarea>
    </div>

    <button type="submit" class="btn-submit">Add Student</button>
  </form>
</div>
@endsection