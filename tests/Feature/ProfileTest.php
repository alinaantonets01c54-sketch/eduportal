<?php

namespace Tests\Feature;

use App\Models\{Course, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_sees_only_own_enrollments(): void
    {
        $this->withoutVite();
        $this->seed();
        $alisa = User::where('email', 'alisa@eduportal.test')->firstOrFail();
        $iryna = User::where('email', 'iryna@eduportal.test')->firstOrFail();
        $alisaCourse = $alisa->enrollments()->with('course')->first()->course;
        $foreign = Course::whereDoesntHave('enrollments', fn ($q) => $q->where('user_id', $alisa->id))
            ->whereHas('enrollments', fn ($q) => $q->where('user_id', $iryna->id))->firstOrFail();

        $this->actingAs($alisa)->get(route('profile').'?user_id='.$iryna->id)
            ->assertOk()->assertSee($alisaCourse->title)->assertDontSee($foreign->title);
    }

    public function test_guest_is_redirected_from_profile(): void
    {
        $this->get(route('profile'))->assertRedirect(route('login'));
    }
}
