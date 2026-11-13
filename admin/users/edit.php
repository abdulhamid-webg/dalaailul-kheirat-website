<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_once dirname(dirname(__DIR__)) . '/includes/functions.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth-check.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$user = $stmt->fetch();

if (!$user) {
    flash('error', 'User not found.');
    redirect(SITE_URL . '/admin/users/index.php');
}

$errors = [];
$old = $user;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $errors[] = 'Session expired.';
    } else {
        $old['name'] = trim($_POST['name'] ?? '');
        $old['role'] = $_POST['role'] ?? 'user';
        $newPassword = $_POST['new_password'] ?? '';

        if ($old['name'] === '') $errors[] = 'Name is required.';
        if (!in_array($old['role'], ['user','admin'], true)) $errors[] = 'Invalid role.';
        if ($newPassword !== '' && strlen($newPassword) < PASSWORD_MIN_LEN) {
            $errors[] = 'New password must be at least ' . PASSWORD_MIN_LEN . ' characters.';
        }

        // Prevent demoting yourself
        if ($id === (int)$_SESSION['user_id'] && $old['role'] !== 'admin') {
            $errors[] = 'You cannot demote your own account.';
        }

        if (!$errors) {
            if ($newPassword !== '') {
                $hash = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = db()->prepare('UPDATE users SET name=?, role=?, password_hash=? WHERE id=?');
                $stmt->execute([$old['name'], $old['role'], $hash, $id]);
            } else {
                $stmt = db()->prepare('UPDATE users SET name=?, role=? WHERE id=?');
                $stmt->execute([$old['name'], $old['role'], $id]);
            }
            flash('success', 'User updated.');
            redirect(SITE_URL . '/admin/users/index.php');
        }
    }
}

$page_title = 'Admin · Edit User';
require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Edit User</h1>
        <p class="admin-page-sub"><a href="<?= SITE_URL ?>/admin/users/index.php" style="color: var(--c-text-mute);">← Back to users</a></p>
    </div>
</div>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" class="admin-panel" style="max-width: 620px;">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="field">
        <label>Email (read-only)</label>
        <input type="email" value="<?= htmlspecialchars($user['email']) ?>" disabled>
    </div>

    <div class="field">
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="<?= htmlspecialchars($old['name']) ?>" required>
    </div>

    <div class="field">
        <label for="role">Role</label>
        <select id="role" name="role" <?= $id === (int)$_SESSION['user_id'] ? 'disabled' : '' ?> style="padding: .75rem 1rem; border-radius: var(--radius-sm); border: 1px solid var(--c-border); background: #fff; min-height: 44px;">
            <option value="user"  <?= $old['role'] === 'user' ? 'selected' : '' ?>>User</option>
            <option value="admin" <?= $old['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
        </select>
        <?php if ($id === (int)$_SESSION['user_id']): ?>
            <input type="hidden" name="role" value="admin">
            <div class="admin-muted" style="font-size: .82rem; margin-top: .35rem;">You cannot change your own role.</div>
        <?php endif; ?>
    </div>

    <div class="field">
        <label for="new_password">New Password <span class="admin-muted" style="text-transform:none; letter-spacing:0;">(leave blank to keep current)</span></label>
        <input type="password" id="new_password" name="new_password" autocomplete="new-password">
    </div>

    <div style="display: flex; gap: .75rem; flex-wrap: wrap; margin-top: 1rem;">
        <button type="submit" class="btn btn-primary">Update User</button>
        <a href="<?= SITE_URL ?>/admin/users/index.php" class="btn">Cancel</a>
    </div>
</form>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>