<?php
require_once __DIR__ . '/inc/layout.php';
page_start([
    'title' => 'Privacy Policy | Nav Durga Care Foundation',
    'desc' => 'How Nav Durga Care Foundation collects, uses and protects the personal information you share through this website, including enquiry forms and analytics.',
    'path' => '/privacy-policy', 'crumbs' => [['Privacy policy', null]],
]);
page_hero('Privacy Policy', 'How we handle the information you share with us through this website.', 'Legal');
?>
<section class="section"><div class="wrap prose">
<p><strong>Draft for legal review.</strong> <small>This policy describes what this website does today. The foundation should have it reviewed by a legal adviser before relying on it.</small></p>
<h2>Who we are</h2>
<p><?= h(SITE_NAME) ?> operates this website at <a href="/"><?= h(SITE_URL) ?>/</a>. You can contact us at <a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a> or on <?= PHONE_PRIMARY_TXT ?>.</p>
<h2>Information we collect</h2>
<ul>
  <li><strong>Information you give us:</strong> when you use an enquiry form we receive your name, phone number, city or town, who needs support, and any message you choose to write. Please do not include detailed medical history in the form.</li>
  <li><strong>Phone and WhatsApp:</strong> if you call or message us we receive your phone number and what you tell us.</li>
  <li><strong>Technical information:</strong> like most websites, our hosting records IP addresses, browser type, pages visited and the time of visit in server logs.</li>
  <li><strong>Analytics:</strong> we use Google Analytics to understand how visitors use the site. It uses cookies and collects usage information such as pages viewed and approximate location.</li>
</ul>
<h2>How we use it</h2>
<ul>
  <li>To respond to your enquiry and call you back</li>
  <li>To provide information about treatment and admission</li>
  <li>To keep the website secure and understand how it is used, so we can improve it</li>
</ul>
<p>We do not sell your personal information. We do not use enquiry details for advertising.</p>
<h2>Who we share it with</h2>
<p>Enquiry details are seen only by our team. We use service providers such as our web host and Google Analytics, which process information on our behalf. We may disclose information where required by law.</p>
<h2>How long we keep it</h2>
<p>We keep enquiry details only as long as needed to respond and to manage the admission process, and then delete them in line with our internal retention practice.</p>
<h2>Cookies</h2>
<p>Google Analytics sets cookies. You can block or delete cookies in your browser settings, or use Google&rsquo;s opt-out tools at <a href="https://tools.google.com/dlpage/gaoptout" rel="noopener">tools.google.com/dlpage/gaoptout</a>.</p>
<h2>Your rights</h2>
<p>You can ask us to tell you what personal information we hold about you, to correct it, or to delete it, by emailing <a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a>. We will respond within a reasonable time.</p>
<h2>Children</h2>
<p>This website is intended for adults and families. We do not knowingly collect information from children without a parent or guardian.</p>
<h2>Changes to this policy</h2>
<p>We may update this policy from time to time. The current version is always on this page.</p>
</div></section>
<?php page_end();
