<?php include "views/template/sidebar_prs.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Dashboard Perusahaan - Lokerin</title>

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; background-color: #f5f5f5; }
        .main { flex: 1; margin-left: 250px; padding: 30px 40px; }

        .header { display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 30px; padding-bottom: 20px; border-bottom: 2px solid #ddd; }

        .header h1 { font-size: 32px; font-weight: 700; color: #2C5F8D; }

        .cards-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            color : #595959ff;
        }

        .profile-icon {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background-color: #2C5F8D;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
            border : 1px solid #000;
        }

        .pelamar-card {
            text-align: center;
            background: white;
            border-radius: 15px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .pelamar-photo {
            width: 110px; height: 110px; border-radius: 50%;
            object-fit: cover; margin: auto; margin-bottom: 10px;
        }
        .pelamar-name { font-size: 16px; font-weight: 600; margin-bottom: 4px; }
        .pelamar-posisi { font-size: 14px; color: #888; }

        .detail-btn {
            display: block; background-color: #2C5F8D;
            padding: 10px 20px; text-align: center;
            color: white; border-radius: 8px;
            text-decoration: none; margin-top: 12px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 50px; /* Membuat bulat lonjong */
            font-size: 12px;
            font-weight: 600;
            color: white;
            margin-top: 6px;
        }
        .status-diterima {
            background-color: #28a745; /* hijau */
        }
        .status-ditolak {
            background-color: #dc3545; /* merah */
        }

    </style>
</head>

<body>

<div class="main">

    <div class="header">
        <h1>Data Pelamar</h1>
            <?php
    // Path foto dengan fallback
    $profile_photo = !empty($company['photo']) 
        ? $company['photo'] 
        : 'assets/uploads/default-profile.png';
    ?>

    <a href="index.php?page=profil">
        <?php if (!empty($company['photo'])): ?>
            <img src="<?= htmlspecialchars($profile_photo) ?>" 
                 class="profile-icon" 
                 alt="Foto Profil"
                 style="width: 65px; height: 65px; border-radius: 50%; object-fit: cover;">
        <?php else: ?>
            <div class="profile-icon">
                <?= strtoupper(substr($company['nama'] ?? 'U', 0, 1)) ?>
            </div>
        <?php endif; ?>
    </a>
    </div>

    <!-- ======================= -->
    <!-- SECTION 1: MENUNGGU -->
    <!-- ======================= -->
    <h2 class="section-title">Sedang Diproses</h2>

    <div class="cards-container">
        <?php if (!empty($pelamar_menunggu)): ?>
            <?php foreach ($pelamar_menunggu as $p): ?>
                <div class="pelamar-card">
                    <img src="<?= $p['photo'] ?>" class="pelamar-photo">
                    <div class="pelamar-name"><?= htmlspecialchars($p['nama']) ?></div>
                    <div class="pelamar-posisi"><?= $p['posisi'] ?></div>

                    <a href="index.php?page=detail-pelamar&id=<?= $p['id_lamaran'] ?>" class="detail-btn">
                        Detail
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Tidak ada pelamar menunggu.</p>
        <?php endif; ?>
    </div>

    <!-- ======================= -->
    <!-- SECTION 2: SUDAH DIPROSES -->
    <!-- ======================= -->
    <h2 class="section-title">Sudah Diproses</h2>

    <div class="cards-container">
        <?php if (!empty($pelamar_selesai)): ?>
            <?php foreach ($pelamar_selesai as $p): ?>
                <div class="pelamar-card">
                    <img src="<?= $p['photo'] ?>" class="pelamar-photo">
                    <div class="pelamar-name"><?= $p['nama'] ?></div>
                    <div class="pelamar-posisi">
                        <?= $p['posisi'] ?> <br>
                        <span class="status-badge <?= $p['status']=='diterima' ? 'status-diterima' : 'status-ditolak' ?>">
                            <?= ucfirst($p['status']) ?>
                        </span>
                    </div>

                    <a href="index.php?page=detail-pelamar&id=<?= $p['id_lamaran'] ?>" class="detail-btn">
                        Detail
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Tidak ada pelamar yang sudah diproses.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
