<?php

namespace App\Http\Requests\Site\Concerns;

/**
 * Anti-spam sem serviços externos:
 * - honeypot: campo "website" escondido que só os robôs preenchem;
 * - tempo mínimo entre abrir o formulário e enviar (marca guardada na sessão).
 */
trait DetectsSpam
{
    /** Tempo mínimo (segundos) entre abrir a página e enviar. */
    protected int $minSeconds = 3;

    abstract protected function formKey(): string;

    public function isSpam(): bool
    {
        if (filled($this->input('website'))) {
            return true;
        }
        $started = (int) $this->session()->get($this->formKey().'_started_at', 0);

        return $started > 0 && (now()->timestamp - $started) < $this->minSeconds;
    }

    /** Remove tags e espaços dos campos de texto simples. */
    protected function cleanText(array $fields): array
    {
        $clean = [];
        foreach ($fields as $field) {
            $value = $this->input($field);
            $clean[$field] = is_string($value) ? trim(strip_tags($value)) : $value;
        }

        return $clean;
    }
}
