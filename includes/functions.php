<?php
/** Shared helpers. Compatible with PHP 7.4+. */

if (!defined('EE_ROOT')) {
    define('EE_ROOT', dirname(__DIR__));
}

/* Access gate (login). Runs first; see tfl-gate.php and tfl-gate.config.php. */
require EE_ROOT . '/tfl-gate.php';
tflg_enforce();

$GLOBALS['ee_config'] = require EE_ROOT . '/config.php';

/** Read a config value. */
function cfg($key, $default = '')
{
    $c = $GLOBALS['ee_config'];
    return isset($c[$key]) ? $c[$key] : $default;
}

/** Escape for HTML output. */
function e($s)
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Asset URL with a cache-busting version from the file's modified time. */
function asset($path)
{
    $file = EE_ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? filemtime($file) : '1';
    return '/assets/' . ltrim($path, '/') . '?v=' . $v;
}

/** Image from the brand image base. */
function img($name)
{
    return rtrim(cfg('img_base'), '/') . '/' . ltrim($name, '/');
}

/** Start a hardened session (used for the lead form's CSRF token). */
function ee_session()
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    if (PHP_VERSION_ID >= 70300) {
        session_set_cookie_params([
            'lifetime' => 0, 'path' => '/', 'secure' => $secure,
            'httponly' => true, 'samesite' => 'Lax',
        ]);
    }
    session_name('ee_sess');
    @session_start();
}

function csrf_token()
{
    ee_session();
    if (empty($_SESSION['ee_csrf'])) {
        $_SESSION['ee_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['ee_csrf'];
}

/** DORA performance band for a metric value. */
function dora_band($metric, $v)
{
    switch ($metric) {
        case 'df':   return $v > 1 ? 'elite' : ($v >= 1 / 7 ? 'high' : 'med');
        case 'lt':   return $v < 24 ? 'elite' : ($v <= 168 ? 'high' : 'med');
        case 'cfr':  return $v < 15 ? 'elite' : ($v <= 30 ? 'high' : 'med');
        case 'mttr': return $v < 1 ? 'elite' : ($v <= 24 ? 'high' : 'med');
    }
    return 'med';
}

function band_html($band)
{
    $map = [
        'elite' => ['Elite', 'b-elite'],
        'high'  => ['High', 'b-high'],
        'med'   => ['Medium / Low', 'b-med'],
    ];
    $b = isset($map[$band]) ? $map[$band] : $map['med'];
    return '<span class="band ' . $b[1] . '">' . $b[0] . '</span>';
}

/** Demo organisation's DORA bands (shown on metric cards and CTO view). */
function demo_bands()
{
    return [
        'df'   => dora_band('df', 0.27),
        'lt'   => dora_band('lt', 30),
        'cfr'  => dora_band('cfr', 33.3),
        'mttr' => dora_band('mttr', 9),
    ];
}

/**
 * Chapter heading. $title may contain trusted inline HTML (em) written in the section files.
 */
function chapter_head($n, $eyebrow, $title, $lede = '', $unused = false, $dark = false)
{
    echo '<div class="ch-head' . ($dark ? ' on-dark' : '') . '">';
    echo '<span class="ch-num" aria-hidden="true">' . sprintf('%02d', (int) $n) . '</span>';
    echo '<div class="ch-text"><p class="eyebrow' . ($dark ? ' on-dark' : '') . '"><b>Chapter ' . (int) $n . '</b> · ' . e($eyebrow) . '</p>';
    echo '<h2>' . $title . '</h2>';
    if ($lede !== '') {
        echo '<p class="lede">' . e($lede) . '</p>';
    }
    echo '</div></div>';
}

/** The Final Leap logo mark (inline SVG, theme-aware text). */
function brand_logo($withProduct = true)
{
    $svg = '<svg class="logo-svg" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 250 60" role="img" aria-label="The Final Leap — 10X Engineering &amp; AI">'
        . '<g transform="translate(4,10)"><rect width="40" height="40" rx="10" fill="#1E4EC4"/>'
        . '<path d="M12 28L20 18L28 24L34 14" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" fill="none"/>'
        . '<polygon points="34,14 34,20 28,14" fill="#ED9010"/><circle cx="20" cy="18" r="2.5" fill="#ED9010"/><circle cx="28" cy="24" r="2.5" fill="#ED9010"/></g>'
        . '<text class="logo-name" x="56" y="32" font-family="\'Plus Jakarta Sans\',Arial,sans-serif" font-weight="800" font-size="21" letter-spacing="-0.5">The Final Leap</text>'
        . '<text x="57" y="46" font-family="\'Roboto Flex\',Arial,sans-serif" font-weight="600" font-size="9.5" fill="#ED9010" letter-spacing="1.3">10X ENGINEERING &amp; AI</text></svg>';
    if ($withProduct) {
        $svg .= '<span class="logo-divider" aria-hidden="true"></span><span class="logo-product">Engineering<br>Excellence</span>';
    }
    return $svg;
}
