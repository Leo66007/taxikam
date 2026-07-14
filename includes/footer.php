<?php
$phone     = setting('contact.phone');
$phoneIntl = setting('contact.phone_intl');
?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="<?= url('index.php') ?>" class="brand" aria-label="Taxi Kam, accueil">
          <img class="brand-logo" src="<?= url('assets/img/taxi-kam-logo-blanc.png') ?>" alt="Taxi-Kam" width="240" height="44">
        </a>
        <p><?= t('footer.tagline') ?></p>
        <a class="footer-phone mono" href="tel:<?= e($phoneIntl) ?>"><?= e($phone) ?></a>
      </div>

      <nav class="footer-col" aria-label="<?= t('footer.nav.title') ?>">
        <h2><?= t('footer.nav.title') ?></h2>
        <a href="<?= url('reservation.php') ?>"><?= t('nav.book') ?></a>
        <a href="<?= url('services.php') ?>"><?= t('nav.services') ?></a>
        <a href="<?= url('tarifs.php') ?>"><?= t('nav.tarifs') ?></a>
        <a href="<?= url('pmr.php') ?>"><?= t('nav.pmr') ?></a>
        <a href="<?= url('devis.php') ?>"><?= t('nav.devis') ?></a>
      </nav>

      <nav class="footer-col" aria-label="<?= t('footer.legal.title') ?>">
        <h2><?= t('footer.legal.title') ?></h2>
        <a href="<?= url('a-propos.php') ?>"><?= t('nav.about') ?></a>
        <a href="<?= url('recrutement.php') ?>"><?= t('nav.jobs') ?></a>
        <a href="<?= url('contact.php') ?>"><?= t('nav.contact') ?></a>
        <a href="<?= url('confidentialite.php') ?>"><?= t('footer.privacy') ?></a>
      </nav>

      <div class="footer-col">
        <h2><?= t('footer.contact.title') ?></h2>
        <address>
          <?= e(setting('company.legal')) ?><br>
          <?= e(setting('company.address')) ?><br>
          <?= e(setting('company.zip') . ' ' . setting('company.city')) ?>
        </address>
        <div class="footer-langs" role="group" aria-label="<?= t('footer.lang') ?>">
          <?php foreach (LANGS as $l): ?>
            <a href="<?= e(lang_url($l)) ?>" <?= $l === LANG ? 'aria-current="true"' : '' ?>><?= strtoupper($l) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <?= date('Y') ?> Taxi-Kam Sàrl, <?= e(setting('company.city')) ?>. <?= t('footer.rights') ?>.</span>
    </div>
  </div>
</footer>

<div class="mobile-bar" role="navigation" aria-label="Actions rapides">
  <a href="tel:<?= e($phoneIntl) ?>" class="mb-call">
    <svg viewBox="0 0 20 20" width="18" height="18" fill="none" aria-hidden="true"><path d="M4.2 2.5h3l1.5 3.8-1.9 1.4a12 12 0 0 0 5.5 5.5l1.4-1.9 3.8 1.5v3a1.7 1.7 0 0 1-1.9 1.7A15.6 15.6 0 0 1 2.5 4.4a1.7 1.7 0 0 1 1.7-1.9Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
    <?= t('mobilebar.call') ?>
  </a>
  <a href="<?= url('reservation.php') ?>" class="mb-book"><?= t('mobilebar.book') ?></a>
</div>

<script src="<?= url('assets/js/main.js?v=1') ?>" defer></script>
<?php if (!empty($extraScripts)) foreach ($extraScripts as $src): ?>
<script src="<?= url($src) ?>" defer></script>
<?php endforeach; ?>
</body>
</html>
