<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_once dirname(dirname(__DIR__)) . '/includes/functions.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth-check.php';
require_admin();

$page_title = 'Admin · Messages';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        flash('error', 'Session expired.');
        redirect(SITE_URL . '/admin/messages/index.php');
    }
    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['message_id'] ?? 0);

    if ($action === 'mark_read' && $id > 0) {
        db()->prepare('UPDATE contact_messages SET is_read = 1 WHERE id = ?')->execute([$id]);
        flash('success', 'Marked as read.');
    } elseif ($action === 'mark_unread' && $id > 0) {
        db()->prepare('UPDATE contact_messages SET is_read = 0 WHERE id = ?')->execute([$id]);
        flash('success', 'Marked as unread.');
    } elseif ($action === 'delete' && $id > 0) {
        db()->prepare('DELETE FROM contact_messages WHERE id = ?')->execute([$id]);
        flash('success', 'Message deleted.');
    } elseif ($action === 'mark_all_read') {
        db()->prepare('UPDATE contact_messages SET is_read = 1 WHERE is_read = 0')->execute();
        flash('success', 'All messages marked as read.');
    }
    redirect(SITE_URL . '/admin/messages/index.php');
}

$filter = $_GET['filter'] ?? 'all';
$where = '';
if ($filter === 'unread') $where = 'WHERE is_read = 0';
elseif ($filter === 'read') $where = 'WHERE is_read = 1';

$messages = db()->query("SELECT * FROM contact_messages $where ORDER BY created_at DESC")->fetchAll();
$unreadCount = (int)db()->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn();

require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Messages</h1>
        <p class="admin-page-sub"><?= count($messages) ?> message<?= count($messages) === 1 ? '' : 's' ?> · <?= $unreadCount ?> unread</p>
    </div>
    <div style="display: flex; gap: .5rem; flex-wrap: wrap;">
        <a href="<?= SITE_URL ?>/admin/messages/index.php" class="btn <?= $filter === 'all' ? 'btn-primary' : '' ?>">All</a>
        <a href="<?= SITE_URL ?>/admin/messages/index.php?filter=unread" class="btn <?= $filter === 'unread' ? 'btn-primary' : '' ?>">Unread</a>
        <a href="<?= SITE_URL ?>/admin/messages/index.php?filter=read" class="btn <?= $filter === 'read' ? 'btn-primary' : '' ?>">Read</a>
    </div>
</div>

<?= render_flash('success', 'success') ?>
<?= render_flash('error', 'error') ?>

<?php if ($unreadCount > 0): ?>
    <form method="post" style="margin-bottom: 1rem;">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="mark_all_read">
        <button type="submit" class="btn" style="font-size: .85rem;">✓ Mark all <?= $unreadCount ?> as read</button>
    </form>
<?php endif; ?>

<?php if (empty($messages)): ?>
    <div class="admin-panel">
        <p class="admin-empty">No messages<?= $filter !== 'all' ? ' in this filter' : '' ?>.</p>
    </div>
<?php else: ?>
    <div style="display: flex; flex-direction: column; gap: .75rem;">
        <?php foreach ($messages as $m): ?>
            <div class="admin-msg <?= $m['is_read'] ? '' : 'unread' ?>">
                <div class="admin-msg-head">
                    <strong><?= htmlspecialchars($m['name']) ?></strong>
                    <span class="admin-muted"><?= htmlspecialchars($m['email']) ?></span>
                    <?php if (!$m['is_read']): ?>
                        <span class="admin-badge admin-badge-accent">new</span>
                    <?php endif; ?>
                    <span style="margin-left: auto; font-size: .78rem; color: var(--c-text-faint);">
                        <?= htmlspecialchars(date('M j, Y · H:i', strtotime($m['created_at']))) ?>
                    </span>
                </div>
                <div class="admin-msg-subject">
                    <strong>Subject:</strong> <?= htmlspecialchars($m['subject'] ?: '(no subject)') ?>
                </div>
                <div style="margin: .5rem 0; padding: .75rem 1rem; background: #fff; border-radius: var(--radius-sm); border: 1px solid var(--c-border); color: var(--c-text-soft); font-size: .92rem; white-space: pre-wrap;"><?= htmlspecialchars($m['message']) ?></div>
                <div style="display: flex; gap: .35rem; flex-wrap: wrap;">
                    <?php if ($m['is_read']): ?>
                        <form method="post" style="display:inline;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="mark_unread">
                            <input type="hidden" name="message_id" value="<?= (int)$m['id'] ?>">
                            <button type="submit" class="admin-btn-sm">Mark unread</button>
                        </form>
                    <?php else: ?>
                        <form method="post" style="display:inline;">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="mark_read">
                            <input type="hidden" name="message_id" value="<?= (int)$m['id'] ?>">
                            <button type="submit" class="admin-btn-sm">Mark read</button>
                        </form>
                    <?php endif; ?>
                    <a href="mailto:<?= htmlspecialchars($m['email']) ?>?subject=Re: <?= htmlspecialchars($m['subject'] ?: 'Your message') ?>" class="admin-btn-sm">Reply by email</a>
                    <form method="post" style="display:inline;" onsubmit="return confirm('Delete this message?');">
                        <?= csrf_field() ?>
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="message_id" value="<?= (int)$m['id'] ?>">
                        <button type="submit" class="admin-btn-sm admin-btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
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