<?php

class Database {

    // Database credentials
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "student_mvc";

    // Connection return karta hai
    public function connect() {

        // MySQLi connection create
        return new mysqli($this->host, $this->user, $this->pass, $this->db);
    }
}
?>