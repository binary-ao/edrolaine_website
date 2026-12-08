<?php

namespace App\Models;

use App\Models\Concerns\Ordered;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Client extends Model
{
    use Ordered;

    protected $fillable = [
        'name', 'acronym', 'location', 'sector', 'description', 'website', 'logo_id',
        'sort_order', 'is_published', 'is_featured',
    ];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'is_featured' => 'boolean', 'sort_order' => 'integer'];
    }

    public function logo(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'logo_id');
    }

    /** Nome com a sigla, sem a repetir quando já faz parte do nome. */
    public function displayName(): string
    {
        return $this->acronym && ! str_contains($this->name, '('.$this->acronym.')')
            ? "{$this->name} ({$this->acronym})"
            : $this->name;
    }
}
