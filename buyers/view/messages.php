<?php

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../model/BuyerModel.php';

$user = require_role('buyer');
$messageState = consume_form_state('buyer-message');
$messageErrors = $messageState['errors'];
$messageValues = $messageState['values'];
$model = new BuyerModel();
$listingId = filter_var($_GET['listing'] ?? null, FILTER_VALIDATE_INT);
$conversationId = filter_var($_GET['conversation'] ?? null, FILTER_VALIDATE_INT);
$listing = null;
$conversations = array();
$messages = array();
$loadError = '';

try {
    $conversations = $model->getConversations((int) $user['id']);
    if ($listingId) {
        $listing = $model->getActiveListing((int) $listingId);
    }
    if ($conversationId) {
        $messages = $model->getConversationMessages((int) $user['id'], (int) $conversationId);
    }
} catch (PDOException $exception) {
    error_log('Buyer messages query failed: ' . $exception->getCode());
    http_response_code(503);
    $loadError = 'Messages are temporarily unavailable.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>campusXchange | Messages</title>
  <link rel="stylesheet" href="../style/buyers.css">
  <link rel="stylesheet" href="../../home/style/validation.css">
  <link rel="stylesheet" href="../../home/style/theme.css">
</head>
<body>
  <header class="system-header"><div class="main-nav">
    <a href="../../index.php" class="brand-wrapper"><span class="brand-title">campusXchange</span></a>
    <nav class="nav-actions">
      <a href="search.php" class="btn-outline">Browse</a>
      <a href="profile.php" class="btn-outline">Profile</a>
      <a href="purchases.php" class="btn-outline">Purchases</a>
      <a href="../../home/controller/logout.php" class="btn-outline">Logout</a>
    </nav>
  </div></header>
  <main class="page-container">
    <section class="hero-banner"><span class="hero-tag">Buyer support</span><h1 class="hero-title">Messages</h1></section>
    <?php if ($loadError !== ''): ?><p role="alert"><?= escape_html($loadError) ?></p><?php endif; ?>
    <?php if ($messageState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($messageState['form_error']) ?></p><?php endif; ?>
    <?php if ($listing): ?>
      <section class="panel-section">
        <h2>Message seller about <?= escape_html($listing['title']) ?></h2>
        <form id="buyerStartMessageForm" method="post" action="../../home/controller/messages.php" novalidate>
          <input type="hidden" name="action" value="start">
          <input type="hidden" name="listing_id" value="<?= (int) $listing['id'] ?>">
          <label>Message <textarea id="buyerStartMessageBody" name="body" minlength="1" maxlength="2000" required><?= ($messageValues['action'] ?? '') === 'start' && (int) ($messageValues['listing_id'] ?? 0) === (int) $listing['id'] ? escape_html($messageValues['body'] ?? '') : '' ?></textarea></label>
          <span id="buyerStartMessageBodyError" class="field-error" role="alert"><?= ($messageValues['action'] ?? '') === 'start' && (int) ($messageValues['listing_id'] ?? 0) === (int) $listing['id'] ? form_error_text($messageErrors, 'body') : '' ?></span>
          <button type="submit" class="btn-primary">Start conversation</button>
        </form>
      </section>
    <?php endif; ?>
    <div class="roles-grid">
      <section class="panel-section">
        <h2>Your conversations</h2>
        <?php if (!$conversations): ?><p>No conversations yet.</p><?php endif; ?>
        <?php foreach ($conversations as $conversation): ?>
          <p><a href="messages.php?conversation=<?= (int) $conversation['id'] ?>"><?= escape_html($conversation['listing_title']) ?> — <?= escape_html($conversation['partner_name']) ?></a></p>
          <p><?= escape_html($conversation['last_message'] ?? 'No messages yet.') ?></p>
        <?php endforeach; ?>
      </section>
      <section class="panel-section">
        <h2>Conversation</h2>
        <?php foreach ($messages as $message): ?>
          <p><strong><?= escape_html($message['sender_name']) ?></strong> (<?= escape_html($message['created_at']) ?>): <?= escape_html($message['body']) ?></p>
        <?php endforeach; ?>
        <?php if ($conversationId && $messages): ?>
          <form id="buyerReplyForm" method="post" action="../../home/controller/messages.php" novalidate>
            <input type="hidden" name="action" value="send">
            <input type="hidden" name="conversation_id" value="<?= (int) $conversationId ?>">
            <label>Message <textarea id="buyerReplyBody" name="body" minlength="1" maxlength="2000" required><?= ($messageValues['action'] ?? '') === 'send' && (int) ($messageValues['conversation_id'] ?? 0) === (int) $conversationId ? escape_html($messageValues['body'] ?? '') : '' ?></textarea></label>
            <span id="buyerReplyBodyError" class="field-error" role="alert"><?= ($messageValues['action'] ?? '') === 'send' && (int) ($messageValues['conversation_id'] ?? 0) === (int) $conversationId ? form_error_text($messageErrors, 'body') : '' ?></span>
            <button type="submit" class="btn-primary">Send message</button>
          </form>
        <?php elseif (!$listing): ?>
          <p>Select a conversation or start one from a listing.</p>
        <?php endif; ?>
      </section>
    </div>
  </main>
  <script src="../../home/script/inline-validation.js"></script>
  <script src="../script/buyers.js"></script>
</body>
</html>
