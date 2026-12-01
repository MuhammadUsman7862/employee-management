<h1>Dashboard</h1>
<div class="stats">
    <div class="card stat"><span class="num"><?= (int) $employeeCount ?></span><span>Employees</span></div>
    <div class="card stat"><span class="num"><?= (int) $departmentCount ?></span><span>Departments</span></div>
</div>

<div class="card">
    <h2>Recently added</h2>
    <?php if (!$recent): ?>
        <p class="muted">No employees yet.</p>
    <?php else: ?>
        <table>
            <thead><tr><th>Name</th><th>Job title</th><th>Department</th></tr></thead>
            <tbody>
            <?php foreach ($recent as $r): ?>
                <tr>
                    <td><?= e($r['first_name'] . ' ' . $r['last_name']) ?></td>
                    <td><?= e($r['job_title']) ?></td>
                    <td><?= e($r['department_name']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
