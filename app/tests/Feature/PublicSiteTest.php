<?php

namespace Tests\Feature;

use App\Enums\PublishStatus;
use App\Mail\NewContactMessage;
use App\Mail\NewQuotationRequest;
use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Models\Partner;
use App\Models\QuotationRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** Site público: páginas interiores, formulários e pesquisa. */
class PublicSiteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Storage::fake('quotations');
        config(['mail.admin_notify' => 'gestao@example.com']);
    }

    public function test_paginas_publicas_respondem(): void
    {
        $service = $this->makeService();
        $project = $this->makeProject(['service_id' => $service->id]);
        Client::create(['name' => 'Ministério da Educação', 'sector' => 'Administração pública', 'is_published' => true]);
        Partner::create(['name' => 'Parceiro de Teste', 'collaboration_area' => 'Logística', 'is_published' => true]);
        Page::create(['slug' => 'politica-de-privacidade', 'title' => 'Política de Privacidade', 'body' => '<p>Texto.</p>', 'is_published' => true]);

        foreach (['/', '/sobre-nos', '/servicos', '/projectos', '/clientes', '/parceiros', '/contactos', '/solicitar-proposta', '/pesquisa', '/p/politica-de-privacidade'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/servicos/'.$service->slug)->assertOk()
            ->assertSee($service->title)
            ->assertSee('trucker__main-sitebar', false)
            ->assertSee(route('quotation', ['servico' => $service->slug]), false);

        $this->get('/projectos/'.$project->slug)->assertOk()->assertSee($project->title)->assertSee('Ficha do projecto');
        $this->get('/clientes')->assertSee('Ministério da Educação')->assertSee('ME');
        $this->get('/parceiros')->assertSee('Parceiro de Teste')->assertSee('Logística');
    }

    public function test_conteudo_nao_publicado_devolve_404_com_a_pagina_do_template(): void
    {
        $draft = $this->makeService(['title' => 'Serviço em rascunho', 'status' => PublishStatus::Draft]);

        $this->get('/servicos/'.$draft->slug)->assertNotFound()->assertSee('trucker__404-area', false);
        $this->get('/pagina-inexistente')->assertNotFound()->assertSee(route('search'), false);
    }

    public function test_pesquisa_encontra_servicos_e_projectos(): void
    {
        $this->makeService(['title' => 'Transporte de mercadorias']);
        $this->makeProject(['title' => 'Transporte escolar em Luanda']);
        $this->makeService(['title' => 'Outro serviço']);

        $this->get('/pesquisa?q=transporte')->assertOk()
            ->assertSee('2 resultados')
            ->assertSee('Transporte de mercadorias')
            ->assertSee('Transporte escolar em Luanda');

        $this->get('/pesquisa?q=x')->assertOk()->assertSee('pelo menos 2 caracteres');
        $this->get('/pesquisa?q=inexistente')->assertOk()->assertSee('Sem resultados');
    }

    public function test_formulario_de_contacto_grava_e_notifica(): void
    {
        $this->get('/contactos')->assertOk();
        $this->travel(10)->seconds();

        $this->post('/contactos', [
            'name' => 'Maria Teste', 'email' => 'Maria@Example.com', 'phone' => '+244 923 000 000',
            'subject' => 'Pedido de informação', 'message' => 'Gostaria de saber mais sobre os serviços.', 'consent' => '1',
        ])->assertRedirect(route('contact'))->assertSessionHas('form_success');

        $message = ContactMessage::sole();
        $this->assertSame('maria@example.com', $message->email);
        Mail::assertSent(NewContactMessage::class);
        $this->get('/contactos')->assertSee('Mensagem enviada.');
    }

    public function test_formulario_de_contacto_valida_e_mostra_erros(): void
    {
        $this->from('/contactos')->post('/contactos', ['name' => '', 'email' => 'invalido'])
            ->assertRedirect('/contactos')
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message', 'consent']);

        $this->get('/contactos')->assertSee('ed-field-error', false)->assertSee('Verifique os campos assinalados.');
        $this->assertSame(0, ContactMessage::count());
    }

    public function test_honeypot_descarta_o_envio_sem_gravar(): void
    {
        $this->post('/contactos', [
            'name' => 'Robô', 'email' => 'robo@example.com', 'subject' => 'Spam', 'message' => 'Mensagem automática de spam.',
            'consent' => '1', 'website' => 'http://spam.example',
        ])->assertRedirect(route('contact'));

        $this->assertSame(0, ContactMessage::count());
        Mail::assertNothingSent();
    }

    public function test_pedido_de_proposta_grava_anexos_e_notifica(): void
    {
        $service = $this->makeService();

        $this->get('/solicitar-proposta?servico='.$service->slug.'&email=cliente@example.com')->assertOk()
            ->assertSee('value="cliente@example.com"', false)
            ->assertSee('<option value="'.$service->id.'" selected', false);
        $this->travel(10)->seconds();

        $this->post('/solicitar-proposta', [
            'name' => 'João Teste', 'organization' => 'Escola Primária n.º 1', 'email' => 'joao@example.com',
            'phone' => '+244 923 111 222', 'service_id' => $service->id,
            'description' => 'Precisamos de 200 resmas de papel A4 entregues em Luanda.',
            'attachments' => [UploadedFile::fake()->createWithContent('caderno.pdf', "%PDF-1.4
1 0 obj << /Type /Catalog >> endobj
trailer << /Root 1 0 R >>
%%EOF
")],
            'consent' => '1',
        ])->assertRedirect()->assertSessionHas('form_success');

        $quotation = QuotationRequest::sole();
        $this->assertSame($service->id, $quotation->service_id);
        $this->assertCount(1, $quotation->attachments);
        Storage::disk('quotations')->assertExists($quotation->attachments->first()->path);
        Mail::assertSent(NewQuotationRequest::class);
    }

    public function test_pedido_de_proposta_rejeita_anexo_nao_permitido(): void
    {
        $this->from('/solicitar-proposta')->post('/solicitar-proposta', [
            'name' => 'João Teste', 'organization' => 'Escola', 'email' => 'joao@example.com', 'phone' => '923111222',
            'description' => 'Descrição suficientemente longa para validar.',
            'attachments' => [UploadedFile::fake()->create('script.exe', 10, 'application/octet-stream')],
            'consent' => '1',
        ])->assertSessionHasErrors('attachments.0');

        $this->assertSame(0, QuotationRequest::count());
    }
}
