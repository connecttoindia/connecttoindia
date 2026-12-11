# Go-live guide – navdurgacarefoundation.com
Package: `navdurgacarefoundation-site.zip` (upload-ready, Apache + PHP 7.4+/8.x, cPanel compatible)

## Upload
1. cPanel → File Manager → `public_html` (back up and clear the old site first, keep `.well-known` if present).
2. Upload the ZIP, **Extract** in `public_html`, delete the ZIP. Enable "show hidden files" – `.htaccess` must be present.
3. Make sure SSL (AutoSSL / Let's Encrypt) is active for navdurgacarefoundation.com. The .htaccess forces https and non-www.
4. Test: https://navdurgacarefoundation.com/ , /sitemap.xml , /robots.txt , /nasha-mukti-kendra-punjab , /contact-us (send a test enquiry; mail goes to the email set in `inc/config.php`).
5. If the form mail does not arrive, ask the host to enable PHP `mail()` or tell us to switch to SMTP.

## Search Console (needed for indexing – cannot be done from here)
1. Add the https://navdurgacarefoundation.com property (Domain verification via DNS is best).
2. Sitemaps → submit `https://navdurgacarefoundation.com/sitemap.xml`.
3. URL Inspection → "Request indexing" for: home, /nasha-mukti-kendra-punjab, haryana, himachal-pradesh, chandigarh, jammu-kashmir, /nasha-mukti-kendra-parwanoo, /contact-us, then top cities (Ludhiana, Amritsar, Jalandhar, Patiala, Bathinda, Barnala, Mohali, Ambala).
4. Do the same in Bing Webmaster Tools. Watch Pages → Indexing for 4–8 weeks.

## Google Business Profile (biggest local-ranking lever)
Verify a profile for the Parwanoo centre, with the exact same name/address/phone as the site, real photos, hours and reviews from genuine clients. Link it to the home page.

## Ranking-support checklist
Use the same name/address/phone everywhere (listings, social). Earn genuine links (local directories, health/NGO listings, news). Add real local details and FAQs to the highest-priority city pages over time. Keep content medically accurate and free of guarantees. Rankings cannot be guaranteed; expect weeks to months.

## Before launch – confirm (see AUDIT-AND-CHANGES.md)
Phone numbers/email/hours, address wording, gallery photo consent, medical and legal review of text.
