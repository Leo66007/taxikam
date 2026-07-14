<?php
/**
 * Sitemap XML (à exposer comme /sitemap.xml via rewrite en production).
 */
header('Content-Type: application/xml; charset=utf-8');
$base = 'https://taxi-kam.ch';
$pages = [
    ''                  => ['priority' => '1.0', 'changefreq' => 'weekly'],
    'reservation.php'   => ['priority' => '0.9', 'changefreq' => 'monthly'],
    'pmr.php'           => ['priority' => '0.9', 'changefreq' => 'monthly'],
    'tarifs.php'        => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'services.php'      => ['priority' => '0.8', 'changefreq' => 'monthly'],
    'devis.php'         => ['priority' => '0.7', 'changefreq' => 'monthly'],
    'a-propos.php'      => ['priority' => '0.5', 'changefreq' => 'yearly'],
    'contact.php'       => ['priority' => '0.6', 'changefreq' => 'yearly'],
    'recrutement.php'   => ['priority' => '0.5', 'changefreq' => 'monthly'],
    'confidentialite.php' => ['priority' => '0.2', 'changefreq' => 'yearly'],
];
$langs = ['fr', 'en', 'de'];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
<?php foreach ($pages as $path => $meta): ?>
  <url>
    <loc><?= $base ?>/<?= $path ?></loc>
    <changefreq><?= $meta['changefreq'] ?></changefreq>
    <priority><?= $meta['priority'] ?></priority>
<?php foreach ($langs as $l): ?>
    <xhtml:link rel="alternate" hreflang="<?= $l ?>" href="<?= $base ?>/<?= $path ?>?lang=<?= $l ?>"/>
<?php endforeach; ?>
  </url>
<?php endforeach; ?>
</urlset>
