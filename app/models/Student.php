<?php

class Student {

    // DB connection store hoga
    private $db;

    // Constructor me hi connection le liya
    public function __construct() {

        // Database class se connection
        $this->db = (new Database())->connect();
    }

    // Data fetch karne ka method
    public function all() {

        // Simple SELECT query
        return $this->db->query("SELECT * FROM students");
    }

    // Insert student
    public function create($name, $email) {

        // SQL injection safe prepared statement
        $stmt = $this->db->prepare("INSERT INTO students(name, email) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $email);

        return $stmt->execute();
    }

    // Delete student by ID
    public function delete($id) {

        return $this->db->query("DELETE FROM students WHERE id = $id");
    }
}
?>