<?php
require_once __DIR__ . '/inc/layout.php';
require_once __DIR__ . '/inc/locations.php';
page_start([
    'title' => 'Contact Nav Durga Care Foundation | Call, WhatsApp, Visit',
    'desc' => 'Contact Nav Durga Care Foundation in Parwanoo, Himachal Pradesh: phone, WhatsApp, email, address, working hours and an enquiry form for confidential guidance.',
    'path' => '/contact-us', 'crumbs' => [['Contact', null]],
    'schema' => [['@type' => 'ContactPage', '@id' => SITE_URL . '/contact-us#webpage', 'url' => SITE_URL . '/contact-us', 'name' => 'Contact Nav Durga Care Foundation', 'about' => ['@id' => SITE_URL . '/#organization']]],
]);
page_hero('Contact Nav Durga Care Foundation', 'Call, message or send an enquiry. Our team will listen, explain the options and answer your questions in confidence.', 'Contact');
$sent = isset($_GET['sent']); $err = isset($_GET['error']);
?>
<section class="section"><div class="wrap contact-grid">
  <div>
    <h2 style="margin-top:0">Get in touch</h2>
    <ul class="contact-list">
      <li><?= icon('phone') ?><div><strong>Phone</strong><br><a href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= PHONE_PRIMARY_TXT ?></a><br><a href="tel:<?= PHONE_SECOND_TEL ?>"><?= PHONE_SECOND_TXT ?></a><?php foreach (PHONES_EXTRA as $p): ?><br><a href="tel:<?= $p[0] ?>"><?= $p[1] ?></a><?php endforeach; ?></div></li>
      <li><?= icon('whatsapp') ?><div><strong>WhatsApp</strong><br><a href="<?= h(wa_link('Hello, I would like to enquire about treatment.')) ?>" rel="noopener" target="_blank">Message us on WhatsApp</a></div></li>
      <li><?= icon('mail') ?><div><strong>Email</strong><br><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></div></li>
      <li><?= icon('pin') ?><div><strong>Centre address</strong><br><?= h(centre_address_line()) ?><br><a href="<?= h(CENTRE_MAP_URL) ?>" rel="noopener" target="_blank">Open in Google Maps</a></div></li>
      <li><?= icon('clock') ?><div><strong>Working hours</strong><?php foreach (HOURS as $hr): ?><br><?= h($hr[0]) ?>: <?= h($hr[1]) ?><?php endforeach; ?></div></li>
    </ul>
    <div class="note"><p><strong>In an emergency</strong> (overdose, seizure, severe confusion, thoughts of self-harm), call <strong>112</strong> straight away. The Tele-MANAS mental health helpline is <strong>14416</strong>.</p></div>
  </div>
  <div>
    <?php if ($sent): ?><div class="note" role="status"><p><strong>Thank you.</strong> Your enquiry has been received and our team will call you back.</p></div><?php endif; ?>
    <?php if ($err): ?><div class="note" role="alert"><p><strong>We could not send your enquiry.</strong> Please call or WhatsApp us instead.</p></div><?php endif; ?>
    <?php enquiry_form('/contact-us', 'Send us an enquiry', 'enquiry'); ?>
  </div>
</div></section>
<section class="section alt"><div class="wrap">
  <h2 style="margin-top:0">Find the centre</h2>
  <div class="map-wrap"><iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d54814.35434877522!2d76.963919!3d30.833548!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x692f6c2dcfca6cf9!2sNav%20Durga%20Care%20Foundation!5e0!3m2!1sen!2sin!4v1673005797101!5m2!1sen!2sin" title="Map showing the Nav Durga Care Foundation centre in Parwanoo" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
  <p style="margin-top:12px">See the <a href="<?= loc_path('parwanoo') ?>">Parwanoo centre page</a> for how admission enquiries work.</p>
</div></section>
<?php page_end();
