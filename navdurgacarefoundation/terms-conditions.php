<?php
require_once __DIR__ . '/inc/layout.php';
page_start([
    'title' => 'Terms & Conditions | Nav Durga Care Foundation',
    'desc' => 'Terms and conditions for using the Nav Durga Care Foundation website, including the medical information disclaimer and intellectual property notice.',
    'path' => '/terms-conditions', 'crumbs' => [['Terms & conditions', null]],
]);
page_hero('Terms &amp; Conditions', 'The rules for using this website.', 'Legal');
?>
<section class="section"><div class="wrap prose">
<p><strong>Draft for legal review.</strong> <small>The foundation should have these terms reviewed by a legal adviser, including which law and courts apply.</small></p>
<h2>Using this website</h2>
<p>By using this website you agree to these terms. If you do not agree, please do not use the site.</p>
<h2>Information is general, not medical advice</h2>
<p>The content on this site is general information about addiction and recovery. It is not a diagnosis or medical advice and does not create a doctor&ndash;patient relationship. Always seek advice from a qualified doctor about a person&rsquo;s condition. In an emergency, call 112.</p>
<h2>No guarantee of results</h2>
<p>Recovery depends on many factors. Nothing on this site is a promise or guarantee of a particular outcome.</p>
<h2>Enquiries</h2>
<p>Sending an enquiry does not oblige you or us to proceed with admission. Treatment, fees and rules are explained to you directly by our team. How we use your information is described in our <a href="/privacy-policy">Privacy Policy</a>.</p>
<h2>Intellectual property</h2>
<p>The text, images and design of this website belong to <?= h(SITE_NAME) ?> or its licensors. You may view and print pages for personal use. You must not copy, republish or sell material from this site without our written permission.</p>
<h2>Links to other websites</h2>
<p>This site may link to other websites. We do not control them and are not responsible for their content or privacy practices.</p>
<h2>Limitation of liability</h2>
<p>To the extent permitted by law, we are not liable for any loss arising from your use of this website or reliance on its content.</p>
<h2>Changes</h2>
<p>We may update these terms at any time. The current version is always on this page.</p>
<h2>Contact</h2>
<p>Questions about these terms: <a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a>.</p>
</div></section>
<?php page_end();
