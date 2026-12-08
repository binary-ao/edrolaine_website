<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Notícia / comunicado. A data de publicação é a data mostrada no site. */
class NewsPost extends Model
{
    use HasSeo, HasUniqueSlug, Publishable, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'excerpt', 'body', 'cover_id', 'is_featured', 'status', 'published_at',
        'meta_title', 'meta_description', 'og_image_id', 'robots_index', 'canonical_url',
    ];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean'];
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_id');
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(NewsImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function primaryImage(): ?Media
    {
        return $this->cover ?? $this->gallery->first()?->media;
    }

    /** Mais recentes primeiro. */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    public function dateLabel(): ?string
    {
        return $this->published_at?->translatedFormat('d \d\e F \d\e Y');
    }

    public function url(): string
    {
        return route('news.show', $this->slug);
    }
}
