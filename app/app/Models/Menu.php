<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Menu extends Model
{
    protected $fillable = ['location', 'name'];

    public function items(): HasMany
    {
        return $this->hasMany(MenuItem::class)->orderBy('sort_order')->orderBy('id');
    }

    /** Itens de primeiro nível, com os filhos. */
    public function tree(): HasMany
    {
        return $this->items()->whereNull('parent_id')->with(['children', 'page', 'service']);
    }

    public function getRouteKeyName(): string
    {
        return 'location';
    }
}
