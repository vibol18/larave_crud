<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeacherController extends Controller
{
    /**
     * Display a listing of the teachers.
     */
    public function index(): View
    {
        $teachers = Teacher::oldest()->paginate(10);

        return view('teachers.index', compact('teachers'));
    }

    /**
     * Show the form for creating a new teacher.
     */
    public function create(): View
    {
        return view('teachers.create');
    }

    /**
     * Store a newly created teacher in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());

        $teacherData = [
            'name' => $validated['name'],
            'age' => $validated['age'],
            'salary' => $validated['salary'],
            'experience' => $validated['experience'],
        ];

        if ($request->hasFile('image')) {
            $teacherData['image_path'] = $request->file('image')->store('teachers', 'public');
        }

        $teacher = Teacher::create($teacherData);

        return redirect()
            ->route('teachers.show', $teacher)
            ->with('status', 'Teacher created successfully.');
    }

    public function json(): JsonResponse
    {
        return response()->json(
            Teacher::oldest()->get(),
            200,
            [],
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES,
        );
    }

    /**
     * Display the specified teacher.
     */
    public function show(Teacher $teacher): View
    {
        return view('teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified teacher.
     */
    public function edit(Teacher $teacher): View
    {
        return view('teachers.edit', compact('teacher'));
    }

    /**
     * Update the specified teacher in storage.
     */
    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());

        $teacherData = [
            'name' => $validated['name'],
            'age' => $validated['age'],
            'salary' => $validated['salary'],
            'experience' => $validated['experience'],
        ];
        $oldImagePath = $teacher->image_path;

        if ($request->hasFile('image')) {
            $teacherData['image_path'] = $request->file('image')->store('teachers', 'public');
        }

        $teacher->update($teacherData);

        if ($request->hasFile('image') && $oldImagePath !== null) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('teachers.show', $teacher)
            ->with('status', 'Teacher updated successfully.');
    }

    /**
     * Remove the specified teacher from storage.
     */
    public function destroy(Teacher $teacher): RedirectResponse
    {
        $imagePath = $teacher->image_path;
        $teacher->delete();

        if ($imagePath !== null) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('teachers.index')
            ->with('status', 'Teacher deleted successfully.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function validationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'age' => ['required', 'integer', 'between:18,100'],
            'salary' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'experience' => ['required', 'integer', 'between:0,80'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
