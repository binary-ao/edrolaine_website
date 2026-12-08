<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublishStatus;
use App\Http\Requests\Admin\Concerns\NormalizesInput;
use App\Http\Requests\Admin\Concerns\ValidatesSeo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsPostRequest extends FormRequest
{
    use NormalizesInput, ValidatesSeo;

    public function authorize(): bool
    {
        return $this->user()->can('news.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->prepareSeo();
        $this->normalize(['is_featured'], slug: true, statusFromAction: true);
    }

    public function rules(): array
    {
        $post = $this->route('post');

        return array_merge([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('news_posts', 'slug')->ignore($post?->id)],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string', 'max:100000'],
            'cover_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_featured' => ['boolean'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'published_at' => ['nullable', 'date'],
        ], $this->seoRules());
    }

    public function attributes(): array
    {
        return array_merge([
            'title' => 'título', 'slug' => 'endereço', 'excerpt' => 'resumo', 'body' => 'texto',
            'cover_id' => 'imagem de capa', 'published_at' => 'data da notícia',
        ], $this->seoAttributes());
    }
}
