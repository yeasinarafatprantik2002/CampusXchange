<?php

require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../../buyers/model/BuyerModel.php';
require_once __DIR__ . '/../../sellers/model/SellerModel.php';

$user = require_authenticated_user();
if (!in_array($user['role'], array('buyer', 'seller'), true)) {
    render_action_result(403, 'Only buyers and sellers can use marketplace messages.', 'index.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    render_action_result(405, 'Submit a message to continue.', $user['role'] . 's/view/messages.php');
    exit;
}

$action = post_string('action');
$body = post_string('body');
$stateKey = $user['role'] . '-message';
$viewPath = $user['role'] === 'buyer' ? 'buyers/view/messages.php' : 'sellers/view/messages.php';
$values = array(
    'body' => $body,
    'action' => $action,
    'listing_id' => post_string('listing_id'),
    'conversation_id' => post_string('conversation_id'),
);
$returnPath = $viewPath;
if ($action === 'start' && $values['listing_id'] !== '') {
    $returnPath .= '?listing=' . rawurlencode($values['listing_id']);
} elseif ($action === 'send' && $values['conversation_id'] !== '') {
    $returnPath .= '?conversation=' . rawurlencode($values['conversation_id']);
}
$failMessage = static function (array $fieldErrors = array(), string $formError = '') use (
    $stateKey,
    $values,
    $returnPath
): void {
    redirect_with_form_state($stateKey, $fieldErrors, $values, $returnPath, $formError);
};
if ($body === '' || strlen($body) > 2000) {
    $failMessage(array('body' => 'Message must be between 1 and 2,000 characters.'));
}

try {
    if ($action === 'start' && $user['role'] === 'buyer') {
        $listingId = filter_var(post_string('listing_id'), FILTER_VALIDATE_INT);
        if (!$listingId) {
            $failMessage(array(), 'Select a valid listing.');
        }
        $conversationId = (new BuyerModel())->startConversation((int) $user['id'], (int) $listingId, $body);
    } elseif ($action === 'send') {
        $conversationId = filter_var(post_string('conversation_id'), FILTER_VALIDATE_INT);
        if (!$conversationId) {
            $failMessage(array(), 'Select a valid conversation.');
        }
        if ($user['role'] === 'buyer') {
            (new BuyerModel())->sendMessage((int) $user['id'], (int) $conversationId, $body);
        } else {
            (new SellerModel())->sendMessage((int) $user['id'], (int) $conversationId, $body);
        }
    } else {
        $failMessage(array(), 'Unknown message action.');
    }
} catch (DomainException $exception) {
    $failMessage(array(), $exception->getMessage());
} catch (PDOException $exception) {
    error_log('Message database error: ' . $exception->getCode());
    $failMessage(array(), 'Messages are temporarily unavailable.');
}

header('Location: ' . app_url($viewPath . '?conversation=' . (int) ($conversationId ?? post_string('conversation_id'))));
exit;
