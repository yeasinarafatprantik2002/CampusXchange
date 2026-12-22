<?php

require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../model/BuyerModel.php';

$user = require_role('buyer');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_action_result(405, 'Submit a report to continue.', 'buyers/view/search.php');
    exit;
}

$listingId = filter_var(post_string('listing_id'), FILTER_VALIDATE_INT);
$reason = post_string('reason');
$details = post_string('details');
$allowedReasons = array(
    'Suspected counterfeit',
    'Misleading description',
    'Prohibited item',
    'Other safety concern',
);

if (!$listingId || !in_array($reason, $allowedReasons, true) || strlen($details) > 1000) {
    $fieldErrors = array();
    if (!in_array($reason, $allowedReasons, true)) {
        $fieldErrors['reason'] = 'Select a valid report reason.';
    }
    if (strlen($details) > 1000) {
        $fieldErrors['details'] = 'Report details cannot exceed 1,000 characters.';
    }
    redirect_with_form_state(
        'listing-report',
        $fieldErrors,
        array('listing_id' => $listingId ?: 0, 'reason' => $reason, 'details' => $details),
        'buyers/view/search.php',
        $listingId ? '' : 'Select a valid listing to report.'
    );
}

try {
    (new BuyerModel())->reportListing((int) $user['id'], (int) $listingId, $reason, $details);
} catch (DomainException $exception) {
    redirect_with_form_state(
        'listing-report',
        array(),
        array('listing_id' => $listingId, 'reason' => $reason, 'details' => $details),
        'buyers/view/search.php',
        $exception->getMessage()
    );
} catch (PDOException $exception) {
    error_log('Listing report database error: ' . $exception->getCode());
    redirect_with_form_state(
        'listing-report',
        array(),
        array('listing_id' => $listingId, 'reason' => $reason, 'details' => $details),
        'buyers/view/search.php',
        'Your report could not be saved right now.'
    );
}

header('Location: ' . app_url('buyers/view/search.php?notice=reported'));
exit;
