<?php
/** Database work for the users table. */
class User
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public function usernameExists(string $username): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM users WHERE username = :u');
        $stmt->execute(['u' => $username]);
        return (bool) $stmt->fetchColumn();
    }

    public function emailExists(string $email): bool
    {
        return $this->findByEmail($email) !== null;
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }

    public function countAdmins(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM users WHERE role = 'admin'")->fetchColumn();
    }

    /** The password is hashed here, so a plain password is never stored. */
    public function create(string $username, string $email, string $plainPassword, string $role): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password_hash, role) VALUES (:username, :email, :hash, :role)'
        );
        $stmt->execute([
            'username' => $username,
            'email'    => $email,
            'hash'     => password_hash($plainPassword, PASSWORD_DEFAULT),
            'role'     => $role,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /** Returns the user if the email and password are correct, otherwise null. */
    public function authenticate(string $email, string $plainPassword): ?array
    {
        $user = $this->findByEmail($email);
        if (!$user || !password_verify($plainPassword, $user['password_hash'])) {
            return null;
        }
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $stmt = $this->db->prepare('UPDATE users SET password_hash = :hash WHERE id = :id');
            $stmt->execute(['hash' => password_hash($plainPassword, PASSWORD_DEFAULT), 'id' => $user['id']]);
        }
        return $user;
    }

    public function all(): array
    {
        return $this->db->query('SELECT id, username, email, role, created_at FROM users ORDER BY created_at, id')->fetchAll();
    }

    public function updateRole(int $id, string $role): void
    {
        $stmt = $this->db->prepare('UPDATE users SET role = :role WHERE id = :id');
        $stmt->execute(['role' => $role, 'id' => $id]);
    }
}
