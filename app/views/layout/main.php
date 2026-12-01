<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle ? $pageTitle . ' | ' : '') ?><?= e(config('app.name', 'Employee Management System')) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="<?= e(url('dashboard')) ?>">EMS</a>
        <?php if (Auth::check()): ?>
            <nav class="nav">
                <a href="<?= e(url('dashboard')) ?>">Dashboard</a>
                <a href="<?= e(url('employees')) ?>">Employees</a>
                <a href="<?= e(url('departments')) ?>">Departments</a>
                <?php if (Auth::isAdmin()): ?>
                    <a href="<?= e(url('users')) ?>">Users</a>
                <?php endif; ?>
            </nav>
            <form class="inline-form" method="post" action="<?= e(url('logout')) ?>">
                <input type="hidden" name="csrf_token" value="<?= e(Session::csrfToken()) ?>">
                <span class="who"><?= e(Auth::user()['username']) ?>
                    <span class="badge <?= Auth::isAdmin() ? 'badge-admin' : 'badge-user' ?>"><?= Auth::isAdmin() ? 'Admin' : 'User' ?></span>
                </span>
                <button class="btn btn-small btn-light" type="submit">Log out</button>
            </form>
        <?php else: ?>
            <nav class="nav">
                <a href="<?= e(url('login')) ?>">Login</a>
                <a href="<?= e(url('register')) ?>">Register</a>
            </nav>
        <?php endif; ?>
    </div>
</header>

<main class="container">
    <?php foreach ($flashMessages as $flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></div>
    <?php endforeach; ?>

    <?= $content ?>
</main>

<footer class="footer">Employee Management System &middot; Core PHP &amp; MySQL</footer>
</body>
</html>
