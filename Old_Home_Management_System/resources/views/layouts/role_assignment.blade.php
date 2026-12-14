@extends('layouts.header_footer')

@section('title', 'Role Assignment')

@section('content')
<div class="card">
    <h2>Role Assignment</h2>
    <form action="/role_assignment" method="POST" id="roleForm">
        @csrf
        <div id="roleDiv" class="form-group">
            <label for="role">Role</label>
            <input type="text" id="role" name="RoleName" required>
        </div>
        <div id="accessLevelDiv" class="form-group">
            <label for="access_level">Access Level</label>
            <input type="number" id="access_level" name="access_level" min="1" max="7" required>
        </div>
        <button type="button" id="updateRole" class="btn">Update Role</button>
    </form>
</div>

<script>
    const roleForm = document.getElementById("roleForm");
    const newRole = document.getElementById("role");
    const accessLevel = document.getElementById("access_level");

    document.getElementById("updateRole").addEventListener("click", function() {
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
        .then(async response => {
            const result = await response.json();

            if (!response.ok) {
                console.log(result);
                throw new Error(result.message || JSON.stringify(result.errors));
            }

            return result;
        })
        .then(result => {
            alert(result.message);
            roleForm.reset();
        })
        .catch(error => {
            alert(error.message);
        });
    });
</script>
@endsection