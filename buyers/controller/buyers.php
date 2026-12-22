<?php

require_once __DIR__ . '/../../lib/registration_validation.php';
require_once __DIR__ . '/../model/BuyerModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_registration_result(405, 'buyer', array('Submit the buyer registration form to continue.'));
    exit;
}

$name = registration_post_value('full_name');
$email = registration_post_value('email');
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$studentId = registration_post_value('student_id');
$pickupLocation = registration_post_value('pickup_location');
$errors = array();
$fieldErrors = array();

validate_common_registration($name, $email, $password, $errors, $fieldErrors);
if (!preg_match('/^STU-\d{4}-\d{3}$/', $studentId)) {
    add_registration_error($errors, $fieldErrors, 'student_id', 'Enter a student ID in the format STU-2026-441.');
}
validate_registration_choice(
    $pickupLocation,
    array('Main Campus Center', 'North Residence Hall', 'Science & Engineering Library', 'Off-Campus Student Housing'),
    'campus pickup location',
    $errors,
    $fieldErrors,
    'pickup_location'
);

if (count($errors) > 0) {
    redirect_with_form_state(
        'buyer-register',
        $fieldErrors,
        array('full_name' => $name, 'email' => $email, 'student_id' => $studentId, 'pickup_location' => $pickupLocation),
        'buyers/view/register.php'
    );
}

try {
    $model = new BuyerModel();
    $result = $model->register($name, $email, $password, array(
        'student_id' => $studentId,
        'pickup_location' => $pickupLocation,
    ));
    if (!$result['ok']) {
        redirect_with_form_state(
            'buyer-register',
            array('email' => $result['error']),
            array('full_name' => $name, 'email' => $email, 'student_id' => $studentId, 'pickup_location' => $pickupLocation),
            'buyers/view/register.php'
        );
    }
} catch (PDOException $exception) {
    error_log('Buyer registration database error: ' . $exception->getCode());
    redirect_with_form_state(
        'buyer-register',
        array(),
        array('full_name' => $name, 'email' => $email, 'student_id' => $studentId, 'pickup_location' => $pickupLocation),
        'buyers/view/register.php',
        'Registration is temporarily unavailable. Please try again later.'
    );
}

render_registration_result(200, 'buyer');
