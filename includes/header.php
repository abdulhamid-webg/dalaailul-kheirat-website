<?php
/**
 * Master <head> + opening body tag.
 * Every page must do:  require_once __DIR__ . '/../config.php';
 *                      $page_title = '...';
 *                      require_once __DIR__ . '/../includes/header.php';
 */
if (!defined('SITE_NAME')) {
    require_once dirname(__DIR__) . '/config.php';
}

$page_title = $page_title ?? SITE_NAME;
$body_class = $body_class ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#f9f6ef">
    <meta name="description" content="<?= htmlspecialchars(SITE_TAGLINE) ?>">

    <title><?= htmlspecialchars($page_title) ?> · <?= htmlspecialchars(SITE_NAME) ?></title>

    <!-- Google Fonts (Amiri for Arabic + Inter for UI) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Critical design tokens (inlined for instant paint) -->
    <style>
        :root {
            --c-bg:#f9f6ef; --c-surface:#fffcf7; --c-surface-2:#f3efe7;
            --c-border:#e3d9cc; --c-border-hi:#b7a58b;
            --c-text:#2e2b26; --c-text-soft:#4a3f2e; --c-text-mute:#7d6e5a;
            --c-text-faint:#9b8b77; --c-accent:#b7a58b;
            --radius-sm:12px; --radius-md:18px; --radius-lg:24px; --radius-xl:32px;
            --shadow-sm:0 2px 6px rgba(0,0,0,.03);
            --shadow-md:0 6px 18px -6px rgba(0,0,0,.08);
            --shadow-lg:0 20px 40px -12px rgba(0,0,0,.10);
            --font-ui:'Inter',system-ui,-apple-system,sans-serif;
            --font-ar:'Amiri','Traditional Arabic',serif;
            --container:1100px; --pad:clamp(1rem,3vw,2rem);
        }
        body{margin:0;background:var(--c-bg);color:var(--c-text);font-family:var(--font-ui);font-size:16px;line-height:1.7;min-height:100vh;display:flex;flex-direction:column}
        body,main,.container{overflow-x:hidden}
        .container{width:100%;max-width:var(--container);margin-inline:auto;padding-inline:var(--pad)}
        .ar{font-family:var(--font-ar);direction:rtl;unicode-bidi:plaintext}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;padding:.65rem 1.25rem;border-radius:999px;border:1px solid var(--c-border);background:var(--c-surface);color:var(--c-text-soft);font-weight:500;font-size:.95rem;text-decoration:none;cursor:pointer;min-height:44px;transition:background .2s,border-color .2s}
        .btn:hover{background:var(--c-surface-2);border-color:var(--c-border-hi)}
        .btn-primary{background:var(--c-text-soft);border-color:var(--c-text-soft);color:#fdfaf5}
        .btn-primary:hover{background:#5a4d3a;border-color:#5a4d3a}
        .btn-lg{padding:.9rem 1.75rem;font-size:1rem}
        .alert{padding:.85rem 1.1rem;border-radius:var(--radius-sm);border:1px solid;margin-bottom:1rem;font-size:.95rem}
        .alert-error{background:#fbeae7;border-color:#e6b9ae;color:#8a2c1a}
        .alert-success{background:#eaf3ec;border-color:#b9d3bd;color:#2f5233}
        .alert-info{background:var(--c-surface-2);border-color:var(--c-border);color:var(--c-text-soft)}
        .field{display:flex;flex-direction:column;gap:.4rem;margin-bottom:1rem}
        .field label{font-size:.85rem;font-weight:500;color:var(--c-text-mute);text-transform:uppercase;letter-spacing:.5px}
        .field input,.field textarea,.field select{width:100%;padding:.75rem 1rem;border-radius:var(--radius-sm);border:1px solid var(--c-border);background:#fff;font-size:1rem;min-height:44px}
        .field input:focus,.field textarea:focus,.field select:focus{outline:none;border-color:var(--c-border-hi);box-shadow:0 0 0 3px rgba(183,165,139,.15)}
    </style>

    <!-- Page-specific styles -->
    <?php if (!empty($page_css)): foreach ((array)$page_css as $css): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($css) ?>">
    <?php endforeach; endif; ?>
</head>
<body class="<?= htmlspecialchars($body_class) ?>">
<main id="main-content">
<?php
if (!defined('SITE_NAME')) {
    require_once dirname(__DIR__) . '/config.php';
}

$page_title = $page_title ?? SITE_NAME;
$body_class = $body_class ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#f9f6ef">
    <meta name="description" content="<?= htmlspecialchars(SITE_TAGLINE) ?>">
    <title><?= htmlspecialchars($page_title) ?> · <?= htmlspecialchars(SITE_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --c-bg:#f9f6ef; --c-surface:#fffcf7; --c-surface-2:#f3efe7;
            --c-border:#e3d9cc; --c-border-hi:#b7a58b;
            --c-text:#2e2b26; --c-text-soft:#4a3f2e; --c-text-mute:#7d6e5a;
            --c-text-faint:#9b8b77; --c-accent:#b7a58b;
            --radius-sm:12px; --radius-md:18px; --radius-lg:24px; --radius-xl:32px;
            --shadow-sm:0 2px 6px rgba(0,0,0,.03);
            --shadow-md:0 6px 18px -6px rgba(0,0,0,.08);
            --shadow-lg:0 20px 40px -12px rgba(0,0,0,.10);
            --font-ui:'Inter',system-ui,-apple-system,sans-serif;
            --font-ar:'Amiri','Traditional Arabic',serif;
            --container:1100px; --pad:clamp(1rem,3vw,2rem);
        }
        body{margin:0;background:var(--c-bg);color:var(--c-text);font-family:var(--font-ui);font-size:16px;line-height:1.7;min-height:100vh;display:flex;flex-direction:column}
        body,main,.container{overflow-x:hidden}
        .container{width:100%;max-width:var(--container);margin-inline:auto;padding-inline:var(--pad)}
        .ar{font-family:var(--font-ar);direction:rtl;unicode-bidi:plaintext}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;padding:.65rem 1.25rem;border-radius:999px;border:1px solid var(--c-border);background:var(--c-surface);color:var(--c-text-soft);font-weight:500;font-size:.95rem;text-decoration:none;cursor:pointer;min-height:44px;transition:background .2s,border-color .2s}
        .btn:hover{background:var(--c-surface-2);border-color:var(--c-border-hi)}
        .btn-primary{background:var(--c-text-soft);border-color:var(--c-text-soft);color:#fdfaf5}
        .btn-primary:hover{background:#5a4d3a;border-color:#5a4d3a}
        .btn-lg{padding:.9rem 1.75rem;font-size:1rem}
        .alert{padding:.85rem 1.1rem;border-radius:var(--radius-sm);border:1px solid;margin-bottom:1rem;font-size:.95rem}
        .alert-error{background:#fbeae7;border-color:#e6b9ae;color:#8a2c1a}
        .alert-success{background:#eaf3ec;border-color:#b9d3bd;color:#2f5233}
        .alert-info{background:var(--c-surface-2);border-color:var(--c-border);color:var(--c-text-soft)}
        .field{display:flex;flex-direction:column;gap:.4rem;margin-bottom:1rem}
        .field label{font-size:.85rem;font-weight:500;color:var(--c-text-mute);text-transform:uppercase;letter-spacing:.5px}
        .field input,.field textarea,.field select{width:100%;padding:.75rem 1rem;border-radius:var(--radius-sm);border:1px solid var(--c-border);background:#fff;font-size:1rem;min-height:44px}
        .field input:focus,.field textarea:focus,.field select:focus{outline:none;border-color:var(--c-border-hi);box-shadow:0 0 0 3px rgba(183,165,139,.15)}
    </style>

    <?php if (!empty($page_css)): foreach ((array)$page_css as $css): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($css) ?>">
    <?php endforeach; endif; ?>
</head>
<body class="<?= htmlspecialchars($body_class) ?>">
<?php require_once __DIR__ . '/navbar.php'; ?>
<main id="main-content">