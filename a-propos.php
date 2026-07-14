<?php
require __DIR__ . '/config.php';
$pageKey = 'about';
$navActive = 'about';
$phone = setting('contact.phone');
$phoneIntl = setting('contact.phone_intl');
include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
  <div class="container">
    <h1 class="display" style="max-width:18ch;"><?= t('about.title') ?></h1>
    <p class="lead"><?= t('about.sub') ?></p>
  </div>
</div>

<section style="padding-top:0;">
  <div class="container">
    <div class="pmr-highlight" style="align-items:center;">
      <div class="rv">
        <p style="font-size:1.1rem;line-height:1.75;max-width:60ch;"><?= t('about.text1') ?></p>
        <p style="font-size:1.1rem;line-height:1.75;max-width:60ch;margin-top:22px;color:var(--text-dim);"><?= t('about.text2') ?></p>
      </div>
      <div class="photo-card rv" style="aspect-ratio:4/3;">
        <img src="<?= url('assets/img/taxi-sign.jpg') ?>" alt="<?= e(t('img.about.alt')) ?>" loading="lazy" width="1400" height="980">
      </div>
    </div>
  </div>
</section>

<!-- Garanties -->
<div class="paper-panel on-paper" style="margin-bottom: clamp(64px, 9vw, 120px);">
  <div class="section-head rv">
    <h2 class="display"><?= t('about.values.title') ?></h2>
  </div>
  <div class="why-grid grid-4">
    <?php
    $vals = [
        ['about.val.welcome', 'about.val.welcome.text', '<path d="M12 21s-7-4.6-7-10a7 7 0 0 1 14 0c0 5.4-7 10-7 10Z" stroke-linejoin="round"/>'],
        ['about.val.comfort', 'about.val.comfort.text', '<path d="M4 15.5 5.8 9a2 2 0 0 1 1.9-1.5h8.6A2 2 0 0 1 18.2 9l1.8 6.5" stroke-linecap="round"/><rect x="3" y="15.5" width="18" height="4.5" rx="1.6"/>'],
        ['about.val.dispo', 'about.val.dispo.text', '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2" stroke-linecap="round"/>'],
        ['about.val.secure', 'about.val.secure.text', '<path d="M12 3 5 6v5c0 4.4 3 8.4 7 9.5 4-1.1 7-5.1 7-9.5V6l-7-3Z" stroke-linejoin="round"/><path d="m8.8 12 2.2 2.2 4-4.4" stroke-linecap="round" stroke-linejoin="round"/>'],
    ];
    foreach ($vals as $i => $v): ?>
    <article class="why-card rv" style="grid-column:span 1;<?= $i === 0 ? 'background:var(--accent);' : '' ?>">
      <span class="why-icon" aria-hidden="true" <?= $i === 0 ? 'style="background:rgba(25,23,19,0.12);color:var(--accent-ink);"' : '' ?>>
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><?= $v[2] ?></svg>
      </span>
      <h3 <?= $i === 0 ? 'style="color:var(--accent-ink);"' : '' ?>><?= t($v[0]) ?></h3>
      <p <?= $i === 0 ? 'style="color:rgba(25,23,19,0.75);"' : '' ?>><?= t($v[1]) ?></p>
    </article>
    <?php endforeach; ?>
  </div>
</div>

<!-- La qualité, concrètement -->
<section style="padding-top:0;">
  <div class="container">
    <div class="section-head rv">
      <h2 class="display"><?= t('about.quality.title') ?></h2>
    </div>
    <div class="how-steps">
      <?php for ($i = 1; $i <= 3; $i++): ?>
      <div class="how-step rv">
        <p style="color:var(--text);font-size:1.02rem;"><?= t('about.quality.' . $i) ?></p>
      </div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section style="padding-top:0;">
  <div class="container">
    <div class="endcta-card endcta-book rv" style="min-height:0;width:100%;">
      <h2><?= t('about.cta.title') ?></h2>
      <p class="mono" style="font-size:1.3rem;"><?= e($phone) ?></p>
      <div style="display:flex;gap:14px;flex-wrap:wrap;">
        <a href="tel:<?= e($phoneIntl) ?>" class="btn btn-dark btn-lg"><?= t('nav.call') ?></a>
        <a href="<?= url('reservation.php') ?>" class="btn btn-ghost-ink btn-lg" style="border-color:rgba(25,23,19,0.35);color:var(--accent-ink);"><?= t('nav.book') ?></a>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
