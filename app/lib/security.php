<?php
declare(strict_types=1);

function csrf_token(): string
{
    if (!isset($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }

    return (string) $_SESSION['_csrf_token'];
}

function csrf_input(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}

function require_csrf_or_abort(): void
{
    $token = $_POST['_csrf_token'] ?? null;
    $known = $_SESSION['_csrf_token'] ?? null;

    if (!is_string($token) || !is_string($known) || !hash_equals($known, $token)) {
        http_response_code(419);
        echo 'Token CSRF invalido';
        exit;
    }
}
