<?php

class Connection {

    private $host = "localhost";
    private $username = "root";
    private $password = "";
    private $database = "sip";
    private $port = 3307;

    public $conn;

    public function connect() {

        $this->conn = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database,
             $this->port
        );

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }

        return $this->conn;
    }
}
?>