<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SortsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MenuItemRequest;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\Service;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Menus do cabeçalho e do rodapé (submenus de um nível). */
class MenuController extends Controller
{
    use SortsRecords;

    public function edit(Request $request, Menu $menu): View
    {
        $menu->load(['tree.children.page', 'tree.children.service', 'tree.page', 'tree.service']);
        $editing = $request->integer('item') ? $menu->items()->find($request->integer('item')) : null;

        return view('admin.menus.edit', [
            'menu' => $menu,
            'menus' => Menu::orderBy('id')->get(),
            'editing' => $editing,
            'parents' => $menu->items()->whereNull('parent_id')->orderBy('sort_order')->pluck('label', 'id')->all(),
            'pages' => Page::orderBy('title')->pluck('title', 'id')->all(),
            'services' => Service::ordered()->pluck('title', 'id')->all(),
        ]);
    }

    public function store(MenuItemRequest $request, Menu $menu): RedirectResponse
    {
        $data = $this->clean($request->validated());
        $data['sort_order'] = (int) $menu->items()->where('parent_id', $data['parent_id'] ?? null)->max('sort_order') + 1;
        $item = $menu->items()->create($data);
        ActivityLogger::log('created', "Adicionou «{$item->label}» ao menu {$menu->name}", $menu);

        return redirect()->route('admin.menus.edit', $menu)->with('success', 'Ligação adicionada ao menu.');
    }

    public function update(MenuItemRequest $request, Menu $menu, MenuItem $item): RedirectResponse
    {
        abort_unless($item->menu_id === $menu->id, 404);
        $data = $this->clean($request->validated());
        if ($item->children()->exists()) {
            $data['parent_id'] = null;
        }
        $item->update($data);
        ActivityLogger::log('updated', "Editou «{$item->label}» no menu {$menu->name}", $menu);

        return redirect()->route('admin.menus.edit', $menu)->with('success', 'Ligação actualizada.');
    }

    public function destroy(Menu $menu, MenuItem $item): RedirectResponse
    {
        abort_unless($item->menu_id === $menu->id, 404);
        $item->children()->delete();
        $item->delete();
        ActivityLogger::log('deleted', "Removeu «{$item->label}» do menu {$menu->name}", $menu);

        return redirect()->route('admin.menus.edit', $menu)->with('success', 'Ligação removida.');
    }

    public function sort(Request $request, Menu $menu): JsonResponse
    {
        return $this->applySort($request, $menu->items()->getQuery());
    }

    /** Guarda só o destino correspondente ao tipo escolhido. */
    private function clean(array $data): array
    {
        foreach (['route' => 'route_name', 'page' => 'page_id', 'service' => 'service_id', 'url' => 'url'] as $type => $field) {
            if ($data['type'] !== $type) {
                $data[$field] = null;
            }
        }

        return $data;
    }
}
