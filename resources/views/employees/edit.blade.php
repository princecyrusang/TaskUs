<h1>Edit Employee</h1>
<form action="{{ route('employees.update', $employee->emp_no) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="first_name" value="{{ $employee->first_name }}">
    <input type="text" name="last_name" value="{{ $employee->last_name }}">
    <select name="gender">
        <option value="M" {{ $employee->gender == 'M' ? 'selected' : '' }}>Male</option>
        <option value="F" {{ $employee->gender == 'F' ? 'selected' : '' }}>Female</option>
    </select>
    <button type="submit">Update</button>
</form>