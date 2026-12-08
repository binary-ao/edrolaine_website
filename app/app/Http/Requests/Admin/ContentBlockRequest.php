<?php

namespace App\Http\Requests\Admin;

use App\Enums\BlockGroup;
use App\Http\Requests\Admin\Concerns\NormalizesInput;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContentBlockRequest extends FormRequest
{
    use NormalizesInput;

    public function authorize(): bool
    {
        return $this->user()->can('content.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->normalize(['is_published', 'is_example']);
    }

    public function rules(): array
    {
        return [
            'group' => ['required', Rule::enum(BlockGroup::class)],
            'title' => ['required', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'body' => ['nullable', 'string', 'max:2000'],
            'icon' => $this->iconRule(),
            'value' => [Rule::requiredIf($this->input('group') === BlockGroup::Stats->value), 'nullable', 'string', 'max:40'],
            'media_id' => ['nullable', 'integer', 'exists:media,id'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_published' => ['boolean'],
            'notes' => ['nullable', 'string', 'max:500'],
            'link_url' => ['nullable', 'string', 'max:500', $this->linkRule()],
            'link_label' => ['nullable', 'required_with:link_url', 'string', 'max:80'],
            'is_example' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['group' => 'tipo', 'title' => 'título', 'subtitle' => 'subtítulo', 'body' => 'texto', 'icon' => 'ícone',
            'value' => 'valor', 'media_id' => 'imagem', 'sort_order' => 'ordem', 'notes' => 'nota interna'];
    }

    public function messages(): array
    {
        return ['icon.regex' => 'Indique apenas a classe do ícone (ex.: fa-light fa-medal).'];
    }
}
