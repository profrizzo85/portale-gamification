<?php
/** @var string $title */
/** @var string $contentView */
$user = \App\Auth::user();
$success = flash_get('success');
$error = flash_get('error');
$isPrint = !empty($printMode);
$isPublic = !empty($publicPage);
?>
<!doctype html>
<html lang="it">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title ?? 'Portale Gamification') ?></title>
  <meta name="color-scheme" content="light">
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body class="<?= $isPrint ? 'print-mode' : '' ?>">
  <?php if (!$isPrint): ?>
  <header class="topbar">
    <div class="container topbar-inner">
      <a class="brand" href="/">
        <span class="brand-mark">★</span>
        <span class="brand-text">Portale Gamification</span>
      </a>
      <nav class="nav">
        <?php if ($user): ?>
          <a class="nav-link" href="/">Classi</a>
          <a class="nav-link" href="/badges">Badge</a>
          <span class="nav-user">Ciao, <?= e($user['username']) ?></span>
          <form action="/logout" method="post" class="inline-form">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-ghost btn-sm">Esci</button>
          </form>
        <?php elseif ($isPublic): ?>
          <span class="nav-user muted">Pagina pubblica studente</span>
        <?php else: ?>
          <a class="nav-link" href="/login">Accedi</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <?php endif; ?>

  <main class="container page-content">
    <?php if ($success): ?>
      <div class="alert alert-success" data-auto-hide="1"><?= e($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <?php require $contentView; ?>
  </main>

  <?php if (!$isPrint): ?>
  <footer class="footer">
    <div class="container footer-inner">
      <span>Portale Gamification · PHP + SQLite · leggero e locale</span>
      <span class="muted">Dati in <code>data/gamification.sqlite</code></span>
    </div>
  </footer>
  <?php endif; ?>

  <div id="toast-container" class="toast-container" aria-live="polite" aria-atomic="true"></div>
  <script>window.APP_BASE_URL = <?= json_encode(base_url(), JSON_UNESCAPED_SLASHES) ?>;</script>
  <script src="/assets/qrcode.min.js"></script>
  <script src="/assets/html5-qrcode.min.js"></script>
  <script src="/assets/app.js" defer></script>
</body>
</html>
