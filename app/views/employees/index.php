<div class="page-head">
    <h1>Employees</h1>
    <?php if (Auth::isAdmin()): ?>
        <a class="btn" href="<?= e(url('employees/create')) ?>">+ Add employee</a>
    <?php endif; ?>
</div>

<form class="card filters" method="get" action="<?= e(url()) ?>">
    <input type="hidden" name="route" value="employees">
    <input type="search" name="q" placeholder="Search name, email or job title" value="<?= e($filters['q']) ?>">
    <select name="department_id">
        <option value="">All departments</option>
        <?php foreach ($departments as $d): ?>
            <option value="<?= (int) $d['id'] ?>" <?= (int) $filters['department_id'] === (int) $d['id'] ? 'selected' : '' ?>>
                <?= e($d['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
    <button class="btn" type="submit">Search</button>
    <?php if ($filters['q'] !== '' || $filters['department_id']): ?>
        <a class="btn btn-light" href="<?= e(url('employees')) ?>">Clear</a>
    <?php endif; ?>
</form>

<div class="card">
    <p class="muted small"><?= (int) $result['total'] ?> employee(s) found &middot; page <?= (int) $result['page'] ?> of <?= (int) $result['total_pages'] ?></p>
    <?php if (!$result['items']): ?>
        <p>No employees match your search.</p>
    <?php else: ?>
        <div class="table-wrap">
        <table>
            <thead>
            <tr><th>Name</th><th>Email</th><th>Job title</th><th>Department</th><th>Hire date</th><th class="right">Salary</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($result['items'] as $emp): ?>
                <tr>
                    <td><?= e($emp['first_name'] . ' ' . $emp['last_name']) ?></td>
                    <td><?= e($emp['email']) ?></td>
                    <td><?= e($emp['job_title']) ?></td>
                    <td><?= e($emp['department_name']) ?></td>
                    <td><?= e($emp['hire_date']) ?></td>
                    <td class="right"><?= e(number_format((float) $emp['salary'], 2)) ?></td>
                    <td class="actions">
                        <a class="btn btn-small btn-light" href="<?= e(url('employees/edit', ['id' => $emp['id']])) ?>">Edit</a>
                        <?php if (Auth::isAdmin()): ?>
                            <form class="inline-form" method="post" action="<?= e(url('employees/delete')) ?>"
                                  onsubmit="return confirm('Delete this employee?');">
                                <input type="hidden" name="csrf_token" value="<?= e(Session::csrfToken()) ?>">
                                <input type="hidden" name="id" value="<?= (int) $emp['id'] ?>">
                                <button class="btn btn-small btn-danger" type="submit">Delete</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>
        <?php View::partial('pagination', [
            'result' => $result,
            'route'  => 'employees',
            'query'  => array_filter(['q' => $filters['q'], 'department_id' => $filters['department_id']]),
        ]); ?>
    <?php endif; ?>
</div>
