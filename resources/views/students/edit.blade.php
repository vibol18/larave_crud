@extends('layouts.app')

@section('title', 'Edit '.$student->name)

@section('content')
    <p><a href="{{ route('students.index') }}">&larr; Back to students</a></p>
    <h1 class="h3 mb-4">Edit Student</h1>

    <div class="card bg-white">
        <div class="card-body">
            <form method="POST" action="{{ route('students.update', $student) }}" enctype="multipart/form-data">
                @include('students._form', [
                    'student' => $student,
                    'isEditing' => true,
                    'submitLabel' => 'Save Changes',
                ])
            </form>
        </div>
    </div>
@endsection
