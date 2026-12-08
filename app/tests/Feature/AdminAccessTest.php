<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/servicos')->assertRedirect(route('admin.login'));
    }

    public function test_login_page_loads(): void
    {
        $this->get(route('admin.login'))->assertOk()->assertSee('password', false);
    }

    public function test_user_can_log_in_with_valid_credentials(): void
    {
        $user = User::factory()->superAdmin()->create(['email' => 'a@example.com']);

        $this->post(route('admin.login.store'), ['email' => 'a@example.com', 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_inactive_user_cannot_log_in(): void
    {
        User::factory()->superAdmin()->inactive()->create(['email' => 'b@example.com']);

        $this->post(route('admin.login.store'), ['email' => 'b@example.com', 'password' => 'password']);
        $this->assertGuest();
    }

    /** @dataProvider adminPages */
    public function test_super_admin_can_open_every_admin_page(string $route, array $params = []): void
    {
        $this->actingAs($this->superAdmin())->get(route($route, $params))->assertOk();
    }

    public static function adminPages(): array
    {
        return [
            ['admin.dashboard'], ['admin.profile.edit'], ['admin.homepage.edit'],
            ['admin.pages.index'], ['admin.pages.create'], ['admin.services.index'], ['admin.services.create'],
            ['admin.service-categories.index'], ['admin.service-categories.create'], ['admin.projects.index'], ['admin.projects.create'],
            ['admin.project-categories.index'], ['admin.project-categories.create'], ['admin.news.index'], ['admin.news.create'],
            ['admin.gallery.index'], ['admin.gallery.create'], ['admin.clients.index'], ['admin.clients.create'],
            ['admin.partners.index'], ['admin.partners.create'], ['admin.testimonials.index'], ['admin.testimonials.create'],
            ['admin.blocks.index'], ['admin.blocks.create', ['grupo' => 'faq']], ['admin.media.index'],
            ['admin.messages.index'], ['admin.quotations.index'], ['admin.social.index'], ['admin.social.create'],
            ['admin.users.index'], ['admin.users.create'], ['admin.roles.index'], ['admin.roles.create'], ['admin.activity.index'],
            ['admin.settings.edit', ['section' => 'institucional']], ['admin.settings.edit', ['section' => 'contactos']],
            ['admin.settings.edit', ['section' => 'seo']], ['admin.settings.edit', ['section' => 'sobre']],
        ];
    }

    public function test_editor_cannot_manage_users_messages_or_settings(): void
    {
        $editor = $this->editor();

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.messages.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.quotations.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.settings.edit', 'institucional'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.services.index'))->assertOk();
        $this->actingAs($editor)->get(route('admin.settings.edit', 'sobre'))->assertOk();
    }

    public function test_dashboard_loads_for_editor_without_communication_widgets(): void
    {
        $this->actingAs($this->editor())->get(route('admin.dashboard'))->assertOk()->assertDontSee('Pedidos recentes');
    }
}
