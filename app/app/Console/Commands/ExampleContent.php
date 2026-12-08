<?php

namespace App\Console\Commands;

use App\Enums\PublishStatus;
use App\Models\GalleryAlbum;
use App\Models\Media;
use App\Models\NewsPost;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Conteúdo de EXEMPLO para Notícias, Galeria e Projectos.
 *
 * Tudo o que este comando cria é identificado como exemplo: o título começa por «Exemplo —», o texto diz que é
 * demonstrativo, as fotografias são as imagens de banco já marcadas como ilustrativas e os projectos ficam com
 * «imagens ilustrativas». Nenhum cliente, número ou data real é indicado.
 *
 *   php artisan edrolaine:exemplos            cria (ou recria) os exemplos
 *   php artisan edrolaine:exemplos --remover  elimina definitivamente só os exemplos criados por este comando
 */
class ExampleContent extends Command
{
    protected $signature = 'edrolaine:exemplos {--remover : Elimina os conteúdos de exemplo}';

    protected $description = 'Cria (ou remove) notícias, álbuns da galeria e projectos de exemplo';

    private const NOTE = '<p><em>Conteúdo de exemplo: demonstra o aspecto da página. Não descreve uma actividade real da EDROLAINE. Substitua por informação confirmada ou elimine.</em></p>';

    public function handle(): int
    {
        DB::transaction(fn () => $this->remove());
        if ($this->option('remover')) {
            $this->info('Conteúdos de exemplo eliminados.');

            return self::SUCCESS;
        }

        DB::transaction(function () {
            $this->news();
            $this->gallery();
            $this->projects();
        });

        $this->info('Criados: 3 notícias, 3 álbuns da galeria e 3 projectos de exemplo (publicados e identificados como exemplo).');
        $this->line('Para os eliminar: php artisan edrolaine:exemplos --remover');

        return self::SUCCESS;
    }

    /** Elimina apenas os registos com os slugs deste comando (incluindo os que estejam no lixo). */
    private function remove(): void
    {
        foreach ([NewsPost::class => 'news', GalleryAlbum::class => 'albums', Project::class => 'projects'] as $model => $key) {
            $model::withTrashed()->whereIn('slug', array_keys($this->{$key.'Data'}()))->get()->each(function ($record) {
                $record->gallery()->delete();
                $record->forceDelete();
            });
        }
        ProjectCategory::where('slug', 'exemplo-logistica')->whereDoesntHave('projects')->delete();
    }

    private function media(string $name): ?Media
    {
        static $cache = [];

        return $cache[$name] ??= Media::where('original_name', $name.'.jpg')->first();
    }

    /** Associa fotografias (as que existirem na biblioteca) à galeria do registo. */
    private function attach($record, array $images): void
    {
        $order = 1;
        foreach ($images as $name => $caption) {
            if ($media = $this->media($name)) {
                $record->gallery()->create(['media_id' => $media->id, 'caption' => $caption, 'sort_order' => $order++]);
            }
        }
    }

    // ------------------------------------------------------------------ Notícias

    private function newsData(): array
    {
        return [
            'exemplo-entrega-de-generos-alimenticios' => [
                'title' => 'Exemplo — Entrega de géneros alimentícios a uma instituição',
                'excerpt' => 'Notícia de exemplo: mostra como apresentar uma entrega concluída, com texto, data e fotografias.',
                'body' => '<p>Neste espaço descreve-se a actividade: o que foi fornecido, a quem se destinava (apenas com autorização do cliente) e como decorreu a entrega.</p><h3>Como foi organizado</h3><p>Pode indicar as etapas — recepção do pedido, preparação da mercadoria, transporte e entrega — e o que distinguiu o trabalho.</p><ul><li>Preparação e conferência da mercadoria</li><li>Transporte em viatura adequada</li><li>Entrega e confirmação de recepção</li></ul>',
                'cover' => 'generos-mercearia', 'days' => 4,
                'images' => ['generos-armazem' => 'Preparação da mercadoria (imagem ilustrativa)', 'carga-carrinha' => 'Carregamento (imagem ilustrativa)', 'carta-entrega-caixas' => 'Entrega (imagem ilustrativa)'],
            ],
            'exemplo-reforco-da-capacidade-logistica' => [
                'title' => 'Exemplo — Reforço da capacidade logística',
                'excerpt' => 'Notícia de exemplo: um comunicado institucional sobre meios, organização ou novos serviços.',
                'body' => '<p>Um comunicado institucional explica uma novidade da empresa: novos meios, uma nova área de serviço ou uma mudança na forma de trabalhar.</p><p>Use frases curtas, indique o que muda para os clientes e termine com o contacto para mais informações.</p>',
                'cover' => 'camioes-parque', 'days' => 18,
                'images' => ['armazem-prateleiras' => 'Armazém (imagem ilustrativa)', 'camiao-estrada' => 'Transporte (imagem ilustrativa)'],
            ],
            'exemplo-fornecimento-de-material-de-escritorio' => [
                'title' => 'Exemplo — Fornecimento de material de escritório',
                'excerpt' => 'Notícia de exemplo: apresentação de uma linha de produtos ou de um fornecimento periódico.',
                'body' => '<p>Esta notícia de exemplo mostra como apresentar uma linha de produtos: o que inclui, para que tipo de instituição se destina e como pode ser pedida.</p><p>Para pedir uma proposta, o visitante pode usar o formulário «Solicitar proposta».</p>',
                'cover' => 'material-escritorio', 'days' => 35,
                'images' => ['material-canetas' => 'Material de escrita (imagem ilustrativa)', 'material-secretaria' => 'Material de secretaria (imagem ilustrativa)'],
            ],
        ];
    }

    private function news(): void
    {
        foreach ($this->newsData() as $slug => $d) {
            $post = NewsPost::create([
                'title' => $d['title'], 'slug' => $slug, 'excerpt' => $d['excerpt'], 'body' => $d['body'].self::NOTE,
                'cover_id' => $this->media($d['cover'])?->id, 'is_featured' => true, 'status' => PublishStatus::Published,
                'published_at' => now()->subDays($d['days'])->setTime(10, 0), 'robots_index' => false,
            ]);
            $this->attach($post, $d['images']);
        }
    }

    // ------------------------------------------------------------------ Galeria

    private function albumsData(): array
    {
        return [
            'exemplo-armazem-e-preparacao-de-encomendas' => [
                'title' => 'Exemplo — Armazém e preparação de encomendas',
                'description' => 'Álbum de exemplo com imagens ilustrativas de banco. Substitua por fotografias reais da empresa.',
                'cover' => 'armazem-empilhadora',
                'images' => ['armazem-empilhadora' => 'Movimentação de paletes', 'armazem-prateleiras' => 'Arrumação em prateleiras', 'armazem-caixas' => 'Caixas preparadas', 'armazem-equipa' => 'Equipa em armazém', 'carta-armazem-operador' => 'Operador de armazém', 'generos-armazem' => 'Géneros armazenados'],
            ],
            'exemplo-transporte-e-entregas' => [
                'title' => 'Exemplo — Transporte e entregas',
                'description' => 'Álbum de exemplo com imagens ilustrativas de banco. Substitua por fotografias reais das entregas.',
                'cover' => 'camiao-estrada',
                'images' => ['camiao-estrada' => 'Transporte rodoviário', 'camiao-campo' => 'Camião em circulação', 'camioes-parque' => 'Viaturas estacionadas', 'carga-carrinha' => 'Carga de mercadoria', 'carta-transporte-contentor' => 'Contentor de transporte'],
            ],
            'exemplo-produtos-fornecidos' => [
                'title' => 'Exemplo — Produtos fornecidos',
                'description' => 'Álbum de exemplo com imagens ilustrativas de banco das linhas de produtos.',
                'cover' => 'generos-leguminosas',
                'images' => ['generos-leguminosas' => 'Géneros alimentícios', 'generos-enlatados' => 'Produtos enlatados', 'limpeza-produtos' => 'Higiene e limpeza', 'material-escritorio' => 'Material de escritório', 'informatica-montagem' => 'Equipamento informático', 'informatica-rede' => 'Equipamento de rede'],
            ],
        ];
    }

    private function gallery(): void
    {
        $order = 1;
        foreach ($this->albumsData() as $slug => $d) {
            $album = GalleryAlbum::create([
                'title' => $d['title'], 'slug' => $slug, 'description' => $d['description'], 'location' => null, 'event_date' => null,
                'cover_id' => $this->media($d['cover'])?->id, 'sort_order' => $order++, 'status' => PublishStatus::Published, 'robots_index' => false,
            ]);
            $this->attach($album, $d['images']);
        }
    }

    // ------------------------------------------------------------------ Projectos

    private function projectsData(): array
    {
        return [
            'exemplo-fornecimento-regular-de-viveres' => [
                'title' => 'Exemplo — Fornecimento regular de víveres',
                'excerpt' => 'Projecto de exemplo: mostra como apresentar um fornecimento periódico. Não corresponde a um projecto executado.',
                'body' => '<p>Descreva aqui o âmbito do fornecimento, a periodicidade, os produtos e a forma de entrega. Indique o cliente só com autorização escrita.</p><h3>Âmbito</h3><ul><li>Géneros alimentícios secos e enlatados</li><li>Entregas programadas</li><li>Conferência na recepção</li></ul>',
                'service' => 'viveres-e-generos-alimenticios', 'category' => 'fornecimento-institucional', 'cover' => 'generos-armazem',
                'images' => ['generos-leguminosas' => 'Géneros alimentícios', 'generos-enlatados' => 'Produtos enlatados', 'carta-viveres' => 'Víveres'],
            ],
            'exemplo-transporte-de-mercadorias' => [
                'title' => 'Exemplo — Transporte de mercadorias',
                'excerpt' => 'Projecto de exemplo: mostra como apresentar um serviço de logística. Não corresponde a um projecto executado.',
                'body' => '<p>Descreva o percurso, o tipo de carga, os meios utilizados e os prazos cumpridos, sem indicar quantidades ou clientes que não estejam confirmados.</p>',
                'service' => 'transporte-e-logistica', 'category' => 'exemplo-logistica', 'cover' => 'camiao-estrada',
                'images' => ['camioes-parque' => 'Viaturas', 'carga-carrinha' => 'Carga', 'carta-transporte-contentor' => 'Contentor'],
            ],
            'exemplo-equipamento-informatico-para-escritorios' => [
                'title' => 'Exemplo — Equipamento informático para escritórios',
                'excerpt' => 'Projecto de exemplo: mostra como apresentar um fornecimento de equipamentos. Não corresponde a um projecto executado.',
                'body' => '<p>Descreva o equipamento fornecido, a instalação (se aplicável) e o apoio prestado depois da entrega.</p>',
                'service' => 'equipamentos-informaticos', 'category' => 'fornecimento-institucional', 'cover' => 'informatica-montagem',
                'images' => ['informatica-tecnico' => 'Preparação do equipamento', 'informatica-rede' => 'Equipamento de rede', 'carta-equipamentos-informaticos' => 'Equipamentos'],
            ],
        ];
    }

    private function projects(): void
    {
        $categories = [
            'fornecimento-institucional' => ProjectCategory::firstOrCreate(['slug' => 'fornecimento-institucional'], ['name' => 'Fornecimento institucional', 'sort_order' => 1]),
            'exemplo-logistica' => ProjectCategory::firstOrCreate(['slug' => 'exemplo-logistica'], ['name' => 'Logística', 'sort_order' => 2]),
        ];
        $order = 10;
        foreach ($this->projectsData() as $slug => $d) {
            $project = Project::create([
                'category_id' => $categories[$d['category']]->id,
                'service_id' => Service::where('slug', $d['service'])->value('id'),
                'title' => $d['title'], 'slug' => $slug, 'excerpt' => $d['excerpt'], 'description' => $d['body'].self::NOTE,
                'location' => 'Angola', 'period_label' => 'Exemplo', 'show_client' => false,
                'cover_id' => $this->media($d['cover'])?->id, 'is_illustrative' => true, 'is_featured' => true,
                'status' => PublishStatus::Published, 'sort_order' => $order++, 'robots_index' => false,
            ]);
            $this->attach($project, $d['images']);
        }
    }
}
