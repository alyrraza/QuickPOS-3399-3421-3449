<?php
declare(strict_types=1);

require_once __DIR__ . '/validation.php';

$contactErrors = [];
$contactOld    = ['name' => '', 'email' => '', 'message' => ''];

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $result = validate_contact($_POST);

    if ($result['valid']) {
        // Simulated success: no database and no real email. Post/Redirect/Get avoids resubmission on refresh.
        header('Location: thank-you.php?name=' . rawurlencode($result['data']['name']));
        exit;
    }

    $contactErrors = $result['errors'];
    $contactOld    = $result['data'];
}
