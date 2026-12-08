<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\NormalizesInput;
use App\Http\Requests\Admin\Concerns\ValidatesSeo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    use NormalizesInput, ValidatesSeo;

    public function authorize(): bool
    {
        return $this->user()->can('pages.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->prepareSeo();
        $this->normalize(['is_published'], slug: true);
    }

    public function rules(): array
    {
        $page = $this->route('page');

        return array_merge([
            'title' => ['required', 'string', 'max:200'],
            // O endereço das páginas de sistema é fixo (usado pelas rotas do site).
            'slug' => $page?->is_system ? ['prohibited'] : ['nullable', 'string', 'max:190', Rule::unique('pages', 'slug')->ignore($page?->id)],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'body' => ['nullable', 'string', 'max:100000'],
            'image_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_published' => ['boolean'],
        ], $this->seoRules());
    }

    public function attributes(): array
    {
        return array_merge([
            'title' => 'título', 'slug' => 'endereço', 'subtitle' => 'subtítulo', 'excerpt' => 'introdução',
            'body' => 'conteúdo', 'image_id' => 'imagem de cabeçalho',
        ], $this->seoAttributes());
    }

    public function messages(): array
    {
        return ['slug.prohibited' => 'O endereço das páginas fixas do site não pode ser alterado.'];
    }
}
