<?php

function registration_post_value($field)
{
    if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
        return '';
    }

    return trim($_POST[$field]);
}

function validate_common_registration($name, $email, $password, &$errors)
{
    if (strlen($name) < 2 || strlen($name) > 100) {
        $errors[] = 'Name must be between 2 and 100 characters.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    } else {
        $domain = substr(strrchr($email, '@'), 1);
        if (substr_count($domain, '.') < 1 || strtolower(substr($domain, -4)) !== '.edu') {
            $errors[] = 'Use a valid .edu campus email address.';
        }
    }

    if (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ) {
        $errors[] = 'Password must be at least 8 characters and include an uppercase letter, a lowercase letter, and a number.';
    }
}

function validate_registration_choice($value, $allowed_values, $field_label, &$errors)
{
    if (!in_array($value, $allowed_values, true)) {
        $errors[] = 'Select a valid ' . $field_label . '.';
    }
}

function render_registration_result($status, $role, $errors = array())
{
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');

    $title = $status === 200 ? 'Validation complete' : 'Registration validation failed';
    $message = $status === 200
        ? 'The submitted details passed validation. No account has been created or stored.'
        : 'Please review the following and submit the form again.';
    $list_items = '';

    foreach ($errors as $error) {
        $list_items .= '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
    }

    $back_link = '../../' . rawurlencode($role) . '/view/register.html';
    echo '<!doctype html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>'
        . htmlspecialchars($title, ENT_QUOTES, 'UTF-8')
        . '</title></head><body><main><h1>'
        . htmlspecialchars($title, ENT_QUOTES, 'UTF-8')
        . '</h1><p>'
        . htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
        . '</p>';

    if ($list_items !== '') {
        echo '<ul>' . $list_items . '</ul>';
    }

    echo '<p><a href="' . htmlspecialchars($back_link, ENT_QUOTES, 'UTF-8') . '">Back to '
        . htmlspecialchars(ucfirst($role), ENT_QUOTES, 'UTF-8')
        . ' registration</a></p></main></body></html>';
}

function render_login_validation_result($status, $errors = array())
{
    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');

    $title = $status === 200 ? 'Login validation complete' : 'Login validation failed';
    $message = $status === 200
        ? 'The submitted fields passed validation. Account authentication is not configured.'
        : 'Please review the following and submit the login form again.';
    $list_items = '';

    foreach ($errors as $error) {
        $list_items .= '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
    }

    echo '<!doctype html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>'
        . htmlspecialchars($title, ENT_QUOTES, 'UTF-8')
        . '</title></head><body><main><h1>'
        . htmlspecialchars($title, ENT_QUOTES, 'UTF-8')
        . '</h1><p>'
        . htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
        . '</p>';

    if ($list_items !== '') {
        echo '<ul>' . $list_items . '</ul>';
    }

    echo '<p><a href="../view/login.html">Back to login</a></p></main></body></html>';
}

