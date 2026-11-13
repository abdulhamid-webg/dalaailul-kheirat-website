<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_once dirname(dirname(__DIR__)) . '/includes/functions.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth-check.php';

$page_title = 'Admin · Passages';

$filterChapter = (int)($_GET['chapter'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 20;
$offset = ($page - 1) * $perPage;

$chapters = db()->query('SELECT id, day_number, title_en FROM chapters ORDER BY day_number ASC')->fetchAll();

$where = '';
$params = [];
if ($filterChapter > 0) {
    $where = 'WHERE p.chapter_id = ?';
    $params[] = $filterChapter;
}

$countStmt = db()->prepare("SELECT COUNT(*) FROM passages p $where");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

$sql = "SELECT p.*, c.title_en AS chapter_title, c.day_number
        FROM passages p
        JOIN chapters c ON c.id = p.chapter_id
        $where
        ORDER BY c.day_number ASC, p.sort_order ASC
        LIMIT $perPage OFFSET $offset";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$passages = $stmt->fetchAll();

require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Passages</h1>
        <p class="admin-page-sub"><?= $total ?> passage<?= $total === 1 ? '' : 's' ?> total</p>
    </div>
    <a href="<?= SITE_URL ?>/admin/passages/add.php" class="btn btn-primary">+ Add Passage</a>
</div>

<?= render_flash('success', 'success') ?>
<?= render_flash('error', 'error') ?>

<form method="get" class="admin-panel" style="margin-bottom: 1rem; padding: 1rem;">
    <div style="display: flex; gap: .75rem; align-items: end; flex-wrap: wrap;">
        <div class="field" style="flex: 1; min-width: 200px; margin: 0;">
            <label for="chapter">Filter by chapter</label>
            <select id="chapter" name="chapter" style="width: 100%; padding: .6rem .75rem; border-radius: var(--radius-sm); border: 1px solid var(--c-border); background: #fff; min-height: 44px;">
                <option value="0">— All chapters —</option>
                <?php foreach ($chapters as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= $filterChapter === (int)$c['id'] ? 'selected' : '' ?>>
                        Day <?= (int)$c['day_number'] ?> · <?= htmlspecialchars($c['title_en']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn">Filter</button>
        <?php if ($filterChapter): ?>
            <a href="<?= SITE_URL ?>/admin/passages/index.php" class="btn">Clear</a>
        <?php endif; ?>
    </div>
</form>

<?php if (empty($passages)): ?>
    <div class="admin-panel">
        <p class="admin-empty">No passages found. <?= $filterChapter ? 'Try clearing the filter.' : 'Add one to get started.' ?></p>
    </div>
<?php else: ?>
    <div class="admin-panel">
        <table class="admin-table">
            <thead>
                <tr>
                    <th style="width: 60px;">Day</th>
                    <th>Title</th>
                    <th>Arabic Preview</th>
                    <th style="width: 180px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($passages as $p): ?>
                    <tr>
                        <td><strong><?= (int)$p['day_number'] ?></strong></td>
                        <td>
                            <div><?= htmlspecialchars($p['title_en'] ?: '(untitled)') ?></div>
                            <div class="admin-muted" style="font-size: .78rem;"><?= htmlspecialchars($p['chapter_title']) ?></div>
                        </td>
                        <td class="ar" style="direction: rtl; text-align: right; max-width: 260px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                            <?= htmlspecialchars(mb_substr($p['arabic_text'], 0, 60)) ?><?= mb_strlen($p['arabic_text']) > 60 ? '…' : '' ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: .35rem; flex-wrap: wrap;">
                                <a href="<?= SITE_URL ?>/admin/passages/edit.php?id=<?= (int)$p['id'] ?>" class="admin-btn-sm">Edit</a>
                                <form method="post" action="<?= SITE_URL ?>/admin/passages/delete.php" style="display:inline;" onsubmit="return confirm('Delete this passage?');">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                    <button type="submit" class="admin-btn-sm admin-btn-danger">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <div style="display: flex; gap: .35rem; justify-content: center; margin-top: 1.5rem; flex-wrap: wrap;">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php $url = SITE_URL . '/admin/passages/index.php?page=' . $i . ($filterChapter ? '&chapter=' . $filterChapter : ''); ?>
                <a href="<?= $url ?>" class="btn <?= $i === $page ? 'btn-primary' : '' ?>" style="padding: .4rem .8rem; min-height: 36px;"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>

<style>
    .admin-btn-sm {
        display: inline-block; padding: .35rem .7rem; font-size: .8rem;
        border-radius: 6px; border: 1px solid var(--c-border);
        background: var(--c-surface); color: var(--c-text-soft);
        text-decoration: none; cursor: pointer; font-family: inherit;
        transition: all .15s; min-height: 32px;
    }
    .admin-btn-sm:hover { background: var(--c-surface-2); border-color: var(--c-border-hi); }
    .admin-btn-danger { color: #8a2c1a; border-color: #e6b9ae; }
    .admin-btn-danger:hover { background: #fbeae7; }
</style>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>