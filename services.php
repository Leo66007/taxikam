<?php
require __DIR__ . '/config.php';
$pageKey = 'services';
$navActive = 'services';
$phone = setting('contact.phone');
$phoneIntl = setting('contact.phone_intl');
$T = setting('tarifs');
include __DIR__ . '/includes/header.php';

function svc_points(array $keys): void {
    echo '<div class="pmr-points">';
    foreach ($keys as $k) {
        echo '<div class="pmr-point">
          <svg viewBox="0 0 20 20" width="19" height="19" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="8.4" stroke="currentColor" stroke-width="1.6"/><path d="m6.4 10.4 2.4 2.4 4.8-5.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <p>' . t($k) . '</p>
        </div>';
    }
    echo '</div>';
}
?>

<div class="page-hero">
  <div class="container">
    <h1 class="display" style="max-width:16ch;"><?= t('svc.title') ?></h1>
    <p class="lead"><?= t('svc.sub') ?></p>
  </div>
</div>

<!-- Taxi : le quotidien -->
<section id="taxi" style="padding-top:0;">
  <div class="container">
    <div class="pmr-highlight">
      <div class="rv">
        <h2 class="display"><?= t('svc.taxi.title') ?></h2>
        <p style="margin-top:16px;color:var(--text-dim);max-width:52ch;"><?= t('svc.taxi.desc') ?></p>
        <?php svc_points(['svcpage.taxi.p1', 'svcpage.taxi.p2', 'svcpage.taxi.p3']) ?>
        <a href="<?= url('reservation.php?service=taxi') ?>" class="btn btn-accent" style="margin-top:30px;"><?= t('svc.book_this') ?></a>
      </div>
      <div class="rv">
        <div class="tarif-card featured" style="height:100%;">
          <h3><?= t('tarifs.ville') ?></h3>
          <p class="tarif-desc"><?= t('tarifs.ville.desc') ?></p>
          <div class="tarif-km">
            <span class="amount" style="color:var(--card);"><?= number_format((float)$T['ville']['km'], 2) ?></span>
            <span class="unit">CHF <?= t('tarifs.per_km') ?></span>
          </div>
          <div class="tarif-details">
            <div class="tarif-detail"><span class="k"><?= t('tarifs.pickup') ?></span><span class="v"><?= chf((float)$T['ville']['prise_en_charge']) ?></span></div>
            <div class="tarif-detail"><span class="k"><?= t('tarifs.horsville') ?></span><span class="v"><?= number_format((float)$T['hors_ville']['km'], 2) ?>/km</span></div>
            <div class="tarif-detail"><span class="k"><?= t('tarifs.avs') ?></span><span class="v"><?= number_format((float)$T['avs_etudiants']['km'], 2) ?>/km</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- VIP : panneau sombre pleine largeur -->
<div class="paper-panel on-paper" id="vip" style="background:var(--ink);">
  <div style="max-width:900px;">
    <h2 class="display rv" style="color:var(--card);"><?= t('svc.vip.title') ?></h2>
    <p class="rv" style="margin-top:16px;color:rgba(251,251,249,0.72);max-width:56ch;font-size:1.08rem;"><?= t('svc.vip.desc') ?></p>
    <div class="rv" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:22px;margin-top:36px;">
      <?php foreach (['svcpage.vip.p1', 'svcpage.vip.p2', 'svcpage.vip.p3'] as $k): ?>
        <div style="border-top:2px solid var(--accent);padding-top:14px;color:rgba(251,251,249,0.85);"><?= t($k) ?></div>
      <?php endforeach; ?>
    </div>
    <div class="rv" style="display:flex;gap:14px;flex-wrap:wrap;margin-top:38px;">
      <a href="<?= url('reservation.php?service=vip') ?>" class="btn btn-accent"><?= t('svc.book_this') ?></a>
      <a href="<?= url('devis.php?service=vip') ?>" class="btn btn-ghost" style="border-color:rgba(251,251,249,0.3);color:var(--card);"><?= t('svc.quote_this') ?></a>
    </div>
  </div>
</div>

<!-- Groupes -->
<section id="groupes">
  <div class="container">
    <div class="pmr-highlight">
      <div class="rv" style="order:2;">
        <h2 class="display"><?= t('svc.group.title') ?></h2>
        <p style="margin-top:16px;color:var(--text-dim);max-width:52ch;"><?= t('svc.group.desc') ?></p>
        <?php svc_points(['svcpage.group.p1', 'svcpage.group.p2', 'svcpage.group.p3']) ?>
        <a href="<?= url('devis.php?service=group') ?>" class="btn btn-accent" style="margin-top:30px;"><?= t('svc.quote_this') ?></a>
      </div>
      <div class="rv" style="order:1;">
        <div style="border:1px solid var(--line-strong);border-radius:var(--r-card);padding:clamp(28px,3.4vw,44px);text-align:center;">
          <div class="mono" style="font-size:clamp(2.6rem,5vw,4rem);color:var(--accent);letter-spacing:-0.04em;">1 &rarr; 30</div>
          <p style="color:var(--text-dim);margin-top:8px;"><?= t('book.passengers') ?></p>
          <div style="border-top:1px solid var(--line);margin-top:22px;padding-top:22px;display:flex;justify-content:center;gap:10px;flex-wrap:wrap;">
            <span class="zone-chip"><?= t('svc.group.point') ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Transferts -->
<section id="transferts" style="padding-top:0;">
  <div class="container">
    <div class="pmr-highlight" style="align-items:center;">
      <div class="photo-card rv" style="aspect-ratio:4/3;">
        <img src="<?= url('assets/img/gps-route.jpg') ?>" alt="<?= e(t('img.transfer.alt')) ?>" loading="lazy" width="1400" height="788">
      </div>
      <div class="rv">
        <h2 class="display" style="font-size:clamp(1.7rem,3vw,2.4rem);"><?= t('svc.transfer.title') ?></h2>
        <p style="margin-top:14px;color:var(--text-dim);max-width:52ch;"><?= t('svc.transfer.desc') ?></p>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:24px;">
          <?php
          $dests = [
              ['Aéroport de Genève', 'GVA', '~ 130 km'],
              ['Aéroport de Zurich', 'ZRH', '~ 145 km'],
              ['EuroAirport Bâle', 'BSL', '~ 95 km'],
              ['Gare de Berne', 'BE', '~ 55 km'],
          ];
          foreach ($dests as $d): ?>
          <div style="border:1px solid var(--line-strong);border-radius:var(--r-field);padding:14px 16px;display:flex;flex-direction:column;gap:2px;">
            <span class="mono" style="color:var(--accent);font-size:0.8rem;"><?= e($d[1]) ?> · <?= e($d[2]) ?></span>
            <strong style="font-size:0.98rem;"><?= e($d[0]) ?></strong>
          </div>
          <?php endforeach; ?>
        </div>
        <div style="display:flex;align-items:center;gap:18px;flex-wrap:wrap;margin-top:26px;">
          <a href="<?= url('devis.php?service=transfer') ?>" class="btn btn-accent"><?= t('svc.quote_this') ?></a>
          <span style="color:var(--text-dim);font-size:0.94rem;"><?= t('svcpage.transfer.p3') ?></span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PMR : renvoi vers la page dédiée -->
<section style="padding-top:0;">
  <div class="container">
    <div class="endcta-card endcta-book rv" style="min-height:0;width:100%;">
      <h2><?= t('svc.pmr.title') ?></h2>
      <p><?= t('svc.pmr.desc') ?></p>
      <a href="<?= url('pmr.php') ?>" class="btn btn-dark btn-lg"><?= t('pmrhome.cta') ?></a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
