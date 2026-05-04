@extends('layouts.app')

@section('content')
    <h1>Student Profile</h1>
    <p>Name: {{ $name }}</p>
    <p>Age: {{ $age }}</p>
    <p>Course: {{ $course }}</p>
@endsection