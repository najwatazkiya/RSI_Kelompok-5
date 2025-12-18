<?php include "views/template/sidebar.php"; ?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: #f6f6f9;
    }
    .main {
        flex: 1;
        margin-left: 250px;
        padding: 30px 40px;
        background-color: #f5f5f5;
    }

    .riwayat-container {
        padding: 30px;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 20px;
        margin-bottpm: 20px;
        border-bottom: 2px solid #ddd;
    }

    .header h1 {
        font-size: 32px;
        font-weight: 700;
        color: #2C5F8D;
    }

    .profile-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: #2C5F8D;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
        cursor: pointer;
    }

    .back {
        text-decoration: none;
        color: #555;
        font-size: 16px;
        margin-top: 30px;
        display: inline-block;
    }

    .riwayat-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 18px;
        box-shadow: 0px 4px 14px rgba(0,0,0,0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
        width: 90%;
        max-width: 1000px;
        margin: 15px auto;
    }

    .job-info {
        display: flex;
        flex-direction: column;
    }

    .posisi {
        font-size: 18px;
        font-weight: 600;
    }

    .perusahaan {
        font-size: 14px;
        color: #666;
        margin-top: 3px;
    }

    .status-box {
        padding: 8px 16px;
        font-size: 13px;
        font-weight: 500;
        border-radius: 6px;
        color: #fff;
    }

    .diterima {
        background: #28a745;
    }

    .ditolak {
        background: #dc3545;
    }

    .lamaran-pesan {
        font-style: italic;
        font-size: 14px;
        margin-top: 6px;
        color: #444;
    }

    .diterima-msg {
        color: #28a745;
    }

    .ditolak-msg {
        color: #dc3545;
    }

    .empty {
        text-align: center;
        margin-top: 40px;
        font-size: 16px;
        color: #777;
    }
</style>

<div class="main">
    <div class="header">
        <h1>Riwayat Lamaran</h1>
        <a href="index.php?page=profil" class="profile-wrapper">
            <img src="<?= $_SESSION['photo'] ?? 'default.png' ?>" class="profile-icon">
        </a>
    </div>

    <div class="riwayat-container">
        <?php if (count($data) == 0): ?>
            <div class="empty">Belum ada riwayat lamaran.</div>
        <?php endif; ?>

        <?php foreach($data as $row): ?>
            <div class="riwayat-card">

                <div class="job-info">
                    <div class="posisi"><?= $row['posisi'] ?></div>
                    <div class="perusahaan"><?= $row['perusahaan'] ?></div>

                    <?php if ($row['status'] === "diterima"): ?>
                        <div class="lamaran-pesan diterima-msg">*Silahkan cek email Anda untuk informasi selanjutnya*</div>
                    <?php else: ?>
                        <div class="lamaran-pesan ditolak-msg">*Terima kasih telah melamar*</div>
                    <?php endif; ?>
                </div>

                <?php if ($row['status'] === "diterima"): ?>
                    <div class="status-box diterima">Diterima ✔</div>
                <?php else: ?>
                    <div class="status-box ditolak">Ditolak ✖</div>
                <?php endif; ?>

            </div>
        <?php endforeach; ?>

    </div>
</div>
