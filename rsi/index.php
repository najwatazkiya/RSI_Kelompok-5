<?php
session_start();

// ==================== DATABASE ====================
require_once "config/database.php";
$db = new Database();
$conn = $db->connect();

// ==================== AUTH ====================
require_once "controllers/AuthController.php";
$auth = new AuthController($conn); // pastikan konstruktor menerima $conn


if (isset($_GET["page"])) {
    if ($_GET["page"] == "register_action") {
        $auth->register();
        exit;
    }

    if ($_GET["page"] == "login_action") {
        $auth->login();
        exit;
    }

    if ($_GET["page"] == "logout") {
        $auth->logout();
        exit;
    }
}

// ==================== ROUTING ====================
$page = $_GET['page'] ?? 'dashboard';

switch ($page) {

    case "login":
        require "views/login.php";
        break;

    case "register":
        require "views/register.php";
        break;

    case "detail-lowongan":
        require "controllers/lowongan/DetailLowonganController.php";
        (new DetailLowonganController($conn))->index();
        break;

    case "tambah-lamaran":
        require "controllers/lamaran/TambahLamaranController.php";
        (new TambahLamaranController($conn))->form();
        break;

    case "store-lamaran":
        require "controllers/lamaran/TambahLamaranController.php";
        (new TambahLamaranController($conn))->store();
        break;

    case "detail-lamaran":
        require "controllers/LamaranController.php";
        (new LamaranController($conn))->detail();
        break;

    case "edit-lamaran":
        require "controllers/lamaran/UpdateLamaranController.php";
        (new UpdateLamaranController($conn))->edit();
        break;

    case "update-lamaran":
        require "controllers/LamaranController.php";
        (new LamaranController($conn))->update();
        break;

    case 'hapus-lamaran':
        require "controllers/lamaran/HapusLamaranController.php";
        (new HapusLamaranController($conn))->index();
        break;

    case "cari-lowongan":
        require "controllers/lowongan/CariLowonganController.php";
        (new CariLowonganController($conn))->index();
        break;

    case "profil":
        require "controllers/ProfileController.php";
        (new ProfileController($conn))->index();
        break;

    case "update-lamaran":
        require "controllers/lamaran/UpdateLamaranController.php";
        (new UpdateLamaranController($conn))->update();
        break;

    case "riwayat-lamaran":
        require "controllers/lamaran/RiwayatLamaranController.php";
        (new RiwayatLamaranController())->index();
        break;

    case "update-status-lamaran":
        require "controllers/lamaran/StatusLamaranController.php";
        (new StatusLamaranController())->update();
        break;

    case "update-photo":
        require "controllers/ProfileController.php";
        (new ProfileController($conn))->updatePhoto();

    // Perusahaan

    case "company-dashboard":
        require "controllers/DashboardController.php";
        (new DashboardController($conn))->idx();
        break; 

    case "company-lowongan":
        require "controllers/LowonganController.php";
        (new LowonganController($conn))->index();
        break;

    case "company-pelamar":
        require "controllers/PelamarController.php";
        (new PelamarController($conn))->index();
        break;

    case 'daftar-lowongan':
        require "controllers/LowonganController.php";
        (new LowonganController($conn)) ->daftar();
        break;

    case 'tambah-lowongan':
        require "views/lowongan/tambah.php";
        break;


    case 'store-lowongan':
        require "controllers/LowonganController.php";
        (new LowonganController($conn)) ->store();
        break;

    case "detail-lowongan-prs":
        require "controllers/LowonganController.php";
        (new LowonganController($conn)) ->detail();
        break;

    case "edit-lowongan":
        require "controllers/LowonganController.php";
        (new LowonganController($conn))->edit();
        break;

    case "update-lowongan":
        require "controllers/LowonganController.php";
        (new LowonganController($conn))->update();
        break;

    case "hapus-lowongan":
        require "controllers/LowonganController.php";
        (new LowonganController($conn))->delete();
        break;

    case "detail-pelamar":
        require "controllers/PelamarController.php";
        (new PelamarController($conn))->detail($_GET['id']);
        break;

    case "update-status":
        require "controllers/PelamarController.php";
        (new PelamarController($conn))->updateStatus($_GET['id'], $_GET['status']);
        break;


    default:
        require "controllers/DashboardController.php";
        (new DashboardController($conn))->index();
}
