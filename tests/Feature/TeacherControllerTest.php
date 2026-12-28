<?php

namespace Tests\Feature;

use App\Models\Teacher;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TeacherControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_renders_all_teachers(): void
    {
        Teacher::factory()->create(['name' => 'Alice Johnson']);
        Teacher::factory()->create(['name' => 'Bob Smith']);

        $response = $this->get(route('teachers.index'));

        $response->assertOk()
            ->assertSee('Alice Johnson')
            ->assertSee('Bob Smith');
    }

    public function test_create_renders_the_teacher_form(): void
    {
        $response = $this->get(route('teachers.create'));

        $response->assertOk()
            ->assertSee('name', false)
            ->assertSee('age', false)
            ->assertSee('salary', false)
            ->assertSee('experience', false);
    }

    public function test_store_creates_a_teacher_and_redirects_to_show(): void
    {
        $response = $this->post(route('teachers.store'), $this->validTeacherData([
            'name' => 'Carol White',
            'age' => 42,
            'salary' => '65000.50',
            'experience' => 12,
        ]));

        $teacher = Teacher::firstOrFail();

        $response->assertRedirect(route('teachers.show', $teacher))
            ->assertSessionHas('status', 'Teacher created successfully.');

        $this->assertDatabaseHas('teachers', [
            'id' => $teacher->id,
            'name' => 'Carol White',
            'age' => 42,
            'salary' => '65000.50',
            'experience' => 12,
            'image_path' => null,
        ]);
    }

    public function test_store_rejects_empty_payload(): void
    {
        $response = $this->post(route('teachers.store'), []);

        $response->assertSessionHasErrors(['name', 'age', 'salary', 'experience']);

        $this->assertDatabaseCount('teachers', 0);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @param  array<string, string>  $errors
     */
    #[DataProvider('invalidTeacherInputs')]
    public function test_store_rejects_out_of_range_values(array $overrides, array $errors): void
    {
        $response = $this->post(route('teachers.store'), $this->validTeacherData($overrides));

        $response->assertSessionHasErrors($errors);

        $this->assertDatabaseCount('teachers', 0);
    }

    /**
     * @return array<string, array{0: array<string, mixed>, 1: array<string, string>}>
     */
    public static function invalidTeacherInputs(): array
    {
        return [
            'age below minimum' => [
                ['age' => 17],
                ['age' => 'The age field must be between 18 and 100.'],
            ],
            'age above maximum' => [
                ['age' => 101],
                ['age' => 'The age field must be between 18 and 100.'],
            ],
            'negative salary' => [
                ['salary' => -1],
                ['salary' => 'The salary field must be at least 0.'],
            ],
            'negative experience' => [
                ['experience' => -1],
                ['experience' => 'The experience field must be between 0 and 80.'],
            ],
            'experience above maximum' => [
                ['experience' => 81],
                ['experience' => 'The experience field must be between 0 and 80.'],
            ],
        ];
    }

    public function test_store_rejects_non_image_upload(): void
    {
        Storage::fake('public');

        $response = $this->post(route('teachers.store'), $this->validTeacherData([
            'image' => UploadedFile::fake()->create('notes.txt', 10),
        ]));

        $response->assertSessionHasErrors(['image']);

        $this->assertDatabaseCount('teachers', 0);
    }

    public function test_store_saves_an_uploaded_photo(): void
    {
        Storage::fake('public');

        $response = $this->post(route('teachers.store'), $this->validTeacherData([
            'image' => UploadedFile::fake()->image('teacher.jpg'),
        ]));

        $teacher = Teacher::firstOrFail();

        $response->assertRedirect(route('teachers.show', $teacher));

        $this->assertNotNull($teacher->image_path);
        Storage::disk('public')->assertExists($teacher->image_path);
    }

    public function test_show_displays_the_teacher(): void
    {
        $teacher = Teacher::factory()->create([
            'name' => 'David Brown',
            'age' => 35,
            'salary' => 72000,
            'experience' => 8,
        ]);

        $response = $this->get(route('teachers.show', $teacher));

        $response->assertOk()
            ->assertSee('David Brown')
            ->assertSee('35')
            ->assertSee('72,000.00')
            ->assertSee('8 yrs');
    }

    public function test_show_returns_404_for_missing_teacher(): void
    {
        $this->get(route('teachers.show', 9999))->assertNotFound();
    }

    public function test_edit_renders_the_teacher_form(): void
    {
        $teacher = Teacher::factory()->create(['name' => 'Eva Green']);

        $response = $this->get(route('teachers.edit', $teacher));

        $response->assertOk()
            ->assertSee('Eva Green')
            ->assertSee(route('teachers.update', $teacher), false);
    }

    public function test_update_changes_the_teacher_and_redirects_to_show(): void
    {
        $teacher = Teacher::factory()->create(['name' => 'Frank Old']);

        $response = $this->put(route('teachers.update', $teacher), $this->validTeacherData([
            'name' => 'Frank New',
            'age' => 50,
            'salary' => '88000.00',
            'experience' => 20,
        ]));

        $response->assertRedirect(route('teachers.show', $teacher))
            ->assertSessionHas('status', 'Teacher updated successfully.');

        $this->assertDatabaseHas('teachers', [
            'id' => $teacher->id,
            'name' => 'Frank New',
            'age' => 50,
            'salary' => '88000.00',
            'experience' => 20,
        ]);
    }

    public function test_update_rejects_invalid_data_without_changing_the_teacher(): void
    {
        $teacher = Teacher::factory()->create(['name' => 'Grace Hopper']);

        $response = $this->put(route('teachers.update', $teacher), $this->validTeacherData([
            'name' => '',
            'age' => 15,
        ]));

        $response->assertSessionHasErrors(['name', 'age']);

        $this->assertSame('Grace Hopper', $teacher->fresh()->name);
    }

    public function test_update_replaces_photo_and_deletes_the_previous_one(): void
    {
        Storage::fake('public');

        $oldPath = UploadedFile::fake()->image('old.jpg')->store('teachers', 'public');
        $teacher = Teacher::factory()->create(['image_path' => $oldPath]);

        $response = $this->put(route('teachers.update', $teacher), $this->validTeacherData([
            'image' => UploadedFile::fake()->image('new.png'),
        ]));

        $response->assertRedirect(route('teachers.show', $teacher));

        $newPath = $teacher->fresh()->image_path;
        $this->assertNotNull($newPath);
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertExists($newPath);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_destroy_deletes_the_teacher_and_its_photo(): void
    {
        Storage::fake('public');

        $imagePath = UploadedFile::fake()->image('teacher.jpg')->store('teachers', 'public');
        $teacher = Teacher::factory()->create(['image_path' => $imagePath]);

        $response = $this->delete(route('teachers.destroy', $teacher));

        $response->assertRedirect(route('teachers.index'))
            ->assertSessionHas('status', 'Teacher deleted successfully.');

        $this->assertDatabaseMissing('teachers', ['id' => $teacher->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_json_returns_all_teachers(): void
    {
        Teacher::factory()->create(['name' => 'Hana Kim']);
        Teacher::factory()->create(['name' => 'Ivan Petrov']);

        $response = $this->get(route('teachers.json'));

        $response->assertOk()
            ->assertJsonCount(2)
            ->assertJsonPath('0.name', 'Hana Kim')
            ->assertJsonPath('1.name', 'Ivan Petrov');
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validTeacherData(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Jane Doe',
            'age' => 40,
            'salary' => 60000,
            'experience' => 10,
        ], $overrides);
    }
}
