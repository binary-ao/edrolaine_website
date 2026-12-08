"""Prepara as versões web do logótipo EDROLAINE a partir dos JPEG originais (02_IDENTIDADE).

Não altera formas nem cores: apenas remove o fundo branco (colour-to-alpha, preserva o anti-aliasing),
recorta as margens e gera a variante para fundos escuros (texto grafite -> branco).
Uso: python -I prepare_logos.py <pasta_originais> <pasta_destino>
"""
import sys, os
import numpy as np
from PIL import Image

src, dst = sys.argv[1], sys.argv[2]
os.makedirs(dst, exist_ok=True)

def color_to_alpha(img):
    a = np.asarray(img.convert('RGB')).astype(np.float64)
    # alpha = maior distância ao branco entre os canais
    alpha = np.max(255.0 - a, axis=2)
    alpha[alpha < 6] = 0                      # ruído JPEG no fundo
    safe = np.where(alpha == 0, 1, alpha)
    rgb = 255.0 - (255.0 - a) / safe[..., None] * 255.0
    rgb = np.clip(rgb, 0, 255)
    out = np.dstack([rgb, alpha]).astype(np.uint8)
    return Image.fromarray(out, 'RGBA')

def trim(img, pad=4):
    bbox = img.getchannel('A').point(lambda v: 255 if v > 20 else 0).getbbox()
    img = img.crop(bbox)
    canvas = Image.new('RGBA', (img.width + pad * 2, img.height + pad * 2), (0, 0, 0, 0))
    canvas.paste(img, (pad, pad))
    return canvas

def light_variant(img):
    """Texto grafite (baixa saturação, escuro) -> branco; azul e vermelho mantêm-se."""
    a = np.asarray(img).astype(np.int32)
    r, g, b, al = a[..., 0], a[..., 1], a[..., 2], a[..., 3]
    mx = np.maximum(np.maximum(r, g), b); mn = np.minimum(np.minimum(r, g), b)
    neutral = (mx - mn) < 40
    a[neutral, 0] = 255; a[neutral, 1] = 255; a[neutral, 2] = 255
    return Image.fromarray(a.astype(np.uint8), 'RGBA')

def save(img, name, width=None):
    if width and img.width > width:
        img = img.resize((width, round(img.height * width / img.width)), Image.LANCZOS)
    img.save(os.path.join(dst, name), optimize=True)
    print(name, img.size)

vert = trim(color_to_alpha(Image.open(os.path.join(src, 'logo-oficial-edrolaine.jpeg'))))
horiz = trim(color_to_alpha(Image.open(os.path.join(src, 'logo-horizontal-edrolaine.jpeg'))))

save(horiz, 'logo-edrolaine.png', 900)
save(light_variant(horiz), 'logo-edrolaine-claro.png', 900)
save(vert, 'logo-edrolaine-vertical.png', 800)
save(light_variant(vert), 'logo-edrolaine-vertical-claro.png', 800)

# Símbolo: parte superior do logótipo vertical (acima do texto "EDROLAINE").
full = color_to_alpha(Image.open(os.path.join(src, 'logo-oficial-edrolaine.jpeg')))
symbol = trim(full.crop((300, 40, 980, 540)), pad=0)
side = max(symbol.size) + 24
sq = Image.new('RGBA', (side, side), (0, 0, 0, 0))
sq.paste(symbol, ((side - symbol.width) // 2, (side - symbol.height) // 2))
save(sq, 'simbolo-edrolaine.png', 512)

# Favicons (símbolo em fundo transparente; apple-touch com fundo branco).
pub = sys.argv[3]
for size, name in [(32, 'favicon-32.png'), (192, 'icon-192.png'), (512, 'icon-512.png')]:
    sq.resize((size, size), Image.LANCZOS).save(os.path.join(pub, name), optimize=True)
apple = Image.new('RGBA', (180, 180), (255, 255, 255, 255))
s = sq.resize((156, 156), Image.LANCZOS); apple.alpha_composite(s, (12, 12))
apple.convert('RGB').save(os.path.join(pub, 'apple-touch-icon.png'), optimize=True)
sq.save(os.path.join(pub, 'favicon.ico'), sizes=[(16, 16), (32, 32), (48, 48)])
print('favicons ok')
