<?php

require_once __DIR__ . '/form_validation.php';

function registration_post_value(string $field): string
{
    if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
        return '';
    }

    return trim($_POST[$field]);
}

function add_registration_error(array &$errors, array &$fieldErrors, string $field, string $message): void
{
    $errors[] = $message;
    $fieldErrors[$field] = $fieldErrors[$field] ?? $message;
}

function validate_common_registration(
    string $name,
    string $email,
    string $password,
    array &$errors,
    array &$fieldErrors
): void
{
    if (strlen($name) < 2 || strlen($name) > 100) {
        add_registration_error($errors, $fieldErrors, 'full_name', 'Name must be between 2 and 100 characters.');
    }

    if (strlen($email) > 255) {
        add_registration_error($errors, $fieldErrors, 'email', 'Email cannot be more than 255 characters.');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        add_registration_error($errors, $fieldErrors, 'email', 'Enter a valid email address.');
    } else {
        $domain = substr(strrchr($email, '@'), 1);
        if (substr_count($domain, '.') < 1 || strtolower(substr($domain, -4)) !== '.edu') {
            add_registration_error($errors, $fieldErrors, 'email', 'Use a valid .edu campus email address.');
        }
    }

    if (strlen($password) > 128) {
        add_registration_error($errors, $fieldErrors, 'password', 'Password cannot be more than 128 characters.');
    } elseif (
        strlen($password) < 8 ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[0-9]/', $password)
    ) {
        add_registration_error(
            $errors,
            $fieldErrors,
            'password',
            'Password must be at least 8 characters and include an uppercase letter, a lowercase letter, and a number.'
        );
    }
}

function validate_registration_choice(
    string $value,
    array $allowed_values,
    string $field_label,
    array &$errors,
    array &$fieldErrors,
    string $field
): void {
    if (!in_array($value, $allowed_values, true)) {
        add_registration_error($errors, $fieldErrors, $field, 'Select a valid ' . $field_label . '.');
    }
}

function render_registration_result($status, $role, $errors = array())
{
    if ($status === 200) {
        header('Location: ' . app_url('home/view/login.php?registered=1'), true, 303);
        exit;
    }

    http_response_code($status);
    header('Content-Type: text/html; charset=UTF-8');

    $title = $status === 200 ? 'Validation complete' : 'Registration validation failed';
    $message = $status === 200
        ? 'Your account was created successfully.'
        : 'Please review the following and submit the form again.';
    $list_items = '';

    foreach ($errors as $error) {
        $list_items .= '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
    }

    $registration_paths = array(
        'buyer' => 'buyers/view/register.php',
        'seller' => 'sellers/view/register.php',
        'moderator' => 'moderators/view/register.php',
        'admin' => 'admin/view/register.php',
    );
    $back_link = app_url($registration_paths[$role] ?? 'home/view/register.php');
    $theme_url = htmlspecialchars(app_url('home/style/theme.css'), ENT_QUOTES, 'UTF-8');
    echo '<!doctype html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>'
        . htmlspecialchars($title, ENT_QUOTES, 'UTF-8')
        . '</title><link rel="stylesheet" href="' . $theme_url . '"></head><body class="registration-result"><main><h1>'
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
        ? 'Login successful.'
        : 'Please review the following and submit the login form again.';
    $list_items = '';
    $theme_url = htmlspecialchars(app_url('home/style/theme.css'), ENT_QUOTES, 'UTF-8');

    foreach ($errors as $error) {
        $list_items .= '<li>' . htmlspecialchars($error, ENT_QUOTES, 'UTF-8') . '</li>';
    }

    echo '<!doctype html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>'
        . htmlspecialchars($title, ENT_QUOTES, 'UTF-8')
        . '</title><link rel="stylesheet" href="' . $theme_url . '"></head><body class="registration-result"><main><h1>'
        . htmlspecialchars($title, ENT_QUOTES, 'UTF-8')
        . '</h1><p>'
        . htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
        . '</p>';

    if ($list_items !== '') {
        echo '<ul>' . $list_items . '</ul>';
    }

    echo '<p><a href="../view/login.php">Back to login</a></p></main></body></html>';
}

