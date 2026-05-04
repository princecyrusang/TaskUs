<h1>Add New Employee</h1>

<form action="{{ route('employees.store') }}" method="POST">
    @csrf
    <p>First Name: <input type="text" name="first_name" required></p>
    <p>Last Name: <input type="text" name="last_name" required></p>
    <p>Birth Date: <input type="date" name="birth_date" required></p>
    <p>Gender: 
        <select name="gender">
            <option value="M">Male</option>
            <option value="F">Female</option>
        </select>
    </p>
    <p>Hire Date: <input type="date" name="hire_date" required></p>
    <button type="submit">Save Employee</button>
</form>

<br>
<a href="{{ route('employees.index') }}">Back to List</a>