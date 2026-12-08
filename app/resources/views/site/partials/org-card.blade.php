{{--
    Cartão de cliente / parceiro — cartão da grelha "feature-area-home-2" do template.
    Mostra o logótipo apenas se existir ficheiro oficial; caso contrário, a sigla ou a inicial.
    Parâmetros: $name, $logo (Media|null), $mark (sigla), $url (website|null), $meta (array de linhas curtas), $text.
--}}
<article class="trucker__feature-items ed-org-card wow {{ ['fadeInLeft', 'fadeInRight', 'fadeInUp'][($index ?? 0) % 3] }}">
    <div class="trucker__feature-icons-btn-wrapper">
        <span class="trucker__feature-icon ed-org-card__logo">
            @if ($logo)
                <x-img :media="$logo" :alt="$name" variant="thumb" sizes="160px" />
            @else
                <span class="ed-org-card__mark" aria-hidden="true">{{ $mark ? mb_strtoupper(mb_substr($mark, 0, 5)) : collect(preg_split('/[\s\-–]+/u', $name))->filter(fn ($w) => preg_match('/^\p{Lu}/u', $w))->take(3)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}</span>
            @endif
        </span>
        @if ($url)
            <a href="{{ $url }}" class="trucker__feature-btn trucker__white trucker__fs-18 trucker__fw-500" target="_blank" rel="noopener" aria-label="Website de {{ $name }} (abre numa nova janela)">Website</a>
        @endif
    </div>
    <h3 class="trucker__feature-item-title trucker__fs-24 trucker__fw-700 trucker__deep-sea-blue">{{ $name }}</h3>
    <span class="trucker__feature-item-shep-line">
        <img src="{{ asset('assets/trucker/images/shep/home-2-feature-item-line-shep.png') }}" alt="" width="57" height="3">
    </span>
    @if ($meta = array_values(array_filter($meta ?? [], fn ($m) => filled($m[1] ?? null))))
        <ul class="ed-org-card__meta">
            @foreach ($meta as [$icon, $line])
                <li class="trucker__fs-16 trucker__deep-sea-blue"><i class="{{ $icon }}" aria-hidden="true"></i> {{ $line }}</li>
            @endforeach
        </ul>
    @endif
    @if ($text)
        <p class="trucker__feature-item-discriptiions trucker__gray trucker__fs-16 trucker__fw-400">{{ $text }}</p>
    @endif
</article>
