<?php
require_once __DIR__ . '/inc/layout.php';
$all = require __DIR__ . '/data/articles.php';
page_start([
    'title' => 'Guides on Addiction Recovery & De-Addiction Care | NDCF',
    'desc' => 'Plain-language guides from Nav Durga Care Foundation: how to find a Nasha Mukti Kendra, how to choose a centre, overcoming alcoholism and quitting drugs safely.',
    'path' => '/blog', 'crumbs' => [['Guides', null]],
]);
page_hero('Guides on Addiction Recovery', 'Plain-language information for individuals and families who are looking for de-addiction support, written without hype or promises.', 'Guides & articles');
?>
<section class="section"><div class="wrap">
  <div class="cards">
  <?php foreach ($all as $slug => $a): ?>
    <article class="card">
      <img src="<?= h(preg_replace('/\.(png|jpe?g)$/i', '.webp', $a['img'])) ?>" width="650" height="400" loading="lazy" alt="<?= h($a['alt']) ?>">
      <div class="card-body"><h2 style="font-size:1.1rem;margin:0"><a href="/<?= h($slug) ?>" style="color:var(--navy);text-decoration:none"><?= h($a['h1']) ?></a></h2>
      <p><?= h($a['card']) ?></p><span class="more">Read the guide <?= icon('arrow') ?></span></div>
    </article>
  <?php endforeach; ?>
  </div>
</div></section>
<?php page_end();
