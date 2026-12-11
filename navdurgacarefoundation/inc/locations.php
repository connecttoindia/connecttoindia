<?php
/** Location helpers: data access, internal-link selection, meta builders. */
require_once __DIR__ . '/config.php';

function locations(): array {
    static $L = null;
    if ($L === null) { $L = require __DIR__ . '/../data/locations.php'; }
    return $L;
}
function loc_path(string $slug): string { return '/nasha-mukti-kendra-' . $slug; }
function loc_info(string $slug): array {
    $r = locations()[$slug];
    return ['slug' => $slug, 'name' => $r[0], 'state' => $r[1], 'district' => $r[2], 'kind' => $r[3], 'region' => $r[4], 'near' => (bool)$r[5], 'lat' => $r[6] ?? 0, 'lon' => $r[7] ?? 0];
}
function state_hub_slug(string $state): string {
    return ['Punjab' => 'punjab', 'Haryana' => 'haryana', 'Himachal Pradesh' => 'himachal-pradesh', 'Jammu & Kashmir' => 'jammu-kashmir',
            'Ladakh' => 'ladakh', 'Chandigarh' => 'chandigarh', 'Uttarakhand' => 'uttarakhand', 'Rajasthan' => 'rajasthan', 'Uttar Pradesh' => 'uttar-pradesh'][$state] ?? 'punjab';
}
function places_in_state(string $state): array {
    $out = [];
    foreach (locations() as $slug => $r) { if ($r[1] === $state && $r[3] === 'place') $out[$slug] = $r; }
    return $out;
}
/** Up to $n related places: same district first, then same state, in a stable per-page order. */
function loc_nearby(string $slug, int $n = 6): array {
    $me = loc_info($slug);
    $cands = [];
    foreach (places_in_state($me['state']) as $s => $r) {
        if ($s === $slug) continue;
        $score = ($me['district'] !== '' && $r[2] === $me['district']) ? 0 : 1;
        $cands[] = [$score, crc32($slug . '|' . $s), $s];
    }
    usort($cands, fn($a, $b) => [$a[0], $a[1]] <=> [$b[0], $b[1]]);
    return array_map(fn($c) => $c[2], array_slice($cands, 0, $n));
}
function loc_title(string $name): string {
    $t = "Nasha Mukti Kendra in $name | Nav Durga Care Foundation";
    return mb_strlen($t) <= 60 ? $t : "Nasha Mukti Kendra in $name | NDCF";
}
function trim_desc(array $options, int $max = 158): string {
    foreach ($options as $o) { if (mb_strlen($o) <= $max) return $o; }
    $o = end($options);
    return rtrim(mb_substr($o, 0, $max - 1), " ,.;:") . '…';
}
function crumb_state(string $state): array {
    return [$state, loc_path(state_hub_slug($state))];
}

/**
 * Approximate straight-line distance and compass direction from a place to the Parwanoo centre.
 * Coordinates are approximate (AI-drafted, flagged in the audit), so the page words it as "about" and
 * tells families to confirm the road route with the team. Returns null for hubs / unknown coordinates.
 */
function centre_distance(string $slug): ?array {
    $L = loc_info($slug);
    if ($L['kind'] !== 'place' || !$L['lat']) return null;
    $lat2 = 30.84; $lon2 = 76.96;                       // Parwanoo
    $r = 6371.0; $p1 = deg2rad($L['lat']); $p2 = deg2rad($lat2);
    $dphi = $p2 - $p1; $dl = deg2rad($lon2 - $L['lon']);
    $a = sin($dphi / 2) ** 2 + cos($p1) * cos($p2) * sin($dl / 2) ** 2;
    $km = 2 * $r * asin(sqrt($a));
    $y = sin($dl) * cos($p2); $x = cos($p1) * sin($p2) - sin($p1) * cos($p2) * cos($dl);
    $bearing = fmod(rad2deg(atan2($y, $x)) + 360, 360);
    $dirs = ['north', 'north-east', 'east', 'south-east', 'south', 'south-west', 'west', 'north-west'];
    $dir = $dirs[(int)round($bearing / 45) % 8];
    // direction of the centre as seen from the place; the page says "Parwanoo lies <dir> of <place>"
    $rounded = $km < 25 ? 0 : (int)(round($km / 10) * 10);
    return ['km' => $rounded, 'dir' => $dir];
}
