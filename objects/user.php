<?php
class User
{
    private $conn;
    private $table_name = "users";

    public $id_user;
    public $nama;
    public $email;
    public $username;
    public $password;
    public $created_at;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    function register()
    {
        $query = "INSERT INTO " . $this->table_name . " SET nama=:nama, email=:email, username=:username, password=:password";
        $stmt = $this->conn->prepare($query);

        // Hash password demi keamanan
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);

        $stmt->bindParam(":nama", $this->nama);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":password", $this->password);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    function login()
    {
        $query = "SELECT id_user, nama, email, username, password, created_at FROM " . $this->table_name . " WHERE username = :username LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $this->username);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($this->password, $row['password'])) {
                $this->id_user = $row['id_user'];
                $this->nama = $row['nama'];
                $this->email = $row['email'];
                $this->created_at = $row['created_at'];
                return true;
            }
        }
        return false;
    }

    function isUsernameOrEmailExists()
    {
        $query = "SELECT id_user FROM " . $this->table_name . " WHERE username = :username OR email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
}