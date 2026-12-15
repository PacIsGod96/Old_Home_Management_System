@extends('layouts.header_footer')

@section('title', 'Roster')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
    <!-- Date Filter-->
    <form action="/roster" method="GET" style="display: flex; gap: 0.5rem; align-items: center;">
        <label for="filter_date" style="margin: 0;">Date:</label>
        <input type="date" id="filter_date" name="date" value="{{ request('date', date('Y-m-d')) }}" style="width: auto;">
        <button type="submit" class="btn">View</button>
        
    </form>

    @if(in_array(session('role'), ['Admin', 'Supervisor']) || !session()->has('role'))
        <a href="/new_roster" class="btn" style="text-decoration: none;">New Roster Entry</a>
    @endif
</div>


<div class="card">
    <h2>Daily Staff Roster</h2>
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
            @forelse($roster ?? [] as $entry)
                <tr>
                    <td rowspan="2">RosterDate</td>
                    <td rowspan="2">Supervisor</td>
                    <td rowspan="2">Doctor</td>
                    <td>Caregiver 1</td>
                    <td>Caregiver 2</td>
                    <td>Caregiver 3</td>
                    <td>Caregiver 4</td>
                </tr>
                <tr style="background-color: rgba(255, 255, 255, 0.03); font-size: 0.85rem; color: var(--text-muted);">
                    <td>Group: 'Group A'</td>
                    <td>Group: 'Group B'</td>
                    <td>Group: 'Group C'</td>
                    <td>Group: 'Group D'</td>
                </tr>
            @empty
                <!-- Sample preview -->
                <tr>
                    <td rowspan="2">{{ date('Y-m-d') }}</td>
                    <td rowspan="2">Sample Supervisor</td>
                    <td rowspan="2">Dr. Sample</td>
                    <td>Caregiver A</td>
                    <td>Caregiver B</td>
                    <td>Caregiver C</td>
                    <td>Caregiver D</td>
                </tr>
                <tr style="background-color: rgba(255, 255, 255, 0.03); font-size: 0.85rem; color: var(--text-muted);">
                    <td>Group A</td>
                    <td>Group B</td>
                    <td>Group C</td>
                    <td>Group D</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection