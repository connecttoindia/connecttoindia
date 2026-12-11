#!/usr/bin/env python3
"""Image pipeline: copy source images, shrink oversized originals in place (same URLs), add .webp siblings,
and create the social share image + favicons."""
import os, sys, shutil
from PIL import Image
src, dst = sys.argv[1], sys.argv[2]
os.makedirs(dst, exist_ok=True)
SKIP = {'about-2.png','call-2.png','home.png','map.png','whatsapp-2.png','whatsapp-now.png','whatsapp.png','call.png','quickenquiry.png','favicone.png',
        'hs1.png','hs2.png','hs3.png','hp1.jpg','hp2.jpg','hp3.png','p1.png','p2.png','p3.png','p4.png','p5.png','l.jpg','v1.jpg','m-1.jpg','s1.png','s2.png','s3.png','s4.png','logo.png','logo-f.png'}
# (kept out of the package because no page uses them any more; they were theme leftovers/stock art)
MAXW = 1400
for f in sorted(os.listdir(src)):
    if f in SKIP: continue
    p = os.path.join(src, f); out = os.path.join(dst, f)
    base, ext = os.path.splitext(f)
    im = Image.open(p)
    w, h = im.size
    # 1) original-format file, shrunk if oversized
    if w > MAXW:
        im2 = im.resize((MAXW, round(h * MAXW / w)), Image.LANCZOS)
    else:
        im2 = im
    if ext.lower() in ('.jpg', '.jpeg'):
        im2.convert('RGB').save(out, quality=82, optimize=True, progressive=True)
    elif ext.lower() == '.png':
        if im2.mode in ('RGBA', 'LA'): q = im2.convert('RGBA')
        else: q = im2.convert('RGB')
        if os.path.getsize(p) > 200_000:
            q = q.quantize(256, method=Image.FASTOCTREE)
        q.save(out, optimize=True)
    else:
        shutil.copy(p, out)
    # 2) webp sibling for raster images that pages use
    if ext.lower() in ('.jpg', '.jpeg', '.png') and f not in ('nav-logo.png',) and (w > 40):
        wim = im.convert('RGBA') if im.mode in ('RGBA','LA','P') and 'transparency' in im.info or im.mode == 'RGBA' else im.convert('RGB')
        if w > MAXW: wim = wim.resize((MAXW, round(h * MAXW / w)), Image.LANCZOS)
        wim.save(os.path.join(dst, base + '.webp'), quality=80, method=6)
# jpeg extension alias for g*.jpeg handled above ('g5.jpeg' -> 'g5.webp')

# --- Social share image 1200x630 from the brand banner ---
b = Image.open(os.path.join(src, 'banner-2.png')).convert('RGB')
canvas = Image.new('RGB', (1200, 630), (246, 241, 234))
bw = 1200; bh = round(b.height * bw / b.width)
bb = b.resize((bw, bh), Image.LANCZOS)
canvas.paste(bb, (0, (630 - bh) // 2))
canvas.save(os.path.join(dst, 'og-default.jpg'), quality=85, optimize=True, progressive=True)

# --- Favicons from the logo mark (left part of nav-logo.png) ---
logo = Image.open(os.path.join(src, 'nav-logo.png')).convert('RGBA')
mark = logo.crop((0, 0, 84, 70))
def square(img, size, bg=None):
    s = max(img.size); c = Image.new('RGBA', (s, s), bg or (0, 0, 0, 0)); c.paste(img, ((s - img.width)//2, (s - img.height)//2), img)
    return c.resize((size, size), Image.LANCZOS)
square(mark, 32).save(os.path.join(dst, 'favicon-32.png'))
square(mark, 180, (255, 255, 255, 255)).convert('RGB').save(os.path.join(dst, 'apple-touch-icon.png'))
square(mark, 48).save(os.path.join(dst, '..', 'favicon.ico'), sizes=[(16,16),(32,32),(48,48)])
print('done')
