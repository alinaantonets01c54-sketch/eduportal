<?php

namespace Tests\Feature;

use App\Models\{Course, Direction, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ValidationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
        $this->admin = User::where('role', 'admin')->firstOrFail();
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'code' => 'Д-020', 'title' => 'Коректна назва курсу',
            'description' => 'Коректна анотація довжиною понад двадцять символів.',
            'direction_id' => Direction::first()->id,
            'starts_at' => now()->addDays(5)->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDays(30)->format('Y-m-d\TH:i'),
            'capacity' => 10, 'status' => 'draft',
        ], $override);
    }

    public function test_boundary_values_are_rejected(): void
    {
        $cases = [
            ['title' => 'Курс'],                                   // 4 символи
            ['description' => str_repeat('а', 19)],
            ['direction_id' => 999999],
            ['starts_at' => now()->subDay()->format('Y-m-d\TH:i')],
            ['ends_at' => now()->addDays(5)->format('Y-m-d\TH:i')], // не пізніше початку
            ['capacity' => 0],
            ['capacity' => 10001],
            ['code' => 'Д-001'],                                    // дубль шифру
        ];
        foreach ($cases as $case) {
            $this->actingAs($this->admin)->post(route('admin.courses.store'), $this->payload($case))
                ->assertSessionHasErrors(array_key_first($case));
        }
        $this->assertDatabaseMissing('courses', ['code' => 'Д-020']);
    }

    public function test_capacity_below_active_enrollments_is_rejected(): void
    {
        $course = Course::where('code', 'Д-001')->firstOrFail(); // 6 активних
        $this->actingAs($this->admin)->put(route('admin.courses.update', $course), $this->payload([
            'code' => 'Д-001', 'capacity' => 5,
            'starts_at' => $course->starts_at->format('Y-m-d\TH:i'),
            'ends_at' => $course->ends_at->format('Y-m-d\TH:i'),
        ]))->assertSessionHasErrors('capacity');
        $this->assertSame(16, $course->fresh()->capacity);
    }
}
