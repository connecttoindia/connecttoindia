<?php
require_once __DIR__ . '/inc/layout.php';
$treatments = require __DIR__ . '/data/treatments.php';
page_start([
    'title' => 'De-Addiction Treatment Services | Nav Durga Care Foundation',
    'desc' => 'Information on drug, alcohol, heroin, cocaine, brown sugar, smack, marijuana, whitener, cough syrup and dual diagnosis support at Nav Durga Care Foundation.',
    'path' => '/our-services', 'crumbs' => [['Treatments', null]],
]);
page_hero('De-Addiction Treatment Services', 'Choose the type of addiction you want to know more about. Each page explains the substance, the risks and what recovery support involves.', 'Treatments');
?>
<section class="section"><div class="wrap">
  <div class="cards">
  <?php foreach ($treatments as $slug => $t): ?>
    <article class="card">
      <img src="<?= h(preg_replace('/\.(png|jpe?g)$/i', '.webp', $t['img'])) ?>" width="600" height="400" loading="lazy" alt="<?= h($t['alt']) ?>">
      <div class="card-body"><h2 style="font-size:1.1rem;margin:0"><a href="/<?= h($slug) ?>" style="color:var(--navy);text-decoration:none"><?= h($t['name']) ?></a></h2>
      <p><?= h(html_entity_decode(strip_tags($t['lede']), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?></p><span class="more">Read more <?= icon('arrow') ?></span></div>
    </article>
  <?php endforeach; ?>
  </div>
</div></section>
<section class="section alt"><div class="wrap prose">
  <h2 style="margin-top:0">What recovery support includes</h2>
  <ul>
    <li>A confidential first conversation and assessment</li>
    <li>Supervised withdrawal where it is clinically needed</li>
    <li>Individual, group and family counselling</li>
    <li>A structured daily routine with yoga, meditation and activities</li>
    <li>Aftercare planning for life after leaving the centre</li>
  </ul>
  <p>We explain what applies to each person after listening to their situation. We do not promise outcomes. <a href="/contact-us#enquiry">Send an enquiry</a> or call <a href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= PHONE_PRIMARY_TXT ?></a>.</p>
</div></section>
<?php page_end();
