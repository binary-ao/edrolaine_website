<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\NormalizesInput;
use Illuminate\Foundation\Http\FormRequest;

class ClientRequest extends FormRequest
{
    use NormalizesInput;

    public function authorize(): bool
    {
        return $this->user()->can('clients.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->normalize(['is_published', 'is_featured']);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:200'],
            'acronym' => ['nullable', 'string', 'max:30'],
            'location' => ['nullable', 'string', 'max:120'],
            'sector' => ['nullable', 'string', 'max:120'],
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
        return ['name' => 'nome oficial', 'acronym' => 'sigla', 'location' => 'localização', 'sector' => 'sector',
            'description' => 'descrição', 'logo_id' => 'logótipo', 'sort_order' => 'ordem'];
    }
}
