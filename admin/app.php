<?php
/**
 * Espace administrateur — tableau de bord et gestion.
 * Vues : dashboard | reservations | devis | messages | candidatures | contenu
 */
require dirname(__DIR__) . '/config.php';
require_admin();

/* ---------------- Configuration des types ---------------- */
$TYPES = [
    'reservations' => [
        'file' => 'reservations.json',
        'title' => 'Réservations',
        'flow' => ['new' => ['confirmed', 'cancelled'], 'confirmed' => ['done', 'cancelled'], 'done' => [], 'cancelled' => ['new']],
        'statuses' => ['new', 'confirmed', 'done', 'cancelled'],
    ],
    'devis' => [
        'file' => 'devis.json',
        'title' => 'Demandes de devis',
        'flow' => ['new' => ['answered'], 'answered' => ['closed'], 'closed' => ['new']],
        'statuses' => ['new', 'answered', 'closed'],
    ],
    'messages' => [
        'file' => 'messages.json',
        'title' => 'Messages',
        'flow' => ['new' => ['read'], 'read' => ['treated', 'archived'], 'treated' => ['archived'], 'archived' => ['new']],
        'statuses' => ['new', 'read', 'treated', 'archived'],
    ],
    'candidatures' => [
        'file' => 'candidatures.json',
        'title' => 'Candidatures',
        'flow' => ['new' => ['reviewed'], 'reviewed' => ['accepted', 'rejected'], 'accepted' => [], 'rejected' => ['new']],
        'statuses' => ['new', 'reviewed', 'accepted', 'rejected'],
    ],
];

$STATUS_LABELS = [
    'new' => 'Nouveau', 'confirmed' => 'Confirmée', 'done' => 'Terminée', 'cancelled' => 'Annulée',
    'answered' => 'Répondu', 'closed' => 'Clos',
    'read' => 'Lu', 'treated' => 'Traité', 'archived' => 'Archivé',
    'reviewed' => 'Étudiée', 'accepted' => 'Acceptée', 'rejected' => 'Refusée',
];

$SUBJECT_LABELS = ['reclamation' => 'Réclamation', 'info' => 'Information', 'lost' => 'Objet perdu', 'other' => 'Autre'];
$SERVICE_LABELS = ['taxi' => 'Taxi', 'vip' => 'VIP', 'group' => 'Groupe', 'pmr' => 'PMR', 'transfer' => 'Transfert'];
$MOBILITY_LABELS = ['alone' => 'Se déplace seul(e)', 'wheel_auto' => 'Chaise roulante, autonome', 'wheel_help' => 'Chaise roulante, avec aide', 'walker' => 'Déambulateur'];

/* ---------------- Actions POST ---------------- */
$savedNote = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? null)) { http_response_code(403); exit('CSRF'); }

    if (($_POST['do'] ?? '') === 'status') {
        $type = $_POST['type'] ?? '';
        if (isset($TYPES[$type])) {
            $list = json_read($TYPES[$type]['file'], []);
            foreach ($list as &$rec) {
                if (($rec['ref'] ?? '') === ($_POST['ref'] ?? '') && in_array($_POST['status'] ?? '', $TYPES[$type]['statuses'], true)) {
                    $rec['status'] = $_POST['status'];
                    $rec['updated_at'] = date('c');
                }
            }
            unset($rec);
            json_write($TYPES[$type]['file'], $list);
        }
        header('Location: app.php?' . http_build_query(['view' => $type, 'q' => $_POST['q'] ?? '', 'status' => $_POST['filter'] ?? '']));
        exit;
    }

    if (($_POST['do'] ?? '') === 'save_content') {
        $s = json_read('settings.json', []);
        $s['contact']['phone'] = trim($_POST['phone'] ?? $s['contact']['phone']);
        $s['contact']['phone_intl'] = trim($_POST['phone_intl'] ?? $s['contact']['phone_intl']);
        $s['contact']['email'] = trim($_POST['email'] ?? $s['contact']['email']);
        $s['company']['address'] = trim($_POST['address'] ?? $s['company']['address']);
        $s['company']['zip'] = trim($_POST['zip'] ?? $s['company']['zip']);
        $s['company']['city'] = trim($_POST['city'] ?? $s['company']['city']);
        $s['booking']['min_advance_hours'] = max(1, (int)($_POST['min_advance'] ?? 36));
        $s['bons']['valeur'] = (float)($_POST['bons_valeur'] ?? 100);
        $s['bons']['prix'] = (float)($_POST['bons_prix'] ?? 85);
        foreach (['ville', 'hors_ville', 'avs_etudiants', 'handicap'] as $cat) {
            foreach (['km', 'prise_en_charge', 'attente_heure', 'minimum', 'bagage', 'accompagnement_heure'] as $k) {
                $key = $cat . '_' . $k;
                if (isset($_POST[$key]) && $_POST[$key] !== '') {
                    $s['tarifs'][$cat][$k] = round((float)str_replace(',', '.', $_POST[$key]), 2);
                }
            }
        }
        $zones = array_values(array_filter(array_map('trim', explode("\n", $_POST['zones'] ?? ''))));
        if ($zones) $s['zones'] = $zones;
        json_write('settings.json', $s);
        header('Location: app.php?view=contenu&saved=1');
        exit;
    }

    if (($_POST['do'] ?? '') === 'password') {
        $creds = json_read('admin.json', []);
        if (password_verify($_POST['old'] ?? '', $creds['hash'] ?? '') && strlen($_POST['new'] ?? '') >= 8) {
            $creds['hash'] = password_hash($_POST['new'], PASSWORD_DEFAULT);
            json_write('admin.json', $creds);
            header('Location: app.php?view=contenu&saved=2');
        } else {
            header('Location: app.php?view=contenu&saved=0');
        }
        exit;
    }
}

/* ---------------- Vue courante ---------------- */
$view = $_GET['view'] ?? 'dashboard';
if (!isset($TYPES[$view]) && !in_array($view, ['dashboard', 'contenu'], true)) $view = 'dashboard';
$q = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? '';

function count_new(array $TYPES, string $type): int {
    $n = 0;
    foreach (json_read($TYPES[$type]['file'], []) as $r) {
        if (($r['status'] ?? '') === 'new') $n++;
    }
    return $n;
}

function fmt_dt(?string $iso): string {
    $ts = $iso ? strtotime($iso) : false;
    return $ts ? date('d.m.Y H:i', $ts) : '';
}

function status_pill(string $status, array $LABELS): string {
    $label = $LABELS[$status] ?? $status;
    return '<span class="status-pill status-' . e($status) . '">' . e($label) . '</span>';
}

function field(string $label, string $value, bool $html = false): void {
    if ($value === '') return;
    echo '<div class="rec-field"><dt>' . e($label) . '</dt><dd>' . ($html ? $value : e($value)) . '</dd></div>';
}

$counts = [];
foreach ($TYPES as $key => $cfg) $counts[$key] = count_new($TYPES, $key);
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($TYPES[$view]['title'] ?? ($view === 'contenu' ? 'Contenu' : 'Tableau de bord')) ?> · Administration Taxi Kam</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" type="image/svg+xml" href="<?= url('assets/img/favicon.svg') ?>">
<link rel="stylesheet" href="<?= url('assets/css/main.css?v=1') ?>">
<link rel="stylesheet" href="<?= url('assets/css/admin.css?v=1') ?>">
</head>
<body class="admin-body">
<div class="admin-shell">

  <aside class="admin-side">
    <a href="app.php" class="brand" aria-label="Tableau de bord">
      <img class="brand-logo" src="<?= url('assets/img/taxi-kam-logo-blanc.png') ?>" alt="Taxi-Kam admin" width="240" height="44">
    </a>
    <a class="side-link <?= $view === 'dashboard' ? 'active' : '' ?>" href="app.php">Tableau de bord</a>
    <?php foreach ($TYPES as $key => $cfg): ?>
      <a class="side-link <?= $view === $key ? 'active' : '' ?>" href="app.php?view=<?= $key ?>">
        <?= e($cfg['title']) ?>
        <?php if ($counts[$key]): ?><span class="side-count"><?= $counts[$key] ?></span><?php endif; ?>
      </a>
    <?php endforeach; ?>
    <a class="side-link <?= $view === 'contenu' ? 'active' : '' ?>" href="app.php?view=contenu">Contenu du site</a>
    <div class="side-bottom">
      <a class="side-link" href="<?= url('index.php') ?>" target="_blank" rel="noopener">Voir le site</a>
      <a class="side-link" href="logout.php">Déconnexion</a>
    </div>
  </aside>

  <main class="admin-main">
<?php /* ==================== TABLEAU DE BORD ==================== */
if ($view === 'dashboard'):
    $totalToday = 0;
    foreach ($TYPES as $cfg) {
        foreach (json_read($cfg['file'], []) as $r) {
            if (date('Y-m-d', strtotime($r['created_at'] ?? 'now')) === date('Y-m-d')) $totalToday++;
        }
    }
?>
    <div class="admin-head"><h1>Tableau de bord</h1></div>
    <div class="stat-grid">
      <?php foreach ($TYPES as $key => $cfg): ?>
      <a class="stat-tile <?= $counts[$key] ? 'alert' : '' ?>" href="app.php?view=<?= $key ?>">
        <span class="st-num"><?= $counts[$key] ?></span>
        <span class="st-label"><?= e($cfg['title']) ?> · nouvelles</span>
      </a>
      <?php endforeach; ?>
    </div>

    <?php
    /* Les 8 dernières entrées, tous types confondus */
    $latest = [];
    foreach ($TYPES as $key => $cfg) {
        foreach (json_read($cfg['file'], []) as $r) {
            $r['_type'] = $key;
            $latest[] = $r;
        }
    }
    usort($latest, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
    $latest = array_slice($latest, 0, 8);
    ?>
    <h2 style="font-size:1.1rem;margin-bottom:14px;">Dernières demandes</h2>
    <?php if (!$latest): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 13h4l2 3h4l2-3h4" stroke-linecap="round" stroke-linejoin="round"/><path d="M6 5h12l2 8v6H4v-6l2-8Z" stroke-linejoin="round"/></svg>
        <p>Rien pour l'instant. Les demandes envoyées depuis le site apparaîtront ici.</p>
      </div>
    <?php else: ?>
      <div class="rec-list">
        <?php foreach ($latest as $r): ?>
        <a class="rec-card" style="display:grid;grid-template-columns:minmax(90px,auto) 1fr auto auto;gap:16px;align-items:center;padding:16px 20px;" href="app.php?view=<?= e($r['_type']) ?>&q=<?= urlencode($r['ref'] ?? '') ?>">
          <span class="rec-ref"><?= e($r['ref'] ?? '') ?></span>
          <span class="rec-title"><?= e($r['name'] ?? '') ?><small><?= e($TYPES[$r['_type']]['title']) ?></small></span>
          <span class="rec-when"><?= e(fmt_dt($r['created_at'] ?? null)) ?></span>
          <?= status_pill($r['status'] ?? 'new', $STATUS_LABELS) ?>
        </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

<?php /* ==================== LISTES ==================== */
elseif (isset($TYPES[$view])):
    $cfg = $TYPES[$view];
    $list = json_read($cfg['file'], []);
    usort($list, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
    $filtered = array_filter($list, function ($r) use ($q, $statusFilter) {
        if ($statusFilter !== '' && ($r['status'] ?? '') !== $statusFilter) return false;
        if ($q !== '') {
            $hay = mb_strtolower(json_encode($r, JSON_UNESCAPED_UNICODE));
            if (mb_strpos($hay, mb_strtolower($q)) === false) return false;
        }
        return true;
    });
?>
    <div class="admin-head">
      <h1><?= e($cfg['title']) ?></h1>
      <span style="color:var(--text-dim);font-size:0.9rem;"><?= count($filtered) ?> / <?= count($list) ?></span>
    </div>

    <div class="filter-bar">
      <form method="get" style="display:contents;">
        <input type="hidden" name="view" value="<?= e($view) ?>">
        <?php if ($statusFilter): ?><input type="hidden" name="status" value="<?= e($statusFilter) ?>"><?php endif; ?>
        <input type="search" name="q" value="<?= e($q) ?>" placeholder="Rechercher (nom, adresse, réf…)" aria-label="Rechercher">
      </form>
      <a class="filter-chip <?= $statusFilter === '' ? 'active' : '' ?>" href="app.php?view=<?= e($view) ?>&q=<?= urlencode($q) ?>">Toutes</a>
      <?php foreach ($cfg['statuses'] as $st): ?>
        <a class="filter-chip <?= $statusFilter === $st ? 'active' : '' ?>" href="app.php?view=<?= e($view) ?>&status=<?= $st ?>&q=<?= urlencode($q) ?>"><?= e($STATUS_LABELS[$st]) ?></a>
      <?php endforeach; ?>
    </div>

    <?php if (!$filtered): ?>
      <div class="empty-state">
        <svg viewBox="0 0 24 24" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5" stroke-linecap="round"/></svg>
        <p><?= $q || $statusFilter ? 'Aucun résultat pour ces critères.' : 'Rien pour l\'instant.' ?></p>
      </div>
    <?php else: ?>
      <div class="rec-list">
        <?php foreach ($filtered as $r): $status = $r['status'] ?? 'new'; ?>
        <details class="rec-card" <?= ($q !== '' || count($filtered) === 1) ? 'open' : '' ?>>
          <summary>
            <span class="rec-ref"><?= e($r['ref'] ?? '') ?></span>
            <span class="rec-title">
              <?= e($r['name'] ?? '') ?>
              <small>
                <?php if ($view === 'reservations'): ?>
                  <?= e(($r['from'] ?? '') . ' → ' . ($r['to'] ?? '')) ?><?= ($r['type'] ?? '') === 'pmr' ? ' · PMR' : '' ?>
                <?php elseif ($view === 'devis'): ?>
                  <?= e($SERVICE_LABELS[$r['service'] ?? ''] ?? '') ?><?= !empty($r['to']) ? e(' · vers ' . $r['to']) : '' ?>
                <?php elseif ($view === 'messages'): ?>
                  <?= e($SUBJECT_LABELS[$r['subject'] ?? ''] ?? '') ?>
                <?php else: ?>
                  <?= e($r['permit'] ?? '') ?>
                <?php endif; ?>
              </small>
            </span>
            <span class="rec-when"><?= e(fmt_dt($r['created_at'] ?? null)) ?></span>
            <?= status_pill($status, $STATUS_LABELS) ?>
          </summary>
          <div class="rec-body">
            <dl class="rec-fields">
              <?php if ($view === 'reservations'): ?>
                <?php field('Départ', $r['from'] ?? ''); ?>
                <?php field('Arrivée', $r['to'] ?? ''); ?>
                <?php field('Prise en charge', ($r['date'] ?? '') . ' à ' . ($r['time'] ?? '')); ?>
                <?php field('Trajet', ($r['trip_type'] ?? '') === 'return' ? 'Aller-retour' : 'Aller simple'); ?>
                <?php field('Passagers', (string)($r['passengers'] ?? '')); ?>
                <?php if (($r['type'] ?? '') === 'pmr'): ?>
                  <?php field('Mobilité', $MOBILITY_LABELS[$r['mobility'] ?? ''] ?? ''); ?>
                  <?php field('Accompagnement', ($r['escort'] ?? '') === 'yes' ? 'Oui' : 'Non'); ?>
                  <?php field('Heure du rendez-vous', $r['rdv_time'] ?? ''); ?>
                  <?php field('Précisions arrivée', $r['arrival_info'] ?? ''); ?>
                  <?php field('Personne transportée', trim(($r['passenger_name'] ?? '') . ' ' . ($r['passenger_phone'] ?? ''))); ?>
                <?php else: ?>
                  <?php field('Service', strtoupper($r['vehicle'] ?? 'taxi')); ?>
                  <?php field('Pour', ($r['for_whom'] ?? '') === 'other' ? 'Une autre personne / groupe' : 'Le client'); ?>
                <?php endif; ?>
              <?php elseif ($view === 'devis'): ?>
                <?php field('Service', $SERVICE_LABELS[$r['service'] ?? ''] ?? ''); ?>
                <?php field('Départ', $r['from'] ?? ''); ?>
                <?php field('Arrivée', $r['to'] ?? ''); ?>
                <?php field('Date souhaitée', $r['date'] ?? ''); ?>
              <?php elseif ($view === 'messages'): ?>
                <?php field('Objet', $SUBJECT_LABELS[$r['subject'] ?? ''] ?? ''); ?>
              <?php else: ?>
                <?php field('Adresse', $r['address'] ?? ''); ?>
                <?php field('Permis', $r['permit'] ?? ''); ?>
              <?php endif; ?>
              <?php field('Téléphone', '<a href="tel:' . e($r['phone'] ?? '') . '">' . e($r['phone'] ?? '') . '</a>', true); ?>
              <?php if (!empty($r['email'])) field('E-mail', '<a href="mailto:' . e($r['email']) . '">' . e($r['email']) . '</a>', true); ?>
              <?php field('Langue', strtoupper($r['lang'] ?? 'fr')); ?>
            </dl>

            <?php $noteText = $r['notes'] ?? $r['detail'] ?? $r['message'] ?? ''; ?>
            <?php if ($noteText !== ''): ?><div class="rec-notes"><?= e($noteText) ?></div><?php endif; ?>

            <?php if ($view === 'candidatures' && !empty($r['docs'])): ?>
              <div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:18px;">
                <?php foreach ($r['docs'] as $doc): ?>
                  <a class="doc-chip" href="download.php?f=<?= urlencode($doc['file']) ?>&n=<?= urlencode($doc['original']) ?>">
                    <svg viewBox="0 0 20 20" width="15" height="15" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path d="M10 3v9m0 0-3.5-3.5M10 12l3.5-3.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 14v2a1.5 1.5 0 0 0 1.5 1.5h9A1.5 1.5 0 0 0 16 16v-2" stroke-linecap="round"/></svg>
                    <?= e($doc['original']) ?>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <div class="rec-actions">
              <?php foreach (($cfg['flow'][$status] ?? []) as $i => $next): ?>
              <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="do" value="status">
                <input type="hidden" name="type" value="<?= e($view) ?>">
                <input type="hidden" name="ref" value="<?= e($r['ref'] ?? '') ?>">
                <input type="hidden" name="status" value="<?= e($next) ?>">
                <input type="hidden" name="q" value="<?= e($q) ?>">
                <input type="hidden" name="filter" value="<?= e($statusFilter) ?>">
                <button type="submit" class="btn-status <?= $i === 0 && !in_array($next, ['cancelled', 'rejected', 'archived'], true) ? 'primary' : (in_array($next, ['cancelled', 'rejected'], true) ? 'danger' : '') ?>">
                  <?= e($STATUS_LABELS[$next]) ?>
                </button>
              </form>
              <?php endforeach; ?>
            </div>
          </div>
        </details>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

<?php /* ==================== CONTENU ==================== */
else:
    $s = json_read('settings.json', []);
    $saved = $_GET['saved'] ?? null;
?>
    <div class="admin-head"><h1>Contenu du site</h1></div>

    <?php if ($saved === '1'): ?><div class="saved-note">Modifications enregistrées. Elles sont visibles immédiatement sur le site.</div><?php endif; ?>
    <?php if ($saved === '2'): ?><div class="saved-note">Mot de passe modifié.</div><?php endif; ?>
    <?php if ($saved === '0'): ?><div class="login-error">Échec : ancien mot de passe incorrect ou nouveau mot de passe trop court (8 caractères min.).</div><?php endif; ?>

    <form method="post" class="content-form">
      <?= csrf_field() ?>
      <input type="hidden" name="do" value="save_content">

      <div class="content-card">
        <h2>Coordonnées</h2>
        <div class="content-grid">
          <div class="field"><label>Téléphone affiché</label><input type="text" name="phone" value="<?= e($s['contact']['phone'] ?? '') ?>"></div>
          <div class="field"><label>Téléphone international (tel:)</label><input type="text" name="phone_intl" value="<?= e($s['contact']['phone_intl'] ?? '') ?>"></div>
          <div class="field"><label>E-mail</label><input type="text" name="email" value="<?= e($s['contact']['email'] ?? '') ?>"></div>
          <div class="field"><label>Adresse</label><input type="text" name="address" value="<?= e($s['company']['address'] ?? '') ?>"></div>
          <div class="field"><label>NPA</label><input type="text" name="zip" value="<?= e($s['company']['zip'] ?? '') ?>"></div>
          <div class="field"><label>Ville</label><input type="text" name="city" value="<?= e($s['company']['city'] ?? '') ?>"></div>
        </div>
      </div>

      <?php
      $tarifFields = [
          'km' => 'Prix au km (CHF)',
          'prise_en_charge' => 'Prise en charge (CHF)',
          'attente_heure' => 'Heure d\'attente (CHF)',
          'minimum' => 'Course minimum (CHF)',
          'bagage' => 'Bagage (CHF/pce)',
          'accompagnement_heure' => 'Accompagnement (CHF/h)',
      ];
      $tarifTitles = ['ville' => 'Tarif en ville', 'hors_ville' => 'Tarif hors ville', 'avs_etudiants' => 'Tarif AVS / étudiants', 'handicap' => 'Tarif handicap / PMR'];
      foreach ($tarifTitles as $cat => $title): ?>
      <div class="content-card">
        <h2><?= e($title) ?></h2>
        <div class="content-grid-3">
          <?php foreach ($tarifFields as $k => $label): ?>
            <?php if (isset($s['tarifs'][$cat][$k])): ?>
            <div class="field">
              <label><?= e($label) ?></label>
              <input type="text" inputmode="decimal" name="<?= $cat . '_' . $k ?>" value="<?= e(number_format((float)$s['tarifs'][$cat][$k], 2, '.', '')) ?>">
            </div>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>

      <div class="content-card">
        <h2>Réservation et bons</h2>
        <div class="content-grid-3">
          <div class="field"><label>Délai minimum en ligne (heures)</label><input type="text" inputmode="numeric" name="min_advance" value="<?= e((string)($s['booking']['min_advance_hours'] ?? 36)) ?>"></div>
          <div class="field"><label>Carnet : valeur (CHF)</label><input type="text" inputmode="decimal" name="bons_valeur" value="<?= e((string)($s['bons']['valeur'] ?? 100)) ?>"></div>
          <div class="field"><label>Carnet : prix (CHF)</label><input type="text" inputmode="decimal" name="bons_prix" value="<?= e((string)($s['bons']['prix'] ?? 85)) ?>"></div>
        </div>
      </div>

      <div class="content-card">
        <h2>Zones desservies</h2>
        <div class="field">
          <label>Une zone par ligne (la première est la base)</label>
          <textarea name="zones" rows="8" style="min-height:170px;"><?= e(implode("\n", $s['zones'] ?? [])) ?></textarea>
        </div>
      </div>

      <button type="submit" class="btn btn-accent btn-lg">Enregistrer les modifications</button>
    </form>

    <form method="post" class="content-form" style="margin-top:34px;">
      <?= csrf_field() ?>
      <input type="hidden" name="do" value="password">
      <div class="content-card">
        <h2>Mot de passe administrateur</h2>
        <div class="content-grid">
          <div class="field"><label>Ancien mot de passe</label><input type="password" name="old" autocomplete="current-password"></div>
          <div class="field"><label>Nouveau (8 caractères min.)</label><input type="password" name="new" autocomplete="new-password"></div>
        </div>
        <button type="submit" class="btn btn-ghost">Changer le mot de passe</button>
      </div>
    </form>
<?php endif; ?>
  </main>
</div>
</body>
</html>
