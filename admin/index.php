<?php
/**
 * Espace administrateur — connexion.
 * Identifiants par défaut : admin / taxikam2026 (data/admin.json).
 */
require dirname(__DIR__) . '/config.php';

/* Bootstrap du compte admin au premier lancement */
if (!is_file(DATA_PATH . '/admin.json')) {
    json_write('admin.json', [
        'user' => 'admin',
        'hash' => password_hash('taxikam2026', PASSWORD_DEFAULT),
    ]);
}

if (admin_logged()) {
    header('Location: app.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check($_POST['csrf'] ?? null)) {
        $error = 'Session expirée, réessayez.';
    } else {
        $creds = json_read('admin.json', []);
        $user = trim($_POST['user'] ?? '');
        $pass = $_POST['pass'] ?? '';
        if ($user === ($creds['user'] ?? '') && password_verify($pass, $creds['hash'] ?? '')) {
            session_regenerate_id(true);
            $_SESSION['tk_admin'] = true;
            header('Location: app.php');
            exit;
        }
        usleep(400000); /* freine les essais en rafale */
        $error = 'Identifiants incorrects.';
    }
}
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Administration · Taxi Kam</title>
<meta name="robots" content="noindex, nofollow">
<link rel="icon" type="image/svg+xml" href="<?= url('assets/img/favicon.svg') ?>">
<link rel="stylesheet" href="<?= url('assets/css/main.css?v=1') ?>">
<link rel="stylesheet" href="<?= url('assets/css/admin.css?v=1') ?>">
</head>
<body class="admin-body">
<main class="login-wrap">
  <form method="post" class="login-card">
    <div class="brand" style="justify-content:center;margin-bottom:26px;">
      <img class="brand-logo" src="<?= url('assets/img/taxi-kam-logo-blanc.png') ?>" alt="Taxi-Kam" width="240" height="44">
    </div>
    <h1>Administration</h1>
    <?php if ($error): ?><p class="login-error"><?= e($error) ?></p><?php endif; ?>
    <?= csrf_field() ?>
    <div class="field">
      <label for="user">Utilisateur</label>
      <input type="text" id="user" name="user" autocomplete="username" required autofocus>
    </div>
    <div class="field">
      <label for="pass">Mot de passe</label>
      <input type="password" id="pass" name="pass" autocomplete="current-password" required>
    </div>
    <button type="submit" class="btn btn-accent btn-block">Se connecter</button>
    <a class="login-back" href="<?= url('index.php') ?>">&larr; Retour au site</a>
  </form>
</main>
</body>
</html>
