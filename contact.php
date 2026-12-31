<?php
/**
 * Lead form handler for "Book a Discovery Call".
 * Saves each request to storage/leads.csv and emails it (see config.php).
 */
require __DIR__ . '/includes/functions.php';
ee_session();

function back($code)
{
    header('Location: ./?lead=' . urlencode($code) . '#contact', true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back('');
}

// Bots: honeypot filled, or form submitted faster than a person could type.
$ts = isset($_POST['ts']) ? (int) $_POST['ts'] : 0;
if (!empty($_POST['website']) || ($ts > 0 && time() - $ts < 3)) {
    back('ok'); // pretend success so bots learn nothing
}

// CSRF
$sent = isset($_POST['csrf']) ? (string) $_POST['csrf'] : '';
if (empty($_SESSION['ee_csrf']) || !hash_equals($_SESSION['ee_csrf'], $sent)) {
    back('error');
}

// Simple per-session rate limit: 3 requests per hour.
$now = time();
$hist = isset($_SESSION['ee_leads']) && is_array($_SESSION['ee_leads']) ? $_SESSION['ee_leads'] : [];
$hist = array_values(array_filter($hist, function ($t) use ($now) { return $now - $t < 3600; }));
if (count($hist) >= 3) {
    back('limit');
}

function field($k, $max)
{
    $v = isset($_POST[$k]) ? (string) $_POST[$k] : '';
    $v = trim(str_replace(["\r", "\0"], '', $v));
    return function_exists('mb_substr') ? mb_substr($v, 0, $max, 'UTF-8') : substr($v, 0, $max);
}

$lead = [
    'time'     => gmdate('Y-m-d H:i:s') . ' UTC',
    'name'     => field('name', 100),
    'email'    => field('email', 150),
    'company'  => field('company', 150),
    'role'     => field('role', 80),
    'size'     => field('size', 40),
    'interest' => field('interest', 80),
    'message'  => field('message', 2000),
    'ip'       => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '',
];

if ($lead['name'] === '' || $lead['company'] === '' || !filter_var($lead['email'], FILTER_VALIDATE_EMAIL)) {
    back('invalid');
}
// Header-injection guard (single-line fields only).
foreach (['name', 'email', 'company', 'role', 'size', 'interest'] as $k) {
    $lead[$k] = str_replace("\n", ' ', $lead[$k]);
}

$saved = false;
$mailed = false;

if (cfg('save_leads')) {
    // Prefer a folder above the web root (never downloadable); fall back to storage/.
    $dir = cfg('leads_dir');
    if ($dir === '') {
        $dir = dirname(EE_ROOT) . '/engineering-excellence-leads';
        if (!is_dir($dir) && !@mkdir($dir, 0750, true)) {
            $dir = EE_ROOT . '/storage';
        }
    }
    if (!is_dir($dir)) {
        @mkdir($dir, 0750, true);
    }
    $file = rtrim($dir, '/') . '/leads.csv';
    $isNew = !is_file($file);
    $fh = @fopen($file, 'ab');
    if ($fh) {
        if (flock($fh, LOCK_EX)) {
            if ($isNew) {
                fputcsv($fh, array_keys($lead));
            }
            // Neutralise spreadsheet formula injection.
            $row = array_map(function ($v) { return preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v; }, array_values($lead));
            $saved = fputcsv($fh, $row) !== false;
            flock($fh, LOCK_UN);
        }
        fclose($fh);
    }
}

if (cfg('send_email')) {
    $to = cfg('lead_to');
    $subject = 'Engineering Excellence enquiry: ' . $lead['company'];
    $body = "New discovery call request from the Engineering Excellence site\n\n";
    foreach ($lead as $k => $v) {
        $body .= str_pad(ucfirst($k) . ':', 11) . $v . "\n";
    }
    $headers = [
        'From: The Final Leap <' . cfg('mail_from') . '>',
        'Reply-To: ' . $lead['name'] . ' <' . $lead['email'] . '>',
        'Content-Type: text/plain; charset=UTF-8',
        'X-Mailer: PHP/' . PHP_VERSION,
    ];
    $mailed = @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers), '-f' . cfg('mail_from'));
}

if (!$saved && !$mailed) {
    back('error');
}

$hist[] = $now;
$_SESSION['ee_leads'] = $hist;
$_SESSION['ee_csrf'] = bin2hex(random_bytes(32)); // rotate token
back('ok');
