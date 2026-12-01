<?php
/** Database work for the departments table. */
class Department
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    /** All departments with the number of employees in each. */
    public function allWithCounts(): array
    {
        return $this->db->query(
            'SELECT d.*, COUNT(e.id) AS employee_count
             FROM departments d
             LEFT JOIN employees e ON e.department_id = d.id
             GROUP BY d.id
             ORDER BY d.name'
        )->fetchAll();
    }

    /** Simple list for dropdowns. */
    public function all(): array
    {
        return $this->db->query('SELECT id, name FROM departments ORDER BY name')->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM departments WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function nameExists(string $name, int $ignoreId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM departments WHERE name = :name AND id <> :id');
        $stmt->execute(['name' => $name, 'id' => $ignoreId]);
        return (bool) $stmt->fetchColumn();
    }

    public function create(string $name, ?string $description): int
    {
        $stmt = $this->db->prepare('INSERT INTO departments (name, description) VALUES (:name, :description)');
        $stmt->execute(['name' => $name, 'description' => $description]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $name, ?string $description): void
    {
        $stmt = $this->db->prepare('UPDATE departments SET name = :name, description = :description WHERE id = :id');
        $stmt->execute(['name' => $name, 'description' => $description, 'id' => $id]);
    }

    public function employeeCount(int $id): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM employees WHERE department_id = :id');
        $stmt->execute(['id' => $id]);
        return (int) $stmt->fetchColumn();
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM departments WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM departments')->fetchColumn();
    }
}
