<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\ContactRequest;
use App\Mail\NewContactMessage;
use App\Models\ContactMessage;
use App\Models\Page;
use App\Support\Seo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function show(Request $request): View
    {
        $page = Page::findPublished('contactos');
        $request->session()->put('contact_form_started_at', now()->timestamp);

        return view('site.contact', [
            'page' => $page,
            'seo' => $page ? Seo::forModel($page, 'website') : Seo::make('Contactos'),
            'privacy' => Page::published()->where('slug', 'politica-de-privacidade')->value('slug'),
        ]);
    }

    public function store(ContactRequest $request): RedirectResponse
    {
        // Anti-spam silencioso: o robô recebe a mesma resposta, mas nada é gravado.
        if ($request->isSpam()) {
            Log::info('Formulário de contacto: envio descartado pelo filtro anti-spam.', ['ip' => $request->ip()]);

            return redirect()->route('contact')->with('form_success', true);
        }

        $data = $request->validated();
        $message = ContactMessage::create([
            'name' => $data['name'],
            'organization' => $data['organization'] ?? null,
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'],
            'message' => $data['message'],
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 490, ''),
        ]);

        self::notify(new NewContactMessage($message), ['contact_message_id' => $message->id]);
        $request->session()->forget('contact_form_started_at');

        return redirect()->route('contact')->with('form_success', true);
    }

    /**
     * Envia uma notificação ao responsável. O registo fica guardado mesmo que o e-mail falhe
     * (ex.: SMTP ainda não configurado).
     */
    public static function notify(\Illuminate\Mail\Mailable $mail, array $context = []): void
    {
        $recipient = config('mail.admin_notify') ?: setting('contact.notify_email') ?: setting('contact.email');
        if (! $recipient) {
            return;
        }
        try {
            Mail::to($recipient)->send($mail);
        } catch (Throwable $e) {
            Log::warning('Falha ao enviar notificação por e-mail: '.$e->getMessage(), $context);
        }
    }
}
