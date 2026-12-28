@extends('layouts.app')

@section('title', 'Edit '.$teacher->name)

@section('content')
    <p><a href="{{ route('teachers.index') }}">&larr; Back to teachers</a></p>
    <h1 class="h3 mb-4">Edit Teacher</h1>

    <div class="card bg-white">
        <div class="card-body">
            <form method="POST" action="{{ route('teachers.update', $teacher) }}" enctype="multipart/form-data">
                @include('teachers._form', [
                    'teacher' => $teacher,
                    'isEditing' => true,
                    'submitLabel' => 'Save Changes',
                ])
            </form>
        </div>
    </div>
@endsection
