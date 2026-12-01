<?php
/** Database work for the employees table. */
class Employee
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }

    /**
     * Search + filter + pagination in one place.
     * $filters: q (text) and department_id (int)
     * Returns: items, total, page, per_page, total_pages
     */
    public function paginate(array $filters, int $page, int $perPage): array
    {
        [$where, $params] = $this->buildWhere($filters);

        $stmt = $this->db->prepare("SELECT COUNT(*) FROM employees e $where");
        $stmt->execute($params);
        $total = (int) $stmt->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min(max(1, $page), $totalPages);
        $offset = ($page - 1) * $perPage;

        $sql = "SELECT e.*, d.name AS department_name
                FROM employees e
                JOIN departments d ON d.id = e.department_id
                $where
                ORDER BY e.last_name, e.first_name, e.id
                LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $name => $value) {
            $stmt->bindValue($name, $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            'items'       => $stmt->fetchAll(),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => $totalPages,
        ];
    }

    private function buildWhere(array $filters): array
    {
        $conditions = [];
        $params = [];

        $q = trim((string) ($filters['q'] ?? ''));
        if ($q !== '') {
            // Escape % and _ so they are searched as normal characters.
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $conditions[] = '(e.first_name LIKE :q1 OR e.last_name LIKE :q2
                              OR CONCAT(e.first_name, " ", e.last_name) LIKE :q3
                              OR e.email LIKE :q4 OR e.job_title LIKE :q5)';
            foreach (['q1', 'q2', 'q3', 'q4', 'q5'] as $n) {
                $params[':' . $n] = $like;
            }
        }

        $dept = (int) ($filters['department_id'] ?? 0);
        if ($dept > 0) {
            $conditions[] = 'e.department_id = :dept';
            $params[':dept'] = $dept;
        }

        return [$conditions ? 'WHERE ' . implode(' AND ', $conditions) : '', $params];
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM employees WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetch() ?: null;
    }

    public function emailExists(string $email, int $ignoreId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT 1 FROM employees WHERE email = :email AND id <> :id');
        $stmt->execute(['email' => $email, 'id' => $ignoreId]);
        return (bool) $stmt->fetchColumn();
    }

    public function create(array $d): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO employees (first_name, last_name, email, phone, job_title, salary, hire_date, department_id)
             VALUES (:first_name, :last_name, :email, :phone, :job_title, :salary, :hire_date, :department_id)'
        );
        $stmt->execute($this->fields($d));
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $d): void
    {
        $stmt = $this->db->prepare(
            'UPDATE employees SET first_name = :first_name, last_name = :last_name, email = :email,
                    phone = :phone, job_title = :job_title, salary = :salary, hire_date = :hire_date,
                    department_id = :department_id
             WHERE id = :id'
        );
        $stmt->execute($this->fields($d) + ['id' => $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM employees WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }

    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM employees')->fetchColumn();
    }

    public function recent(int $limit = 5): array
    {
        $stmt = $this->db->prepare(
            'SELECT e.id, e.first_name, e.last_name, e.job_title, d.name AS department_name
             FROM employees e JOIN departments d ON d.id = e.department_id
             ORDER BY e.created_at DESC, e.id DESC LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    private function fields(array $d): array
    {
        return [
            'first_name'    => $d['first_name'],
            'last_name'     => $d['last_name'],
            'email'         => $d['email'],
            'phone'         => $d['phone'] !== '' ? $d['phone'] : null,
            'job_title'     => $d['job_title'],
            'salary'        => $d['salary'],
            'hire_date'     => $d['hire_date'],
            'department_id' => (int) $d['department_id'],
        ];
    }
}
