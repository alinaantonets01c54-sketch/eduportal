<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed();
        return User::where('role', 'admin')->firstOrFail();
    }

    public function test_tasks_json_list_and_create(): void          // ПР 3-10
    {
        $this->actingAs($this->admin())->getJson('/tasks')->assertOk()->assertJsonCount(3);
        $this->postJson('/tasks', ['title' => 'Підготувати звіт'])
            ->assertCreated()->assertJsonPath('title', 'Підготувати звіт');
        $this->postJson('/tasks', ['title' => ''])->assertStatus(422)->assertJsonValidationErrors('title');
    }

    public function test_tasks_data_api(): void                     // ПР 3-11
    {
        $this->actingAs($this->admin())->getJson('/tasks/data')->assertOk()->assertJsonStructure(['data' => [['id', 'title']]]);
        $this->postJson('/tasks/data', ['title' => 'Підготувати звіт', 'description' => 'До п’ятниці'])
            ->assertCreated()->assertJsonPath('message', 'Task created');
        $this->postJson('/tasks/data', ['title' => str_repeat('a', 101)])->assertStatus(422);
        $this->postJson('/tasks/data', ['title' => 'Ok title', 'description' => str_repeat('b', 256)])
            ->assertStatus(422)->assertJsonValidationErrors('description');
    }

    public function test_listener_and_guest_have_no_access(): void
    {
        $this->seed();
        $this->getJson('/tasks/data')->assertUnauthorized();
        $user = User::where('role', 'user')->first();
        $this->actingAs($user)->getJson('/tasks')->assertForbidden();
    }
}
