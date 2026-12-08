@extends('layouts.header_footer')

@section('title', 'Role Assignment')

@section('content')
<div class="card">
    <h2>Role Assignment</h2>
    <form action="/role_assignment" method="POST" id="roleForm">
        @csrf
        <div id="roleDiv" class="form-group">
            <label for="new_role">New Role</label>
            <input type="text" id="new_role" name="new_role" required>
        </div>
        <div id="accessLevelDiv" class="form-group">
            <label for="access_level">Access Level</label>
            <input type="number" id="access_level" name="access_level" min="1" max="7" required>
        </div>
        <button type="button" id="createRole" class="btn">Create Role</button>
    </form>
</div>

<script>
    const roleForm = document.getElementById("roleForm");
    const newRole = document.getElementById("new_role");
    const accessLevel = document.getElementById("access_level");

    document.getElementById("createRole").addEventListener("click", function() {
        const role = newRole.value.trim();
        const level = accessLevel.value;

        if (!role || !level) {
            alert("Please fill in all fields.");
            return;
        }

        fetch("/role_assignment", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                RoleName: role,
                AccessLevel: level
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not create role.");
            }

            return response.json();
        })
        .then(result => {
            alert("Role successfully created!");
            roleForm.reset();
        })
        .catch(error => {
            alert(error.message);
        });
    });
</script>
@endsection