<?php

require_once __DIR__ . '/../../lib/db.php';

final class SellerModel
{
    private PDO $connection;

    public function __construct(?PDO $connection = null)
    {
        $this->connection = $connection ?? Database::connect();
    }

    public function register(string $name, string $email, string $password, array $profile): array
    {
        return $this->createAccount($name, $email, $password, $profile, 'seller');
    }

    public function authenticate(string $email, string $password): ?array
    {
        return $this->authenticateRole($email, $password, 'seller');
    }

    public function createListing(int $sellerId, array $data, array $photos): int
    {
        $this->connection->beginTransaction();
        try {
            $statement = $this->connection->prepare(
                'INSERT INTO listings (seller_id, title, category, condition_label, price, description, pickup_location)
                 VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $statement->execute(array(
                $sellerId,
                $data['title'],
                $data['category'],
                $data['condition'],
                $data['price'],
                $data['description'],
                $data['pickup_location'],
            ));
            $listingId = (int) $this->connection->lastInsertId();

            $photoStatement = $this->connection->prepare(
                'INSERT INTO listing_photos (listing_id, file_path, position) VALUES (?, ?, ?)'
            );
            foreach ($photos as $position => $path) {
                $photoStatement->execute(array($listingId, $path, $position + 1));
            }

            $this->connection->commit();
            return $listingId;
        } catch (Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $exception;
        }
    }

    public function getListings(int $sellerId): array
    {
        $statement = $this->connection->prepare(
            'SELECT id, title, category, condition_label AS `condition`, price, description,
                    pickup_location, status, created_at
             FROM listings WHERE seller_id = ? ORDER BY created_at DESC'
        );
        $statement->execute(array($sellerId));
        $listings = $statement->fetchAll();

        $photoQuery = $this->connection->prepare(
            'SELECT file_path FROM listing_photos WHERE listing_id = ? ORDER BY position'
        );
        foreach ($listings as &$listing) {
            $photoQuery->execute(array($listing['id']));
            $listing['photos'] = array_column($photoQuery->fetchAll(), 'file_path');
            $listing['price'] = (float) $listing['price'];
        }
        unset($listing);
        return $listings;
    }

    public function removeListing(int $sellerId, int $listingId): bool
    {
        $statement = $this->connection->prepare(
            'UPDATE listings SET status = \'removed\'
             WHERE id = ? AND seller_id = ? AND status IN (\'pending\', \'active\')'
        );
        $statement->execute(array($listingId, $sellerId));
        return $statement->rowCount() === 1;
    }

    public function getSales(int $sellerId): array
    {
        $statement = $this->connection->prepare(
            'SELECT o.order_code, o.created_at, o.status AS order_status, o.pickup_location,
                    oi.unit_price, oi.quantity, l.title, buyer.name AS buyer_name
             FROM order_items oi
             JOIN orders o ON o.id = oi.order_id
             JOIN listings l ON l.id = oi.listing_id
             JOIN users buyer ON buyer.id = o.buyer_id
             WHERE oi.seller_id = ?
             ORDER BY o.created_at DESC'
        );
        $statement->execute(array($sellerId));
        return $statement->fetchAll();
    }

    public function getConversations(int $sellerId): array
    {
        $statement = $this->connection->prepare(
            'SELECT c.id, c.listing_id, l.title AS listing_title, buyer.name AS partner_name,
                    (SELECT body FROM messages WHERE conversation_id = c.id ORDER BY created_at DESC, id DESC LIMIT 1) AS last_message
             FROM conversations c
             JOIN listings l ON l.id = c.listing_id
             JOIN users buyer ON buyer.id = c.buyer_id
             WHERE c.seller_id = ?
             ORDER BY c.created_at DESC'
        );
        $statement->execute(array($sellerId));
        return $statement->fetchAll();
    }

    public function getConversationMessages(int $sellerId, int $conversationId): array
    {
        $statement = $this->connection->prepare(
            'SELECT m.id, m.sender_id, m.body, m.created_at, u.name AS sender_name
             FROM messages m
             JOIN conversations c ON c.id = m.conversation_id
             JOIN users u ON u.id = m.sender_id
             WHERE c.id = ? AND c.seller_id = ?
             ORDER BY m.created_at, m.id'
        );
        $statement->execute(array($conversationId, $sellerId));
        return $statement->fetchAll();
    }

    public function sendMessage(int $sellerId, int $conversationId, string $body): void
    {
        $statement = $this->connection->prepare(
            'INSERT INTO messages (conversation_id, sender_id, body)
             SELECT id, ?, ? FROM conversations WHERE id = ? AND seller_id = ?'
        );
        $statement->execute(array($sellerId, $body, $conversationId, $sellerId));
        if ($statement->rowCount() !== 1) {
            throw new DomainException('Conversation not found.');
        }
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
