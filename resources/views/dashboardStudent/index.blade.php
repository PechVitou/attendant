@extends('layouts.template')

@section('pageTitle')
    Dashboard Student
@endsection

@section('rightTitle')
    Dashboard Student
@endsection

@section('headerBlock')
    <link rel="stylesheet" href="{{ URL::asset('css/dashboardstudent.css') }}">
@endsection

@section('content')
    <div class="dashboard-container">

        {{-- Personal Overview --}}
        <div class="card personal-card">
            <h3>Personal Overview</h3>
            <div class="personal-info">
                {{-- Avatar with first letter of username --}}
                <div class="profile-avatar">
                    {{ strtoupper(substr($profile->username, 0, 1)) }}
                </div>
                <div>
                    <p><strong>Name:</strong> {{ $profile->username }}</p>
                    <p><strong>Email:</strong> {{ $profile->email }}</p>
                    <p><strong>User Type:</strong> {{ $profile->user_type }}</p>
                    {{-- <p><strong>Year:</strong> {{ $profile->year ?? '-' }}</p> --}}
                </div>
            </div>
        </div>

        {{-- Attendance Stats --}}
        <div class="stats-grid">
            <div class="stat-card present">
                <h4>Present</h4>
                <p class="stat-number">{{ $presentPercent }}%</p>
            </div>
            <div class="stat-card absent">
                <h4>Absent</h4>
                <p class="stat-number">{{ $absentCount }}</p>
            </div>
            <div class="stat-card late">
                <h4>Late</h4>
                <p class="stat-number">{{ $lateCount }}</p>
            </div>
        </div>

        {{-- Navigation to Scan QR --}}
        <div class="scanqr-nav">
            <a href="{{ route('scanQR') }}" class="btn-scanqr">Scan QR</a>
        </div>

    </div>
@endsection
