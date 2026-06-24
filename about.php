<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang - FF Tournament Manager</title>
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
            <li><a href="index.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li><a href="tim.php"><i class="fas fa-shield-alt"></i> Data Tim</a></li>
            <li><a href="pemain.php"><i class="fas fa-users"></i> Data Pemain</a></li>
            <li><a href="pertandingan.php"><i class="fas fa-calendar-alt"></i> Jadwal</a></li>
            <li><a href="hasil.php"><i class="fas fa-trophy"></i> Hasil Match</a></li>
            <li><a href="leaderboard.php"><i class="fas fa-list-ol"></i> Klasemen</a></li>
            <li><a href="about.php" class="active"><i class="fas fa-info-circle"></i> Tentang</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <button class="mobile-toggle" id="mobile-toggle"><i class="fas fa-bars"></i></button>
            <h1>Tentang Aplikasi</h1>
        </div>

        <div class="form-container" style="text-align: center; padding: 40px 20px;">
            <i class="fas fa-gamepad" style="font-size: 5rem; color: var(--ff-orange); margin-bottom: 20px;"></i>
            <h2 style="color: white; margin-bottom: 10px;">FF Tournament Manager</h2>
            <p style="color: var(--text-secondary); max-width: 600px; margin: 0 auto; line-height: 1.6;">
                Aplikasi ini dirancang khusus untuk memudahkan pengurus turnamen esports, khususnya game Free Fire.
                Dilengkapi dengan fitur manajemen tim, pemain, penjadwalan, hingga klasemen otomatis berdasarkan poin kemenangan. <br><br>
                <strong>Versi: PHP & MySQL Edition</strong>
            </p>
        </div>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
