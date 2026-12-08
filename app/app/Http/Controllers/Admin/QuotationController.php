<?php

namespace App\Http\Controllers\Admin;

use App\Enums\QuotationStatus;
use App\Http\Controllers\Controller;
use App\Models\QuotationRequest;
use App\Models\Service;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Pedidos de proposta: estado, responsável, notas internas, anexos e exportação CSV. */
class QuotationController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'estado', 'servico']);

        return view('admin.quotations.index', [
            'quotations' => $this->filtered($filters)->with(['service:id,title', 'assignee:id,name'])->withCount('attachments')->latest()->paginate(25)->withQueryString(),
            'filters' => $filters,
            'statuses' => QuotationStatus::cases(),
            'counts' => QuotationRequest::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'services' => Service::withTrashed()->ordered()->pluck('title', 'id'),
        ]);
    }

    public function show(Request $request, QuotationRequest $quotation): View
    {
        if (! $quotation->read_at) {
            $quotation->forceFill(['read_at' => now()])->save();
        }

        return view('admin.quotations.show', [
            'quotation' => $quotation->load(['service', 'assignee', 'attachments', 'notes.user']),
            'statuses' => QuotationStatus::options(),
            'users' => User::where('is_active', true)->orderBy('name')->get()->filter->can('quotations.manage')->pluck('name', 'id'),
        ]);
    }

    public function update(Request $request, QuotationRequest $quotation): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(QuotationStatus::class)],
            'assigned_to' => ['nullable', 'integer', 'exists:users,id'],
        ]);
        $from = $quotation->status;
        $to = QuotationStatus::from($data['status']);

        DB::transaction(function () use ($quotation, $data, $from, $to, $request) {
            $quotation->update($data);
            if ($from !== $to) {
                $quotation->notes()->create([
                    'user_id' => $request->user()->id, 'body' => "Estado alterado de «{$from->label()}» para «{$to->label()}».",
                    'status_from' => $from->value, 'status_to' => $to->value,
                ]);
            }
        });
        ActivityLogger::log('updated', "Actualizou o pedido de proposta {$quotation->reference}", $quotation);

        return back()->with('success', 'Pedido actualizado.');
    }

    public function note(Request $request, QuotationRequest $quotation): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:3000']], [], ['body' => 'nota']);
        $quotation->notes()->create(['user_id' => $request->user()->id, 'body' => $data['body']]);

        return redirect()->to(route('admin.quotations.show', $quotation).'#notas')->with('success', 'Nota adicionada.');
    }

    /** Os anexos ficam fora da pasta pública; só são servidos a utilizadores autorizados. */
    public function download(QuotationRequest $quotation, int $attachment)
    {
        $file = $quotation->attachments()->whereKey($attachment)->firstOrFail();
        abort_unless(Storage::disk($file->disk)->exists($file->path), 404);

        return Storage::disk($file->disk)->download($file->path, $file->original_name);
    }

    public function destroy(QuotationRequest $quotation): RedirectResponse
    {
        DB::transaction(function () use ($quotation) {
            foreach ($quotation->attachments as $file) {
                Storage::disk($file->disk)->delete($file->path);
            }
            $quotation->delete();
        });
        ActivityLogger::log('deleted', "Eliminou o pedido de proposta {$quotation->reference}");

        return redirect()->route('admin.quotations.index')->with('success', 'Pedido eliminado.');
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->filtered($request->only(['q', 'estado', 'servico']))->with(['service:id,title', 'assignee:id,name'])->latest()->cursor();
        ActivityLogger::log('exported', 'Exportou os pedidos de proposta (CSV)');

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM para o Excel reconhecer UTF-8
            fputcsv($out, ['Referência', 'Data', 'Estado', 'Nome', 'Instituição', 'E-mail', 'Telefone', 'Serviço', 'Descrição', 'Responsável'], ';');
            foreach ($rows as $q) {
                fputcsv($out, [
                    $q->reference, $q->created_at->format('Y-m-d H:i'), $q->status->label(), $q->name, $q->organization,
                    $q->email, $q->phone, $q->service?->title ?? $q->service_label, $q->description, $q->assignee?->name,
                ], ';');
            }
            fclose($out);
        }, 'pedidos-de-proposta-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filtered(array $filters)
    {
        return QuotationRequest::query()
            ->when(QuotationStatus::tryFrom((string) ($filters['estado'] ?? '')), fn ($q, $s) => $q->where('status', $s->value))
            ->when(($filters['estado'] ?? null) === 'abertos', fn ($q) => $q->open())
            ->when($filters['servico'] ?? null, fn ($q, $id) => $q->where('service_id', $id))
            ->when($filters['q'] ?? null, function ($q, $term) {
                $like = '%'.addcslashes($term, '%_').'%';
                $q->where(fn ($w) => $w->where('reference', 'like', $like)->orWhere('name', 'like', $like)
                    ->orWhere('organization', 'like', $like)->orWhere('email', 'like', $like));
            });
    }
}
