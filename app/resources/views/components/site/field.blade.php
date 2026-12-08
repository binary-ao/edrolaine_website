{{-- Campo de formulário público (estilo Trucker), com erro e ajuda acessíveis. --}}
@props(['name', 'label', 'type' => 'text', 'required' => false, 'placeholder' => null, 'help' => null, 'autocomplete' => null, 'rows' => 6, 'options' => null, 'value' => null])
@php
    $id = 'f_'.str_replace(['.', '[', ']'], '_', $name);
    $hasError = $errors->has($name);
    $describedBy = trim(($help ? $id.'_help ' : '').($hasError ? $id.'_error' : ''));
@endphp
<div {{ $attributes->class(['trucker__input-flexing-item ed-field', 'has-error' => $hasError]) }}>
    <label for="{{ $id }}" class="trucker__input-field-name trucker__fs-17 trucker__fw-600 trucker__deep-sea-blue">{{ $label }}@if ($required) <span class="ed-req" aria-hidden="true">*</span>@endif</label>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @if ($required) required @endif placeholder="{{ $placeholder }}"
                  @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif @if ($hasError) aria-invalid="true" @endif>{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $id }}" name="{{ $name }}" @if ($required) required @endif @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif @if ($hasError) aria-invalid="true" @endif>
            <option value="">{{ $placeholder ?? 'Seleccione…' }}</option>
            @foreach ($options ?? [] as $optValue => $optLabel)
                <option value="{{ $optValue }}" @selected((string) old($name, $value) === (string) $optValue)>{{ $optLabel }}</option>
            @endforeach
        </select>
    @else
        <input type="{{ $type }}" id="{{ $id }}" name="{{ $name }}" value="{{ old($name, $value) }}" @if ($required) required @endif
               placeholder="{{ $placeholder }}" @if ($autocomplete) autocomplete="{{ $autocomplete }}" @endif
               @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif @if ($hasError) aria-invalid="true" @endif>
    @endif
    @if ($help)<small class="ed-field-help" id="{{ $id }}_help">{{ $help }}</small>@endif
    @error($name)<small class="ed-field-error" id="{{ $id }}_error">{{ $message }}</small>@enderror
</div>
