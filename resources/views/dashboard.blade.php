@extends('layouts.template')

@section('pageTitle')
    Dashboard
@endsection

@section('rightTitle')
    Dashboard
@endsection

@section('headerBlock')
    <link rel="stylesheet" href="{{ URL::asset('css/dashboard.css') }}">
@endsection

@section('content')
    <div class="dashboard-container">

        <!-- Top cards row -->
        <div class="dashboard-cards">
            <div class="card total-students-card">
                <h3>Total Students</h3>
                <p>{{ $totalStudents ?? 0 }}</p>
            </div>
            <div class="card all-groups-card">
                <h3>All Groups</h3>

                <div class="group-button">
                    @if (!empty($groups))
                        @foreach ($groups as $group)
                            <button>{{ $group->group_name }}</button>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Attendance Table -->
        <div class="card recent-attendance-card">
            <h3>Recent Attendance</h3>
            <table class="attendance-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Date/Time</th>
                        <th>QR Key</th>
                        <th>Session</th>
                        <th>Group</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th>Teacher</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr data-attendance='@json($attendance)'>
                            <td>{{ $attendance->id }}</td>
                            <td>{{ $attendance->datetime ?? '-' }}</td>
                            <td>{{ $attendance->qr_key ?? '-' }}</td>
                            <td>{{ $attendance->academicSession->session_name ?? '-' }}</td>
                            <td>{{ $attendance->groupName->group_name ?? '-' }}</td>
                            <td>{{ $attendance->class->class_name ?? '-' }}</td>
                            <td>{{ $attendance->subject->subject_name ?? '-' }}</td>
                            <td>{{ $attendance->teacherUsername() ?? '-' }}</td>
                            <td>{{ $attendance->attendant_status === 'yes' ? 'Open' : 'Closed' }}</td>
                            <td class="actions">
                                <a href="{{ route('attendant.detail', $attendance->id) }}" class="btn btn-show"
                                    title="Show" class="btn btn-show" title="Show">Show</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="no-data">No recent attendance records</td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <!-- Navigation Cards -->
        <div class="dashboard-navigation-cards">
            <a href="{{ route('students.index') }}" class="nav-card">Manage Students</a>
            <a href="{{ route('attendant.list') }}" class="nav-card">Attendance Records</a>
            <a href="{{ route('configuration.index') }}" class="nav-card">Configuration</a>
        </div>

    </div>
@endsection
