@extends('layouts.header_footer')

@section('title', 'Roster')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
    <!-- Date Filter-->
    <form action="/roster" method="GET" style="display: flex; gap: 0.5rem; align-items: center;">
        <label for="filter_date" style="margin: 0;">Date:</label>
        <input type="date" id="filter_date" name="date" value="{{ $date }}" style="width: auto;">
        <button type="submit" class="btn">View</button>
        
    </form>

    @if(in_array(session('role'), ['Admin', 'Supervisor']) || !session()->has('role'))
        <a href="/new_roster" class="btn" style="text-decoration: none;">New Roster Entry</a>
    @endif
</div>


<div class="card">
    <h2>Daily Staff Roster</h2>
    @if($roster)
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Supervisor</th>
                    <th>Doctor</th>
                    <th>Caregiver 1</th>
                    <th>Caregiver 2</th>
                    <th>Caregiver 3</th>
                    <th>Caregiver 4</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td rowspan="2">{{ $roster->RosterDate }}</td>
                    <td rowspan="2">
                        {{ $supervisor?->user?->FirstName ?? 'Not found' }}
                        {{ $supervisor?->user?->LastName ?? '' }}
                    </td>
                    <td rowspan="2">
                        {{ $doctor?->user?->FirstName ?? 'Not found' }}
                        {{ $doctor?->user?->LastName ?? '' }}
                    </td>
                    @for($i = 0; $i < 4; $i++)
                        @php
                            $caregiver = $caregivers->get($i);
                        @endphp
                        <td>
                            {{ $caregiver?->employee?->user?->FirstName ?? 'Not assigned' }}
                            {{ $caregiver?->employee?->user?->LastName ?? '' }}
                        </td>
                    @endfor
                </tr>
                <tr style="background-color: rgba(255, 255, 255, 0.03); font-size: 0.85rem; color: var(--text-muted);">
                    @for($i = 0; $i < 4; $i++)
                        <td>
                            Group: {{ $caregivers->get($i)?->PatientGroup ?? 'N/A' }}
                        </td>
                    @endfor
                </tr>
            </tbody>
        </table>
    @else
        <p>No roster has been created for {{ $date }}.</p>
    @endif
</div>
@endsection