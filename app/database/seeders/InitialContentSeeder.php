<?php

namespace Database\Seeders;

use App\Enums\BlockGroup;
use App\Models\Client;
use App\Models\ContentBlock;
use App\Models\Media;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Partner;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Testimonial;
use App\Services\MediaService;
use App\Support\Settings;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Conteúdo inicial, retirado da Carta de Apresentação da EDROLAINE (docs/RELATORIO_AUDITORIA.md).
 *
 * Regras seguidas:
 *  - Só informação confirmada pela carta é publicada.
 *  - Informação por confirmar (certificação SNCP) é criada despublicada, com nota interna.
 *  - Todas as fotografias são de banco de imagens: ficam marcadas como ilustrativas (is_placeholder).
 *  - Clientes em texto, sem logótipos (não existem ficheiros oficiais).
 *  - Nenhum projecto é publicado: cria-se apenas um rascunho demonstrativo.
 *
 * Só corre numa base de dados sem conteúdos (não sobrepõe alterações feitas no CMS).
 */
class InitialContentSeeder extends Seeder
{
    private const ASSETS = __DIR__.'/assets';

    /** @var array<string, string> ficheiro => fotógrafo (Unsplash) */
    private const CREDITS = [
        'armazem-empilhadora' => 'Bernd Dittrich', 'armazem-prateleiras' => 'Arno Senoner',
        'armazem-caixas' => 'Ashley', 'armazem-equipa' => 'Centre for Ageing Better',
        'camiao-estrada' => 'Caleb Ruiter', 'camiao-campo' => 'Artem Balashevsky',
        'camioes-parque' => 'Marcin Jozwiak', 'carga-carrinha' => 'Claudio Schwarz',
        'material-escritorio' => 'Volodymyr Hryshchenko', 'material-canetas' => 'Tim Gouw',
        'material-secretaria' => 'Cht Gsml', 'generos-leguminosas' => 'Aysha Manal Arafath',
        'generos-mercearia' => 'Brad', 'generos-armazem' => 'Adair dos Santos',
        'generos-enlatados' => 'Jacob McGowin', 'limpeza-produtos' => 'James Lo',
        'limpeza-luvas' => 'Towfiqu barbhuiya', 'informatica-montagem' => 'JESHOOTS.COM',
        'informatica-tecnico' => 'Valentin Lacoste', 'informatica-rede' => 'Jordan Harrison',
    ];

    /** @var array<string, Media> */
    private array $media = [];

    public function __construct(private readonly MediaService $mediaService) {}

    public function run(): void
    {
        if (Service::withTrashed()->exists() || Page::exists()) {
            $this->command?->info('Já existem conteúdos: InitialContentSeeder ignorado.');

            return;
        }

        DB::transaction(function () {
            $this->importMedia();
            $this->seedSettings();
            $services = $this->seedServices();
            $this->seedClients();
            $this->seedPartners();
            $this->seedBlocks();
            $this->seedExamples();
            $pages = $this->seedPages();
            $this->seedMenus($pages, $services);
            $this->seedDemoProject($services);
        });

        app(Settings::class)->flush();
    }

    private function importMedia(): void
    {
        $import = function (string $file, array $attributes) {
            $key = pathinfo($file, PATHINFO_FILENAME);
            $this->media[$key] = $this->mediaService->importLocal($file, $attributes);
        };

        foreach (glob(self::ASSETS.'/fotos/*.jpg') as $file) {
            $name = pathinfo($file, PATHINFO_FILENAME);
            $import($file, [
                'folder' => $this->folderFor($name),
                'alt' => $this->altFor($name),
                'credit' => (self::CREDITS[$name] ?? 'Unsplash').' / Unsplash',
                'is_placeholder' => true,
            ]);
        }

        foreach (glob(self::ASSETS.'/carta/*.jpg') as $file) {
            $name = pathinfo($file, PATHINFO_FILENAME);
            $import($file, [
                'folder' => $this->folderFor(str_replace('carta-', '', $name)),
                'alt' => $this->altFor($name),
                'credit' => 'Banco de imagens (Carta de Apresentação)',
                'is_placeholder' => true,
            ]);
        }

        $logos = [
            'logo-edrolaine' => 'Logótipo EDROLAINE',
            'logo-edrolaine-claro' => 'Logótipo EDROLAINE (versão clara)',
            'simbolo-edrolaine' => 'Símbolo EDROLAINE',
            'parceiro-g-filhos' => 'G & Filhos, Lda.',
            'parceiro-binary-ao' => 'Binary.ao',
            'parceiro-paulo-lucas-adriano-alves' => 'Paulo Lucas – Adriano Alves',
        ];
        foreach ($logos as $name => $alt) {
            $isPartner = str_starts_with($name, 'parceiro-');
            $import(self::ASSETS."/logos/$name.png", [
                'folder' => $isPartner ? 'clientes-parceiros' : 'logotipos',
                'alt' => $alt,
                'title' => $alt,
                'credit' => $isPartner ? 'Extraído da Carta de Apresentação (baixa resolução — substituir pelo original)' : null,
            ]);
        }
    }

    private function seedSettings(): void
    {
        app(Settings::class)->setMany([
            'branding.logo' => (string) $this->media['logo-edrolaine']->id,
            'branding.logo_light' => (string) $this->media['logo-edrolaine-claro']->id,
            'branding.symbol' => (string) $this->media['simbolo-edrolaine']->id,
            'home.about_image' => (string) $this->media['armazem-equipa']->id,
            'home.banner_image' => (string) $this->media['armazem-empilhadora']->id,
            'home.faq_image' => (string) $this->media['armazem-prateleiras']->id,
            'about.image' => (string) $this->media['carta-armazem-operador']->id,
            'about.mission_image' => (string) $this->media['carga-carrinha']->id,
            'about.mission_image_2' => (string) $this->media['armazem-caixas']->id,
        ]);
    }

    /** @return array<string, Service> */
    private function seedServices(): array
    {
        $categories = [];
        foreach ([
            'logistica' => ['Transporte e Logística', 'Movimentação, armazenamento e entrega de mercadorias.'],
            'fornecimento' => ['Fornecimento de Bens', 'Bens essenciais para o funcionamento de instituições públicas e privadas.'],
            'servicos-gerais' => ['Serviços Gerais', 'Apoio operacional às organizações.'],
        ] as $slug => [$name, $description]) {
            $categories[$slug] = ServiceCategory::create([
                'name' => $name, 'slug' => $slug, 'description' => $description,
                'sort_order' => count($categories) + 1, 'is_published' => true,
            ]);
        }

        $definitions = [
            'transporte-e-logistica' => [
                'category' => 'logistica',
                'title' => 'Transporte e Logística de Mercadorias',
                'icon' => 'fa-light fa-truck-fast',
                'image' => 'camioes-parque',
                'gallery' => ['camiao-estrada', 'armazem-caixas', 'carta-transporte-contentor'],
                'excerpt' => 'Colecta, transporte nacional de cargas, armazenamento, distribuição e entrega, com gestão logística de ponta a ponta.',
                'body' => '<p>Asseguramos a movimentação das mercadorias da sua organização desde a colecta até à entrega no destino, em todo o território nacional.</p><p>Planeamos cada operação de acordo com o tipo de carga, os prazos e os pontos de entrega, e acompanhamos o processo até à confirmação da recepção.</p>',
                'items' => ['Colecta de mercadorias', 'Transporte nacional de cargas', 'Distribuição e entrega', 'Armazenamento e distribuição', 'Gestão e logística'],
            ],
            'viveres-e-generos-alimenticios' => [
                'category' => 'fornecimento',
                'title' => 'Fornecimento de Víveres e Géneros Alimentícios',
                'icon' => 'fa-light fa-basket-shopping',
                'image' => 'generos-armazem',
                'gallery' => ['generos-leguminosas', 'generos-enlatados', 'carta-viveres'],
                'excerpt' => 'Merenda escolar e bens alimentares essenciais para instituições, entregues nas quantidades e nos prazos acordados.',
                'body' => '<p>Fornecemos víveres e géneros alimentícios a escolas, instituições e empresas, incluindo programas de merenda escolar.</p><p>Trabalhamos com distribuidores de bens alimentares para garantir disponibilidade, conservação adequada e cumprimento dos prazos de entrega.</p>',
                'items' => ['Merenda escolar', 'Arroz', 'Feijão', 'Óleo', 'Açúcar', 'Carnes', 'Lacticínios', 'Enlatados', 'Cereais'],
            ],
            'materiais-consumiveis' => [
                'category' => 'fornecimento',
                'title' => 'Fornecimento de Materiais Consumíveis',
                'icon' => 'fa-light fa-box-archive',
                'image' => 'material-escritorio',
                'gallery' => ['material-canetas', 'material-secretaria', 'carta-material-escritorio'],
                'excerpt' => 'Material de escritório e de expediente para o funcionamento diário dos serviços administrativos.',
                'body' => '<p>Fornecemos o material de escritório e de expediente de que os serviços administrativos precisam no dia-a-dia, em entregas pontuais ou periódicas.</p>',
                'items' => ['Material de escritório', 'Papel', 'Toners', 'Canetas', 'Pastas de arquivo', 'Clips', 'Post-it', 'Carimbos', 'Livros de registo'],
            ],
            'higiene-e-limpeza' => [
                'category' => 'fornecimento',
                'title' => 'Produtos de Higiene e Limpeza',
                'icon' => 'fa-light fa-spray-can-sparkles',
                'image' => 'limpeza-produtos',
                'gallery' => ['limpeza-luvas', 'carta-higiene-limpeza'],
                'excerpt' => 'Produtos e utensílios de higiene e limpeza para escolas, escritórios e instalações públicas e privadas.',
                'body' => '<p>Fornecemos produtos e utensílios de higiene e limpeza para manter as instalações da sua organização limpas e seguras.</p>',
                'items' => ['Vassouras', 'Detergentes', 'Esfregonas', 'Escovas', 'Lixívia', 'Baldes de lixo', 'Luvas', 'Panos de limpeza'],
            ],
            'equipamentos-informaticos' => [
                'category' => 'fornecimento',
                'title' => 'Fornecimento de Equipamentos Informáticos',
                'icon' => 'fa-light fa-laptop',
                'image' => 'informatica-montagem',
                'gallery' => ['informatica-tecnico', 'informatica-rede', 'carta-equipamentos-informaticos'],
                'excerpt' => 'Computadores, impressoras, equipamentos de rede e software de gestão administrativa.',
                'body' => '<p>Fornecemos equipamentos informáticos e software para modernizar o trabalho administrativo das instituições, com a colaboração de parceiros especializados.</p>',
                'items' => ['Computadores', 'Impressoras', 'Software de gestão administrativa', 'Equipamentos de rede'],
            ],
            'servicos-gerais' => [
                'category' => 'servicos-gerais',
                'title' => 'Prestação de Serviços Gerais',
                'icon' => 'fa-light fa-handshake',
                'image' => 'carta-equipa-tablet',
                'gallery' => [],
                'excerpt' => 'Serviços de apoio às organizações, definidos de acordo com as necessidades de cada cliente.',
                'body' => '<p>Para além do fornecimento de bens, prestamos serviços gerais de apoio às organizações. O âmbito de cada serviço é definido com o cliente na fase de consulta inicial.</p>',
                'items' => [],
            ],
        ];

        $services = [];
        $order = 1;
        foreach ($definitions as $slug => $definition) {
            $service = Service::create([
                'category_id' => $categories[$definition['category']]->id,
                'title' => $definition['title'],
                'slug' => $slug,
                'excerpt' => $definition['excerpt'],
                'body' => $definition['body'],
                'items' => implode("\n", $definition['items']) ?: null,
                'icon' => $definition['icon'],
                'image_id' => $this->media[$definition['image']]->id,
                'sort_order' => $order++,
                'status' => 'published',
                'is_featured' => true,
                'published_at' => now(),
            ]);
            foreach ($definition['gallery'] as $i => $key) {
                $service->gallery()->create(['media_id' => $this->media[$key]->id, 'sort_order' => $i + 1]);
            }
            $services[$slug] = $service;
        }

        return $services;
    }

    private function seedClients(): void
    {
        $clients = [
            ['Escola Superior Politécnica do Bengo', 'ESPB', 'Bengo', 'Ensino superior'],
            ['Instituto Superior Politécnico do Kwanza Sul', 'ISPK', 'Kwanza Sul', 'Ensino superior'],
            ['Liceu 14 de Abril – Lucira', null, 'Namibe', 'Ensino secundário'],
            ['Ministério da Educação', null, 'Luanda', 'Administração pública'],
            ['Instituto Nacional de Avaliação e Desenvolvimento da Educação', 'INADE', 'Luanda', 'Administração pública'],
        ];
        foreach ($clients as $i => [$name, $acronym, $location, $sector]) {
            Client::create([
                'name' => $name, 'acronym' => $acronym, 'location' => $location, 'sector' => $sector,
                'sort_order' => $i + 1, 'is_published' => true, 'is_featured' => true,
            ]);
        }
    }

    private function seedPartners(): void
    {
        $partners = [
            ['G & Filhos, Lda.', 'Produtos de higiene e limpeza', 'parceiro-g-filhos'],
            ['Binary.ao', 'Equipamentos informáticos', 'parceiro-binary-ao'],
            ['Paulo Lucas – Adriano Alves', 'Distribuição de bens alimentares', 'parceiro-paulo-lucas-adriano-alves'],
        ];
        foreach ($partners as $i => [$name, $area, $logo]) {
            Partner::create([
                'name' => $name, 'collaboration_area' => $area, 'logo_id' => $this->media[$logo]->id,
                'sort_order' => $i + 1, 'is_published' => true, 'is_featured' => true,
            ]);
        }
    }

    private function seedBlocks(): void
    {
        $blocks = [
            BlockGroup::Values->value => [
                ['Qualidade', 'Eficiência e rigor em cada fornecimento.', 'fa-light fa-badge-check'],
                ['Integridade', 'Ética e honestidade nas relações com clientes e parceiros.', 'fa-light fa-scale-balanced'],
                ['Credibilidade', 'Confiança e fiabilidade no cumprimento do que é acordado.', 'fa-light fa-shield-check'],
                ['Compromisso', 'Responsabilidade e entrega em cada projecto.', 'fa-light fa-handshake'],
                ['Independência', 'Transparência e imparcialidade nas nossas decisões.', 'fa-light fa-compass'],
            ],
            BlockGroup::Differentials->value => [
                ['Fornecedor certificado pelo SNCP', 'Certificados pelo Serviço Nacional de Contratação Pública como fornecedores de bens e serviços ao Estado.', 'fa-light fa-file-certificate', false,
                    'Referido na carta de apresentação, mas o certificado não consta da documentação recebida. Publicar só depois de confirmar o número e a validade.'],
                ['Experiência e profissionalismo', 'Uma equipa que conhece as exigências de instituições públicas e privadas.', 'fa-light fa-user-tie'],
                ['Qualidade garantida', 'Produtos seleccionados e verificados antes de cada entrega.', 'fa-light fa-medal'],
                ['Atendimento personalizado', 'Cada pedido é analisado de acordo com as necessidades do cliente.', 'fa-light fa-headset'],
                ['Compromisso com prazos', 'Planeamos cada entrega para cumprir os prazos acordados.', 'fa-light fa-clock'],
            ],
            BlockGroup::Process->value => [
                ['Consulta inicial', 'Ouvimos a sua necessidade e esclarecemos quantidades, prazos e locais de entrega.', 'fa-light fa-comments', true, null, 'carta-consulta-inicial'],
                ['Elaboração da proposta', 'Preparamos uma proposta clara, com preços e condições de fornecimento.', 'fa-light fa-file-signature', true, null, 'carta-elaboracao-proposta'],
                ['Entrega dos bens', 'Preparamos e entregamos os bens no local e no prazo acordados.', 'fa-light fa-truck-fast', true,
                    'Passo acrescentado para completar os quatro passos do layout; a carta de apresentação descreve três. Validar o texto.', 'camiao-estrada'],
                ['Parceria e suporte contínuo', 'Acompanhamos o cliente depois da entrega e preparamos os fornecimentos seguintes.', 'fa-light fa-handshake-angle', true, null, 'carta-parceria'],
            ],
        ];

        foreach ($blocks as $group => $items) {
            foreach ($items as $i => $item) {
                ContentBlock::create([
                    'group' => $group,
                    'title' => $item[0],
                    'body' => $item[1],
                    'icon' => $item[2],
                    'is_published' => $item[3] ?? true,
                    'notes' => $item[4] ?? null,
                    'media_id' => isset($item[5]) ? $this->media[$item[5]]->id : null,
                    'value' => $group === BlockGroup::Process->value ? str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) : null,
                    'sort_order' => $i + 1,
                ]);
            }
        }
    }

    /**
     * Slides do hero (publicados) e conteúdos de EXEMPLO (is_example) para as secções do template
     * que ficam desactivadas na Homepage até a empresa fornecer conteúdo real: indicadores, equipa,
     * perguntas frequentes, planos, notícias e testemunhos. Nenhum destes textos é uma afirmação
     * sobre a empresa: são marcadores a substituir ou eliminar no CMS.
     */
    private function seedExamples(): void
    {
        $order = 1;
        foreach ([
            ['Fornecimento institucional', 'Fornecimento para instituições públicas e privadas', 'Bens essenciais, logística e serviços gerais com qualidade, rigor e cumprimento de prazos.', 'camioes-parque', '/servicos', 'Conhecer os serviços'],
            ['Víveres e géneros alimentícios', 'Bens alimentares entregues onde são precisos', 'Trabalhamos com distribuidores de bens alimentares para garantir disponibilidade e prazos.', 'generos-armazem', '/servicos/viveres-e-generos-alimenticios', 'Ver o serviço'],
            ['Consumíveis e equipamentos', 'Material e equipamentos para a sua instituição', 'Material de escritório, produtos de higiene e limpeza e equipamentos informáticos.', 'material-escritorio', '/solicitar-proposta', 'Pedir proposta'],
        ] as [$subtitle, $title, $body, $image, $url, $label]) {
            ContentBlock::create([
                'group' => BlockGroup::Slides->value, 'title' => $title, 'subtitle' => $subtitle, 'body' => $body,
                'media_id' => $this->media[$image]->id, 'link_url' => $url, 'link_label' => $label, 'sort_order' => $order++,
            ]);
        }

        $note = 'Conteúdo de exemplo: substitua por informação real e confirmada antes de activar a secção na Homepage, ou elimine.';
        $example = fn (BlockGroup $group, array $rows) => collect($rows)->each(fn (array $row, int $i) => ContentBlock::create(
            $row + ['group' => $group->value, 'sort_order' => $i + 1, 'is_published' => true, 'is_example' => true, 'notes' => $note]
        ));

        $example(BlockGroup::Stats, [
            ['title' => 'Indicador de exemplo 1', 'value' => '0', 'subtitle' => '+'],
            ['title' => 'Indicador de exemplo 2', 'value' => '0', 'subtitle' => '+'],
            ['title' => 'Indicador de exemplo 3', 'value' => '0', 'subtitle' => '+'],
            ['title' => 'Indicador de exemplo 4', 'value' => '0', 'subtitle' => '+'],
        ]);
        $example(BlockGroup::Team, [
            ['title' => 'Nome do colaborador', 'subtitle' => 'Função (exemplo)'],
            ['title' => 'Nome do colaborador', 'subtitle' => 'Função (exemplo)'],
            ['title' => 'Nome do colaborador', 'subtitle' => 'Função (exemplo)'],
        ]);
        $example(BlockGroup::Faq, [
            ['title' => 'Como peço uma proposta?', 'body' => 'Preencha o formulário "Solicitar proposta" com os produtos ou serviços, as quantidades, o local e o prazo pretendidos. Pode anexar cadernos de encargos ou listas de materiais.'],
            ['title' => 'Que tipo de bens fornecem?', 'body' => 'Víveres e géneros alimentícios, material de escritório e de expediente, produtos de higiene e limpeza e equipamentos informáticos. Consulte a página Serviços.'],
            ['title' => 'Fazem a entrega dos bens?', 'body' => 'Sim. O transporte e a entrega fazem parte dos nossos serviços de logística. O local e o prazo são definidos na proposta.'],
            ['title' => 'Trabalham com instituições públicas?', 'body' => 'Sim. Fornecemos bens e serviços a instituições públicas e privadas.'],
            ['title' => 'Quanto tempo demora a resposta a um pedido?', 'body' => 'Texto de exemplo: indique aqui o prazo habitual de resposta confirmado pela empresa.'],
            ['title' => 'Como posso contactar a empresa?', 'body' => 'Através do formulário de contacto, por e-mail, por telefone ou por WhatsApp. Os contactos estão na página Contactos.'],
        ]);
        $example(BlockGroup::Pricing, [
            ['title' => 'Fornecimento pontual', 'value' => 'Sob consulta', 'subtitle' => 'Exemplo', 'body' => "Pedido único
Proposta à medida
Entrega no local indicado", 'link_url' => '/solicitar-proposta', 'link_label' => 'Pedir proposta'],
            ['title' => 'Fornecimento periódico', 'value' => 'Sob consulta', 'subtitle' => 'Exemplo', 'body' => "Entregas programadas
Condições acordadas
Acompanhamento contínuo", 'link_url' => '/solicitar-proposta', 'link_label' => 'Pedir proposta'],
            ['title' => 'Logística e transporte', 'value' => 'Sob consulta', 'subtitle' => 'Exemplo', 'body' => "Colecta e transporte
Armazenamento
Distribuição", 'link_url' => '/solicitar-proposta', 'link_label' => 'Pedir proposta'],
        ]);
        $example(BlockGroup::News, [
            ['title' => 'Título da notícia de exemplo', 'subtitle' => now()->format('d/m/Y'), 'body' => 'Resumo de exemplo. Substitua por uma notícia real da empresa ou elimine.', 'media_id' => $this->media['armazem-caixas']->id],
            ['title' => 'Título da notícia de exemplo', 'subtitle' => now()->format('d/m/Y'), 'body' => 'Resumo de exemplo. Substitua por uma notícia real da empresa ou elimine.', 'media_id' => $this->media['generos-mercearia']->id],
            ['title' => 'Título da notícia de exemplo', 'subtitle' => now()->format('d/m/Y'), 'body' => 'Resumo de exemplo. Substitua por uma notícia real da empresa ou elimine.', 'media_id' => $this->media['informatica-tecnico']->id],
        ]);

        foreach ([1, 2, 3] as $i) {
            Testimonial::create([
                'author_name' => "Nome do cliente $i (exemplo)",
                'author_role' => 'Função',
                'organization' => 'Instituição',
                'quote' => 'Testemunho de exemplo. Publique apenas testemunhos reais, com autorização escrita do autor.',
                'is_example' => true, 'is_authorized' => false, 'is_published' => true, 'sort_order' => $i,
            ]);
        }
    }

    /** @return array<string, Page> */
    private function seedPages(): array
    {
        $system = [
            'sobre-nos' => ['Sobre nós', 'Quem somos, missão, visão e valores.', 'armazem-equipa'],
            'servicos' => ['Serviços', 'Soluções de fornecimento, logística e serviços para organizações públicas e privadas.', 'armazem-prateleiras'],
            'projectos' => ['Projectos', 'Trabalhos realizados pela EDROLAINE.', 'armazem-caixas'],
            'clientes' => ['Clientes', 'Instituições que confiam na EDROLAINE.', 'carta-entrega-caixas'],
            'parceiros' => ['Parceiros', 'Empresas com quem colaboramos no fornecimento de bens.', 'carta-estrategia-xadrez'],
            'noticias' => ['Notícias', 'Novidades e comunicados da EDROLAINE.', 'carta-mapa-contacto'],
            'galeria' => ['Galeria', 'Fotografias das actividades da EDROLAINE.', 'carta-mapa-contacto'],
            'contactos' => ['Contactos', 'Fale connosco. Respondemos com a maior brevidade possível.', 'carta-mapa-contacto'],
            'solicitar-proposta' => ['Solicitar proposta', 'Descreva a sua necessidade e enviaremos uma proposta à medida.', 'carta-elaboracao-proposta'],
        ];

        $pages = [];
        foreach ($system as $slug => [$title, $subtitle, $image]) {
            $pages[$slug] = Page::create([
                'slug' => $slug, 'title' => $title, 'subtitle' => $subtitle,
                'image_id' => $this->media[$image]->id, 'is_published' => true, 'is_system' => true,
                'meta_description' => $subtitle,
            ]);
        }

        $pages['politica-de-privacidade'] = Page::create([
            'slug' => 'politica-de-privacidade',
            'title' => 'Política de Privacidade',
            'subtitle' => 'Como tratamos os dados pessoais enviados através deste website.',
            'is_published' => true,
            'is_system' => false,
            'robots_index' => false,
            'body' => <<<'HTML'
<h2>Dados recolhidos</h2>
<p>Este website recolhe apenas os dados que nos envia voluntariamente através dos formulários de contacto e de pedido de proposta: nome, instituição, e-mail, telefone, a mensagem e os ficheiros anexados.</p>
<h2>Finalidade</h2>
<p>Os dados são usados exclusivamente para responder ao seu contacto e preparar propostas comerciais. Não são vendidos nem cedidos a terceiros para fins de marketing.</p>
<h2>Conservação e segurança</h2>
<p>Os dados ficam guardados no servidor do website, com acesso restrito à equipa autorizada da EDROLAINE, e são conservados apenas durante o tempo necessário à finalidade para que foram recolhidos.</p>
<h2>Os seus direitos</h2>
<p>Pode pedir a consulta, a correcção ou a eliminação dos seus dados através dos contactos indicados na página Contactos, nos termos da Lei n.º 22/11, de 17 de Junho (Lei da Protecção de Dados Pessoais).</p>
<h2>Cookies</h2>
<p>O website usa apenas os cookies técnicos necessários ao seu funcionamento (sessão e protecção dos formulários).</p>
HTML,
        ]);

        return $pages;
    }

    /**
     * @param  array<string, Page>  $pages
     * @param  array<string, Service>  $services
     */
    private function seedMenus(array $pages, array $services): void
    {
        $header = Menu::create(['location' => 'header', 'name' => 'Menu principal']);
        $order = 1;
        // "Comunicação" abre a página de notícias e agrupa Notícias, Galeria e Contactos.
        foreach (['home' => 'Início', 'about' => 'Sobre nós', 'services.index' => 'Serviços', 'projects.index' => 'Projectos', 'news.index' => 'Comunicação'] as $route => $label) {
            $item = $header->items()->create(['label' => $label, 'type' => 'route', 'route_name' => $route, 'sort_order' => $order++]);
            if ($route === 'news.index') {
                foreach (['news.index' => 'Notícias', 'gallery.index' => 'Galeria', 'contact' => 'Contactos'] as $childRoute => $child) {
                    $header->items()->create(['parent_id' => $item->id, 'label' => $child, 'type' => 'route', 'route_name' => $childRoute, 'sort_order' => $order++]);
                }
            }
            if ($route === 'about') {
                foreach (['clients' => 'Clientes', 'partners' => 'Parceiros'] as $i => $child) {
                    $header->items()->create(['parent_id' => $item->id, 'label' => $child, 'type' => 'route', 'route_name' => $i, 'sort_order' => $i === 'clients' ? 1 : 2]);
                }
            }
            if ($route === 'services.index') {
                foreach (array_values($services) as $i => $service) {
                    $header->items()->create([
                        'parent_id' => $item->id, 'label' => $service->title, 'type' => 'service',
                        'service_id' => $service->id, 'sort_order' => $i + 1,
                    ]);
                }
            }
        }

        $footer = Menu::create(['location' => 'footer', 'name' => 'Rodapé']);
        $order = 1;
        foreach (['about' => 'Sobre nós', 'services.index' => 'Serviços', 'clients' => 'Clientes', 'partners' => 'Parceiros', 'quotation' => 'Solicitar proposta', 'contact' => 'Contactos'] as $route => $label) {
            $footer->items()->create(['label' => $label, 'type' => 'route', 'route_name' => $route, 'sort_order' => $order++]);
        }
        $footer->items()->create(['label' => 'Política de Privacidade', 'type' => 'page', 'page_id' => $pages['politica-de-privacidade']->id, 'sort_order' => $order]);
    }

    /** Rascunho demonstrativo: mostra ao administrador como preencher um projecto. Nunca publicado. */
    private function seedDemoProject(array $services): void
    {
        $category = ProjectCategory::create(['name' => 'Fornecimento institucional', 'slug' => 'fornecimento-institucional', 'sort_order' => 1]);

        Project::create([
            'category_id' => $category->id,
            'service_id' => $services['viveres-e-generos-alimenticios']->id,
            'title' => 'Exemplo — Fornecimento de merenda escolar (rascunho)',
            'slug' => 'exemplo-fornecimento-merenda-escolar',
            'excerpt' => 'Projecto de exemplo para demonstrar o preenchimento. Substitua por um projecto real e confirmado antes de publicar.',
            'description' => '<p>Este é um <strong>rascunho demonstrativo</strong>. Não corresponde a um projecto executado. Descreva aqui o âmbito, as quantidades, os prazos e o resultado de um fornecimento real, depois de obter autorização do cliente.</p>',
            'location' => 'Angola',
            'cover_id' => $this->media['generos-mercearia']->id,
            'is_illustrative' => true,
            'is_featured' => false,
            'status' => 'draft',
            'sort_order' => 1,
        ]);
    }

    private function folderFor(string $name): string
    {
        return match (true) {
            str_starts_with($name, 'camiao'), str_starts_with($name, 'carga'), str_starts_with($name, 'armazem'),
            str_starts_with($name, 'camioes'), str_starts_with($name, 'transporte'), str_starts_with($name, 'entrega') => 'servicos',
            str_starts_with($name, 'generos'), str_starts_with($name, 'viveres'), str_starts_with($name, 'material'),
            str_starts_with($name, 'limpeza'), str_starts_with($name, 'higiene'), str_starts_with($name, 'informatica'),
            str_starts_with($name, 'equipamentos') => 'servicos',
            default => 'institucional',
        };
    }

    private function altFor(string $name): string
    {
        return [
            'armazem-empilhadora' => 'Empilhadora a movimentar paletes num armazém',
            'armazem-prateleiras' => 'Corredor de armazém com prateleiras de mercadoria',
            'armazem-caixas' => 'Caixas de cartão empilhadas num armazém',
            'armazem-equipa' => 'Equipa a trabalhar num armazém',
            'camiao-estrada' => 'Camião de mercadorias em estrada',
            'camiao-campo' => 'Camião de carga em circulação',
            'camioes-parque' => 'Camiões de transporte de mercadorias estacionados',
            'carga-carrinha' => 'Carga de mercadoria numa carrinha',
            'material-escritorio' => 'Material de escritório sobre uma secretária',
            'material-canetas' => 'Canetas e material de escrita',
            'material-secretaria' => 'Material de secretaria e expediente',
            'generos-leguminosas' => 'Leguminosas e cereais a granel',
            'generos-mercearia' => 'Produtos alimentares de mercearia',
            'generos-armazem' => 'Armazém de géneros alimentícios',
            'generos-enlatados' => 'Produtos enlatados em prateleira',
            'limpeza-produtos' => 'Produtos de higiene e limpeza',
            'limpeza-luvas' => 'Luvas e utensílios de limpeza',
            'informatica-montagem' => 'Computador portátil e equipamento informático',
            'informatica-tecnico' => 'Técnico a trabalhar com equipamento informático',
            'informatica-rede' => 'Cabos e equipamento de rede',
            'carta-armazem-operador' => 'Operador num armazém',
            'carta-equipa-tablet' => 'Equipa a consultar um tablet',
            'carta-estrategia-xadrez' => 'Peças de xadrez num tabuleiro',
            'carta-transporte-contentor' => 'Contentor de transporte de mercadorias',
            'carta-viveres' => 'Víveres e géneros alimentícios',
            'carta-material-escritorio' => 'Material de escritório',
            'carta-higiene-limpeza' => 'Produtos de higiene e limpeza',
            'carta-equipamentos-informaticos' => 'Equipamentos informáticos',
            'carta-entrega-caixas' => 'Entrega de caixas de mercadoria',
            'carta-consulta-inicial' => 'Reunião de consulta inicial com o cliente',
            'carta-elaboracao-proposta' => 'Elaboração de uma proposta comercial',
            'carta-parceria' => 'Aperto de mão de parceria',
            'carta-mapa-contacto' => 'Mapa com marcador de localização',
        ][$name] ?? 'Imagem ilustrativa';
    }
}
