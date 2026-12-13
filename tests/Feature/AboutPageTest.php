<?php

namespace Tests\Feature;

use App\Models\{SiteSetting, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@eduportal.test')->first();
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Антонець Аліна Юріївна',
            'tagline' => 'Кураторка навчального порталу EduPortal',
            'status' => 'Курсантка 4 курсу',
            'specialization' => 'Вебпрограмування',
            'group' => 'С-54',
            'goal' => "Перший абзац мети сторінки, достатньо довгий.\n\nДругий абзац мети.",
            'directions' => [
                ['title' => 'Laravel', 'text' => 'Маршрути, контролери, політики.'],
                ['title' => '', 'text' => ''],
            ],
        ], $override);
    }

    public function test_page_shows_defaults_before_first_save(): void
    {
        $this->get('/about')->assertOk()->assertSee('Антонець Аліна')->assertSee('Серверна веброзробка');
    }

    public function test_only_admin_can_open_and_save_editor(): void
    {
        $this->get('/admin/about')->assertRedirect('/login');
        $listener = User::where('email', 'alisa@eduportal.test')->first();
        $this->actingAs($listener)->get('/admin/about')->assertForbidden();
        $this->actingAs($listener)->put('/admin/about', $this->payload())->assertForbidden();
        $this->assertDatabaseCount('site_settings', 0);
    }

    public function test_admin_saves_page_and_changes_are_visible(): void
    {
        $this->actingAs($this->admin())->get('/admin/about')->assertOk()->assertSee('Зберегти зміни');

        $this->actingAs($this->admin())->put('/admin/about', $this->payload())
            ->assertRedirect('/admin/about')
            ->assertSessionHas('success');

        $stored = SiteSetting::where('key', SiteSetting::ABOUT)->first();
        $this->assertSame($this->admin()->id, $stored->updated_by);
        $this->assertCount(1, $stored->value['directions']);

        $this->get('/about')->assertOk()
            ->assertSee('Антонець Аліна Юріївна')
            ->assertSee('Курсантка 4 курсу')
            ->assertSee('Другий абзац мети.')
            ->assertSee('Маршрути, контролери, політики.')
            ->assertDontSee('Серверна веброзробка');
    }

    public function test_validation_rejects_bad_input(): void
    {
        $this->actingAs($this->admin())
            ->put('/admin/about', $this->payload(['name' => '', 'goal' => 'коротко', 'directions' => [['title' => '', 'text' => '']]]))
            ->assertSessionHasErrors(['name', 'goal', 'directions']);
        $this->assertDatabaseCount('site_settings', 0);
    }

    public function test_html_is_escaped_on_public_page(): void
    {
        $this->actingAs($this->admin())->put('/admin/about', $this->payload(['tagline' => '<script>alert(1)</script>']));
        $this->get('/about')->assertDontSee('<script>alert(1)</script>', false)->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }
}
