<h1>Employee List</h1>
<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Gender</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employees as $emp)
        <tr>
            <td>{{ $emp->first_name }}</td>
            <td>{{ $emp->last_name }}</td>
            <td>{{ $emp->gender }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
<th>Actions</th>

<td>
    <a href="{{ route('employees.edit', $emp->emp_no) }}" style="text-decoration:none; color:blue;">Edit</a>
    
    <form action="{{ route('employees.destroy', $emp->emp_no) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" style="color:red; cursor:pointer;" onclick="return confirm('Sigurado ka ba?')">
            Delete
        </button>
    </form>
</td>