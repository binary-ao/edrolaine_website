<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/** Álbum da galeria de fotografias. */
class GalleryAlbum extends Model
{
    use HasSeo, HasUniqueSlug, Publishable, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'description', 'event_date', 'location', 'cover_id', 'sort_order', 'status', 'published_at',
        'meta_title', 'meta_description', 'og_image_id', 'robots_index', 'canonical_url',
    ];

    protected function casts(): array
    {
        return ['event_date' => 'date', 'sort_order' => 'integer'];
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_id');
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(GalleryImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function primaryImage(): ?Media
    {
        return $this->cover ?? $this->gallery->first()?->media;
    }

    /** O resumo para SEO é a descrição do álbum. */
    public function getExcerptAttribute(): ?string
    {
        return $this->description;
    }

    public function dateLabel(): ?string
    {
        return $this->event_date?->translatedFormat('d \d\e F \d\e Y');
    }

    public function url(): string
    {
        return route('gallery.show', $this->slug);
    }
}
