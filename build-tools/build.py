#!/usr/bin/env python3
"""Generate page stubs, .htaccess, robots.txt, sitemap.xml and the redirect map for the NDCF site.
Run from the repo root:  python3 -I build-tools/build.py"""
import os, re, csv, datetime
ROOT = os.path.join(os.path.dirname(os.path.abspath(__file__)), '..', 'navdurgacarefoundation')
ROOT = os.path.abspath(ROOT)
BASE = 'https://navdurgacarefoundation.com'
TODAY = '2026-12-11'

def php_array_keys(path, indent=''):
    return re.findall(r"^" + indent + r"'([a-z0-9-]+)' =>", open(path, encoding='utf-8').read(), re.M)

# remove stubs from any earlier run so the folder only holds current pages
for fn in os.listdir(ROOT):
    fp = os.path.join(ROOT, fn)
    if fn.endswith('.php') and os.path.isfile(fp):
        txt = open(fp, encoding='utf-8', errors='replace').read(400)
        if '$LOC_SLUG' in txt or '$TREATMENT_SLUG' in txt or '$ARTICLE_SLUG' in txt: os.remove(fp)

locs = php_array_keys(os.path.join(ROOT, 'data/locations.php'), '  ')
treat = php_array_keys(os.path.join(ROOT, 'data/treatments.php'))
arts = php_array_keys(os.path.join(ROOT, 'data/articles.php'))

def write(name, text):
    with open(os.path.join(ROOT, name), 'w', encoding='utf-8') as f: f.write(text)

for s in locs:
    write(f'nasha-mukti-kendra-{s}.php', f"<?php\n$LOC_SLUG = '{s}';\nrequire __DIR__ . '/inc/location-page.php';\n")
for s in treat:
    write(f'{s}.php', f"<?php\n$TREATMENT_SLUG = '{s}';\nrequire __DIR__ . '/inc/treatment-page.php';\n")
for s in arts:
    write(f'{s}.php', f"<?php\n$ARTICLE_SLUG = '{s}';\nrequire __DIR__ . '/inc/article-page.php';\n")

# ---------- redirect map (old path -> new path); one hop, absolute canonical target ----------
REDIRECTS = [
 ('/drug-addiction-treatment', '/drug-addiction', 'Existing redirect kept'),
 ('/brown-sugar-addiction-treatment', '/brown-sugar-treatment', 'Existing redirect kept'),
 ('/whitener-de-addiction-treatment', '/whitener-addiction-treatment', 'Existing redirect kept'),
 ('/nasha-mukti-kendra-punjab-9996553638', '/nasha-mukti-kendra-punjab', 'Duplicate of the Punjab page with a phone number in the URL'),
 ('/nasha-mukti-kendra-in-punjab-9996553638', '/nasha-mukti-kendra-punjab', 'Legacy /in- URL (was linked from old pages) to the Punjab page'),
 ('/nasha-mukti-kendra-jammu-and-kashmir-ladakh', '/nasha-mukti-kendra-jammu-kashmir', 'Near-duplicate of the J&K page; Ladakh has its own page'),
 ('/nasha-mukti-kendra-machhiwara-sahib', '/nasha-mukti-kendra-machhiwara', 'Old internal links pointed to a URL that never existed'),
 ('/nasha-mukti-kendra-yamunanagar', '/nasha-mukti-kendra-yamuna-nagar', 'Old internal links pointed to a URL that never existed'),
 ('/100-recovery-nasha-mukti-kendra-in-punjab', '/nasha-mukti-kendra-punjab', 'URL/title promised "100% recovery"; merged into the Punjab page'),
 ('/top-nasha-mukti-kendra-in-punjab-for-alcohol-drug-rehabilitation', '/nasha-mukti-kendra-punjab', 'Near-duplicate Punjab article merged into the Punjab page'),
 ('/trusted-nasha-mukti-kendra-in-jammu-kashmir-for-addiction-recovery', '/nasha-mukti-kendra-jammu-kashmir', 'Copy of the Punjab article with wrong H1; merged into the J&K page'),
 ('/best-nasha-mukti-kendra-in-haryana-for-drug-alcohol-addiction-recovery', '/nasha-mukti-kendra-haryana', 'Overlapping article merged into the Haryana page'),
 ('/blog-nasha-mukti-kendra-in-punjab', '/nasha-mukti-kendra-punjab', 'Guide competed with the Punjab page for the same query; its content now sits on the Punjab page'),
 ('/nasha-mukti-kendra-leh-ladakh', '/nasha-mukti-kendra-leh', 'Duplicate of the Leh page (Ladakh has its own hub)'),
 ('/nasha-mukti-kendra-in-leh-ladakh', '/nasha-mukti-kendra-leh', 'Legacy /in- URL of a merged duplicate'),
 ('/nasha-mukti-kendra-kullu-manali', '/nasha-mukti-kendra-kullu', 'Duplicate of the Kullu page (Manali has its own page)'),
 ('/nasha-mukti-kendra-in-kullu-manali', '/nasha-mukti-kendra-kullu', 'Legacy /in- URL of a merged duplicate'),
 ('/top-10-rehabilitation-centre-in-india-for-nasha-mukti-kendra', '/best-nasha-mukti-kendra-in-india', 'Unverifiable "Top 10" ranking removed; replaced by a criteria guide'),
]
with open(os.path.join(ROOT, '..', 'reports', 'redirect-map.csv'), 'w', newline='') as f:
    w = csv.writer(f); w.writerow(['old_url', 'status', 'new_url', 'reason'])
    for o, n, r in REDIRECTS: w.writerow([BASE + o, 301, BASE + n, r])
    for o, n, r in [('/index.php', '/', 'Duplicate of the home page'), ('/index', '/', 'Duplicate of the home page'), ('/index.html', '/', 'Duplicate of the home page'),
                    ('/<any-page>.php', '/<any-page>', 'Strip .php so only clean URLs exist (was a 302 before)'),
                    ('/nasha-mukti-kendra-in-<name>', '/nasha-mukti-kendra-<name>', 'Existing pattern rule kept, now a direct 301'),
                    ('http://... and www.', 'https://navdurgacarefoundation.com/...', 'One-hop https + non-www (was a 302 before)')]:
        w.writerow([BASE + o if o.startswith('/') else o, 301, BASE + n if n.startswith('/') else n, r])
    for o in ['/header', '/footer', '/product-list']:
        w.writerow([BASE + o, 410, '', 'Template fragments were publicly reachable as half-pages; now Gone'])
    w.writerow([BASE + '/demo/', 410, '', 'Old demo copy of the site removed from the package'])

rules = '\n'.join(
    f"RewriteRule ^{re.escape(o.lstrip('/')).replace(chr(92)+'-', '-')}(\\.php)?/?$ {BASE}{n} [R=301,L,NE]" for o, n, _ in REDIRECTS)

htaccess = f'''# Nav Durga Care Foundation - Apache rules (rewritten during the redesign).
# Every redirect below is a single-hop 301 to the final https://navdurgacarefoundation.com URL.
Options -Indexes -MultiViews
DirectoryIndex index.php index.html
# Real 404 (a local path, NOT a full URL: a full URL turns every 404 into a 302 redirect to the home page).
ErrorDocument 404 /404.php

<IfModule mod_rewrite.c>
RewriteEngine On

# --- 1. Retired / merged URLs (301) ---
{rules}

# --- 2. Template fragments and demo files must not be public ---
RewriteRule ^(header|footer|product-list)(\\.php)?/?$ - [G,L]
RewriteRule ^demo(/|$) - [G,L]
RewriteRule ^(inc|data|build-tools|reports)(/|$) - [F,L]
RewriteRule (^|/)\\.(?!well-known) - [F,L]

# --- 3. Old pattern: /nasha-mukti-kendra-in-<name> -> /nasha-mukti-kendra-<name> ---
RewriteRule ^nasha-mukti-kendra-in-(.+?)(\\.php)?/?$ {BASE}/nasha-mukti-kendra-$1 [R=301,L,NE]

# --- 4. Clean URLs: /page.php -> /page, /index -> / (skip the form endpoint) ---
RewriteCond %{{THE_REQUEST}} \\s/+index(\\.php|\\.html?)?(\\?\\S*)?\\s [NC]
RewriteRule ^index(\\.php|\\.html?)?$ {BASE}/ [R=301,L,NE]
RewriteCond %{{REQUEST_URI}} !^/form/
RewriteCond %{{THE_REQUEST}} \\s/+([^?\\s]+?)\\.php[\\s?]
RewriteRule ^ {BASE}/%1 [R=301,L,NE]

# --- 5. Remove a trailing slash on non-directory URLs ---
RewriteCond %{{REQUEST_FILENAME}} !-d
RewriteRule ^(.+)/$ {BASE}/$1 [R=301,L,NE]

# --- 6. Force https and the non-www host (one hop) ---
RewriteCond %{{HTTPS}} !=on
RewriteCond %{{HTTP:X-Forwarded-Proto}} !=https
RewriteRule ^ {BASE}%{{REQUEST_URI}} [R=301,L,NE]
RewriteCond %{{HTTP_HOST}} ^www\\. [NC]
RewriteRule ^ {BASE}%{{REQUEST_URI}} [R=301,L,NE]

# Old spam/probe pattern kept from the previous configuration.
RewriteCond %{{QUERY_STRING}} (^|&)amp($|&)
RewriteRule ^ - [F,L]

# --- 7. Serve /page from /page.php ---
RewriteCond %{{REQUEST_FILENAME}} !-f
RewriteCond %{{REQUEST_FILENAME}} !-d
RewriteCond %{{REQUEST_FILENAME}}.php -f
RewriteRule ^(.+)$ $1.php [L]
</IfModule>

# --- Compression and caching ---
<IfModule mod_deflate.c>
AddOutputFilterByType DEFLATE text/html text/css application/javascript application/json image/svg+xml text/xml application/xml
</IfModule>
<IfModule mod_expires.c>
ExpiresActive On
ExpiresByType image/webp "access plus 1 year"
ExpiresByType image/jpeg "access plus 1 year"
ExpiresByType image/png "access plus 1 year"
ExpiresByType image/x-icon "access plus 1 year"
ExpiresByType text/css "access plus 1 year"
ExpiresByType application/javascript "access plus 1 year"
</IfModule>
<IfModule mod_headers.c>
Header always set X-Content-Type-Options "nosniff"
Header always set Referrer-Policy "strict-origin-when-cross-origin"
Header always set X-Frame-Options "SAMEORIGIN"
</IfModule>

# Block list carried over from the previous configuration (requires mod_authz_core, Apache 2.4+).
<IfModule mod_authz_core.c>
<RequireAll>
Require all granted
Require not ip 69.49.228.191
</RequireAll>
</IfModule>

<Files 403.shtml>
Require all granted
</Files>

# php -- BEGIN cPanel-generated handler, do not edit
# This domain inherits the "PHP" package.
# php -- END cPanel-generated handler, do not edit
'''
write('.htaccess', htaccess)
write('inc/.htaccess', "Require all denied\n")
write('data/.htaccess', "Require all denied\n")
write('robots.txt', f"User-agent: *\nAllow: /\nDisallow: /form/\n\nSitemap: {BASE}/sitemap.xml\n")

# ---------- sitemap: canonical, indexable, HTTP 200 pages only ----------
static = ['/', '/about-us', '/our-services', '/all-city', '/blog', '/contact-us', '/privacy-policy', '/terms-conditions']
urls = static + ['/' + t for t in treat] + ['/' + a for a in arts] + [f'/nasha-mukti-kendra-{s}' for s in locs]
seen = set(); out = []
for u in urls:
    if u in seen: continue
    seen.add(u); out.append(u)
xml = ['<?xml version="1.0" encoding="UTF-8"?>', '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">']
for u in out:
    loc = BASE + ('/' if u == '/' else u)
    xml.append(f'  <url><loc>{loc}</loc><lastmod>{TODAY}</lastmod></url>')
xml.append('</urlset>')
write('sitemap.xml', '\n'.join(xml) + '\n')
print(len(locs), 'locations,', len(treat), 'treatments,', len(arts), 'articles,', len(out), 'sitemap urls')
