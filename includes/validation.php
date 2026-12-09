<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';

/**
 * Validate the contact form input.
 *
 * Pure function (no globals, no output) so it can be unit-tested without a browser.
 *
 * @param array<string, mixed> $input Raw form data, typically $_POST.
 * @return array{valid: bool, errors: array<string, string>, data: array{name: string, email: string, message: string}}
 */
function validate_contact(array $input): array
{
    $data = [
        'name'    => trim((string) ($input['name'] ?? '')),
        'email'   => trim((string) ($input['email'] ?? '')),
        'message' => trim((string) ($input['message'] ?? '')),
    ];

    $errors = [];

    if ($data['name'] === '') {
        $errors['name'] = 'Please enter your name.';
    } elseif (text_length($data['name']) > 100) {
        $errors['name'] = 'Name must be 100 characters or fewer.';
    }

    if ($data['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (text_length($data['email']) > 254 || filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address (for example name@example.com).';
    }

    if ($data['message'] === '') {
        $errors['message'] = 'Please enter a message.';
    } elseif (text_length($data['message']) > 2000) {
        $errors['message'] = 'Message must be 2000 characters or fewer.';
    }

    return [
        'valid'  => $errors === [],
        'errors' => $errors,
        'data'   => $data,
    ];
}
