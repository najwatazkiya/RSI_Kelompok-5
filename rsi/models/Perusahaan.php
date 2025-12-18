<?php

class Perusahaan {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    public function getByUserId($user_id) {
        $q = $this->conn->prepare("SELECT * FROM perusahaan WHERE id_user = ?");
        $q->bind_param("i", $user_id);
        $q->execute();
        return $q->get_result()->fetch_assoc();
    }

}
