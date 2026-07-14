<?php
/**
 * En-tête commun. Variables attendues avant include :
 *   $pageKey    ex. 'home' (sert aux metas meta.{key}.title / .desc)
 *   $navActive  ex. 'services'
 *   $bodyClass  classes additionnelles sur <body>
 */
$pageKey   = $pageKey   ?? 'home';
$navActive = $navActive ?? '';
$bodyClass = $bodyClass ?? '';
$pageTitle = t('meta.' . $pageKey . '.title');
$pageDesc  = t('meta.' . $pageKey . '.desc');
$phone     = setting('contact.phone');
$phoneIntl = setting('contact.phone_intl');
$canonical = 'https://taxi-kam.ch' . strtok($_SERVER['REQUEST_URI'], '?');
?><!DOCTYPE html>
<html lang="<?= LANG ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<link rel="canonical" href="<?= e($canonical) ?>">
<?php foreach (LANGS as $l): ?>
<link rel="alternate" hreflang="<?= $l ?>" href="<?= e($canonical) ?>?lang=<?= $l ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e($canonical) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:locale" content="<?= LANG === 'fr' ? 'fr_CH' : (LANG === 'de' ? 'de_CH' : 'en_GB') ?>">
<meta name="theme-color" content="#141311">
<link rel="icon" type="image/svg+xml" href="<?= url('assets/img/favicon.svg') ?>">
<?php if (!empty($preloadImage)): ?>
<link rel="preload" href="<?= url($preloadImage) ?>" as="image" fetchpriority="high">
<?php endif; ?>
<link rel="preload" href="<?= url('assets/fonts/archivo-var.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?= url('assets/fonts/plexmono-500.woff2') ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= url('assets/css/main.css?v=1') ?>">
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'TaxiService',
    'name' => 'Taxi Kam',
    'provider' => [
        '@type' => 'LocalBusiness',
        'name' => 'Taxi-Kam Sàrl',
        'telephone' => $phoneIntl,
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => setting('company.address'),
            'addressLocality' => setting('company.city'),
            'postalCode' => setting('company.zip'),
            'addressCountry' => 'CH',
        ],
        'openingHours' => 'Mo-Su 00:00-24:00',
        'areaServed' => 'Neuchâtel, Suisse',
    ],
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
</script>
</head>
<body class="<?= e(trim($bodyClass)) ?>">
<a class="skip-link" href="#main"><?= LANG === 'fr' ? 'Aller au contenu' : (LANG === 'de' ? 'Zum Inhalt springen' : 'Skip to content') ?></a>

<header class="site-header" id="siteHeader">
  <div class="header-inner">
    <a href="<?= url('index.php') ?>" class="brand" aria-label="Taxi Kam, accueil">
      <img class="brand-logo" src="<?= url('assets/img/taxi-kam-logo-blanc.png') ?>" alt="Taxi-Kam" width="240" height="44">
    </a>

    <nav class="main-nav" aria-label="Navigation principale">
      <a href="<?= url('services.php') ?>" <?= $navActive === 'services' ? 'aria-current="page"' : '' ?>><?= t('nav.services') ?></a>
      <a href="<?= url('tarifs.php') ?>" <?= $navActive === 'tarifs' ? 'aria-current="page"' : '' ?>><?= t('nav.tarifs') ?></a>
      <a href="<?= url('pmr.php') ?>" <?= $navActive === 'pmr' ? 'aria-current="page"' : '' ?>><?= t('nav.pmr') ?></a>
      <a href="<?= url('a-propos.php') ?>" <?= $navActive === 'about' ? 'aria-current="page"' : '' ?>><?= t('nav.about') ?></a>
      <a href="<?= url('contact.php') ?>" <?= $navActive === 'contact' ? 'aria-current="page"' : '' ?>><?= t('nav.contact') ?></a>
    </nav>

    <div class="header-actions">
      <a href="tel:<?= e($phoneIntl) ?>" class="header-phone" aria-label="<?= e(t('misc.phone_label', ['phone' => $phone])) ?>">
        <svg viewBox="0 0 20 20" width="17" height="17" fill="none" aria-hidden="true"><path d="M4.2 2.5h3l1.5 3.8-1.9 1.4a12 12 0 0 0 5.5 5.5l1.4-1.9 3.8 1.5v3a1.7 1.7 0 0 1-1.9 1.7A15.6 15.6 0 0 1 2.5 4.4a1.7 1.7 0 0 1 1.7-1.9Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
        <span class="header-phone-num"><?= e($phone) ?></span>
      </a>
      <a href="<?= url('reservation.php') ?>" class="btn btn-accent btn-sm header-book"><?= t('nav.book') ?></a>
      <button class="nav-toggle" id="navToggle" aria-expanded="false" aria-controls="mobileMenu" aria-label="<?= t('nav.menu') ?>">
        <span></span><span></span>
      </button>
    </div>
  </div>
</header>

<div class="mobile-menu" id="mobileMenu" hidden>
  <nav aria-label="Navigation mobile">
    <a href="<?= url('index.php') ?>"><?= t('misc.breadcrumb_home') ?></a>
    <a href="<?= url('reservation.php') ?>" class="mm-accent"><?= t('nav.book') ?></a>
    <a href="<?= url('services.php') ?>"><?= t('nav.services') ?></a>
    <a href="<?= url('tarifs.php') ?>"><?= t('nav.tarifs') ?></a>
    <a href="<?= url('pmr.php') ?>"><?= t('nav.pmr') ?></a>
    <a href="<?= url('devis.php') ?>"><?= t('nav.devis') ?></a>
    <a href="<?= url('a-propos.php') ?>"><?= t('nav.about') ?></a>
    <a href="<?= url('recrutement.php') ?>"><?= t('nav.jobs') ?></a>
    <a href="<?= url('contact.php') ?>"><?= t('nav.contact') ?></a>
  </nav>
  <div class="mm-footer">
    <a href="tel:<?= e($phoneIntl) ?>" class="btn btn-accent btn-block">
      <?= t('nav.call') ?> &nbsp;<span class="mono"><?= e($phone) ?></span>
    </a>
    <div class="mm-langs" role="group" aria-label="<?= t('footer.lang') ?>">
      <?php foreach (LANGS as $l): ?>
        <a href="<?= e(lang_url($l)) ?>" <?= $l === LANG ? 'aria-current="true"' : '' ?>><?= strtoupper($l) ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<main id="main">
