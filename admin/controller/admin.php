<?php

require_once __DIR__ . '/../../common/registration_validation.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_registration_result(405, 'admin', array('Submit the administrator registration form to continue.'));
    exit;
}

$name = registration_post_value('full_name');
$email = registration_post_value('email');
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$registration_key = registration_post_value('registration_key');
$errors = array();

validate_common_registration($name, $email, $password, $errors);

$expected_key = getenv('CAMPUS_ADMIN_REGISTRATION_KEY');
if ($expected_key === false || $expected_key === '') {
    render_registration_result(503, 'admin', array('Administrator registration is not configured. Set CAMPUS_ADMIN_REGISTRATION_KEY on the PHP server.'));
    exit;
}

if (!hash_equals($expected_key, $registration_key)) {
    $errors[] = 'The administrator registration key is invalid.';
}

render_registration_result(count($errors) === 0 ? 200 : 422, 'admin', $errors);

