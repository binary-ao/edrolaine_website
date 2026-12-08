Novo pedido de proposta recebido pelo website.

Referência: {{ $quotation->reference }}
Nome: {{ $quotation->name }}
Instituição/empresa: {{ $quotation->organization }}
E-mail: {{ $quotation->email }}
Telefone: {{ $quotation->phone }}
Serviço pretendido: {{ $quotation->service_label ?? 'Não indicado' }}
Anexos: {{ $quotation->attachments->count() }}
Data: {{ $quotation->created_at->format('d/m/Y H:i') }}

Descrição da necessidade:
{{ $quotation->description }}

---
Consultar e tratar no painel: {{ route('admin.quotations.show', $quotation) }}
