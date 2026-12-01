<h1>Users</h1>
<div class="card">
    <div class="table-wrap">
    <table>
        <thead><tr><th>Username</th><th>Email</th><th>Joined</th><th>Role</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= e($u['username']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e(substr($u['created_at'], 0, 10)) ?></td>
                <td>
                    <?php if ((int) $u['id'] === Auth::id()): ?>
                        <span class="badge badge-admin">Admin</span> <span class="muted small">(you)</span>
                    <?php else: ?>
                        <form class="inline-form" method="post" action="<?= e(url('users/role')) ?>">
                            <input type="hidden" name="csrf_token" value="<?= e(Session::csrfToken()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <select name="role">
                                <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>User</option>
                                <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                            </select>
                            <button class="btn btn-small" type="submit">Save</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
</div>
