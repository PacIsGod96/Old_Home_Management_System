@extends('layouts.header_footer')

@section('title', 'Employees')

@section('content')
<div class="card">
    <h2>Employees</h2>
    <form action="/employees" method="GET" id="employeesForm">
        @csrf
        @if ($canChangeSalary)
            <div class="form-group" id="idSalary">
                <label for="empID">Employee ID</label>
                <input type="text" id="empID" name="empID" required>

                <label for="newSalary">New Salary</label>
                <input type="number" id="newSalary" name="newSalary" min="0" step="0.01" required>
            </div>
            <button type="button" class="btn" id="newSalaryBtn">Submit New Salary</button>
        @endif
            <label for="filter" Style="margin: 15px 0 0 0">Filter Employees By</label>
        <select name="filter" id="filter">
            <option value="all">All</option>
            <option value="id">ID</option>
            <option value="name">Name</option>
            <option value="role">Role</option>
            <option value="salary">Salary</option>
        </select>
        <table id="employeeInfoTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Role</th>
                    <th>Salary</th>
                </tr>
            </thead>
            <tbody id="employeeList">

            </tbody>
        </table>
    </form>
</div>
<script>
    const empID = document.getElementById("empID");
    const newSalary = document.getElementById("newSalary");
    const employeeList = document.getElementById("employeeList");
    const filter = document.getElementById("filter");
    const salaryBtn = document.getElementById("newSalaryBtn")

    function getEmployees() {
        fetch("/employees/list", {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not retrieve employees.");
            }

            return response.json();
        })
        .then(employees => {
            displayEmployees(employees);
        })
        .catch(error => {
            alert(error.message);
        });
    }

    function displayEmployees(employees) {
        employeeList.innerHTML = "";

        employees.forEach(employee => {
            const row = document.createElement("tr");

            row.innerHTML = `
                <td>${employee.id}</td>
                <td>${employee.name}</td>
                <td>${employee.role}</td>
                <td>${employee.salary}</td>
            `;

            employeeList.appendChild(row);
        });
    }

    filter.addEventListener("change", function() {
        const selectedFilter = filter.value;

        fetch(`/employees/list?filter=${encodeURIComponent(selectedFilter)}`, {
            headers: {
                "Accept": "application/json"
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error("Could not filter employees");
            }

            return response.json();
        })
        .then(employees => {
            displayEmployees(employees);
        })
        .catch(error => {
            alert(error.message);
        });
    });

    if (salaryBtn) {
        salaryBtn.addEventListener("click", function() {
            const id = empID.value.trim();
            const salary = Number(newSalary.value);

            if (!id) {
                alert("Please enter an Employee ID.")
                return;
            }

            if (newSalary.value.trim() === "" || !Number.isFinite(salary) || salary < 0) {
                alert("Please enter a valid salary");
                return;
            }

            fetch("/employees/salary", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    EmployeeID: id,
                    Salary: salary
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error("Could not update employee salary");
                }

                return response.json()
            })
            .then(result => {
                alert("Employee salary successfully updated!");

                empID.value = "";
                newSalary.value = "";

                getEmployees();
            })
            .catch(error => {
                alert(error.message);
            });
        });
    }

    getEmployees();
</script>
@endsection