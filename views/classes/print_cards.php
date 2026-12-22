<?php
/** @var array $class */
/** @var array $students */
$base = base_url();
?>
<section class="print-page">
  <div class="print-toolbar no-print">
    <div>
      <h1>Tessere classe <?= e($class['name']) ?></h1>
      <p class="muted">Stampa questa pagina o usa "Salva come PDF" dal browser. I QR codificano il link pubblico dello studente.</p>
    </div>
    <div class="print-toolbar-actions">
      <a class="btn btn-ghost" href="/class/<?= e($class['id']) ?>">← Torna alla classe</a>
      <button class="btn btn-primary" onclick="window.print()">Stampa / Salva PDF</button>
    </div>
  </div>

  <?php if (empty($students)): ?>
    <p class="muted">Nessuno studente da stampare.</p>
  <?php else: ?>
    <div class="cards-grid">
      <?php foreach ($students as $student): ?>
        <?php $sid = $student['id']; $url = $base . '/student/' . $sid; ?>
        <div class="student-card-print">
          <div class="student-card-print-header">
            <span class="student-card-brand">Portale Gamification</span>
            <span class="student-card-class"><?= e($class['name']) ?></span>
          </div>
          <div class="student-card-print-body">
            <div class="student-card-qr" data-qr-url="<?= e($url) ?>" data-qr-size="140"></div>
            <div class="student-card-info">
              <div class="student-card-label">ID Studente</div>
              <div class="student-card-id"><?= e($sid) ?></div>
              <div class="student-card-url"><?= e($url) ?></div>
            </div>
          </div>
          <div class="student-card-print-footer">
            Scansiona il QR per vedere i tuoi badge
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
