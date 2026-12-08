{{--
    Clientes — grelha de cartões do template (feature-area-home-2). Apresentação institucional discreta:
    nome oficial, sector e localização; o logótipo só aparece se existir ficheiro oficial.
    Textos: Páginas › Clientes (subtítulo, resumo e corpo). Lista: Clientes (CMS).
--}}
@extends('site.layouts.app')

@section('content')
    <x-page-hero :title="$page?->title ?? 'Clientes'" :image="$page?->image" :crumbs="['Sobre nós' => route('about'), ($page?->title ?? 'Clientes') => null]" />

    @include('site.partials.org-grid', [
        'eyebrow' => 'Referências',
        'title' => $page?->subtitle ?: 'Instituições que confiam em nós',
        'intro' => $page?->excerpt,
        'empty' => 'A lista de clientes será publicada em breve.',
        'cards' => $clients->map(fn ($client) => [
            'name' => $client->displayName(),
            'logo' => $client->logo,
            'mark' => $client->acronym,
            'url' => $client->website,
            'meta' => [['fa-light fa-building-columns', $client->sector], ['fa-light fa-location-dot', $client->location]],
            'text' => $client->description,
        ])->all(),
    ])
@endsection
