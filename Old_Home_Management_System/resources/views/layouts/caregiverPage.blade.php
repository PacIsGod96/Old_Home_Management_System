@extends('layouts.header_footer')

@section('title', 'Caregiver Dashboard')

@section('content')
<div class="card">
    <h2>Welcome to your Dashboard</h2>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    <p style="color: var(--text-muted); margin-bottom: 1rem;">List of Patients Duty Today</p>

    <form action="/caregiver/logs" method="POST">
        @csrf
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Morning Medicine</th>
                    <th>Afternoon Medicine</th>
                    <th>Night Medicine</th>
                    <th>Breakfast</th>
                    <th>Lunch</th>
                    <th>Dinner</th>
                </tr>
            </thead>
            <tbody>
                 @forelse($patients ?? [] as $patient)
                    <tr>
                        <td>{{ $patient->user?->FirstName }} {{ $patient->user?->LastName }}</td>
                        <td><input type="checkbox" name="logs[{{ $patient->PatientID }}][morning_med]" value="1" {{ $patient->dailyLog?->MorningMedTaken ? 'checked' : '' }}></td>
                        <td><input type="checkbox" name="logs[{{ $patient->PatientID }}][afternoon_med]" value="1" {{ $patient->dailyLog?->AfternoonMedTaken ? 'checked' : '' }}></td>
                        <td><input type="checkbox" name="logs[{{ $patient->PatientID }}][night_med]" value="1" {{ $patient->dailyLog?->NightMedTaken ? 'checked' : '' }}></td>
                        <td><input type="checkbox" name="logs[{{ $patient->PatientID }}][breakfast]" value="1" {{ $patient->dailyLog?->Breakfast ? 'checked' : '' }}></td>
                        <td><input type="checkbox" name="logs[{{ $patient->PatientID }}][lunch]" value="1" {{ $patient->dailyLog?->Lunch ? 'checked' : '' }}></td>
                        <td><input type="checkbox" name="logs[{{ $patient->PatientID }}][dinner]" value="1" {{ $patient->dailyLog?->Dinner ? 'checked' : '' }}></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">No patients assigned to you today.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top: 1.5rem;">
            <button type="submit" class="btn">Save Daily Checklist</button>
        </div>
    </form>
</div>
@endsection