<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/**
 * Gera um slug único a partir do título quando o slug não é indicado.
 */
trait HasUniqueSlug
{
    public static function bootHasUniqueSlug(): void
    {
        static::saving(function ($model) {
            $base = Str::slug($model->slug ?: $model->slugSource()) ?: Str::random(8);
            $model->slug = $model->uniqueSlug($base);
        });
    }

    /** Texto a partir do qual o slug é gerado (por omissão, o título). */
    protected function slugSource(): string
    {
        return (string) $this->title;
    }

    protected function uniqueSlug(string $base): string
    {
        $slug = Str::limit($base, 180, '');
        $i = 2;
        $query = fn (string $s) => static::query()
            ->when(method_exists($this, 'bootSoftDeletes'), fn ($q) => $q->withoutGlobalScopes())
            ->where('slug', $s)
            ->when($this->exists, fn ($q) => $q->whereKeyNot($this->getKey()))
            ->exists();

        while ($query($slug)) {
            $slug = Str::limit($base, 175, '').'-'.$i++;
        }

        return $slug;
    }
}
