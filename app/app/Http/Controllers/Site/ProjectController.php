<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Support\Seo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $page = Page::findPublished('projectos');
        $categories = ProjectCategory::whereHas('projects', fn ($q) => $q->published())->ordered()->get();
        $current = $categories->firstWhere('slug', (string) $request->query('categoria'));

        return view('site.projects.index', [
            'page' => $page,
            'seo' => $page ? Seo::forModel($page, 'website') : Seo::make('Projectos'),
            'categories' => $categories,
            'current' => $current,
            'projects' => Project::published()
                ->when($current, fn ($q) => $q->where('category_id', $current->id))
                ->with(['cover', 'category', 'gallery.media'])
                ->ordered()->paginate(9)->withQueryString(),
        ]);
    }

    public function show(string $slug): View
    {
        $project = Project::published()->where('slug', $slug)
            ->with(['cover', 'ogImage', 'category', 'service', 'gallery.media'])->firstOrFail();

        return view('site.projects.show', [
            'project' => $project,
            'seo' => Seo::forModel($project),
            'related' => Project::published()->whereKeyNot($project->id)
                ->when($project->category_id, fn ($q) => $q->where('category_id', $project->category_id))
                ->with('cover')->ordered()->take(3)->get(),
        ]);
    }
}
