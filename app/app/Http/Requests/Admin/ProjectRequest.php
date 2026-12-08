<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublishStatus;
use App\Http\Requests\Admin\Concerns\NormalizesInput;
use App\Http\Requests\Admin\Concerns\ValidatesSeo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    use NormalizesInput, ValidatesSeo;

    public function authorize(): bool
    {
        return $this->user()->can('projects.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->prepareSeo();
        $this->normalize(['show_client', 'is_featured', 'is_illustrative'], slug: true, statusFromAction: true);
    }

    public function rules(): array
    {
        $project = $this->route('project');

        return array_merge([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('projects', 'slug')->ignore($project?->id)],
            'category_id' => ['nullable', 'integer', 'exists:project_categories,id'],
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:100000'],
            'location' => ['nullable', 'string', 'max:200'],
            'client_name' => ['nullable', 'string', 'max:200'],
            'show_client' => ['boolean'],
            'started_at' => ['nullable', 'date'],
            'finished_at' => ['nullable', 'date', 'after_or_equal:started_at'],
            'period_label' => ['nullable', 'string', 'max:100'],
            'cover_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_illustrative' => ['boolean'],
            'is_featured' => ['boolean'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ], $this->seoRules());
    }

    public function attributes(): array
    {
        return array_merge([
            'title' => 'título', 'slug' => 'endereço', 'category_id' => 'categoria', 'service_id' => 'serviço',
            'excerpt' => 'resumo', 'description' => 'descrição', 'location' => 'localização', 'client_name' => 'cliente',
            'started_at' => 'data de início', 'finished_at' => 'data de conclusão', 'period_label' => 'período',
            'cover_id' => 'imagem de capa', 'published_at' => 'data de publicação', 'sort_order' => 'ordem',
        ], $this->seoAttributes());
    }
}
