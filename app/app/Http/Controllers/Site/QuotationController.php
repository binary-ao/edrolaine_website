<?php

namespace App\Http\Controllers\Site;

use App\Enums\QuotationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\QuotationRequest as QuotationFormRequest;
use App\Mail\NewQuotationRequest;
use App\Models\Page;
use App\Models\QuotationRequest;
use App\Models\Service;
use App\Services\AttachmentService;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class QuotationController extends Controller
{
    public function show(Request $request): View
    {
        $page = Page::findPublished('solicitar-proposta');
        $request->session()->put('quotation_form_started_at', now()->timestamp);

        return view('site.quotation', [
            'page' => $page,
            'seo' => $page ? Seo::forModel($page, 'website') : Seo::make('Solicitar proposta'),
            'services' => Service::published()->ordered()->get(['id', 'title', 'slug']),
            'selected' => (string) $request->query('servico'),
            'privacy' => Page::published()->where('slug', 'politica-de-privacidade')->value('slug'),
        ]);
    }

    public function store(QuotationFormRequest $request, AttachmentService $attachments): RedirectResponse
    {
        if ($request->isSpam()) {
            Log::info('Pedido de proposta: envio descartado pelo filtro anti-spam.', ['ip' => $request->ip()]);

            return redirect()->route('quotation')->with('form_success', true);
        }

        $data = $request->validated();
        $service = ! empty($data['service_id']) ? Service::published()->find($data['service_id']) : null;

        try {
            $quotation = DB::transaction(function () use ($data, $service, $request, $attachments) {
                $quotation = QuotationRequest::create([
                    'reference' => QuotationRequest::nextReference(),
                    'name' => $data['name'],
                    'organization' => $data['organization'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'service_id' => $service?->id,
                    'service_label' => $service?->title,
                    'description' => $data['description'],
                    'status' => QuotationStatus::Received,
                    'ip_address' => $request->ip(),
                    'user_agent' => Str::limit((string) $request->userAgent(), 490, ''),
                ]);
                foreach ($request->file('attachments', []) as $file) {
                    $attachments->store($quotation, $file);
                }

                return $quotation;
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['attachments' => $e->getMessage()]);
        }

        ContactController::notify(new NewQuotationRequest($quotation->load('attachments')), ['quotation_id' => $quotation->id]);
        $request->session()->forget('quotation_form_started_at');

        return redirect()->route('quotation')->with('form_success', $quotation->reference);
    }
}
