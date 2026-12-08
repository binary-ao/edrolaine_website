<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Ordenação manual (coluna sort_order) e visibilidade simples (coluna is_published).
 */
trait Ordered
{
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy($this->getTable().'.sort_order')->orderBy($this->getTable().'.id');
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where($this->getTable().'.is_published', true);
    }

    /** Próxima posição livre na ordenação. */
    public static function nextSortOrder(): int
    {
        return (int) static::query()->max('sort_order') + 1;
    }
}
