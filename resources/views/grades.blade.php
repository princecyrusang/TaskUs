@extends('layouts.app')

@section('content')
    <h1>Student Grades</h1>
    <ul>
        @foreach($students as $student)
            <li>
                {{ $student['name'] }} {{ $student['score'] }}
                @if($student['score'] >= 75)
                    (Passed)
                @else
                    (Failed)
                @endif
            </li>
        @endforeach
    </ul>
@endsection