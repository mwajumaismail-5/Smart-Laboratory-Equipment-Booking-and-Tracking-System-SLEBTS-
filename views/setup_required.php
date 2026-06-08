<section class="auth-card">
    <div class="auth-intro">
        <span class="logo-mark">SL</span>
        <h1>SLEBTS Database Setup Required</h1>
        <p>The application files are ready. Start MySQL and import the provided database script before signing in.</p>
    </div>
    <div class="form-panel">
        <h2>Setup Steps</h2>
        <p>Import <strong>database/slebs_database.sql</strong> into MySQL, then refresh this page.</p>
        <p class="muted">Database name: <strong>slebs_database</strong></p>
        <p class="muted">Default login after import: <strong>admin@slebts.test</strong> / <strong>password</strong></p>
        <p class="muted">Connection message: <?= e($dbError ?? 'Database is not reachable.') ?></p>
    </div>
</section>
