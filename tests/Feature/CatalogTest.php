<?php

namespace Tests\Feature;

use App\Models\Direction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    public function test_pagination_shows_nine_published_courses(): void
    {
        $this->get(route('courses.index'))->assertOk()
            ->assertViewHas('courses', fn ($p) => $p->count() === 9 && $p->total() === 13);
        $this->get(route('courses.index', ['page' => 2]))
            ->assertViewHas('courses', fn ($p) => $p->count() === 4);
    }

    public function test_filters_and_hidden_statuses(): void
    {
        $this->get(route('courses.index', ['q' => 'Laravel']))->assertSee('Д-001');
        $security = Direction::where('slug', 'security')->first();
        $this->get(route('courses.index', ['direction' => $security->id]))
            ->assertViewHas('courses', fn ($p) => $p->total() === 2);
        $this->get(route('courses.index', ['q' => 'Основи UX']))->assertDontSee('Д-014');
        $this->get(route('courses.index', ['from' => '2027-01-10', 'to' => '2027-01-01']))
            ->assertRedirect(route('courses.index'));
    }

    public function test_catalog_card_shows_required_fields(): void
    {
        $this->seed();
        $course = \App\Models\Course::where('code', 'Д-001')->firstOrFail();
        $this->get(route('courses.index'))->assertOk()
            ->assertSee('data-course-card', false)
            ->assertSee('images/placeholder.png', false)
            ->assertSee($course->title)
            ->assertSee($course->direction->name)
            ->assertSee($course->starts_at->format('d.m.Y H:i'))
            ->assertSee('Вільних місць: '.$course->available_places)
            ->assertSee('Детальніше');
    }
}
