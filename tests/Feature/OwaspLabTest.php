<?php

namespace Tests\Feature;

use App\Models\LabNote;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwaspLabTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_unsafe_note_endpoint_exposes_another_users_note(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $note = LabNote::create([
            'user_id' => $bob->id, 'title' => 'Bob secret', 'body' => 'Private training text',
        ]);

        $this->actingAs($alice)->get("/lab/unsafe/notes/{$note->id}")
            ->assertOk()->assertSeeText('Bob secret');
    }

    public function test_safe_note_endpoint_blocks_another_users_note(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $note = LabNote::create([
            'user_id' => $bob->id, 'title' => 'Bob secret', 'body' => 'Private training text',
        ]);

        $this->actingAs($alice)->get("/lab/safe/notes/{$note->id}")
            ->assertNotFound();
    }

    public function test_sql_injection_bypasses_only_the_unsafe_search(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        LabNote::create(['user_id' => $bob->id,
            'title' => 'Bob hidden record', 'body' => 'Private training data']);
        $payload = rawurlencode("%' OR 1=1 -- -");

        $this->actingAs($alice)->get("/lab/unsafe/search?q={$payload}")
            ->assertOk()->assertSeeText('Bob hidden record');
        $this->actingAs($alice)->get("/lab/safe/search?q={$payload}")
            ->assertOk()->assertDontSeeText('Bob hidden record');
    }

    public function test_blade_escapes_the_xss_payload_in_safe_view(): void
    {
        $alice = User::factory()->create();
        $payload = '<img src=x onerror="alert(1)">';
        $note = LabNote::create([
            'user_id' => $alice->id, 'title' => 'XSS exercise', 'body' => $payload,
        ]);

        $this->actingAs($alice)->get("/lab/unsafe/notes/{$note->id}")
            ->assertSee($payload, false);
        $this->actingAs($alice)->get("/lab/safe/notes/{$note->id}")
            ->assertSee(e($payload), false)
            ->assertDontSee($payload, false);
    }
}
