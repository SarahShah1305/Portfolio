<?php
function e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    return $_SESSION["csrf"] ??= bin2hex(random_bytes(32));
}
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' .
        e(csrf_token()) .
        '">';
}
function csrf_check(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!hash_equals($_SESSION["csrf"] ?? "", $_POST["csrf_token"] ?? "")) {
        http_response_code(419);
        exit("Session expired. Please refresh and try again.");
    }
}
function rate_ok(): bool
{
    $now = time();
    $key = hash("sha256", $_SERVER["REMOTE_ADDR"] ?? "local");
    $file = sys_get_temp_dir() . "/portfolio-rate-" . $key;
    $last = is_file($file) ? (int) file_get_contents($file) : 0;
    if ($now - $last < 30) {
        return false;
    }
    file_put_contents($file, (string) $now, LOCK_EX);
    return true;
}
