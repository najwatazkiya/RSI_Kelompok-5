<?php
class User {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register($nama, $email, $password, $role) {
        $query = "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssss", $nama, $email, $password, $role);

        return $stmt->execute();
    }

    public function login($email) {
        $query = "SELECT * FROM users WHERE email = ? LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function getById($user_id) {
        $query = "SELECT * FROM users WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $user_id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function updatePhoto($user_id, $filename) {
        $query = "UPDATE users SET photo = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("si", $filename, $user_id);
        return $stmt->execute();
    }

    public function update($user_id, $data) {

        $fields = [];
        $values = [];

        foreach ($data as $key => $value) {
            $fields[] = "$key = ?";
            $values[] = $value;
        }

        $types = str_repeat("s", count($values)) . "i";

        $values[] = $user_id;
        $setClause = implode(", ", $fields);

        $query = "UPDATE users SET $setClause WHERE id = ?";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param($types, ...$values);

        return $stmt->execute();
    }

    public function getPhotoByUser($id_user)
    {
        $query = "SELECT photo FROM users WHERE id = ? LIMIT 1";

        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id_user);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

}
