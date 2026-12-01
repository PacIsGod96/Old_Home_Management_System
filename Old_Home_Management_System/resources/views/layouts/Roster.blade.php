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

    
    <!-- @if(in_array(session('role'), ['Admin', 'Supervisor']) || !session()->has('role')) -->
        <button type="button" class="btn" onclick="openNewRoster()">New Roster Entry</button>
    <!-- @endif -->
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
            <!-- @forelse($roster ?? [] as $entry) -->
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
            <!-- @empty -->
                <!-- Sample preview-->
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

<!-- Pop up Card for New Roster-->
<div id="new-roster-box" class="card" style="display: none; border-color: var(--accent);">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h2 style="margin-bottom: 0;">New Roster</h2>
        <button type="button" onclick="closeNewRoster()" style="background: none; border: none; color: var(--text-muted); cursor: pointer; font-size: 1rem;">✕</button>
    </div>

    <form action="/roster" method="POST">
        @csrf
        <div class="roster-grid">
            <div class="form-group">
                <label for="roster_date">Date</label>
                <input type="date" id="roster_date" name="roster_date" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="form-group">
                <label for="supervisor_id">Supervisor</label>
                <select id="supervisor_id" name="supervisor_id" required>
                    <option value="">Select Supervisor</option>
                    <!-- @foreach($supervisors ?? [] as $sup) -->
                        <option value="UserID">{{ $sup->FirstName }} {{ $sup->LastName }}</option>
                    <!-- @endforeach -->
                </select>
            </div>

            <div class="form-group">
                <label for="doctor_id">Doctor</label>
                <select id="doctor_id" name="doctor_id" required>
                    <option value="">Select Doctor</option>
                    <!-- @foreach($doctors ?? [] as $doc) -->
                        <option value="{{ $doc->UserID }}">{{ $doc->FirstName }} {{ $doc->LastName }}</option>
                    <!-- @endforeach -->
                </select>
            </div>

            <div class="form-group">
                <label for="caregiver1_id">Caregiver 1 (Group A)</label>
                <select id="caregiver1_id" name="caregiver1_id" required>
                    <option value="">Select Caregiver 1</option>
                    <!-- @foreach($caregivers ?? [] as $cg) -->
                        <option value="{{ $cg->UserID }}">{{ $cg->FirstName }} {{ $cg->LastName }}</option>
                    <!-- @endforeach -->
                </select>
            </div>

            <div class="form-group">
                <label for="caregiver2_id">Caregiver 2 (Group B)</label>
                <select id="caregiver2_id" name="caregiver2_id" required>
                    <option value="">Select Caregiver 2</option>
                    <!-- @foreach($caregivers ?? [] as $cg) -->
                        <option value="{{ $cg->UserID }}">{{ $cg->FirstName }} {{ $cg->LastName }}</option>
                    <!-- @endforeach -->
                </select>
            </div>

            <div class="form-group">
                <label for="caregiver3_id">Caregiver 3 (Group C)</label>
                <select id="caregiver3_id" name="caregiver3_id" required>
                    <option value="">Select Caregiver 3</option>
                    <!-- @foreach($caregivers ?? [] as $cg) -->
                        <option value="{{ $cg->UserID }}">{{ $cg->FirstName }} {{ $cg->LastName }}</option>
                    <!-- @endforeach -->
                </select>
            </div>

            <div class="form-group">
                <label for="caregiver4_id">Caregiver 4 (Group D)</label>
                <select id="caregiver4_id" name="caregiver4_id" required>
                    <option value="">Select Caregiver 4</option>
                    <!-- @foreach($caregivers ?? [] as $cg) -->
                        <option value="{{ $cg->UserID }}">{{ $cg->FirstName }} {{ $cg->LastName }}</option>
                    <!-- @endforeach -->
                </select>
            </div>
        </div>

        <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
            <button type="submit" class="btn">Ok</button>
            <button type="button" class="btn" style="background-color: var(--border); color: var(--text-main);" onclick="closeNewRoster()">Cancel</button>
        </div>
    </form>
</div>

<script>
    function openNewRoster() {
        const box = document.getElementById('new-roster-box');
        box.style.display = 'block';
        box.scrollIntoView({ behavior: 'smooth' });
    }

    function closeNewRoster() {
        document.getElementById('new-roster-box').style.display = 'none';
    }
</script>
@endsection