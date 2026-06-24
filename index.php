<?php
include 'koneksi.php';

// Get counts
$count_tim = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM tim"))['total'];
$count_pemain = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pemain"))['total'];
$count_pertandingan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM pertandingan"))['total'];

// Get recent teams
$recent_teams = mysqli_query($conn, "SELECT * FROM tim ORDER BY id_tim DESC LIMIT 5");

// Get recent players
$recent_players = mysqli_query($conn, "
    SELECT pemain.*, tim.nama_tim 
    FROM pemain 
    LEFT JOIN tim ON pemain.id_tim = tim.id_tim 
    ORDER BY id_pemain DESC LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FF Tournament Manager - Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <!-- Sidebar -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>FFTM</h2>
        </div>
        <ul class="nav-links">
            <li><a href="index.php" class="active"><i class="fas fa-home"></i> Beranda</a></li>
            <li><a href="tim.php"><i class="fas fa-shield-alt"></i> Data Tim</a></li>
            <li><a href="pemain.php"><i class="fas fa-users"></i> Data Pemain</a></li>
            <li><a href="pertandingan.php"><i class="fas fa-calendar-alt"></i> Jadwal</a></li>
            <li><a href="hasil.php"><i class="fas fa-trophy"></i> Hasil Match</a></li>
            <li><a href="leaderboard.php"><i class="fas fa-list-ol"></i> Klasemen</a></li>
            <li><a href="about.php"><i class="fas fa-info-circle"></i> Tentang</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header" style="justify-content: flex-start; gap: 20px; border-bottom: 2px solid var(--border-color); padding-bottom: 20px;">
            <button class="mobile-toggle" id="mobile-toggle" style="margin-top: -50px;"><i class="fas fa-bars"></i></button>
            <div style="display: flex; flex-direction: column; align-items: flex-start;">
                <img src="images/logo.png" alt="Esports Logo" style="width: 80px; height: 80px; border-radius: 15px; object-fit: cover; box-shadow: 0 0 20px rgba(0, 210, 255, 0.4); margin-bottom: 10px;">
                <h1 style="margin: 0; font-size: 2.8rem; line-height: 1;">Dashboard Esports</h1>
            </div>
        </div>

        <div class="dashboard-cards">
            <div class="card">
                <div class="card-info">
                    <h3>Total Tim</h3>
                    <p><?= $count_tim ?></p>
                </div>
                <div class="card-icon"><i class="fas fa-shield-alt"></i></div>
            </div>
            <div class="card">
                <div class="card-info">
                    <h3>Total Pemain</h3>
                    <p><?= $count_pemain ?></p>
                </div>
                <div class="card-icon"><i class="fas fa-users"></i></div>
            </div>
            <div class="card">
                <div class="card-info">
                    <h3>Total Pertandingan</h3>
                    <p><?= $count_pertandingan ?></p>
                </div>
                <div class="card-icon"><i class="fas fa-calendar-check"></i></div>
            </div>
        </div>
        
        <div class="table-container" style="padding: 20px; margin-bottom: 30px;">
            <h2 style="margin-bottom: 15px; color: var(--ff-orange);">Selamat Datang di Sistem Manajemen Turnamen Free Fire</h2>
            <p style="color: var(--text-secondary); line-height: 1.6;">
                Kelola turnamen Free Fire dengan mudah. Anda dapat menambahkan tim, mendaftarkan pemain, mengatur jadwal pertandingan, dan secara otomatis melihat pembaruan klasemen tim.
            </p>
        </div>

        <!-- FORM TAMBAH TIM DI DASHBOARD -->
        <div class="form-container">
            <h3 style="margin-bottom: 20px; color: var(--ff-orange);"><i class="fas fa-plus-circle"></i> Tambah Tim Baru Cepat</h3>
            <form action="tim.php" method="POST" style="display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap;">
                <input type="hidden" name="redirect" value="index.php">
                <div class="form-group" style="flex: 1; min-width: 200px; margin-bottom: 0;">
                    <label>Nama Tim</label>
                    <input type="text" name="nama_tim" class="form-control" required placeholder="Masukkan nama tim">
                </div>
                <div class="form-group" style="flex: 1; min-width: 200px; margin-bottom: 0;">
                    <label>Manager</label>
                    <input type="text" name="manager" class="form-control" required placeholder="Masukkan nama manager">
                </div>
                <button type="submit" class="btn btn-primary" style="height: 44px;">
                    <i class="fas fa-save"></i> Tambah Tim
                </button>
            </form>
        </div>

        <div class="table-container">
            <div style="padding: 15px 20px; border-bottom: 1px solid var(--border-color);">
                <h3 style="color: var(--text-primary);">Daftar Tim Terbaru</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tim</th>
                        <th>Manager</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($recent_teams)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_tim']) ?></td>
                        <td><?= htmlspecialchars($row['manager']) ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($recent_teams) == 0): ?>
                    <tr><td colspan="3" style="text-align: center;">Belum ada data tim.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="table-container" style="margin-top: 30px;">
            <div style="padding: 15px 20px; border-bottom: 1px solid var(--border-color);">
                <h3 style="color: var(--text-primary);">Daftar Pemain Terbaru</h3>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nickname</th>
                        <th>Role</th>
                        <th>Tim</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($recent_players)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nickname']) ?></td>
                        <td><?= htmlspecialchars($row['role_pemain']) ?></td>
                        <td><?= htmlspecialchars($row['nama_tim'] ?? 'Tidak Ada Tim') ?></td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($recent_players) == 0): ?>
                    <tr><td colspan="4" style="text-align: center;">Belum ada data pemain.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
