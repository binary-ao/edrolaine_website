<?php

namespace App\Models;

use App\Enums\BlockGroup;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Blocos de conteúdo geridos no CMS que alimentam os componentes do template:
 * slides do hero, valores, diferenciais, processo, indicadores, equipa, perguntas
 * frequentes, planos e notícias.
 */
class ContentBlock extends Model
{
    protected $fillable = [
        'group', 'title', 'subtitle', 'body', 'icon', 'value', 'media_id', 'link_url', 'link_label',
        'sort_order', 'is_published', 'is_example', 'notes',
    ];

    protected function casts(): array
    {
        return ['group' => BlockGroup::class, 'is_published' => 'boolean', 'is_example' => 'boolean', 'sort_order' => 'integer'];
    }

    public function media(): BelongsTo
    {
        return $this->belongsTo(Media::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** Endereço da ligação (caminho interno ou URL completo), ou null. */
    public function href(): ?string
    {
        return link_href($this->link_url);
    }

    /** Lista de linhas do corpo (planos: uma característica por linha). */
    public function bodyLines(): array
    {
        return lines_to_array($this->body);
    }

    /** Blocos publicados de um grupo, ordenados. */
    public static function forGroup(BlockGroup $group): Collection
    {
        return static::published()->where('group', $group->value)->ordered()->get();
    }
}
