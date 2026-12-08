<?php

namespace App\Http\Requests\Admin;

use App\Enums\PublishStatus;
use App\Http\Requests\Admin\Concerns\NormalizesInput;
use App\Http\Requests\Admin\Concerns\ValidatesSeo;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GalleryAlbumRequest extends FormRequest
{
    use NormalizesInput, ValidatesSeo;

    public function authorize(): bool
    {
        return $this->user()->can('gallery.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->prepareSeo();
        $this->normalize([], slug: true, statusFromAction: true);
    }

    public function rules(): array
    {
        $album = $this->route('album');

        return array_merge([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('gallery_albums', 'slug')->ignore($album?->id)],
            'description' => ['nullable', 'string', 'max:1000'],
            'event_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:200'],
            'cover_id' => ['nullable', 'integer', 'exists:media,id'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
        ], $this->seoRules());
    }

    public function attributes(): array
    {
        return array_merge([
            'title' => 'título', 'slug' => 'endereço', 'description' => 'descrição', 'event_date' => 'data',
            'location' => 'local', 'cover_id' => 'imagem de capa', 'sort_order' => 'ordem',
        ], $this->seoAttributes());
    }
}
