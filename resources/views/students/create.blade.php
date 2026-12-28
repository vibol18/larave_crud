@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
    <p><a href="{{ route('students.index') }}">&larr; Back to students</a></p>
    <h1 class="h3 mb-4">Add Student</h1>

    <div class="card bg-white">
        <div class="card-body">
            <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data">
                @include('students._form', [
                    'student' => null,
                    'isEditing' => false,
                    'submitLabel' => 'Create Student',
                ])
            </form>
        </div>
    </div>
@endsection
