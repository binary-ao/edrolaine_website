<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SortsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SocialLinkRequest;
use App\Models\SocialLink;
use App\Services\ActivityLogger;
use App\Support\Settings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SocialLinkController extends Controller
{
    use SortsRecords;

    public function __construct(private readonly Settings $settings) {}

    public function index(): View
    {
        return view('admin.social.index', ['links' => SocialLink::orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return view('admin.social.form', ['link' => new SocialLink(['is_active' => true, 'sort_order' => (int) SocialLink::max('sort_order') + 1])]);
    }

    public function store(SocialLinkRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['label'] = ($data['label'] ?? null) ?: SocialLink::NETWORKS[$data['network']][0];
        $data['sort_order'] ??= (int) SocialLink::max('sort_order') + 1;
        $link = SocialLink::create($data);
        $this->settings->flush();
        ActivityLogger::log('created', "Adicionou a rede social {$link->network}", $link);

        return redirect()->route('admin.social.index')->with('success', 'Rede social adicionada.');
    }

    public function edit(SocialLink $social): View
    {
        return view('admin.social.form', ['link' => $social]);
    }

    public function update(SocialLinkRequest $request, SocialLink $social): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= $social->sort_order;
        $data['label'] = ($data['label'] ?? null) ?: SocialLink::NETWORKS[$data['network']][0];
        $social->update($data);
        $this->settings->flush();
        ActivityLogger::log('updated', "Editou a rede social {$social->network}", $social);

        return redirect()->route('admin.social.index')->with('success', 'Rede social guardada.');
    }

    public function sort(Request $request): JsonResponse
    {
        $response = $this->applySort($request, SocialLink::query());
        $this->settings->flush();

        return $response;
    }

    public function destroy(SocialLink $social): RedirectResponse
    {
        $social->delete();
        $this->settings->flush();
        ActivityLogger::log('deleted', "Removeu a rede social {$social->network}");

        return redirect()->route('admin.social.index')->with('success', 'Rede social removida.');
    }
}
