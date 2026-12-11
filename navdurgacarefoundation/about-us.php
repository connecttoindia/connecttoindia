<?php
require_once __DIR__ . '/inc/layout.php';
require_once __DIR__ . '/inc/locations.php';
page_start([
    'title' => 'About Nav Durga Care Foundation | De-Addiction Centre',
    'desc' => 'Learn about Nav Durga Care Foundation: our mission, our counselling-led approach to de-addiction and how we support individuals and families from Parwanoo, HP.',
    'path' => '/about-us', 'crumbs' => [['About us', null]],
    'og_image' => '/img/og-default.jpg',
]);
page_hero('About Nav Durga Care Foundation', 'A structured, supportive and confidential setting where individuals and families can begin to recover from drug and alcohol addiction.', 'About us');
?>
<div class="wrap layout">
<article class="prose">
  <p>Nav Durga Care Foundation helps individuals overcome drug and alcohol addiction and rebuild a healthy, stable life. Addiction affects the body, mind, emotions and relationships, so our approach looks at the whole person and the family around them.</p>
  <h2>What we do</h2>
  <p>We provide de-addiction and rehabilitation support from our residential centre at Parwanoo, Himachal Pradesh. Support includes a confidential first conversation, assessment, counselling, family involvement, a structured daily routine and aftercare planning. We also guide families from Punjab, Haryana, Himachal Pradesh, Jammu &amp; Kashmir, Chandigarh and nearby regions by phone and WhatsApp. See the <a href="/our-services">treatments we provide information on</a>.</p>
  <h2>Our approach</h2>
  <ul>
    <li><strong>Personal attention:</strong> every person&rsquo;s situation, substance and history are different, so the plan is individual.</li>
    <li><strong>Counselling first:</strong> individual and group sessions help people understand triggers and build coping skills.</li>
    <li><strong>Family involvement:</strong> relatives are helped to understand addiction and to support recovery.</li>
    <li><strong>Wellbeing routine:</strong> yoga, meditation, personal-growth sessions and group activities build structure and confidence.</li>
    <li><strong>Confidentiality and dignity:</strong> we treat individuals and their families with respect and without judgement.</li>
  </ul>
  <h2>Our mission</h2>
  <p>To provide a safe, supportive and structured environment where people struggling with addiction can recover with dignity and confidence, and to help families move forward with honest information and practical support.</p>
  <h2>Our vision</h2>
  <p>A community where anyone who needs help with addiction can find professional, compassionate and affordable support without fear or stigma.</p>
  <h2>Honest about outcomes</h2>
  <p>Recovery is a long process and relapse can happen. We do not guarantee results. We tell families what we can offer, what we need from them and what a realistic path looks like.</p>
  <h2>Visit or contact us</h2>
  <p>Our centre address and contact details are on the <a href="<?= loc_path('parwanoo') ?>">Parwanoo centre page</a> and the <a href="/contact-us">contact page</a>.</p>
</article>
<aside class="aside" aria-label="Contact">
  <div class="box call">
    <h2>Talk to our team</h2>
    <p>Confidential guidance for individuals and families.</p>
    <a class="btn btn-primary" href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= icon('phone') ?> <?= PHONE_PRIMARY_TXT ?></a>
    <a class="btn btn-wa" href="<?= h(wa_link('Hello, I would like to enquire about treatment.')) ?>" rel="noopener" target="_blank"><?= icon('whatsapp') ?> WhatsApp us</a>
  </div>
  <div class="box">
    <h2>Quick links</h2>
    <ul class="link-list"><li><a href="/our-services">Treatments</a></li><li><a href="/all-city">Locations</a></li><li><a href="/blog">Guides</a></li><li><a href="/contact-us">Contact</a></li></ul>
  </div>
</aside>
</div>
<?php page_end();
