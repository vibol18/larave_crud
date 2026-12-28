@extends('layouts.app')

@section('title', 'Add Teacher')

@section('content')
    <p><a href="{{ route('teachers.index') }}">&larr; Back to teachers</a></p>
    <h1 class="h3 mb-4">Add Teacher</h1>

    <div class="card bg-white">
        <div class="card-body">
            <form method="POST" action="{{ route('teachers.store') }}" enctype="multipart/form-data">
                @include('teachers._form', [
                    'teacher' => null,
                    'isEditing' => false,
                    'submitLabel' => 'Create Teacher',
                ])
            </form>
        </div>
    </div>
@endsection
