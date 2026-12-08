<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BlockGroup;
use App\Http\Controllers\Admin\Concerns\SortsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ContentBlockRequest;
use App\Models\ContentBlock;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Conteúdos institucionais agrupados (slides, valores, diferenciais, etapas, indicadores,
 * perguntas frequentes, equipa, planos, notícias). Cada grupo alimenta uma secção do website.
 */
class ContentBlockController extends Controller
{
    use SortsRecords;

    public function index(Request $request): View
    {
        $group = BlockGroup::tryFrom((string) $request->query('grupo')) ?? BlockGroup::Slides;

        return view('admin.blocks.index', [
            'group' => $group,
            'blocks' => ContentBlock::where('group', $group->value)->with('media')->ordered()->get(),
            'counts' => ContentBlock::selectRaw('`group`, count(*) as total')->groupBy('group')->pluck('total', 'group'),
        ]);
    }

    public function create(Request $request): View
    {
        $group = BlockGroup::tryFrom((string) $request->query('grupo')) ?? BlockGroup::Slides;

        return view('admin.blocks.form', [
            'block' => new ContentBlock([
                'group' => $group->value, 'is_published' => true,
                'sort_order' => (int) ContentBlock::where('group', $group->value)->max('sort_order') + 1,
            ]),
            'group' => $group,
        ]);
    }

    public function store(ContentBlockRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= (int) ContentBlock::where('group', $data['group'])->max('sort_order') + 1;
        $block = ContentBlock::create($data);
        ActivityLogger::log('created', "Criou o conteúdo «{$block->title}» ({$block->group->label()})", $block);

        return redirect()->route('admin.blocks.index', ['grupo' => $block->group->value])->with('success', 'Conteúdo criado.');
    }

    public function edit(ContentBlock $block): View
    {
        return view('admin.blocks.form', ['block' => $block->load('media'), 'group' => $block->group]);
    }

    public function update(ContentBlockRequest $request, ContentBlock $block): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= $block->sort_order;
        $block->update($data);
        ActivityLogger::log('updated', "Editou o conteúdo «{$block->title}» ({$block->group->label()})", $block);

        return redirect()->route('admin.blocks.index', ['grupo' => $block->group->value])->with('success', 'Conteúdo guardado.');
    }

    public function sort(Request $request): JsonResponse
    {
        return $this->applySort($request, ContentBlock::query());
    }

    public function destroy(ContentBlock $block): RedirectResponse
    {
        $block->delete();
        ActivityLogger::log('deleted', "Eliminou o conteúdo «{$block->title}» ({$block->group->label()})");

        return redirect()->route('admin.blocks.index', ['grupo' => $block->group->value])->with('success', 'Conteúdo eliminado.');
    }
}
