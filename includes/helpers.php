<?php
declare(strict_types=1);

/**
 * Small text helpers that work with or without the optional mbstring extension.
 * (QP-21: the contact form must not crash on PHP builds that lack mbstring.)
 */

function text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

function text_truncate(string $value, int $max): string
{
    return function_exists('mb_substr') ? mb_substr($value, 0, $max, 'UTF-8') : substr($value, 0, $max);
}
