<?php
declare(strict_types=1);

/**
 * Plain-PHP test runner for the contact form validation.
 * Run:  php tests/run.php
 * Exit code is 0 when every test passes and 1 otherwise (so CI fails on an assertion failure).
 */

require __DIR__ . '/../includes/validation.php';

$total = 0;
$failed = 0;

function test(string $name, callable $fn): void
{
    global $total, $failed;
    $total++;
    try {
        $fn();
        echo "  PASS  {$name}\n";
    } catch (Throwable $e) {
        $failed++;
        echo "  FAIL  {$name}\n        " . $e->getMessage() . "\n";
    }
}

function assert_true(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

$valid = ['name' => 'Ayesha Khan', 'email' => 'ayesha@example.com', 'message' => 'I would like a demo of QuickPOS.'];

echo "QuickPOS contact form validation tests\n";

test('empty name is rejected', function () use ($valid) {
    $r = validate_contact(['name' => '   '] + $valid);
    assert_true($r['valid'] === false, 'form with empty name must be invalid');
    assert_true(isset($r['errors']['name']), 'expected an error for the name field');
});

test('invalid email is rejected', function () use ($valid) {
    foreach (['not-an-email', 'missing@tld', '@no-user.com', 'two@@example.com'] as $bad) {
        $r = validate_contact(['email' => $bad] + $valid);
        assert_true($r['valid'] === false, "email '{$bad}' must be invalid");
        assert_true(isset($r['errors']['email']), "expected an email error for '{$bad}'");
    }
});

test('empty email is rejected', function () use ($valid) {
    $r = validate_contact(['email' => ''] + $valid);
    assert_true(isset($r['errors']['email']), 'expected an error for the empty email');
});

test('empty message is rejected', function () use ($valid) {
    $r = validate_contact(['message' => "\n  \t"] + $valid);
    assert_true($r['valid'] === false, 'form with empty message must be invalid');
    assert_true(isset($r['errors']['message']), 'expected an error for the message field');
});

test('valid input is accepted', function () use ($valid) {
    $r = validate_contact($valid);
    assert_true($r['valid'] === true, 'valid input must be accepted');
    assert_true($r['errors'] === [], 'valid input must have no errors');
    assert_true($r['data']['name'] === 'Ayesha Khan', 'name must be returned');
});

test('input is trimmed before validation', function () {
    $r = validate_contact(['name' => '  Sara  ', 'email' => ' sara@example.com ', 'message' => '  Hi  ']);
    assert_true($r['valid'] === true, 'padded but valid input must be accepted');
    assert_true($r['data']['name'] === 'Sara' && $r['data']['email'] === 'sara@example.com', 'values must be trimmed');
});

test('over-long fields are rejected', function () use ($valid) {
    $r = validate_contact(['name' => str_repeat('a', 101)] + $valid);
    assert_true(isset($r['errors']['name']), 'a name longer than 100 characters must be rejected');

    $r = validate_contact(['message' => str_repeat('x', 2001)] + $valid);
    assert_true(isset($r['errors']['message']), 'a message longer than 2000 characters must be rejected');
});

test('missing fields are treated as empty', function () {
    $r = validate_contact([]);
    assert_true($r['valid'] === false, 'empty submission must be invalid');
    assert_true(count($r['errors']) === 3, 'expected one error per required field');
});

echo "\n{$total} tests, " . ($total - $failed) . " passed, {$failed} failed\n";
exit($failed === 0 ? 0 : 1);
