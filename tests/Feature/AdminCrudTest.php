<?php

namespace Tests\Feature;

use App\Models\{Course, Direction, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'code' => 'Д-016',
            'title' => 'Тестова дисципліна EduPortal',
            'description' => 'Опис тестової дисципліни для перевірки CRUD.',
            'direction_id' => Direction::first()->id,
            'starts_at' => now()->addDays(10)->format('Y-m-d\TH:i'),
            'ends_at' => now()->addDays(40)->format('Y-m-d\TH:i'),
            'capacity' => 20,
            'status' => 'published',
        ], $override);
    }

    public function test_admin_creates_and_updates_course(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->post(route('admin.courses.store'), $this->payload())
            ->assertRedirect(route('admin.courses.index'));
        $course = Course::where('code', 'Д-016')->firstOrFail();
        $this->assertSame($admin->id, $course->created_by);

        $this->put(route('admin.courses.update', $course), $this->payload(['capacity' => 25]))
            ->assertRedirect(route('admin.courses.index'));
        $this->assertSame(25, $course->fresh()->capacity);
    }

    public function test_user_gets_403_on_admin_crud(): void
    {
        $user = User::where('role', 'user')->firstOrFail();
        $this->actingAs($user)->post(route('admin.courses.store'), $this->payload())->assertForbidden();
        $this->get(route('admin.courses.create'))->assertForbidden();
    }

    public function test_destroy_archives_course_with_enrollments(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $course = Course::where('code', 'Д-001')->firstOrFail();
        $count = $course->enrollments()->count();
        $this->actingAs($admin)->delete(route('admin.courses.destroy', $course));
        $this->assertSame('archived', $course->fresh()->status);
        $this->assertSame($count, $course->enrollments()->count());
    }

    public function test_destroy_deletes_course_without_enrollments(): void
    {
        $admin = User::where('role', 'admin')->firstOrFail();
        $course = Course::where('code', 'Д-014')->firstOrFail();
        $this->actingAs($admin)->delete(route('admin.courses.destroy', $course));
        $this->assertModelMissing($course);
    }

    public function test_admin_views_course_details(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();
        $course = Course::where('code', 'Д-001')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.courses.show', $course))->assertOk()
            ->assertSee($course->title)->assertSee('Активні заявки');
    }
}
