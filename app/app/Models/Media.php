<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'disk', 'path', 'variants', 'original_name', 'mime_type', 'extension', 'size',
        'width', 'height', 'folder', 'title', 'alt', 'caption', 'credit', 'is_placeholder', 'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'variants' => 'array',
            'is_placeholder' => 'boolean',
            'size' => 'integer',
        ];
    }

    /** Pastas lógicas usadas para organizar a biblioteca. */
    public const FOLDERS = [
        'geral' => 'Geral',
        'homepage' => 'Homepage',
        'servicos' => 'Serviços',
        'projectos' => 'Projectos',
        'noticias' => 'Notícias',
        'galeria' => 'Galeria',
        'institucional' => 'Institucional',
        'logotipos' => 'Logótipos',
        'clientes-parceiros' => 'Clientes e parceiros',
        'documentos' => 'Documentos (PDF)',
    ];

    /**
     * Colunas que referenciam media. Usado para o controlo de utilização e para impedir
     * a eliminação de ficheiros em uso.
     *
     * @var array<string, array<int, string>>
     */
    public const REFERENCES = [
        'services' => ['image_id', 'og_image_id'],
        'service_images' => ['media_id'],
        'projects' => ['cover_id', 'og_image_id'],
        'project_images' => ['media_id'],
        'news_posts' => ['cover_id', 'og_image_id'],
        'news_images' => ['media_id'],
        'gallery_albums' => ['cover_id', 'og_image_id'],
        'gallery_images' => ['media_id'],
        'clients' => ['logo_id'],
        'partners' => ['logo_id'],
        'testimonials' => ['photo_id'],
        'pages' => ['image_id', 'og_image_id'],
        'content_blocks' => ['media_id'],
    ];

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function url(string $variant = 'original'): string
    {
        $path = $variant !== 'original' ? ($this->variants[$variant] ?? $this->path) : $this->path;

        // asset() respeita o host/subdirectório actual (funciona em localhost/subpasta e em produção).
        return $this->disk === 'uploads' ? asset('uploads/'.$path) : Storage::disk($this->disk)->url($path);
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime_type, 'image/');
    }

    public function isPdf(): bool
    {
        return $this->mime_type === 'application/pdf';
    }

    public function isSvg(): bool
    {
        return $this->mime_type === 'image/svg+xml';
    }

    public function altText(?string $fallback = null): string
    {
        return $this->alt ?: ($this->title ?: ($fallback ?? ''));
    }

    public function humanSize(): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $size = $this->size;
        $i = 0;
        while ($size >= 1024 && $i < count($units) - 1) {
            $size /= 1024;
            $i++;
        }

        return round($size, $i ? 1 : 0).' '.$units[$i];
    }

    /**
     * Lista onde o ficheiro é utilizado: [['table' => ..., 'id' => ..., 'column' => ...], ...]
     * inclui configurações (homepage, logótipo, etc.).
     */
    public function usages(): array
    {
        $usages = [];
        foreach (self::REFERENCES as $table => $columns) {
            foreach ($columns as $column) {
                DB::table($table)->where($column, $this->id)->pluck('id')
                    ->each(function ($id) use (&$usages, $table, $column) {
                        $usages[] = ['table' => $table, 'id' => $id, 'column' => $column];
                    });
            }
        }

        foreach (CompanySetting::mediaKeys() as $key) {
            if ((string) setting($key) === (string) $this->id) {
                $usages[] = ['table' => 'settings', 'id' => null, 'column' => $key];
            }
        }

        return $usages;
    }

    public function isInUse(): bool
    {
        return count($this->usages()) > 0;
    }

    public function scopeImages(Builder $query): Builder
    {
        return $query->where('mime_type', 'like', 'image/%');
    }

    /** Todos os ficheiros físicos (original + variantes). */
    public function allPaths(): array
    {
        return array_values(array_unique(array_filter(array_merge([$this->path], array_values($this->variants ?? [])))));
    }
}
