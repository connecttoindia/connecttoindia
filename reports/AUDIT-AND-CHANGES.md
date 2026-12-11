# Nav Durga Care Foundation – audit, change summary and open flags
Target domain: https://navdurgacarefoundation.com/  ·  Prepared by Connect To India Pvt. Ltd.

## 1. Deliverables
| File | Purpose |
|---|---|
| `navdurgacarefoundation-site.zip` | Upload-ready site (PHP/Apache, cPanel-compatible) |
| `reports/seo-sheet.csv` / `.json` | Page-by-page sheet: URL, title, description, H1, canonical, robots, indexability, word count (223 URLs) |
| `reports/redirect-map.csv` | 301 map (also encoded in `.htaccess`) |
| `reports/CLAIMS-REGISTER.md` | Claims removed or softened, and items needing your confirmation |
| `build-tools/` | Generators and QA crawler (not part of the upload ZIP) |

## 2. Audit findings on the original site
- Pages included `header.php`, `footer.php`, `product-list.php` as half-pages, publicly reachable; `demo/` also exposed.
- Theme assets loaded from a third-party host (`ctiimg.com`), with jQuery 1.10 over http; missing `/css/style.css`, `color/*`, `images/*`.
- Redirects were 302; the 404 handler was a full URL (soft-404 to the home page).
- Broken internal links (`nasha-mukti-kendra-in-punjab`, `machhiwara-sahib`, `yamunanagar`, others); kupwara canonical literally `PAGE_URL`; J&K canonical pointed to a non-existent URL.
- H1 problems: contaminated with other city names (mullana, rajpura, rampura-phul, rohru), 4 H1s on home, none on contact, Punjab H1 on a J&K article.
- Contact page had no form; forms posted to non-existent `form/process-*.php`.
- Template leftovers: lab "Book appointment" form, osteoporosis blog posts, fabricated stats ("150K tests", "250+ suppliers").
- Titles carried "No. 1 / Govt. Approved / Certified / Best" claims and phone numbers.
- Schema said open 24/7 while the contact page lists limited hours; schema coordinates differ from the map embed; locality Solan vs Parwanoo.
- Budgam, Bandipur, Shopian filed under Himachal Pradesh (they are in J&K).

## 3. What was changed
- **Architecture:** shared includes (`inc/`), data-driven pages (`data/`), tiny page stubs; self-hosted CSS and vanilla JS (no jQuery, no external theme host).
- **Design:** responsive mobile/tablet/desktop layout, mobile bottom call/WhatsApp/enquire bar, accessible nav (keyboard, focus-visible, AA-checked colours), labelled form fields, alt text.
- **Performance:** images 15 MB → 5.8 MB with WebP siblings, width/height set, lazy loading, analytics deferred to window load, gzip and cache headers.
- **SEO:** unique title/description/H1 on every page (0 duplicates), one H1, canonical on every page, Open Graph/Twitter, breadcrumbs + BreadcrumbList, Organization/MedicalBusiness, WebSite, ContactPage, MedicalWebPage, Article JSON-LD built only from visible, verified info; sitemap lists only the 223 canonical 200 URLs; robots.txt reviewed (`/form/` disallowed).
- **Locations:** 200 unique location URLs (duplicates merged by 301); 9 state hubs link to every city; each city page has its own state/district context, distance and direction to the Parwanoo centre, nearby places, rotating treatment links and FAQs. Only Parwanoo is presented as a physical centre; all other pages state clearly that treatment is at Parwanoo and support elsewhere is by phone/WhatsApp.
- **Treatments / guides:** 10 treatment pages and 5 guides rewritten in medically general language (no outcome promises; emergency 112 and Tele-MANAS 14416 pointers).
- **Forms:** new `form/enquiry.php` (validation, honeypot, minimum fill time, per-IP rate limit, same-origin check, mail()).
- **Legal pages:** privacy and terms rewritten as drafts, marked for legal review.
- **.htaccess:** single-hop 301s with absolute targets (http→https, www→non-www, `.php`, `/index`, trailing slash, `-in-` URLs, merged duplicates); real 404/410/403; sensitive folders blocked; `.well-known` preserved.
- Credit "Developed & Managed By Connect To India Pvt. Ltd." kept in the footer.

## 4. Verification performed (local)
- `php -l` on all PHP files: clean.
- Crawl of all 223 sitemap URLs: HTTP 200, canonical = URL, exactly one H1, no duplicate titles/descriptions/H1s, 0 broken internal links; descriptions 70–160 chars.
- Real Apache 2.4 run: every redirect rule tested as a single hop; 404 / 410 / 403 / 200 results as intended; query strings preserved.
- Playwright at 375 / 768 / 1280 px: no horizontal overflow (one 768 px overflow on the Parwanoo page was fixed); console errors limited to external hosts blocked in the sandbox.

## 5. Indexability vs confirmed indexing
- **Technical indexability (verified locally):** all 223 URLs are crawlable, linked from hubs/all-city, in the sitemap, self-canonical, with no noindex.
- **Confirmed indexing: NOT verifiable here.** Needs Google Search Console after deployment (submit sitemap, URL Inspection on key pages). Google may choose not to index near-duplicate location pages.

## 6. Flags – please confirm / needs live server or Search Console
1. **Contact details:** confirm which phone numbers and the email to publish (primary +91 99965 53638; older numbers appear on the contact page only).
2. **Opening hours:** the old site claimed both 24/7 (schema) and limited hours (contact page). Limited hours are shown; hours are omitted from schema until confirmed.
3. **Address / locality:** confirm "Parwanoo" vs "Solan" wording and the correct map pin (schema coordinates were omitted because they conflicted with the map embed).
4. **Other centres:** confirm that Parwanoo is the only physical centre and whether pickup/transport is offered (not claimed).
5. **Location data:** districts, nearby places, coordinates and distances are AI-drafted approximations. `kurali` and `banur` have no district. Please review.
6. **Doorway-page risk:** ~190 near-template city pages (median 6-word similarity 0.39, max about 0.62) can be treated as doorway/thin content. Recommend consolidating further overlapping pages. Already merged by 301: leh-ladakh→leh, kullu-manali→kullu, and the Punjab guide into the Punjab page (its content now sits there). Still separate but closely related: ambala / ambala-cantt, jammu / jammu-kashmir hub, cheeka (Haryana) / cheema (Punjab) — these are different places, kept and adding real local detail (verified helpline, families' FAQs) over time.
7. **Photos:** confirm gallery images are the real centre and that any visible residents consented.
8. **Medical review:** treatment, withdrawal and helpline content needs clinician sign-off.
9. **Legal review:** privacy policy and terms are drafts.
10. **Form delivery:** `mail()` delivery of `form/enquiry.php` is untested; test on the live host (consider SMTP).
11. **Off-topic article:** the drug-allergies guide is kept but is tangential; consider removing or merging.
12. **Removed assets:** unreferenced theme icons/images and `demo/` were not carried over.
13. **Live checks:** HTTPS/www redirects behind the real host, SSL, production response codes, sitemap submission, URL Inspection, Core Web Vitals/PageSpeed.
