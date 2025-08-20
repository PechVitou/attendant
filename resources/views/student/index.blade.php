@extends('layouts.template')

@section('pageTitle')
    List Student
@endsection

@section('rightTitle')
    List Student
@endsection

@section('headerBlock')
    <link rel="stylesheet" href="{{ URL::asset('css/student.css') }}">
@endsection

@section('content')

    <div class="filters-wrapper">
        <form method="GET" action="{{ route('students.index') }}" class="filter-form">

            <!-- Search Card -->
            <div class="card filter-card search-card">
                <label for="search_name" class="filter-label">Search by Username:</label>
                <div class="search-input-wrapper">
                    <input type="text" id="search_name" name="search" value="{{ request('search') }}"
                        placeholder="Enter username..." onkeydown="if(event.key === 'Enter') this.form.submit()"
                        autocomplete="off" />
                    <button type="submit" class="btn search-btn" aria-label="Search">🔍</button>
                </div>
            </div>

            <!-- Group Filter Card -->
            <div class="card filter-card group-filter-card">
                <label for="group_filter" class="filter-label">Filter by Group:</label>
                <select id="group_filter" name="group" onchange="this.form.submit()">
                    <option value="">All Groups</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" {{ request('group') == $group->id ? 'selected' : '' }}>
                            {{ $group->group_name }}
                        </option>
                    @endforeach
                </select>
            </div>

        </form>
    </div>

    <div class="table-container">
        <table class="student-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Phone Number</th> <!-- Added phone number header -->
                    <th>Group</th>
                    <th>User Role</th>
                    <th>Gender</th>
                    <th>Date of Birth</th>
                    <th>Address</th>
                    <th style="min-width:120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $profile)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $profile->user->username ?? 'N/A' }}</td>
                        <td>{{ $profile->user->email ?? 'N/A' }}</td>
                        <td>
                            @if ($profile->user && $profile->user->phones && $profile->user->phones->count())
                                @foreach ($profile->user->phones as $phone)
                                    {{ $phone->phone_number }}<br>
                                @endforeach
                            @else
                                N/A
                            @endif
                        </td>
                        <td>{{ $profile->group->group_name ?? 'N/A' }}</td>
                        <td>{{ ucwords($profile->userType->user_type ?? 'N/A') }}</td>
                        <td>{{ ucfirst($profile->user->gender ?? 'N/A') }}</td>
                        <td>
                            {{ $profile->user && $profile->user->date_of_birth
                                ? \Carbon\Carbon::parse($profile->user->date_of_birth)->format('d-m-Y')
                                : 'N/A' }}
                        </td>
                        <td>{{ $profile->address->street ?? 'N/A' }}</td>
                        <td>
                            <a href="{{ route('students.edit', $profile->user_id) }}" class="btn btn-edit">Edit</a>
                            <form action="{{ route('students.destroy', $profile->user_id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-delete btn-trigger-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center; font-style: italic;">No students found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="confirmDeleteModal" class="modal" style="display:none;">
        <div class="modal-content">
            <h3>Confirm Delete</h3>
            <p>Are you sure you want to delete this student?</p>
            <div class="modal-buttons">
                <button id="confirmDeleteBtn" class="btn btn-delete">Delete</button>
                <button id="cancelDeleteBtn" class="btn btn-cancel">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('confirmDeleteModal');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const cancelBtn = document.getElementById('cancelDeleteBtn');

            let formToSubmit = null;

            // Open modal on delete button click
            document.querySelectorAll('.btn-trigger-delete').forEach(button => {
                button.addEventListener('click', function() {
                    formToSubmit = this.closest('form'); // store which form to submit
                    modal.style.display = 'flex';
                });
            });

            // Confirm deletion: submit stored form
            confirmBtn.addEventListener('click', function() {
                if (formToSubmit) {
                    formToSubmit.submit();
                }
            });

            // Cancel deletion: close modal
            cancelBtn.addEventListener('click', function() {
                modal.style.display = 'none';
                formToSubmit = null;
            });

            // Optional: close modal if clicked outside modal content
            window.addEventListener('click', function(event) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                    formToSubmit = null;
                }
            });
        });
    </script>

@endsection
