<?php

namespace Tests\Feature;

use App\Models\{Course, Enrollment, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    public function test_guest_sees_catalog_but_not_admin(): void
    {
        $this->get(route('courses.index'))->assertOk();
        $this->get(route('admin.index'))->assertRedirect(route('login'));
        $draft = Course::where('status', 'draft')->firstOrFail();
        $this->get(route('courses.show', $draft))->assertNotFound();
    }

    public function test_user_cannot_access_admin(): void
    {
        $user = User::where('role', 'user')->firstOrFail();
        $this->actingAs($user)->get(route('admin.index'))->assertForbidden();
    }

    public function test_full_course_rejects_new_enrollment(): void
    {
        $user = User::factory()->create();
        $course = Course::where('code', 'Д-002')->firstOrFail(); // квота 5, заявок 5
        $this->actingAs($user)->from(route('courses.show', $course))
            ->post(route('enrollments.store', $course))
            ->assertSessionHasErrors('enrollment');
        $this->assertSame(5, $course->activeEnrollments()->count());
        $this->assertDatabaseMissing('enrollments', [
            'course_id' => $course->id, 'user_id' => $user->id,
        ]);
    }

    public function test_cancel_and_reactivate_without_duplicate(): void
    {
        $enrollment = Enrollment::where('status', 'active')->firstOrFail();
        $course = $enrollment->course;
        $this->actingAs($enrollment->user)->from(route('courses.show', $course))
            ->delete(route('enrollments.destroy', $course))->assertSessionHasNoErrors();
        $this->assertSame('cancelled', $enrollment->fresh()->status);
        $this->post(route('enrollments.store', $course))->assertSessionHasNoErrors();
        $this->assertSame('active', $enrollment->fresh()->status);
        $this->post(route('enrollments.store', $course))->assertSessionHasErrors('enrollment');
        $this->assertSame(1, Enrollment::where('course_id', $course->id)
            ->where('user_id', $enrollment->user_id)->count());
    }

    public function test_guest_cannot_enroll_and_archived_course_is_closed(): void
    {
        $course = Course::where('code', 'Д-001')->firstOrFail();
        $this->post(route('enrollments.store', $course))->assertRedirect(route('login'));

        $user = User::factory()->create();
        $archived = Course::where('status', 'archived')->firstOrFail();
        $this->actingAs($user)->post(route('enrollments.store', $archived))
            ->assertSessionHasErrors('enrollment');
    }

    public function test_missing_course_returns_404(): void
    {
        $this->get('/courses/999999')->assertNotFound();
    }
}
