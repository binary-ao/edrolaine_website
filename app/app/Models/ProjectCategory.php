<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use App\Models\Concerns\Ordered;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProjectCategory extends Model
{
    use HasUniqueSlug, Ordered;

    protected $fillable = ['name', 'slug', 'description', 'sort_order'];

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'category_id');
    }

    protected function slugSource(): string
    {
        return $this->name;
    }
}
