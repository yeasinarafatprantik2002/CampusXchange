<?php

require_once __DIR__ . '/../../lib/auth.php';
require_once __DIR__ . '/../../lib/form_validation.php';
require_once __DIR__ . '/../model/SellerModel.php';

$user = require_role('seller');
$messageState = consume_form_state('seller-message');
$messageErrors = $messageState['errors'];
$messageValues = $messageState['values'];
$conversationId = filter_var($_GET['conversation'] ?? null, FILTER_VALIDATE_INT);
$messages = array();
try {
    $model = new SellerModel();
    $conversations = $model->getConversations((int) $user['id']);
    if ($conversationId) {
        $messages = $model->getConversationMessages((int) $user['id'], (int) $conversationId);
    }
} catch (PDOException $exception) {
    error_log('Seller messages query failed: ' . $exception->getCode());
    http_response_code(503);
    $conversations = array();
    $loadError = 'Messages are temporarily unavailable.';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>campusXchange | Seller Messages</title><link rel="stylesheet" href="../style/sellers.css"><link rel="stylesheet" href="../../home/style/validation.css"><link rel="stylesheet" href="../../home/style/theme.css">
</head>
<body>
  <header class="system-header"><div class="main-nav">
    <a href="../../index.php" class="brand-wrapper"><span class="brand-title">campusXchange</span></a>
    <nav class="nav-actions"><a href="manage-listings.php" class="btn-outline">Listings</a></nav>
  </div></header>
  <main class="page-container">
    <h1>Buyer messages</h1>
    <?php if (isset($loadError)): ?><p role="alert"><?= escape_html($loadError) ?></p><?php endif; ?>
    <?php if ($messageState['form_error'] !== ''): ?><p class="form-error" role="alert"><?= escape_html($messageState['form_error']) ?></p><?php endif; ?>
    <div class="roles-grid">
      <section class="panel-section">
        <h2>Conversations</h2>
        <?php if (!$conversations): ?><p>No buyer conversations yet.</p><?php endif; ?>
        <?php foreach ($conversations as $conversation): ?>
          <p><a href="messages.php?conversation=<?= (int) $conversation['id'] ?>"><?= escape_html($conversation['listing_title']) ?> — <?= escape_html($conversation['partner_name']) ?></a></p>
          <p><?= escape_html($conversation['last_message'] ?? '') ?></p>
        <?php endforeach; ?>
      </section>
      <section class="panel-section">
        <h2>Conversation</h2>
        <?php foreach ($messages as $message): ?><p><strong><?= escape_html($message['sender_name']) ?>:</strong> <?= escape_html($message['body']) ?></p><?php endforeach; ?>
        <?php if ($conversationId && $messages): ?>
          <form id="sellerReplyForm" method="post" action="../../home/controller/messages.php" novalidate>
            <input type="hidden" name="action" value="send">
            <input type="hidden" name="conversation_id" value="<?= (int) $conversationId ?>">
            <label>Reply <textarea id="sellerReplyBody" name="body" minlength="1" maxlength="2000" required><?= ($messageValues['action'] ?? '') === 'send' && (int) ($messageValues['conversation_id'] ?? 0) === (int) $conversationId ? escape_html($messageValues['body'] ?? '') : '' ?></textarea></label>
            <span id="sellerReplyBodyError" class="field-error" role="alert"><?= ($messageValues['action'] ?? '') === 'send' && (int) ($messageValues['conversation_id'] ?? 0) === (int) $conversationId ? form_error_text($messageErrors, 'body') : '' ?></span>
            <button type="submit" class="btn-emerald">Send reply</button>
          </form>
        <?php endif; ?>
      </section>
    </div>
  </main>
  <script src="../../home/script/inline-validation.js"></script>
  <script src="../script/sellers.js"></script>
</body>
</html>
