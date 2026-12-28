<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Display a listing of the students.
     */
    public function index(): View
    {
        $students = Student::oldest()->paginate(10);

        return view('students.index', compact('students'));
    }

    /**
     * Show the form for creating a new student.
     */
    public function create(): View
    {
        return view('students.create');
    }

    /**
     * Store a newly created student in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());

        $studentData = ['name' => $validated['name']];

        if ($request->hasFile('image')) {
            $studentData['image_path'] = $request->file('image')->store('students', 'public');
        }

        $student = Student::create($studentData);

        return redirect()
            ->route('students.show', $student)
            ->with('status', 'Student created successfully.');
    }

    /**
     * Display all students as pretty-printed JSON.
     */
    public function json(): JsonResponse
    {
        return response()->json(
            Student::oldest()->get(),
            200,
            [],
            JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES,
        );
    }

    /**
     * Display the specified student.
     */
    public function show(Student $student): View
    {
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified student.
     */
    public function edit(Student $student): View
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified student in storage.
     */
    public function update(Request $request, Student $student): RedirectResponse
    {
        $validated = $request->validate($this->validationRules());

        $studentData = ['name' => $validated['name']];
        $oldImagePath = $student->image_path;

        if ($request->hasFile('image')) {
            $studentData['image_path'] = $request->file('image')->store('students', 'public');
        }

        $student->update($studentData);

        if ($request->hasFile('image') && $oldImagePath !== null) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('students.show', $student)
            ->with('status', 'Student updated successfully.');
    }

    /**
     * Remove the specified student from storage.
     */
    public function destroy(Student $student): RedirectResponse
    {
        $imagePath = $student->image_path;
        $student->delete();

        if ($imagePath !== null) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('students.index')
            ->with('status', 'Student deleted successfully.');
    }

    /**
     * @return array<string, array<int, string>>
     */
    private function validationRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
