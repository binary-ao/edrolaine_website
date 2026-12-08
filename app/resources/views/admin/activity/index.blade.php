@extends('admin.layouts.app')

@section('title', 'Registo de actividade')
@section('breadcrumbs')<li>Registo de actividade</li>@endsection

@section('content')
<form method="get" class="a-card mb-3">
    <div class="a-card__body row g-2 align-items-end">
        <div class="col-md-3"><x-admin.select name="utilizador" label="Utilizador" :options="$users" :value="request('utilizador')" placeholder="Todos" /></div>
        <div class="col-md-3"><x-admin.select name="accao" label="Acção" :options="$actions->mapWithKeys(fn ($a) => [$a => $a])" :value="request('accao')" placeholder="Todas" /></div>
        <div class="col-md-2"><x-admin.input name="de" label="De" type="date" :value="request('de')" /></div>
        <div class="col-md-2"><x-admin.input name="ate" label="Até" type="date" :value="request('ate')" /></div>
        <div class="col-md-2 mb-3"><button class="btn btn-outline-secondary w-100" type="submit"><i class="fas fa-filter me-1"></i>Filtrar</button></div>
    </div>
</form>
<div class="a-card">
    @if ($logs->isEmpty())
        <div class="a-empty"><i class="fas fa-clock-rotate-left"></i>Sem registos.</div>
    @else
        <table class="table a-table a-table-responsive-stack">
            <thead><tr><th>Data</th><th>Utilizador</th><th>Acção</th><th>IP</th></tr></thead>
            <tbody>
            @foreach ($logs as $log)
                <tr>
                    <td data-label="Data" class="small text-muted text-nowrap">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td data-label="Utilizador">{{ $log->user?->name ?? 'Sistema' }}</td>
                    <td data-label="Acção"><i class="{{ $log->icon() }} me-1 text-muted"></i>{{ $log->description }}</td>
                    <td data-label="IP" class="small text-muted">{{ $log->ip_address }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
