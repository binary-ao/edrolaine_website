@extends('admin.layouts.app')

@php($editing = $testimonial->exists)
@section('title', $editing ? 'Editar testemunho' : 'Novo testemunho')
@section('breadcrumbs')<li><a href="{{ route('admin.testimonials.index') }}">Testemunhos</a></li><li>{{ $editing ? $testimonial->author_name : 'Novo' }}</li>@endsection

@section('content')
<form method="post" action="{{ $editing ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" novalidate>
    @csrf
    @if ($editing) @method('PUT') @endif
    <div class="a-form-grid">
        <div class="a-card">
            <div class="a-card__body">
                <div class="row">
                    <div class="col-md-6"><x-admin.input name="author_name" label="Nome do autor" :value="$testimonial->author_name" required maxlength="120" /></div>
                    <div class="col-md-6"><x-admin.input name="author_role" label="Função" :value="$testimonial->author_role" maxlength="120" /></div>
                </div>
                <x-admin.input name="organization" label="Instituição" :value="$testimonial->organization" maxlength="150" />
                <x-admin.textarea name="quote" label="Testemunho" :value="$testimonial->quote" rows="5" required maxlength="1500" counter />
            </div>
        </div>
        <div class="a-sticky">
            <div class="a-card">
                <div class="a-card__head"><h2>Publicação</h2></div>
                <div class="a-card__body">
                    <x-admin.switch name="is_authorized" label="Tenho autorização escrita do autor" :checked="$testimonial->is_authorized" />
                    <x-admin.switch name="is_published" label="Publicado" :checked="$testimonial->is_published" />
                    <x-admin.switch name="is_example" label="Texto de exemplo (a substituir)" :checked="$testimonial->is_example" />
                    <x-admin.input name="sort_order" label="Ordem" type="number" :value="$testimonial->sort_order ?? 0" min="0" />
                    <button type="submit" class="btn btn-primary w-100"><i class="far fa-save me-1"></i>Guardar</button>
                </div>
            </div>
            <div class="a-card">
                <div class="a-card__head"><h2>Fotografia</h2></div>
                <div class="a-card__body">
                    <x-admin.media name="photo_id" label="Fotografia (opcional)" :media="$testimonial->photo" folder="institucional" help="Só com autorização. Quadrada, mínimo 120×120 px." />
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
