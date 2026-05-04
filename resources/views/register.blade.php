<!DOCTYPE html>
<html>
<head>
    <title>Registration Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <div class="card p-4 shadow">
        <h2>Student Registration</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.submit') }}" method="POST">
            @csrf
            <div class="row mb-3">
                <div class="col"><input type="text" name="firstName" class="form-control" placeholder="First Name" value="{{ old('firstName') }}"></div>
                <div class="col"><input type="text" name="lastName" class="form-control" placeholder="Last Name" value="{{ old('lastName') }}"></div>
            </div>
            <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}"></div>
            <div class="row mb-3">
                <div class="col"><input type="password" name="password" class="form-control" placeholder="Password"></div>
                <div class="col"><input type="password" name="passwordConfirmation" class="form-control" placeholder="Confirm Password"></div>
            </div>
            <div class="mb-3"><input type="text" name="contactNo" class="form-control" placeholder="Contact Number (11 digits)" value="{{ old('contactNo') }}"></div>
            <div class="mb-3"><input type="text" name="college" class="form-control" placeholder="College" value="{{ old('college') }}"></div>
            <div class="mb-3"><input type="text" name="program" class="form-control" placeholder="Program" value="{{ old('program') }}"></div>
            
            <button type="submit" class="btn btn-primary">Submit Registration</button>
            <button type="reset" class="btn btn-secondary">Reset</button>
        </form>
    </div>
</body>
</html>