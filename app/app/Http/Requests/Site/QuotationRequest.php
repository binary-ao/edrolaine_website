<?php

namespace App\Http\Requests\Site;

use App\Http\Requests\Site\Concerns\DetectsSpam;
use App\Services\AttachmentService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuotationRequest extends FormRequest
{
    use DetectsSpam;

    public function authorize(): bool
    {
        return true;
    }

    protected function formKey(): string
    {
        return 'quotation_form';
    }

    protected function prepareForValidation(): void
    {
        $this->merge($this->cleanText(['name', 'organization', 'phone', 'description']) + [
            'email' => is_string($this->input('email')) ? mb_strtolower(trim($this->input('email'))) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'organization' => ['required', 'string', 'min:2', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^[0-9+()\s.-]{7,30}$/'],
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')->where('status', 'published')->whereNull('deleted_at')],
            'description' => ['required', 'string', 'min:20', 'max:6000'],
            'attachments' => ['nullable', 'array', 'max:'.AttachmentService::maxFiles()],
            'attachments.*' => AttachmentService::rules(),
            'consent' => ['accepted'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nome', 'organization' => 'instituição/empresa', 'email' => 'e-mail', 'phone' => 'telefone',
            'service_id' => 'serviço pretendido', 'description' => 'descrição da necessidade',
            'attachments' => 'anexos', 'attachments.*' => 'anexo', 'consent' => 'consentimento',
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Indique um número de telefone válido (apenas dígitos, espaços e +).',
            'attachments.max' => 'Pode anexar no máximo :max ficheiros.',
            'attachments.*.max' => 'Cada anexo pode ter no máximo '.round(AttachmentService::maxKb() / 1024).' MB.',
            'attachments.*.extensions' => 'Formatos aceites: PDF, JPG, PNG, WEBP, DOCX e XLSX.',
            'consent.accepted' => 'Para respondermos precisamos do seu consentimento para tratar estes dados.',
        ];
    }
}
