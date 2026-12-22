<?php

require_once __DIR__ . '/../../lib/db.php';

final class AdminModel
{
    private PDO $connection;

    public function __construct(?PDO $connection = null)
    {
        $this->connection = $connection ?? Database::connect();
    }

    public function register(string $name, string $email, string $password, array $profile): array
    {
        return $this->createAccount($name, $email, $password, $profile, 'admin');
    }

    public function authenticate(string $email, string $password): ?array
    {
        return $this->authenticateRole($email, $password, 'admin');
    }

    public function getDashboard(): array
    {
        return array(
            'users' => (int) $this->connection->query('SELECT COUNT(*) FROM users')->fetchColumn(),
            'active_users' => (int) $this->connection->query("SELECT COUNT(*) FROM users WHERE status = 'active'")->fetchColumn(),
            'suspended_users' => (int) $this->connection->query("SELECT COUNT(*) FROM users WHERE status <> 'active'")->fetchColumn(),
            'listings' => (int) $this->connection->query('SELECT COUNT(*) FROM listings')->fetchColumn(),
            'active_listings' => (int) $this->connection->query("SELECT COUNT(*) FROM listings WHERE status = 'active'")->fetchColumn(),
            'sales_volume' => (float) $this->connection->query(
                "SELECT COALESCE(SUM(total), 0) FROM orders WHERE status <> 'cancelled'"
            )->fetchColumn(),
        );
    }

    public function getUsers(array $filters = array()): array
    {
        $where = array('1 = 1');
        $parameters = array();
        if (!empty($filters['query'])) {
            $where[] = '(name LIKE ? OR email LIKE CAST(? AS CHAR) OR CAST(id AS CHAR) LIKE ?)';
            $term = '%' . $filters['query'] . '%';
            $parameters[] = $term;
            $parameters[] = $term;
            $parameters[] = $term;
        }
        if (!empty($filters['role']) && in_array($filters['role'], array('buyer', 'seller', 'moderator', 'admin'), true)) {
            $where[] = 'role = ?';
            $parameters[] = $filters['role'];
        }
        if (!empty($filters['status']) && in_array($filters['status'], array('active', 'suspended', 'banned'), true)) {
            $where[] = 'status = ?';
            $parameters[] = $filters['status'];
        }

        $statement = $this->connection->prepare(
            'SELECT id, name, email, role, status, violations, created_at
             FROM users WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC'
        );
        $statement->execute($parameters);
        return $statement->fetchAll();
    }

    public function updateUserStatus(int $adminId, int $userId, string $status, string $reason): bool
    {
        if (!in_array($status, array('active', 'suspended', 'banned'), true)) {
            throw new InvalidArgumentException('Invalid user status.');
        }
        if ($adminId === $userId) {
            throw new DomainException('Administrators cannot change their own account status.');
        }

        $action = $status === 'active' ? 'reinstated' : $status;
        $this->connection->beginTransaction();
        try {
            $update = $this->connection->prepare(
                'UPDATE users SET status = ?, violations = violations + ?
                 WHERE id = ?'
            );
            $update->execute(array($status, $status === 'active' ? 0 : 1, $userId));
            if ($update->rowCount() !== 1) {
                $this->connection->rollBack();
                return false;
            }

            $log = $this->connection->prepare(
                'INSERT INTO user_actions (user_id, admin_id, action, reason) VALUES (?, ?, ?, ?)'
            );
            $log->execute(array($userId, $adminId, $action, $reason));
            $this->connection->commit();
            return true;
        } catch (Throwable $exception) {
            if ($this->connection->inTransaction()) {
                $this->connection->rollBack();
            }
            throw $exception;
        }
    }

    public function getSettings(): array
    {
        $statement = $this->connection->query('SELECT setting_key, setting_value FROM platform_settings');
        return $statement->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public function updateSetting(int $adminId, string $key, string $value): void
    {
        if (!in_array($key, array('commission_percent', 'maintenance_mode'), true)) {
            throw new InvalidArgumentException('Unknown platform setting.');
        }
        if ($key === 'commission_percent' && (!is_numeric($value) || (float) $value < 1 || (float) $value > 15)) {
            throw new DomainException('Commission must be between 1% and 15%.');
        }
        if ($key === 'maintenance_mode' && !in_array($value, array('true', 'false'), true)) {
            throw new DomainException('Maintenance mode must be enabled or disabled.');
        }

        $statement = $this->connection->prepare(
            'INSERT INTO platform_settings (setting_key, setting_value, updated_by)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_by = VALUES(updated_by)'
        );
        $statement->execute(array($key, $value, $adminId));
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
