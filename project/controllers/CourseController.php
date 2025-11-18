<?php

class CourseController {
    private $model;

    public function __construct($db) {
        $this->model = new CourseModel($db);
    }

    public function index() {
        $courses = $this->model->getAllCourses();
        require 'views/courses/index.php'; 
    }

    public function create() {
        require 'views/courses/create.php';
    }

    public function store() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $course_name = $_POST['course_name'] ?? '';
            $course_code = $_POST['course_code'] ?? '';
            $credits = $_POST['credits'] ?? '';

            if ($this->model->addCourse($course_name, $course_code, $credits)) {
                header("Location: index.php?route=courses"); 
                exit();
            } else {
                echo "Error saat menyimpan data mata kuliah.";
            }
        }
    }

    public function edit() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header("Location: index.php?route=courses");
            exit();
        }
        $course = $this->model->getCourseById($id); 
        if (!$course) {
            header("Location: index.php?route=courses");
            exit();
        }
        require 'views/courses/edit.php'; 
    }

    public function update() {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST["id"] ?? null;
            $course_name = $_POST['course_name'] ?? '';
            $course_code = $_POST['course_code'] ?? '';
            $credits = $_POST['credits'] ?? '';

            if ($this->model->updateCourse($id, $course_name, $course_code, $credits)) {
                header("Location: index.php?route=courses");
                exit();
            } else {
                echo "Error saat memperbarui data mata kuliah.";
            }
        }
    }

    public function delete() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->model->deleteCourse($id);
        }
        header("Location: index.php?route=courses");
        exit();
    }
}
?>