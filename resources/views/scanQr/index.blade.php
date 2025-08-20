@extends('layouts.template')

@section('pageTitle')
    Scan QR
@endsection

@section('rightTitle')
    Scan QR
@endsection

@section('headerBlock')
    <link rel="stylesheet" href="{{ URL::asset('css/scanqr.css') }}">
@endsection

@section('content')
    @if (isset($checkedAttendances) && $checkedAttendances->count() > 0)
        <div class="attendance-cards">
            @foreach ($checkedAttendances as $attendance)
                <div class="attendance-card">
                    <h5>Session: {{ $attendance->session_name }}</h5>
                    <p><strong>Class:</strong> {{ $attendance->class_name }}</p>
                    <p><strong>Subject:</strong> {{ $attendance->subject_name }}</p>
                    <p><strong>Group:</strong> {{ $attendance->group_name }}</p>
                    <p><small>Date: {{ \Carbon\Carbon::parse($attendance->datetime)->format('Y-m-d H:i') }}</small></p>
                </div>
            @endforeach
        </div>
    @endif

    <div class="center-container">
        <form method="POST" action="{{ route('scanQr.check') }}">
            @csrf
            <input type="text" name="qr_code" placeholder="Enter QR Code or ID" required>
            <button type="submit">Check Attendant</button>
        </form>

        <div class="message-container">
            @if (session('success'))
                <div class="message success-message">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="message error-message">
                    {{ $errors->first('qr_code') }}
                </div>
            @endif
        </div>
    </div>
@endsection
