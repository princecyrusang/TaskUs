<!DOCTYPE html>
<html>
<head>
    <title>Summary Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="alert alert-success">Registration successful! Displaying your submitted data.</div>
    
    <table class="table table-bordered shadow">
        <thead class="table-dark">
            <tr><th>Field</th><th>Submitted Data</th></tr>
        </thead>
        <tbody>
            @php $data = session('userData'); @endphp
            @foreach($data as $key => $value)
                @if($key !== '_token')
                <tr>
                    <td>{{ ucwords(str_replace('_', ' ', $key)) }}</td>
                    <td>{{ $value }}</td>
                </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('register.form') }}" class="btn btn-secondary">Back to Registration</a>
</body>
</html>