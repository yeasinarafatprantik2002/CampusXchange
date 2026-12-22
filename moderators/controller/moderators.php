<?php

require_once __DIR__ . '/../../lib/registration_validation.php';
require_once __DIR__ . '/../model/ModeratorModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_registration_result(405, 'moderator', array('Submit the moderator registration form to continue.'));
    exit;
}

$name = registration_post_value('full_name');
$email = registration_post_value('email');
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$oversightDivision = registration_post_value('oversight_division');
$authorizationCode = registration_post_value('authorization_code');
$errors = array();
$fieldErrors = array();

validate_common_registration($name, $email, $password, $errors, $fieldErrors);
validate_registration_choice(
    $oversightDivision,
    array('Electronics & Tech Hardware', 'Textbooks & Course Materials', 'Dorm Essentials & Commuting', 'General Campus Marketplace'),
    'oversight division',
    $errors,
    $fieldErrors,
    'oversight_division'
);

$expectedCode = getenv('CAMPUS_MODERATOR_AUTH_CODE');
if (!is_string($expectedCode) || $expectedCode === '') {
    add_registration_error($errors, $fieldErrors, 'authorization_code', 'Moderator registration is not configured.');
} elseif (!hash_equals($expectedCode, $authorizationCode)) {
    add_registration_error($errors, $fieldErrors, 'authorization_code', 'The moderator authorization code is invalid.');
}

if (count($errors) > 0) {
    redirect_with_form_state(
        'moderator-register',
        $fieldErrors,
        array('full_name' => $name, 'email' => $email, 'oversight_division' => $oversightDivision),
        'moderators/view/register.php'
    );
}

try {
    $model = new ModeratorModel();
    $result = $model->register($name, $email, $password, array(
        'oversight_division' => $oversightDivision,
    ));
    if (!$result['ok']) {
        redirect_with_form_state(
            'moderator-register',
            array('email' => $result['error']),
            array('full_name' => $name, 'email' => $email, 'oversight_division' => $oversightDivision),
            'moderators/view/register.php'
        );
    }
} catch (PDOException $exception) {
    error_log('Moderator registration database error: ' . $exception->getCode());
    redirect_with_form_state(
        'moderator-register',
        array(),
        array('full_name' => $name, 'email' => $email, 'oversight_division' => $oversightDivision),
        'moderators/view/register.php',
        'Registration is temporarily unavailable. Please try again later.'
    );
}

render_registration_result(200, 'moderator');
