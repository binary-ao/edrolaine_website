<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\NormalizesInput;
use Illuminate\Foundation\Http\FormRequest;

class PartnerRequest extends FormRequest
{
    use NormalizesInput;

    public function authorize(): bool
    {
        return $this->user()->can('partners.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->normalize(['is_published', 'is_featured']);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'collaboration_area' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:500'],
            'website' => ['nullable', 'url:https,http', 'max:255'],
            'logo_id' => ['nullable', 'integer', 'exists:media,id'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_published' => ['boolean'],
            'is_featured' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nome', 'collaboration_area' => 'área de colaboração', 'description' => 'descrição', 'logo_id' => 'logótipo', 'sort_order' => 'ordem'];
    }
}
