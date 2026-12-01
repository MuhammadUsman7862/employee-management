<div class="card narrow">
    <h1>Create account</h1>
    <form method="post" action="<?= e(url('register')) ?>" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(Session::csrfToken()) ?>">
        <?php
        $fields = [
            ['username', 'Username', 'text'],
            ['email', 'Email', 'email'],
            ['password', 'Password', 'password'],
            ['password_confirm', 'Confirm password', 'password'],
        ];
        foreach ($fields as [$name, $label, $type]): ?>
            <div class="field <?= isset($errors[$name]) ? 'has-error' : '' ?>">
                <label for="<?= $name ?>"><?= $label ?></label>
                <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>"
                       <?= $type !== 'password' ? 'value="' . old($old, $name) . '"' : '' ?> required>
                <?php if (isset($errors[$name])): ?><small class="error"><?= e($errors[$name]) ?></small><?php endif; ?>
            </div>
        <?php endforeach; ?>
        <p class="muted small">Password: at least 8 characters, with a letter and a number.</p>
        <button class="btn" type="submit">Register</button>
    </form>
    <p class="muted">Already registered? <a href="<?= e(url('login')) ?>">Log in</a>.</p>
</div>
