<?php
/**
 * Taxi Kam — configuration et helpers globaux.
 * Stockage JSON (data/), i18n FR/EN/DE, sessions.
 */

declare(strict_types=1);

date_default_timezone_set('Europe/Zurich');

session_start();

define('ROOT_PATH', __DIR__);
define('DATA_PATH', ROOT_PATH . '/data');
define('UPLOAD_PATH', DATA_PATH . '/uploads');

/* ---------- BASE_URL dynamique (php -S ou vhost Laragon) ---------- */
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$scriptDir = rtrim($scriptDir, '/');
// Les pages à la racine du projet ont dirname == '' ou '/', les sous-dossiers (admin/, api/) remontent d'un cran
if (basename($scriptDir) === 'admin' || basename($scriptDir) === 'api') {
    $scriptDir = dirname($scriptDir);
    $scriptDir = ($scriptDir === '/' || $scriptDir === '\\') ? '' : $scriptDir;
}
define('BASE_URL', $scriptDir === '' ? '' : $scriptDir);

/* ---------- Stockage JSON ---------- */
function json_read(string $file, $default = []) {
    $path = DATA_PATH . '/' . $file;
    if (!is_file($path)) return $default;
    $fp = fopen($path, 'r');
    if (!$fp) return $default;
    flock($fp, LOCK_SH);
    $raw = stream_get_contents($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    $data = json_decode($raw, true);
    return $data === null ? $default : $data;
}

function json_write(string $file, $data): bool {
    $path = DATA_PATH . '/' . $file;
    $fp = fopen($path, 'c+');
    if (!$fp) return false;
    flock($fp, LOCK_EX);
    ftruncate($fp, 0);
    rewind($fp);
    fwrite($fp, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return true;
}

/* ---------- Réglages du site (modifiables via admin) ---------- */
function site_settings(): array {
    static $settings = null;
    if ($settings === null) {
        $settings = json_read('settings.json', []);
    }
    return $settings;
}

function setting(string $key, $default = null) {
    $s = site_settings();
    foreach (explode('.', $key) as $part) {
        if (!is_array($s) || !array_key_exists($part, $s)) return $default;
        $s = $s[$part];
    }
    return $s;
}

/* ---------- i18n ---------- */
const LANGS = ['fr', 'en', 'de'];

function detect_lang(): string {
    if (isset($_GET['lang']) && in_array($_GET['lang'], LANGS, true)) {
        $_SESSION['lang'] = $_GET['lang'];
        setcookie('tk_lang', $_GET['lang'], time() + 31536000, '/');
        return $_GET['lang'];
    }
    if (!empty($_SESSION['lang']) && in_array($_SESSION['lang'], LANGS, true)) return $_SESSION['lang'];
    if (!empty($_COOKIE['tk_lang']) && in_array($_COOKIE['tk_lang'], LANGS, true)) {
        $_SESSION['lang'] = $_COOKIE['tk_lang'];
        return $_COOKIE['tk_lang'];
    }
    return 'fr';
}

define('LANG', detect_lang());

function translations(): array {
    static $tr = null;
    if ($tr === null) {
        $tr = require ROOT_PATH . '/i18n/' . LANG . '.php';
        if (LANG !== 'fr') {
            $fallback = require ROOT_PATH . '/i18n/fr.php';
            $tr = array_merge($fallback, $tr);
        }
    }
    return $tr;
}

function t(string $key, array $vars = []): string {
    $tr = translations();
    $text = $tr[$key] ?? $key;
    foreach ($vars as $k => $v) $text = str_replace('{' . $k . '}', (string)$v, $text);
    return $text;
}

/** URL de la page courante dans une autre langue (conserve la page + query). */
function lang_url(string $lang): string {
    $qs = $_GET;
    $qs['lang'] = $lang;
    $path = strtok($_SERVER['REQUEST_URI'], '?');
    return $path . '?' . http_build_query($qs);
}

/* ---------- Échappement ---------- */
function e(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string {
    return BASE_URL . '/' . ltrim($path, '/');
}

/* ---------- CSRF ---------- */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(24));
    return $_SESSION['csrf'];
}

function csrf_check(?string $token): bool {
    return !empty($token) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $token);
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/* ---------- Identifiants courts pour les demandes ---------- */
function new_ref(string $prefix): string {
    return $prefix . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
}

/* ---------- Admin ---------- */
function admin_logged(): bool {
    return !empty($_SESSION['tk_admin']);
}

function require_admin(): void {
    if (!admin_logged()) {
        header('Location: ' . url('admin/index.php'));
        exit;
    }
}

/* ---------- Formatage ---------- */
function chf(float $n): string {
    $formatted = number_format($n, 2, '.', "'");
    return 'CHF ' . $formatted;
}

function format_date_lang(string $isoDate): string {
    $ts = strtotime($isoDate);
    if (!$ts) return $isoDate;
    $months = [
        'fr' => ['janvier','février','mars','avril','mai','juin','juillet','août','septembre','octobre','novembre','décembre'],
        'en' => ['January','February','March','April','May','June','July','August','September','October','November','December'],
        'de' => ['Januar','Februar','März','April','Mai','Juni','Juli','August','September','Oktober','November','Dezember'],
    ];
    $m = $months[LANG][(int)date('n', $ts) - 1];
    if (LANG === 'en') return $m . ' ' . date('j, Y', $ts);
    if (LANG === 'de') return date('j. ', $ts) . $m . date(' Y', $ts);
    return date('j ', $ts) . $m . date(' Y', $ts);
}
