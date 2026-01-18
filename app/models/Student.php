<?php
class Student {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function all() {
        return $this->conn
            ->query("SELECT * FROM students")
            ->fetch_all(MYSQLI_ASSOC);
    }

    public function find($id) {
        return $this->conn
            ->query("SELECT * FROM students WHERE id=$id")
            ->fetch_assoc();
    }

    public function create($name, $email, $course) {
        $this->conn->query(
            "INSERT INTO students (name,email,course)
             VALUES ('$name','$email','$course')"
        );
    }

    public function update($id, $name, $email, $course) {
        $this->conn->query(
            "UPDATE students SET
             name='$name', email='$email', course='$course'
             WHERE id=$id"
        );
    }

    public function delete($id) {
        $this->conn->query("DELETE FROM students WHERE id=$id");
    }
}
