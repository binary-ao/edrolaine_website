<?php

/**
 * Gera o CSS do template Trucker com a identidade EDROLAINE.
 *
 * O style.css original do Trucker tem as cores e as fontes escritas directamente
 * (#2A9D8F, #062E39, "Jost", …). Este script substitui-as por variáveis CSS (--ed-*),
 * definidas em public/assets/css/edrolaine.css, e remove o @import do Google Fonts
 * (as fontes são servidas localmente).
 *
 * O ficheiro original fica intacto em scripts/trucker-style.original.css, por isso a
 * conversão pode ser repetida sempre que o template for actualizado:
 *
 *     php scripts/build-theme.php
 */

$source = __DIR__.'/trucker-style.original.css';
$target = dirname(__DIR__).'/public/assets/trucker/css/trucker-edrolaine.css';

$css = file_get_contents($source);
if ($css === false) {
    fwrite(STDERR, "Não foi possível ler $source\n");
    exit(1);
}

// 1. Fontes externas: removidas (a privacidade e o desempenho beneficiam de fontes locais).
$css = preg_replace('/@import\s+url\(["\']?https:\/\/fonts\.googleapis\.com[^)]*\)\s*;?/i', '', $css);

// 2. Famílias tipográficas.
$fonts = [
    '/"DM Sans",\s*serif/' => 'var(--ed-font-body)',
    '/"Heebo",\s*serif/' => 'var(--ed-font-body)',
    '/"Jost",\s*serif/' => 'var(--ed-font-heading)',
];

// 3. Cores do tema → variáveis da marca.
$colors = [
    '/#2A9D8F\b/i' => 'var(--ed-primary)',
    '/#248277\b/i' => 'var(--ed-primary-dark)',
    '/#88C2BB\b/i' => 'var(--ed-primary-soft)',
    '/#062E39\b/i' => 'var(--ed-dark)',
    '/#061316\b/i' => 'var(--ed-darkest)',
    '/#18191D\b/i' => 'var(--ed-darkest)',
    '/#E7F8F8\b/i' => 'var(--ed-surface)',
    '/#F8FBFB\b/i' => 'var(--ed-surface)',
    '/#F6F9FA\b/i' => 'var(--ed-surface)',
    '/#F7F9FB\b/i' => 'var(--ed-surface)',
    '/#CCFF00\b/i' => 'var(--ed-border)',
    '/#747474\b/i' => 'var(--ed-body)',
    '/#616161\b/i' => 'var(--ed-body)',
    '/rgba\(\s*42\s*,\s*157\s*,\s*143\s*,/i' => 'rgba(var(--ed-primary-rgb),',
    '/rgba\(\s*6\s*,\s*46\s*,\s*57\s*,/i' => 'rgba(var(--ed-dark-rgb),',
];

$count = 0;
foreach ($fonts + $colors as $pattern => $replacement) {
    $css = preg_replace($pattern, $replacement, $css, -1, $n);
    $count += $n;
}

// 4. Remove a referência ao mapa de origem (não é distribuído).
$css = preg_replace('/\/\*#\s*sourceMappingURL=.*?\*\//', '', $css);

$header = "/* Trucker (Website_Stock) — versão EDROLAINE gerada por scripts/build-theme.php. Não editar à mão. */\n";
file_put_contents($target, $header.$css);

echo "Gerado: $target ($count substituições)\n";
