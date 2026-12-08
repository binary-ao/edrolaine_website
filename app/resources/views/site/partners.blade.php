{{--
    Parceiros — grelha de cartões do template (feature-area-home-2), igual à de Clientes e Serviços.
    Textos: Páginas › Parceiros (subtítulo, resumo e corpo). Lista: Parceiros (CMS).
--}}
@extends('site.layouts.app')

@section('content')
    <x-page-hero :title="$page?->title ?? 'Parceiros'" :image="$page?->image" :crumbs="['Sobre nós' => route('about'), ($page?->title ?? 'Parceiros') => null]" />

    @include('site.partials.org-grid', [
        'eyebrow' => 'Rede de parceiros',
        'title' => $page?->subtitle ?: 'Parceiros institucionais e comerciais',
        'intro' => $page?->excerpt,
        'empty' => 'A lista de parceiros será publicada em breve.',
        'cards' => $partners->map(fn ($partner) => [
            'name' => $partner->name,
            'logo' => $partner->logo,
            'mark' => null,
            'url' => $partner->website,
            'meta' => [['fa-light fa-handshake', $partner->collaboration_area]],
            'text' => $partner->description,
        ])->all(),
    ])
@endsection
