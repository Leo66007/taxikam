<?php
/**
 * Téléchargement sécurisé des documents de candidature.
 * Réservé à l'admin ; sert data/uploads/<hash>.<ext> sous le nom d'origine.
 */
require dirname(__DIR__) . '/config.php';
require_admin();

$file = basename($_GET['f'] ?? '');
if (!preg_match('/^[a-f0-9]{16}\.(pdf|jpg|png)$/', $file)) {
    http_response_code(400);
    exit('Fichier invalide');
}
$path = UPLOAD_PATH . '/' . $file;
if (!is_file($path)) {
    http_response_code(404);
    exit('Introuvable');
}

$original = preg_replace('/[^\w. \-()\[\]]/u', '_', $_GET['n'] ?? $file);
$mime = ['pdf' => 'application/pdf', 'jpg' => 'image/jpeg', 'png' => 'image/png'][pathinfo($file, PATHINFO_EXTENSION)];

header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: attachment; filename="' . $original . '"');
header('X-Content-Type-Options: nosniff');
readfile($path);
