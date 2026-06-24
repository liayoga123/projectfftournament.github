<?php
include 'koneksi.php';

// Handle Delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM pemain WHERE id_pemain = $id");
    header("Location: pemain.php");
    exit;
}

// Handle Form Submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id_pemain']) ? intval($_POST['id_pemain']) : 0;
    $nickname = mysqli_real_escape_string($conn, $_POST['nickname']);
    $role = mysqli_real_escape_string($conn, $_POST['role_pemain']);
    $id_tim = intval($_POST['id_tim']);

    if ($id > 0) {
        mysqli_query($conn, "UPDATE pemain SET nickname='$nickname', role_pemain='$role', id_tim=$id_tim WHERE id_pemain=$id");
    } else {
        mysqli_query($conn, "INSERT INTO pemain (nickname, role_pemain, id_tim) VALUES ('$nickname', '$role', $id_tim)");
    }
    header("Location: pemain.php");
    exit;
}

// Fetch all players with team names
$pemain_result = mysqli_query($conn, "
    SELECT pemain.*, tim.nama_tim 
    FROM pemain 
    LEFT JOIN tim ON pemain.id_tim = tim.id_tim 
    ORDER BY id_pemain DESC
");

// Fetch all teams for dropdown
$tim_result = mysqli_query($conn, "SELECT * FROM tim ORDER BY nama_tim ASC");
$tim_options = [];
while ($t = mysqli_fetch_assoc($tim_result)) {
    $tim_options[] = $t;
}

// Fetch single player for edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $edit_query = mysqli_query($conn, "SELECT * FROM pemain WHERE id_pemain = $id");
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
    <title>Manajemen Pemain - FF Tournament Manager</title>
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
            <li><a href="pemain.php" class="active"><i class="fas fa-users"></i> Data Pemain</a></li>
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
            <h1>Manajemen Pemain</h1>
        </div>

        <div class="form-container">
            <h3 style="margin-bottom: 20px; color: var(--ff-orange);"><?= $edit_data ? 'Edit Pemain' : 'Tambah Pemain' ?></h3>
            <form action="pemain.php" method="POST">
                <input type="hidden" name="id_pemain" value="<?= $edit_data ? $edit_data['id_pemain'] : '' ?>">
                
                <div class="form-group">
                    <label>Nickname In-Game</label>
                    <input type="text" name="nickname" class="form-control" required placeholder="Contoh: SAM13" value="<?= $edit_data ? htmlspecialchars($edit_data['nickname']) : '' ?>">
                </div>
                
                <div class="form-group">
                    <label>Role</label>
                    <select name="role_pemain" class="form-control" required>
                        <option value="">Pilih Role</option>
                        <?php 
                        $roles = ['Rusher', 'Support', 'Sniper', 'Flanker', 'IGL'];
                        foreach($roles as $r) {
                            $selected = ($edit_data && $edit_data['role_pemain'] == $r) ? 'selected' : '';
                            echo "<option value=\"$r\" $selected>$r</option>";
                        }
                        ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Pilih Tim</label>
                    <select name="id_tim" class="form-control" required>
                        <option value="">Pilih Tim</option>
                        <?php foreach($tim_options as $t): ?>
                            <?php $selected = ($edit_data && $edit_data['id_tim'] == $t['id_tim']) ? 'selected' : ''; ?>
                            <option value="<?= $t['id_tim'] ?>" <?= $selected ?>><?= htmlspecialchars($t['nama_tim']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?= $edit_data ? 'Update Data' : 'Simpan Data' ?>
                </button>
                <?php if($edit_data): ?>
                <a href="pemain.php" class="btn" style="background: var(--bg-secondary); color: white; margin-left: 10px;">Batal</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nickname</th>
                        <th>Role</th>
                        <th>Tim</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while($row = mysqli_fetch_assoc($pemain_result)): 
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nickname']) ?></td>
                        <td><?= htmlspecialchars($row['role_pemain']) ?></td>
                        <td><?= htmlspecialchars($row['nama_tim'] ?? 'Tidak Ada Tim') ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="pemain.php?edit=<?= $row['id_pemain'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-edit"></i> Edit</a>
                                <a href="pemain.php?delete=<?= $row['id_pemain'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus pemain ini?')"><i class="fas fa-trash"></i> Hapus</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php if(mysqli_num_rows($pemain_result) == 0): ?>
                    <tr><td colspan="5" style="text-align: center;">Belum ada data pemain.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>

    <script src="js/script.js"></script>
</body>
</html>
