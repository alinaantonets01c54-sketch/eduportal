<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatisticsTest extends TestCase
{
    use RefreshDatabase;

    public function test_statistics_match_seeded_database(): void
    {
        $this->withoutVite();
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.statistics'))->assertOk()
            ->assertViewHas('stats', [
                'Усього дисциплін' => 15, 'Опубліковані' => 13,
                'Користувачів у БД' => 15, 'Активних заявок' => 35,
            ])
            ->assertViewHas('top', fn ($top) => $top->count() === 5
                && $top->first()->code === 'Д-001' && $top->first()->active_enrollments_count === 6);
    }
}
