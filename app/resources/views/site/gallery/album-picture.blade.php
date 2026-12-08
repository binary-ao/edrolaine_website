{{-- Imagem de capa de um álbum na grelha da Galeria (trucker__team-picture-wrapper). --}}
<div class="trucker__team-picture-wrapper ed-illustrative">
    <a href="{{ $album->url() }}" tabindex="-1" aria-hidden="true">
        <x-img :media="$cover" :alt="$album->title" variant="thumb" sizes="420px" class="ed-cover-img ed-cover-img--team" />
    </a>
    @if ($cover?->is_placeholder)<span class="ed-illustrative-tag">Imagem ilustrativa</span>@endif
</div>
