<?php

namespace Tests\Feature;

use App\Models\{Course, Direction, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_image_is_stored_and_wrong_files_are_rejected(): void
    {
        $this->withoutVite();
        $this->seed();
        Storage::fake('public');
        $admin = User::where('role', 'admin')->firstOrFail();
        $data = [
            'code' => 'Д-030', 'title' => 'Курс із зображенням',
            'description' => 'Перевірка завантаження зображення для дисципліни.',
            'direction_id' => Direction::first()->id,
            'starts_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDays(20)->format('Y-m-d\TH:i'),
            'capacity' => 10, 'status' => 'published',
        ];

        $this->actingAs($admin)->post(route('admin.courses.store'),
            $data + ['image' => UploadedFile::fake()->create('notes.pdf', 100, 'application/pdf')])
            ->assertSessionHasErrors('image');
        $this->post(route('admin.courses.store'),
            $data + ['image' => UploadedFile::fake()->image('big.jpg')->size(3000)])
            ->assertSessionHasErrors('image');

        $this->post(route('admin.courses.store'), $data + ['image' => UploadedFile::fake()->image('cover.jpg')])
            ->assertSessionHasNoErrors();
        $course = Course::where('code', 'Д-030')->firstOrFail();
        Storage::disk('public')->assertExists($course->image_path);
    }
}
