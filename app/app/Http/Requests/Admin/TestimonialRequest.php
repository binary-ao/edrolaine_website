<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\NormalizesInput;
use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    use NormalizesInput;

    public function authorize(): bool
    {
        return $this->user()->can('testimonials.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->normalize(['is_authorized', 'is_published', 'is_example']);
    }

    public function rules(): array
    {
        return [
            'author_name' => ['required', 'string', 'max:120'],
            'author_role' => ['nullable', 'string', 'max:120'],
            'organization' => ['nullable', 'string', 'max:150'],
            'quote' => ['required', 'string', 'max:1500'],
            'photo_id' => ['nullable', 'integer', 'exists:media,id'],
            'is_authorized' => ['boolean'],
            'is_published' => ['boolean'],
            'is_example' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($this->boolean('is_published') && ! $this->boolean('is_authorized') && ! $this->boolean('is_example')) {
                $v->errors()->add('is_published', 'Só é possível publicar um testemunho com autorização escrita do autor (ou marcado como exemplo).');
            }
        });
    }

    public function attributes(): array
    {
        return ['author_name' => 'nome do autor', 'author_role' => 'cargo', 'organization' => 'instituição', 'quote' => 'testemunho', 'photo_id' => 'fotografia', 'sort_order' => 'ordem'];
    }
}
