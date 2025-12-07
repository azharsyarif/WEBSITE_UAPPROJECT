<?php
require_once __DIR__ . "/../Config/database.php";

class UserModel {
    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }



    public function getUserByUsername($username) {
        $stmt = $this->conn->prepare("SELECT * FROM msuser WHERE UserName = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function createUser($username, $password)
    {
        $sql = "INSERT INTO msuser (UsesrName, UserPassword) VALUES ($1, $2)";
        
        $result = pg_query_params($this->conn, $sql, [
            $username,
            $password
        ]);

        if (!$result) {
            throw new Exception("Failed to insert user: " . pg_last_error($this->conn));
        }

        return true;
    }

}
