<?php
require __DIR__ . '/config.php';
$pageKey = 'quote';
$navActive = 'devis';
$extraScripts = ['assets/js/forms.js'];
$phone = setting('contact.phone');
$phoneIntl = setting('contact.phone_intl');
$preService = in_array($_GET['service'] ?? '', ['taxi', 'vip', 'group', 'pmr', 'transfer'], true) ? $_GET['service'] : 'transfer';
include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
  <div class="container-tight">
    <h1 class="display"><?= t('quote.title') ?></h1>
    <p class="lead"><?= t('quote.sub') ?></p>
  </div>
</div>

<div class="container-tight" style="padding-bottom: clamp(64px, 9vw, 120px);">

  <div id="formSuccess" hidden>
    <div class="success-box">
      <div class="success-icon">
        <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
      </div>
      <h2><?= t('quote.success.title') ?></h2>
      <p><?= str_replace('{ref}', '<span class="ref" id="successRef"></span>', e(t('quote.success.text'))) ?></p>
      <a href="<?= url('index.php') ?>" class="btn btn-ghost"><?= t('book.success.home') ?></a>
    </div>
  </div>

  <form data-tk-form="devis" action="<?= url('api/submit.php') ?>" method="post" novalidate>
    <input type="hidden" name="action" value="devis">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <input type="hidden" name="lang" value="<?= LANG ?>">
    <div style="position:absolute;left:-9999px;" aria-hidden="true">
      <input type="text" name="website" tabindex="-1" autocomplete="off">
    </div>

    <div class="field">
      <label><?= t('quote.service') ?></label>
      <div class="choice-grid">
        <?php
        $svcOptions = [
            'transfer' => t('svc.transfer.title'),
            'vip' => t('svc.vip.title'),
            'group' => t('svc.group.title'),
            'taxi' => t('svc.taxi.title'),
            'pmr' => t('svc.pmr.title'),
        ];
        foreach ($svcOptions as $val => $label): ?>
        <div class="choice-card">
          <input type="radio" name="service" value="<?= $val ?>" id="svc-<?= $val ?>" <?= $preService === $val ? 'checked' : '' ?>>
          <label for="svc-<?= $val ?>"><strong><?= e($label) ?></strong></label>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="field">
      <label for="q-from"><?= t('book.from') ?></label>
      <input type="text" id="q-from" name="from" placeholder="<?= e(t('book.from.ph')) ?>">
    </div>
    <div class="field">
      <label for="q-to"><?= t('book.to') ?></label>
      <input type="text" id="q-to" name="to" placeholder="<?= e(t('book.to.ph')) ?>">
    </div>
    <div class="field">
      <label for="q-date"><?= t('book.date') ?> (<?= t('misc.optional') ?>)</label>
      <input type="text" id="q-date" name="date" placeholder="12.08.2026, 14 h">
    </div>
    <div class="field">
      <label for="q-detail"><?= t('quote.detail') ?></label>
      <textarea id="q-detail" name="detail" required placeholder="<?= e(t('quote.detail.ph')) ?>"></textarea>
      <span class="error-msg"><?= t('book.error.required') ?></span>
    </div>
    <div class="field">
      <label for="q-name"><?= t('book.name') ?></label>
      <input type="text" id="q-name" name="name" autocomplete="name" required>
      <span class="error-msg"><?= t('book.error.required') ?></span>
    </div>
    <div class="field">
      <label for="q-phone"><?= t('book.phone') ?></label>
      <input type="tel" id="q-phone" name="phone" autocomplete="tel" required>
      <span class="error-msg"><?= t('book.error.phone') ?></span>
    </div>
    <div class="field">
      <label for="q-email"><?= t('book.email') ?> (<?= t('misc.optional') ?>)</label>
      <input type="email" id="q-email" name="email" autocomplete="email">
      <span class="error-msg"><?= t('book.error.email') ?></span>
    </div>

    <button type="submit" class="btn btn-accent btn-lg"><?= t('quote.submit') ?></button>
  </form>
</div>

<script>
window.TKF = {
  loading: <?= json_encode(t('misc.loading')) ?>,
  serverErr: <?= json_encode(t('book.error.server')) ?>
};
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
