<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublishStatus;
use App\Http\Requests\Admin\Concerns\NormalizesInput;
use App\Http\Requests\Admin\Concerns\ValidatesSeo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
    use NormalizesInput, ValidatesSeo;

    public function authorize(): bool
    {
        return $this->user()->can('services.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->prepareSeo();
        $this->normalize(['is_featured'], slug: true, statusFromAction: true);
    }

    public function rules(): array
    {
        $service = $this->route('service');

        return array_merge([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('services', 'slug')->ignore($service?->id)],
            'category_id' => ['nullable', 'integer', 'exists:service_categories,id'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string', 'max:100000'],
            'items' => ['nullable', 'string', 'max:5000'],
            'icon' => $this->iconRule(),
            'image_id' => ['nullable', 'integer', 'exists:media,id'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'is_featured' => ['boolean'],
            'published_at' => ['nullable', 'date'],
        ], $this->seoRules());
    }

    public function attributes(): array
    {
        return array_merge([
            'title' => 'nome do serviço', 'slug' => 'endereço', 'category_id' => 'categoria', 'excerpt' => 'resumo',
            'body' => 'descrição', 'items' => 'produtos e actividades', 'icon' => 'ícone', 'image_id' => 'imagem principal',
            'sort_order' => 'ordem', 'published_at' => 'data de publicação',
        ], $this->seoAttributes());
    }

    public function messages(): array
    {
        return ['icon.regex' => 'Indique apenas a classe do ícone (ex.: fa-light fa-truck).'];
    }
}
