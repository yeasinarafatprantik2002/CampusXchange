<?php

require_once __DIR__ . '/../../common/registration_validation.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_login_validation_result(405, array('Submit the login form to continue.'));
    exit;
}

$email = registration_post_value('email');
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$role = registration_post_value('role');
$errors = array();

if ($email === '') {
    $errors[] = 'Email is required.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
} else {
    $domain = substr(strrchr($email, '@'), 1);
    if (substr_count($domain, '.') < 1 || strtolower(substr($domain, -4)) !== '.edu') {
        $errors[] = 'Use a valid campus email ending in .edu.';
    }
}

if ($password === '') {
    $errors[] = 'Password is required.';
} elseif (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters.';
} elseif (strlen($password) > 128) {
    $errors[] = 'Password cannot be more than 128 characters.';
}

validate_registration_choice($role, array('buyer', 'seller', 'moderator', 'admin'), 'user category', $errors);

render_login_validation_result(count($errors) === 0 ? 200 : 422, $errors);
