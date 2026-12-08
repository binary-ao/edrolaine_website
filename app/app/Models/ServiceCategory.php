<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\Ordered;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Categoria de serviços. Suporta subcategorias (parent_id).
 */
class ServiceCategory extends Model
{
    use HasUniqueSlug, Ordered;

    protected $fillable = ['parent_id', 'name', 'slug', 'description', 'sort_order', 'is_published'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'sort_order' => 'integer'];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->ordered();
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'category_id');
    }

    /** Nome com o da categoria-mãe (ex.: "Fornecimento › Informática"). */
    public function fullName(): string
    {
        return $this->parent ? $this->parent->name.' › '.$this->name : $this->name;
    }

    protected function slugSource(): string
    {
        return $this->name;
    }

    /** Lista para selects: categorias de topo seguidas das respectivas subcategorias. */
    public static function options(?int $exceptId = null): array
    {
        $all = static::with('parent')->ordered()->get()->reject(fn ($c) => $c->id === $exceptId);

        return $all->whereNull('parent_id')
            ->flatMap(fn ($root) => collect([$root->id => $root->name])
                ->union($all->where('parent_id', $root->id)->mapWithKeys(fn ($c) => [$c->id => '— '.$c->name])))
            ->all();
    }
}
