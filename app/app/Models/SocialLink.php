<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class SocialLink extends Model
{
    protected $fillable = ['network', 'label', 'url', 'sort_order', 'is_active'];

    /** Redes suportadas: chave => [etiqueta, ícone Font Awesome]. */
    public const NETWORKS = [
        'facebook' => ['Facebook', 'fa-brands fa-facebook-f'],
        'instagram' => ['Instagram', 'fa-brands fa-instagram'],
        'linkedin' => ['LinkedIn', 'fa-brands fa-linkedin-in'],
        'youtube' => ['YouTube', 'fa-brands fa-youtube'],
        'tiktok' => ['TikTok', 'fa-brands fa-tiktok'],
        'x' => ['X (Twitter)', 'fa-brands fa-x-twitter'],
        'whatsapp' => ['WhatsApp', 'fa-brands fa-whatsapp'],
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function icon(): string
    {
        return self::NETWORKS[$this->network][1] ?? 'fa-solid fa-link';
    }

    /** @return array<string, string> */
    public static function networkOptions(): array
    {
        return collect(self::NETWORKS)->map(fn ($n) => $n[0])->all();
    }
}
