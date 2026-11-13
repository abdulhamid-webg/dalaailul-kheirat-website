<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_once dirname(dirname(__DIR__)) . '/includes/functions.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth-check.php';
require_admin();

$page_title = 'Admin · Users';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        flash('error', 'Session expired.');
        redirect(SITE_URL . '/admin/users/index.php');
    }
    $action = $_POST['action'] ?? '';
    $targetId = (int)($_POST['user_id'] ?? 0);

    if ($targetId === (int)$_SESSION['user_id']) {
        flash('error', 'You cannot modify your own account here.');
        redirect(SITE_URL . '/admin/users/index.php');
    }

    if ($action === 'promote') {
        db()->prepare("UPDATE users SET role='admin' WHERE id=?")->execute([$targetId]);
        flash('success', 'User promoted to admin.');
    } elseif ($action === 'demote') {
        db()->prepare("UPDATE users SET role='user' WHERE id=?")->execute([$targetId]);
        flash('success', 'User demoted to regular user.');
    } elseif ($action === 'delete') {
        db()->prepare('DELETE FROM users WHERE id=?')->execute([$targetId]);
        flash('success', 'User deleted.');
    }
    redirect(SITE_URL . '/admin/users/index.php');
}

// Search / filter
$q = trim($_GET['q'] ?? '');
$filter = $_GET['filter'] ?? 'all';

$where = [];
$params = [];
if ($q !== '') {
    $where[] = '(name LIKE ? OR email LIKE ?)';
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($filter === 'admins') $where[] = "role = 'admin'";
elseif ($filter === 'users') $where[] = "role = 'user'";

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$sql = "SELECT u.id, u.name, u.email, u.role, u.created_at,
        (SELECT COUNT(*) FROM bookmarks WHERE user_id = u.id) AS bm_count,
        (SELECT COUNT(*) FROM reading_progress WHERE user_id = u.id) AS prog_count,
        (SELECT MAX(completed_at) FROM reading_progress WHERE user_id = u.id) AS last_activity
        FROM users u $whereSql
        ORDER BY u.id DESC";
$stmt = db()->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Users</h1>
        <p class="admin-page-sub"><?= count($users) ?> total<?= $q !== '' ? ' (filtered)' : '' ?></p>
    </div>
</div>

<?= render_flash('success', 'success') ?>
<?= render_flash('error', 'error') ?>

<form method="get" class="admin-panel" style="margin-bottom: 1rem; padding: 1rem;">
    <div style="display: flex; gap: .75rem; align-items: end; flex-wrap: wrap;">
        <div class="field" style="flex: 1; min-width: 200px; margin: 0;">
            <label for="q">Search</label>
            <input type="text" id="q" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Name or email…" style="width: 100%; padding: .6rem .75rem; border-radius: var(--radius-sm); border: 1px solid var(--c-border); background: #fff; min-height: 44px;">
        </div>
        <div class="field" style="min-width: 140px; margin: 0;">
            <label for="filter">Filter</label>
            <select id="filter" name="filter" style="width: 100%; padding: .6rem .75rem; border-radius: var(--radius-sm); border: 1px solid var(--c-border); background: #fff; min-height: 44px;">
                <option value="all" <?= $filter === 'all' ? 'selected' : '' ?>>All users</option>
                <option value="admins" <?= $filter === 'admins' ? 'selected' : '' ?>>Admins only</option>
                <option value="users" <?= $filter === 'users' ? 'selected' : '' ?>>Regular users</option>
            </select>
        </div>
        <button type="submit" class="btn">Apply</button>
        <?php if ($q !== '' || $filter !== 'all'): ?>
            <a href="<?= SITE_URL ?>/admin/users/index.php" class="btn">Clear</a>
        <?php endif; ?>
    </div>
</form>

<div class="admin-panel">
    <?php if (empty($users)): ?>
        <p class="admin-empty">No users match.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th style="width: 80px;">Role</th>
                    <th style="width: 80px;">Activity</th>
                    <th style="width: 130px;">Joined</th>
                    <th style="width: 240px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $u): ?>
                    <?php
                    $isSelf = (int)$u['id'] === (int)$_SESSION['user_id'];
                    $hasActivity = ((int)$u['bm_count'] + (int)$u['prog_count']) > 0;
                    ?>
                    <tr <?= $isSelf ? 'style="background: var(--c-surface-2);"' : '' ?>>
                        <td>
                            <?= htmlspecialchars($u['name']) ?>
                            <?php if ($isSelf): ?><span class="admin-badge admin-badge-neutral" style="margin-left: .35rem;">you</span><?php endif; ?>
                        </td>
                        <td class="admin-muted"><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <span class="admin-badge admin-badge-<?= $u['role'] === 'admin' ? 'accent' : 'neutral' ?>">
                                <?= htmlspecialchars($u['role']) ?>
                            </span>
                        </td>
                        <td class="admin-muted" style="font-size: .82rem;">
                            <?php if ($hasActivity): ?>
                                <?= (int)$u['bm_count'] ?>★ · <?= (int)$u['prog_count'] ?>✓
                            <?php else: ?>
                                <span style="color: var(--c-text-faint);">— none</span>
                            <?php endif; ?>
                        </td>
                        <td class="admin-muted"><?= htmlspecialchars(date('M j, Y', strtotime($u['created_at']))) ?></td>
                        <td>
                            <?php if ($isSelf): ?>
                                <span class="admin-muted" style="font-size: .82rem;">(your account)</span>
                            <?php else: ?>
                                <div style="display: flex; gap: .35rem; flex-wrap: wrap;">
                                    <a href="<?= SITE_URL ?>/admin/users/edit.php?id=<?= (int)$u['id'] ?>" class="admin-btn-sm">Edit</a>
                                    <?php if ($u['role'] === 'user'): ?>
                                        <form method="post" style="display:inline;">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="promote">
                                            <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                            <button type="submit" class="admin-btn-sm" onclick="return confirm('Promote this user to admin?');">Promote</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="post" style="display:inline;">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="demote">
                                            <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                            <button type="submit" class="admin-btn-sm" onclick="return confirm('Demote this admin?');">Demote</button>
                                        </form>
                                    <?php endif; ?>
                                    <form method="post" style="display:inline;" onsubmit="return confirm('Delete this user? This cannot be undone.');">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="user_id" value="<?= (int)$u['id'] ?>">
                                        <button type="submit" class="admin-btn-sm admin-btn-danger">Delete</button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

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