<?php

require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../../buyers/model/BuyerModel.php';

$user = require_role('buyer');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_action_result(405, 'Submit the checkout form to continue.', 'home/view/cart.php');
    exit;
}

$itemsJson = post_string('items');
$pickupLocation = post_string('pickup_location');
$paymentMethod = post_string('payment_method');
$studentId = post_string('student_id');
$notes = post_string('notes');
$formValues = array(
    'pickup_location' => $pickupLocation,
    'payment_method' => $paymentMethod,
    'student_id' => $studentId,
    'notes' => $notes,
);
$failCheckout = static function (array $fieldErrors = array(), string $formError = '') use ($formValues): void {
    redirect_with_form_state('checkout', $fieldErrors, $formValues, 'home/view/cart.php', $formError);
};
$allowedLocations = array(
    'Student Union Lobby',
    'Main University Library',
    'Engineering & Technology Hall',
    'North Quad Residential Center',
    'Campus Dining Hub',
);
$allowedPaymentMethods = array(
    'Cash on In-Person Handover',
    'Campus Escrow Protection',
    'Student Account / Campus Pay',
);

try {
    $items = json_decode($itemsJson, true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $exception) {
    $failCheckout(array('items' => 'The cart data is invalid. Reload your cart and try again.'));
}

if (!is_array($items) || !$items) {
    $failCheckout(array('items' => 'Your cart is empty.'));
}
if (!in_array($pickupLocation, $allowedLocations, true)) {
    $failCheckout(array('pickup_location' => 'Select a valid campus pickup location.'));
}
if (!in_array($paymentMethod, $allowedPaymentMethods, true)) {
    $failCheckout(array('payment_method' => 'Select a valid payment method.'));
}
if (strlen($studentId) < 4 || strlen($studentId) > 40 || strlen($notes) > 500) {
    $errors = array();
    if (strlen($studentId) < 4 || strlen($studentId) > 40) {
        $errors['student_id'] = 'Check your saved student ID in your buyer profile.';
    }
    if (strlen($notes) > 500) {
        $errors['notes'] = 'Order notes cannot exceed 500 characters.';
    }
    $failCheckout($errors);
}

try {
    $model = new BuyerModel();
    $profile = $model->getProfile((int) $user['id']);
    if (($profile['student_id'] ?? '') !== $studentId) {
        $failCheckout(array('student_id' => 'The student ID does not match your buyer profile.'));
    }

    $order = $model->checkout(
        (int) $user['id'],
        $items,
        $pickupLocation,
        $paymentMethod,
        $notes
    );
} catch (DomainException $exception) {
    $failCheckout(array('items' => $exception->getMessage()));
} catch (PDOException $exception) {
    error_log('Checkout database error: ' . $exception->getCode());
    $failCheckout(array(), 'Checkout is temporarily unavailable. Please try again.');
}

header('Location: ' . app_url('home/view/cart.php?order=' . rawurlencode($order['order_code'])));
exit;
