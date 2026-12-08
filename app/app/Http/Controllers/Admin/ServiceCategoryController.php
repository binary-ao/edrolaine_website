<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceCategoryRequest;
use App\Models\ServiceCategory;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Categorias de serviços (dois níveis). As de primeiro nível são as "Áreas de actuação" da homepage. */
class ServiceCategoryController extends Controller
{
    public function index(): View
    {
        $all = ServiceCategory::withCount('services')->ordered()->get();

        return view('admin.service-categories.index', [
            'roots' => $all->whereNull('parent_id'),
            'children' => $all->whereNotNull('parent_id')->groupBy('parent_id'),
        ]);
    }

    public function create(): View
    {
        return view('admin.service-categories.form', [
            'category' => new ServiceCategory(['is_published' => true, 'sort_order' => ServiceCategory::nextSortOrder()]),
            'parents' => $this->parents(),
        ]);
    }

    public function store(ServiceCategoryRequest $request): RedirectResponse
    {
        $category = ServiceCategory::create($this->data($request));
        ActivityLogger::log('created', "Criou a categoria de serviços «{$category->name}»", $category);

        return redirect()->route('admin.service-categories.index')->with('success', 'Categoria criada.');
    }

    public function edit(ServiceCategory $category): View
    {
        return view('admin.service-categories.form', ['category' => $category, 'parents' => $this->parents($category)]);
    }

    public function update(ServiceCategoryRequest $request, ServiceCategory $category): RedirectResponse
    {
        $data = $this->data($request);
        if ($category->children()->exists()) {
            $data['parent_id'] = null; // uma categoria com subcategorias tem de continuar no primeiro nível
        }
        $category->update($data);
        ActivityLogger::log('updated', "Editou a categoria de serviços «{$category->name}»", $category);

        return redirect()->route('admin.service-categories.index')->with('success', 'Categoria guardada.');
    }

    public function destroy(ServiceCategory $category): RedirectResponse
    {
        if ($category->services()->withTrashed()->exists() || $category->children()->exists()) {
            return back()->with('error', 'Esta categoria tem serviços ou subcategorias. Mova-os para outra categoria antes de a eliminar.');
        }
        $category->delete();
        ActivityLogger::log('deleted', "Eliminou a categoria de serviços «{$category->name}»");

        return redirect()->route('admin.service-categories.index')->with('success', 'Categoria eliminada.');
    }

    private function data(ServiceCategoryRequest $request): array
    {
        $data = $request->validated();
        $data['sort_order'] ??= 0;

        return $data;
    }

    private function parents(?ServiceCategory $except = null): array
    {
        return ServiceCategory::whereNull('parent_id')->when($except, fn ($q) => $q->whereKeyNot($except->id))
            ->ordered()->pluck('name', 'id')->all();
    }
}
