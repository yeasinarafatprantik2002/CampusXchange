<?php

require_once __DIR__ . '/../../lib/registration_validation.php';
require_once __DIR__ . '/../model/SellerModel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_registration_result(405, 'seller', array('Submit the seller registration form to continue.'));
    exit;
}

$name = registration_post_value('full_name');
$email = registration_post_value('email');
$password = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';
$pickupLocation = registration_post_value('pickup_location');
$itemCategory = registration_post_value('item_category');
$errors = array();
$fieldErrors = array();

validate_common_registration($name, $email, $password, $errors, $fieldErrors);
if (strlen($pickupLocation) < 3 || strlen($pickupLocation) > 100) {
    add_registration_error(
        $errors,
        $fieldErrors,
        'pickup_location',
        'Enter a campus pickup location between 3 and 100 characters.'
    );
}
validate_registration_choice(
    $itemCategory,
    array('Electronics & Laptops', 'Calculators & Tech', 'Textbooks & Course Packs', 'Audio & Gaming', 'Campus Commuting'),
    'item category',
    $errors,
    $fieldErrors,
    'item_category'
);

if (count($errors) > 0) {
    redirect_with_form_state(
        'seller-register',
        $fieldErrors,
        array('full_name' => $name, 'email' => $email, 'pickup_location' => $pickupLocation, 'item_category' => $itemCategory),
        'sellers/view/register.php'
    );
}

try {
    $model = new SellerModel();
    $result = $model->register($name, $email, $password, array(
        'pickup_location' => $pickupLocation,
        'item_category' => $itemCategory,
    ));
    if (!$result['ok']) {
        redirect_with_form_state(
            'seller-register',
            array('email' => $result['error']),
            array('full_name' => $name, 'email' => $email, 'pickup_location' => $pickupLocation, 'item_category' => $itemCategory),
            'sellers/view/register.php'
        );
    }
} catch (PDOException $exception) {
    error_log('Seller registration database error: ' . $exception->getCode());
    redirect_with_form_state(
        'seller-register',
        array(),
        array('full_name' => $name, 'email' => $email, 'pickup_location' => $pickupLocation, 'item_category' => $itemCategory),
        'sellers/view/register.php',
        'Registration is temporarily unavailable. Please try again later.'
    );
}

render_registration_result(200, 'seller');
