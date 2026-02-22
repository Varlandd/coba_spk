<?php
require_once '../config/koneksi.php';

if (isset($_POST['tambah'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_jurusan']);
    $prodi  = mysqli_real_escape_string($conn, $_POST['program_studi']);
    mysqli_query($conn, "INSERT INTO alternatif (nama_jurusan, program_studi) VALUES ('$nama', '$prodi')");
    header("Location: jurusan.php"); exit;
}

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM alternatif WHERE id = $id");
    header("Location: jurusan.php"); exit;
}

$data = mysqli_query($conn, "SELECT * FROM alternatif");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Jurusan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f4f8; min-height: 100vh; padding: 30px; }
        .container { max-width: 800px; margin: auto; }

        .header-bar {
            background: linear-gradient(135deg, #1e8449, #27ae60);
            color: #fff;
            padding: 20px 25px;
            border-radius: 12px 12px 0 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .header-bar h2 { font-size: 20px; }
        .header-bar .icon { font-size: 28px; }

        .card { background: #fff; border-radius: 0 0 12px 12px; padding: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }

        .form-tambah { display: flex; flex-wrap: wrap; gap: 10px; background: #eafaf1; padding: 15px; border-radius: 8px; margin-bottom: 20px; }
        input { padding: 9px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; flex: 1; min-width: 180px; }
        input:focus { border-color: #27ae60; outline: none; }
        button { padding: 9px 20px; background: #1e8449; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 600; }
        button:hover { background: #27ae60; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 11px 14px; border-bottom: 1px solid #e8e8e8; text-align: left; font-size: 14px; }
        th { background: #1e8449; color: #fff; }
        tr:hover td { background: #f0faf4; }

        .hapus { color: #e74c3c; text-decoration: none; font-size: 13px; }
        .back { display: inline-block; margin-bottom: 15px; color: #1a5276; text-decoration: none; font-size: 14px; font-weight: 600; }
        .back:hover { text-decoration: underline; }
        .prodi { font-size: 12px; color: #888; }
    </style>
</head>
<body>
<div class="container">
    <a class="back" href="../index.php">← Kembali ke Menu Utama</a>

    <div class="header-bar">
        <span class="icon">🏫</span>
        <h2>Kelola Jurusan</h2>
    </div>
    <div class="card">
        <form class="form-tambah" method="POST">
            <input type="text" name="nama_jurusan"   placeholder="Nama Jurusan (contoh: Teknologi Informasi)" required>
            <input type="text" name="program_studi"  placeholder="Program Studi (contoh: D4 Teknik Informatika)" required>
            <button type="submit" name="tambah">+ Tambah Jurusan</button>
        </form>

        <table>
            <thead>
                <tr><th>No</th><th>Nama Jurusan</th><th>Program Studi</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($row['nama_jurusan']) ?></strong></td>
                    <td class="prodi"><?= htmlspecialchars($row['program_studi']) ?></td>
                    <td><a class="hapus" href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus jurusan ini?')">Hapus</a></td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
