@extends('layouts.template')

@section('pageTitle')
    Create QR
@endsection

@section('rightTitle')
    Create QR Session
@endsection

@section('headerBlock')
    <link rel="stylesheet" href="{{ URL::asset('css/qr.css') }}">
@endsection

@section('content')

    <div class="qr-container">

        {{-- Show validation errors --}}
        @if ($errors->any())
            <div class="validation-errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('qr.generate') }}" method="POST" id="qrForm">
            @csrf

            <div class="form-row">
                <label for="group">Group:</label>
                <select id="group" name="group" required {{ !empty($qrCodeSvg) ? 'disabled' : '' }}>
                    <option value="">-- Select Group --</option>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}"
                            {{ old('group', $selected['group'] ?? '') == $group->id ? 'selected' : '' }}>
                            {{ $group->group_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-row">
                <label for="class">Class:</label>
                <select id="class" name="class" required {{ !empty($qrCodeSvg) ? 'disabled' : '' }}>
                    <option value="">-- Select Class --</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}"
                            {{ old('class', $selected['class'] ?? '') == $class->id ? 'selected' : '' }}>
                            {{ $class->class_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-row">
                <label for="subject">Subject:</label>
                <select id="subject" name="subject" required {{ !empty($qrCodeSvg) ? 'disabled' : '' }}>
                    <option value="">-- Select Subject --</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject->id }}"
                            {{ old('subject', $selected['subject'] ?? '') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->subject_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-row">
                <label for="session">Session:</label>
                <select id="session" name="session" required {{ !empty($qrCodeSvg) ? 'disabled' : '' }}>
                    <option value="">-- Select Session --</option>
                    @foreach ($sessions as $session)
                        <option value="{{ $session->id }}"
                            {{ old('session', $selected['session'] ?? '') == $session->id ? 'selected' : '' }}>
                            {{ $session->session_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-row">
                <label for="teacher">Teacher:</label>
                <select id="teacher" name="teacher" required {{ !empty($qrCodeSvg) ? 'disabled' : '' }}>
                    <option value="">-- Select Teacher --</option>
                    @foreach ($teachers as $teacher)
                        <option value="{{ $teacher->id }}"
                            {{ old('teacher', $selected['teacher'] ?? '') == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->username }}
                        </option>
                    @endforeach
                </select>
            </div>
            @if (empty($qrCodeSvg))
                <button type="submit" {{ !empty($qrCodeSvg) ? 'disabled style=opacity:0.5;cursor:not-allowed;' : '' }}>
                    Generate QR Code
                </button>
            @endif
        </form>

        @if (!empty($qrCodeSvg))
            <div id="qrArea">
                <button id="showQrBtn" class="btn-show-qr">Show QR Code</button>
                <form id="closeSessionForm" action="{{ route('qr.close') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" id="closeSessionBtn" class="btn-close-session">Close Session</button>
                </form>

                <div id="qrModal" class="qr-modal">
                    <div class="qr-modal-content">
                        <span id="closeQrBtn" class="qr-close">&times;</span>
                        <h2>Scan this QR code for:</h2>
                        <p><strong>{{ $text }}</strong></p>
                        {!! $qrCodeSvg !!}
                    </div>
                </div>
            </div>
        @endif

        <script>
            const qrModal = document.getElementById('qrModal');
            const showQrBtn = document.getElementById('showQrBtn');
            const closeQrBtn = document.getElementById('closeQrBtn');
            const closeSessionBtn = document.getElementById('closeSessionBtn');
            const qrForm = document.getElementById('qrForm');
            const qrArea = document.getElementById('qrArea');

            // Open modal
            if (showQrBtn) {
                showQrBtn.addEventListener('click', () => {
                    qrModal.style.display = 'block';
                });
            }

            // Close modal (X)
            if (closeQrBtn) {
                closeQrBtn.addEventListener('click', () => {
                    qrModal.style.display = 'none';
                });
            }

            // Close modal if click outside content
            window.addEventListener('click', (event) => {
                if (event.target === qrModal) {
                    qrModal.style.display = 'none';
                }
            });

            // Close Session: close modal, reset form, hide QR area
            if (closeSessionBtn) {
                closeSessionBtn.addEventListener('click', () => {
                    qrModal.style.display = 'none';
                    qrForm.reset();
                    qrArea.style.display = 'none';
                    window.location.href = "{{ route('qr.index') }}";
                });
            }

            // Prevent form submit if disabled
            qrForm.addEventListener('submit', function(e) {
                @if (!empty($qrCodeSvg))
                    e.preventDefault();
                @endif
            });
        </script>

    </div>

@endsection
