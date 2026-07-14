<?php
require __DIR__ . '/config.php';
$pageKey = 'jobs';
$navActive = 'jobs';
$extraScripts = ['assets/js/forms.js'];
$phone = setting('contact.phone');
$phoneIntl = setting('contact.phone_intl');
include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
  <div class="container">
    <h1 class="display" style="max-width:14ch;"><?= t('jobs.title') ?></h1>
    <p class="lead"><?= t('jobs.sub') ?></p>
  </div>
</div>

<!-- Le métier, honnêtement -->
<section style="padding-top:0;">
  <div class="container">
    <div class="pmr-highlight" style="align-items:center;">
      <div class="rv" style="border-left:3px solid var(--accent);padding-left:clamp(18px,3vw,30px);">
        <h2 style="font-size:1.4rem;margin-bottom:12px;"><?= t('jobs.profile.title') ?></h2>
        <p style="color:var(--text-dim);font-size:1.06rem;max-width:56ch;"><?= t('jobs.profile.text') ?></p>
      </div>
      <div class="photo-card rv" style="aspect-ratio:16/10;">
        <img src="<?= url('assets/img/driver.jpg') ?>" alt="<?= e(t('img.jobs.alt')) ?>" loading="lazy" width="1400" height="875">
      </div>
    </div>
  </div>
</section>

<!-- Critères + documents -->
<div class="paper-panel on-paper" style="margin-bottom: clamp(64px, 9vw, 120px);">
  <div class="pmr-highlight" style="align-items:start;">
    <div class="rv">
      <h2 class="display" style="font-size:clamp(1.5rem,2.6vw,2rem);"><?= t('jobs.criteria.title') ?></h2>
      <div class="pmr-points" style="margin-top:24px;">
        <?php foreach (['permit', 'french', 'geo', 'service', 'hours', 'indep'] as $crit): ?>
        <div class="pmr-point">
          <svg viewBox="0 0 20 20" width="19" height="19" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="8.4" stroke="currentColor" stroke-width="1.6"/><path d="m6.4 10.4 2.4 2.4 4.8-5.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
          <p><?= t('jobs.crit.' . $crit) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="rv">
      <div class="tarif-card featured" style="height:auto;">
        <h3><?= t('jobs.docs.title') ?></h3>
        <p class="tarif-desc"><?= t('jobs.docs.intro') ?></p>
        <div class="tarif-details">
          <?php foreach (['letter', 'permit', 'casier', 'vie'] as $i => $doc): ?>
          <div class="tarif-detail">
            <span class="k mono" style="flex-shrink:0;"><?= sprintf('%02d', $i + 1) ?></span>
            <span class="v" style="font-family:var(--font);font-weight:520;text-align:right;"><?= t('jobs.doc.' . $doc) ?></span>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Formulaire de candidature -->
<div class="container-tight" style="padding-bottom: clamp(64px, 9vw, 120px);" id="postuler">

  <div id="formSuccess" hidden>
    <div class="success-box">
      <div class="success-icon">
        <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </div>
      <h2><?= t('jobs.success.title') ?></h2>
      <p><?= t('jobs.success.text') ?></p>
      <a href="<?= url('index.php') ?>" class="btn btn-ghost"><?= t('book.success.home') ?></a>
    </div>
  </div>

  <form data-tk-form="candidature" action="<?= url('api/submit.php') ?>" method="post" enctype="multipart/form-data" novalidate>
    <input type="hidden" name="action" value="candidature">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="lang" value="<?= LANG ?>">
    <div style="position:absolute;left:-9999px;" aria-hidden="true">
      <input type="text" name="website" tabindex="-1" autocomplete="off">
    </div>

    <h2 class="display" style="font-size:clamp(1.5rem,2.6vw,2rem);margin-bottom:28px;"><?= t('jobs.form.title') ?></h2>

    <div class="field">
      <label for="j-name"><?= t('book.name') ?></label>
      <input type="text" id="j-name" name="name" autocomplete="name" required>
      <span class="error-msg"><?= t('book.error.required') ?></span>
    </div>
    <div class="field">
      <label for="j-email"><?= t('book.email') ?></label>
      <input type="email" id="j-email" name="email" autocomplete="email" required>
      <span class="error-msg"><?= t('book.error.email') ?></span>
    </div>
    <div class="field">
      <label for="j-phone"><?= t('book.phone') ?></label>
      <input type="tel" id="j-phone" name="phone" autocomplete="tel" required>
      <span class="error-msg"><?= t('book.error.phone') ?></span>
    </div>
    <div class="field">
      <label for="j-address"><?= t('jobs.address') ?></label>
      <input type="text" id="j-address" name="address" autocomplete="street-address">
    </div>
    <div class="field">
      <label for="j-permit"><?= t('jobs.permit_type') ?></label>
      <input type="text" id="j-permit" name="permit" placeholder="<?= e(t('jobs.permit_type.ph')) ?>" required>
      <span class="error-msg"><?= t('book.error.required') ?></span>
    </div>
    <div class="field">
      <label for="j-message"><?= t('jobs.message') ?></label>
      <textarea id="j-message" name="message"></textarea>
    </div>

    <div class="field" data-field="docs">
      <label><?= t('jobs.upload') ?></label>
      <span class="help"><?= t('jobs.upload.help') ?></span>
      <div class="upload-zone" tabindex="0" role="button" aria-label="<?= e(t('jobs.upload.add')) ?>">
        <input type="file" name="docs" accept=".pdf,.jpg,.jpeg,.png" multiple>
        <svg class="up-icon" viewBox="0 0 24 24" width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M12 16V5m0 0-4 4m4-4 4 4" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 16.5V18a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-1.5" stroke-linecap="round"/></svg>
        <span><?= t('jobs.upload.add') ?></span>
      </div>
      <div class="upload-list"></div>
      <span class="error-msg"><?= t('jobs.error.file') ?></span>
    </div>

    <button type="submit" class="btn btn-accent btn-lg"><?= t('jobs.submit') ?></button>
  </form>
</div>

<script>
window.TKF = {
  loading: <?= json_encode(t('misc.loading')) ?>,
  serverErr: <?= json_encode(t('book.error.server')) ?>
};
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
