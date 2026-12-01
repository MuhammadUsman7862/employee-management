<div class="page-head">
    <h1>Departments</h1>
    <?php if (Auth::isAdmin()): ?>
        <a class="btn" href="<?= e(url('departments/create')) ?>">+ Add department</a>
    <?php endif; ?>
</div>

<div class="card">
    <?php if (!$departments): ?>
        <p>No departments yet.</p>
    <?php else: ?>
        <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Description</th><th class="right">Employees</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($departments as $d): ?>
                <tr>
                    <td><?= e($d['name']) ?></td>
                    <td><?= e($d['description']) ?></td>
                    <td class="right">
                        <a href="<?= e(url('employees', ['department_id' => $d['id']])) ?>"><?= (int) $d['employee_count'] ?></a>
                    </td>
                    <td class="actions">
                        <?php if (Auth::isAdmin()): ?>
                            <a class="btn btn-small btn-light" href="<?= e(url('departments/edit', ['id' => $d['id']])) ?>">Edit</a>
                            <form class="inline-form" method="post" action="<?= e(url('departments/delete')) ?>"
                                  onsubmit="return confirm('Delete this department?');">
                                <input type="hidden" name="csrf_token" value="<?= e(Session::csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $d['id'] ?>">
                                <button class="btn btn-small btn-danger" type="submit">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
    <?php endif; ?>
</div>
