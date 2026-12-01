<div class="card narrow">
    <h1>Login</h1>
    <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="<?= e(url('login')) ?>" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(Session::csrfToken()) ?>">
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= old($old, 'email') ?>" required autofocus>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button class="btn" type="submit">Log in</button>
    </form>
    <p class="muted">No account? <a href="<?= e(url('register')) ?>">Register here</a>.</p>
</div>
