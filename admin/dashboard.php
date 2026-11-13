<?php
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/functions.php';
require_once dirname(__DIR__) . '/includes/auth-check.php';
require_admin();

$page_title = 'Admin · Dashboard';

// Stats
$stats = [
    'users'              => (int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'users_admins'       => (int)db()->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn(),
    'chapters'           => (int)db()->query('SELECT COUNT(*) FROM chapters')->fetchColumn(),
    'passages'           => (int)db()->query('SELECT COUNT(*) FROM passages')->fetchColumn(),
    'bookmarks'          => (int)db()->query('SELECT COUNT(*) FROM bookmarks')->fetchColumn(),
    'progress'           => (int)db()->query('SELECT COUNT(*) FROM reading_progress')->fetchColumn(),
    'messages'           => (int)db()->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn(),
    'messages_unread'    => (int)db()->query('SELECT COUNT(*) FROM contact_messages WHERE is_read = 0')->fetchColumn(),
    'divine_names'       => (int)db()->query('SELECT COUNT(*) FROM divine_names')->fetchColumn(),
    'prophet_names'      => (int)db()->query('SELECT COUNT(*) FROM prophet_names')->fetchColumn(),
];

// Health check
$health = ['db' => 'ok', 'tables' => 0, 'expected' => 10];
try {
    $stmt = db()->query("SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = 'dalailul_khairat'");
    $health['tables'] = (int)$stmt->fetchColumn();
    $health['db'] = $health['tables'] >= $health['expected'] ? 'ok' : 'warn';
} catch (Throwable $e) {
    $health['db'] = 'error';
}

// Recent users
$recentUsers = db()->query('SELECT id, name, email, role, created_at FROM users ORDER BY id DESC LIMIT 5')->fetchAll();

// Recent messages
$recentMsgs = db()->query('SELECT id, name, email, subject, is_read, created_at FROM contact_messages ORDER BY id DESC LIMIT 5')->fetchAll();

// Recent bookmarks (activity feed)
$recentBookmarks = db()->query(
    'SELECT b.created_at, u.name AS user_name, p.title_en, p.section_label, c.title_en AS chapter
     FROM bookmarks b
     JOIN users u ON u.id = b.user_id
     JOIN passages p ON p.id = b.passage_id
     JOIN chapters c ON c.id = p.chapter_id
     ORDER BY b.created_at DESC LIMIT 5'
)->fetchAll();

// Recent progress
$recentProgress = db()->query(
    'SELECT rp.completed_at, u.name AS user_name, c.title_en AS chapter, c.day_number
     FROM reading_progress rp
     JOIN users u ON u.id = rp.user_id
     JOIN chapters c ON c.id = rp.chapter_id
     ORDER BY rp.completed_at DESC LIMIT 5'
)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Dashboard</h1>
        <p class="admin-page-sub">Welcome back, <?= htmlspecialchars($_SESSION['user_name'] ?? '') ?>.</p>
    </div>
    <div style="display: flex; gap: .5rem; flex-wrap: wrap;">
        <a href="<?= SITE_URL ?>/admin/chapters/add.php" class="btn btn-primary" style="font-size:.85rem;">+ Chapter</a>
        <a href="<?= SITE_URL ?>/admin/passages/add.php" class="btn btn-primary" style="font-size:.85rem;">+ Passage</a>
    </div>
</div>

<!-- ============ STATS ============ -->
<div class="admin-stat-grid">
    <div class="admin-stat">
        <div class="admin-stat-label">Users</div>
        <div class="admin-stat-value"><?= $stats['users'] ?></div>
        <div class="admin-stat-sub"><?= $stats['users_admins'] ?> admin<?= $stats['users_admins'] === 1 ? '' : 's' ?></div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-label">Content</div>
        <div class="admin-stat-value"><?= $stats['passages'] ?></div>
        <div class="admin-stat-sub">passages · <?= $stats['chapters'] ?> chapters</div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-label">Engagement</div>
        <div class="admin-stat-value"><?= $stats['bookmarks'] + $stats['progress'] ?></div>
        <div class="admin-stat-sub"><?= $stats['bookmarks'] ?> bookmarks · <?= $stats['progress'] ?> progress</div>
    </div>
    <div class="admin-stat">
        <div class="admin-stat-label">Messages</div>
        <div class="admin-stat-value"><?= $stats['messages'] ?></div>
        <div class="admin-stat-sub"><?= $stats['messages_unread'] ?> unread</div>
    </div>
</div>

<!-- ============ HEALTH + NAMES ============ -->
<div class="admin-panels" style="margin-bottom: 1.5rem;">
    <section class="admin-panel">
        <div class="admin-panel-head">
            <h2 class="admin-panel-title">System Health</h2>
        </div>
        <?php if ($health['db'] === 'ok'): ?>
            <div style="display: flex; align-items: center; gap: .75rem; padding: .5rem 0;">
                <span style="font-size: 1.5rem;">✅</span>
                <div>
                    <div style="font-weight: 600; color: #2f5233;">All systems operational</div>
                    <div class="admin-muted" style="font-size: .85rem;">Database connected · <?= $health['tables'] ?> tables</div>
                </div>
            </div>
        <?php elseif ($health['db'] === 'warn'): ?>
            <div style="display: flex; align-items: center; gap: .75rem; padding: .5rem 0;">
                <span style="font-size: 1.5rem;">⚠️</span>
                <div>
                    <div style="font-weight: 600; color: #8a6b1a;">Some tables missing</div>
                    <div class="admin-muted" style="font-size: .85rem;">Found <?= $health['tables'] ?> of <?= $health['expected'] ?> tables — import schema from database/dalailul_khairat.sql</div>
                </div>
            </div>
        <?php else: ?>
            <div style="display: flex; align-items: center; gap: .75rem; padding: .5rem 0;">
                <span style="font-size: 1.5rem;">❌</span>
                <div>
                    <div style="font-weight: 600; color: #8a2c1a;">Database connection failed</div>
                    <div class="admin-muted" style="font-size: .85rem;">Check config/database.php</div>
                </div>
            </div>
        <?php endif; ?>
    </section>

    <section class="admin-panel">
        <div class="admin-panel-head">
            <h2 class="admin-panel-title">Reference Content</h2>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: .5rem;">
            <div style="text-align: center; padding: .75rem; background: var(--c-surface-2); border-radius: var(--radius-sm);">
                <div style="font-size: 1.5rem; font-weight: 600; color: var(--c-text-soft);"><?= $stats['divine_names'] ?></div>
                <div class="admin-muted" style="font-size: .78rem; margin-top: .15rem;">Names of Allah</div>
            </div>
            <div style="text-align: center; padding: .75rem; background: var(--c-surface-2); border-radius: var(--radius-sm);">
                <div style="font-size: 1.5rem; font-weight: 600; color: var(--c-text-soft);"><?= $stats['prophet_names'] ?></div>
                <div class="admin-muted" style="font-size: .78rem; margin-top: .15rem;">Names of Prophet ﷺ</div>
            </div>
        </div>
    </section>
</div>

<!-- ============ ACTIVITY FEED + MESSAGES ============ -->
<div class="admin-panels">
    <section class="admin-panel">
        <div class="admin-panel-head">
            <h2 class="admin-panel-title">Recent Activity</h2>
        </div>
        <?php if (empty($recentBookmarks) && empty($recentProgress)): ?>
            <p class="admin-empty">No activity yet.</p>
        <?php else: ?>
            <?php
            $feed = [];
            foreach ($recentBookmarks as $b) {
                $feed[] = ['when' => $b['created_at'], 'type' => 'bookmark', 'user' => $b['user_name'], 'detail' => $b['title_en'] ?: $b['section_label'], 'context' => $b['chapter']];
            }
            foreach ($recentProgress as $r) {
                $feed[] = ['when' => $r['completed_at'], 'type' => 'progress', 'user' => $r['user_name'], 'detail' => 'completed Day ' . $r['day_number'], 'context' => $r['chapter']];
            }
            usort($feed, function($a, $b) { return strcmp($b['when'], $a['when']); });
            $feed = array_slice($feed, 0, 8);
            foreach ($feed as $f):
            ?>
                <div style="padding: .65rem 0; border-bottom: 1px solid var(--c-border); display: flex; gap: .75rem; align-items: flex-start;">
                    <span style="flex-shrink: 0; font-size: 1.15rem;"><?= $f['type'] === 'bookmark' ? '★' : '✓' ?></span>
                    <div style="flex: 1; min-width: 0;">
                        <div style="font-size: .9rem; color: var(--c-text-soft);">
                            <strong><?= htmlspecialchars($f['user']) ?></strong>
                            <?= $f['type'] === 'bookmark' ? 'bookmarked' : 'completed' ?>
                            <span style="color: var(--c-text-mute);"><?= htmlspecialchars($f['detail'] ?: '') ?></span>
                        </div>
                        <div class="admin-muted" style="font-size: .78rem;">
                            <?= htmlspecialchars($f['context']) ?> ·
                            <?= htmlspecialchars(date('M j · H:i', strtotime($f['when']))) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

    <section class="admin-panel">
        <div class="admin-panel-head">
            <h2 class="admin-panel-title">Recent Messages</h2>
            <a href="<?= SITE_URL ?>/admin/messages/index.php" class="admin-panel-link">All messages →</a>
        </div>
        <?php if (empty($recentMsgs)): ?>
            <p class="admin-empty">No messages yet.</p>
        <?php else: ?>
            <div class="admin-msg-list">
                <?php foreach ($recentMsgs as $m): ?>
                    <div class="admin-msg <?= $m['is_read'] ? '' : 'unread' ?>">
                        <div class="admin-msg-head">
                            <strong><?= htmlspecialchars($m['name']) ?></strong>
                            <span class="admin-muted"><?= htmlspecialchars($m['email']) ?></span>
                            <?php if (!$m['is_read']): ?>
                                <span class="admin-badge admin-badge-accent">new</span>
                            <?php endif; ?>
                        </div>
                        <div class="admin-msg-subject"><?= htmlspecialchars($m['subject'] ?: '(no subject)') ?></div>
                        <div class="admin-msg-date"><?= htmlspecialchars(date('M j, Y · H:i', strtotime($m['created_at']))) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<!-- ============ RECENT USERS ============ -->
<section class="admin-panel" style="margin-top: 1.5rem;">
    <div class="admin-panel-head">
        <h2 class="admin-panel-title">Recent Users</h2>
        <a href="<?= SITE_URL ?>/admin/users/index.php" class="admin-panel-link">All users →</a>
    </div>
    <?php if (empty($recentUsers)): ?>
        <p class="admin-empty">No users yet.</p>
    <?php else: ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentUsers as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['name']) ?></td>
                        <td class="admin-muted"><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <span class="admin-badge admin-badge-<?= $u['role'] === 'admin' ? 'accent' : 'neutral' ?>">
                                <?= htmlspecialchars($u['role']) ?>
                            </span>
                        </td>
                        <td class="admin-muted"><?= htmlspecialchars(date('M j, Y', strtotime($u['created_at']))) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<!-- ============ QUICK ACTIONS ============ -->
<div class="admin-quick">
    <h2 class="admin-panel-title">Quick Actions</h2>
    <div class="admin-quick-grid">
        <a href="<?= SITE_URL ?>/admin/chapters/add.php" class="admin-quick-link">+ Add Chapter</a>
        <a href="<?= SITE_URL ?>/admin/passages/add.php" class="admin-quick-link">+ Add Passage</a>
        <a href="<?= SITE_URL ?>/admin/users/index.php" class="admin-quick-link">Manage Users</a>
        <a href="<?= SITE_URL ?>/admin/messages/index.php" class="admin-quick-link">View Messages</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>