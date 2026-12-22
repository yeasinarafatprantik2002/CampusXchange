<?php

require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../model/ModeratorModel.php';

$user = require_role('moderator');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_action_result(405, 'Submit a review action to continue.', 'moderators/view/reported-listings.php');
    exit;
}

$action = post_string('action');
$values = array(
    'action' => $action,
    'listing_id' => post_string('listing_id'),
    'report_id' => post_string('report_id'),
    'decision' => post_string('decision'),
    'resolution_note' => post_string('resolution_note'),
);
$failReview = static function (array $fieldErrors = array(), string $formError = '') use ($values): void {
    redirect_with_form_state('moderator-review', $fieldErrors, $values, 'moderators/view/reported-listings.php', $formError);
};

try {
    $model = new ModeratorModel();
    if ($action === 'listing') {
        $listingId = filter_var($values['listing_id'], FILTER_VALIDATE_INT);
        if (!$listingId) {
            $failReview(array(), 'Select a valid listing.');
        }
        if (!$model->reviewListing((int) $user['id'], (int) $listingId, $values['decision'])) {
            $failReview(array(), 'This listing has already been reviewed.');
        }
    } elseif ($action === 'report') {
        $reportId = filter_var($values['report_id'], FILTER_VALIDATE_INT);
        if (!$reportId) {
            $failReview(array(), 'Select a valid report.');
        }
        if (strlen($values['resolution_note']) > 1000) {
            $failReview(array('resolution_note' => 'Resolution note cannot exceed 1,000 characters.'));
        }
        if (!$model->reviewReport((int) $user['id'], (int) $reportId, $values['decision'], $values['resolution_note'])) {
            $failReview(array(), 'This report could not be updated.');
        }
    } else {
        $failReview(array(), 'Unknown moderation action.');
    }
} catch (InvalidArgumentException $exception) {
    $failReview(array('decision' => $exception->getMessage()));
} catch (PDOException $exception) {
    error_log('Moderation database error: ' . $exception->getCode());
    $failReview(array(), 'Moderation is temporarily unavailable.');
}

header('Location: ' . app_url('moderators/view/reported-listings.php?notice=updated'));
exit;
