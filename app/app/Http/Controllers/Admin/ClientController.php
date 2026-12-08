<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\SortsRecords;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClientRequest;
use App\Models\Client;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    use SortsRecords;

    public function index(): View
    {
        return view('admin.clients.index', ['clients' => Client::with('logo')->ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.clients.form', ['client' => new Client(['is_published' => true, 'sort_order' => Client::nextSortOrder()])]);
    }

    public function store(ClientRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= Client::nextSortOrder();
        $client = Client::create($data);
        ActivityLogger::log('created', 'Criou o cliente «'.$this->name($client).'»', $client);

        return redirect()->route('admin.clients.index')->with('success', 'Cliente criado.');
    }

    public function edit(Client $client): View
    {
        return view('admin.clients.form', compact('client'));
    }

    public function update(ClientRequest $request, Client $client): RedirectResponse
    {
        $data = $request->validated();
        $data['sort_order'] ??= $client->sort_order;
        $client->update($data);
        ActivityLogger::log('updated', 'Editou o cliente «'.$this->name($client).'»', $client);

        return redirect()->route('admin.clients.index')->with('success', 'Cliente guardado.');
    }

    public function sort(Request $request): JsonResponse
    {
        return $this->applySort($request, Client::query());
    }

    public function destroy(Client $client): RedirectResponse
    {
        $client->delete();
        ActivityLogger::log('deleted', 'Eliminou o cliente «'.$this->name($client).'»');

        return redirect()->route('admin.clients.index')->with('success', 'Cliente eliminado.');
    }

    private function name(Client $model): string
    {
        return (string) ($model->name ?? $model->author_name);
    }
}
