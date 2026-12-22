<?php
/** @var array $student */
/** @var array $badges */
$totalStars = 0;
foreach ($badges as $b) { $totalStars += (int) $b['stars']; }
?>
<section class="public-profile">
  <div class="card profile-hero">
    <div class="profile-hero-top">
      <div class="profile-avatar"><?= e(mb_strtoupper(mb_substr($student['class_name'], 0, 2))) ?></div>
      <div class="profile-identity">
        <p class="eyebrow">Profilo studente</p>
        <h1 class="profile-id"><?= e($student['id']) ?></h1>
        <p class="muted">Classe <strong><?= e($student['class_name']) ?></strong></p>
      </div>
    </div>
    <div class="profile-stats">
      <div class="mini-stat">
        <span class="mini-stat-value"><?= count($badges) ?></span>
        <span class="mini-stat-label">Badge ottenuti</span>
      </div>
      <div class="mini-stat">
        <span class="mini-stat-value"><?= $totalStars ?></span>
        <span class="mini-stat-label">Stelle totali</span>
      </div>
    </div>
  </div>

  <div class="section-heading">
    <h2>I tuoi badge</h2>
    <p class="muted">Ogni badge è un traguardo raggiunto. Continua così!</p>
  </div>

  <?php if (empty($badges)): ?>
    <div class="card empty-state">
      <div class="empty-icon">✨</div>
      <h3>Nessun badge ancora</h3>
      <p class="muted">Quando il tuo docente ti assegnerà un badge, lo vedrai comparire qui. Il prossimo potrebbe essere il tuo!</p>
    </div>
  <?php else: ?>
    <div class="grid grid-badges-public">
      <?php foreach ($badges as $b): ?>
        <article class="card badge-card-public">
          <div class="badge-card-top">
            <div class="badge-preview-circle" style="background: <?= e($b['color']) ?>">
              <span class="badge-preview-icon"><span class="icon-glyph" data-icon-name="<?= e($b['icon']) ?>"></span></span>
            </div>
            <div class="badge-card-stars"><?= str_repeat('★', (int)$b['stars']) ?><span class="stars-empty"><?= str_repeat('★', 3 - (int)$b['stars']) ?></span></div>
          </div>
          <h3 class="badge-card-name"><?= e($b['name']) ?></h3>
          <?php if ($b['category'] !== ''): ?>
            <div class="pill pill-muted badge-card-cat"><?= e($b['category']) ?></div>
          <?php endif; ?>
          <?php if ($b['description'] !== ''): ?>
            <p class="muted small badge-card-desc"><?= e($b['description']) ?></p>
          <?php endif; ?>
          <?php if ($b['note'] !== ''): ?>
            <div class="badge-note">
              <span class="badge-note-label">Nota del docente:</span>
              <span><?= e($b['note']) ?></span>
            </div>
          <?php endif; ?>
          <div class="badge-card-footer muted small">
            Assegnato il <?= e(format_datetime($b['assigned_at'])) ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
