<?php

namespace App\Enums;

/**
 * Grupos de conteúdos geridos no CMS. Cada grupo alimenta um componente do template Trucker.
 */
enum BlockGroup: string
{
    case Slides = 'slides';
    case Values = 'values';
    case Differentials = 'differentials';
    case Process = 'process';
    case Stats = 'stats';
    case Faq = 'faq';
    case Team = 'team';
    case Pricing = 'pricing';
    case News = 'news';

    public function label(): string
    {
        return match ($this) {
            self::Slides => 'Slides do hero',
            self::Values => 'Valores',
            self::Differentials => 'Diferenciais',
            self::Process => 'Como trabalhamos',
            self::Stats => 'Indicadores',
            self::Faq => 'Perguntas frequentes',
            self::Team => 'Equipa',
            self::Pricing => 'Planos',
            self::News => 'Notícias',
        };
    }

    public function help(): string
    {
        return match ($this) {
            self::Slides => 'Slides do topo da homepage: texto superior (subtítulo), título, imagem de fundo e botão opcional.',
            self::Values => 'Valores da empresa (lista de verificação na secção "Quem somos" da página Sobre nós).',
            self::Differentials => 'Motivos para escolher a Edrolaine (lista da secção de pedidos de proposta da homepage).',
            self::Process => 'Etapas do processo de trabalho (secção "Como trabalhamos", 4 etapas).',
            self::Stats => 'Números da empresa (contadores). Publique apenas valores confirmados.',
            self::Faq => 'Perguntas e respostas (homepage e página Sobre nós).',
            self::Team => 'Membros da equipa: nome (título), cargo (subtítulo) e fotografia. Publicar apenas com autorização de cada pessoa.',
            self::Pricing => 'Planos ou modalidades de fornecimento: nome, preço (valor), período (subtítulo), características (uma por linha) e botão.',
            self::News => 'Notícias: título, data ou etiqueta (subtítulo), resumo, imagem e ligação.',
        };
    }

    /** Campos do formulário do CMS que fazem sentido para o grupo. */
    public function fields(): array
    {
        return match ($this) {
            self::Slides => ['subtitle', 'title', 'body', 'media', 'link'],
            self::Values, self::Differentials => ['title', 'body', 'icon'],
            self::Process => ['title', 'body', 'media'],
            self::Stats => ['value', 'subtitle', 'title'],
            self::Faq => ['title', 'body'],
            self::Team => ['title', 'subtitle', 'media'],
            self::Pricing => ['title', 'value', 'subtitle', 'body', 'link'],
            self::News => ['title', 'subtitle', 'body', 'media', 'link'],
        };
    }

    /** @return array<string, string> */
    public static function options(): array
    {
        return collect(self::cases())->mapWithKeys(fn (self $case) => [$case->value => $case->label()])->all();
    }

    /** Rótulos dos campos no formulário do CMS, adaptados a cada grupo. */
    public function fieldLabels(): array
    {
        $labels = ['title' => 'Título', 'subtitle' => 'Subtítulo', 'body' => 'Texto', 'icon' => 'Ícone', 'value' => 'Valor', 'media' => 'Imagem', 'link' => 'Botão / ligação'];

        return array_merge($labels, match ($this) {
            self::Slides => ['subtitle' => 'Texto superior (pequeno)', 'title' => 'Título principal', 'body' => 'Texto (opcional, para leitores de ecrã e SEO)', 'media' => 'Imagem de fundo (1920×1050 px)'],
            self::Stats => ['value' => 'Número', 'subtitle' => 'Sufixo (ex.: +, %, K)', 'title' => 'Legenda'],
            self::Faq => ['title' => 'Pergunta', 'body' => 'Resposta'],
            self::Team => ['title' => 'Nome', 'subtitle' => 'Função', 'media' => 'Fotografia (706×740 px)'],
            self::Pricing => ['title' => 'Nome do plano', 'value' => 'Preço (ou «Sob consulta»)', 'subtitle' => 'Nota do preço', 'body' => 'Itens incluídos (um por linha)'],
            self::News => ['subtitle' => 'Data (texto)', 'body' => 'Resumo'],
            self::Process => ['title' => 'Etapa', 'media' => 'Imagem (opcional)'],
            default => [],
        });
    }
}
