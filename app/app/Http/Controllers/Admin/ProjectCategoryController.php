<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProjectCategoryRequest;
use App\Models\ProjectCategory;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProjectCategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.project-categories.index', ['categories' => ProjectCategory::withCount('projects')->ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.project-categories.form', ['category' => new ProjectCategory(['sort_order' => ProjectCategory::nextSortOrder()])]);
    }

    public function store(ProjectCategoryRequest $request): RedirectResponse
    {
        $category = ProjectCategory::create($request->validated() + ['sort_order' => 0]);
        ActivityLogger::log('created', "Criou a categoria de projectos «{$category->name}»", $category);

        return redirect()->route('admin.project-categories.index')->with('success', 'Categoria criada.');
    }

    public function edit(ProjectCategory $category): View
    {
        return view('admin.project-categories.form', compact('category'));
    }

    public function update(ProjectCategoryRequest $request, ProjectCategory $category): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= 0;
        $category->update($data);
        ActivityLogger::log('updated', "Editou a categoria de projectos «{$category->name}»", $category);

        return redirect()->route('admin.project-categories.index')->with('success', 'Categoria guardada.');
    }

    public function destroy(ProjectCategory $category): RedirectResponse
    {
        if ($category->projects()->withTrashed()->exists()) {
            return back()->with('error', 'Esta categoria tem projectos associados. Mova-os para outra categoria antes de a eliminar.');
        }
        $category->delete();
        ActivityLogger::log('deleted', "Eliminou a categoria de projectos «{$category->name}»");

        return redirect()->route('admin.project-categories.index')->with('success', 'Categoria eliminada.');
    }
}
