<?php
/**
 * Nav Durga Care Foundation - shared configuration.
 * Every contact detail, the canonical host and the verified centre address live here,
 * so a change is made once and appears on every page.
 */

const SITE_URL  = 'https://navdurgacarefoundation.com';
const SITE_NAME = 'Nav Durga Care Foundation';
const SITE_SHORT = 'NDCF';
const GA_ID     = 'G-D0X45GM5JG';

// Primary numbers (flagged in the audit: confirm which number(s) the team wants published).
const PHONE_PRIMARY_TEL  = '+919996553638';
const PHONE_PRIMARY_TXT  = '+91 99965 53638';
const PHONE_SECOND_TEL   = '+919815533272';
const PHONE_SECOND_TXT   = '+91 98155 33272';
// Additional numbers previously published on the old Contact page (kept there only).
const PHONES_EXTRA = [
    ['+919914379150', '+91 99143 79150'],
    ['+919915293638', '+91 99152 93638'],
    ['+919815474150', '+91 98154 74150'],
];
const WHATSAPP_NUMBER = '919996553638';
const EMAIL = 'rajbirnashamuktikendra@gmail.com';

// Verified centre (taken from the previously published Contact page + LocalBusiness markup).
const CENTRE_NAME = 'Nav Durga Care Foundation, Parwanoo centre';
const CENTRE_STREET = 'Plot No. 4, Ground Floor, Industrial Estate Kamli';
const CENTRE_LOCALITY = 'Parwanoo';
const CENTRE_TEHSIL = 'Kasauli';
const CENTRE_DISTRICT = 'Solan';
const CENTRE_STATE = 'Himachal Pradesh';
const CENTRE_PIN = '173220';
const CENTRE_MAP_URL = 'https://maps.app.goo.gl/M52d9uf14SsvBVno9';

// Published working hours from the old Contact page. The old markup claimed 24 hours; the two
// sources disagree, so schema does not publish hours until the team confirms (see audit).
const HOURS = [
    ['Monday to Thursday', '08:00 - 20:00'],
    ['Friday', '07:00 - 22:00'],
    ['Saturday', '08:00 - 18:00'],
];

const DEFAULT_OG_IMAGE = '/img/og-default.jpg';

function centre_address_line(): string {
    return CENTRE_STREET . ', ' . CENTRE_LOCALITY . ', Tehsil ' . CENTRE_TEHSIL . ', District ' . CENTRE_DISTRICT . ', ' . CENTRE_STATE . ' ' . CENTRE_PIN;
}
function wa_link(string $text = ''): string {
    $q = $text !== '' ? '?text=' . rawurlencode($text) : '';
    return 'https://wa.me/' . WHATSAPP_NUMBER . $q;
}
function h(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function url(string $path = ''): string { return SITE_URL . '/' . ltrim($path, '/'); }
