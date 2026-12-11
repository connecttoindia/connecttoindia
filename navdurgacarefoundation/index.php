<?php
require_once __DIR__ . '/inc/layout.php';
require_once __DIR__ . '/inc/locations.php';
$treatments = require __DIR__ . '/data/treatments.php';

page_start([
    'title' => 'Nasha Mukti Kendra & Rehab Support | Nav Durga Care Foundation',
    'desc' => 'Counselling-led drug and alcohol de-addiction support for individuals and families, with a residential centre in Parwanoo, Himachal Pradesh.',
    'path' => '/', 'body_class' => 'home', 'preload' => '/img/g5.webp',
    'og_image' => '/img/og-default.jpg',
]);
?>
<section class="home-hero">
  <div class="wrap">
    <div>
      <p class="eyebrow">De-addiction &amp; rehabilitation support</p>
      <h1>Nasha Mukti Kendra for Drug &amp; Alcohol Addiction Recovery</h1>
      <p class="lede">Nav Durga Care Foundation supports individuals and families from Punjab, Haryana, Himachal Pradesh, Jammu &amp; Kashmir and Chandigarh with counselling-led treatment, family involvement and a residential centre in Parwanoo, Himachal Pradesh.</p>
      <p class="hero-actions">
        <a class="btn btn-primary" href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= icon('phone') ?> Call <?= PHONE_PRIMARY_TXT ?></a>
        <a class="btn btn-wa" href="<?= h(wa_link('Hello, I would like to enquire about treatment.')) ?>" rel="noopener" target="_blank"><?= icon('whatsapp') ?> WhatsApp</a>
        <a class="btn btn-ghost" href="/contact-us#enquiry">Send an enquiry</a>
      </p>
      <ul class="trust-list">
        <li><?= icon('check') ?><span>A confidential first conversation, with no obligation</span></li>
        <li><?= icon('check') ?><span>Counselling, family sessions, yoga and meditation in a structured daily routine</span></li>
        <li><?= icon('check') ?><span>Guidance for families by phone and WhatsApp</span></li>
      </ul>
    </div>
    <figure><img src="/img/g5.webp" width="800" height="534" alt="Residents taking part in an outdoor volleyball activity at the centre" fetchpriority="high"></figure>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head">
      <p class="eyebrow">Treatments</p>
      <h2>Support for different types of addiction</h2>
      <p>Each substance affects the body differently, so the approach, risks and first steps differ. Choose a page to read plain-language information and see how we can help.</p>
    </div>
    <div class="cards">
      <?php foreach ($treatments as $slug => $t): ?>
      <article class="card">
        <img src="<?= h(preg_replace('/\.(png|jpg|jpeg)$/i', '.webp', $t['img'])) ?>" width="600" height="400" loading="lazy" alt="<?= h($t['alt']) ?>">
        <div class="card-body">
          <h3><a href="/<?= h($slug) ?>"><?= h($t['name']) ?></a></h3>
          <p><?= h(html_entity_decode(strip_tags(mb_strimwidth($t['lede'], 0, 120, '…')), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?></p>
          <span class="more">Read more <?= icon('arrow') ?></span>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    <div class="section-head">
      <p class="eyebrow">How it works</p>
      <h2>Three simple steps to begin</h2>
    </div>
    <ol class="steps">
      <li><strong>Talk to us</strong>Call, WhatsApp or send an enquiry. Tell us who needs support and what substance is involved. The first conversation is confidential.</li>
      <li><strong>Understand the plan</strong>We explain the programme, what families can expect and the next steps, so you can decide with clear information.</li>
      <li><strong>Recovery and aftercare</strong>Counselling, a structured routine and family involvement, followed by guidance for life after leaving the centre.</li>
    </ol>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head">
      <p class="eyebrow">Daily routine</p>
      <h2>Recovery is more than stopping substance use</h2>
      <p>A balanced routine helps people rebuild focus, confidence and healthy habits alongside counselling.</p>
    </div>
    <div class="cards">
      <?php foreach ([
        ['Yoga', '/img/Yoga-NDCF-1024x614.webp', 'Silhouette of a person practising yoga at sunset', 'Gentle movement and breathing to ease stress and support physical and emotional wellbeing.'],
        ['Meditation', '/img/Meditation-NDCF-1024x614.webp', 'Person meditating cross-legged', 'Quiet practice to build calm, focus and better control over difficult emotions.'],
        ['Group therapy', '/img/Group-Therapy-NDCF-1536x921.webp', 'Group sitting together in a circle on a lawn', 'A safe space to share experiences and learn from others on the same path.'],
        ['Personal growth', '/img/Personal-Growth-NDCF-1024x614.webp', 'Person standing with arms outstretched facing a valley', 'Sessions that rebuild confidence, goals and a positive outlook.'],
        ['Group activities', '/img/Activities-NDCF-1024x614.webp', 'Group exercising outdoors in a park', 'Sports, exercise and hobbies that keep the mind and body usefully occupied.'],
      ] as $a): ?>
      <article class="card"><img src="<?= $a[1] ?>" width="600" height="360" loading="lazy" alt="<?= h($a[2]) ?>"><div class="card-body"><h3><?= h($a[0]) ?></h3><p><?= h($a[3]) ?></p></div></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    <div class="section-head">
      <p class="eyebrow">Our centre</p>
      <h2>A look inside the Parwanoo centre</h2>
      <p>Our residential centre is at Industrial Estate Kamli, Parwanoo, Himachal Pradesh. <a href="<?= loc_path('parwanoo') ?>">See the address, map and how admission enquiries work</a>.</p>
    </div>
    <div class="gallery">
      <figure><img src="/img/g1.webp" width="370" height="300" loading="lazy" alt="Residential room with beds"><figcaption>Residential room</figcaption></figure>
      <figure><img src="/img/g4.webp" width="370" height="300" loading="lazy" alt="Group sitting together in a hall"><figcaption>Group session hall</figcaption></figure>
      <figure><img src="/img/g6.webp" width="800" height="531" loading="lazy" alt="Fitness room with exercise machines"><figcaption>Fitness room</figcaption></figure>
      <figure><img src="/img/g5.webp" width="800" height="534" loading="lazy" alt="Outdoor volleyball activity"><figcaption>Outdoor activities</figcaption></figure>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="section-head">
      <p class="eyebrow">Where we support families</p>
      <h2>Guidance for families across the region</h2>
      <p>Treatment takes place at our Parwanoo centre. Families from the places below contact us for guidance and admission support. Choose your state or town.</p>
    </div>
    <ul class="chips">
      <?php foreach (NAV_STATES as $s): ?><li><a href="/<?= h($s[0]) ?>">Nasha Mukti Kendra in <?= h($s[1]) ?></a></li><?php endforeach; ?>
    </ul>
    <?php
      $featured = ['ludhiana','amritsar','jalandhar','patiala','chandigarh','mohali','panchkula','karnal','ambala','shimla','solan','jammu'];
    ?>
    <ul class="chips">
      <?php foreach ($featured as $s): ?><li><a href="<?= h(loc_path($s)) ?>"><?= h(loc_info($s)['name']) ?></a></li><?php endforeach; ?>
      <li><a href="/all-city"><strong>All locations A-Z</strong></a></li>
    </ul>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    <div class="section-head">
      <p class="eyebrow">About us</p>
      <h2>Why we do this work</h2>
      <p>Nav Durga Care Foundation provides a structured, supportive and confidential environment for people struggling with addiction. Our mission is to help individuals and families move towards recovery with dignity, practical support and honest information. <a href="/about-us">Read more about us</a>.</p>
    </div>
    <div class="cards">
      <article class="card"><div class="card-body"><h3><a href="/how-to-find-a-nasha-mukti-kendra-near-me">How to find a Nasha Mukti Kendra near you</a></h3><p>What to ask, what to check and what to avoid when choosing a centre.</p><span class="more">Read the guide <?= icon('arrow') ?></span></div></article>
      <article class="card"><div class="card-body"><h3><a href="/strategies-that-work-best-to-overcome-alcoholism">Strategies to overcome alcoholism</a></h3><p>Practical steps that support recovery from alcohol dependence.</p><span class="more">Read the guide <?= icon('arrow') ?></span></div></article>
      <article class="card"><div class="card-body"><h3><a href="/the-right-way-to-dismiss-drugs">The right way to quit drugs</a></h3><p>Why stopping is about more than the substance, and where to find support.</p><span class="more">Read the guide <?= icon('arrow') ?></span></div></article>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap" style="max-width:820px">
    <?php enquiry_form('/', 'Not sure where to start? Request a call back'); ?>
  </div>
</section>
<?php page_end();
