<?php

require_once __DIR__ . '/../../lib/db.php';

final class ModeratorModel
{
    private PDO $connection;

    public function __construct(?PDO $connection = null)
    {
        $this->connection = $connection ?? Database::connect();
    }

    public function register(string $name, string $email, string $password, array $profile): array
    {
        return $this->createAccount($name, $email, $password, $profile, 'moderator');
    }

    public function authenticate(string $email, string $password): ?array
    {
        return $this->authenticateRole($email, $password, 'moderator');
    }

    public function getPendingListings(): array
    {
        $statement = $this->connection->query(
            'SELECT l.id, l.title, l.category, l.condition_label, l.price, l.description,
                    l.pickup_location, l.created_at, seller.name AS seller_name
             FROM listings l JOIN users seller ON seller.id = l.seller_id
             WHERE l.status = \'pending\' ORDER BY l.created_at'
        );
        return $this->addPhotos($statement->fetchAll());
    }

    public function getPendingReports(): array
    {
        $statement = $this->connection->query(
            'SELECT r.id, r.reason, r.details, r.created_at, l.id AS listing_id, l.title,
                    l.category, l.price, l.status AS listing_status, reporter.name AS reporter_name,
                    seller.name AS seller_name
             FROM listing_reports r
             JOIN listings l ON l.id = r.listing_id
             JOIN users reporter ON reporter.id = r.reporter_id
             JOIN users seller ON seller.id = l.seller_id
             WHERE r.status = \'pending\'
             ORDER BY r.created_at'
        );
        return $this->addPhotos($statement->fetchAll());
    }

    public function reviewListing(int $moderatorId, int $listingId, string $decision): bool
    {
        if (!in_array($decision, array('approve', 'remove'), true)) {
            throw new InvalidArgumentException('Invalid listing review decision.');
        }

        $status = $decision === 'approve' ? 'active' : 'removed';
        $statement = $this->connection->prepare(
            'UPDATE listings SET status = ?, verified_by = ?, verified_at = CURRENT_TIMESTAMP
             WHERE id = ? AND status = \'pending\''
        );
        $statement->execute(array($status, $moderatorId, $listingId));
        return $statement->rowCount() === 1;
    }

    public function reviewReport(int $moderatorId, int $reportId, string $decision, string $note): bool
    {
        if (!in_array($decision, array('resolve', 'dismiss'), true)) {
            throw new InvalidArgumentException('Invalid report review decision.');
        }

        $status = $decision === 'resolve' ? 'resolved' : 'dismissed';
        $this->connection->beginTransaction();
        try {
            $reportQuery = $this->connection->prepare(
                'SELECT listing_id FROM listing_reports WHERE id = ? AND status = \'pending\' FOR UPDATE'
            );
            $reportQuery->execute(array($reportId));
            $listingId = $reportQuery->fetchColumn();
            if (!$listingId) {
                $this->connection->rollBack();
                return false;
            }

            $updateReport = $this->connection->prepare(
                'UPDATE listing_reports
                 SET status = ?, moderator_id = ?, resolution_note = ?, resolved_at = CURRENT_TIMESTAMP
                 WHERE id = ?'
            );
            $updateReport->execute(array($status, $moderatorId, $note, $reportId));

            if ($decision === 'resolve') {
                $removeListing = $this->connection->prepare(
                    'UPDATE listings SET status = \'removed\' WHERE id = ? AND status = \'active\''
                );
                $removeListing->execute(array($listingId));
            }

            $this->connection->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $exception;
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

    private function addPhotos(array $listings): array
    {
        if (!$listings) {
            return $listings;
        }

        $listingIds = array_map(
            static fn(array $listing): int => (int) ($listing['listing_id'] ?? $listing['id']),
            $listings
        );
        $placeholders = implode(',', array_fill(0, count($listingIds), '?'));
        $statement = $this->connection->prepare(
            'SELECT listing_id, file_path FROM listing_photos
             WHERE listing_id IN (' . $placeholders . ')
             ORDER BY listing_id, position'
        );
        $statement->execute($listingIds);
        $photosByListing = array();
        foreach ($statement->fetchAll() as $photo) {
            $photosByListing[(int) $photo['listing_id']][] = $photo['file_path'];
        }
        foreach ($listings as &$listing) {
            $listingId = (int) ($listing['listing_id'] ?? $listing['id']);
            $listing['photos'] = $photosByListing[$listingId] ?? array();
        }
        unset($listing);
        return $listings;
    }
}
