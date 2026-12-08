<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SortsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PartnerRequest;
use App\Models\Partner;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PartnerController extends Controller
{
    use SortsRecords;

    public function index(): View
    {
        return view('admin.partners.index', ['partners' => Partner::with('logo')->ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.partners.form', ['partner' => new Partner(['is_published' => true, 'sort_order' => Partner::nextSortOrder()])]);
    }

    public function store(PartnerRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= Partner::nextSortOrder();
        $partner = Partner::create($data);
        ActivityLogger::log('created', 'Criou o parceiro «'.$this->name($partner).'»', $partner);

        return redirect()->route('admin.partners.index')->with('success', 'Parceiro criado.');
    }

    public function edit(Partner $partner): View
    {
        return view('admin.partners.form', compact('partner'));
    }

    public function update(PartnerRequest $request, Partner $partner): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= $partner->sort_order;
        $partner->update($data);
        ActivityLogger::log('updated', 'Editou o parceiro «'.$this->name($partner).'»', $partner);

        return redirect()->route('admin.partners.index')->with('success', 'Parceiro guardado.');
    }

    public function sort(Request $request): JsonResponse
    {
        return $this->applySort($request, Partner::query());
    }

    public function destroy(Partner $partner): RedirectResponse
    {
        $partner->delete();
        ActivityLogger::log('deleted', 'Eliminou o parceiro «'.$this->name($partner).'»');

        return redirect()->route('admin.partners.index')->with('success', 'Parceiro eliminado.');
    }

    private function name(Partner $model): string
    {
        return (string) ($model->name ?? $model->author_name);
    }
}
