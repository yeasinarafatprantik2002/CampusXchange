<?php

require_once __DIR__ . '/../../lib/db.php';

final class BuyerModel
{
    private PDO $connection;

    public function __construct(?PDO $connection = null)
    {
        $this->connection = $connection ?? Database::connect();
    }

    public function register(string $name, string $email, string $password, array $profile): array
    {
        return $this->createAccount($name, $email, $password, $profile, 'buyer');
    }

    public function authenticate(string $email, string $password): ?array
    {
        return $this->authenticateRole($email, $password, 'buyer');
    }

    public function listActiveListings(array $filters = array()): array
    {
        $where = array("l.status = 'active'");
        $parameters = array();

        if (!empty($filters['query'])) {
            $where[] = '(l.title LIKE ? OR l.description LIKE ?)';
            $term = '%' . $filters['query'] . '%';
            $parameters[] = $term;
            $parameters[] = $term;
        }
        foreach (array('category', 'condition') as $field) {
            if (!empty($filters[$field])) {
                $column = $field === 'condition' ? 'condition_label' : 'category';
                $where[] = "l.{$column} = ?";
                $parameters[] = $filters[$field];
            }
        }
        if (isset($filters['min_price']) && $filters['min_price'] !== '') {
            $where[] = 'l.price >= ?';
            $parameters[] = $filters['min_price'];
        }
        if (isset($filters['max_price']) && $filters['max_price'] !== '') {
            $where[] = 'l.price <= ?';
            $parameters[] = $filters['max_price'];
        }

        $orderBy = array(
            'price-low' => 'l.price ASC',
            'price-high' => 'l.price DESC',
            'oldest' => 'l.created_at ASC',
            'newest' => 'l.created_at DESC',
        )[$filters['sort'] ?? 'newest'] ?? 'l.created_at DESC';
        $statement = $this->connection->prepare(
            'SELECT l.id, l.seller_id, l.title, l.category, l.condition_label AS `condition`,
                    l.price, l.description, l.pickup_location AS location, l.status,
                    l.created_at, u.name AS seller_name
             FROM listings l
             JOIN users u ON u.id = l.seller_id
             WHERE ' . implode(' AND ', $where) . '
             ORDER BY ' . $orderBy
        );
        $statement->execute($parameters);

        return array_map(fn(array $listing): array => $this->addPhotos($listing), $statement->fetchAll());
    }

    public function getActiveListing(int $listingId): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT l.id, l.seller_id, l.title, l.category, l.condition_label AS `condition`,
                    l.price, l.description, l.pickup_location AS location, l.status,
                    l.created_at, u.name AS seller_name
             FROM listings l
             JOIN users u ON u.id = l.seller_id
             WHERE l.id = ? AND l.status = \'active\''
        );
        $statement->execute(array($listingId));
        $listing = $statement->fetch();

        return $listing ? $this->addPhotos($listing) : null;
    }

    public function getPurchases(int $buyerId): array
    {
        $statement = $this->connection->prepare(
            'SELECT o.order_code AS id, o.created_at AS date, o.status AS order_status,
                    o.pickup_location, o.payment_method, o.total,
                    oi.unit_price AS price, oi.quantity, l.id AS listing_id, l.title,
                    seller.name AS seller_name
             FROM orders o
             JOIN order_items oi ON oi.order_id = o.id
             JOIN listings l ON l.id = oi.listing_id
             JOIN users seller ON seller.id = oi.seller_id
             WHERE o.buyer_id = ?
             ORDER BY o.created_at DESC'
        );
        $statement->execute(array($buyerId));
        return $statement->fetchAll();
    }

    public function getOrderReceipt(int $buyerId, string $orderCode): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT order_code, pickup_location, payment_method, subtotal, reserve_fee, total, status, created_at
             FROM orders WHERE buyer_id = ? AND order_code = ? LIMIT 1'
        );
        $statement->execute(array($buyerId, $orderCode));
        $order = $statement->fetch();
        if (!$order) {
            return null;
        }

        $order['items'] = array();
        $items = $this->connection->prepare(
            'SELECT l.title, oi.unit_price, oi.quantity, seller.name AS seller_name
             FROM order_items oi
             JOIN listings l ON l.id = oi.listing_id
             JOIN users seller ON seller.id = oi.seller_id
             JOIN orders o ON o.id = oi.order_id
             WHERE o.buyer_id = ? AND o.order_code = ?
             ORDER BY oi.id'
        );
        $items->execute(array($buyerId, $orderCode));
        $order['items'] = $items->fetchAll();
        return $order;
    }

    public function getProfile(int $buyerId): array
    {
        $statement = $this->connection->prepare(
            'SELECT profile FROM users WHERE id = ? AND role = \'buyer\''
        );
        $statement->execute(array($buyerId));
        $profile = $statement->fetchColumn();
        if (!is_string($profile)) {
            return array();
        }

        $decoded = json_decode($profile, true);
        return is_array($decoded) ? $decoded : array();
    }

    public function updateStudentId(int $buyerId, string $studentId): void
    {
        if (!preg_match('/^STU-\d{4}-\d{3}$/', $studentId)) {
            throw new InvalidArgumentException('Enter a student ID in the format STU-2026-441.');
        }

        $statement = $this->connection->prepare(
            'SELECT profile FROM users WHERE id = ? AND role = \'buyer\''
        );
        $statement->execute(array($buyerId));
        $profileJson = $statement->fetchColumn();
        if ($profileJson === false) {
            throw new DomainException('Buyer account not found.');
        }

        try {
            $profile = is_string($profileJson) && $profileJson !== ''
                ? json_decode($profileJson, true, 512, JSON_THROW_ON_ERROR)
                : array();
        } catch (JsonException $exception) {
            throw new DomainException('Buyer profile data could not be read.');
        }
        if (!is_array($profile)) {
            throw new DomainException('Buyer profile data could not be read.');
        }

        $profile['student_id'] = $studentId;
        $update = $this->connection->prepare(
            'UPDATE users SET profile = ? WHERE id = ? AND role = \'buyer\''
        );
        $update->execute(array(
            json_encode($profile, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
            $buyerId,
        ));
    }

    public function checkout(int $buyerId, array $items, string $pickupLocation, string $paymentMethod, string $notes): array
    {
        if ($items === array() || count($items) > 20) {
            throw new DomainException('The cart is empty or contains too many listings.');
        }

        $listingIds = array();
        foreach ($items as $item) {
            if (!is_array($item)) {
                throw new DomainException('The cart contains an invalid listing.');
            }
            $listingId = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT);
            if (!$listingId || isset($listingIds[$listingId])) {
                throw new DomainException('The cart contains an invalid or duplicate listing.');
            }
            $listingIds[$listingId] = true;
        }

        $this->connection->beginTransaction();
        try {
            $subtotal = 0.0;
            $purchased = array();
            $listingQuery = $this->connection->prepare(
                'SELECT id, seller_id, price FROM listings WHERE id = ? AND status = \'active\' FOR UPDATE'
            );
            foreach ($items as $item) {
                $listingId = filter_var($item['id'] ?? null, FILTER_VALIDATE_INT);
                $quantity = filter_var($item['qty'] ?? 1, FILTER_VALIDATE_INT);
                if (!$listingId || $quantity !== 1) {
                    throw new DomainException('Each listing can only be purchased once per order.');
                }

                $listingQuery->execute(array($listingId));
                $listing = $listingQuery->fetch();
                if (!$listing) {
                    throw new DomainException('One or more listings are no longer available.');
                }
                if ((int) $listing['seller_id'] === $buyerId) {
                    throw new DomainException('You cannot purchase your own listing.');
                }

                $price = (float) $listing['price'];
                $subtotal = round($subtotal + $price, 2);
                $purchased[] = array(
                    'id' => (int) $listing['id'],
                    'seller_id' => (int) $listing['seller_id'],
                    'price' => $price,
                );
            }

            $commission = $this->connection->query(
                "SELECT setting_value FROM platform_settings WHERE setting_key = 'commission_percent'"
            )->fetchColumn();
            $feeRate = is_numeric($commission) ? (float) $commission : 2.5;
            $fee = round($subtotal * $feeRate / 100, 2);
            $total = round($subtotal + $fee, 2);
            if ($total > 99999999.99) {
                throw new DomainException('The order total exceeds the supported checkout limit.');
            }
            $orderCode = 'ORD-' . strtoupper(bin2hex(random_bytes(5)));
            $insertOrder = $this->connection->prepare(
                'INSERT INTO orders (order_code, buyer_id, pickup_location, payment_method, notes, subtotal, reserve_fee, total)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
            );
            $insertOrder->execute(array(
                $orderCode, $buyerId, $pickupLocation, $paymentMethod, $notes,
                $subtotal, $fee, $total,
            ));
            $orderId = (int) $this->connection->lastInsertId();

            $insertItem = $this->connection->prepare(
                'INSERT INTO order_items (order_id, listing_id, seller_id, unit_price) VALUES (?, ?, ?, ?)'
            );
            $markSold = $this->connection->prepare(
                'UPDATE listings SET status = \'sold\' WHERE id = ? AND status = \'active\''
            );
            foreach ($purchased as $listing) {
                $insertItem->execute(array($orderId, $listing['id'], $listing['seller_id'], $listing['price']));
                $markSold->execute(array($listing['id']));
                if ($markSold->rowCount() !== 1) {
                    throw new DomainException('One or more listings were purchased by another buyer.');
                }
            }

            $this->connection->commit();
            return array(
                'order_code' => $orderCode,
                'subtotal' => $subtotal,
                'fee' => $fee,
                'total' => $total,
            );
        } catch (Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $exception;
        }
    }

    public function reportListing(int $buyerId, int $listingId, string $reason, string $details): void
    {
        $statement = $this->connection->prepare(
            'INSERT INTO listing_reports (listing_id, reporter_id, reason, details)
             SELECT id, ?, ?, ? FROM listings WHERE id = ? AND status = \'active\' AND seller_id <> ?'
        );
        $statement->execute(array($buyerId, $reason, $details, $listingId, $buyerId));
        if ($statement->rowCount() !== 1) {
            throw new DomainException('This listing cannot be reported.');
        }
    }

    public function startConversation(int $buyerId, int $listingId, string $message): int
    {
        $listingQuery = $this->connection->prepare(
            'SELECT seller_id FROM listings WHERE id = ? AND status = \'active\' AND seller_id <> ?'
        );
        $listingQuery->execute(array($listingId, $buyerId));
        $sellerId = $listingQuery->fetchColumn();
        if (!$sellerId) {
            throw new DomainException('This listing is not available for messaging.');
        }

        $statement = $this->connection->prepare(
            'INSERT INTO conversations (listing_id, buyer_id, seller_id) VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)'
        );
        $statement->execute(array($listingId, $buyerId, $sellerId));
        $conversationId = (int) $this->connection->lastInsertId();
        $this->sendMessage($buyerId, $conversationId, $message);
        return $conversationId;
    }

    public function getConversations(int $buyerId): array
    {
        $statement = $this->connection->prepare(
            'SELECT c.id, c.listing_id, l.title AS listing_title, seller.name AS partner_name,
                    (SELECT body FROM messages WHERE conversation_id = c.id ORDER BY created_at DESC, id DESC LIMIT 1) AS last_message
             FROM conversations c
             JOIN listings l ON l.id = c.listing_id
             JOIN users seller ON seller.id = c.seller_id
             WHERE c.buyer_id = ?
             ORDER BY c.created_at DESC'
        );
        $statement->execute(array($buyerId));
        return $statement->fetchAll();
    }

    public function getConversationMessages(int $buyerId, int $conversationId): array
    {
        $statement = $this->connection->prepare(
            'SELECT m.id, m.sender_id, m.body, m.created_at, u.name AS sender_name
             FROM messages m
             JOIN conversations c ON c.id = m.conversation_id
             JOIN users u ON u.id = m.sender_id
             WHERE c.id = ? AND c.buyer_id = ?
             ORDER BY m.created_at, m.id'
        );
        $statement->execute(array($conversationId, $buyerId));
        return $statement->fetchAll();
    }

    public function sendMessage(int $buyerId, int $conversationId, string $body): void
    {
        $statement = $this->connection->prepare(
            'INSERT INTO messages (conversation_id, sender_id, body)
             SELECT id, ?, ? FROM conversations WHERE id = ? AND buyer_id = ?'
        );
        $statement->execute(array($buyerId, $body, $conversationId, $buyerId));
        if ($statement->rowCount() !== 1) {
            throw new DomainException('Conversation not found.');
        }
    }

    private function addPhotos(array $listing): array
    {
        $statement = $this->connection->prepare(
            'SELECT file_path FROM listing_photos WHERE listing_id = ? ORDER BY position'
        );
        $statement->execute(array($listing['id']));
        $listing['photos'] = array_column($statement->fetchAll(), 'file_path');
        $listing['price'] = (float) $listing['price'];
        return $listing;
    }

    private function createAccount(string $name, string $email, string $password, array $profile, string $role): array
    {
        $statement = $this->connection->prepare(
            'INSERT INTO users (name, email, password, role, profile, status)
             VALUES (?, ?, ?, ?, ?, \'active\')'
        );
        try {
            $statement->execute(array(
                $name,
                $email,
                password_hash($password, PASSWORD_DEFAULT),
                $role,
                json_encode($profile, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
            ));
            return array('ok' => true, 'id' => (int) $this->connection->lastInsertId());
        } catch (PDOException $exception) {
            if (($exception->errorInfo[1] ?? null) === 1062) {
                return array('ok' => false, 'error' => 'An account with this email already exists.');
            }
            throw $exception;
        }
    }

    private function authenticateRole(string $email, string $password, string $role): ?array
    {
        $statement = $this->connection->prepare(
            'SELECT id, name, email, password, role, status
             FROM users WHERE email = ? AND role = ? LIMIT 1'
        );
        $statement->execute(array($email, $role));
        $account = $statement->fetch();
        if (!$account || !password_verify($password, $account['password'])) {
            return null;
        }
        if ($account['status'] !== 'active') {
            return array('blocked' => true, 'status' => $account['status']);
        }
        unset($account['password']);
        return $account;
    }
}
