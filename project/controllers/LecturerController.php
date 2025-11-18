<?php


class LecturerController { 
    private $model;

    public function __construct($db) {
        if (!class_exists('LecturerModel')) {
        }
        $this->model = new LecturerModel($db);
    }

    public function index() {
        $lecturers = $this->model->getAllLecturers();
        require 'views/lecturers/index.php'; 
    }

    public function create() {
        require 'views/lecturers/create.php';
    }

    public function store() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $_POST['name'] ?? '';
            $nidn = $_POST['nidn'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $join_date = $_POST['join_date'] ?? '';

            if ($this->model->addLecturer($name, $nidn, $phone, $join_date)) {
                header("Location: index.php?route=lecturers");
                exit();
            } else {
                echo "Error saat menyimpan data.";
            }
        }
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: index.php?route=lecturers");
            exit();
        }
        $lecturer = $this->model->getLecturerById($id);
        if (!$lecturer) {
            header("Location: index.php?route=lecturers");
            exit();
        }
        require 'views/lecturers/edit.php';
    }

    public function update() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST["id"] ?? null;
            $name = $_POST['name'] ?? '';
            $nidn = $_POST['nidn'] ?? '';
            $phone = $_POST['phone'] ?? '';
            $join_date = $_POST['join_date'] ?? '';

            if ($this->model->updateLecturer($id, $name, $nidn, $phone, $join_date)) {
                header("Location: index.php?route=lecturers");
                exit();
            } else {
                echo "Error saat memperbarui data.";
            }
        }
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->model->deleteLecturer($id);
        }
        header("Location: index.php?route=lecturers");
        exit();
    }
}
?>