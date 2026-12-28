@csrf
@if ($isEditing)
    @method('PUT')
@endif

<div class="mb-3">
    <label for="name" class="form-label">Name *</label>
    <input id="name" name="name" type="text" value="{{ old('name', $student?->name) }}" class="form-control @error('name') is-invalid @enderror" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@if ($isEditing && $student->imageUrl)
    <div class="mb-3">
        <p class="form-label mb-2">Current Photo</p>
        <img src="{{ $student->imageUrl }}" alt="{{ $student->name }}" class="img-thumbnail" style="width: 120px; height: 120px; object-fit: cover;">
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
    <a class="btn btn-secondary" href="{{ route('students.index') }}">Cancel</a>
</div>
