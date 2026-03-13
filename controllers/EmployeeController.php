<?php

require_once __DIR__ . '/../models/Employee.php';
require_once __DIR__ . '/../models/Department.php';
require_once __DIR__ . '/../models/Position.php';



class EmployeeController
{
    private $employeeModel;
    private $departmentModel;
    private $positionModel;

    public function __construct()
    {
        $this->employeeModel = new Employee();
        $this->departmentModel = new Department();
        $this->positionModel = new Position();
    }

    public function index()
    {
        $keyword = $_GET['keyword'] ?? '';

        if ($keyword) {
            $employees = $this->employeeModel->search($keyword);
        } else {
            $employees = $this->employeeModel->getAll();
        }

        require 'views/layout/header.php';
        require 'views/employee/list.php';
        require 'views/layout/footer.php';
    }

    public function create()
    {
        $departments = $this->departmentModel->getAll();
        $positions = $this->positionModel->getAll();

        require 'views/layout/header.php';
        require 'views/employee/add.php';
        require 'views/layout/footer.php';
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $data = [
            'employee_code' => trim($_POST['employee_code'] ?? ''),
            'full_name' => trim($_POST['full_name'] ?? ''),
            'date_of_birth' => $_POST['date_of_birth'] ?? '',
            'gender' => $_POST['gender'] ?? '',
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'department_id' => $_POST['department_id'] ?? null,
            'position_id' => $_POST['position_id'] ?? null,
            'hire_date' => $_POST['hire_date'] ?? '',
            'salary' => $_POST['salary'] ?? 0,
            'status' => $_POST['status'] ?? 'active'
        ];

        $errors = $this->validate($data);

        if (!empty($errors)) {

            $departments = $this->departmentModel->getAll();
            $positions = $this->positionModel->getAll();

            require 'views/layout/header.php';
            require 'views/employee/add.php';
            require 'views/layout/footer.php';
            return;
        }

        $result = $this->employeeModel->create($data);

        if ($result) {
            header('Location: index.php');
        } else {
            echo "Lỗi khi thêm nhân viên";
        }

        exit;
    }

    public function show()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $employee = $this->employeeModel->findById($id);

        require 'views/layout/header.php';
        require 'views/employee/detail.php';
        require 'views/layout/footer.php';
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $employee = $this->employeeModel->findById($id);

        $departments = $this->departmentModel->getAll();
        $positions = $this->positionModel->getAll();

        require 'views/layout/header.php';
        require 'views/employee/edit.php';
        require 'views/layout/footer.php';
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php');
            exit;
        }

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header('Location: index.php');
            exit;
        }

        $data = [
            'employee_code' => trim($_POST['employee_code'] ?? ''),
            'full_name' => trim($_POST['full_name'] ?? ''),
            'date_of_birth' => $_POST['date_of_birth'] ?? '',
            'gender' => $_POST['gender'] ?? '',
            'phone' => trim($_POST['phone'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'address' => trim($_POST['address'] ?? ''),
            'department_id' => $_POST['department_id'] ?? null,
            'position_id' => $_POST['position_id'] ?? null,
            'hire_date' => $_POST['hire_date'] ?? '',
            'salary' => $_POST['salary'] ?? 0,
            'status' => $_POST['status'] ?? ''
        ];

        $errors = $this->validate($data);

        if (!empty($errors)) {

            $employee = array_merge(['id' => $id], $data);
            $departments = $this->departmentModel->getAll();
            $positions = $this->positionModel->getAll();

            require 'views/layout/header.php';
            require 'views/employee/edit.php';
            require 'views/layout/footer.php';
            return;
        }

        $result = $this->employeeModel->update($id, $data);

        if ($result) {
            header('Location: index.php');
        } else {
            echo "Cập nhật thất bại";
        }

        exit;
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;

        if ($id) {
            $this->employeeModel->delete($id);
        }

        header('Location: index.php');
        exit;
    }

    private function validate($data)
    {
        $errors = [];

        if ($data['employee_code'] == '') {
            $errors[] = "Mã nhân viên không được để trống";
        }

        if ($data['full_name'] == '') {
            $errors[] = "Họ tên không được để trống";
        }

        if ($data['email'] && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Email không hợp lệ";
        }

        if ($data['salary'] && !is_numeric($data['salary'])) {
            $errors[] = "Lương phải là số";
        }

        return $errors;
    }
}