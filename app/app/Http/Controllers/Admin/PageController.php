<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageRequest;
use App\Models\Page;
use App\Services\ActivityLogger;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Páginas. As páginas de sistema (Sobre nós, Serviços, Contactos…) definem o título, a imagem
 * de cabeçalho, a introdução e o SEO das respectivas rotas; o endereço delas é fixo.
 */
class PageController extends Controller
{
    public function __construct(private readonly HtmlSanitizer $html) {}

    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::with('image')->orderByDesc('is_system')->orderBy('title')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', ['page' => new Page(['is_published' => false, 'robots_index' => true])]);
    }

    public function store(PageRequest $request): RedirectResponse
    {
        $page = new Page;
        $this->fillAndSave($page, $request);
        ActivityLogger::log('created', "Criou a página «{$page->title}»", $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Página criada.');
    }

    public function edit(Page $page): View
    {
        $page->load(['image', 'ogImage']);

        return view('admin.pages.form', compact('page'));
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $this->fillAndSave($page, $request);
        ActivityLogger::log('updated', "Editou a página «{$page->title}»", $page);

        return redirect()->route('admin.pages.edit', $page)->with('success', 'Página guardada.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        if ($page->is_system) {
            return back()->with('error', 'As páginas de sistema não podem ser eliminadas. Pode despublicá-las.');
        }
        $page->delete();
        ActivityLogger::log('deleted', "Eliminou a página «{$page->title}»");

        return redirect()->route('admin.pages.index')->with('success', 'Página eliminada.');
    }

    private function fillAndSave(Page $page, PageRequest $request): void
    {
        $data = $request->validated();
        $data['body'] = $this->html->clean($data['body'] ?? null);

        if (! $page->is_system) {
            $base = $data['slug'] ?: Str::slug($data['title']);
            $slug = $base ?: 'pagina';
            for ($i = 2; Page::where('slug', $slug)->whereKeyNot($page->id)->exists(); $i++) {
                $slug = "$base-$i";
            }
            $data['slug'] = $slug;
        } else {
            unset($data['slug']);
        }

        $page->fill($data);
        $page->updated_by = $request->user()->id;
        $page->save();
    }
}
