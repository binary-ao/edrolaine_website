{{--
    Equipa — Trucker (trucker__team-area-home-1). Usada na homepage e na página Sobre nós.
    Conteúdos › Equipa: nome (título), cargo (subtítulo), fotografia. O cartão do meio inverte a ordem, como no template.
    Variáveis: $team, $eyebrow, $title, $extraClass (opcional).
--}}
<!-- Start Team Area -->
<section class="trucker__team-area-home-1 {{ $extraClass ?? '' }}">
    <div class="trucker__container">
        <div class="trucker__team-wrapper">
            @if ($title)
                <div class="trucker__title-wrapper">
                    @if ($eyebrow)<p class="trucker__align-center trucker__sub-titel wow img-custom-anim-left">{{ $eyebrow }}</p>@endif
                    <h2 class="trucker__main-title trucker__align-center wow img-custom-anim-right">{{ $title }}</h2>
                </div>
            @endif
            <div class="trucker__team-inner">
                @foreach ($team as $member)
                    @php($mid = $loop->index % 3 === 1)
                    <div @class(['trucker__team-item', 'trucker__team-item-mid' => $mid])>
                        @unless ($mid)
                            <div class="trucker__team-picture-wrapper">
                                <x-img :media="$member->media" fallback="assets/img/equipa-exemplo.png" :alt="$member->title" variant="thumb" sizes="420px" class="ed-cover-img ed-cover-img--team" />
                            </div>
                        @endunless
                        <div class="trucker__team-info">
                            <div class="trucker__team-name-regi">
                                <h3 class="trucker__team-member-name trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">{{ $member->title }}</h3>
                                @if ($member->subtitle)<span class="trucker__team-member-regi trucker__fs-16 trucker__fw-400 trucker__gray">{{ $member->subtitle }}</span>@endif
                            </div>
                            @if ($member->href())
                                <div class="trucker__team-member-info">
                                    <a href="{{ $member->href() }}" class="trucker__team-member-social-media-share-btn" target="_blank" rel="noopener" aria-label="Perfil de {{ $member->title }}"><i class="fa-brands fa-linkedin-in" aria-hidden="true"></i></a>
                                </div>
                            @endif
                        </div>
                        @if ($mid)
                            <div class="trucker__team-picture-wrapper">
                                <x-img :media="$member->media" fallback="assets/img/equipa-exemplo.png" :alt="$member->title" variant="thumb" sizes="420px" class="ed-cover-img ed-cover-img--team" />
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
<!-- End Team Area -->
