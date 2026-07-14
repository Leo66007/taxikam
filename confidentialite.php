<?php
require __DIR__ . '/config.php';
$pageKey = 'privacy';
$navActive = '';
include __DIR__ . '/includes/header.php';
?>

<div class="page-hero">
  <div class="container-tight">
    <h1 class="display"><?= t('legal.privacy.title') ?></h1>
  </div>
</div>

<section style="padding-top:0;">
  <div class="container-tight" style="display:grid;gap:22px;max-width:760px;">
    <p style="font-size:1.05rem;line-height:1.75;"><?= t('legal.privacy.intro') ?></p>
    <p style="font-size:1.05rem;line-height:1.75;color:var(--text-dim);"><?= t('legal.privacy.cookies') ?></p>
    <p style="font-size:1.05rem;line-height:1.75;color:var(--text-dim);"><?= t('legal.privacy.rights') ?></p>
    <div style="margin-top:12px;">
      <a href="<?= url('contact.php') ?>" class="btn btn-ghost"><?= t('nav.contact') ?></a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
