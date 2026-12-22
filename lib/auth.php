<?php

require_once __DIR__ . '/db.php';

function app_base_url(): string
{
    $projectRoot = realpath(dirname(__DIR__));
    $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    if (!$projectRoot || !$documentRoot || strpos($projectRoot, $documentRoot . DIRECTORY_SEPARATOR) !== 0) {
        return '';
    }

    $relative = substr($projectRoot, strlen($documentRoot));
    return '/' . trim(str_replace(DIRECTORY_SEPARATOR, '/', $relative), '/');
}

function app_url(string $path): string
{
    return app_base_url() . '/' . ltrim($path, '/');
}

function require_role(string $role): array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user = get_authenticated_session_user();
    if (!$user) {
        header('Location: ' . app_url('home/view/login.php'));
        exit;
    }
    if ($user['role'] !== $role) {
        http_response_code(403);
        exit('You do not have permission to access this page.');
    }

    return $user;
}

function require_authenticated_user(): array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user = get_authenticated_session_user();
    if (!$user) {
        header('Location: ' . app_url('home/view/login.php'));
        exit;
    }

    return $user;
}

function get_authenticated_session_user(): ?array
{
    $user = $_SESSION['campusxchange_user'] ?? null;
    if (!is_array($user) || !isset($user['id'], $user['role'])) {
        return null;
    }

    $statement = Database::connect()->prepare(
        'SELECT id, name, email, role, status FROM users WHERE id = ? LIMIT 1'
    );
    $statement->execute(array($user['id']));
    $account = $statement->fetch();
    if (!$account || $account['status'] !== 'active' || $account['role'] !== $user['role']) {
        unset($_SESSION['campusxchange_user']);
        return null;
    }

    return $account;
}
