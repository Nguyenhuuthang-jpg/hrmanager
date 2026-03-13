<?php
require_once __DIR__ . '/../config/database.php';



class Department
{
    private ?PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM departments";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }
}