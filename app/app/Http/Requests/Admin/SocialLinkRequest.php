<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\NormalizesInput;
use App\Models\SocialLink;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SocialLinkRequest extends FormRequest
{
    use NormalizesInput;

    public function authorize(): bool
    {
        return $this->user()->can('settings.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->normalize(['is_active']);
    }

    public function rules(): array
    {
        return [
            'network' => ['required', Rule::in(array_keys(SocialLink::NETWORKS))],
            'label' => ['nullable', 'string', 'max:60'],
            'url' => ['required', 'url:https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['network' => 'rede', 'label' => 'nome', 'url' => 'endereço', 'sort_order' => 'ordem'];
    }
}
