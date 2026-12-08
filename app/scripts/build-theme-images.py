"""
Gera as imagens decorativas do template Trucker com as cores da EDROLAINE.

O Trucker traz ícones e formas em verde-azulado (#2A9D8F / #062E39). Este script
lê os originais do template e grava versões com o azul e o grafite da marca em
public/assets/trucker/images/, mantendo os mesmos nomes de ficheiro (o HTML do
template continua a apontar para os mesmos caminhos).

Também compõe o fundo da secção de pedidos (booking-bg) com uma fotografia
ilustrativa da EDROLAINE no lugar da fotografia de demonstração do template.

Uso (a partir da pasta app/):
    python scripts/build-theme-images.py [pasta-do-template]

Requer Pillow (pip install pillow).
"""

import colorsys
import os
import sys

from PIL import Image, ImageDraw, ImageFilter, ImageOps

APP = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
ROOT = os.path.dirname(APP)
TEMPLATE = sys.argv[1] if len(sys.argv) > 1 else os.path.join(ROOT, '01_TEMPLATE_TRUCKER', 'Trucker', 'assets', 'images')
if not os.path.isdir(TEMPLATE):
    TEMPLATE = os.path.join(ROOT, '_template_extraido', 'Trucker', 'assets', 'images')
OUT = os.path.join(APP, 'public', 'assets', 'trucker', 'images')
PHOTOS = os.path.join(ROOT, '02_IDENTIDADE', 'fotografias-ilustrativas')

PRIMARY = (0x01, 0x8E, 0xC6)   # --ed-primary
DARK = (0x1A, 0x1D, 0x26)      # --ed-dark
TEAL_L = 0.47                  # luminância aproximada de #2A9D8F
DEEP_L = 0.15                  # luminância aproximada de #062E39


def lum(rgb):
    r, g, b = (c / 255 for c in rgb)
    return 0.299 * r + 0.587 * g + 0.114 * b


def mix(a, b, t):
    t = max(0.0, min(1.0, t))
    return tuple(round(a[i] + (b[i] - a[i]) * t) for i in range(3))


def is_teal(rgb):
    h, s, v = colorsys.rgb_to_hsv(*(c / 255 for c in rgb))
    return s > 0.18 and v > 0.08 and 0.40 <= h <= 0.58


def brand_pixel(rgb):
    """Converte um tom do verde-azulado do template para a escala grafite → azul → branco."""
    l = lum(rgb)
    if l >= TEAL_L:
        return mix(PRIMARY, (255, 255, 255), (l - TEAL_L) / (1 - TEAL_L) * 0.9)
    return mix(DARK, PRIMARY, (l - DEEP_L) / (TEAL_L - DEEP_L))


def recolor(src, dst):
    im = Image.open(src).convert('RGBA')
    px = im.load()
    for y in range(im.height):
        for x in range(im.width):
            r, g, b, a = px[x, y]
            if a and is_teal((r, g, b)):
                px[x, y] = (*brand_pixel((r, g, b)), a)
    os.makedirs(os.path.dirname(dst), exist_ok=True)
    im.save(dst, optimize=True)
    print('cor  ', os.path.relpath(dst, APP))


def dark_background(src, dst):
    """Fundos escuros com textura (rodapé): mantém a textura e aplica o grafite da marca."""
    im = Image.open(src).convert('RGB')
    gray = ImageOps.grayscale(im)
    lo, hi = gray.getextrema()
    gray = gray.point(lambda v: round((v - lo) / max(1, hi - lo) * 255))
    tinted = ImageOps.colorize(gray, black=DARK, white=(0x2B, 0x31, 0x40))
    tinted.save(dst, quality=88, optimize=True)
    print('fundo', os.path.relpath(dst, APP))


def cover(photo, size):
    im = Image.open(photo).convert('RGB')
    return ImageOps.fit(im, size, Image.LANCZOS, centering=(0.5, 0.5))


def booking_background(src, photo, dst):
    """Fundo da secção de pedidos: lado esquerdo grafite (textura do template), fotografia à direita
    com o mesmo corte diagonal do original (x=1283 no topo, x=1157 na base, para 1920×780)."""
    base = Image.open(src).convert('RGB')
    w, h = base.size
    left = ImageOps.grayscale(base.crop((0, 0, w, h)))
    lo, hi = left.getextrema()
    left = ImageOps.colorize(left.point(lambda v: min(255, v * 3)), black=DARK, white=(0x2B, 0x31, 0x40))
    pic = cover(photo, (w - 1150, h))
    mask = Image.new('L', (w, h), 0)
    ImageDraw.Draw(mask).polygon([(1283, 0), (w, 0), (w, h), (1157, h)], fill=255)
    canvas = left.copy()
    full_pic = Image.new('RGB', (w, h))
    full_pic.paste(pic, (1150, 0))
    canvas.paste(full_pic, (0, 0), mask.filter(ImageFilter.GaussianBlur(0.6)))
    canvas.save(dst, quality=86, optimize=True)
    print('foto ', os.path.relpath(dst, APP))


def main():
    for name in sorted(os.listdir(os.path.join(TEMPLATE, 'icon'))):
        if name.endswith('.png'):
            recolor(os.path.join(TEMPLATE, 'icon', name), os.path.join(OUT, 'icon', name))
    for name in ['transport-shape.png', 'transport-shape-1.png', 'counter-shep-1.png', 'counter-shep-2.png']:
        recolor(os.path.join(TEMPLATE, 'home-1', name), os.path.join(OUT, 'home-1', name))
    recolor(os.path.join(TEMPLATE, 'shep', 'home-2-feature-item-line-shep.png'),
            os.path.join(OUT, 'shep', 'home-2-feature-item-line-shep.png'))
    os.makedirs(os.path.join(OUT, 'inner'), exist_ok=True)
    dark_background(os.path.join(TEMPLATE, 'inner', 'footer-bg.png'), os.path.join(OUT, 'inner', 'footer-bg.jpg'))
    booking_background(os.path.join(TEMPLATE, 'home-1', 'booking-bg.png'),
                       os.path.join(PHOTOS, 'camioes-parque.jpg'),
                       os.path.join(OUT, 'home-1', 'booking-bg.jpg'))


if __name__ == '__main__':
    main()
