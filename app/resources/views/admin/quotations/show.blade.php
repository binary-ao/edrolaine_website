@extends('admin.layouts.app')

@section('title', 'Pedido '.$quotation->reference)
@section('breadcrumbs')<li><a href="{{ route('admin.quotations.index') }}">Pedidos de proposta</a></li><li>{{ $quotation->reference }}</li>@endsection
@section('actions')
    <a href="mailto:{{ $quotation->email }}?subject={{ rawurlencode('Proposta '.$quotation->reference) }}" class="btn btn-primary"><i class="fas fa-reply me-1"></i>Responder por e-mail</a>
@endsection

@section('content')
<div class="a-form-grid">
    <div>
        <div class="a-card">
            <div class="a-card__head"><h2>Pedido</h2><span class="a-status a-status--{{ $quotation->status->color() }}">{{ $quotation->status->label() }}</span></div>
            <div class="a-card__body">
                <dl class="a-dl">
                    <dt>Serviço</dt><dd>{{ $quotation->service?->title ?? $quotation->service_label ?? 'Não indicado' }}</dd>
                    <dt>Recebido</dt><dd>{{ $quotation->created_at->format('d/m/Y H:i') }}</dd>
                </dl>
                <div class="a-message-body">{{ $quotation->description }}</div>
                @if ($quotation->attachments->isNotEmpty())
                    <div class="a-section-title">Anexos</div>
                    <ul class="list-unstyled mb-0">
                        @foreach ($quotation->attachments as $file)
                            <li class="mb-1"><i class="{{ $file->icon() }} me-1 text-muted"></i><a href="{{ route('admin.quotations.attachments.download', [$quotation, $file->id]) }}">{{ $file->original_name }}</a> <span class="small text-muted">({{ $file->humanSize() }})</span></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
        <div class="a-card" id="notas">
            <div class="a-card__head"><h2>Notas internas e histórico</h2></div>
            <div class="a-card__body">
                <form method="post" action="{{ route('admin.quotations.notes.store', $quotation) }}" class="mb-3">
                    @csrf
                    <x-admin.textarea name="body" label="Nova nota" rows="3" maxlength="3000" />
                    <button type="submit" class="btn btn-sm btn-outline-primary"><i class="fas fa-plus me-1"></i>Adicionar nota</button>
                </form>
                @forelse ($quotation->notes as $note)
                    <div class="a-note">
                        <div class="a-note__meta">{{ $note->user?->name ?? 'Sistema' }} · {{ $note->created_at->format('d/m/Y H:i') }}</div>
                        <div>{{ $note->body }}</div>
                    </div>
                @empty
                    <p class="small text-muted mb-0">Ainda não há notas.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="a-sticky">
        <div class="a-card">
            <div class="a-card__head"><h2>Cliente</h2></div>
            <div class="a-card__body">
                <dl class="a-dl">
                    <dt>Nome</dt><dd>{{ $quotation->name }}</dd>
                    @if ($quotation->organization)<dt>Instituição</dt><dd>{{ $quotation->organization }}</dd>@endif
                    <dt>E-mail</dt><dd><a href="mailto:{{ $quotation->email }}">{{ $quotation->email }}</a></dd>
                    @if ($quotation->phone)<dt>Telefone</dt><dd><a href="tel:{{ phone_href($quotation->phone) }}">{{ $quotation->phone }}</a></dd>@endif
                </dl>
            </div>
        </div>
        <div class="a-card">
            <div class="a-card__head"><h2>Gestão</h2></div>
            <div class="a-card__body">
                <form method="post" action="{{ route('admin.quotations.update', $quotation) }}">
                    @csrf @method('PATCH')
                    <x-admin.select name="status" label="Estado" :options="$statuses" :value="$quotation->status" required />
                    <x-admin.select name="assigned_to" label="Responsável" :options="$users" :value="$quotation->assigned_to" placeholder="— Ninguém —" />
                    <button type="submit" class="btn btn-primary w-100"><i class="far fa-save me-1"></i>Guardar</button>
                </form>
            </div>
        </div>
        <x-admin.delete :action="route('admin.quotations.destroy', $quotation)" label="Eliminar pedido" size="md" confirm="Eliminar o pedido {{ $quotation->reference }} e os respectivos anexos?" />
    </div>
</div>
@endsection
