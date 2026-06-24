<?php
include 'koneksi.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Hapus pemain yang tergabung di tim ini terlebih dahulu untuk mencegah Error #1451
    mysqli_query($conn, "DELETE FROM pemain WHERE id_tim = $id");
    // Baru hapus timnya
    mysqli_query($conn, "DELETE FROM tim WHERE id_tim = $id");
    header("Location: tim.php");
    exit;
}

// Handle Form Submit (Create / Update)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id_tim']) ? intval($_POST['id_tim']) : 0;
    $nama = mysqli_real_escape_string($conn, $_POST['nama_tim']);
    $manager = mysqli_real_escape_string($conn, $_POST['manager']);
    $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'tim.php';

    if ($id > 0) {
        // Update
        mysqli_query($conn, "UPDATE tim SET nama_tim='$nama', manager='$manager' WHERE id_tim=$id");
    } else {
        // Insert
        mysqli_query($conn, "INSERT INTO tim (nama_tim, manager) VALUES ('$nama', '$manager')");
    }
    header("Location: $redirect");
    exit;
}

// Fetch all teams
$tim_result = mysqli_query($conn, "SELECT * FROM tim ORDER BY id_tim DESC");

// Fetch single team for edit if 'edit' is in URL
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $edit_query = mysqli_query($conn, "SELECT * FROM tim WHERE id_tim = $id");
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
    <title>Manajemen Tim - FF Tournament Manager</title>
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
            <li><a href="tim.php" class="active"><i class="fas fa-shield-alt"></i> Data Tim</a></li>
            <li><a href="pemain.php"><i class="fas fa-users"></i> Data Pemain</a></li>
            <li><a href="pertandingan.php"><i class="fas fa-calendar-alt"></i> Jadwal</a></li>
            <li><a href="hasil.php"><i class="fas fa-trophy"></i> Hasil Match</a></li>
            <li><a href="leaderboard.php"><i class="fas fa-list-ol"></i> Klasemen</a></li>
            <li><a href="about.php"><i class="fas fa-info-circle"></i> Tentang</a></li>
        </ul>
    </nav>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <button class="mobile-toggle" id="mobile-toggle"><i class="fas fa-bars"></i></button>
            <h1>Manajemen Tim</h1>
        </div>

        <div class="form-container">
            <h3 style="margin-bottom: 20px; color: var(--ff-orange);"><?= $edit_data ? 'Edit Tim' : 'Tambah Tim' ?></h3>
            <form action="tim.php" method="POST">
                <input type="hidden" name="id_tim" value="<?= $edit_data ? $edit_data['id_tim'] : '' ?>">
                <div class="form-group">
                    <label>Nama Tim</label>
                    <input type="text" name="nama_tim" class="form-control" required placeholder="Masukkan nama tim" value="<?= $edit_data ? htmlspecialchars($edit_data['nama_tim']) : '' ?>">
                </div>
                <div class="form-group">
                    <label>Manager</label>
                    <input type="text" name="manager" class="form-control" required placeholder="Masukkan nama manager" value="<?= $edit_data ? htmlspecialchars($edit_data['manager']) : '' ?>">
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $edit_data ? 'Update Data' : 'Simpan Data' ?>
                </button>
                <?php if($edit_data): ?>
                <a href="tim.php" class="btn" style="background: var(--bg-secondary); color: white; margin-left: 10px;">Batal</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tim</th>
                        <th>Manager</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($tim_result)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama_tim']) ?></td>
                        <td><?= htmlspecialchars($row['manager']) ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="tim.php?edit=<?= $row['id_tim'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                <a href="tim.php?delete=<?= $row['id_tim'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus tim ini? Data pemain yang terkait juga akan terdampak.')"><i class="fas fa-trash"></i> Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($tim_result) == 0): ?>
                    <tr><td colspan="4" style="text-align: center;">Belum ada data tim.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
