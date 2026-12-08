{{-- Galeria de imagens (serviços e projectos). Variáveis: $owner, $storeRoute, $sortRoute, $destroyRoute --}}
<div class="a-card" id="galeria">
    <div class="a-card__head"><h2><i class="far fa-images me-2 text-muted"></i>Galeria</h2><span class="small text-muted">{{ $owner->gallery->count() }} imagem(ns)</span></div>
    <div class="a-card__body">
        @if ($owner->gallery->isEmpty())
            <div class="a-empty py-3"><i class="far fa-image"></i>Ainda não há imagens na galeria.</div>
        @else
            <div class="a-sortable-grid mb-3" data-sortable-url="{{ route($sortRoute, $owner) }}" data-sortable-axis="x">
                @foreach ($owner->gallery as $image)
                    <div class="a-media-item" data-id="{{ $image->id }}">
                        <img src="{{ $image->media?->url('thumb') }}" alt="{{ $image->media?->alt }}" class="a-media-item__img" draggable="false">
                        <div class="a-media-item__meta d-flex justify-content-between align-items-center gap-1">
                            <span class="small text-truncate">
                                @if ($loop->first)<span class="a-badge a-badge--featured">Capa</span>@endif
                                @if ($image->media?->is_placeholder)<span class="a-badge a-badge--placeholder">Ilustrativa</span>@endif
                                {{ $image->caption }}
                            </span>
                            <form method="post" action="{{ route($destroyRoute, [$owner, $image->id]) }}" data-confirm="Retirar esta imagem da galeria? O ficheiro continua na biblioteca de media." data-confirm-button="Retirar">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Retirar da galeria"><i class="fas fa-times"></i></button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="small text-muted"><i class="fas fa-arrows-alt me-1"></i>Arraste as imagens para as reordenar.</p>
        @endif

        <form method="post" action="{{ route($storeRoute, $owner) }}" enctype="multipart/form-data" class="border-top pt-3">
            @csrf
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <label class="form-label" for="g-files">Adicionar imagens</label>
                    <input type="file" name="files[]" id="g-files" class="form-control" accept="image/jpeg,image/png,image/webp" multiple required>
                    <div class="form-text">JPG, PNG ou WebP. Até 20 ficheiros de cada vez.</div>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="g-caption">Legenda (opcional)</label>
                    <input type="text" name="caption" id="g-caption" class="form-control" maxlength="255">
                    <div class="form-text">&nbsp;</div>
                </div>
                <div class="col-md-3">
                    <div class="form-check mb-2">
                        <input type="hidden" name="is_placeholder" value="0">
                        <input class="form-check-input" type="checkbox" name="is_placeholder" value="1" id="g-ph">
                        <label class="form-check-label small" for="g-ph">Imagem ilustrativa (não é do trabalho real)</label>
                    </div>
                    <button type="submit" class="btn btn-outline-primary w-100"><i class="fas fa-upload me-1"></i>Carregar</button>
                </div>
            </div>
        </form>
    </div>
</div>
