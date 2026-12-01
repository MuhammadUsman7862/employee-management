<?php
/** Expects: $result (page, total_pages), $route, $query (filters to keep in links) */
$page = $result['page'];
$last = $result['total_pages'];
if ($last <= 1) {
    return;
}
$link = fn(int $p) => url($route, $query + ['page' => $p]);

// Show up to 5 page numbers around the current page.
$start = max(1, $page - 2);
$end = min($last, $start + 4);
$start = max(1, $end - 4);
?>
<nav class="pagination" aria-label="Pages">
    <?php if ($page > 1): ?>
        <a href="<?= e($link($page - 1)) ?>">&laquo; Previous</a>
    <?php endif; ?>
    <?php for ($p = $start; $p <= $end; $p++): ?>
        <?php if ($p === $page): ?>
            <span class="current"><?= $p ?></span>
        <?php else: ?>
            <a href="<?= e($link($p)) ?>"><?= $p ?></a>
        <?php endif; ?>
    <?php endfor; ?>
    <?php if ($page < $last): ?>
        <a href="<?= e($link($page + 1)) ?>">Next &raquo;</a>
    <?php endif; ?>
</nav>
