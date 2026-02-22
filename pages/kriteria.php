<?php
require_once '../config/koneksi.php';

if (isset($_POST['tambah'])) {
    $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
    $bobot = floatval($_POST['bobot']);
    $tipe  = $_POST['tipe'];
    mysqli_query($conn, "INSERT INTO kriteria (nama, bobot, tipe) VALUES ('$nama', $bobot, '$tipe')");
    header("Location: kriteria.php"); exit;
}

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM kriteria WHERE id = $id");
    header("Location: kriteria.php"); exit;
}

$data = mysqli_query($conn, "SELECT * FROM kriteria");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kriteria</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f4f8; min-height: 100vh; padding: 30px; }
        .container { max-width: 800px; margin: auto; }

        .header-bar {
            background: linear-gradient(135deg, #1a5276, #2e86c1);
            color: #fff;
            padding: 20px 25px;
            border-radius: 12px 12px 0 0;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .header-bar h2 { font-size: 20px; }
        .header-bar .icon { font-size: 28px; }

        .card {
            background: #fff;
            border-radius: 0 0 12px 12px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .form-tambah {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
            background: #eaf4fb;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        input, select {
            padding: 9px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
        }
        input:focus, select:focus { border-color: #2e86c1; }

        button {
            padding: 9px 20px;
            background: #1a5276;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
        }
        button:hover { background: #2e86c1; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 11px 14px; border-bottom: 1px solid #e8e8e8; text-align: left; font-size: 14px; }
        th { background: #1a5276; color: #fff; }
        tr:hover td { background: #f7fbff; }

        .badge-benefit { background: #d5f5e3; color: #1e8449; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .badge-cost    { background: #fde8e8; color: #922b21; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }

        .hapus { color: #e74c3c; text-decoration: none; font-size: 13px; }
        .hapus:hover { text-decoration: underline; }

        .back { display: inline-block; margin-bottom: 15px; color: #1a5276; text-decoration: none; font-size: 14px; font-weight: 600; }
        .back:hover { text-decoration: underline; }

        .total-row td { background: #f0f4f8; font-weight: bold; }
        .info { font-size: 12px; color: #888; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="container">
    <a class="back" href="../index.php">← Kembali ke Menu Utama</a>

    <div class="header-bar">
        <span class="icon">📋</span>
        <h2>Kelola Kriteria Penilaian</h2>
    </div>
    <div class="card">
        <p class="info">💡 <strong>Benefit</strong> = semakin tinggi nilainya semakin baik &nbsp;|&nbsp; <strong>Cost</strong> = semakin rendah nilainya semakin baik</p>

        <form class="form-tambah" method="POST">
            <input type="text"   name="nama"  placeholder="Nama Kriteria" required>
            <input type="number" name="bobot" placeholder="Bobot (0-1)" step="0.01" min="0" max="1" required>
            <select name="tipe" required>
                <option value="benefit">Benefit</option>
                <option value="cost">Cost</option>
            </select>
            <button type="submit" name="tambah">+ Tambah Kriteria</button>
        </form>

        <table>
            <thead>
                <tr><th>No</th><th>Nama Kriteria</th><th>Bobot</th><th>Tipe</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php
            $no = 1; $total = 0; $rows = [];
            while ($row = mysqli_fetch_assoc($data)) { $rows[] = $row; $total += $row['bobot']; }
            foreach ($rows as $row): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= $row['bobot'] ?></td>
                    <td><?= $row['tipe'] == 'benefit' ? '<span class="badge-benefit">Benefit</span>' : '<span class="badge-cost">Cost</span>' ?></td>
                    <td><a class="hapus" href="?hapus=<?= $row['id'] ?>" onclick="return confirm('Hapus kriteria ini?')">Hapus</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="total-row">
                    <td colspan="2">Total Bobot</td>
                    <td colspan="3">
                        <?= round($total, 2) ?>
                        <?= $total == 1 ? '<span style="color:#27ae60">✓ Sudah pas!</span>' : '<span style="color:#e74c3c">(Idealnya = 1.0)</span>' ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
</body>
</html>
