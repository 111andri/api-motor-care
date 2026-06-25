<?php
class Database
{
    private $host = "MYSQL1002.site4now.net";
    private $db_name = "db_acb27b_motor";
    private $username = "acb27b_motor";
    private $password = "andri110602";
    public $conn;

    public function getConnection()
    {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch (PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}