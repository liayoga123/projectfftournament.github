<?php
include 'koneksi.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Hapus hasil pertandingan terkait terlebih dahulu untuk mencegah Error #1451
    mysqli_query($conn, "DELETE FROM hasil WHERE id_pertandingan = $id");
    // Baru hapus pertandingannya
    mysqli_query($conn, "DELETE FROM pertandingan WHERE id_pertandingan = $id");
    header("Location: pertandingan.php");
    exit;
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id_pertandingan']) ? intval($_POST['id_pertandingan']) : 0;
    $tim_a = mysqli_real_escape_string($conn, $_POST['tim_a']);
    $tim_b = mysqli_real_escape_string($conn, $_POST['tim_b']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);

    if ($tim_a === $tim_b) {
        $error = "Tim A dan Tim B tidak boleh sama!";
    } else {
        if ($id > 0) {
            mysqli_query($conn, "UPDATE pertandingan SET tim_a='$tim_a', tim_b='$tim_b', tanggal='$tanggal' WHERE id_pertandingan=$id");
        } else {
            mysqli_query($conn, "INSERT INTO pertandingan (tim_a, tim_b, tanggal) VALUES ('$tim_a', '$tim_b', '$tanggal')");
        }
        header("Location: pertandingan.php");
        exit;
    }
}

// Fetch matches
$match_result = mysqli_query($conn, "SELECT * FROM pertandingan ORDER BY tanggal DESC, id_pertandingan DESC");

// Fetch teams for dropdown
$tim_result = mysqli_query($conn, "SELECT * FROM tim ORDER BY nama_tim ASC");
$tim_options = [];
while ($t = mysqli_fetch_assoc($tim_result)) {
    $tim_options[] = $t;
}

// Fetch single match for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $edit_query = mysqli_query($conn, "SELECT * FROM pertandingan WHERE id_pertandingan = $id");
    if (mysqli_num_rows($edit_query) > 0) {
        $edit_data = mysqli_fetch_assoc($edit_query);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pertandingan - FF Tournament Manager</title>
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
            <li><a href="pertandingan.php" class="active"><i class="fas fa-calendar-alt"></i> Jadwal</a></li>
            <li><a href="hasil.php"><i class="fas fa-trophy"></i> Hasil Match</a></li>
            <li><a href="leaderboard.php"><i class="fas fa-list-ol"></i> Klasemen</a></li>
            <li><a href="about.php"><i class="fas fa-info-circle"></i> Tentang</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <button class="mobile-toggle" id="mobile-toggle"><i class="fas fa-bars"></i></button>
            <h1>Jadwal Pertandingan</h1>
        </div>

        <div class="form-container">
            <h3 style="margin-bottom: 20px; color: var(--ff-orange);"><?= $edit_data ? 'Edit Jadwal' : 'Tambah Jadwal' ?></h3>
            
            <?php if(isset($error)): ?>
            <div style="background: #ff4d4d; color: white; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?= $error ?>
            </div>
            <?php endif; ?>

            <form action="pertandingan.php" method="POST">
                <input type="hidden" name="id_pertandingan" value="<?= $edit_data ? $edit_data['id_pertandingan'] : '' ?>">
                
                <div class="form-group">
                    <label>Tim A</label>
                    <select name="tim_a" class="form-control" required>
                        <option value="">Pilih Tim A</option>
                        <?php foreach($tim_options as $t): ?>
                            <?php $selected = ($edit_data && $edit_data['tim_a'] == $t['nama_tim']) ? 'selected' : ''; ?>
                            <option value="<?= htmlspecialchars($t['nama_tim']) ?>" <?= $selected ?>><?= htmlspecialchars($t['nama_tim']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="text-align: center; color: var(--ff-orange); font-weight: bold; margin-bottom: 15px;">
                    VS
                </div>

                <div class="form-group">
                    <label>Tim B</label>
                    <select name="tim_b" class="form-control" required>
                        <option value="">Pilih Tim B</option>
                        <?php foreach($tim_options as $t): ?>
                            <?php $selected = ($edit_data && $edit_data['tim_b'] == $t['nama_tim']) ? 'selected' : ''; ?>
                            <option value="<?= htmlspecialchars($t['nama_tim']) ?>" <?= $selected ?>><?= htmlspecialchars($t['nama_tim']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pertandingan</label>
                    <input type="date" name="tanggal" class="form-control" required value="<?= $edit_data ? $edit_data['tanggal'] : '' ?>">
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $edit_data ? 'Update Jadwal' : 'Simpan Jadwal' ?>
                </button>
                <?php if($edit_data): ?>
                <a href="pertandingan.php" class="btn" style="background: var(--bg-secondary); color: white; margin-left: 10px;">Batal</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Pertandingan</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($match_result)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['tim_a']) ?> <strong>VS</strong> <?= htmlspecialchars($row['tim_b']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal']) ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="pertandingan.php?edit=<?= $row['id_pertandingan'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                <a href="pertandingan.php?delete=<?= $row['id_pertandingan'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus jadwal ini?')"><i class="fas fa-trash"></i> Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($match_result) == 0): ?>
                    <tr><td colspan="4" style="text-align: center;">Belum ada jadwal pertandingan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
