<?php

namespace Tests\Feature;

use App\Models\Appeal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppealPolicyTest extends TestCase
{
    use RefreshDatabase;

    private User $alisa;
    private User $bohdan;
    private Appeal $appeal;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->alisa = User::factory()->create();
        $this->bohdan = User::factory()->create();
        $this->appeal = Appeal::create(['user_id' => $this->bohdan->id,
            'title' => 'Звернення Богдана', 'description' => 'Приватний текст звернення']);
    }

    public function test_unsafe_route_exposes_foreign_appeal(): void
    {
        $this->actingAs($this->alisa)->get("/lab/unsafe/appeals/{$this->appeal->id}")
            ->assertOk()->assertSeeText('Приватний текст звернення');
    }

    public function test_policy_blocks_foreign_appeal(): void
    {
        $this->actingAs($this->alisa)->get(route('appeals.show', $this->appeal))
            ->assertForbidden();
    }

    public function test_owner_and_admin_can_view_appeal(): void
    {
        $this->actingAs($this->bohdan)->get(route('appeals.show', $this->appeal))
            ->assertOk()->assertSeeText('Звернення Богдана');
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get(route('appeals.show', $this->appeal))->assertOk();
    }
}
