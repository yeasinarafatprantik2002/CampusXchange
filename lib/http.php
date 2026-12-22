<?php

require_once __DIR__ . '/auth.php';

function render_action_result(int $status, string $message, string $returnPath): void
{
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');
    $safeMessage = htmlspecialchars($message, ENT_QUOTES, 'UTF-8');
    $returnUrl = htmlspecialchars(app_url($returnPath), ENT_QUOTES, 'UTF-8');
    $themeUrl = htmlspecialchars(app_url('home/style/theme.css'), ENT_QUOTES, 'UTF-8');
    echo '<!doctype html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>CampusXchange</title><link rel="stylesheet" href="' . $themeUrl . '"></head><body class="action-result"><main><p>'
        . $safeMessage
        . '</p><p><a href="' . $returnUrl . '">Return to the previous page</a></p></main></body></html>';
}

function post_string(string $key): string
{
    return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';
}

function escape_html($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}
