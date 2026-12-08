@extends('admin.layouts.app')

@section('title', 'Painel')

@section('content')
<div class="row g-3 mb-3">
    @php
        $cards = [
            ['fas fa-truck-fast', 'Serviços', $stats['services_published'].' / '.$stats['services'], 'publicados', 'services.manage', 'admin.services.index'],
            ['fas fa-briefcase', 'Projectos', $stats['projects_published'].' / '.$stats['projects'], 'publicados', 'projects.manage', 'admin.projects.index'],
            ['fas fa-landmark', 'Clientes', $stats['clients'], 'publicados', 'clients.manage', 'admin.clients.index'],
            ['fas fa-handshake', 'Parceiros', $stats['partners'], 'publicados', 'partners.manage', 'admin.partners.index'],
        ];
        if ($canQuotations) { array_unshift($cards, ['fas fa-file-signature', 'Pedidos de proposta', $stats['quotations_open'], 'em aberto · '.$stats['quotations_new'].' novos', 'quotations.manage', 'admin.quotations.index']); }
        if ($canMessages) { array_splice($cards, $canQuotations ? 1 : 0, 0, [['fas fa-inbox', 'Mensagens', $stats['messages_unread'], 'não lidas de '.$stats['messages'], 'messages.manage', 'admin.messages.index']]); }
    @endphp
    @foreach ($cards as [$icon, $label, $value, $sub, $ability, $route])
        @can($ability)
            <div class="col-sm-6 col-xl-4 col-xxl-2">
                <a href="{{ route($route) }}" class="a-stat text-reset text-decoration-none d-flex">
                    <span class="a-stat__icon"><i class="{{ $icon }}"></i></span>
                    <span><span class="a-stat__value d-block">{{ $value }}</span><span class="a-stat__label d-block">{{ $label }}</span><span class="a-stat__sub d-block">{{ $sub }}</span></span>
                </a>
            </div>
        @endcan
    @endforeach
</div>

@if ($stats['placeholders'] > 0)
    <div class="alert alert-warning small"><i class="fas fa-image me-1"></i>A biblioteca tem <strong>{{ $stats['placeholders'] }}</strong> imagem(ns) ilustrativa(s) (banco de imagens). No website são identificadas como «Imagem ilustrativa»; substitua-as por fotografias reais quando existirem.</div>
@endif

<div class="row g-3">
    @if ($canQuotations || $canMessages)
        <div class="col-xl-7">
            <div class="a-card h-100">
                <div class="a-card__head"><h2>Últimos 6 meses</h2>
                    <div class="a-legend small">@if ($canQuotations)<span><i class="fas fa-square" style="color:#018EC6"></i> Pedidos</span>@endif @if ($canMessages)<span class="ms-2"><i class="fas fa-square" style="color:#C8102E"></i> Mensagens</span>@endif</div>
                </div>
                <div class="a-card__body">
                    <div class="a-chart" role="img" aria-label="Pedidos de proposta e mensagens por mês">
                        <div class="a-chart__bars">
                            @foreach ($months as $m)
                                <div class="a-chart__col" title="{{ $m['full'] }}: {{ $m['quotations'] }} pedido(s), {{ $m['messages'] }} mensagem(ns)">
                                    <div class="d-flex align-items-end gap-1" style="height:160px">
                                        @if ($canQuotations)<div class="a-chart__bar" style="height:{{ max(2, $m['quotations'] / $monthMax * 100) }}%;background:#018EC6"></div>@endif
                                        @if ($canMessages)<div class="a-chart__bar" style="height:{{ max(2, $m['messages'] / $monthMax * 100) }}%;background:#C8102E"></div>@endif
                                    </div>
                                    <div class="a-chart__label">{{ $m['label'] }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
    @if ($canQuotations)
        <div class="col-xl-5">
            <div class="a-card h-100">
                <div class="a-card__head"><h2>Pedidos por estado</h2></div>
                <div class="a-card__body">
                    @foreach ($byStatus as $row)
                        <div class="mb-2">
                            <div class="d-flex justify-content-between small"><a href="{{ route('admin.quotations.index', ['estado' => $row['status']->value]) }}">{{ $row['status']->label() }}</a><strong>{{ $row['total'] }}</strong></div>
                            <div class="a-progress"><span class="a-status--{{ $row['status']->color() }}" style="width:{{ $row['total'] / $statusTotal * 100 }}%"></span></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="col-xl-7">
            <div class="a-card h-100">
                <div class="a-card__head"><h2>Pedidos recentes</h2><a href="{{ route('admin.quotations.index') }}" class="small">Ver todos</a></div>
                @if ($recentQuotations->isEmpty())
                    <div class="a-empty py-4"><i class="fas fa-file-signature"></i>Ainda não há pedidos de proposta.</div>
                @else
                    <table class="table a-table mb-0">
                        <tbody>
                        @foreach ($recentQuotations as $q)
                            <tr @class(['a-unread' => ! $q->read_at])>
                                <td><a href="{{ route('admin.quotations.show', $q) }}" class="a-title">{{ $q->reference }}</a><div class="small text-muted">{{ $q->name }} · {{ $q->organization }}</div></td>
                                <td class="small">{{ $q->service?->title ?? $q->service_label }}</td>
                                <td><span class="a-status a-status--{{ $q->status->color() }}">{{ $q->status->label() }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    @endif
    @if ($canMessages)
        <div class="col-xl-5">
            <div class="a-card h-100">
                <div class="a-card__head"><h2>Mensagens recentes</h2><a href="{{ route('admin.messages.index') }}" class="small">Ver todas</a></div>
                @if ($recentMessages->isEmpty())
                    <div class="a-empty py-4"><i class="fas fa-inbox"></i>Ainda não há mensagens.</div>
                @else
                    <table class="table a-table mb-0">
                        <tbody>
                        @foreach ($recentMessages as $message)
                            <tr @class(['a-unread' => ! $message->isRead()])>
                                <td><a href="{{ route('admin.messages.show', $message) }}" class="a-title">{{ $message->name }}</a><div class="small text-muted">{{ \Illuminate\Support\Str::limit($message->subject ?: $message->message, 60) }}</div></td>
                                <td class="small text-muted text-nowrap">{{ $message->created_at->format('d/m H:i') }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    @endif
    @if ($activity->isNotEmpty())
        <div class="col-12">
            <div class="a-card">
                <div class="a-card__head"><h2>Actividade recente</h2><a href="{{ route('admin.activity.index') }}" class="small">Ver registo</a></div>
                <div class="a-card__body">
                    <ul class="a-activity list-unstyled mb-0">
                        @foreach ($activity as $log)
                            <li class="mb-1 small"><i class="{{ $log->icon() }} me-1 text-muted"></i>{{ $log->description }} <span class="text-muted">— {{ $log->user?->name ?? 'Sistema' }}, {{ $log->created_at->diffForHumans() }}</span></li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
