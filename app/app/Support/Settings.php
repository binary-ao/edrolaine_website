<?php

namespace App\Support;

use App\Models\Media;
use App\Models\CompanySetting;
use App\Models\SocialLink;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Acesso às configurações do site, com cache permanente invalidada ao gravar.
 */
class Settings
{
    private const CACHE_KEY = 'company_settings.v1';

    /** @var array<string, string|null>|null */
    private ?array $values = null;

    /** @var array<string, Media|null> */
    private array $mediaCache = [];

    public function all(): array
    {
        if ($this->values !== null) {
            return $this->values;
        }

        try {
            $stored = Cache::rememberForever(self::CACHE_KEY, fn () => CompanySetting::query()->pluck('value', 'key')->all());
        } catch (Throwable) {
            // Base de dados indisponível (ex.: antes das migrations): usar apenas os valores por omissão.
            $stored = [];
        }

        return $this->values = array_merge($this->defaults(), $stored);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->all()[$key] ?? null;

        return ($value === null || $value === '') ? $default : $value;
    }

    public function bool(string $key): bool
    {
        return (bool) (int) $this->get($key, '0');
    }

    public function media(string $key): ?Media
    {
        if (! array_key_exists($key, $this->mediaCache)) {
            $id = $this->get($key);
            $this->mediaCache[$key] = $id ? Media::find($id) : null;
        }

        return $this->mediaCache[$key];
    }

    /** @param array<string, string|null> $values */
    public function setMany(array $values): void
    {
        foreach ($values as $key => $value) {
            CompanySetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        $this->flush();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        Cache::forget(self::CACHE_KEY.'.social');
        $this->values = null;
        $this->mediaCache = [];
    }

    /** @return array<string, string|null> */
    public function defaults(): array
    {
        return collect(config('site.settings', []))
            ->flatMap(fn ($section) => $section['fields'])
            ->map(fn ($field) => $field['default'] ?? null)
            ->all();
    }

    /** Redes sociais activas (tabela social_links), em cache. */
    public function socialLinks(): array
    {
        try {
            return Cache::rememberForever(self::CACHE_KEY.'.social', fn () => SocialLink::active()->get()
                ->map(fn (SocialLink $l) => ['key' => $l->network, 'label' => $l->label, 'url' => $l->url, 'icon' => $l->icon()])
                ->all());
        } catch (Throwable) {
            return [];
        }
    }
}
