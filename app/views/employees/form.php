<?php $get = fn(string $k) => old($employee, $k); ?>
<div class="card narrow-wide">
    <h1><?= e($heading) ?></h1>
    <form method="post" action="<?= e(url($action)) ?>" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(Session::csrfToken()) ?>">
        <?php if ($id): ?><input type="hidden" name="id" value="<?= (int) $id ?>"><?php endif; ?>

        <div class="grid-2">
            <?php
            $fields = [
                ['first_name', 'First name', 'text'],
                ['last_name', 'Last name', 'text'],
                ['email', 'Email', 'email'],
                ['phone', 'Phone (optional)', 'text'],
                ['job_title', 'Job title', 'text'],
                ['salary', 'Salary', 'number'],
                ['hire_date', 'Hire date', 'date'],
            ];
            foreach ($fields as [$name, $label, $type]): ?>
                <div class="field <?= isset($errors[$name]) ? 'has-error' : '' ?>">
                    <label for="<?= $name ?>"><?= $label ?></label>
                    <input type="<?= $type ?>" id="<?= $name ?>" name="<?= $name ?>" value="<?= $get($name) ?>"
                           <?= $type === 'number' ? 'step="0.01" min="0"' : '' ?>
                           <?= $type === 'date' ? 'max="' . date('Y-m-d') . '"' : '' ?>>
                    <?php if (isset($errors[$name])): ?><small class="error"><?= e($errors[$name]) ?></small><?php endif; ?>
                </div>
            <?php endforeach; ?>

            <div class="field <?= isset($errors['department_id']) ? 'has-error' : '' ?>">
                <label for="department_id">Department</label>
                <select id="department_id" name="department_id">
                    <option value="">Choose...</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?= (int) $d['id'] ?>" <?= (string) ($employee['department_id'] ?? '') === (string) $d['id'] ? 'selected' : '' ?>>
                            <?= e($d['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['department_id'])): ?><small class="error"><?= e($errors['department_id']) ?></small><?php endif; ?>
            </div>
        </div>

        <button class="btn" type="submit">Save</button>
        <a class="btn btn-light" href="<?= e(url('employees')) ?>">Cancel</a>
    </form>
</div>
