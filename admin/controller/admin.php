<?php

require_once __DIR__ . '/../../lib/registration_validation.php';
require_once __DIR__ . '/../model/AdminModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_registration_result(405, 'admin', array('Submit the administrator registration form to continue.'));
    exit;
}

$name = registration_post_value('full_name');
$email = registration_post_value('email');
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$registration_key = registration_post_value('registration_key');
$errors = array();
$fieldErrors = array();

validate_common_registration($name, $email, $password, $errors, $fieldErrors);

$expected_key = "admin_registration_key";
if (!is_string($expected_key) || $expected_key === '') {
    add_registration_error($errors, $fieldErrors, 'registration_key', 'Administrator registration is not configured.');
} elseif (!hash_equals($expected_key, $registration_key)) {
    add_registration_error($errors, $fieldErrors, 'registration_key', 'The administrator registration key is invalid.');
}

if (count($errors) > 0) {
    redirect_with_form_state(
        'admin-register',
        $fieldErrors,
        array('full_name' => $name, 'email' => $email),
        'admin/view/register.php'
    );
}

try {
    $model = new AdminModel();
    $result = $model->register($name, $email, $password, array());

    if (!$result['ok']) {
        redirect_with_form_state(
            'admin-register',
            array('email' => $result['error']),
            array('full_name' => $name, 'email' => $email),
            'admin/view/register.php'
        );
    }
} catch (PDOException $exception) {
    error_log('Admin registration database error: ' . $exception->getCode());
    redirect_with_form_state(
        'admin-register',
        array(),
        array('full_name' => $name, 'email' => $email),
        'admin/view/register.php',
        'Registration is temporarily unavailable. Please try again later.'
    );
}

render_registration_result(200, 'admin');

