<?php

namespace App\Http\Requests\Admin\Concerns;

use App\Enums\PublishStatus;
use Illuminate\Support\Str;

/**
 * Normalização partilhada: slugs, booleanos e estado definido pelo botão clicado.
 */
trait NormalizesInput
{
    /** @param  list<string>  $booleans */
    protected function normalize(array $booleans = [], bool $slug = false, bool $statusFromAction = false): void
    {
        $merge = [];
        foreach ($booleans as $field) {
            $merge[$field] = $this->boolean($field);
        }
        if ($slug) {
            $merge['slug'] = $this->filled('slug') ? Str::slug((string) $this->input('slug')) : null;
        }
        if ($statusFromAction) {
            // "Publicar" ou "Guardar rascunho" definem o estado; sem botão, mantém o campo enviado.
            $merge['status'] = match ($this->input('action')) {
                'publish' => PublishStatus::Published->value,
                'draft' => PublishStatus::Draft->value,
                default => $this->input('status', PublishStatus::Draft->value),
            };
        }
        $this->merge($merge);
    }

    /** Regra para ícones Font Awesome (apenas classes, sem HTML). */
    protected function iconRule(): array
    {
        return ['nullable', 'string', 'max:60', 'regex:/^fa-[a-z0-9 -]+$/'];
    }

    /** Ligações: caminho interno, URL http(s), mailto: ou tel:. */
    protected function linkRule(): string
    {
        return 'regex:/^(\/[^\s]*|https?:\/\/[^\s]+|mailto:[^\s]+|tel:[0-9+]+)$/i';
    }
}
