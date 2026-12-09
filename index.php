<?php
declare(strict_types=1);

// Optional request handlers (e.g. contact form) run before any output.
$handler = __DIR__ . '/includes/contact_handler.php';
if (is_file($handler)) {
    require $handler;
}

$sections = ['hero', 'features', 'pricing', 'contact', 'footer'];
$styles   = ['base', 'hero', 'features', 'pricing', 'contact', 'footer'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>QuickPOS - Fast, simple point of sale for growing shops</title>
    <meta name="description" content="QuickPOS is a modern point of sale system with inventory, analytics and customer tools.">
    <?php foreach ($styles as $style): ?>
        <?php if (is_file(__DIR__ . "/assets/css/{$style}.css")): ?>
            <link rel="stylesheet" href="assets/css/<?= $style ?>.css">
        <?php endif; ?>
    <?php endforeach; ?>
</head>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>
<main>
<?php
foreach ($sections as $section) {
    $file = __DIR__ . "/includes/{$section}.php";
    if (is_file($file)) {
        include $file;
    }
}
?>
</main>
<script src="assets/js/main.js" defer></script>
</body>
</html>
