@extends('layouts.app')

@section('title', 'Teachers')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Teachers</h1>
        <a href="{{ route('teachers.create') }}" class="btn btn-primary">
            + Add Teacher
        </a>
    </div>

    <div class="border overflow-hidden shadow-sm" style="border-radius: 10px;">
        <table class="table table-bordered table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th style="width: 80px;">Photo</th>
                    <th>Name</th>
                    <th style="width: 90px;">Age</th>
                    <th style="width: 130px;">Salary</th>
                    <th style="width: 130px;">Experience</th>
                    <th class="text-end" style="width: 160px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($teachers as $teacher)
                    <tr>
                        <td>{{ $teacher->id }}</td>
                        <td>
                            @if ($teacher->imageUrl)
                                <img src="{{ $teacher->imageUrl }}" alt="{{ $teacher->name }}" class="img-thumbnail" style="width: 48px; height: 48px; object-fit: cover;">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $teacher->name }}</td>
                        <td>{{ $teacher->age }}</td>
                        <td>${{ number_format($teacher->salary, 2) }}</td>
                        <td>{{ $teacher->experience }} yrs</td>
                        <td class="text-end">
                            <div class="d-flex gap-2 justify-content-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('teachers.edit', $teacher) }}">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" onsubmit="return confirm('Delete this teacher?');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            No teachers yet. <a href="{{ route('teachers.create') }}">Add one</a>.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $teachers->links() }}
    </div>
@endsection
