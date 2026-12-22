<?php

require_once __DIR__ . '/../../lib/registration_validation.php';
require_once __DIR__ . '/../../buyers/model/BuyerModel.php';
require_once __DIR__ . '/../../sellers/model/SellerModel.php';
require_once __DIR__ . '/../../moderators/model/ModeratorModel.php';
require_once __DIR__ . '/../../admin/model/AdminModel.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_login_validation_result(405, array('Submit the login form to continue.'));
    exit;
}

$email = registration_post_value('email');
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$role = registration_post_value('role');
$errors = array();
$fieldErrors = array();

if ($email === '') {
    add_registration_error($errors, $fieldErrors, 'email', 'Email is required.');
} elseif (strlen($email) > 255) {
    add_registration_error($errors, $fieldErrors, 'email', 'Email cannot be more than 255 characters.');
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    add_registration_error($errors, $fieldErrors, 'email', 'Enter a valid email address.');
} else {
    $domain = substr(strrchr($email, '@'), 1);
    if (substr_count($domain, '.') < 1 || strtolower(substr($domain, -4)) !== '.edu') {
        add_registration_error($errors, $fieldErrors, 'email', 'Use a valid campus email ending in .edu.');
    }
}

if ($password === '') {
    add_registration_error($errors, $fieldErrors, 'password', 'Password is required.');
} elseif (strlen($password) < 8) {
    add_registration_error($errors, $fieldErrors, 'password', 'Password must be at least 8 characters.');
} elseif (strlen($password) > 128) {
    add_registration_error($errors, $fieldErrors, 'password', 'Password cannot be more than 128 characters.');
}

validate_registration_choice(
    $role,
    array('buyer', 'seller', 'moderator', 'admin'),
    'user category',
    $errors,
    $fieldErrors,
    'role'
);

if (count($errors) > 0) {
    redirect_with_form_state(
        'login',
        $fieldErrors,
        array('email' => $email, 'role' => $role),
        'home/view/login.php'
    );
}

try {
    $modelClasses = array(
        'buyer' => BuyerModel::class,
        'seller' => SellerModel::class,
        'moderator' => ModeratorModel::class,
        'admin' => AdminModel::class,
    );
    $modelClass = $modelClasses[$role];
    $model = new $modelClass();
    $account = $model->authenticate($email, $password);
} catch (PDOException $exception) {
    error_log('Login database error: ' . $exception->getCode());
    redirect_with_form_state(
        'login',
        array(),
        array('email' => $email, 'role' => $role),
        'home/view/login.php',
        'Login is temporarily unavailable. Please try again later.'
    );
}

if (isset($account['blocked'])) {
    redirect_with_form_state(
        'login',
        array(),
        array('email' => $email, 'role' => $role),
        'home/view/login.php',
        'This account is ' . $account['status'] . ' and cannot log in.'
    );
}

if (!$account) {
    redirect_with_form_state(
        'login',
        array('password' => 'Email, password, or role is incorrect.'),
        array('email' => $email, 'role' => $role),
        'home/view/login.php'
    );
}

session_regenerate_id(true);
$_SESSION['campusxchange_user'] = $account;

$redirects = array(
    'buyer' => '../../buyers/view/search.php',
    'seller' => '../../sellers/view/manage-listings.php',
    'moderator' => '../../moderators/view/reported-listings.php',
    'admin' => '../../admin/view/dashboard.php',
);

header('Location: ' . $redirects[$role]);
exit;
