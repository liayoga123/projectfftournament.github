<?php
include 'koneksi.php';

// Get all teams
$tim_query = mysqli_query($conn, "SELECT nama_tim FROM tim");
$standings = [];
while ($t = mysqli_fetch_assoc($tim_query)) {
    $standings[$t['nama_tim']] = [
        'nama' => $t['nama_tim'],
        'main' => 0,
        'menang' => 0,
        'seri' => 0,
        'kalah' => 0,
        'poin' => 0
    ];
}

// Get all results
$hasil_query = mysqli_query($conn, "
    SELECT hasil.skor_tim_a, hasil.skor_tim_b, pertandingan.tim_a, pertandingan.tim_b 
    FROM hasil 
    JOIN pertandingan ON hasil.id_pertandingan = pertandingan.id_pertandingan
");

while ($h = mysqli_fetch_assoc($hasil_query)) {
    $timA = $h['tim_a'];
    $timB = $h['tim_b'];
    $skorA = $h['skor_tim_a'];
    $skorB = $h['skor_tim_b'];

    if (isset($standings[$timA]) && isset($standings[$timB])) {
        $standings[$timA]['main']++;
        $standings[$timB]['main']++;

        if ($skorA > $skorB) {
            $standings[$timA]['menang']++;
            $standings[$timA]['poin'] += 3;
            $standings[$timB]['kalah']++;
        } elseif ($skorA < $skorB) {
            $standings[$timB]['menang']++;
            $standings[$timB]['poin'] += 3;
            $standings[$timA]['kalah']++;
        } else {
            $standings[$timA]['seri']++;
            $standings[$timB]['seri']++;
            $standings[$timA]['poin'] += 1;
            $standings[$timB]['poin'] += 1;
        }
    }
}

// Sort standings by poin descending
usort($standings, function($a, $b) {
    return $b['poin'] - $a['poin'];
});

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Klasemen - FF Tournament Manager</title>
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
            <li><a href="leaderboard.php" class="active"><i class="fas fa-list-ol"></i> Klasemen</a></li>
            <li><a href="about.php"><i class="fas fa-info-circle"></i> Tentang</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <button class="mobile-toggle" id="mobile-toggle"><i class="fas fa-bars"></i></button>
            <h1>Klasemen Tim</h1>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Peringkat</th>
                        <th>Nama Tim</th>
                        <th>Main</th>
                        <th>Menang</th>
                        <th>Seri</th>
                        <th>Kalah</th>
                        <th>Poin</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    foreach($standings as $s): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($s['nama']) ?></td>
                        <td><?= $s['main'] ?></td>
                        <td><?= $s['menang'] ?></td>
                        <td><?= $s['seri'] ?></td>
                        <td><?= $s['kalah'] ?></td>
                        <td><strong style="color: var(--ff-orange); font-size: 1.1em;"><?= $s['poin'] ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($standings)): ?>
                    <tr><td colspan="7" style="text-align: center;">Belum ada tim terdaftar.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
