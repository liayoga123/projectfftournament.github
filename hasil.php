<?php
include 'koneksi.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM hasil WHERE id_hasil = $id");
    header("Location: hasil.php");
    exit;
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pertandingan = intval($_POST['id_pertandingan']);
    $skor_a = intval($_POST['skor_tim_a']);
    $skor_b = intval($_POST['skor_tim_b']);

    // Check if result for this match already exists, if so delete it (to act as update/replace)
    mysqli_query($conn, "DELETE FROM hasil WHERE id_pertandingan = $id_pertandingan");

    mysqli_query($conn, "INSERT INTO hasil (id_pertandingan, skor_tim_a, skor_tim_b) VALUES ($id_pertandingan, $skor_a, $skor_b)");
    header("Location: hasil.php");
    exit;
}

// Fetch matches for dropdown
$match_result = mysqli_query($conn, "SELECT * FROM pertandingan ORDER BY tanggal DESC");
$match_options = [];
while ($m = mysqli_fetch_assoc($match_result)) {
    $match_options[] = $m;
}

// Fetch all results
$hasil_result = mysqli_query($conn, "
    SELECT hasil.*, pertandingan.tim_a, pertandingan.tim_b, pertandingan.tanggal 
    FROM hasil 
    JOIN pertandingan ON hasil.id_pertandingan = pertandingan.id_pertandingan 
    ORDER BY hasil.id_hasil DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Match - FF Tournament Manager</title>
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
            <li><a href="hasil.php" class="active"><i class="fas fa-trophy"></i> Hasil Match</a></li>
            <li><a href="leaderboard.php"><i class="fas fa-list-ol"></i> Klasemen</a></li>
            <li><a href="about.php"><i class="fas fa-info-circle"></i> Tentang</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <button class="mobile-toggle" id="mobile-toggle"><i class="fas fa-bars"></i></button>
            <h1>Hasil Match</h1>
        </div>

        <div class="form-container">
            <h3 style="margin-bottom: 20px; color: var(--ff-orange);">Input Hasil Match</h3>
            <form action="hasil.php" method="POST">
                
                <div class="form-group">
                    <label>Pilih Pertandingan</label>
                    <select name="id_pertandingan" class="form-control" required>
                        <option value="">Pilih Jadwal Match</option>
                        <?php foreach($match_options as $m): ?>
                            <option value="<?= $m['id_pertandingan'] ?>">
                                <?= htmlspecialchars($m['tim_a']) ?> VS <?= htmlspecialchars($m['tim_b']) ?> (<?= $m['tanggal'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div style="display: flex; gap: 20px;">
                    <div class="form-group" style="flex: 1;">
                        <label>Skor Tim A</label>
                        <input type="number" name="skor_tim_a" class="form-control" required min="0" placeholder="0">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label>Skor Tim B</label>
                        <input type="number" name="skor_tim_b" class="form-control" required min="0" placeholder="0">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Hasil</button>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tim A</th>
                        <th>Skor</th>
                        <th>Tim B</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($hasil_result)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['tim_a']) ?></td>
                        <td><strong><?= $row['skor_tim_a'] ?> - <?= $row['skor_tim_b'] ?></strong></td>
                        <td><?= htmlspecialchars($row['tim_b']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal']) ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="hasil.php?delete=<?= $row['id_hasil'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus hasil match ini?')"><i class="fas fa-trash"></i> Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($hasil_result) == 0): ?>
                    <tr><td colspan="6" style="text-align: center;">Belum ada hasil pertandingan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
