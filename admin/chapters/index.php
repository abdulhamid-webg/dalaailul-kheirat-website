<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_once dirname(dirname(__DIR__)) . '/includes/functions.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth-check.php';

$page_title = 'Admin · Chapters';

$chapters = db()->query('SELECT c.*, (SELECT COUNT(*) FROM passages WHERE chapter_id = c.id) AS passage_count FROM chapters c ORDER BY c.day_number ASC')->fetchAll();

require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Chapters</h1>
        <p class="admin-page-sub"><?= count($chapters) ?> chapters · one per day</p>
    </div>
    <a href="<?= SITE_URL ?>/admin/chapters/add.php" class="btn btn-primary">+ Add Chapter</a>
</div>

<?= render_flash('success', 'success') ?>
<?= render_flash('error', 'error') ?>

<?php if (empty($chapters)): ?>
    <div class="admin-panel">
        <p class="admin-empty">No chapters yet. Add your first one to get started.</p>
    </div>
<?php else: ?>
    <div class="admin-panel">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Day</th>
                    <th>Title (English)</th>
                    <th>Title (Arabic)</th>
                    <th style="width: 90px;">Passages</th>
                    <th style="width: 90px;">Active</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($chapters as $c): ?>
                    <tr>
                        <td><strong><?= (int)$c['day_number'] ?></strong></td>
                        <td><?= htmlspecialchars($c['title_en']) ?></td>
                        <td class="ar" style="direction: rtl; text-align: right;"><?= htmlspecialchars($c['title_ar']) ?></td>
                        <td><?= (int)$c['passage_count'] ?></td>
                        <td>
                            <span class="admin-badge admin-badge-<?= $c['is_active'] ? 'accent' : 'neutral' ?>">
                                <?= $c['is_active'] ? 'Yes' : 'No' ?>
                            </span>
                        </td>
                        <td>
                            <div style="display: flex; gap: .35rem; flex-wrap: wrap;">
                                <a href="<?= SITE_URL ?>/admin/passages/index.php?chapter=<?= (int)$c['id'] ?>" class="admin-btn-sm">Passages</a>
                                <a href="<?= SITE_URL ?>/admin/chapters/edit.php?id=<?= (int)$c['id'] ?>" class="admin-btn-sm">Edit</a>
                                <form method="post" action="<?= SITE_URL ?>/admin/chapters/delete.php" style="display:inline;" onsubmit="return confirm('Delete this chapter and all its passages?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
                                    <button type="submit" class="admin-btn-sm admin-btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<style>
    .admin-btn-sm {
        display: inline-block;
        padding: .35rem .7rem;
        font-size: .8rem;
        border-radius: 6px;
        border: 1px solid var(--c-border);
        background: var(--c-surface);
        color: var(--c-text-soft);
        text-decoration: none;
        cursor: pointer;
        font-family: inherit;
        transition: all .15s;
        min-height: 32px;
    }
    .admin-btn-sm:hover { background: var(--c-surface-2); border-color: var(--c-border-hi); }
    .admin-btn-danger { color: #8a2c1a; border-color: #e6b9ae; }
    .admin-btn-danger:hover { background: #fbeae7; }
</style>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>