<?php

namespace App\Models;

use App\Models\Concerns\Ordered;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Testimonial extends Model
{
    use Ordered;

    protected $fillable = [
        'author_name', 'author_role', 'organization', 'quote', 'photo_id',
        'is_authorized', 'is_example', 'sort_order', 'is_published',
    ];

    protected function casts(): array
    {
        return ['is_authorized' => 'boolean', 'is_example' => 'boolean', 'is_published' => 'boolean', 'sort_order' => 'integer'];
    }

    public function photo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'photo_id');
    }

    /**
     * Aparecem no site os testemunhos publicados com autorização registada do autor.
     * Os textos de exemplo (genéricos, sem autor real) também aparecem quando a secção
     * é activada, para pré-visualizar o componente; devem ser substituídos ou removidos.
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(fn (Builder $q) => $q->where('is_authorized', true)->orWhere('is_example', true));
    }
}
