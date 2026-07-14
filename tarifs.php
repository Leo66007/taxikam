<?php
require __DIR__ . '/config.php';
$pageKey = 'tarifs';
$navActive = 'tarifs';
$phone = setting('contact.phone');
$phoneIntl = setting('contact.phone_intl');
$T = setting('tarifs');
include __DIR__ . '/includes/header.php';

function tarif_card(array $t, string $titleKey, string $descKey, bool $featured = false, bool $isPmr = false): void {
    ?>
    <article class="tarif-card<?= $featured ? ' featured' : '' ?> rv">
      <h3><?= t($titleKey) ?></h3>
      <p class="tarif-desc"><?= t($descKey) ?></p>
      <div class="tarif-km">
        <span class="amount"><?= number_format((float)$t['km'], 2) ?></span>
        <span class="unit">CHF <?= t('tarifs.per_km') ?></span>
      </div>
      <div class="tarif-details">
        <div class="tarif-detail"><span class="k"><?= t('tarifs.pickup') ?></span><span class="v"><?= chf((float)$t['prise_en_charge']) ?></span></div>
        <div class="tarif-detail"><span class="k"><?= t('tarifs.wait') ?></span><span class="v"><?= chf((float)$t['attente_heure']) ?></span></div>
        <?php if ($isPmr): ?>
          <div class="tarif-detail"><span class="k"><?= t('tarifs.escort') ?></span><span class="v"><?= chf((float)$t['accompagnement_heure']) ?></span></div>
        <?php else: ?>
          <div class="tarif-detail"><span class="k"><?= t('tarifs.bag', ['max' => $t['bagages_max']]) ?></span><span class="v"><?= chf((float)$t['bagage']) ?></span></div>
        <?php endif; ?>
        <div class="tarif-detail"><span class="k"><?= t('tarifs.minimum') ?></span><span class="v"><?= chf((float)$t['minimum']) ?></span></div>
      </div>
    </article>
    <?php
}
?>

<div class="page-hero">
  <div class="container">
    <h1 class="display" style="max-width:15ch;"><?= t('tarifs.title') ?></h1>
    <p class="lead"><?= t('tarifs.sub') ?></p>
  </div>
</div>

<!-- Les quatre tarifs -->
<div class="paper-panel on-paper" style="margin-bottom: clamp(64px, 9vw, 120px);">
  <div class="tarif-cards">
    <?php tarif_card($T['ville'], 'tarifs.ville', 'tarifs.ville.desc', true); ?>
    <?php tarif_card($T['hors_ville'], 'tarifs.horsville', 'tarifs.horsville.desc'); ?>
    <?php tarif_card($T['avs_etudiants'], 'tarifs.avs', 'tarifs.avs.desc'); ?>
    <?php tarif_card($T['handicap'], 'tarifs.handicap', 'tarifs.handicap.desc', false, true); ?>
  </div>
  <div class="tarif-note rv">
    <svg viewBox="0 0 20 20" width="19" height="19" fill="none" aria-hidden="true"><path d="M10 2.2 18.4 17H1.6L10 2.2Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="M10 8v4m0 2.4v.3" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
    <span><?= t('tarifs.night_note') ?></span>
  </div>
</div>

<!-- Estimateur -->
<section style="padding-top:0;" id="estimateur">
  <div class="container">
    <div class="section-head rv">
      <h2 class="display"><?= t('tarifs.estimator.title') ?></h2>
      <p><?= t('tarifs.estimator.sub') ?></p>
    </div>
    <div class="estimator">
      <div class="estimator-controls rv">
        <div class="field">
          <label><?= t('tarifs.estimator.type') ?></label>
          <div class="choice-grid" style="grid-template-columns:1fr 1fr;">
            <div class="choice-card">
              <input type="radio" name="est-type" value="ville" id="est-ville" checked>
              <label for="est-ville"><strong><?= t('tarifs.ville') ?></strong></label>
            </div>
            <div class="choice-card">
              <input type="radio" name="est-type" value="hors_ville" id="est-hv">
              <label for="est-hv"><strong><?= t('tarifs.horsville') ?></strong></label>
            </div>
            <div class="choice-card">
              <input type="radio" name="est-type" value="avs_etudiants" id="est-avs">
              <label for="est-avs"><strong><?= t('tarifs.avs') ?></strong></label>
            </div>
            <div class="choice-card">
              <input type="radio" name="est-type" value="handicap" id="est-pmr">
              <label for="est-pmr"><strong><?= t('tarifs.handicap') ?></strong></label>
            </div>
          </div>
        </div>
        <div class="field">
          <label for="est-km"><?= t('tarifs.estimator.km') ?> : <output class="est-km-out" id="estKmOut">5 km</output></label>
          <input type="range" id="est-km" min="1" max="80" value="5" step="1">
        </div>
        <div class="field">
          <label><?= t('tarifs.estimator.bags') ?></label>
          <div class="stepper" data-min="0" data-max="5">
            <button type="button" data-step="-1" aria-label="-">&minus;</button>
            <output>0</output>
            <button type="button" data-step="1" aria-label="+">+</button>
            <input type="hidden" id="est-bags" value="0">
          </div>
        </div>
      </div>
      <div class="estimator-result rv" aria-live="polite">
        <span style="color:var(--text-dim);font-size:0.92rem;"><?= t('tarifs.estimator.result') ?></span>
        <div class="est-total" id="estTotal">CHF 26.50</div>
        <div class="est-detail" id="estDetail"></div>
        <div class="est-min-flag" id="estMinFlag"><?= t('tarifs.estimator.min_applied') ?></div>
        <p class="est-disclaimer"><?= t('tarifs.estimator.sub') ?></p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section style="padding-top:0;">
  <div class="container-tight">
    <div class="section-head rv">
      <h2 class="display"><?= t('tarifs.faq.title') ?></h2>
    </div>
    <div class="faq-list">
      <?php for ($i = 1; $i <= 5; $i++): ?>
      <details class="faq-item rv">
        <summary><?= t('faq.q' . $i) ?> <span class="faq-x" aria-hidden="true">+</span></summary>
        <div class="faq-body"><?= t('faq.a' . $i) ?></div>
      </details>
      <?php endfor; ?>
    </div>
  </div>
</section>

<script>
(function () {
  var TARIFS = <?= json_encode($T, JSON_UNESCAPED_UNICODE) ?>;
  var typeInputs = document.querySelectorAll('input[name="est-type"]');
  var kmInput = document.getElementById('est-km');
  var kmOut = document.getElementById('estKmOut');
  var bagsInput = document.getElementById('est-bags');
  var totalEl = document.getElementById('estTotal');
  var detailEl = document.getElementById('estDetail');
  var minFlag = document.getElementById('estMinFlag');
  var detailTpl = <?= json_encode(t('tarifs.estimator.detail', ['pickup' => '{pickup}', 'km' => '{km}', 'rate' => '{rate}'])) ?>;

  function fmt(n) {
    return 'CHF ' + n.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, "'");
  }
  function calc() {
    var type = document.querySelector('input[name="est-type"]:checked').value;
    var t = TARIFS[type];
    var km = parseInt(kmInput.value, 10);
    var bags = parseInt(bagsInput.value, 10) || 0;
    kmOut.textContent = km + ' km';
    var total = t.prise_en_charge + km * t.km + (t.bagage ? bags * t.bagage : 0);
    var minApplied = total < t.minimum;
    if (minApplied) total = t.minimum;
    totalEl.textContent = fmt(total);
    detailEl.textContent = detailTpl
      .replace('{pickup}', fmt(t.prise_en_charge))
      .replace('{km}', km)
      .replace('{rate}', fmt(t.km));
    minFlag.classList.toggle('visible', minApplied);
  }
  typeInputs.forEach(function (r) { r.addEventListener('change', calc); });
  kmInput.addEventListener('input', calc);
  new MutationObserver(calc).observe(bagsInput, { attributes: true, attributeFilter: ['value'] });
  document.querySelectorAll('.stepper button').forEach(function (b) {
    b.addEventListener('click', function () { setTimeout(calc, 0); });
  });
  calc();
})();
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
