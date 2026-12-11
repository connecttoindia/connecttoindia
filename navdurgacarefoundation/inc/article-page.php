<?php
/** Renders one article from data/articles.php. Stub sets $ARTICLE_SLUG. */
require_once __DIR__ . '/layout.php';
$all = require __DIR__ . '/../data/articles.php';
$a = $all[$ARTICLE_SLUG];
$path = '/' . $ARTICLE_SLUG;
page_start([
    'title' => $a['title'], 'desc' => $a['desc'], 'path' => $path, 'og_type' => 'article',
    'crumbs' => [['Guides', '/blog'], [$a['h1'], null]],
    'og_image' => preg_match('/\.jpe?g$/i', $a['img']) ? $a['img'] : '/img/og-default.jpg',
    'schema' => [[
        '@type' => 'Article', '@id' => SITE_URL . $path . '#article', 'headline' => $a['h1'], 'description' => $a['desc'],
        'mainEntityOfPage' => SITE_URL . $path, 'inLanguage' => 'en-IN',
        'image' => SITE_URL . (preg_match('/\.jpe?g$/i', $a['img']) ? $a['img'] : '/img/og-default.jpg'),
        'author' => ['@id' => SITE_URL . '/#organization'], 'publisher' => ['@id' => SITE_URL . '/#organization'],
    ]],
]);
page_hero($a['h1'], html_entity_decode(strip_tags($a['lede']), ENT_QUOTES | ENT_HTML5, 'UTF-8'), 'Guide');
?>
<div class="wrap layout">
<article class="prose">
  <figure class="figure-hero"><img src="<?= h(preg_replace('/\.(png|jpe?g)$/i', '.webp', $a['img'])) ?>" width="1200" height="520" alt="<?= h($a['alt']) ?>" fetchpriority="high"></figure>
  <?= $a['body'] ?>
  <p class="muted"><small>This guide offers general information and is not medical advice. Please consult a qualified doctor about any individual&rsquo;s condition.</small></p>
</article>
<aside class="aside" aria-label="Contact and related links">
  <div class="box call">
    <h2>Talk to our team</h2>
    <p>Confidential guidance for individuals and families.</p>
    <a class="btn btn-primary" href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= icon('phone') ?> <?= PHONE_PRIMARY_TXT ?></a>
    <a class="btn btn-wa" href="<?= h(wa_link('Hello, I read your guide and would like to speak to your team.')) ?>" rel="noopener" target="_blank"><?= icon('whatsapp') ?> WhatsApp us</a>
  </div>
  <div class="box">
    <h2>More guides</h2>
    <ul class="link-list"><?php foreach ($all as $s => $o): if ($s === $ARTICLE_SLUG) continue; ?><li><a href="/<?= h($s) ?>"><?= h($o['h1']) ?></a></li><?php endforeach; ?></ul>
  </div>
  <div class="box">
    <h2>Treatments</h2>
    <ul class="link-list"><?php foreach (array_slice(NAV_TREATMENTS, 0, 5) as $t): ?><li><a href="/<?= h($t[0]) ?>"><?= h($t[1]) ?></a></li><?php endforeach; ?><li><a href="/our-services">All treatments</a></li></ul>
  </div>
</aside>
</div>
<?php page_end();
