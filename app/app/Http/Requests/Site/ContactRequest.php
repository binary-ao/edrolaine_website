<?php

namespace App\Http\Requests\Site;

use App\Http\Requests\Site\Concerns\DetectsSpam;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    use DetectsSpam;

    public function authorize(): bool
    {
        return true;
    }

    protected function formKey(): string
    {
        return 'contact_form';
    }

    protected function prepareForValidation(): void
    {
        $this->merge($this->cleanText(['name', 'organization', 'phone', 'subject', 'message']) + [
            'email' => is_string($this->input('email')) ? mb_strtolower(trim($this->input('email'))) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'organization' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\s.-]{7,30}$/'],
            'subject' => ['required', 'string', 'min:3', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'consent' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nome', 'organization' => 'instituição/empresa', 'email' => 'e-mail',
            'phone' => 'telefone', 'subject' => 'assunto', 'message' => 'mensagem', 'consent' => 'consentimento',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Indique um número de telefone válido (apenas dígitos, espaços e +).',
            'consent.accepted' => 'Para respondermos precisamos do seu consentimento para tratar estes dados.',
        ];
    }
}
