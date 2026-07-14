<?php
require __DIR__ . '/config.php';
$pageKey = 'pmr';
$navActive = 'pmr';
$extraScripts = ['assets/js/wizard.js'];
$phone = setting('contact.phone');
$phoneIntl = setting('contact.phone_intl');
$minAdvance = (int)setting('booking.min_advance_hours', 36);
$th = setting('tarifs.handicap');
include __DIR__ . '/includes/header.php';

$months = [
    'fr' => ['Janvier','Février','Mars','Avril','Mai','Juin','Juillet','Août','Septembre','Octobre','Novembre','Décembre'],
    'en' => ['January','February','March','April','May','June','July','August','September','October','November','December'],
    'de' => ['Januar','Februar','März','April','Mai','Juni','Juli','August','September','Oktober','November','Dezember'],
];
$dows = [
    'fr' => ['Lu','Ma','Me','Je','Ve','Sa','Di'],
    'en' => ['Mo','Tu','We','Th','Fr','Sa','Su'],
    'de' => ['Mo','Di','Mi','Do','Fr','Sa','So'],
];
?>

<div class="page-hero">
  <div class="container">
    <h1 class="display" style="max-width:16ch;"><?= t('pmr.title') ?></h1>
    <p class="lead"><?= t('pmr.sub') ?></p>
  </div>
</div>

<!-- Appel direct, mis en avant pour ce public -->
<section style="padding-top:0;">
  <div class="container">
    <div class="call-notice rv" style="max-width:760px;">
      <h3><?= t('pmr.call.title') ?></h3>
      <p><?= t('pmr.call.text') ?></p>
      <a href="tel:<?= e($phoneIntl) ?>" class="btn btn-dark btn-lg">
        <svg viewBox="0 0 20 20" width="18" height="18" fill="none" aria-hidden="true"><path d="M4.2 2.5h3l1.5 3.8-1.9 1.4a12 12 0 0 0 5.5 5.5l1.4-1.9 3.8 1.5v3a1.7 1.7 0 0 1-1.9 1.7A15.6 15.6 0 0 1 2.5 4.4a1.7 1.7 0 0 1 1.7-1.9Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
        <?= e($phone) ?>
      </a>
    </div>
  </div>
</section>

<!-- Comment ça se passe -->
<section style="padding-top:0;">
  <div class="container">
    <div class="section-head rv">
      <h2 class="display"><?= t('pmr.how.title') ?></h2>
    </div>
    <div class="how-steps">
      <div class="how-step rv">
        <h3><?= t('pmr.how.1.title') ?></h3>
        <p><?= t('pmr.how.1.text') ?></p>
      </div>
      <div class="how-step rv">
        <h3><?= t('pmr.how.2.title') ?></h3>
        <p><?= t('pmr.how.2.text') ?></p>
      </div>
      <div class="how-step rv">
        <h3><?= t('pmr.how.3.title') ?></h3>
        <p><?= t('pmr.how.3.text') ?></p>
      </div>
    </div>
    <p class="rv" style="margin-top:24px;color:var(--text-dim);font-size:0.95rem;max-width:70ch;"><?= t('pmr.tarif.note') ?></p>
  </div>
</section>

<!-- Wizard PMR -->
<div class="container-tight" style="padding-bottom: clamp(64px, 9vw, 120px);" id="reserver">
  <div class="wizard-wrap">
    <div class="section-head">
      <h2 class="display"><?= t('pmr.form.title') ?></h2>
      <p><?= t('pmr.form.sub') ?></p>
    </div>

    <div id="wizardSuccess" hidden>
      <div class="success-box">
        <div class="success-icon">
          <svg viewBox="0 0 24 24" width="34" height="34" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true"><path d="m5 12.5 4.5 4.5L19 7.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <h2><?= t('book.success.title') ?></h2>
        <p><?= str_replace(
              ['{ref}', '{company_phone}'],
              ['<span class="ref" id="successRef"></span>', '<a href="tel:' . e($phoneIntl) . '" class="mono" style="color:var(--accent);">' . e($phone) . '</a>'],
              e(t('book.success.text'))
            ) ?></p>
        <a href="<?= url('index.php') ?>" class="btn btn-ghost"><?= t('book.success.home') ?></a>
      </div>
    </div>

    <div id="wizard" data-steps="5" data-kind="pmr">
      <div class="wizard-progress">
        <div class="wp-label">
          <span class="wp-title" id="wpTitle"></span>
          <span id="wpStep"></span>
        </div>
        <div class="wp-track"><div class="wp-fill" id="wpFill"></div></div>
      </div>

      <!-- Étape 1 : trajet -->
      <section class="wizard-step" data-step-el="1" aria-label="<?= e(t('book.step1.title')) ?>">
        <h2><?= t('book.step1.title') ?></h2>
        <div class="route-fields">
          <span class="route-dot start" aria-hidden="true"></span>
          <span class="route-dot end" aria-hidden="true"></span>
          <div class="field">
            <label for="f-from"><?= t('book.from') ?></label>
            <div class="ac-wrap">
              <input type="text" id="f-from" name="from" placeholder="<?= e(t('book.from.ph')) ?>" required>
            </div>
            <span class="error-msg"><?= t('book.error.required') ?></span>
          </div>
          <div class="field" style="margin-bottom:0;">
            <label for="f-to"><?= t('book.to') ?></label>
            <div class="ac-wrap">
              <input type="text" id="f-to" name="to" placeholder="<?= e(t('book.to.ph')) ?>" required>
            </div>
            <span class="error-msg"><?= t('book.error.required') ?></span>
          </div>
          <button type="button" class="swap-btn" id="swapRoute" aria-label="<?= e(t('book.swap')) ?>">
            <svg viewBox="0 0 20 20" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="M6 4v12m0 0-3-3m3 3 3-3M14 16V4m0 0-3 3m3-3 3 3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
        <div class="field" style="margin-top:20px;">
          <label for="f-arrival_info"><?= t('pmr.arrival_info') ?></label>
          <input type="text" id="f-arrival_info" name="arrival_info" placeholder="<?= e(t('pmr.arrival_info.ph')) ?>">
        </div>
        <div class="wizard-nav">
          <span></span>
          <button type="button" class="btn btn-accent" data-next><?= t('book.next') ?></button>
        </div>
      </section>

      <!-- Étape 2 : quand -->
      <section class="wizard-step" data-step-el="2" aria-label="<?= e(t('book.step2.title')) ?>">
        <h2><?= t('book.step2.title') ?></h2>
        <div class="choice-grid" style="grid-template-columns:1fr 1fr;">
          <div class="choice-card">
            <input type="radio" name="when" value="now" id="when-now">
            <label for="when-now">
              <strong><?= t('book.when.now') ?></strong>
              <span><?= t('book.when.now.desc') ?></span>
            </label>
          </div>
          <div class="choice-card">
            <input type="radio" name="when" value="later" id="when-later" checked>
            <label for="when-later">
              <strong><?= t('book.when.later') ?></strong>
              <span><?= t('book.when.later.desc') ?></span>
            </label>
          </div>
        </div>

        <div id="nowNotice" hidden style="margin-top:24px;">
          <div class="call-notice">
            <h3><?= t('book.now.notice.title') ?></h3>
            <p><?= t('book.now.notice.text', ['h' => $minAdvance]) ?></p>
            <a href="tel:<?= e($phoneIntl) ?>" class="btn btn-dark btn-lg"><?= e($phone) ?></a>
          </div>
        </div>

        <div id="laterFields" style="margin-top:28px;">
          <div class="field" data-field="date">
            <label><?= t('book.date') ?></label>
            <div id="calendar" class="cal"></div>
            <input type="hidden" id="f-date" name="date">
            <span class="error-msg"><?= t('book.error.date') ?></span>
          </div>
          <div class="field" data-field="time" id="timePicker">
            <label><?= t('book.time') ?></label>
            <div class="time-chips hours" role="group" aria-label="<?= e(t('book.time')) ?>"></div>
            <div class="time-chips mins" role="group"></div>
            <input type="hidden" id="f-time" name="time">
            <span class="error-msg"><?= t('book.error.required') ?></span>
          </div>
          <div class="field" id="rdvPicker">
            <label><?= t('pmr.rdv_time') ?> <span style="color:var(--text-dim);font-weight:400;">(<?= t('misc.optional') ?>)</span></label>
            <span class="help"><?= t('pmr.rdv_time.help') ?></span>
            <div class="time-chips hours" role="group" aria-label="<?= e(t('pmr.rdv_time')) ?>"></div>
            <div class="time-chips mins" role="group"></div>
            <input type="hidden" id="f-rdv-time" name="rdv_time">
          </div>
          <div class="advance-warn" id="advanceWarn">
            <span><?= t('book.advance.warn', ['h' => $minAdvance]) ?></span>
            <a href="tel:<?= e($phoneIntl) ?>" class="mono"><?= e($phone) ?></a>
          </div>
        </div>

        <div class="wizard-nav">
          <button type="button" class="btn-back" data-back>&larr; <?= t('book.back') ?></button>
          <button type="button" class="btn btn-accent" data-next><?= t('book.next') ?></button>
        </div>
      </section>

      <!-- Étape 3 : la personne et la course -->
      <section class="wizard-step" data-step-el="3" aria-label="<?= e(t('book.step3.title')) ?>">
        <h2><?= t('book.step3.title') ?></h2>

        <div class="field">
          <label><?= t('pmr.mobility') ?></label>
          <div class="choice-grid" style="grid-template-columns:1fr 1fr;">
            <div class="choice-card">
              <input type="radio" name="mobility" value="alone" id="mob-alone" checked>
              <label for="mob-alone">
                <strong><?= t('pmr.mob.alone') ?></strong>
                <span><?= t('pmr.mob.alone.desc') ?></span>
              </label>
            </div>
            <div class="choice-card">
              <input type="radio" name="mobility" value="wheel_auto" id="mob-wa">
              <label for="mob-wa">
                <strong><?= t('pmr.mob.wheel_auto') ?></strong>
                <span><?= t('pmr.mob.wheel_auto.desc') ?></span>
              </label>
            </div>
            <div class="choice-card">
              <input type="radio" name="mobility" value="wheel_help" id="mob-wh">
              <label for="mob-wh">
                <strong><?= t('pmr.mob.wheel_help') ?></strong>
                <span><?= t('pmr.mob.wheel_help.desc') ?></span>
              </label>
            </div>
            <div class="choice-card">
              <input type="radio" name="mobility" value="walker" id="mob-walker">
              <label for="mob-walker">
                <strong><?= t('pmr.mob.walker') ?></strong>
                <span><?= t('pmr.mob.walker.desc') ?></span>
              </label>
            </div>
          </div>
        </div>

        <div class="field">
          <label><?= t('pmr.escort') ?></label>
          <span class="help"><?= t('pmr.escort.help') ?></span>
          <div class="choice-grid" style="grid-template-columns:1fr 1fr;">
            <div class="choice-card">
              <input type="radio" name="escort" value="no" id="esc-no" checked>
              <label for="esc-no"><strong><?= t('pmr.escort.no') ?></strong></label>
            </div>
            <div class="choice-card">
              <input type="radio" name="escort" value="yes" id="esc-yes">
              <label for="esc-yes"><strong><?= t('pmr.escort.yes') ?></strong></label>
            </div>
          </div>
        </div>

        <div class="field">
          <label><?= t('book.trip_type') ?></label>
          <div class="choice-grid" style="grid-template-columns:1fr 1fr;">
            <div class="choice-card">
              <input type="radio" name="trip_type" value="oneway" id="trip-oneway" checked>
              <label for="trip-oneway"><strong><?= t('book.oneway') ?></strong></label>
            </div>
            <div class="choice-card">
              <input type="radio" name="trip_type" value="return" id="trip-return">
              <label for="trip-return"><strong><?= t('book.return') ?></strong></label>
            </div>
          </div>
        </div>

        <div class="field">
          <label><?= t('book.passengers') ?></label>
          <div class="stepper" data-min="1" data-max="8">
            <button type="button" data-step="-1" aria-label="-">&minus;</button>
            <output>1</output>
            <button type="button" data-step="1" aria-label="+">+</button>
            <input type="hidden" id="f-passengers" name="passengers" value="1">
          </div>
        </div>

        <div class="wizard-nav">
          <button type="button" class="btn-back" data-back>&larr; <?= t('book.back') ?></button>
          <button type="button" class="btn btn-accent" data-next><?= t('book.next') ?></button>
        </div>
      </section>

      <!-- Étape 4 : coordonnées -->
      <section class="wizard-step" data-step-el="4" aria-label="<?= e(t('book.step4.title')) ?>">
        <h2><?= t('book.step4.title') ?></h2>

        <div class="field">
          <label><?= t('pmr.booker') ?></label>
          <div class="choice-grid" style="grid-template-columns:1fr 1fr;">
            <div class="choice-card">
              <input type="radio" name="booker" value="self" id="bk-self" checked>
              <label for="bk-self"><strong><?= t('pmr.booker.self') ?></strong></label>
            </div>
            <div class="choice-card">
              <input type="radio" name="booker" value="other" id="bk-other">
              <label for="bk-other"><strong><?= t('pmr.booker.other') ?></strong></label>
            </div>
          </div>
        </div>

        <div class="field">
          <label for="f-name"><?= t('book.name') ?></label>
          <input type="text" id="f-name" name="name" autocomplete="name" required>
          <span class="error-msg"><?= t('book.error.required') ?></span>
        </div>
        <div class="field">
          <label for="f-phone"><?= t('book.phone') ?></label>
          <input type="tel" id="f-phone" name="phone" autocomplete="tel" inputmode="tel" required>
          <span class="help"><?= t('book.phone.help') ?></span>
          <span class="error-msg"><?= t('book.error.phone') ?></span>
        </div>
        <div class="field">
          <label for="f-email"><?= t('book.email') ?> <span style="color:var(--text-dim);font-weight:400;">(<?= t('misc.optional') ?>)</span></label>
          <input type="email" id="f-email" name="email" autocomplete="email" inputmode="email">
          <span class="error-msg"><?= t('book.error.email') ?></span>
        </div>

        <div data-show-if="booker=other">
          <div class="field">
            <label for="f-passenger_name"><?= t('pmr.passenger_name') ?></label>
            <input type="text" id="f-passenger_name" name="passenger_name">
            <span class="error-msg"><?= t('book.error.required') ?></span>
          </div>
          <div class="field">
            <label for="f-passenger_phone"><?= t('pmr.passenger_phone') ?></label>
            <input type="tel" id="f-passenger_phone" name="passenger_phone" inputmode="tel">
          </div>
        </div>

        <div class="field">
          <label for="f-notes"><?= t('book.notes') ?></label>
          <textarea id="f-notes" name="notes" placeholder="<?= e(t('book.notes.ph')) ?>"></textarea>
        </div>
        <div style="position:absolute;left:-9999px;" aria-hidden="true">
          <input type="text" id="f-website" name="website" tabindex="-1" autocomplete="off">
        </div>
        <div class="wizard-nav">
          <button type="button" class="btn-back" data-back>&larr; <?= t('book.back') ?></button>
          <button type="button" class="btn btn-accent" data-next><?= t('book.next') ?></button>
        </div>
      </section>

      <!-- Étape 5 : confirmation -->
      <section class="wizard-step" data-step-el="5" aria-label="<?= e(t('book.step5.title')) ?>">
        <h2><?= t('book.step5.title') ?></h2>
        <dl class="summary-card">
          <div class="summary-row">
            <dt><?= t('book.summary.trip') ?></dt>
            <dd id="sum-trip"></dd>
            <button type="button" data-goto="1"><?= t('book.summary.edit') ?></button>
          </div>
          <div class="summary-row">
            <dt><?= t('book.summary.when') ?></dt>
            <dd id="sum-when"></dd>
            <button type="button" data-goto="2"><?= t('book.summary.edit') ?></button>
          </div>
          <div class="summary-row">
            <dt><?= t('book.summary.course') ?></dt>
            <dd id="sum-course"></dd>
            <button type="button" data-goto="3"><?= t('book.summary.edit') ?></button>
          </div>
          <div class="summary-row">
            <dt><?= t('book.summary.contact') ?></dt>
            <dd id="sum-contact"></dd>
            <button type="button" data-goto="4"><?= t('book.summary.edit') ?></button>
          </div>
        </dl>
        <div class="confirm-note">
          <svg viewBox="0 0 20 20" width="19" height="19" fill="none" aria-hidden="true"><circle cx="10" cy="10" r="8.4" stroke="currentColor" stroke-width="1.6"/><path d="M10 6.5v4.5m0 2.6v.4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
          <span><?= t('book.confirm.notice') ?></span>
        </div>
        <div class="wizard-nav">
          <button type="button" class="btn-back" data-back>&larr; <?= t('book.back') ?></button>
          <button type="button" class="btn btn-accent btn-lg" id="wizardSubmit"><?= t('book.submit') ?></button>
        </div>
      </section>
    </div>
  </div>
</div>

<script>
window.TK = {
  lang: <?= json_encode(LANG) ?>,
  kind: 'pmr',
  minAdvance: <?= $minAdvance ?>,
  phone: <?= json_encode($phone) ?>,
  phoneIntl: <?= json_encode($phoneIntl) ?>,
  api: <?= json_encode(url('api/submit.php')) ?>,
  csrf: <?= json_encode(csrf_token()) ?>,
  i18n: {
    months: <?= json_encode($months[LANG]) ?>,
    dows: <?= json_encode($dows[LANG]) ?>,
    step: <?= json_encode(t('book.step', ['n' => '{n}', 'total' => '{total}'])) ?>,
    required: <?= json_encode(t('book.error.required')) ?>,
    phoneErr: <?= json_encode(t('book.error.phone')) ?>,
    emailErr: <?= json_encode(t('book.error.email')) ?>,
    dateErr: <?= json_encode(t('book.error.date')) ?>,
    serverErr: <?= json_encode(t('book.error.server')) ?>,
    loading: <?= json_encode(t('misc.loading')) ?>,
    submit: <?= json_encode(t('book.submit')) ?>,
    prevMonth: 'Mois précédent',
    nextMonth: 'Mois suivant'
  }
};
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
