<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_once dirname(dirname(__DIR__)) . '/includes/functions.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth-check.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM chapters WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$chapter = $stmt->fetch();

if (!$chapter) {
    flash('error', 'Chapter not found.');
    redirect(SITE_URL . '/admin/chapters/index.php');
}

$errors = [];
$old = $chapter;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $errors[] = 'Session expired.';
    } else {
        $old['day_number']  = (int)($_POST['day_number'] ?? 1);
        $old['title_en']    = trim($_POST['title_en'] ?? '');
        $old['title_ar']    = trim($_POST['title_ar'] ?? '');
        $old['description'] = trim($_POST['description'] ?? '');
        $old['is_active']   = !empty($_POST['is_active']) ? 1 : 0;

        if ($old['day_number'] < 1 || $old['day_number'] > 8) $errors[] = 'Day number must be between 1 and 8.';
        if ($old['title_en'] === '') $errors[] = 'English title is required.';
        if ($old['title_ar'] === '') $errors[] = 'Arabic title is required.';

        if (!$errors) {
            $stmt = db()->prepare('UPDATE chapters SET day_number=?, title_en=?, title_ar=?, description=?, sort_order=?, is_active=? WHERE id=?');
            $stmt->execute([$old['day_number'], $old['title_en'], $old['title_ar'], $old['description'], $old['day_number'], $old['is_active'], $id]);
            flash('success', 'Chapter updated.');
            redirect(SITE_URL . '/admin/chapters/index.php');
        }
    }
}

$page_title = 'Admin · Edit Chapter';
require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Edit Chapter</h1>
        <p class="admin-page-sub"><a href="<?= SITE_URL ?>/admin/chapters/index.php" style="color: var(--c-text-mute);">← Back to chapters</a></p>
    </div>
</div>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" class="admin-panel" style="max-width: 720px;">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="admin-form-grid">
        <div class="field">
            <label for="day_number">Day Number (1–8)</label>
            <input type="number" id="day_number" name="day_number" value="<?= (int)$old['day_number'] ?>" min="1" max="8" required>
        </div>
        <div class="field">
            <label for="is_active">Active</label>
            <label style="display:flex; align-items:center; gap:.4rem; min-height:44px;">
                <input type="checkbox" id="is_active" name="is_active" value="1" <?= $old['is_active'] ? 'checked' : '' ?> style="width:auto; min-height:auto;">
                <span style="font-size:.92rem; color: var(--c-text-mute);">Visible on the site</span>
            </label>
        </div>
    </div>

    <div class="field">
        <label for="title_en">Title (English)</label>
        <input type="text" id="title_en" name="title_en" value="<?= htmlspecialchars($old['title_en']) ?>" required>
    </div>

    <div class="field">
        <label for="title_ar">Title (Arabic)</label>
        <input type="text" id="title_ar" name="title_ar" value="<?= htmlspecialchars($old['title_ar']) ?>" required dir="rtl" style="font-family: 'Amiri', serif; font-size: 1.15rem; text-align: right;">
    </div>

    <div class="field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="3" style="width:100%; padding:.75rem 1rem; font-family:inherit; font-size:1rem; border-radius: var(--radius-sm); border: 1px solid var(--c-border); background: #fff;"><?= htmlspecialchars($old['description']) ?></textarea>
    </div>

    <div style="display: flex; gap: .75rem; flex-wrap: wrap; margin-top: 1rem;">
        <button type="submit" class="btn btn-primary">Update Chapter</button>
        <a href="<?= SITE_URL ?>/admin/chapters/index.php" class="btn">Cancel</a>
    </div>
</form>

<style>
    .admin-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    @media (max-width: 600px) { .admin-form-grid { grid-template-columns: 1fr; } }
</style>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>