Nova mensagem recebida pelo formulário de contacto do website.

Nome: {{ $contactMessage->name }}
@if ($contactMessage->organization)
Instituição/empresa: {{ $contactMessage->organization }}
@endif
E-mail: {{ $contactMessage->email }}
@if ($contactMessage->phone)
Telefone: {{ $contactMessage->phone }}
@endif
Assunto: {{ $contactMessage->subject }}
Data: {{ $contactMessage->created_at->format('d/m/Y H:i') }}

{{ $contactMessage->message }}

---
Consultar no painel: {{ route('admin.messages.show', $contactMessage) }}
