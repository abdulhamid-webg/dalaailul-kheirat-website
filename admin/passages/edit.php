<?php
require_once dirname(dirname(__DIR__)) . '/config.php';
require_once dirname(dirname(__DIR__)) . '/includes/functions.php';
require_once dirname(dirname(__DIR__)) . '/includes/auth-check.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$stmt = db()->prepare('SELECT * FROM passages WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$passage = $stmt->fetch();

if (!$passage) {
    flash('error', 'Passage not found.');
    redirect(SITE_URL . '/admin/passages/index.php');
}

$chapters = db()->query('SELECT id, day_number, title_en FROM chapters ORDER BY day_number ASC')->fetchAll();
$errors = [];
$old = $passage;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $errors[] = 'Session expired.';
    } else {
        $old['chapter_id']      = (int)($_POST['chapter_id'] ?? 0);
        $old['title_en']        = trim($_POST['title_en'] ?? '');
        $old['arabic_text']     = trim($_POST['arabic_text'] ?? '');
        $old['transliteration'] = trim($_POST['transliteration'] ?? '');
        $old['translation']     = trim($_POST['translation'] ?? '');
        $old['sort_order']      = (int)($_POST['sort_order'] ?? 1);

        if ($old['chapter_id'] <= 0) $errors[] = 'Please select a chapter.';
        if ($old['arabic_text'] === '') $errors[] = 'Arabic text is required.';

        if (!$errors) {
            $stmt = db()->prepare('UPDATE passages SET chapter_id=?, title_en=?, arabic_text=?, transliteration=?, translation=?, sort_order=? WHERE id=?');
            $stmt->execute([$old['chapter_id'], $old['title_en'], $old['arabic_text'], $old['transliteration'], $old['translation'], $old['sort_order'], $id]);
            flash('success', 'Passage updated.');
            redirect(SITE_URL . '/admin/passages/index.php?chapter=' . $old['chapter_id']);
        }
    }
}

$page_title = 'Admin · Edit Passage';
require_once dirname(__DIR__) . '/includes/header.php';
?>

<div class="admin-page-head">
    <div>
        <h1 class="admin-page-title">Edit Passage</h1>
        <p class="admin-page-sub"><a href="<?= SITE_URL ?>/admin/passages/index.php" style="color: var(--c-text-mute);">← Back to passages</a></p>
    </div>
</div>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post" class="admin-panel" style="max-width: 820px;">
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="admin-form-grid">
        <div class="field">
            <label for="chapter_id">Chapter</label>
            <select id="chapter_id" name="chapter_id" required style="padding: .75rem 1rem; border-radius: var(--radius-sm); border: 1px solid var(--c-border); background: #fff; min-height: 44px;">
                <?php foreach ($chapters as $c): ?>
                    <option value="<?= (int)$c['id'] ?>" <?= (int)$old['chapter_id'] === (int)$c['id'] ? 'selected' : '' ?>>
                        Day <?= (int)$c['day_number'] ?> · <?= htmlspecialchars($c['title_en']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="sort_order">Sort Order</label>
            <input type="number" id="sort_order" name="sort_order" value="<?= (int)$old['sort_order'] ?>" min="1">
        </div>
    </div>

    <div class="field">
        <label for="title_en">Title</label>
        <input type="text" id="title_en" name="title_en" value="<?= htmlspecialchars($old['title_en']) ?>">
    </div>

    <div class="field">
        <label for="arabic_text">Arabic Text</label>
        <textarea id="arabic_text" name="arabic_text" rows="4" required dir="rtl" style="width:100%; padding: 1rem; font-family: 'Amiri', serif; font-size: 1.4rem; line-height: 1.9; text-align: right; border-radius: var(--radius-sm); border: 1px solid var(--c-border); background: #fff;"><?= htmlspecialchars($old['arabic_text']) ?></textarea>
    </div>

    <div class="field">
        <label for="transliteration">Transliteration</label>
        <textarea id="transliteration" name="transliteration" rows="2" style="width:100%; padding: .75rem 1rem; font-family:inherit; font-size:.95rem; font-style: italic; border-radius: var(--radius-sm); border: 1px solid var(--c-border); background: #fff;"><?= htmlspecialchars($old['transliteration']) ?></textarea>
    </div>

    <div class="field">
        <label for="translation">Translation</label>
        <textarea id="translation" name="translation" rows="3" style="width:100%; padding: .75rem 1rem; font-family:inherit; font-size:.95rem; border-radius: var(--radius-sm); border: 1px solid var(--c-border); background: #fff;"><?= htmlspecialchars($old['translation']) ?></textarea>
    </div>

    <div style="display: flex; gap: .75rem; flex-wrap: wrap; margin-top: 1rem;">
        <button type="submit" class="btn btn-primary">Update Passage</button>
        <a href="<?= SITE_URL ?>/admin/passages/index.php" class="btn">Cancel</a>
    </div>
</form>

<style>
    .admin-form-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; }
    @media (max-width: 600px) { .admin-form-grid { grid-template-columns: 1fr; } }
</style>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>