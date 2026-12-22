<?php
/** @var array $badges */
$iconOptions = [
    'Premi' => ['trophy', 'medal', 'star', 'crown', 'gem', 'rocket', 'fire', 'bolt'],
    'Studio' => ['book', 'pencil', 'brain', 'lightbulb', 'microscope', 'calculator', 'globe', 'music'],
    'Comportamento' => ['heart', 'handshake', 'smile', 'sun', 'shield', 'check', 'clock', 'leaf'],
    'Extra' => ['palette', 'camera', 'code', 'puzzle', 'flag', 'mountain', 'compass', 'sparkles'],
];
$palette = ['#3B82F6','#10B981','#F59E0B','#EF4444','#8B5CF6','#EC4899','#14B8A6','#F97316','#6366F1','#64748B'];
?>
<div class="page-header">
  <div>
    <p class="eyebrow">Catalogo</p>
    <h1>Badge</h1>
    <p class="muted">Crea i badge da assegnare agli studenti. Puoi modificarli in qualsiasi momento.</p>
  </div>
</div>

<section class="grid grid-2">
  <div class="card">
    <div class="card-header">
      <div>
        <h2>Nuovo badge</h2>
        <p class="muted small">Compila i campi e guarda l'anteprima in tempo reale.</p>
      </div>
    </div>
    <form method="post" action="/badges" class="form-stack" id="badge-create-form">
      <?= csrf_field() ?>
      <label class="field">
        <span>Nome</span>
        <input type="text" name="name" id="badge-name" maxlength="60" required placeholder="Es. Lettore esperto" value="<?= e(old('name')) ?>">
      </label>
      <label class="field">
        <span>Descrizione</span>
        <textarea name="description" id="badge-description" maxlength="200" rows="2" placeholder="Breve descrizione del traguardo"><?= e(old('description')) ?></textarea>
      </label>
      <div class="field-row">
        <label class="field">
          <span>Categoria</span>
          <input type="text" name="category" id="badge-category" maxlength="40" placeholder="Es. Lettura" value="<?= e(old('category')) ?>">
        </label>
        <label class="field">
          <span>Stelle (1-3)</span>
          <select name="stars" id="badge-stars">
            <?php $oldStars = old('stars', '1'); ?>
            <option value="1" <?= $oldStars === '1' ? 'selected' : '' ?>>★ (1)</option>
            <option value="2" <?= $oldStars === '2' ? 'selected' : '' ?>>★★ (2)</option>
            <option value="3" <?= $oldStars === '3' ? 'selected' : '' ?>>★★★ (3)</option>
          </select>
        </label>
      </div>

      <div class="field">
        <span>Icona</span>
        <input type="hidden" name="icon" id="badge-icon" value="<?= e(old('icon', 'star')) ?>">
        <div class="icon-picker" id="icon-picker">
          <?php foreach ($iconOptions as $group => $icons): ?>
            <div class="icon-picker-group">
              <div class="icon-picker-label"><?= e($group) ?></div>
              <div class="icon-picker-grid">
                <?php foreach ($icons as $icon): ?>
                  <button type="button" class="icon-option" data-icon="<?= e($icon) ?>" title="<?= e($icon) ?>">
                    <span class="icon-glyph" data-icon-name="<?= e($icon) ?>"></span>
                  </button>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="field">
        <span>Colore</span>
        <div class="color-row">
          <input type="color" name="color" id="badge-color" value="<?= e(old('color', '#3B82F6')) ?>" class="color-input">
          <div class="palette">
            <?php foreach ($palette as $c): ?>
              <button type="button" class="palette-swatch" data-color="<?= e($c) ?>" style="background: <?= e($c) ?>" aria-label="Colore <?= e($c) ?>"></button>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="preview-block">
        <span class="field-label">Anteprima</span>
        <div class="badge-preview">
          <div class="badge-preview-circle" id="preview-circle" style="background:#3B82F6">
            <span class="badge-preview-icon" id="preview-icon"></span>
          </div>
          <div class="badge-preview-meta">
            <div class="badge-preview-name" id="preview-name">Nome badge</div>
            <div class="badge-preview-desc muted small" id="preview-desc">Descrizione del badge</div>
            <div class="badge-preview-stars" id="preview-stars">★</div>
          </div>
        </div>
      </div>

      <button type="submit" class="btn btn-primary">Crea badge</button>
    </form>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <h2>Badge esistenti</h2>
        <p class="muted small"><?= count($badges) ?> badge nel catalogo.</p>
      </div>
    </div>

    <?php if (empty($badges)): ?>
      <div class="empty-inline">
        <p class="muted">Nessun badge ancora. Usa il modulo per crearne uno.</p>
      </div>
    <?php else: ?>
      <div class="badge-list">
        <?php foreach ($badges as $b): ?>
          <article class="badge-item">
            <div class="badge-item-left">
              <div class="badge-preview-circle small" style="background: <?= e($b['color']) ?>">
                <span class="badge-preview-icon"><span class="icon-glyph" data-icon-name="<?= e($b['icon']) ?>"></span></span>
              </div>
              <div>
                <div class="badge-item-name"><?= e($b['name']) ?></div>
                <div class="muted small"><?= e($b['description'] !== '' ? $b['description'] : 'Nessuna descrizione') ?></div>
                <div class="badge-item-meta">
                  <span class="stars"><?= str_repeat('★', (int)$b['stars']) ?></span>
                  <?php if ($b['category'] !== ''): ?><span class="pill pill-muted"><?= e($b['category']) ?></span><?php endif; ?>
                </div>
              </div>
            </div>
            <div class="badge-item-actions">
              <button type="button" class="btn btn-ghost btn-sm"
                data-edit-badge
                data-id="<?= e($b['id']) ?>"
                data-name="<?= e($b['name']) ?>"
                data-description="<?= e($b['description']) ?>"
                data-category="<?= e($b['category']) ?>"
                data-icon="<?= e($b['icon']) ?>"
                data-color="<?= e($b['color']) ?>"
                data-stars="<?= (int) $b['stars'] ?>">Modifica</button>
              <form method="post" action="/badges/<?= e($b['id']) ?>/delete" class="inline-form" onsubmit="return confirm('Eliminare il badge \"<?= e($b['name']) ?>\"? Verrà rimosso da tutti gli studenti.');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-danger-ghost btn-sm">Elimina</button>
              </form>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Modale modifica badge -->
<div class="modal" id="modal-edit-badge" aria-hidden="true">
  <div class="modal-backdrop" data-close-modal></div>
  <div class="modal-dialog modal-wide" role="dialog" aria-modal="true" aria-labelledby="modal-edit-badge-title">
    <div class="modal-header">
      <h2 id="modal-edit-badge-title">Modifica badge</h2>
      <button class="icon-btn" data-close-modal aria-label="Chiudi">✕</button>
    </div>
    <form method="post" action="" class="form-stack" id="badge-edit-form">
      <?= csrf_field() ?>
      <div class="field-row">
        <label class="field">
          <span>Nome</span>
          <input type="text" name="name" id="edit-badge-name" maxlength="60" required>
        </label>
        <label class="field">
          <span>Categoria</span>
          <input type="text" name="category" id="edit-badge-category" maxlength="40">
        </label>
      </div>
      <label class="field">
        <span>Descrizione</span>
        <textarea name="description" id="edit-badge-description" maxlength="200" rows="2"></textarea>
      </label>
      <div class="field-row">
        <label class="field">
          <span>Icona (identificatore)</span>
          <input type="text" name="icon" id="edit-badge-icon" maxlength="40" required pattern="[A-Za-z0-9 _-]{1,40}">
          <small class="muted">Usa uno degli identificatori mostrati nel catalogo (es. star, trophy, book).</small>
        </label>
        <label class="field">
          <span>Stelle</span>
          <select name="stars" id="edit-badge-stars">
            <option value="1">★ (1)</option>
            <option value="2">★★ (2)</option>
            <option value="3">★★★ (3)</option>
          </select>
        </label>
      </div>
      <label class="field">
        <span>Colore</span>
        <div class="color-row">
          <input type="color" name="color" id="edit-badge-color" class="color-input" value="#3B82F6">
          <div class="palette">
            <?php foreach ($palette as $c): ?>
              <button type="button" class="palette-swatch" data-color-target="edit-badge-color" data-color="<?= e($c) ?>" style="background: <?= e($c) ?>" aria-label="Colore <?= e($c) ?>"></button>
            <?php endforeach; ?>
          </div>
        </div>
      </label>
      <div class="preview-block">
        <span class="field-label">Anteprima</span>
        <div class="badge-preview">
          <div class="badge-preview-circle" id="edit-preview-circle" style="background:#3B82F6">
            <span class="badge-preview-icon" id="edit-preview-icon"></span>
          </div>
          <div class="badge-preview-meta">
            <div class="badge-preview-name" id="edit-preview-name">Nome badge</div>
            <div class="badge-preview-desc muted small" id="edit-preview-desc">Descrizione</div>
            <div class="badge-preview-stars" id="edit-preview-stars">★</div>
          </div>
        </div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn btn-ghost" data-close-modal>Annulla</button>
        <button type="submit" class="btn btn-primary">Salva modifiche</button>
      </div>
    </form>
  </div>
</div>
