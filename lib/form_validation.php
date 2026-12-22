<?php

require_once __DIR__ . '/http.php';

function set_form_state(string $formId, array $errors = array(), array $values = array(), string $formError = ''): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION['campusxchange_form_state'][$formId] = array(
        'errors' => $errors,
        'values' => $values,
        'form_error' => $formError,
    );
}

function consume_form_state(string $formId): array
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $state = $_SESSION['campusxchange_form_state'][$formId] ?? array();
    unset($_SESSION['campusxchange_form_state'][$formId]);
    return array(
        'errors' => is_array($state['errors'] ?? null) ? $state['errors'] : array(),
        'values' => is_array($state['values'] ?? null) ? $state['values'] : array(),
        'form_error' => is_string($state['form_error'] ?? null) ? $state['form_error'] : '',
    );
}

function form_error_text(array $errors, string $field): string
{
    return isset($errors[$field]) && is_string($errors[$field])
        ? escape_html($errors[$field])
        : '';
}

function redirect_with_form_state(
    string $formId,
    array $errors,
    array $values,
    string $path,
    string $formError = ''
): void {
    set_form_state($formId, $errors, $values, $formError);
    header('Location: ' . app_url($path));
    exit;
}
