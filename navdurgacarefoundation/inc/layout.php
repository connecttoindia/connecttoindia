<?php
/**
 * Shared page shell: <head>, header, breadcrumb, footer, schema.
 * Usage in a page:
 *   require __DIR__ . '/inc/layout.php';
 *   page_start([...meta...]);   // outputs everything up to <main>
 *   ... page body ...
 *   page_end();                 // outputs footer + scripts
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../data/nav.php';

function asset(string $path): string {
    $file = __DIR__ . '/..' . $path;
    $v = is_file($file) ? filemtime($file) : 1;
    return $path . '?v=' . $v;
}

function icon(string $name, string $class = 'i'): string {
    return '<svg class="' . $class . '" aria-hidden="true" focusable="false"><use href="#i-' . $name . '"></use></svg>';
}

function org_schema(): array {
    return [
        '@type' => 'MedicalBusiness',
        '@id' => SITE_URL . '/#organization',
        'name' => SITE_NAME,
        'url' => SITE_URL . '/',
        'logo' => SITE_URL . '/img/nav-logo.png',
        'image' => SITE_URL . '/img/og-default.jpg',
        'telephone' => PHONE_PRIMARY_TEL,
        'email' => EMAIL,
        'description' => 'Residential de-addiction and rehabilitation centre in Parwanoo, Himachal Pradesh, supporting individuals and families from Punjab, Haryana, Himachal Pradesh, Jammu & Kashmir, Chandigarh and nearby regions.',
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => CENTRE_STREET,
            'addressLocality' => CENTRE_LOCALITY,
            'addressRegion' => CENTRE_STATE,
            'postalCode' => CENTRE_PIN,
            'addressCountry' => 'IN',
        ],
        'hasMap' => CENTRE_MAP_URL,
        'areaServed' => array_map(fn($n) => ['@type' => 'AdministrativeArea', 'name' => $n],
            ['Punjab', 'Haryana', 'Himachal Pradesh', 'Jammu and Kashmir', 'Ladakh', 'Chandigarh', 'Uttarakhand', 'Rajasthan', 'Uttar Pradesh']),
    ];
}

/**
 * @param array $p keys: title, desc, path, robots, og_image, crumbs (list of [label, path|null]), schema (extra nodes), body_class
 */
function page_start(array $p): void {
    global $PAGE;
    $PAGE = $p;
    $path = $p['path'] ?? '/';
    $canonical = SITE_URL . ($path === '/' ? '/' : $path);
    $robots = $p['robots'] ?? 'index, follow, max-image-preview:large';
    $og = $p['og_image'] ?? DEFAULT_OG_IMAGE;
    $ogAbs = (str_starts_with($og, 'http') ? $og : SITE_URL . $og);
    $title = $p['title'];
    $desc = $p['desc'];

    // JSON-LD graph
    $graph = [org_schema(), [
        '@type' => 'WebSite', '@id' => SITE_URL . '/#website', 'url' => SITE_URL . '/', 'name' => SITE_NAME,
        'publisher' => ['@id' => SITE_URL . '/#organization'], 'inLanguage' => 'en-IN',
    ]];
    $crumbs = $p['crumbs'] ?? [];
    if ($crumbs) {
        $items = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/']];
        $pos = 2;
        $last = count($crumbs) - 1;
        foreach ($crumbs as $i => $c) {
            $it = ['@type' => 'ListItem', 'position' => $pos++, 'name' => $c[0]];
            $it['item'] = ($i === $last || empty($c[1])) ? $canonical : SITE_URL . $c[1];
            $items[] = $it;
        }
        $graph[] = ['@type' => 'BreadcrumbList', '@id' => $canonical . '#breadcrumb', 'itemListElement' => $items];
    }
    foreach ($p['schema'] ?? [] as $node) { $graph[] = $node; }
    $ld = json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    header('Content-Type: text/html; charset=utf-8');
    if (!empty($p['status'])) { http_response_code((int)$p['status']); }
    ?>
<!doctype html>
<html lang="en-IN" class="no-js">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($title) ?></title>
<meta name="description" content="<?= h($desc) ?>">
<link rel="canonical" href="<?= h($canonical) ?>">
<meta name="robots" content="<?= h($robots) ?>">
<meta name="theme-color" content="#1d2b4f">
<meta name="format-detection" content="telephone=no">
<meta property="og:type" content="<?= h($p['og_type'] ?? 'website') ?>">
<meta property="og:title" content="<?= h($title) ?>">
<meta property="og:description" content="<?= h($desc) ?>">
<meta property="og:url" content="<?= h($canonical) ?>">
<meta property="og:site_name" content="<?= h(SITE_NAME) ?>">
<meta property="og:image" content="<?= h($ogAbs) ?>">
<meta property="og:locale" content="en_IN">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= h($title) ?>">
<meta name="twitter:description" content="<?= h($desc) ?>">
<meta name="twitter:image" content="<?= h($ogAbs) ?>">
<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="/img/favicon-32.png">
<link rel="apple-touch-icon" href="/img/apple-touch-icon.png">
<?php if (!empty($p['preload'])): ?><link rel="preload" as="image" href="<?= h($p['preload']) ?>" fetchpriority="high"><?php endif; ?>
<link rel="stylesheet" href="<?= h(asset('/assets/css/site.css')) ?>">
<script>document.documentElement.className='js';</script>
<script type="application/ld+json"><?= $ld ?></script>
</head>
<body class="<?= h($p['body_class'] ?? '') ?>">
<a class="skip-link" href="#main">Skip to main content</a>
<svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">
  <symbol id="i-phone" viewBox="0 0 24 24"><path fill="currentColor" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z"/></symbol>
  <symbol id="i-whatsapp" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.15l-.3-.18-3 .78.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.25-.12-1.46-.72-1.7-.8-.22-.09-.4-.12-.56.12s-.64.8-.78.97-.29.18-.54.06a6.7 6.7 0 0 1-3.3-2.9c-.25-.43.25-.4.72-1.33.08-.16.04-.3-.02-.42s-.56-1.35-.76-1.85c-.2-.48-.4-.42-.56-.43h-.47a.9.9 0 0 0-.65.3 2.7 2.7 0 0 0-.85 2c0 1.2.87 2.35 1 2.5.12.17 1.72 2.62 4.15 3.67 1.54.66 2.14.72 2.9.6.46-.07 1.46-.6 1.66-1.17s.2-1.07.14-1.17-.22-.17-.47-.3z"/></symbol>
  <symbol id="i-mail" viewBox="0 0 24 24"><path fill="currentColor" d="M3 5h18a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1zm9 7.2L4.6 7H4v.2l8 5.6 8-5.6V7h-.6zM4 17h16V9.6l-8 5.6-8-5.6z"/></symbol>
  <symbol id="i-pin" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2a7 7 0 0 0-7 7c0 5 7 13 7 13s7-8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/></symbol>
  <symbol id="i-clock" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm.5 5v5.2l4 2.4-.8 1.3-4.7-2.8V7z"/></symbol>
  <symbol id="i-menu" viewBox="0 0 24 24"><path fill="currentColor" d="M3 6h18v2H3zm0 5h18v2H3zm0 5h18v2H3z"/></symbol>
  <symbol id="i-close" viewBox="0 0 24 24"><path fill="currentColor" d="M5.7 4.3 12 10.6l6.3-6.3 1.4 1.4-6.3 6.3 6.3 6.3-1.4 1.4-6.3-6.3-6.3 6.3-1.4-1.4 6.3-6.3-6.3-6.3z"/></symbol>
  <symbol id="i-chev" viewBox="0 0 24 24"><path fill="currentColor" d="M7 9.5 12 14.5 17 9.5l1.4 1.4L12 17.3 5.6 10.9z"/></symbol>
  <symbol id="i-check" viewBox="0 0 24 24"><path fill="currentColor" d="M9.5 16.2 5.3 12l-1.4 1.4 5.6 5.6L20.6 7.9l-1.4-1.4z"/></symbol>
  <symbol id="i-arrow" viewBox="0 0 24 24"><path fill="currentColor" d="M13 5l7 7-7 7-1.4-1.4L16.2 13H4v-2h12.2l-4.6-4.6z"/></symbol>
  <symbol id="i-heart" viewBox="0 0 24 24"><path fill="currentColor" d="M12 21s-8-5.3-8-11a4.7 4.7 0 0 1 8-3.3A4.7 4.7 0 0 1 20 10c0 5.7-8 11-8 11z"/></symbol>
</svg>

<header class="site-header">
  <div class="topbar">
    <div class="wrap topbar-in">
      <p class="topbar-note">Confidential enquiries for individuals and families</p>
      <p class="topbar-links">
        <a href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= icon('phone') ?><span><?= PHONE_PRIMARY_TXT ?></span></a>
        <a href="tel:<?= PHONE_SECOND_TEL ?>"><?= icon('phone') ?><span><?= PHONE_SECOND_TXT ?></span></a>
        <a href="mailto:<?= EMAIL ?>"><?= icon('mail') ?><span><?= EMAIL ?></span></a>
      </p>
    </div>
  </div>
  <div class="wrap mainbar">
    <a class="brand" href="/" aria-label="<?= h(SITE_NAME) ?> - home"><img src="/img/nav-logo.png" width="252" height="70" alt="<?= h(SITE_NAME) ?> logo"></a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav"><?= icon('menu') ?><span class="sr-only">Menu</span></button>
    <nav id="site-nav" class="site-nav" aria-label="Main">
      <ul>
        <li><a href="/">Home</a></li>
        <li><a href="/about-us">About</a></li>
        <li class="has-sub">
          <a href="/our-services">Treatments</a>
          <button class="sub-toggle" type="button" aria-expanded="false" aria-label="Show treatment pages"><?= icon('chev') ?></button>
          <ul class="sub">
            <?php foreach (NAV_TREATMENTS as $t): ?><li><a href="/<?= h($t[0]) ?>"><?= h($t[1]) ?></a></li><?php endforeach; ?>
          </ul>
        </li>
        <li class="has-sub">
          <a href="/all-city">Locations</a>
          <button class="sub-toggle" type="button" aria-expanded="false" aria-label="Show location pages"><?= icon('chev') ?></button>
          <ul class="sub sub-cols">
            <?php foreach (NAV_STATES as $s): ?><li><a href="/<?= h($s[0]) ?>"><?= h($s[1]) ?></a></li><?php endforeach; ?>
            <li class="sub-all"><a href="/all-city">All locations A-Z</a></li>
          </ul>
        </li>
        <li><a href="/blog">Guides</a></li>
        <li><a href="/contact-us">Contact</a></li>
        <li class="nav-cta"><a class="btn btn-primary" href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= icon('phone') ?> Call now</a></li>
      </ul>
    </nav>
  </div>
</header>
<?php
    if ($crumbs) {
        echo '<nav class="breadcrumbs" aria-label="Breadcrumb"><div class="wrap"><ol>';
        echo '<li><a href="/">Home</a></li>';
        $n = count($crumbs);
        foreach ($crumbs as $i => $c) {
            if ($i === $n - 1 || empty($c[1])) {
                echo '<li aria-current="page">' . h($c[0]) . '</li>';
            } else {
                echo '<li><a href="' . h($c[1]) . '">' . h($c[0]) . '</a></li>';
            }
        }
        echo '</ol></div></nav>';
    }
    echo "<main id=\"main\">\n";
}

/** Compact page title band. $lede is plain text. */
function page_hero(string $h1, string $lede = '', string $eyebrow = ''): void {
    echo '<section class="page-hero"><div class="wrap">';
    if ($eyebrow !== '') echo '<p class="eyebrow">' . h($eyebrow) . '</p>';
    echo '<h1>' . $h1 . '</h1>';
    if ($lede !== '') echo '<p class="lede">' . h($lede) . '</p>';
    echo '<p class="hero-actions">'
        . '<a class="btn btn-primary" href="tel:' . PHONE_PRIMARY_TEL . '">' . icon('phone') . ' Call ' . PHONE_PRIMARY_TXT . '</a>'
        . '<a class="btn btn-wa" href="' . h(wa_link('Hello, I would like to enquire about treatment.')) . '" rel="noopener" target="_blank">' . icon('whatsapp') . ' WhatsApp</a>'
        . '<a class="btn btn-ghost" href="/contact-us#enquiry">Send an enquiry</a>'
        . '</p>';
    echo '</div></section>';
}

/** Reusable short enquiry form. $ctx is stored with the enquiry (page / location). */
function enquiry_form(string $ctx = '', string $heading = 'Request a call back', string $id = 'enquiry'): void {
    static $n = 0; $n++;
    $fid = $id . ($n > 1 ? "-$n" : '');
    ?>
<section class="enquiry-card" id="<?= h($fid) ?>" aria-labelledby="<?= h($fid) ?>-h">
  <h2 id="<?= h($fid) ?>-h"><?= h($heading) ?></h2>
  <p class="muted">Share a few details and our team will call you back. Please do not include sensitive medical history here.</p>
  <form class="enquiry-form" method="post" action="/form/enquiry.php" novalidate>
    <div class="field">
      <label for="<?= h($fid) ?>-name">Your name <span class="req" aria-hidden="true">*</span></label>
      <input id="<?= h($fid) ?>-name" name="name" type="text" autocomplete="name" required minlength="2" maxlength="80">
    </div>
    <div class="field">
      <label for="<?= h($fid) ?>-phone">Phone number <span class="req" aria-hidden="true">*</span></label>
      <input id="<?= h($fid) ?>-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" required pattern="[0-9+()\-\s]{8,18}" maxlength="18" aria-describedby="<?= h($fid) ?>-phone-h">
      <small id="<?= h($fid) ?>-phone-h" class="muted">We will only use this to call you back.</small>
    </div>
    <div class="field">
      <label for="<?= h($fid) ?>-city">City or town</label>
      <input id="<?= h($fid) ?>-city" name="city" type="text" autocomplete="address-level2" maxlength="80">
    </div>
    <div class="field">
      <label for="<?= h($fid) ?>-for">Who needs support?</label>
      <select id="<?= h($fid) ?>-for" name="for">
        <option value="">Select (optional)</option>
        <option>Myself</option>
        <option>A family member</option>
        <option>A friend</option>
      </select>
    </div>
    <div class="field field-wide">
      <label for="<?= h($fid) ?>-msg">How can we help?</label>
      <textarea id="<?= h($fid) ?>-msg" name="message" rows="3" maxlength="800"></textarea>
    </div>
    <div class="hp" aria-hidden="true"><label>Leave this field empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
    <input type="hidden" name="ctx" value="<?= h($ctx) ?>">
    <input type="hidden" name="ts" value="<?= time() ?>">
    <p class="consent"><small>By sending this form you agree to be contacted about your enquiry. See our <a href="/privacy-policy">Privacy Policy</a>.</small></p>
    <button class="btn btn-primary" type="submit">Request call back</button>
    <p class="form-status" role="status" aria-live="polite"></p>
  </form>
</section>
<?php
}

function page_end(): void {
    $tels = PHONE_PRIMARY_TEL;
    ?>
</main>
<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="f-col f-about">
      <img src="/img/nav-logo.png" width="252" height="70" alt="<?= h(SITE_NAME) ?>" loading="lazy" class="f-logo">
      <p>Residential de-addiction and rehabilitation support for individuals and families, with counselling, structured routines and family involvement.</p>
      <p class="f-small">Website developed &amp; managed by <a href="https://connecttoindia.com/" rel="noopener">Connect To India Pvt. Ltd.</a></p>
    </div>
    <div class="f-col">
      <h2 class="f-h">Treatments</h2>
      <ul><?php foreach (NAV_TREATMENTS as $t): ?><li><a href="/<?= h($t[0]) ?>"><?= h($t[1]) ?></a></li><?php endforeach; ?></ul>
    </div>
    <div class="f-col">
      <h2 class="f-h">Locations we support</h2>
      <ul><?php foreach (NAV_STATES as $s): ?><li><a href="/<?= h($s[0]) ?>"><?= h($s[1]) ?></a></li><?php endforeach; ?>
      <li><a href="/all-city">All locations A-Z</a></li></ul>
      <h2 class="f-h f-h2">Company</h2>
      <ul>
        <li><a href="/about-us">About us</a></li>
        <li><a href="/blog">Guides &amp; articles</a></li>
        <li><a href="/contact-us">Contact</a></li>
        <li><a href="/privacy-policy">Privacy policy</a></li>
        <li><a href="/terms-conditions">Terms &amp; conditions</a></li>
      </ul>
    </div>
    <div class="f-col f-contact">
      <h2 class="f-h">Contact</h2>
      <address>
        <p><?= icon('pin') ?><span><?= h(centre_address_line()) ?></span></p>
        <p><?= icon('phone') ?><span><a href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= PHONE_PRIMARY_TXT ?></a><br><a href="tel:<?= PHONE_SECOND_TEL ?>"><?= PHONE_SECOND_TXT ?></a></span></p>
        <p><?= icon('mail') ?><span><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></span></p>
      </address>
      <p><a class="btn btn-wa btn-sm" href="<?= h(wa_link('Hello, I would like to enquire about treatment.')) ?>" rel="noopener" target="_blank"><?= icon('whatsapp') ?> Chat on WhatsApp</a></p>
    </div>
  </div>
  <div class="wrap f-legal">
    <p>&copy; <?= date('Y') ?> <?= h(SITE_NAME) ?>. All rights reserved.</p>
    <p class="f-small">This website offers general information and is not a substitute for professional medical advice. In an emergency, call 112.</p>
  </div>
</footer>

<div class="action-bar" role="group" aria-label="Quick contact">
  <a href="tel:<?= $tels ?>"><?= icon('phone') ?><span>Call</span></a>
  <a href="<?= h(wa_link('Hello, I would like to enquire about treatment.')) ?>" rel="noopener" target="_blank"><?= icon('whatsapp') ?><span>WhatsApp</span></a>
  <a href="/contact-us#enquiry"><?= icon('mail') ?><span>Enquire</span></a>
</div>

<script src="<?= h(asset('/assets/js/site.js')) ?>" defer></script>
<script>
// Analytics is loaded after the page is interactive so it never blocks rendering.
window.addEventListener('load', function () {
  var s = document.createElement('script'); s.async = true;
  s.src = 'https://www.googletagmanager.com/gtag/js?id=<?= GA_ID ?>';
  document.head.appendChild(s);
  window.dataLayer = window.dataLayer || [];
  function gtag(){ dataLayer.push(arguments); }
  gtag('js', new Date()); gtag('config', '<?= GA_ID ?>');
});
</script>
</body>
</html>
<?php
}
