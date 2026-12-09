<?php
declare(strict_types=1);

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
    }

    if ($data['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (filter_var($data['email'], FILTER_VALIDATE_EMAIL) === false) {
        $errors['email'] = 'Please enter a valid email address (for example name@example.com).';
    }

    if ($data['message'] === '') {
        $errors['message'] = 'Please enter a message.';
    }

    return [
        'valid'  => $errors === [],
        'errors' => $errors,
        'data'   => $data,
    ];
}
