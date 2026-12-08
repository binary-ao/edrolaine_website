<?php

namespace App\Http\Requests\Admin;

use App\Http\Requests\Admin\Concerns\NormalizesInput;
use App\Models\MenuItem;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuItemRequest extends FormRequest
{
    use NormalizesInput;

    public function authorize(): bool
    {
        return $this->user()->can('menus.manage');
    }

    protected function prepareForValidation(): void
    {
        $this->normalize(['open_in_new_tab', 'is_active']);
    }

    public function rules(): array
    {
        $menu = $this->route('menu');
        $item = $this->route('item');

        return [
            'label' => ['required', 'string', 'max:80'],
            'type' => ['required', Rule::in(['route', 'page', 'service', 'url'])],
            'route_name' => ['nullable', 'required_if:type,route', Rule::in(array_keys(MenuItem::ROUTES))],
            'page_id' => ['nullable', 'required_if:type,page', 'integer', 'exists:pages,id'],
            'service_id' => ['nullable', 'required_if:type,service', 'integer', 'exists:services,id'],
            'url' => ['nullable', 'required_if:type,url', 'string', 'max:255', $this->linkRule()],
            // Submenus de um só nível: o "pai" tem de ser um item de topo do mesmo menu.
            'parent_id' => ['nullable', 'integer', Rule::exists('menu_items', 'id')->where('menu_id', $menu->id)->whereNull('parent_id'),
                Rule::notIn(array_filter([$item?->id]))],
            'open_in_new_tab' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function attributes(): array
    {
        return ['label' => 'texto', 'type' => 'destino', 'route_name' => 'página fixa', 'page_id' => 'página',
            'service_id' => 'serviço', 'url' => 'endereço', 'parent_id' => 'item principal'];
    }

    public function messages(): array
    {
        return ['url.regex' => 'Use um caminho do site (/contactos), um URL completo (https://…), mailto: ou tel:.', 'required_if' => 'Indique :attribute.'];
    }
}
