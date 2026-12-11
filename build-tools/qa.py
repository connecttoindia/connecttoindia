#!/usr/bin/env python3
"""Crawl a running copy of the site (default http://127.0.0.1:8099), check every sitemap URL and internal link,
and write the page-by-page SEO sheet. Usage: qa.py BASE OUTDIR"""
import sys, re, csv, json, html, urllib.request, urllib.error, collections, itertools, os
BASE = sys.argv[1].rstrip('/'); OUT = sys.argv[2]
CANON = 'https://navdurgacarefoundation.com'
def get(u):
    try:
        r = urllib.request.urlopen(urllib.request.Request(u, headers={'User-Agent': 'qa'}), timeout=20)
        return r.status, r.read().decode('utf-8', 'replace'), r.geturl()
    except urllib.error.HTTPError as e:
        return e.code, e.read().decode('utf-8', 'replace'), u
sm = get(BASE + '/sitemap.xml')[1]
urls = re.findall(r'<loc>([^<]+)</loc>', sm)
rows = []; link_targets = collections.defaultdict(set); problems = []
texts = {}
for cu in urls:
    path = cu.replace(CANON, '') or '/'
    st, body, _ = get(BASE + path)
    g = lambda p: (re.search(p, body, re.S | re.I) or [None, ''])[1].strip()
    title = html.unescape(g(r'<title>(.*?)</title>')); desc = html.unescape(g(r'<meta name="description" content="(.*?)"'))
    canon = g(r'<link rel="canonical" href="(.*?)"'); robots = g(r'<meta name="robots" content="(.*?)"')
    h1s = re.findall(r'<h1[^>]*>(.*?)</h1>', body, re.S)
    h1 = html.unescape(re.sub(r'<[^>]+>', '', h1s[0])).strip() if h1s else ''
    main = re.search(r'<article.*?</article>', body, re.S) or re.search(r'<main.*?</main>', body, re.S); m = main.group(0) if main else body
    txt = re.sub(r'\s+', ' ', html.unescape(re.sub(r'<[^>]+>', ' ', re.sub(r'<(script|style).*?</\1>', '', m, flags=re.S))))
    texts[path] = txt
    rows.append(dict(url=cu, status=st, title=title, tlen=len(title), desc=desc, dlen=len(desc), h1=h1, h1count=len(h1s), canonical=canon,
                     robots=robots, indexable='yes' if st == 200 and 'noindex' not in robots and canon == cu else 'NO', words=len(txt.split())))
    if st != 200: problems.append(f'{cu} -> HTTP {st}')
    if canon != cu: problems.append(f'{cu} canonical mismatch: {canon}')
    if len(h1s) != 1: problems.append(f'{cu} has {len(h1s)} H1')
    for a in re.findall(r'(?:href|src)="([^"#]+)', body):
        if a.startswith(('mailto:', 'tel:', 'http')) and not a.startswith(CANON): continue
        a = a.replace(CANON, '')
        if a.startswith('/') : link_targets[a.split('?')[0]].add(path)
# unique-ness checks
for key in ('title', 'desc', 'h1'):
    c = collections.Counter(r[key] for r in rows)
    for k, v in c.items():
        if v > 1: problems.append(f'duplicate {key} x{v}: {k[:80]}')
for r in rows:
    if r['tlen'] > 65: problems.append(f"{r['url']} title {r['tlen']} chars")
    if r['dlen'] > 165 or r['dlen'] < 70: problems.append(f"{r['url']} description {r['dlen']} chars")
# link targets
bad = []
for t, srcs in sorted(link_targets.items()):
    if t == '/form/enquiry.php': continue
    st, _, _ = get(BASE + t)
    if st != 200: bad.append((t, st, sorted(srcs)[:3]))
print('pages', len(rows), 'problems', len(problems)); print('\n'.join(problems[:60]))
print('broken internal link targets', len(bad));
for b in bad[:30]: print(b)
# shingle similarity among location pages
def sh(t): w = t.lower().split(); return {' '.join(w[i:i+6]) for i in range(len(w) - 5)}
locs = {p: sh(t) for p, t in texts.items() if p.startswith('/nasha-mukti-kendra-')}
worst = []
ks = list(locs)
import random; random.seed(1)
pairs = random.sample(list(itertools.combinations(ks, 2)), 3000)
for a, b in pairs:
    j = len(locs[a] & locs[b]) / max(1, len(locs[a] | locs[b])); worst.append((j, a, b))
worst.sort(reverse=True)
print('max jaccard (6-word shingles) among sampled location pairs:', [(round(j, 2), a[20:], b[20:]) for j, a, b in worst[:3]], 'median', round(sorted(w[0] for w in worst)[len(worst)//2], 2))
os.makedirs(OUT, exist_ok=True)
with open(os.path.join(OUT, 'seo-sheet.csv'), 'w', newline='', encoding='utf-8') as f:
    w = csv.writer(f); w.writerow(['URL', 'HTTP status (local test)', 'Title tag', 'Title chars', 'Meta description', 'Description chars', 'H1', 'Canonical URL', 'Meta robots', 'Intended indexability', 'Words in main content'])
    for r in rows: w.writerow([r['url'], r['status'], r['title'], r['tlen'], r['desc'], r['dlen'], r['h1'], r['canonical'], r['robots'], 'Index' if r['indexable'] == 'yes' else 'CHECK', r['words']])
json.dump(rows, open(os.path.join(OUT, 'seo-sheet.json'), 'w'), indent=1)
