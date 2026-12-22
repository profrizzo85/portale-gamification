<?php
/** @var array $class */
/** @var array $students */
/** @var array $badgesByStudent */
/** @var array $allBadges */
$base = base_url();
?>
<div class="page-header">
  <div>
    <p class="eyebrow"><a class="breadcrumb-link" href="/">Classi</a> / Dettaglio</p>
    <div class="title-row">
      <h1>Classe <?= e($class['name']) ?></h1>
      <button class="btn btn-ghost btn-sm" data-open-modal="modal-rename-class">Rinomina</button>
    </div>
    <p class="muted"><?= count($students) ?> studenti · ID classe: <code><?= e($class['id']) ?></code></p>
  </div>
  <div class="header-actions">
    <a class="btn btn-ghost" href="/class/<?= e($class['id']) ?>/export/csv">Esporta CSV</a>
    <a class="btn btn-ghost" href="/class/<?= e($class['id']) ?>/export/print" target="_blank">Stampa tessere / PDF</a>
    <button class="btn btn-danger-outline" data-open-modal="modal-delete-class">Elimina classe</button>
  </div>
</div>

<section class="grid grid-2">
  <div class="card">
    <div class="card-header">
      <div>
        <h2>Assegna badge</h2>
        <p class="muted small">Inserisci l'ID studente (o scansionalo) e scegli un badge.</p>
      </div>
    </div>
    <form method="post" action="/class/<?= e($class['id']) ?>/assign" class="form-stack" id="assign-form">
      <?= csrf_field() ?>
      <label class="field">
        <span>ID studente</span>
        <div class="input-with-action">
          <input type="text" name="student_id" id="assign-student-id" required placeholder="Es. 3E_ABC123" list="student-id-list" autocomplete="off">
          <button type="button" class="btn btn-ghost" id="btn-scan-qr" title="Scansiona QR">📷 Scansiona</button>
        </div>
        <datalist id="student-id-list">
          <?php foreach ($students as $s): ?>
            <option value="<?= e($s['id']) ?>"></option>
          <?php endforeach; ?>
        </datalist>
      </label>

      <div id="qr-scanner-panel" class="scanner-panel" hidden>
        <div class="scanner-header">
          <span>Inquadra il QR dello studente</span>
          <button type="button" class="btn btn-ghost btn-sm" id="btn-stop-scan">Chiudi</button>
        </div>
        <div id="qr-reader" class="qr-reader"></div>
        <p class="muted small" id="qr-scan-status">La fotocamera richiede HTTPS o localhost.</p>
      </div>

      <label class="field">
        <span>Badge</span>
        <select name="badge_id" required>
          <option value="">Seleziona un badge…</option>
          <?php foreach ($allBadges as $b): ?>
            <option value="<?= e($b['id']) ?>">
              <?= e($b['name']) ?> (<?= str_repeat('★', (int)$b['stars']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
        <?php if (empty($allBadges)): ?>
          <small class="muted">Nessun badge disponibile. <a href="/badges">Crea il primo badge</a>.</small>
        <?php endif; ?>
      </label>

      <label class="field">
        <span>Nota (opzionale)</span>
        <input type="text" name="note" maxlength="200" placeholder="Es. Ottimo lavoro di gruppo">
      </label>

      <button type="submit" class="btn btn-primary">Assegna badge</button>
    </form>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <h2>Aggiungi studente</h2>
        <p class="muted small">Genera un nuovo ID studente per questa classe.</p>
      </div>
    </div>
    <div class="form-stack">
      <p class="muted">Il nuovo studente riceverà un ID univoco nel formato <code><?= e(slug_class_name($class['name'])) ?>_XXXXXX</code>.</p>
      <form method="post" action="/class/<?= e($class['id']) ?>/students">
        <?= csrf_field() ?>
        <button type="submit" class="btn btn-secondary">+ Aggiungi studente</button>
      </form>
    </div>
    <hr class="sep">
    <div class="mini-stats">
      <div class="mini-stat">
        <span class="mini-stat-value"><?= count($students) ?></span>
        <span class="mini-stat-label">Studenti</span>
      </div>
      <div class="mini-stat">
        <span class="mini-stat-value"><?= count($allBadges) ?></span>
        <span class="mini-stat-label">Badge in catalogo</span>
      </div>
    </div>
  </div>
</section>

<section class="card">
  <div class="card-header">
    <div>
      <h2>Studenti della classe</h2>
      <p class="muted small">Clicca sull'ID per aprire la pagina pubblica. Puoi scaricare il QR o rimuovere badge/studenti.</p>
    </div>
  </div>

  <?php if (empty($students)): ?>
    <div class="empty-inline">
      <p class="muted">Nessuno studente in questa classe. Aggiungine uno con il pulsante qui sopra.</p>
    </div>
  <?php else: ?>
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>Studente</th>
            <th>Badge assegnati</th>
            <th>QR</th>
            <th class="text-right">Azioni</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($students as $student): ?>
            <?php $sid = $student['id']; $studentBadges = $badgesByStudent[$sid] ?? []; $publicUrl = $base . '/student/' . $sid; ?>
            <tr>
              <td>
                <div class="student-id-cell">
                  <a class="student-link" href="/student/<?= e($sid) ?>" target="_blank" rel="noopener"><?= e($sid) ?></a>
                  <button class="btn-link copy-btn" data-copy="<?= e($publicUrl) ?>" title="Copia link pubblico">Copia link</button>
                </div>
              </td>
              <td>
                <div class="badge-chips">
                  <?php if (empty($studentBadges)): ?>
                    <span class="muted small">Nessun badge</span>
                  <?php else: ?>
                    <?php foreach ($studentBadges as $sb): ?>
                      <span class="badge-chip" style="--badge-color: <?= e($sb['color']) ?>" title="<?= e($sb['name']) ?><?= $sb['note'] !== '' ? ' — Nota: ' . e($sb['note']) : '' ?>">
                        <span class="badge-chip-icon"><?= e($sb['icon']) ?></span>
                        <span class="badge-chip-name"><?= e($sb['name']) ?></span>
                        <form method="post" action="/class/<?= e($class['id']) ?>/students/<?= e($sid) ?>/badges/<?= e($sb['badge_id']) ?>/remove" class="inline-form" onsubmit="return confirm('Rimuovere questo badge dallo studente?');">
                          <?= csrf_field() ?>
                          <button type="submit" class="chip-remove" aria-label="Rimuovi badge">×</button>
                        </form>
                      </span>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </div>
              </td>
              <td>
                <div class="qr-cell">
                  <div class="qr-box" data-qr-url="<?= e($publicUrl) ?>" data-qr-size="72"></div>
                  <button type="button" class="btn-link" data-download-qr="<?= e($publicUrl) ?>" data-qr-filename="<?= e($sid) ?>.png">Scarica PNG</button>
                </div>
              </td>
              <td class="text-right">
                <form method="post" action="/class/<?= e($class['id']) ?>/students/<?= e($sid) ?>/delete" class="inline-form" onsubmit="return confirm('Eliminare lo studente <?= e($sid) ?>? Verranno rimossi anche i suoi badge.');">
                  <?= csrf_field() ?>
                  <button type="submit" class="btn btn-danger-ghost btn-sm">Elimina</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</section>

<!-- Modale rinomina -->
<div class="modal" id="modal-rename-class" aria-hidden="true">
  <div class="modal-backdrop" data-close-modal></div>
  <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="modal-rename-title">
    <div class="modal-header">
      <h2 id="modal-rename-title">Rinomina classe</h2>
      <button class="icon-btn" data-close-modal aria-label="Chiudi">✕</button>
    </div>
    <form method="post" action="/class/<?= e($class['id']) ?>/update" class="form-stack">
      <?= csrf_field() ?>
      <label class="field">
        <span>Nome classe</span>
        <input type="text" name="name" maxlength="60" required value="<?= e($class['name']) ?>">
      </label>
      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" data-close-modal>Annulla</button>
        <button type="submit" class="btn btn-primary">Salva</button>
      </div>
    </form>
  </div>
</div>

<!-- Modale elimina classe -->
<div class="modal" id="modal-delete-class" aria-hidden="true">
  <div class="modal-backdrop" data-close-modal></div>
  <div class="modal-dialog" role="dialog" aria-modal="true" aria-labelledby="modal-delete-title">
    <div class="modal-header">
      <h2 id="modal-delete-title">Elimina classe</h2>
      <button class="icon-btn" data-close-modal aria-label="Chiudi">✕</button>
    </div>
    <div class="form-stack">
      <p>Stai per eliminare la classe <strong><?= e($class['name']) ?></strong> e tutti i suoi studenti e assegnazioni. Questa azione non è reversibile.</p>
      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" data-close-modal>Annulla</button>
        <form method="post" action="/class/<?= e($class['id']) ?>/delete" class="inline-form">
          <?= csrf_field() ?>
          <button type="submit" class="btn btn-danger">Elimina definitivamente</button>
        </form>
      </div>
    </div>
  </div>
</div>
