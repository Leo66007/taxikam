<?php
require __DIR__ . '/config.php';
$pageKey = 'home';
$navActive = '';
$preloadImage = 'assets/img/night-taxis.jpg';
$phone = setting('contact.phone');
$phoneIntl = setting('contact.phone_intl');
$zones = setting('zones', []);
$t = setting('tarifs');
include __DIR__ . '/includes/header.php';
?>

<!-- ============ HERO : une décision en quelques secondes ============ -->
<section class="hero" aria-label="Taxi Kam">
  <div class="hero-panel">
    <img class="hero-photo" src="<?= url('assets/img/night-taxis.jpg') ?>" alt="" width="1920" height="1280" fetchpriority="high">
    <div class="hero-content">
      <div class="hero-top">
        <span class="hero-badge"><span class="pulse-dot"></span><?= t('hero.open') ?></span>
        <h1 class="display"><?= t('hero.title') ?></h1>
        <p><?= t('hero.sub') ?></p>
      </div>
      <div class="hero-actions">
        <a href="tel:<?= e($phoneIntl) ?>" class="action-card action-now">
          <span class="action-label"><?= t('hero.now.label') ?></span>
          <span class="action-desc"><?= t('hero.now.action') ?></span>
          <span class="action-value">
            <svg viewBox="0 0 20 20" width="22" height="22" fill="none" aria-hidden="true"><path d="M4.2 2.5h3l1.5 3.8-1.9 1.4a12 12 0 0 0 5.5 5.5l1.4-1.9 3.8 1.5v3a1.7 1.7 0 0 1-1.9 1.7A15.6 15.6 0 0 1 2.5 4.4a1.7 1.7 0 0 1 1.7-1.9Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
            <?= e($phone) ?>
          </span>
        </a>
        <a href="<?= url('reservation.php') ?>" class="action-card action-later">
          <span class="action-label"><?= t('hero.later.label') ?></span>
          <span class="action-desc"><?= t('hero.later.action') ?></span>
          <span class="action-value"><?= t('hero.later.cta') ?> <span class="arrow">&rarr;</span></span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ============ Bandeau de confiance ============ -->
<section class="trust" aria-label="Points clés">
  <div class="container">
    <div class="trust-grid">
      <div class="trust-item rv">
        <h3><?= t('trust.h247') ?></h3>
        <p><?= t('trust.h247.sub') ?></p>
      </div>
      <div class="trust-item rv">
        <h3><?= t('trust.zone') ?></h3>
        <p><?= t('trust.zone.sub') ?></p>
      </div>
      <div class="trust-item rv">
        <h3><?= t('trust.price') ?></h3>
        <p><?= t('trust.price.sub') ?></p>
      </div>
      <div class="trust-item rv">
        <h3><?= t('trust.pmr') ?></h3>
        <p><?= t('trust.pmr.sub') ?></p>
      </div>
    </div>
  </div>
</section>

<!-- ============ Neuchâtel : la carte ============ -->
<section class="zonemap">
  <div class="container">
    <div class="zonemap-grid">
      <div class="rv">
        <h2 class="display"><?= t('map.title') ?></h2>
        <p style="margin-top:18px;color:var(--text-dim);max-width:50ch;"><?= t('map.sub') ?></p>
        <div class="zonemap-list" aria-label="<?= t('map.zones.title') ?>">
          <?php foreach ($zones as $i => $z): ?>
            <span class="zone-chip<?= $i === 0 ? ' is-base' : '' ?>"><?= e($z) ?></span>
          <?php endforeach; ?>
        </div>
      </div>
      <figure class="zonemap-figure rv" aria-hidden="true">
        <svg viewBox="0 0 640 480" fill="none">
          <!-- Le lac occupe le coin inférieur droit, rive en diagonale SO-NE -->
          <path d="M-10 452 C 140 420, 280 340, 420 240 C 500 184, 570 140, 650 112 L 650 490 L -10 490 Z"
                fill="#0D1014" stroke="rgba(210,220,235,0.10)" stroke-width="1.5"/>
          <!-- Vaguelettes -->
          <g stroke="rgba(210,220,235,0.09)" stroke-width="2" stroke-linecap="round">
            <path d="M250 424 h44 M320 400 h34 M420 342 h40 M500 288 h30 M560 246 h36 M180 448 h30"/>
          </g>
          <!-- Route côtière : la ligne jaune, légèrement en retrait de la rive -->
          <path d="M20 404 C 150 372, 270 300, 396 210 C 470 158, 530 122, 610 92"
                stroke="#FFC200" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="1 9"/>
          <!-- Localités le long de la rive -->
          <g font-family="IBM Plex Mono, monospace" font-size="12.5" fill="#ABA79E">
            <circle cx="86" cy="390" r="4" fill="#141311" stroke="#FFC200" stroke-width="2"/>
            <text x="58" y="416">Boudry</text>
            <circle cx="196" cy="346" r="4" fill="#141311" stroke="#FFC200" stroke-width="2"/>
            <text x="150" y="372">Auvernier</text>
            <circle cx="292" cy="286" r="4" fill="#141311" stroke="#FFC200" stroke-width="2"/>
            <text x="238" y="312">Peseux</text>
            <!-- Base : Neuchâtel -->
            <circle cx="396" cy="210" r="14" fill="rgba(255,194,0,0.16)"/>
            <circle cx="396" cy="210" r="6.5" fill="#FFC200"/>
            <text x="362" y="186" fill="#EDEBE5" font-weight="500" font-size="14">Neuchâtel</text>
            <circle cx="500" cy="142" r="4" fill="#141311" stroke="#FFC200" stroke-width="2"/>
            <text x="452" y="130">St-Blaise</text>
            <circle cx="584" cy="102" r="4" fill="#141311" stroke="#FFC200" stroke-width="2"/>
            <text x="552" y="90">Marin</text>
            <!-- Vers les hauteurs : Val-de-Ruz -->
            <path d="M392 196 C 372 150, 344 110, 320 78" stroke="#FFC200" stroke-width="2" stroke-linecap="round" stroke-dasharray="1 8" opacity="0.65"/>
            <circle cx="316" cy="72" r="4" fill="#141311" stroke="#FFC200" stroke-width="2"/>
            <text x="268" y="52">Val-de-Ruz</text>
          </g>
          <!-- Étiquette de la base -->
          <g font-family="IBM Plex Mono, monospace" font-size="11.5">
            <rect x="418" y="198" rx="11" width="158" height="24" fill="rgba(27,25,22,0.92)" stroke="rgba(255,255,255,0.14)"/>
            <text x="430" y="214" fill="#FFC200"><?= e(t('map.based')) ?> · 24/7</text>
          </g>
        </svg>
      </figure>
    </div>
  </div>
</section>

<!-- ============ Panneau clair : différenciateurs ============ -->
<div class="paper-panel on-paper">
  <div class="section-head rv">
    <h2 class="display"><?= t('why.title') ?></h2>
    <p><?= t('why.sub') ?></p>
  </div>
  <div class="why-grid">
    <article class="why-card why-1 rv">
      <span class="why-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.5 2" stroke-linecap="round"/></svg>
      </span>
      <h3><?= t('why.punctual.title') ?></h3>
      <p><?= t('why.punctual.text') ?></p>
    </article>
    <article class="why-card why-2 rv">
      <span class="why-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8.5" r="3.5"/><path d="M5 19.5c1.2-3.4 3.9-5 7-5s5.8 1.6 7 5" stroke-linecap="round"/></svg>
      </span>
      <h3><?= t('why.drivers.title') ?></h3>
      <p><?= t('why.drivers.text') ?></p>
    </article>
    <article class="why-card why-3 rv">
      <span class="why-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 15.5 5.8 9a2 2 0 0 1 1.9-1.5h8.6A2 2 0 0 1 18.2 9l1.8 6.5" stroke-linecap="round"/><rect x="3" y="15.5" width="18" height="4.5" rx="1.6"/><circle cx="7.4" cy="17.8" r="0.9" fill="currentColor"/><circle cx="16.6" cy="17.8" r="0.9" fill="currentColor"/></svg>
      </span>
      <h3><?= t('why.fleet.title') ?></h3>
      <p><?= t('why.fleet.text') ?></p>
    </article>
    <article class="why-card why-4 rv">
      <span class="why-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M6 4h9l3 3v13H6z" stroke-linejoin="round"/><path d="M9 11h6M9 14.5h6" stroke-linecap="round"/></svg>
      </span>
      <h3><?= t('why.clear.title') ?></h3>
      <p><?= t('why.clear.text') ?></p>
    </article>
    <article class="why-card why-5 rv">
      <span class="why-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-7-4.6-7-10a7 7 0 0 1 14 0c0 5.4-7 10-7 10Z" stroke-linejoin="round"/><circle cx="12" cy="10.5" r="2.4"/></svg>
      </span>
      <h3><?= t('why.local.title') ?></h3>
      <p><?= t('why.local.text') ?></p>
    </article>
  </div>
</div>

<!-- ============ Services : arrêts sur la ligne ============ -->
<section class="svc-line" id="services">
  <div class="container">
    <div class="section-head rv">
      <h2 class="display"><?= t('svc.title') ?></h2>
      <p><?= t('svc.sub') ?></p>
    </div>
    <div class="svc-stops">
      <a class="svc-stop rv" href="<?= url('services.php#taxi') ?>">
        <div>
          <h3><?= t('svc.taxi.title') ?></h3>
          <span class="svc-tag"><?= t('svc.taxi.point') ?></span>
        </div>
        <p><?= t('svc.taxi.desc') ?></p>
        <span class="svc-go" aria-hidden="true">&rarr;</span>
      </a>
      <a class="svc-stop rv" href="<?= url('services.php#vip') ?>">
        <div>
          <h3><?= t('svc.vip.title') ?></h3>
          <span class="svc-tag"><?= t('svc.vip.point') ?></span>
        </div>
        <p><?= t('svc.vip.desc') ?></p>
        <span class="svc-go" aria-hidden="true">&rarr;</span>
      </a>
      <a class="svc-stop rv" href="<?= url('services.php#groupes') ?>">
        <div>
          <h3><?= t('svc.group.title') ?></h3>
          <span class="svc-tag"><?= t('svc.group.point') ?></span>
        </div>
        <p><?= t('svc.group.desc') ?></p>
        <span class="svc-go" aria-hidden="true">&rarr;</span>
      </a>
      <a class="svc-stop rv" href="<?= url('pmr.php') ?>">
        <div>
          <h3><?= t('svc.pmr.title') ?></h3>
          <span class="svc-tag"><?= t('svc.pmr.point') ?></span>
        </div>
        <p><?= t('svc.pmr.desc') ?></p>
        <span class="svc-go" aria-hidden="true">&rarr;</span>
      </a>
      <a class="svc-stop rv" href="<?= url('services.php#transferts') ?>">
        <div>
          <h3><?= t('svc.transfer.title') ?></h3>
          <span class="svc-tag"><?= t('svc.transfer.point') ?></span>
        </div>
        <p><?= t('svc.transfer.desc') ?></p>
        <span class="svc-go" aria-hidden="true">&rarr;</span>
      </a>
    </div>
  </div>
</section>

<!-- ============ PMR : mise en avant ============ -->
<div class="paper-panel on-paper">
  <div class="pmr-highlight">
    <div class="rv">
      <h2 class="display"><?= t('pmrhome.title') ?></h2>
      <p style="margin-top:18px;color:var(--ink-dim);max-width:52ch;"><?= t('pmrhome.text') ?></p>
      <div class="pmr-points">
        <div class="pmr-point">
          <svg viewBox="0 0 20 20" width="19" height="19" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="8.4" stroke="currentColor" stroke-width="1.6"/><path d="m6.4 10.4 2.4 2.4 4.8-5.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <p><?= t('pmr.how.1.text') ?></p>
        </div>
        <div class="pmr-point">
          <svg viewBox="0 0 20 20" width="19" height="19" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="8.4" stroke="currentColor" stroke-width="1.6"/><path d="m6.4 10.4 2.4 2.4 4.8-5.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <p><?= t('pmr.how.2.text') ?></p>
        </div>
        <div class="pmr-point">
          <svg viewBox="0 0 20 20" width="19" height="19" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="8.4" stroke="currentColor" stroke-width="1.6"/><path d="m6.4 10.4 2.4 2.4 4.8-5.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <p><?= t('pmr.how.3.text') ?></p>
        </div>
      </div>
      <a href="<?= url('pmr.php') ?>" class="btn btn-dark" style="margin-top:30px;"><?= t('pmrhome.cta') ?></a>
    </div>
    <div class="rv">
      <div class="tarif-card featured" style="height:100%;">
        <h3><?= t('tarifs.handicap') ?></h3>
        <p class="tarif-desc"><?= t('tarifs.handicap.desc') ?></p>
        <div class="tarif-km">
          <span class="amount" style="color:var(--card);"><?= number_format((float)$t['handicap']['km'], 2) ?></span>
          <span class="unit">CHF <?= t('tarifs.per_km') ?></span>
        </div>
        <div class="tarif-details">
          <div class="tarif-detail"><span class="k"><?= t('tarifs.pickup') ?></span><span class="v"><?= chf((float)$t['handicap']['prise_en_charge']) ?></span></div>
          <div class="tarif-detail"><span class="k"><?= t('tarifs.escort') ?></span><span class="v"><?= chf((float)$t['handicap']['accompagnement_heure']) ?></span></div>
          <div class="tarif-detail"><span class="k"><?= t('tarifs.minimum') ?></span><span class="v"><?= chf((float)$t['handicap']['minimum']) ?></span></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- ============ Bons et fidélité ============ -->
<section aria-labelledby="bons-title">
  <div class="container">
    <div class="section-head rv">
      <h2 class="display" id="bons-title"><?= t('bons.title') ?></h2>
    </div>
    <div class="bons-grid">
      <article class="bon-ticket rv">
        <h3><?= t('bons.carnet.title') ?></h3>
        <div class="bon-amounts">
          <span class="big">CHF 85.<span style="font-size:0.55em;">00</span></span>
          <span><?= t('bons.carnet.price') ?> &nbsp;<span class="strike">CHF 100.00</span>&nbsp; <?= t('bons.carnet.value') ?></span>
        </div>
        <p><?= t('bons.carnet.text') ?></p>
      </article>
      <article class="bon-card rv">
        <h3><?= t('bons.fidelite.title') ?></h3>
        <p><?= t('bons.fidelite.text') ?></p>
      </article>
    </div>
  </div>
</section>

<!-- ============ Double CTA final ============ -->
<section aria-label="Agir">
  <div class="container">
    <div class="endcta-grid">
      <article class="endcta-card endcta-book rv">
        <h2><?= t('cta.book.title') ?></h2>
        <p><?= t('cta.book.text') ?></p>
        <a href="<?= url('reservation.php') ?>" class="btn btn-dark btn-lg"><?= t('cta.book.btn') ?></a>
      </article>
      <article class="endcta-card endcta-jobs rv">
        <h2><?= t('cta.jobs.title') ?></h2>
        <p><?= t('cta.jobs.text') ?></p>
        <a href="<?= url('recrutement.php') ?>" class="btn btn-ghost btn-lg"><?= t('cta.jobs.btn') ?></a>
      </article>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
