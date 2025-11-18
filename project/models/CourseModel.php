<?php
// File: models/CourseModel.php

class CourseModel {
    private $conn;
    private $table_name = "courses";
    private $rel_table = "lecturer_courses";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllCourses() {
        $query = "
            SELECT 
                c.id, c.course_name, c.course_code, c.credits, 
                GROUP_CONCAT(l.name SEPARATOR ', ') as lecturer_names
            FROM 
                " . $this->table_name . " c
            LEFT JOIN 
                " . $this->rel_table . " lc ON c.id = lc.course_id
            LEFT JOIN 
                lecturers l ON lc.lecturer_id = l.id
            GROUP BY 
                c.id
            ORDER BY 
                c.course_name ASC";
        
        $result = $this->conn->query($query);
        if (!$result) return [];
        
        $courses = [];
        while ($row = $result->fetch_assoc()) {
            $courses[] = $row;
        }
        return $courses;
    }

    public function getCourseById($id) {
        $id = $this->conn->real_escape_string($id);
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = '$id'";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_assoc() : null;
    }

    public function addCourse($course_name, $course_code, $credits) {
        $course_name = $this->conn->real_escape_string($course_name);
        $course_code = $this->conn->real_escape_string($course_code);
        $credits = $this->conn->real_escape_string($credits);

        $query = "INSERT INTO " . $this->table_name . " (course_name, course_code, credits) VALUES ('$course_name', '$course_code', '$credits')";
        return $this->conn->query($query);
    }

    public function updateCourse($id, $course_name, $course_code, $credits) {
        $id = $this->conn->real_escape_string($id);
        $course_name = $this->conn->real_escape_string($course_name);
        $course_code = $this->conn->real_escape_string($course_code);
        $credits = $this->conn->real_escape_string($credits);

        $query = "UPDATE " . $this->table_name . " SET course_name='$course_name', course_code='$course_code', credits='$credits' WHERE id='$id'";
        return $this->conn->query($query);
    }

    public function deleteCourse($id) {
        $id = $this->conn->real_escape_string($id);
        $query = "DELETE FROM " . $this->table_name . " WHERE id = '$id'";
        return $this->conn->query($query);
    }
}
?>