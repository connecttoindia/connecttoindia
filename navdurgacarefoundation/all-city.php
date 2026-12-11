<?php
require_once __DIR__ . '/inc/layout.php';
require_once __DIR__ . '/inc/locations.php';
page_start([
    'title' => 'Nasha Mukti Kendra Locations We Support | NDCF',
    'desc' => 'Find Nasha Mukti Kendra information for your town. Nav Durga Care Foundation supports families across Punjab, Haryana, Himachal Pradesh, J&K and Chandigarh.',
    'path' => '/all-city', 'crumbs' => [['Locations', null]],
]);
page_hero('Nasha Mukti Kendra Locations We Support', 'Treatment takes place at our residential centre in Parwanoo, Himachal Pradesh. Families from the places below contact us for guidance and admission support.', 'Locations');
$byState = [];
foreach (locations() as $slug => $r) { if ($r[3] === 'place') $byState[$r[1]][$slug] = $r[0]; }
?>
<section class="section"><div class="wrap">
  <p><a href="<?= loc_path('parwanoo') ?>"><strong>Our centre: Parwanoo, Himachal Pradesh</strong></a> &middot; <a href="/contact-us">Contact us</a> if your town is not listed.</p>
  <?php foreach (NAV_STATES as $s):
      $stName = $s[1]; $items = $byState[$stName] ?? []; asort($items); ?>
  <div class="state-block" id="<?= h(strtolower(preg_replace('/[^a-z]+/i', '-', $stName))) ?>">
    <h2><a href="/<?= h($s[0]) ?>" style="color:inherit;text-decoration:none"><?= h($stName) ?></a> <small><?= count($items) ?> location<?= count($items) === 1 ? '' : 's' ?> &middot; <a href="/<?= h($s[0]) ?>">State overview</a></small></h2>
    <?php if ($items): ?>
    <ul class="chips"><?php foreach ($items as $slug => $n): ?><li><a href="<?= h(loc_path($slug)) ?>"><?= h($n) ?></a></li><?php endforeach; ?></ul>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
</div></section>
<?php page_end();
