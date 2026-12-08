<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\NormalizesInput;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceCategoryRequest extends FormRequest
{
    use NormalizesInput;

    public function authorize(): bool
    {
        return $this->user()->can('services.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->normalize(['is_published'], slug: true);
    }

    public function rules(): array
    {
        $category = $this->route('category');

        return [
            'name' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('service_categories', 'slug')->ignore($category?->id)],
            // Só dois níveis: categoria e subcategoria.
            'parent_id' => ['nullable', 'integer', Rule::exists('service_categories', 'id')->whereNull('parent_id'),
                Rule::notIn(array_filter([$category?->id]))],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'is_published' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nome', 'slug' => 'endereço', 'parent_id' => 'categoria principal', 'description' => 'descrição', 'sort_order' => 'ordem'];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            $category = $this->route('category');
            if ($category && $this->filled('parent_id') && $category->children()->exists()) {
                $v->errors()->add('parent_id', 'Uma categoria com subcategorias não pode passar a subcategoria.');
            }
        });
    }
}
