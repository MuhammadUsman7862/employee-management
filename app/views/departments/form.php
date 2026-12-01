<div class="card narrow">
    <h1><?= e($heading) ?></h1>
    <form method="post" action="<?= e(url($action)) ?>" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e(Session::csrfToken()) ?>">
        <?php if ($id): ?><input type="hidden" name="id" value="<?= (int) $id ?>"><?php endif; ?>

        <div class="field <?= isset($errors['name']) ? 'has-error' : '' ?>">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="<?= old($department, 'name') ?>">
            <?php if (isset($errors['name'])): ?><small class="error"><?= e($errors['name']) ?></small><?php endif; ?>
        </div>
        <div class="field <?= isset($errors['description']) ? 'has-error' : '' ?>">
            <label for="description">Description (optional)</label>
            <input type="text" id="description" name="description" value="<?= old($department, 'description') ?>">
            <?php if (isset($errors['description'])): ?><small class="error"><?= e($errors['description']) ?></small><?php endif; ?>
        </div>

        <button class="btn" type="submit">Save</button>
        <a class="btn btn-light" href="<?= e(url('departments')) ?>">Cancel</a>
    </form>
</div>
