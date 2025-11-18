<?php


class LecturerModel { 
    private $conn;
    private $table_name = "lecturers";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAllLecturers() {
        $query = "SELECT * FROM " . $this->table_name;
        $result = $this->conn->query($query);
        if (!$result) return [];
        
        $lecturers = [];
        while ($row = $result->fetch_assoc()) {
            $lecturers[] = $row;
        }
        return $lecturers;
    }

    public function getLecturerById($id) {
        $id = $this->conn->real_escape_string($id);
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = '$id'";
        $result = $this->conn->query($query);
        return $result ? $result->fetch_assoc() : null;
    }

    public function addLecturer($name, $nidn, $phone, $join_date) {
        $name = $this->conn->real_escape_string($name);
        $nidn = $this->conn->real_escape_string($nidn);
        $phone = $this->conn->real_escape_string($phone);
        $join_date = $this->conn->real_escape_string($join_date);

        $query = "INSERT INTO " . $this->table_name . " (name, nidn, phone, join_date) VALUES ('$name', '$nidn', '$phone', '$join_date')";
        return $this->conn->query($query);
    }

    public function updateLecturer($id, $name, $nidn, $phone, $join_date) {
        $id = $this->conn->real_escape_string($id);
        $name = $this->conn->real_escape_string($name);
        $nidn = $this->conn->real_escape_string($nidn);
        $phone = $this->conn->real_escape_string($phone);
        $join_date = $this->conn->real_escape_string($join_date);

        $query = "UPDATE " . $this->table_name . " SET name='$name', nidn='$nidn', phone='$phone', join_date='$join_date' WHERE id='$id'";
        return $this->conn->query($query);
    }

    public function deleteLecturer($id) {
        $id = $this->conn->real_escape_string($id);
        $query = "DELETE FROM " . $this->table_name . " WHERE id = '$id'";
        return $this->conn->query($query);
    }
}
?>