<?php

namespace App\Http\Requests\Admin;

use App\Services\MediaService;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Adicionar imagens à galeria de um serviço, projecto, notícia ou álbum: novos ficheiros e/ou imagens da biblioteca.
 */
class GalleryImagesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can(match (true) {
            (bool) $this->route('service') => 'services.manage',
            (bool) $this->route('post') => 'news.manage',
            (bool) $this->route('album') => 'gallery.manage',
            default => 'projects.manage',
        });
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_placeholder' => $this->boolean('is_placeholder')]);
    }

    public function rules(): array
    {
        return [
            'files' => ['required_without:media_ids', 'array', 'max:20'],
            'files.*' => MediaService::rules(true, false),
            'media_ids' => ['required_without:files', 'array', 'max:50'],
            'media_ids.*' => ['integer', 'exists:media,id'],
            'caption' => ['nullable', 'string', 'max:255'],
            'is_placeholder' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['files' => 'imagens', 'files.*' => 'imagem', 'media_ids' => 'imagens da biblioteca', 'caption' => 'legenda'];
    }

    public function messages(): array
    {
        return ['files.required_without' => 'Escolha pelo menos uma imagem.', 'media_ids.required_without' => 'Escolha pelo menos uma imagem.'];
    }
}
