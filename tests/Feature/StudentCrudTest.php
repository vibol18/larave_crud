<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_students(): void
    {
        $students = Student::factory()->count(3)->create();

        $this->get(route('students.index'))
            ->assertOk()
            ->assertSee('ID')
            ->assertSee('Name')
            ->assertSee($students[0]->name)
            ->assertSee($students[1]->name)
            ->assertSee($students[2]->name);
    }

    public function test_create_renders_the_student_form(): void
    {
        $this->get(route('students.create'))
            ->assertOk()
            ->assertSee('Add Student')
            ->assertSee('name="name"', false);
    }

    public function test_store_creates_student_and_redirects_to_show(): void
    {
        $this->post(route('students.store'), ['name' => 'Ada Lovelace'])
            ->assertRedirect(route('students.show', Student::where('name', 'Ada Lovelace')->firstOrFail()))
            ->assertSessionHas('status', 'Student created successfully.');

        $this->assertDatabaseHas('students', ['name' => 'Ada Lovelace']);
    }

    public function test_store_rejects_empty_payload(): void
    {
        $this->post(route('students.store'), [])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('students', 0);
    }

    public function test_show_renders_student_details(): void
    {
        $student = Student::factory()->create(['name' => 'Ada Lovelace']);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee((string) $student->id)
            ->assertSee('Ada Lovelace');
    }

    public function test_show_returns_404_for_unknown_student(): void
    {
        $this->get(route('students.show', 999))->assertNotFound();
    }

    public function test_edit_renders_existing_student_values(): void
    {
        $student = Student::factory()->create(['name' => 'Ada Lovelace']);

        $this->get(route('students.edit', $student))
            ->assertOk()
            ->assertSee('value="Ada Lovelace"', false);
    }

    public function test_update_changes_student_and_redirects_to_show(): void
    {
        $student = Student::factory()->create();

        $this->put(route('students.update', $student), ['name' => 'Ada Lovelace'])
            ->assertRedirect(route('students.show', $student))
            ->assertSessionHas('status', 'Student updated successfully.');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Ada Lovelace',
        ]);
    }

    public function test_update_rejects_empty_name(): void
    {
        $student = Student::factory()->create(['name' => 'Ada Lovelace']);

        $this->put(route('students.update', $student), ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->assertSame('Ada Lovelace', $student->fresh()->name);
    }

    public function test_destroy_deletes_student_and_redirects_to_index(): void
    {
        $student = Student::factory()->create();

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'))
            ->assertSessionHas('status', 'Student deleted successfully.');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_store_uploads_student_image_and_displays_it(): void
    {
        Storage::fake('public');

        $this->post(route('students.store'), [
            'name' => 'Ada Lovelace',
            'image' => UploadedFile::fake()->image('ada.jpg'),
        ])->assertRedirect();

        $student = Student::where('name', 'Ada Lovelace')->firstOrFail();

        Storage::disk('public')->assertExists($student->image_path);
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'image_path' => $student->image_path,
        ]);

        $this->get(route('students.show', $student))
            ->assertOk()
            ->assertSee(asset('storage/'.$student->image_path), false);
    }

    public function test_store_rejects_non_image_upload(): void
    {
        Storage::fake('public');

        $this->post(route('students.store'), [
            'name' => 'Ada Lovelace',
            'image' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('students', 0);
        Storage::disk('public')->assertEmpty();
    }

    public function test_store_rejects_image_larger_than_two_megabytes(): void
    {
        Storage::fake('public');

        $this->post(route('students.store'), [
            'name' => 'Ada Lovelace',
            'image' => UploadedFile::fake()->image('large.jpg')->size(2049),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('students', 0);
        Storage::disk('public')->assertEmpty();
    }

    public function test_update_replaces_image_and_deletes_previous_file(): void
    {
        Storage::fake('public');

        $oldImagePath = UploadedFile::fake()->image('old.jpg')->store('students', 'public');
        $student = Student::factory()->create(['image_path' => $oldImagePath]);

        $this->put(route('students.update', $student), [
            'name' => 'Ada Lovelace',
            'image' => UploadedFile::fake()->image('new.png'),
        ])->assertRedirect(route('students.show', $student));

        $newImagePath = $student->fresh()->image_path;

        $this->assertNotSame($oldImagePath, $newImagePath);
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Ada Lovelace',
            'image_path' => $newImagePath,
        ]);
        Storage::disk('public')->assertExists($newImagePath);
        Storage::disk('public')->assertMissing($oldImagePath);
    }

    public function test_destroy_deletes_student_image_file(): void
    {
        Storage::fake('public');

        $imagePath = UploadedFile::fake()->image('ada.jpg')->store('students', 'public');
        $student = Student::factory()->create(['image_path' => $imagePath]);

        $this->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }
}
