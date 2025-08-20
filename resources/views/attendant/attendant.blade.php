@extends('layouts.template')

@section('pageTitle')
    Attendant Detail
@endsection

@section('rightTitle')
    Attendant Detail
@endsection

@section('headerBlock')
    <link rel="stylesheet" href="{{ URL::asset('css/attendantdetail.css') }}">
@endsection

@section('content')
    <button id="btnBack" class="btn-back">Back to list</button>

    <div class="attendance-details">
        <div class="detail-item">
            <strong>Date/Time:</strong> <span>{{ $attendance->datetime }}</span>
        </div>
        <div class="detail-item">
            <strong>QR Key:</strong> <span>{{ $attendance->qr_key }}</span>
        </div>
        <div class="detail-item">
            <strong>Session:</strong> <span>{{ $attendance->academicSession->session_name ?? '-' }}</span>
        </div>
        <div class="detail-item">
            <strong>Group:</strong> <span>{{ $attendance->groupName->group_name ?? '-' }}</span>
        </div>
        <div class="detail-item">
            <strong>Class:</strong> <span>{{ $attendance->class->class_name ?? '-' }}</span>
        </div>
        <div class="detail-item">
            <strong>Subject:</strong> <span>{{ $attendance->subject->subject_name ?? '-' }}</span>
        </div>
        <div class="detail-item">
            <strong>Teacher:</strong> <span>{{ $attendance->teacherUsername() ?? '-' }}</span>
        </div>
        <div class="detail-item">
            <strong>Status:</strong> <span>{{ $attendance->attendant_status == 'yes' ? 'Open' : 'Closed' }}</span>
        </div>
    </div>
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Permission</th>
                    <th>Status</th>
                    <th>Created At</th>
                    <th>Updated At</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($attendance->userProfiles as $profile)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ ucfirst($profile->user->username ?? 'Unknown User') }}</td>
                        <td>{{ ucfirst($profile->pivot->permission) }}</td>
                        <td>{{ ucfirst($profile->pivot->status) }}</td>
                        <td>{{ $profile->pivot->created_at }}</td>
                        <td>{{ $profile->pivot->updated_at }}</td>
                        <td>
                            <a href="#" class="btn-edit" data-profile-id="{{ $profile->id }}"
                                data-permission="{{ $profile->pivot->permission }}"
                                data-status="{{ $profile->pivot->status }}">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <!-- Edit Modal -->
    <div id="editModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h3>Edit Attendance User</h3>
            <form id="editForm" method="POST" action="">
                @csrf
                @method('PUT')
                <input type="hidden" name="profile_id" id="profile_id" value="">

                <label for="permission">Permission:</label>
                <select name="permission" id="permission">
                    <option value="yes">Yes</option>
                    <option value="no">No</option>
                </select>

                <label for="status">Status:</label>
                <select name="status" id="status">
                    <option value="present">Present</option>
                    <option value="absent">Absent</option>
                    <option value="late">Late</option>
                </select>

                <button type="submit">Save Changes</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('btnBack').addEventListener('click', () => {
            window.location.href = "{{ route('attendant.list') }}";
        });


        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('editModal');
            const closeBtn = modal.querySelector('.close');
            const editButtons = document.querySelectorAll('.btn-edit');
            const form = document.getElementById('editForm');

            editButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();

                    const profileId = this.dataset.profileId;
                    const permission = this.dataset.permission;
                    const status = this.dataset.status;

                    document.getElementById('profile_id').value = profileId;
                    document.getElementById('permission').value = permission;
                    document.getElementById('status').value = status;

                    // Set the form action URL dynamically here
                    form.action = `/attendance-detail/${profileId}`;

                    modal.style.display = 'flex';
                });
            });

            closeBtn.addEventListener('click', () => {
                modal.style.display = 'none';
            });

            window.addEventListener('click', e => {
                if (e.target === modal) {
                    modal.style.display = 'none';
                }
            });
        });
    </script>
@endsection
