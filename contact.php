<?php
require __DIR__ . '/config.php';
$pageKey = 'contact';
$navActive = 'contact';
$extraScripts = ['assets/js/forms.js'];
$phone = setting('contact.phone');
$phoneIntl = setting('contact.phone_intl');
$whatsapp = setting('contact.whatsapp');
include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
  <div class="container">
    <h1 class="display"><?= t('contact.title') ?></h1>
    <p class="lead"><?= t('contact.sub') ?></p>
  </div>
</div>

<section style="padding-top:0;">
  <div class="container">
    <div class="pmr-highlight" style="align-items:start;">

      <!-- Contacts directs -->
      <div class="rv">
        <h2 style="font-size:1.3rem;margin-bottom:22px;"><?= t('contact.direct.title') ?></h2>
        <div style="display:grid;gap:14px;">
          <a href="tel:<?= e($phoneIntl) ?>" class="action-card action-now" style="text-decoration:none;">
            <span class="action-desc" style="opacity:0.75;"><?= t('contact.phone.label') ?></span>
            <span class="action-value" style="padding-top:6px;">
              <svg viewBox="0 0 20 20" width="20" height="20" fill="none" aria-hidden="true"><path d="M4.2 2.5h3l1.5 3.8-1.9 1.4a12 12 0 0 0 5.5 5.5l1.4-1.9 3.8 1.5v3a1.7 1.7 0 0 1-1.9 1.7A15.6 15.6 0 0 1 2.5 4.4a1.7 1.7 0 0 1 1.7-1.9Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
              <?= e($phone) ?>
            </span>
          </a>
          <div class="action-card action-later">
            <span class="action-desc"><?= t('contact.address.label') ?></span>
            <address style="font-weight:560;line-height:1.6;">
              <?= e(setting('company.legal')) ?><br>
              <?= e(setting('company.address')) ?><br>
              <?= e(setting('company.zip') . ' ' . setting('company.city')) ?>
            </address>
          </div>
        </div>
      </div>

      <!-- Formulaire -->
      <div class="rv">
        <div id="formSuccess" hidden>
          <div class="success-box" style="padding:40px 10px;">
            <div class="success-icon">
              <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </div>
            <h2><?= t('contact.success.title') ?></h2>
            <p><?= t('contact.success.text') ?></p>
            <a href="<?= url('index.php') ?>" class="btn btn-ghost"><?= t('book.success.home') ?></a>
          </div>
        </div>

        <form data-tk-form="contact" action="<?= url('api/submit.php') ?>" method="post" novalidate>
          <input type="hidden" name="action" value="contact">
          <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
          <input type="hidden" name="lang" value="<?= LANG ?>">
          <div style="position:absolute;left:-9999px;" aria-hidden="true">
            <input type="text" name="website" tabindex="-1" autocomplete="off">
          </div>

          <h2 style="font-size:1.3rem;margin-bottom:22px;"><?= t('contact.form.title') ?></h2>

          <div class="field">
            <label><?= t('contact.subject') ?></label>
            <div class="choice-grid" style="grid-template-columns:1fr 1fr;">
              <?php
              $subjects = ['info' => t('contact.subject.info'), 'reclamation' => t('contact.subject.reclamation'), 'lost' => t('contact.subject.lost'), 'other' => t('contact.subject.other')];
              $first = true;
              foreach ($subjects as $val => $label): ?>
              <div class="choice-card">
                <input type="radio" name="subject" value="<?= $val ?>" id="subj-<?= $val ?>" <?= $first ? 'checked' : '' ?>>
                <label for="subj-<?= $val ?>"><strong style="font-size:0.92rem;"><?= e($label) ?></strong></label>
              </div>
              <?php $first = false; endforeach; ?>
            </div>
          </div>

          <div class="field">
            <label for="c-name"><?= t('book.name') ?></label>
            <input type="text" id="c-name" name="name" autocomplete="name" required>
            <span class="error-msg"><?= t('book.error.required') ?></span>
          </div>
          <div class="field">
            <label for="c-email"><?= t('book.email') ?></label>
            <input type="email" id="c-email" name="email" autocomplete="email" required>
            <span class="error-msg"><?= t('book.error.email') ?></span>
          </div>
          <div class="field">
            <label for="c-phone"><?= t('book.phone') ?> (<?= t('misc.optional') ?>)</label>
            <input type="tel" id="c-phone" name="phone" autocomplete="tel">
            <span class="error-msg"><?= t('book.error.phone') ?></span>
          </div>
          <div class="field">
            <label for="c-message"><?= t('contact.message') ?></label>
            <textarea id="c-message" name="message" required></textarea>
            <span class="error-msg"><?= t('book.error.required') ?></span>
          </div>

          <button type="submit" class="btn btn-accent btn-lg"><?= t('contact.submit') ?></button>
        </form>
      </div>
    </div>
  </div>
</section>

<script>
window.TKF = {
  loading: <?= json_encode(t('misc.loading')) ?>,
  serverErr: <?= json_encode(t('book.error.server')) ?>
};
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
