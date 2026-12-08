<?php

namespace App\Models;

use App\Models\Concerns\HasSeo;
use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\Publishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasSeo, HasUniqueSlug, Publishable, SoftDeletes;

    protected $fillable = [
        'category_id', 'service_id', 'title', 'slug', 'excerpt', 'description', 'location',
        'client_name', 'show_client', 'started_at', 'finished_at', 'period_label', 'cover_id',
        'is_illustrative', 'is_featured', 'status', 'published_at', 'sort_order',
        'meta_title', 'meta_description', 'og_image_id', 'robots_index', 'canonical_url',
    ];

    protected function casts(): array
    {
        return [
            'show_client' => 'boolean',
            'is_illustrative' => 'boolean',
            'is_featured' => 'boolean',
            'started_at' => 'date',
            'finished_at' => 'date',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'category_id');
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class)->withTrashed();
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_id');
    }

    public function gallery(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function primaryImage(): ?Media
    {
        return $this->cover ?? $this->gallery->first()?->media;
    }

    /** Período de execução legível (texto livre ou datas). */
    public function period(): ?string
    {
        if ($this->period_label) {
            return $this->period_label;
        }
        $fmt = fn ($d) => $d?->translatedFormat('M Y');

        return match (true) {
            $this->started_at && $this->finished_at => $fmt($this->started_at).' – '.$fmt($this->finished_at),
            (bool) $this->started_at => 'Desde '.$fmt($this->started_at),
            (bool) $this->finished_at => 'Concluído em '.$fmt($this->finished_at),
            default => null,
        };
    }

    /** Nome do cliente apenas quando a publicação foi autorizada. */
    public function publicClient(): ?string
    {
        return $this->show_client ? $this->client_name : null;
    }
}
