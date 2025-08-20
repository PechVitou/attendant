@extends('layouts.template')

@section('pageTitle')
    Attendant
@endsection

@section('rightTitle')
    Attendant
@endsection

@section('headerBlock')
    <link rel="stylesheet" href="{{ URL::asset('css/listAttendant.css') }}">
    <style>
        /* Confirm Delete Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background-color: rgba(0, 0, 0, 0.3);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 10000;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal-delete {
            background: white;
            border-radius: 10px;
            padding: 25px 30px;
            max-width: 360px;
            width: 90%;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            text-align: center;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .modal h3 {
            margin-bottom: 1rem;
            color: #222;
        }

        .modal p {
            margin-bottom: 1.5rem;
            color: #444;
            font-size: 1rem;
        }

        .modal-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn-submit,
        .btn-cancel {
            padding: 10px 18px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            border: none;
            min-width: 120px;
            transition: background-color 0.3s ease;
        }

        .btn-submit {
            background-color: #d9534f;
            color: white;
        }

        .btn-submit:hover {
            background-color: #c9302c;
        }

        .btn-cancel {
            background-color: #6c757d;
            color: white;
        }

        .btn-cancel:hover {
            background-color: #5a6268;
        }
    </style>
@endsection

@section('content')
    <div class="attendance-list-container">

        <div class="filter-card">
            <form method="GET" action="{{ route('attendant.list') }}" class="filter-form">
                <div class="filters">
                    <!-- Filters here -->
                    <div class="filter-item">
                        <label for="filterGroup">Group:</label>
                        <select name="group" id="filterGroup">
                            <option value="">-- All Groups --</option>
                            @foreach ($groups as $group)
                                <option value="{{ $group->id }}" {{ request('group') == $group->id ? 'selected' : '' }}>
                                    {{ $group->group_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-item">
                        <label for="filterSubject">Subject:</label>
                        <select name="subject" id="filterSubject">
                            <option value="">-- All Subjects --</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}"
                                    {{ request('subject') == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->subject_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-item">
                        <label for="filterFromDate">From Date:</label>
                        <input type="date" name="from_date" id="filterFromDate" value="{{ request('from_date') }}">
                    </div>

                    <div class="filter-item">
                        <label for="filterToDate">To Date:</label>
                        <input type="date" name="to_date" id="filterToDate" value="{{ request('to_date') }}">
                    </div>

                    <div class="filter-item filter-submit">
                        <button type="submit">Filter</button>
                        <a href="{{ route('attendant.list') }}" class="btn-clear">Clear</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="table-card">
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
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($attendances as $attendance)
                        <tr data-attendance='@json($attendance)'>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $attendance->datetime }}</td>
                            <td>{{ $attendance->qr_key }}</td>
                            <td>{{ $attendance->academicSession->session_name ?? '-' }}</td>
                            <td>{{ $attendance->groupName->group_name ?? '-' }}</td>
                            <td>{{ $attendance->class->class_name ?? '-' }}</td>
                            <td>{{ $attendance->subject->subject_name ?? '-' }}</td>
                            <td>{{ $attendance->teacherUsername() ?? '-' }}</td>
                            <td>{{ $attendance->attendant_status == 'yes' ? 'Open' : 'Closed' }}</td>
                            <td class="actions">
                                <a href="{{ route('attendant.detail', $attendance->id) }}" class="btn btn-show"
                                    title="Show">Show</a>
                                <a href="#" class="btn btn-edit" title="Edit">Edit</a>
                                <form action="{{ route('attendant.destroy', $attendance->id) }}" method="POST"
                                    class="inline-form delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete" title="Delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="no-data">No attendance records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Pagination --}}
            <div class="pagination-wrapper">
                {{ $attendances->withQueryString()->links() }}
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal-overlay" id="editModalOverlay">
        <div class="modal" role="dialog" aria-modal="true" aria-labelledby="editModalTitle">
            <button class="modal-close" id="closeModalBtn" aria-label="Close">&times;</button>
            <h3 id="editModalTitle">Edit Attendance</h3>
            <form id="editAttendanceForm" method="POST" action="">
                @csrf
                @method('PUT')

                <input type="hidden" name="id" id="edit-id">

                <div class="form-row">
                    <label for="edit-datetime">Date/Time</label>
                    <input type="datetime-local" id="edit-datetime" name="datetime" required>
                </div>

                <div class="form-row">
                    <label for="edit-qr_key">QR Key</label>
                    <input type="text" id="edit-qr_key" name="qr_key" readonly required
                        value="{{ old('qr_key', $attendance->qr_key ?? '') }}">

                </div>

                <div class="form-row">
                    <label for="edit-academic_session_id">Session</label>
                    <select id="edit-academic_session_id" name="academic_session_id" required>
                        <option value="">-- Select Session --</option>
                        @foreach ($sessions as $session)
                            <option value="{{ $session->id }}">{{ $session->session_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <label for="edit-group_name_id">Group</label>
                    <select id="edit-group_name_id" name="group_name_id" required>
                        <option value="">-- Select Group --</option>
                        @foreach ($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->group_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <label for="edit-class_id">Class</label>
                    <select id="edit-class_id" name="class_id" required>
                        <option value="">-- Select Class --</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <label for="edit-subject_id">Subject</label>
                    <select id="edit-subject_id" name="subject_id" required>
                        <option value="">-- Select Subject --</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject->id }}">{{ $subject->subject_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <label for="edit-user_profile_id">Teacher</label>
                    <select id="edit-user_profile_id" name="user_profile_id" required>
                        <option value="">-- Select Teacher --</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}">{{ $teacher->user->username ?? $teacher->id }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-row">
                    <label for="edit-attendant_status">Status</label>
                    <select id="edit-attendant_status" name="attendant_status" required>
                        <option value="yes">Open</option>
                        <option value="no">Closed</option>
                    </select>
                </div>

                <button type="submit">Save Changes</button>
            </form>
        </div>
    </div>

    @if ($errors->any())
        <div class="error-messages" style="color: red; margin-bottom: 1rem;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Confirm Delete Modal -->
    <div class="modal-overlay" id="confirmDeleteModal" aria-modal="true" aria-labelledby="confirmDeleteTitle"
        role="dialog">
        <div class="modal-delete">
            <h3 id="confirmDeleteTitle">Confirm Delete</h3>
            <p>Are you sure you want to delete this attendance record?</p>
            <div class="modal-buttons">
                <button id="confirmDeleteBtn" class="btn-submit">Yes, Delete</button>
                <button id="cancelDeleteBtn" class="btn-cancel">Cancel</button>
            </div>
        </div>
    </div>

    <script>
        (() => {
            // Edit Modal logic (unchanged)
            const modalOverlay = document.getElementById('editModalOverlay');
            const closeModalBtn = document.getElementById('closeModalBtn');
            const editForm = document.getElementById('editAttendanceForm');

            document.querySelectorAll('.btn-edit').forEach(button => {
                button.addEventListener('click', e => {
                    e.preventDefault();

                    const tr = e.target.closest('tr');
                    if (!tr) return;

                    const attendance = JSON.parse(tr.getAttribute('data-attendance'));

                    editForm.action = '/attendant/' + attendance.id;

                    document.getElementById('edit-id').value = attendance.id;
                    const dt = new Date(attendance.datetime);
                    const datetimeLocal = dt.toISOString().slice(0, 16);
                    document.getElementById('edit-datetime').value = datetimeLocal;

                    document.getElementById('edit-qr_key').value = attendance.qr_key || '';
                    document.getElementById('edit-academic_session_id').value = attendance
                        .academic_session_id || '';
                    document.getElementById('edit-group_name_id').value = attendance.group_name_id ||
                        '';
                    document.getElementById('edit-class_id').value = attendance.class_id || '';
                    document.getElementById('edit-subject_id').value = attendance.subject_id || '';
                    document.getElementById('edit-user_profile_id').value = attendance
                        .user_profile_id || '';
                    document.getElementById('edit-attendant_status').value = attendance
                        .attendant_status || 'no';

                    modalOverlay.classList.add('active');
                });
            });

            closeModalBtn.addEventListener('click', () => {
                modalOverlay.classList.remove('active');
            });

            modalOverlay.addEventListener('click', e => {
                if (e.target === modalOverlay) {
                    modalOverlay.classList.remove('active');
                }
            });


            // Confirm Delete Modal Logic
            const confirmModal = document.getElementById('confirmDeleteModal');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            const cancelBtn = document.getElementById('cancelDeleteBtn');

            let formToDelete = null;

            document.querySelectorAll('.btn-delete').forEach(btn => {
                btn.addEventListener('click', e => {
                    e.preventDefault();
                    formToDelete = btn.closest('form');
                    if (!formToDelete) return;

                    confirmModal.classList.add('active');
                });
            });

            confirmBtn.addEventListener('click', () => {
                if (formToDelete) {
                    formToDelete.submit();
                }
                confirmModal.classList.remove('active');
                formToDelete = null;
            });

            cancelBtn.addEventListener('click', () => {
                confirmModal.classList.remove('active');
                formToDelete = null;
            });

            confirmModal.addEventListener('click', e => {
                if (e.target === confirmModal) {
                    confirmModal.classList.remove('active');
                    formToDelete = null;
                }
            });
        })();
    </script>
@endsection
