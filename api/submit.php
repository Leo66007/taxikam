<?php
/**
 * Point d'entrée unique des formulaires publics.
 * Actions : reservation | pmr | devis | contact | candidature
 * Réponse JSON : { ok: bool, ref?: string, error?: string, field?: string }
 */
require dirname(__DIR__) . '/config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'method']);
    exit;
}

$isMultipart = str_contains($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data');
$in = $isMultipart ? $_POST : (json_decode(file_get_contents('php://input'), true) ?: $_POST);

if (!csrf_check($in['csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'csrf']);
    exit;
}

/* Pot de miel anti-spam : champ invisible qui doit rester vide */
if (!empty($in['website'])) {
    echo json_encode(['ok' => true, 'ref' => new_ref('OK')]);
    exit;
}

$action = $in['action'] ?? '';

function clean(?string $v, int $max = 500): string {
    return mb_substr(trim(strip_tags((string)$v)), 0, $max);
}
function valid_phone(string $v): bool {
    return (bool)preg_match('/^[0-9+ ().\/-]{7,20}$/', $v);
}
function valid_email(string $v): bool {
    return (bool)filter_var($v, FILTER_VALIDATE_EMAIL);
}
function fail(string $error, ?string $field = null): void {
    echo json_encode(['ok' => false, 'error' => $error, 'field' => $field]);
    exit;
}

$now = time();
$base = [
    'created_at' => date('c', $now),
    'lang' => in_array($in['lang'] ?? '', LANGS, true) ? $in['lang'] : LANG,
    'status' => 'new',
];

switch ($action) {

/* ---------------- Réservation standard ---------------- */
case 'reservation':
case 'pmr': {
    $from = clean($in['from'] ?? '', 220);
    $to   = clean($in['to'] ?? '', 220);
    $date = clean($in['date'] ?? '', 10);
    $time = clean($in['time'] ?? '', 5);
    $name = clean($in['name'] ?? '', 120);
    $phone = clean($in['phone'] ?? '', 30);
    $email = clean($in['email'] ?? '', 160);

    if ($from === '') fail('required', 'from');
    if ($to === '') fail('required', 'to');
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) fail('date', 'date');
    if (!preg_match('/^\d{2}:\d{2}$/', $time)) fail('required', 'time');
    if ($name === '') fail('required', 'name');
    if (!valid_phone($phone)) fail('phone', 'phone');
    if ($email !== '' && !valid_email($email)) fail('email', 'email');

    $pickupTs = strtotime($date . ' ' . $time);
    if (!$pickupTs || $pickupTs < $now) fail('date', 'date');
    $minAdvance = (int)setting('booking.min_advance_hours', 36);
    if ($pickupTs < $now + $minAdvance * 3600) fail('advance', 'time');

    $rec = $base + [
        'ref' => new_ref($action === 'pmr' ? 'PMR' : 'RES'),
        'type' => $action,
        'from' => $from,
        'to' => $to,
        'date' => $date,
        'time' => $time,
        'trip_type' => in_array($in['trip_type'] ?? '', ['oneway', 'return'], true) ? $in['trip_type'] : 'oneway',
        'passengers' => max(1, min(30, (int)($in['passengers'] ?? 1))),
        'name' => $name,
        'phone' => $phone,
        'email' => $email,
        'notes' => clean($in['notes'] ?? '', 800),
    ];

    if ($action === 'reservation') {
        $rec['vehicle'] = in_array($in['vehicle'] ?? '', ['taxi', 'vip', 'group'], true) ? $in['vehicle'] : 'taxi';
        $rec['for_whom'] = ($in['for_whom'] ?? '') === 'other' ? 'other' : 'me';
    } else {
        $rec['mobility'] = in_array($in['mobility'] ?? '', ['alone', 'wheel_auto', 'wheel_help', 'walker'], true) ? $in['mobility'] : 'alone';
        $rec['escort'] = ($in['escort'] ?? '') === 'yes' ? 'yes' : 'no';
        $rec['rdv_time'] = preg_match('/^\d{2}:\d{2}$/', $in['rdv_time'] ?? '') ? $in['rdv_time'] : '';
        $rec['arrival_info'] = clean($in['arrival_info'] ?? '', 400);
        $rec['booker'] = ($in['booker'] ?? '') === 'other' ? 'other' : 'self';
        $rec['passenger_name'] = clean($in['passenger_name'] ?? '', 120);
        $rec['passenger_phone'] = clean($in['passenger_phone'] ?? '', 30);
        if ($rec['booker'] === 'other' && $rec['passenger_name'] === '') fail('required', 'passenger_name');
    }

    $list = json_read('reservations.json', []);
    $list[] = $rec;
    json_write('reservations.json', $list);
    echo json_encode(['ok' => true, 'ref' => $rec['ref']]);
    break;
}

/* ---------------- Devis ---------------- */
case 'devis': {
    $name = clean($in['name'] ?? '', 120);
    $phone = clean($in['phone'] ?? '', 30);
    $email = clean($in['email'] ?? '', 160);
    $detail = clean($in['detail'] ?? '', 1500);

    if ($name === '') fail('required', 'name');
    if (!valid_phone($phone)) fail('phone', 'phone');
    if ($email !== '' && !valid_email($email)) fail('email', 'email');
    if ($detail === '') fail('required', 'detail');

    $rec = $base + [
        'ref' => new_ref('DEV'),
        'service' => in_array($in['service'] ?? '', ['taxi', 'vip', 'group', 'pmr', 'transfer'], true) ? $in['service'] : 'taxi',
        'from' => clean($in['from'] ?? '', 220),
        'to' => clean($in['to'] ?? '', 220),
        'date' => clean($in['date'] ?? '', 30),
        'name' => $name,
        'phone' => $phone,
        'email' => $email,
        'detail' => $detail,
    ];
    $list = json_read('devis.json', []);
    $list[] = $rec;
    json_write('devis.json', $list);
    echo json_encode(['ok' => true, 'ref' => $rec['ref']]);
    break;
}

/* ---------------- Contact ---------------- */
case 'contact': {
    $name = clean($in['name'] ?? '', 120);
    $email = clean($in['email'] ?? '', 160);
    $message = clean($in['message'] ?? '', 2500);

    if ($name === '') fail('required', 'name');
    if (!valid_email($email)) fail('email', 'email');
    if ($message === '') fail('required', 'message');

    $rec = $base + [
        'ref' => new_ref('MSG'),
        'subject' => in_array($in['subject'] ?? '', ['reclamation', 'info', 'lost', 'other'], true) ? $in['subject'] : 'other',
        'name' => $name,
        'email' => $email,
        'phone' => clean($in['phone'] ?? '', 30),
        'message' => $message,
    ];
    $list = json_read('messages.json', []);
    $list[] = $rec;
    json_write('messages.json', $list);
    echo json_encode(['ok' => true, 'ref' => $rec['ref']]);
    break;
}

/* ---------------- Candidature (multipart, fichiers) ---------------- */
case 'candidature': {
    $name = clean($in['name'] ?? '', 120);
    $phone = clean($in['phone'] ?? '', 30);
    $email = clean($in['email'] ?? '', 160);
    $address = clean($in['address'] ?? '', 300);
    $permit = clean($in['permit'] ?? '', 160);

    if ($name === '') fail('required', 'name');
    if (!valid_phone($phone)) fail('phone', 'phone');
    if (!valid_email($email)) fail('email', 'email');
    if ($permit === '') fail('required', 'permit');

    $allowed = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
    $maxSize = 10 * 1024 * 1024;
    $stored = [];

    if (!empty($_FILES['docs'])) {
        $files = $_FILES['docs'];
        $count = is_array($files['name']) ? count($files['name']) : 0;
        if ($count > 4) fail('file', 'docs');
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        for ($i = 0; $i < $count; $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
            if ($files['error'][$i] !== UPLOAD_ERR_OK) fail('file', 'docs');
            if ($files['size'][$i] > $maxSize) fail('file', 'docs');
            $mime = finfo_file($finfo, $files['tmp_name'][$i]);
            if (!isset($allowed[$mime])) fail('file', 'docs');
            $ext = $allowed[$mime];
            $safeName = bin2hex(random_bytes(8)) . '.' . $ext;
            if (!is_dir(UPLOAD_PATH)) mkdir(UPLOAD_PATH, 0775, true);
            if (!move_uploaded_file($files['tmp_name'][$i], UPLOAD_PATH . '/' . $safeName)) fail('file', 'docs');
            $stored[] = [
                'file' => $safeName,
                'original' => mb_substr(basename($files['name'][$i]), 0, 120),
                'size' => (int)$files['size'][$i],
            ];
        }
        finfo_close($finfo);
    }

    $rec = $base + [
        'ref' => new_ref('CAN'),
        'name' => $name,
        'phone' => $phone,
        'email' => $email,
        'address' => $address,
        'permit' => $permit,
        'message' => clean($in['message'] ?? '', 1500),
        'docs' => $stored,
    ];
    $list = json_read('candidatures.json', []);
    $list[] = $rec;
    json_write('candidatures.json', $list);
    echo json_encode(['ok' => true, 'ref' => $rec['ref']]);
    break;
}

default:
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'action']);
}
