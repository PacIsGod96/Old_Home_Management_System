@extends('layouts.header_footer')

@section('title', 'Register')

@section('content')
<div class="card">
    <h2>Create an Account</h2>

    @if ($errors->any())
        <div style="background-color: var(--danger); color: #fff; padding: 0.75rem; border-radius: 4px; margin-bottom: 1rem;">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="/register" method="POST">
        @csrf
        <div class="form-group">
            <label for="role">Role</label>
            <select id="role" name="role" required>
                <option value="">Select Role</option>
                <option value="Admin" {{ old('role') == 'Admin' ? 'selected' : '' }}>Admin</option>
                <option value="Supervisor" {{ old('role') == 'Supervisor' ? 'selected' : '' }}>Supervisor</option>
                <option value="Doctor" {{ old('role') == 'Doctor' ? 'selected' : '' }}>Doctor</option>
                <option value="Employee" {{ old('role') == 'Employee' ? 'selected' : '' }}>Employee</option>
                <option value="Caregiver" {{ old('role') == 'Caregiver' ? 'selected' : '' }}>Caregiver</option>
                <option value="Patient" {{ old('role') == 'Patient' ? 'selected' : '' }}>Patient</option>
                <option value="Family Member" {{ old('role') == 'Family Member' ? 'selected' : '' }}>Family Member</option>
            </select>
        </div>

        <div class="form-group">
            <label for="name">First Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>
        <div class="form-group">
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <div class="form-group">
            <label for="dob">Date of Birth</label>
            <input type="date" id="dob" name="dob" value="{{ old('dob') }}" required>
        </div>

        <!-- if the Patient role is picked -->
        <div id="patient-fields" style="display: none;">
            <div class="form-group">
                <label for="family_code">Family Code</label>
                <input type="text" id="family_code" name="family_code" value="{{ old('family_code') }}">
            </div>

            <div class="form-group">
                <label for="emergency_contact_name">Emergency Contact Name</label>
                <input type="text" id="emergency_contact_name" name="emergency_contact_name" value="{{ old('emergency_contact_name') }}">
            </div>

            <div class="form-group">
                <label for="emergency_contact">Emergency Contact Phone</label>
                <input type="tel" id="emergency_contact" name="emergency_contact" value="{{ old('emergency_contact') }}">
            </div>

            <div class="form-group">
                <label for="emergency_contact_relation">Relation of Emergency Contact</label>
                <input type="text" id="emergency_contact_relation" name="emergency_contact_relation" value="{{ old('emergency_contact_relation') }}">
            </div>
        </div>

        <div style="display: flex; gap: 0.75rem;">
            <button type="submit" class="btn">Ok</button>
            <a href="/" class="btn" style="background-color: var(--border); color: var(--text-main); text-decoration: none;">Cancel</a>
        </div>
    </form>
</div>

<script>
    const roleSelect = document.getElementById('role');
    const patientFields = document.getElementById('patient-fields');
    const patientInputs = patientFields.querySelectorAll('input');

    function togglePatientFields() {
        const isPatient = roleSelect.value === 'Patient';
        patientFields.style.display = isPatient ? 'block' : 'none';
        patientInputs.forEach(input => input.required = isPatient);
    }

    roleSelect.addEventListener('change', togglePatientFields);
    togglePatientFields();
</script>
@endsection