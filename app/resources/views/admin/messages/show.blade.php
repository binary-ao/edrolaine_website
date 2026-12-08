@extends('admin.layouts.app')

@section('title', $message->subject ?: 'Mensagem de contacto')
@section('breadcrumbs')<li><a href="{{ route('admin.messages.index') }}">Mensagens</a></li><li>{{ $message->name }}</li>@endsection
@section('actions')
    <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.($message->subject ?: 'O seu contacto')) }}" class="btn btn-primary"><i class="fas fa-reply me-1"></i>Responder por e-mail</a>
    <form method="post" action="{{ route('admin.messages.update', $message) }}">@csrf @method('PATCH')
        <input type="hidden" name="read" value="0"><button class="btn btn-light" type="submit"><i class="far fa-envelope me-1"></i>Marcar como não lida</button>
    </form>
@endsection

@section('content')
<div class="a-form-grid">
    <div class="a-card">
        <div class="a-card__head"><h2>Mensagem</h2><span class="small text-muted">{{ $message->created_at->format('d/m/Y H:i') }}</span></div>
        <div class="a-card__body"><div class="a-message-body">{{ $message->message }}</div></div>
    </div>
    <div class="a-sticky">
        <div class="a-card">
            <div class="a-card__head"><h2>Remetente</h2></div>
            <div class="a-card__body">
                <dl class="a-dl">
                    <dt>Nome</dt><dd>{{ $message->name }}</dd>
                    @if ($message->organization)<dt>Instituição</dt><dd>{{ $message->organization }}</dd>@endif
                    <dt>E-mail</dt><dd><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd>
                    @if ($message->phone)<dt>Telefone</dt><dd><a href="tel:{{ phone_href($message->phone) }}">{{ $message->phone }}</a></dd>@endif
                    @if ($message->read_at)<dt>Lida</dt><dd>{{ $message->read_at->format('d/m/Y H:i') }}@if ($message->reader) por {{ $message->reader->name }}@endif</dd>@endif
                </dl>
            </div>
        </div>
        <x-admin.delete :action="route('admin.messages.destroy', $message)" label="Eliminar mensagem" size="md" confirm="Eliminar esta mensagem?" />
    </div>
</div>
@endsection
