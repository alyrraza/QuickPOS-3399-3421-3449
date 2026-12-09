<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/helpers.php';

$name = trim((string) ($_GET['name'] ?? ''));
$name = text_truncate($name, 100);
$safeName = $name !== '' ? htmlspecialchars($name, ENT_QUOTES, 'UTF-8') : 'there';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thank you - QuickPOS</title>
    <link rel="stylesheet" href="assets/css/base.css">
    <link rel="stylesheet" href="assets/css/contact.css">
</head>
<body>
<main class="thanks">
    <div class="container">
        <div class="thanks-card">
            <div class="thanks-check" aria-hidden="true">&#10003;</div>
            <h1>Thank you, <?= $safeName ?>!</h1>
            <p>Your message has been received (this is a simulated submission). The QuickPOS team will get back to you shortly.</p>
            <a href="index.php" class="btn btn-primary">Back to home</a>
        </div>
    </div>
</main>
</body>
</html>
