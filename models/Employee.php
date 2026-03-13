<?php
require_once __DIR__ . '/../config/database.php';

class Employee
{
    private $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT e.*, d.department_name, p.position_name
                FROM employees e
                LEFT JOIN departments d ON e.department_id = d.department_id
                LEFT JOIN positions p ON e.position_id = p.position_id";

        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function search(string $keyword): array
    {
        $sql = "SELECT e.*, d.department_name, p.position_name
                FROM employees e
                LEFT JOIN departments d ON e.department_id = d.department_id
                LEFT JOIN positions p ON e.position_id = p.position_id
                WHERE e.employee_code LIKE :keyword
                OR e.full_name LIKE :keyword
                OR e.phone LIKE :keyword
                OR e.email LIKE :keyword";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':keyword' => "%$keyword%"]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id): ?array
    {
        $sql = "SELECT * FROM employees WHERE id = :id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);

        $employee = $stmt->fetch(PDO::FETCH_ASSOC);

        return $employee ?: null;
    }

    public function create(array $data): bool
    {
        $sql = "INSERT INTO employees
        (employee_code, full_name, date_of_birth, gender, phone, email, address, department_id, position_id, hire_date, salary, status)
        VALUES
        (:employee_code, :full_name, :date_of_birth, :gender, :phone, :email, :address, :department_id, :position_id, :hire_date, :salary, :status)";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute($data);
    }

    public function update($id, array $data): bool
    {
        $sql = "UPDATE employees SET
                employee_code = :employee_code,
                full_name = :full_name,
                date_of_birth = :date_of_birth,
                gender = :gender,
                phone = :phone,
                email = :email,
                address = :address,
                department_id = :department_id,
                position_id = :position_id,
                hire_date = :hire_date,
                salary = :salary,
                status = :status
                WHERE id = :id";

        $data['id'] = $id;

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute($data);
    }

    public function delete($id): bool
    {
        $sql = "DELETE FROM employees WHERE id = :id";

        $stmt = $this->conn->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}