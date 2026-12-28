@csrf
@if ($isEditing)
    @method('PUT')
@endif

<div class="mb-3">
    <label for="name" class="form-label">Name *</label>
    <input id="name" name="name" type="text" value="{{ old('name', $teacher?->name) }}" class="form-control @error('name') is-invalid @enderror" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="age" class="form-label">Age *</label>
        <input id="age" name="age" type="number" min="18" max="100" value="{{ old('age', $teacher?->age) }}" class="form-control @error('age') is-invalid @enderror" required>
        @error('age')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="salary" class="form-label">Salary *</label>
        <input id="salary" name="salary" type="number" step="0.01" min="0" value="{{ old('salary', $teacher?->salary) }}" class="form-control @error('salary') is-invalid @enderror" required>
        @error('salary')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="experience" class="form-label">Experience (years) *</label>
        <input id="experience" name="experience" type="number" min="0" max="80" value="{{ old('experience', $teacher?->experience) }}" class="form-control @error('experience') is-invalid @enderror" required>
        @error('experience')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

@if ($isEditing && $teacher->imageUrl)
    <div class="mb-3">
        <p class="form-label mb-2">Current Photo</p>
        <img src="{{ $teacher->imageUrl }}" alt="{{ $teacher->name }}" class="img-thumbnail" style="width: 120px; height: 120px; object-fit: cover;">
    </div>
@endif

<div class="mb-3">
    <label for="image" class="form-label">Photo (JPG, PNG, or WebP, max 2 MB)</label>
    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-control @error('image') is-invalid @enderror">
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="d-flex gap-2 mt-4">
    <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
    <a class="btn btn-secondary" href="{{ route('teachers.index') }}">Cancel</a>
</div>
