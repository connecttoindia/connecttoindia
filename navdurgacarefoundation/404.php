<?php
require_once __DIR__ . '/inc/layout.php';
http_response_code(404);
page_start([
    'title' => 'Page not found | Nav Durga Care Foundation',
    'desc' => 'The page you are looking for could not be found. Visit our home page, treatments or locations, or contact Nav Durga Care Foundation.',
    'path' => '/404', 'robots' => 'noindex, follow', 'status' => 404,
]);
page_hero('Page not found', 'Sorry, we could not find that page. It may have moved. These links may help.', 'Error 404');
?>
<section class="section"><div class="wrap prose">
  <ul>
    <li><a href="/">Home</a></li>
    <li><a href="/our-services">Treatments</a></li>
    <li><a href="/all-city">Locations we support</a></li>
    <li><a href="/blog">Guides</a></li>
    <li><a href="/contact-us">Contact us</a> or call <a href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= PHONE_PRIMARY_TXT ?></a></li>
  </ul>
</div></section>
<?php page_end();
