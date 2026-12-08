<?php

namespace Tests\Feature;

use App\Enums\BlockGroup;
use App\Enums\QuotationStatus;
use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\ContentBlock;
use App\Models\Menu;
use App\Models\Page;
use App\Models\QuotationRequest;
use App\Models\Role;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\SocialLink;
use App\Models\Testimonial;
use App\Models\User;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    public function test_service_can_be_created_published_and_sent_to_trash_and_restored(): void
    {
        $user = $this->admin();
        $category = ServiceCategory::create(['name' => 'Fornecimento', 'is_published' => true]);

        $this->actingAs($user)->post(route('admin.services.store'), [
            'title' => 'Produtos de higiene', 'category_id' => $category->id, 'excerpt' => 'Resumo', 'body' => '<p>Texto <script>x</script></p>',
            'items' => "Detergentes\n\nLuvas", 'action' => 'publish', 'robots_index' => 1,
        ])->assertRedirect();

        $service = Service::firstWhere('title', 'Produtos de higiene');
        $this->assertTrue($service->isPublished());
        $this->assertSame('produtos-de-higiene', $service->slug);
        $this->assertStringNotContainsString('<script>', $service->body);
        $this->assertSame("Detergentes\nLuvas", $service->items);

        $this->actingAs($user)->delete(route('admin.services.destroy', $service))->assertRedirect();
        $this->assertSoftDeleted($service);
        $this->actingAs($user)->patch(route('admin.services.restore', $service->id))->assertRedirect();
        $this->assertNotSoftDeleted($service);
    }

    public function test_page_can_be_created_and_system_page_slug_is_protected(): void
    {
        $user = $this->admin();
        $this->actingAs($user)->post(route('admin.pages.store'), ['title' => 'Termos de utilização', 'is_published' => 1, 'robots_index' => 1])->assertRedirect();
        $this->assertDatabaseHas('pages', ['slug' => 'termos-de-utilizacao', 'is_published' => true]);

        $system = Page::create(['slug' => 'contactos', 'title' => 'Contactos', 'is_system' => true, 'is_published' => true]);
        $this->actingAs($user)->delete(route('admin.pages.destroy', $system))->assertSessionHas('error');
        $this->assertDatabaseHas('pages', ['id' => $system->id]);
    }

    public function test_content_block_with_link_and_example_flag(): void
    {
        $this->actingAs($this->admin())->post(route('admin.blocks.store'), [
            'group' => BlockGroup::Slides->value, 'title' => 'Slide', 'subtitle' => 'Topo', 'link_url' => '/servicos', 'link_label' => 'Ver', 'is_published' => 1, 'is_example' => 1,
        ])->assertRedirect(route('admin.blocks.index', ['grupo' => 'slides']));

        $block = ContentBlock::firstWhere('title', 'Slide');
        $this->assertSame('/servicos', $block->link_url);
        $this->assertTrue($block->is_example);

        $this->actingAs($this->admin())->post(route('admin.blocks.store'), [
            'group' => BlockGroup::Slides->value, 'title' => 'Mau', 'link_url' => 'javascript:alert(1)', 'link_label' => 'x',
        ])->assertSessionHasErrors('link_url');
    }

    public function test_settings_are_saved_and_shown_on_the_site(): void
    {
        $this->actingAs($this->admin())->put(route('admin.settings.update', 'contactos'), [
            'contact__email' => 'geral@example.com', 'contact__phone' => '+244 900 000 000',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertSame('geral@example.com', setting('contact.email'));
    }

    public function test_menu_item_can_be_added_edited_and_removed(): void
    {
        $menu = Menu::create(['location' => 'header', 'name' => 'Menu principal']);
        $user = $this->admin();

        $this->actingAs($user)->post(route('admin.menus.items.store', $menu), ['label' => 'Contactos', 'type' => 'route', 'route_name' => 'contact', 'is_active' => 1])->assertRedirect();
        $item = $menu->items()->first();
        $this->assertSame('contact', $item->route_name);

        $this->actingAs($user)->put(route('admin.menus.items.update', [$menu, $item]), ['label' => 'Fale connosco', 'type' => 'url', 'url' => 'https://example.com', 'route_name' => 'contact', 'is_active' => 1])->assertRedirect();
        $item->refresh();
        $this->assertSame('https://example.com', $item->url);
        $this->assertNull($item->route_name);

        $this->actingAs($user)->delete(route('admin.menus.items.destroy', [$menu, $item]))->assertRedirect();
        $this->assertDatabaseMissing('menu_items', ['id' => $item->id]);
    }

    public function test_social_link_without_label_uses_network_name(): void
    {
        $this->actingAs($this->admin())->post(route('admin.social.store'), ['network' => 'linkedin', 'url' => 'https://linkedin.com/company/x', 'is_active' => 1])->assertRedirect();
        $this->assertSame('LinkedIn', SocialLink::first()->label);
    }

    public function test_client_testimonial_and_sort(): void
    {
        $user = $this->admin();
        $this->actingAs($user)->post(route('admin.clients.store'), ['name' => 'Instituto A', 'is_published' => 1])->assertRedirect();
        $this->actingAs($user)->post(route('admin.clients.store'), ['name' => 'Instituto B', 'is_published' => 1])->assertRedirect();
        [$a, $b] = Client::orderBy('id')->get();
        $this->actingAs($user)->postJson(route('admin.clients.sort'), ['ids' => [$b->id, $a->id]])->assertOk();
        $this->assertSame(['Instituto B', 'Instituto A'], Client::ordered()->pluck('name')->all());

        // Publicar sem autorização é recusado; com autorização, aparece no site.
        $this->actingAs($user)->post(route('admin.testimonials.store'), ['author_name' => 'Ana', 'quote' => 'Bom serviço.', 'is_published' => 1])->assertSessionHasErrors('is_published');
        $this->actingAs($user)->post(route('admin.testimonials.store'), ['author_name' => 'Ana', 'quote' => 'Bom serviço.', 'is_published' => 1, 'is_authorized' => 1])->assertSessionHasNoErrors();
        $this->assertCount(1, Testimonial::visible()->get());
    }

    public function test_quotation_status_change_is_logged_as_note_and_csv_export_works(): void
    {
        $user = $this->admin();
        $quotation = QuotationRequest::create(['reference' => 'PP-2026-0001', 'name' => 'Rui', 'organization' => 'Escola', 'phone' => '923000000', 'email' => 'r@example.com', 'description' => 'Pedido', 'status' => QuotationStatus::Received]);

        $this->actingAs($user)->get(route('admin.quotations.show', $quotation))->assertOk()->assertSee('PP-2026-0001');
        $this->actingAs($user)->patch(route('admin.quotations.update', $quotation), ['status' => 'analysis'])->assertRedirect();
        $this->assertSame(QuotationStatus::Analysis, $quotation->refresh()->status);
        $this->assertSame(1, $quotation->notes()->count());

        $this->actingAs($user)->post(route('admin.quotations.notes.store', $quotation), ['body' => 'Ligar amanhã'])->assertRedirect();
        $this->assertSame(2, $quotation->notes()->count());

        $csv = $this->actingAs($user)->get(route('admin.quotations.export'));
        $csv->assertOk();
        $this->assertStringContainsString('PP-2026-0001', $csv->streamedContent());
    }

    public function test_messages_are_marked_read_on_open_and_bulk_deleted(): void
    {
        $user = $this->admin();
        $message = ContactMessage::create(['name' => 'Rui', 'email' => 'r@example.com', 'subject' => 'Pedido', 'message' => 'Olá']);
        $this->actingAs($user)->get(route('admin.messages.show', $message))->assertOk();
        $this->assertNotNull($message->refresh()->read_at);

        $this->actingAs($user)->post(route('admin.messages.bulk'), ['ids' => [$message->id], 'action' => 'delete'])->assertRedirect();
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_roles_and_users(): void
    {
        $super = $this->superAdmin();
        $editor = Role::firstWhere('slug', 'editor');

        $this->actingAs($super)->put(route('admin.roles.update', $editor), ['name' => 'Editor de Conteúdos', 'permissions' => ['pages.manage']])->assertRedirect();
        $this->assertSame(['pages.manage'], $editor->fresh()->permissionKeys());

        $superRole = Role::firstWhere('slug', 'super-admin');
        $this->actingAs($super)->get(route('admin.roles.edit', $superRole))->assertForbidden();

        $this->actingAs($super)->post(route('admin.users.store'), [
            'name' => 'Novo', 'email' => 'novo@example.com', 'role_id' => $editor->id, 'is_active' => 1,
            'password' => 'SenhaSegura123', 'password_confirmation' => 'SenhaSegura123',
        ])->assertRedirect(route('admin.users.index'));
        $this->assertNotSame('SenhaSegura123', User::firstWhere('email', 'novo@example.com')->password);

        // O último Super Administrador não pode perder o acesso.
        $this->actingAs($super)->put(route('admin.users.update', $super), ['name' => $super->name, 'email' => $super->email, 'role_id' => $editor->id, 'is_active' => 1])->assertSessionHas('error');
        $this->assertTrue($super->fresh()->isSuperAdmin());
    }

    public function test_admin_cannot_promote_to_super_admin(): void
    {
        $admin = $this->admin();
        $superRole = Role::firstWhere('slug', 'super-admin');
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'X', 'email' => 'x@example.com', 'role_id' => $superRole->id, 'is_active' => 1,
            'password' => 'SenhaSegura123', 'password_confirmation' => 'SenhaSegura123',
        ])->assertForbidden();
    }
}
