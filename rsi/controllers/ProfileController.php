<?php
require_once "models/User.php";
require_once "config/database.php";

class ProfileController {
    private $user;
    private $conn;

    public function __construct($conn) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->conn = $conn;
        $this->user = new User($conn);
    }

    // ====================
    // TAMPILKAN PROFILE
    // ====================
    public function index() {
        if (!isset($_SESSION["user_id"])) {
            header("Location: index.php?page=login");
            exit;
        }

        $user = $this->user->getById($_SESSION['user_id']);

        if ($user['role'] === 'pelamar') {
            include "views/profil.php";
        } 
        else if ($user['role'] === 'perusahaan') {
            include "views/profil_prs.php";
        } 
    }

    // ====================
    // UPDATE FOTO & DATA
    // ====================
    public function updatePhoto() {
        if (!isset($_SESSION["user_id"])) {
            header("Location: index.php?page=login");
            exit;
        }

        $user_id = $_SESSION['user_id'];

        if (!empty($_FILES['photo']['name'])) {
            $filename = time() . "_" . $_FILES['photo']['name'];
            $filepath = "assets/uploads/" . $filename;

            // Upload file
            move_uploaded_file($_FILES['photo']['tmp_name'], $filepath);

            // Update ke database
            $this->user->updatePhoto($user_id, $filepath);

            // Update session
            $_SESSION['photo'] = $filepath;
        }

        header("Location: index.php?page=profil");
        exit;
    }
}
