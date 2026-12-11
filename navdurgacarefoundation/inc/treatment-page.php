<?php
/** Renders one treatment page from data/treatments.php. Stub sets $TREATMENT_SLUG. */
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/locations.php';
$all = require __DIR__ . '/../data/treatments.php';
$t = $all[$TREATMENT_SLUG];
$path = '/' . $TREATMENT_SLUG;

page_start([
    'title' => $t['title'], 'desc' => $t['desc'], 'path' => $path,
    'crumbs' => [['Treatments', '/our-services'], [$t['name'], null]],
    'og_image' => $t['img'] && preg_match('/\.(jpg|jpeg)$/i', $t['img']) ? $t['img'] : '/img/og-default.jpg',
    'schema' => [[
        '@type' => 'MedicalWebPage', '@id' => SITE_URL . $path . '#webpage', 'url' => SITE_URL . $path, 'name' => $t['title'],
        'description' => $t['desc'], 'inLanguage' => 'en-IN', 'about' => ['@type' => 'MedicalCondition', 'name' => $t['name']],
        'isPartOf' => ['@id' => SITE_URL . '/#website'], 'publisher' => ['@id' => SITE_URL . '/#organization'],
    ]],
]);
page_hero(h($t['h1']), html_entity_decode(strip_tags($t['lede']), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 'Treatment information');
?>
<div class="wrap layout">
<article class="prose">
  <figure class="figure-hero"><img src="<?= h(preg_replace('/\.(png|jpg|jpeg)$/i', '.webp', $t['img'])) ?>" width="1200" height="520" alt="<?= h($t['alt']) ?>" fetchpriority="high"></figure>
  <?= $t['intro'] ?>
  <?php foreach ($t['sections'] as $s): ?>
    <h2><?= $s[0] ?></h2>
    <?= $s[1] ?>
  <?php endforeach; ?>
  <div class="note">
    <p><strong>Need help now?</strong> Call <a href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= PHONE_PRIMARY_TXT ?></a> or message us on <a href="<?= h(wa_link('Hello, I would like to enquire about ' . strtolower($t['name']) . '.')) ?>" rel="noopener" target="_blank">WhatsApp</a>. In a medical emergency, call <strong>112</strong>.</p>
  </div>
  <h2>Frequently asked questions</h2>
  <div class="faq">
    <?php foreach ($t['faq'] as $i => $f): ?>
      <details<?= $i === 0 ? ' open' : '' ?>><summary><?= $f[0] ?></summary><div><p><?= $f[1] ?></p></div></details>
    <?php endforeach; ?>
  </div>
  <h2>Related information</h2>
  <ul>
    <?php foreach ($t['related'] as $r): ?><li><a href="/<?= h($r) ?>"><?= h($all[$r]['name']) ?></a></li><?php endforeach; ?>
    <li><a href="/all-city">Locations we support</a> (including the <a href="<?= loc_path('parwanoo') ?>">Parwanoo centre</a>)</li>
  </ul>
  <p class="muted"><small>This page offers general information and is not medical advice. A qualified doctor should assess any individual&rsquo;s condition and treatment needs.</small></p>
</article>
<aside class="aside" aria-label="Contact and related links">
  <div class="box call">
    <h2>Talk to our team</h2>
    <p>Confidential guidance for individuals and families.</p>
    <a class="btn btn-primary" href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= icon('phone') ?> <?= PHONE_PRIMARY_TXT ?></a>
    <a class="btn btn-wa" href="<?= h(wa_link('Hello, I would like to enquire about ' . strtolower($t['name']) . '.')) ?>" rel="noopener" target="_blank"><?= icon('whatsapp') ?> WhatsApp us</a>
    <a class="btn btn-ghost" href="#enquiry-side">Send an enquiry</a>
  </div>
  <?php enquiry_form($path, 'Request a call back', 'enquiry-side'); ?>
  <div class="box" style="margin-top:18px">
    <h2>All treatments</h2>
    <ul class="link-list"><?php foreach (NAV_TREATMENTS as $n): ?><li><a href="/<?= h($n[0]) ?>"<?= $n[0] === $TREATMENT_SLUG ? ' aria-current="page"' : '' ?>><?= h($n[1]) ?></a></li><?php endforeach; ?></ul>
  </div>
</aside>
</div>
<?php page_end();
