<?php
if (!defined('SITE_NAME')) {
    require_once dirname(__DIR__) . '/config.php';
    require_once dirname(__DIR__) . '/includes/functions.php';
}

$errors = [];
$old = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST[CSRF_TOKEN_NAME] ?? null)) {
        $errors[] = 'Session expired. Please try again.';
    } else {
        $old['name']    = trim($_POST['name'] ?? '');
        $old['email']   = trim($_POST['email'] ?? '');
        $old['subject'] = trim($_POST['subject'] ?? '');
        $old['message'] = trim($_POST['message'] ?? '');

        if ($old['name'] === '' || mb_strlen($old['name']) < 2) {
            $errors[] = 'Please enter your name.';
        }
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email.';
        }
        if ($old['message'] === '' || mb_strlen($old['message']) < 10) {
            $errors[] = 'Please write a message (at least 10 characters).';
        }

        if (!$errors) {
            $stmt = db()->prepare('INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
            $stmt->execute([$old['name'], $old['email'], $old['subject'], $old['message']]);

            flash('success', 'Thank you! Your message has been received.');
            redirect(SITE_URL . '/contact');
        }
    }
}

$page_title = 'Contact';
$page_css = [SITE_URL . '/assets/css/style.css', SITE_URL . '/assets/css/responsive.css'];
require_once dirname(__DIR__) . '/includes/header.php';
?>

<style>
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 2rem;
        align-items: start;
    }
    @media (min-width: 900px) {
        .contact-grid { grid-template-columns: 1fr 1.5fr; }
    }

    .contact-info-col {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .contact-info-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-md);
        padding: 1.35rem 1.5rem;
        display: flex;
        gap: 1rem;
        align-items: flex-start;
    }
    .contact-info-icon {
        flex-shrink: 0;
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: var(--c-surface-2);
        border: 1px solid var(--c-border);
        display: grid;
        place-items: center;
        font-size: 1.15rem;
    }
    .contact-info-body { flex: 1; min-width: 0; }
    .contact-info-label {
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--c-text-faint);
        font-weight: 600;
        margin: 0 0 .35rem;
    }
    .contact-info-value {
        font-size: 1rem;
        color: var(--c-text-soft);
        font-weight: 500;
        margin: 0 0 .25rem;
        word-break: break-word;
    }
    .contact-info-desc {
        font-size: .85rem;
        color: var(--c-text-mute);
        line-height: 1.55;
        margin: 0;
    }

    .contact-form-card {
        background: var(--c-surface);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-lg);
        padding: clamp(1.5rem, 3vw, 2rem);
    }
    .contact-form-heading {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--c-text-soft);
        margin: 0 0 .35rem;
    }
    .contact-form-sub {
        font-size: .88rem;
        color: var(--c-text-mute);
        margin: 0 0 1.5rem;
    }

    .field-row {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    @media (min-width: 600px) {
        .field-row { grid-template-columns: 1fr 1fr; }
    }

    .response-note {
        display: flex;
        align-items: center;
        gap: .5rem;
        font-size: .85rem;
        color: var(--c-text-mute);
        background: var(--c-surface-2);
        border: 1px solid var(--c-border);
        border-radius: var(--radius-sm);
        padding: .75rem 1rem;
        margin-top: 1rem;
    }
</style>

<div class="home-wrap">

    <div class="hero-card reveal" style="text-align: left;">
        <div class="arabic-title" style="text-align: center;">تواصل معنا</div>
        <p class="subhead">Get in touch</p>
        <p style="color: var(--c-text-soft); line-height: 1.8; margin: 0;">
            Questions, corrections, a word of encouragement, or a request — we would love to hear from you.
        </p>
    </div>

    <?= render_flash('success', 'success') ?>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $e): ?>
                <div><?= htmlspecialchars($e) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="contact-grid reveal">
        <div class="contact-info-col">
            <div class="contact-info-card">
                <div class="contact-info-icon">✉</div>
                <div class="contact-info-body">
                    <div class="contact-info-label">Email</div>
                    <p class="contact-info-value">contact@dalail.local</p>
                    <p class="contact-info-desc">Use the form for the fastest response. Email is checked weekly.</p>
                </div>
            </div>

            <div class="contact-info-card">
                <div class="contact-info-icon">💬</div>
                <div class="contact-info-body">
                    <div class="contact-info-label">Response Time</div>
                    <p class="contact-info-value">Within 48 hours</p>
                    <p class="contact-info-desc">All messages are read personally by the site maintainer.</p>
                </div>
            </div>

            <div class="contact-info-card">
                <div class="contact-info-icon">🤲</div>
                <div class="contact-info-body">
                    <div class="contact-info-label">Dua Requests</div>
                    <p class="contact-info-value">Always welcome</p>
                    <p class="contact-info-desc">If you have a dua request, please mention it. It will be remembered.</p>
                </div>
            </div>

            <div class="contact-info-card">
                <div class="contact-info-icon">📚</div>
                <div class="contact-info-body">
                    <div class="contact-info-label">Corrections</div>
                    <p class="contact-info-value">Content Corrections</p>
                    <p class="contact-info-desc">If you spot any error in the Arabic or translation, we would be grateful.</p>
                </div>
            </div>
        </div>

        <div class="contact-form-card">
            <h2 class="contact-form-heading">Send a Message</h2>
            <p class="contact-form-sub">All fields except subject are required.</p>

            <form method="post" novalidate>
                <?= csrf_field() ?>

                <div class="field-row">
                    <div class="field">
                        <label for="name">Your Name</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($old['name']) ?>" required autocomplete="name">
                    </div>
                    <div class="field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($old['email']) ?>" required autocomplete="email">
                    </div>
                </div>

                <div class="field">
                    <label for="subject">Subject <span style="text-transform:none; letter-spacing:0; color: var(--c-text-faint);">(optional)</span></label>
                    <input type="text" id="subject" name="subject" value="<?= htmlspecialchars($old['subject']) ?>" autocomplete="off">
                </div>

                <div class="field">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="6" required placeholder="How can we help?" style="width:100%; padding:1rem; font-family:inherit; font-size:1rem; line-height:1.6; min-height:150px; border-radius:var(--radius-sm); border:1px solid var(--c-border); background:#fff;"><?= htmlspecialchars($old['message']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%;">Send Message</button>

                <div class="response-note">
                    <span>🕐</span>
                    <span>We respond within 48 hours, in shā' Allāh. Please be patient.</span>
                </div>
            </form>
        </div>
    </div>

</div>

<?php require_once dirname(__DIR__) . '/includes/footer.php'; ?>