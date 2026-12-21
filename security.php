<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

function csrfToken(): string
{
    if (empty($_SESSION['csrfToken'])) {
        $_SESSION['csrfToken'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrfToken'];
}

function isValidToken(string $token): bool
{
    if ($token === '' || empty($_SESSION['csrfToken'])) {
        return false;
    }
    return hash_equals($_SESSION['csrfToken'], $token);
}

function newCaptcha(): string
{
    $first = random_int(1, 9);
    $second = random_int(1, 9);
    $_SESSION['captchaAnswer'] = $first + $second;
    return "$first + $second";
}

function isCorrectCaptcha(string $answer): bool
{
    $correct = $_SESSION['captchaAnswer'] ?? null;
    unset($_SESSION['captchaAnswer']);
    return $correct !== null && $answer === (string) $correct;
}
