<?php
/**
 * Renders one location page from data/locations.php.
 * A location stub file sets $LOC_SLUG and requires this file.
 */
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/locations.php';
$treatments = require __DIR__ . '/../data/treatments.php';

$slug = $LOC_SLUG;
$L = loc_info($slug);
$name = $L['name']; $state = $L['state']; $district = $L['district']; $region = $L['region'];
$isHub = $L['kind'] === 'hub';
$isCentre = $slug === 'parwanoo';
$v = crc32($slug);               // stable per-page variation
$phone = PHONE_PRIMARY_TXT;
$path = loc_path($slug);
$inHP = $state === 'Himachal Pradesh';

/* ---------- geography sentence (only facts held in the data file) ---------- */
function geo_sentence(array $L): string {
    $n = $L['name']; $s = $L['state']; $d = $L['district']; $r = $L['region'];
    if ($L['kind'] === 'hub') return '';
    if ($s === 'Chandigarh') return "$n is part of Chandigarh, the Union Territory and shared capital of Punjab and Haryana.";
    if ($d === '') return "$n is in $s.";
    $dn = ($d === $n) ? "$n is a district of $s" : "$n is in $d district of $s";
    if ($r !== '') $dn .= ", in the $r region";
    return $dn . '.';
}

/* ---------- title / description ---------- */
if ($isCentre) {
    $title = 'Nav Durga Care Foundation, Parwanoo | De-Addiction Centre in HP';
    $desc = 'Contact the Nav Durga Care Foundation centre at Industrial Estate Kamli, Parwanoo, Himachal Pradesh. Address, phone numbers, map and how enquiries work.';
    $h1 = 'Nasha Mukti Kendra in Parwanoo';
} elseif ($isHub) {
    $title = loc_title($name);
    $desc = trim_desc([
        "Nasha Mukti Kendra in $name: Nav Durga Care Foundation guides families across $name on drug and alcohol de-addiction, with residential care at Parwanoo, HP.",
        "Families across $name can contact Nav Durga Care Foundation for de-addiction guidance and residential care at Parwanoo, Himachal Pradesh. Call $phone.",
    ]);
    $h1 = "Nasha Mukti Kendra in $name";
} else {
    $title = loc_title($name);
    $d = [
        "Support for drug and alcohol addiction for families in $name, $state. Nav Durga Care Foundation offers counselling-led residential care at Parwanoo, HP. Call $phone.",
        "Need a Nasha Mukti Kendra in $name? Speak to Nav Durga Care Foundation about de-addiction support and admission at our Parwanoo, Himachal Pradesh centre.",
        "$name, $state: guidance on de-addiction, counselling and family support from Nav Durga Care Foundation, with residential care in Parwanoo, HP.",
    ];
    $pick = $d[$v % 3];
    $desc = trim_desc([$pick, $d[($v + 1) % 3], "Nasha Mukti Kendra in $name: de-addiction guidance and residential care at Parwanoo, HP from Nav Durga Care Foundation."]);
    $h1 = "Nasha Mukti Kendra in $name";
}

/* ---------- breadcrumbs ---------- */
$crumbs = [['Locations', '/all-city']];
if ($isHub) { $crumbs[] = [$name, null]; }
else { $crumbs[] = crumb_state($state); $crumbs[] = [$isCentre ? 'Parwanoo centre' : $name, null]; }

$schema = [];
if ($isCentre) {
    // Page is about the verified centre: describe it as the organisation's location.
    $schema[] = ['@type' => 'WebPage', '@id' => SITE_URL . $path . '#webpage', 'url' => SITE_URL . $path, 'name' => $title,
                 'about' => ['@id' => SITE_URL . '/#organization'], 'inLanguage' => 'en-IN'];
}

page_start([
    'title' => $title, 'desc' => $desc, 'path' => $path, 'crumbs' => $crumbs, 'schema' => $schema,
    'og_image' => '/img/og-default.jpg',
]);

/* ---------- hero ---------- */
$eyebrow = $isHub ? 'Locations we support' : ($isCentre ? 'Our centre' : ($district !== '' && $district !== $name ? "$district district, $state" : $state));
if ($isCentre) {
    $lede = 'Our residential centre is at Industrial Estate Kamli, Parwanoo, Himachal Pradesh. This page gives the address, contact details and how to arrange an admission enquiry.';
} elseif ($isHub) {
    $lede = ["Nav Durga Care Foundation supports individuals and families across $name with de-addiction guidance, counselling-led treatment and family support.",
             "Families across $name can speak to our team about drug and alcohol addiction, and about admission to our residential centre in Parwanoo, Himachal Pradesh."][$v % 2];
    if ($inHP) $lede = "Our residential centre is in $name, at Parwanoo in Solan district. Families across the state can contact us for de-addiction guidance and admission.";
} else {
    $leds = [
        "Families in $name, $state can speak to Nav Durga Care Foundation about drug and alcohol de-addiction, from the first call to admission planning at our residential centre in Parwanoo, Himachal Pradesh.",
        "If someone in $name needs help with drug or alcohol dependence, our team can explain the options by phone or WhatsApp and arrange admission at our Parwanoo centre in Himachal Pradesh.",
        "Nav Durga Care Foundation supports individuals and families from $name with confidential guidance, counselling-led treatment and family involvement at its residential centre in Parwanoo, Himachal Pradesh.",
    ];
    $lede = $leds[$v % 3];
}
page_hero(h($h1), $lede, $eyebrow);
?>
<div class="wrap layout">
<article class="prose">
<?php if ($isCentre): ?>
  <h2>Centre address and contact</h2>
  <dl class="facts">
    <div><dt>Address</dt><dd><?= h(centre_address_line()) ?></dd></div>
    <div><dt>Phone</dt><dd><a href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= PHONE_PRIMARY_TXT ?></a>, <a href="tel:<?= PHONE_SECOND_TEL ?>"><?= PHONE_SECOND_TXT ?></a></dd></div>
    <div><dt>Email</dt><dd><a href="mailto:<?= EMAIL ?>"><?= EMAIL ?></a></dd></div>
    <div><dt>Working hours</dt><dd><?php foreach (HOURS as $hr) echo h($hr[0] . ': ' . $hr[1]) . '<br>'; ?></dd></div>
  </dl>
  <p><a class="btn btn-ghost btn-sm" href="<?= h(CENTRE_MAP_URL) ?>" rel="noopener" target="_blank"><?= icon('pin') ?> Open in Google Maps</a></p>
  <p>Parwanoo is in Solan district on the Himachal Pradesh side of the border with Haryana, in the Chandigarh&ndash;Panchkula&ndash;Solan region. Please call before travelling so our team can confirm timings and what to bring.</p>
  <h2>How an admission enquiry works</h2>
  <ol>
    <li><strong>Call, WhatsApp or send an enquiry.</strong> Tell us briefly who needs support and what substance is involved.</li>
    <li><strong>Talk it through.</strong> Our team explains the programme, what the family can expect and the next steps.</li>
    <li><strong>Plan the admission.</strong> If you decide to go ahead, we help you plan the visit and admission to the centre.</li>
  </ol>
  <h2>Life at the centre</h2>
  <p>The recovery routine combines counselling, group sessions, yoga, meditation, personal-growth sessions and group activities, with appropriate communication between the centre and family.</p>
  <div class="gallery">
    <figure><img src="/img/g1.webp" width="370" height="300" loading="lazy" alt="Residential room with beds at the centre"><figcaption>Residential room</figcaption></figure>
    <figure><img src="/img/g5.webp" width="800" height="534" loading="lazy" alt="Residents taking part in an outdoor volleyball activity"><figcaption>Outdoor activities</figcaption></figure>
    <figure><img src="/img/g6.webp" width="800" height="531" loading="lazy" alt="Fitness room with exercise machines"><figcaption>Fitness room</figcaption></figure>
  </div>
<?php else: ?>
  <?php if ($isHub): ?>
    <h2>How we support families in <?= h($name) ?></h2>
    <?php if ($inHP): ?>
      <p>Nav Durga Care Foundation&rsquo;s residential centre is located at Parwanoo in Solan district, Himachal Pradesh. Families from across the state can call or WhatsApp us, discuss the situation in confidence and arrange admission.</p>
    <?php else: ?>
      <p>We support individuals and families across <?= h($name) ?> through phone and WhatsApp guidance, and by arranging admission to our residential centre in <a href="<?= loc_path('parwanoo') ?>">Parwanoo, Himachal Pradesh</a>. Treatment takes place at the Parwanoo centre; this page lists the places in <?= h($name) ?> where families commonly contact us from.</p>
    <?php endif; ?>
    <?php
      $hubNotes = [
        'punjab' => 'Punjab is usually described in three regions: Majha (Amritsar, Tarn Taran, Gurdaspur, Pathankot), Doaba (Jalandhar, Kapurthala, Hoshiarpur, Shaheed Bhagat Singh Nagar) and Malwa, which covers the rest of the state. Families from all three regions contact us, and the lists below are grouped by district.',
        'haryana' => 'Haryana shares a border with Himachal Pradesh near Panchkula, and our Parwanoo centre lies just across that border. Families from northern Haryana, including Panchkula, Ambala and Yamunanagar, are the closest to the centre, while families from districts such as Hisar, Sirsa and Bhiwani travel further.',
        'jammu-kashmir' => 'Jammu & Kashmir is a Union Territory with two divisions, Jammu and Kashmir. Families from both divisions contact us. Ladakh, which was part of the former state, now has its own <a href="' . loc_path('ladakh') . '">page</a>.',
        'ladakh' => 'Ladakh is a Union Territory with two districts, Leh and Kargil. Because of the distance and mountain roads, families here usually start with a phone or WhatsApp conversation so that travel and admission can be planned carefully.',
        'chandigarh' => 'Chandigarh is a Union Territory and the shared capital of Punjab and Haryana. Together with Panchkula and Mohali it forms the Chandigarh tricity, which is the closest urban area to our Parwanoo centre. The localities below are in Chandigarh.',
        'uttarakhand' => 'Uttarakhand borders Himachal Pradesh to the north-west. Dehradun, the state capital, is the main place families contact us from. Please call us to plan the journey to Parwanoo.',
        'rajasthan' => 'Hanumangarh, in northern Rajasthan, lies on the border with Punjab and Haryana. Families here can start by phone or WhatsApp and plan the journey to Parwanoo with our team.',
        'uttar-pradesh' => 'Saharanpur, in western Uttar Pradesh, borders Haryana and Uttarakhand and is the main place in the state from which families contact us. Our team can help plan the journey to Parwanoo.',
      ];
      if (isset($hubNotes[$slug])) echo '<p>' . $hubNotes[$slug] . '</p>';
    ?>
    <p>De-addiction support includes counselling, family involvement, a structured daily routine and aftercare planning. See our <a href="/our-services">treatment pages</a> for substance-specific information.</p>
    <?php
      $places = places_in_state($state);
      $groups = [];
      foreach ($places as $s => $r) { $groups[$r[2] !== '' ? $r[2] : 'Other areas'][$s] = $r[0]; }
      ksort($groups);
      if (isset($groups['Other areas'])) { $o = $groups['Other areas']; unset($groups['Other areas']); $groups['Other areas'] = $o; }
      $multi = count($groups) > 1;
    ?>
    <h2>Locations in <?= h($name) ?></h2>
    <?php if ($multi): foreach ($groups as $dist => $items): asort($items); ?>
      <h3><?= h($dist === 'Other areas' ? 'Other areas' : $dist . ($dist === $name ? '' : ' district')) ?></h3>
      <ul class="chips"><?php foreach ($items as $s => $n): ?><li><a href="<?= h(loc_path($s)) ?>">Nasha Mukti Kendra in <?= h($n) ?></a></li><?php endforeach; ?></ul>
    <?php endforeach; else: $items = reset($groups) ?: []; asort($items); ?>
      <ul class="chips"><?php foreach ($items as $s => $n): ?><li><a href="<?= h(loc_path($s)) ?>">Nasha Mukti Kendra in <?= h($n) ?></a></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <?php if ($slug === 'punjab') readfile(__DIR__ . '/punjab-guide.html'); ?>
    <p>Do not see your town? <a href="/contact-us">Contact us</a>. We guide families from other areas too.</p>
  <?php else:
    $va = crc32($slug . 'a'); $vb = crc32($slug . 'b'); $vc = crc32($slug . 'c'); $vd = crc32($slug . 'd');
    $dist = centre_distance($slug);
    $sibs = [];
    foreach (places_in_state($state) as $s2 => $r2) { if ($s2 !== $slug && $district !== '' && $r2[2] === $district) $sibs[$s2] = $r2[0]; }
    $near = loc_nearby($slug, 6);
  ?>
    <h2>Support for families in <?= h($name) ?></h2>
    <p><?= h(geo_sentence($L)) ?> <?php
      $s1 = [
        "Families here who are worried about a loved one's drinking or drug use can speak to our team in confidence, by phone or WhatsApp.",
        "If someone in $name is struggling with alcohol or drugs, the first step with us is a private conversation, not a commitment to admission.",
        "People in $name and the surrounding area contact Nav Durga Care Foundation for honest information on de-addiction options before deciding anything.",
        "For families in $name, our team can explain how de-addiction support works and what the next steps would be.",
      ];
      echo h($s1[$va % 4]);
    ?></p>
    <p>Treatment itself takes place at our residential centre in <a href="<?= loc_path('parwanoo') ?>">Parwanoo, Himachal Pradesh</a>. <?php
      $s2 = [
        "After a first call we explain the programme, what a family can expect and what we ask of them, so that the decision is made with clear information.",
        "We listen first, then describe the counselling-led programme and how family members are kept involved.",
        "Our team asks a few questions about the person's situation and then explains the programme and the admission process step by step.",
      ];
      echo h($s2[$vb % 3]);
    ?></p>

    <h2>Getting to our Parwanoo centre from <?= h($name) ?></h2>
    <?php if ($dist): ?>
      <p><?php
        if ($dist['km'] === 0) {
          $t = ["Parwanoo is within about 25 km of $name in a straight line, so many families can reach the centre without a long journey.",
                "$name is close to Parwanoo: roughly 25 km or less in a straight line, in the same wider Chandigarh–Panchkula–Solan region."];
          echo h($t[$vc % 2]);
        } else {
          $km = $dist['km']; $dir = $dist['dir'];
          $t = ["Parwanoo lies roughly {$km} km {$dir} of $name in a straight line.",
                "As a rough guide, the centre is about {$km} km to the {$dir} of $name as the crow flies.",
                "Measured in a straight line, Parwanoo is around {$km} km {$dir} of $name."];
          echo h($t[$vc % 3]);
        }
      ?> The road distance and travel time depend on the route and conditions, so please call us before travelling and we will help you plan the journey.</p>
    <?php else: ?>
      <p>Please call us before travelling to Parwanoo and we will help you plan the journey from <?= h($name) ?>.</p>
    <?php endif; ?>

    <?php if ($sibs): ?>
      <h2>Other places in <?= h($district) ?> district</h2>
      <p>Families from elsewhere in <?= h($district === $name ? "$name district" : "$district district") ?> also contact us. Explore the pages for:</p>
      <ul class="chips"><?php foreach (array_slice($sibs, 0, 6, true) as $s3 => $n3): ?><li><a href="<?= h(loc_path($s3)) ?>"><?= h($n3) ?></a></li><?php endforeach; ?></ul>
    <?php endif; ?>

    <h2>More places near <?= h($name) ?> in <?= h($state) ?></h2>
    <ul class="chips">
      <?php foreach ($near as $s) { if (isset($sibs[$s])) continue; ?><li><a href="<?= h(loc_path($s)) ?>">Nasha Mukti Kendra in <?= h(loc_info($s)['name']) ?></a></li><?php } ?>
      <li><a href="<?= h(loc_path(state_hub_slug($state))) ?>">All of <?= h($state) ?></a></li>
    </ul>

    <h2>What recovery support involves</h2>
    <p><?php
      $s4 = [
        "Support combines counselling, group and family sessions, yoga and meditation, structured activities and an aftercare plan. Which treatment applies depends on the substance involved; you can read about ",
        "The programme brings together counselling, family involvement, a steady daily routine with yoga and activities, and planning for life after discharge. Information on specific substances is available for ",
        "Recovery work usually includes individual and group counselling, family sessions, wellbeing practices such as yoga and meditation, and aftercare guidance. See our pages on ",
      ];
      echo h($s4[$vd % 3]);
      $ts = array_keys($treatments); $pick = [];
      for ($i = 0; $i < 3; $i++) $pick[] = $ts[($vd + $i * 3) % count($ts)];
      $links = array_map(fn($k) => '<a href="/' . h($k) . '">' . h(mb_strtolower($treatments[$k]['name'])) . '</a>', $pick);
      echo implode(', ', array_slice($links, 0, 2)) . ' and ' . $links[2] . ', or the <a href="/our-services">full list of treatments</a>.';
    ?> We do not promise outcomes: recovery takes time, effort and support at home, and our team will give you a realistic picture after listening to your situation.</p>
  <?php endif; ?>

  <h2>Frequently asked questions</h2>
  <div class="faq">
    <?php
      $faq = [];
      if ($isHub && $inHP) {
        $faq[] = ["Where is the Nav Durga Care Foundation centre?", "Our residential centre is at " . centre_address_line() . "."];
      } elseif ($isHub) {
        $faq[] = ["Does the foundation have a centre in $name?", "Our residential centre is in Parwanoo, Himachal Pradesh. We support families across $name by phone and WhatsApp and help arrange admission to the Parwanoo centre."];
      } else {
        $qs = ["Does Nav Durga Care Foundation have a centre in $name?", "Where will treatment take place for someone from $name?"];
        $a = $L['near']
          ? "Treatment takes place at our residential centre in Parwanoo, Himachal Pradesh, in the Chandigarh–Panchkula–Solan region close to $name. We guide families from $name through the enquiry and admission steps."
          : "Treatment takes place at our residential centre in Parwanoo, Himachal Pradesh. We support families in $name by phone and WhatsApp, and help arrange admission to the Parwanoo centre.";
        $faq[] = [$qs[$v % 2], $a];
      }
      $faq[] = [["How can I enquire from $name?", "What is the first step for a family in $name?"][($v >> 1) % 2],
                "Call " . PHONE_PRIMARY_TXT . ", message us on WhatsApp or send the enquiry form on this page. We will listen, explain the options and the next steps, and there is no obligation."];
      $faq[] = ["Which types of addiction do you support?", "We provide information and support for alcohol, heroin, smack, brown sugar, cocaine, marijuana, whitener, cough syrup and other drug dependence, including dual diagnosis (addiction with a mental health condition)."];
      $faq[] = ["Is the enquiry confidential?", "Yes. We use the details you share only to respond to your enquiry. See our <a href=\"/privacy-policy\">Privacy Policy</a>."];
      $faq[] = [["How do I choose a rehabilitation centre?", "What should I look for in a de-addiction centre?"][($v >> 2) % 2],
                "Ask about the assessment process, who supervises treatment, how families are involved, aftercare and costs, and ask for the answers in writing. Our <a href=\"/how-to-find-a-nasha-mukti-kendra-near-me\">guide to finding a Nasha Mukti Kendra</a> explains each point."];
      foreach ($faq as $i => $f): ?>
      <details<?= $i === 0 ? ' open' : '' ?>><summary><?= h($f[0]) ?></summary><div><p><?= $f[1] ?></p></div></details>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
</article>

<aside class="aside" aria-label="Contact and related links">
  <div class="box call">
    <h2>Talk to our team</h2>
    <p>Confidential guidance for individuals and families<?= $isHub || $isCentre ? '' : ' in ' . h($name) ?>.</p>
    <a class="btn btn-primary" href="tel:<?= PHONE_PRIMARY_TEL ?>"><?= icon('phone') ?> <?= PHONE_PRIMARY_TXT ?></a>
    <a class="btn btn-wa" href="<?= h(wa_link('Hello, I am enquiring from ' . ($isHub || $isCentre ? $name : $name . ', ' . $state) . '.')) ?>" rel="noopener" target="_blank"><?= icon('whatsapp') ?> WhatsApp us</a>
    <a class="btn btn-ghost" href="#enquiry-side">Send an enquiry</a>
  </div>
  <?php enquiry_form($path, 'Request a call back', 'enquiry-side'); ?>
  <div class="box" style="margin-top:18px">
    <h2>Treatments</h2>
    <ul class="link-list"><?php foreach (NAV_TREATMENTS as $t): ?><li><a href="/<?= h($t[0]) ?>"><?= h($t[1]) ?></a></li><?php endforeach; ?></ul>
  </div>
  <div class="box">
    <h2>Helpful to have ready</h2>
    <p class="muted" style="margin:0">Age, the substance involved and for how long, any health conditions or medicines, and who will accompany the person.</p>
  </div>
</aside>
</div>
<?php page_end();
