<?php

use App\Models\Media;
use App\Support\Settings;

if (! function_exists('setting')) {
    /**
     * Lê uma configuração do site (tabela site_settings, em cache).
     */
    function setting(string $key, mixed $default = null): mixed
    {
        return app(Settings::class)->get($key, $default);
    }
}

if (! function_exists('setting_media')) {
    /**
     * Ficheiro da biblioteca de media guardado numa configuração (ex.: home.hero_image).
     */
    function setting_media(string $key): ?Media
    {
        return app(Settings::class)->media($key);
    }
}

if (! function_exists('lines_to_array')) {
    /**
     * Converte texto "uma linha por item" num array limpo.
     *
     * @return array<int, string>
     */
    function lines_to_array(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($line) => trim(ltrim(trim($line), "-•*· \t")))
            ->filter()
            ->values()
            ->all();
    }
}

if (! function_exists('phone_href')) {
    /** Número de telefone para links tel: / wa.me (só dígitos e +). */
    function phone_href(?string $phone): string
    {
        return preg_replace('/[^\d+]/', '', (string) $phone);
    }
}

if (! function_exists('media_url')) {
    /**
     * URL pública de um ficheiro da biblioteca de media, com fallback.
     */
    function media_url(?Media $media, string $variant = 'original', ?string $fallback = null): ?string
    {
        if ($media) {
            return $media->url($variant);
        }

        return $fallback ? asset($fallback) : null;
    }
}

if (! function_exists('asset_v')) {
    /** URL de um asset público com versão (data de modificação), para invalidar a cache do browser. */
    function asset_v(string $path): string
    {
        $file = public_path($path);

        return asset($path).(is_file($file) ? '?v='.filemtime($file) : '');
    }
}

if (! function_exists('whatsapp_url')) {
    /** Ligação wa.me para o número de WhatsApp configurado (ou null). */
    function whatsapp_url(?string $text = null): ?string
    {
        $number = ltrim(phone_href(setting('contact.whatsapp')), '+');
        if ($number === '') {
            return null;
        }

        return 'https://wa.me/'.$number.($text ? '?text='.rawurlencode($text) : '');
    }
}

if (! function_exists('link_url')) {
    /** Converte um caminho interno ("/servicos") ou URL completo numa ligação válida. */
    function link_url(?string $value, string $fallback = '/'): string
    {
        $value = trim((string) $value) ?: $fallback;

        return preg_match('#^https?://#i', $value) ? $value : url($value);
    }
}

if (! function_exists('link_href')) {
    /** Como link_url(), mas devolve null quando não há ligação (para não gerar botões sem destino). */
    function link_href(?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }
        if (preg_match('#^(mailto:|tel:)#i', $value)) {
            return $value;
        }

        return link_url($value);
    }
}
