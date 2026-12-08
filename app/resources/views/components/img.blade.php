{{-- Imagem da biblioteca de media com srcset (variantes WebP) e lazy loading. --}}
@props(['media' => null, 'fallback' => null, 'alt' => '', 'sizes' => '100vw', 'eager' => false, 'variant' => 'medium'])
@php
    $src = $media ? $media->url(isset($media->variants[$variant]) ? $variant : 'original') : ($fallback ? asset($fallback) : null);
    $srcset = $media && $media->variants
        ? collect(['thumb' => 480, 'medium' => 1200])->filter(fn ($w, $k) => isset($media->variants[$k]))
            ->map(fn ($w, $k) => $media->url($k).' '.$w.'w')
            ->push($media->url().' '.($media->width ?: 2000).'w')->implode(', ')
        : null;
@endphp
@if ($src)
    <img src="{{ $src }}" @if ($srcset) srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
         alt="{{ $media ? $media->altText($alt) : $alt }}"
         @if ($media?->width) width="{{ $media->width }}" height="{{ $media->height }}" @endif
         loading="{{ $eager ? 'eager' : 'lazy' }}" decoding="async" {{ $attributes }}>
@endif
