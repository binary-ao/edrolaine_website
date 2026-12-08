@extends('admin.layouts.app')

@php
    $editing = $block->exists;
    $fields = $group->fields();
    $labels = $group->fieldLabels();
    $has = fn (string $f) => in_array($f, $fields, true);
@endphp
@section('title', ($editing ? 'Editar' : 'Novo').' — '.$group->label())
@section('breadcrumbs')<li><a href="{{ route('admin.blocks.index', ['grupo' => $group->value]) }}">{{ $group->label() }}</a></li><li>{{ $editing ? \Illuminate\Support\Str::limit($block->title, 40) : 'Novo' }}</li>@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.blocks.update', $block) : route('admin.blocks.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <input type="hidden" name="group" value="{{ $group->value }}">
    <div class="a-form-grid">
        <div>
            <div class="a-card">
                <div class="a-card__body">
                    <p class="small text-muted"><i class="fas fa-info-circle me-1"></i>{{ $group->help() }}</p>
                    @if ($has('subtitle') && $group === \App\Enums\BlockGroup::Slides)
                        <x-admin.input name="subtitle" :label="$labels['subtitle']" :value="$block->subtitle" maxlength="255" />
                    @endif
                    @if ($has('value'))
                        <div class="row">
                            <div class="col-md-6"><x-admin.input name="value" :label="$labels['value']" :value="$block->value" maxlength="40" :required="$group === \App\Enums\BlockGroup::Stats" /></div>
                            @if ($group === \App\Enums\BlockGroup::Stats)
                                <div class="col-md-6"><x-admin.input name="subtitle" :label="$labels['subtitle']" :value="$block->subtitle" maxlength="10" /></div>
                            @endif
                        </div>
                    @endif
                    <x-admin.input name="title" :label="$labels['title']" :value="$block->title" required maxlength="200" />
                    @if ($has('subtitle') && ! in_array($group, [\App\Enums\BlockGroup::Slides, \App\Enums\BlockGroup::Stats], true))
                        <x-admin.input name="subtitle" :label="$labels['subtitle']" :value="$block->subtitle" maxlength="255" />
                    @endif
                    @if ($has('body'))
                        <x-admin.textarea name="body" :label="$labels['body']" :value="$block->body" rows="4" maxlength="2000" counter />
                    @endif
                    @if ($has('icon'))
                        <x-admin.input name="icon" :label="$labels['icon']" :value="$block->icon" placeholder="fa-light fa-badge-check" help="Classe Font Awesome (ex.: fa-light fa-shield-check)." />
                    @endif
                    @if ($has('link'))
                        <div class="row">
                            <div class="col-md-7"><x-admin.input name="link_url" label="Ligação do botão" :value="$block->link_url" maxlength="500" placeholder="/servicos" help="Caminho interno (/contactos) ou endereço completo (https://…)." /></div>
                            <div class="col-md-5"><x-admin.input name="link_label" label="Texto do botão" :value="$block->link_label" maxlength="80" /></div>
                        </div>
                    @endif
                    <x-admin.textarea name="notes" label="Nota interna (nunca publicada)" :value="$block->notes" rows="2" maxlength="500" />
                </div>
            </div>
        </div>
        <div class="a-sticky">
            <div class="a-card">
                <div class="a-card__head"><h2>Publicação</h2></div>
                <div class="a-card__body">
                    <x-admin.switch name="is_published" label="Publicado" :checked="$block->is_published" />
                    <x-admin.switch name="is_example" label="Conteúdo de exemplo (a substituir)" :checked="$block->is_example" />
                    <x-admin.input name="sort_order" label="Ordem" type="number" :value="$block->sort_order ?? 0" min="0" />
                    <button type="submit" class="btn btn-primary w-100"><i class="far fa-save me-1"></i>Guardar</button>
                </div>
            </div>
            @if ($has('media'))
                <div class="a-card">
                    <div class="a-card__head"><h2>Imagem</h2></div>
                    <div class="a-card__body">
                        <x-admin.media name="media_id" :label="$labels['media']" :media="$block->media" folder="homepage" />
                    </div>
                </div>
            @endif
        </div>
    </div>
</form>
@if ($editing)
    <div class="d-flex justify-content-end mt-3">
        <x-admin.delete :action="route('admin.blocks.destroy', $block)" label="Eliminar" size="md" confirm="Eliminar «{{ $block->title }}»?" />
    </div>
@endif
@endsection
