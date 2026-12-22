<?php /** @var array $classes */ ?>
<div class="page-header">
  <div>
    <p class="eyebrow">Panoramica</p>
    <h1>Le tue classi</h1>
    <p class="muted">Crea una classe, genera gli studenti e assegna badge con il QR code.</p>
  </div>
  <button class="btn btn-primary" data-open-modal="modal-create-class">+ Nuova classe</button>
</div>

<?php if (empty($classes)): ?>
  <section class="card empty-state">
    <div class="empty-icon">🏫</div>
    <h2>Nessuna classe ancora</h2>
    <p class="muted">Crea la tua prima classe per iniziare a generare studenti e badge.</p>
    <button class="btn btn-primary" data-open-modal="modal-create-class">Crea una classe</button>
  </section>
<?php else: ?>
  <section class="grid grid-cards">
    <?php foreach ($classes as $class): ?>
      <a class="card class-card" href="/class/<?= e($class['id']) ?>">
        <div class="class-card-top">
          <div class="class-avatar"><?= e(mb_strtoupper(mb_substr($class['name'], 0, 2))) ?></div>
          <span class="pill"><?= (int) $class['student_count'] ?> studenti</span>
        </div>
        <h2 class="class-name"><?= e($class['name']) ?></h2>
        <p class="muted small">Creata il <?= e(format_datetime($class['created_at'])) ?></p>
        <div class="class-card-footer">
          <span class="link-arrow">Apri classe →</span>
        </div>
      </a>
    <?php endforeach; ?>
  </section>
<?php endif; ?>

<div class="modal" id="modal-create-class" aria-hidden="true">
  <div class="modal-backdrop" data-close-modal></div>
  <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="modal-create-title">
    <div class="modal-header">
      <h2 id="modal-create-title">Crea nuova classe</h2>
      <button class="icon-btn" data-close-modal aria-label="Chiudi">✕</button>
    </div>
    <form method="post" action="/classes" class="form-stack">
      <?= csrf_field() ?>
      <label class="field">
        <span>Nome classe</span>
        <input type="text" name="name" maxlength="60" required placeholder="Es. 3E Scienze" value="<?= e(old('name')) ?>">
      </label>
      <label class="field">
        <span>Numero studenti da generare</span>
        <input type="number" name="student_count" min="0" max="200" value="<?= e(old('student_count', '0')) ?>">
        <small class="muted">Gli ID saranno nel formato <code>NOMECLASSE_XXXXXX</code>.</small>
      </label>
      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" data-close-modal>Annulla</button>
        <button type="submit" class="btn btn-primary">Crea classe</button>
      </div>
    </form>
  </div>
</div>
