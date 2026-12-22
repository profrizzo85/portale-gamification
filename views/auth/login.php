<section class="auth-wrap">
  <div class="card auth-card">
    <div class="auth-header">
      <div class="auth-badge">★</div>
      <h1>Accesso docente</h1>
      <p class="muted">Accedi per gestire classi, badge e assegnazioni.</p>
    </div>
    <form method="post" action="/login" class="form-stack">
      <?= csrf_field() ?>
      <label class="field">
        <span>Username</span>
        <input type="text" name="username" required autocomplete="username" autofocus>
      </label>
      <label class="field">
        <span>Password</span>
        <input type="password" name="password" required autocomplete="current-password">
      </label>
      <button type="submit" class="btn btn-primary btn-block">Entra</button>
    </form>
    <p class="muted small auth-note">Credenziali iniziali: <code>admin</code> / <code>admin123</code> (modificabili con variabili ambiente).</p>
  </div>
</section>
