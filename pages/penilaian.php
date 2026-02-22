<?php
require_once '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $id_jurusan = intval($_POST['id_jurusan']);
    mysqli_query($conn, "DELETE FROM penilaian WHERE id_jurusan = $id_jurusan");
    foreach ($_POST['nilai'] as $id_k => $nilai) {
        $id_k  = intval($id_k);
        $nilai = floatval($nilai);
        mysqli_query($conn, "INSERT INTO penilaian (id_jurusan, id_kriteria, nilai) VALUES ($id_jurusan, $id_k, $nilai)");
    }
    $pesan = "✅ Nilai berhasil disimpan!";
}

$jurusan_list = mysqli_query($conn, "SELECT * FROM alternatif");
$jurusan_aktif = isset($_GET['jurusan']) ? intval($_GET['jurusan']) : 0;

$nilai_existing = [];
if ($jurusan_aktif > 0) {
    $q = mysqli_query($conn, "SELECT id_kriteria, nilai FROM penilaian WHERE id_jurusan = $jurusan_aktif");
    while ($r = mysqli_fetch_assoc($q)) $nilai_existing[$r['id_kriteria']] = $r['nilai'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Penilaian</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f4f8; min-height: 100vh; padding: 30px; }
        .container { max-width: 750px; margin: auto; }

        .header-bar {
            background: linear-gradient(135deg, #b7770d, #f39c12);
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

        .pilih-box { background: #fef9e7; padding: 15px; border-radius: 8px; margin-bottom: 20px; display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .pilih-box label { font-weight: 600; color: #7d6608; }
        select { padding: 9px 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; min-width: 220px; }
        select:focus { border-color: #f39c12; outline: none; }

        button { padding: 9px 20px; border: none; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 600; }
        .btn-tampil { background: #b7770d; color: #fff; }
        .btn-tampil:hover { background: #f39c12; }
        .btn-simpan { background: #1e8449; color: #fff; padding: 12px 30px; font-size: 15px; margin-top: 15px; }
        .btn-simpan:hover { background: #27ae60; }

        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 14px; border-bottom: 1px solid #e8e8e8; text-align: left; font-size: 14px; }
        th { background: #b7770d; color: #fff; }

        input[type="number"] { padding: 8px 10px; border: 1px solid #ccc; border-radius: 6px; font-size: 14px; width: 130px; }
        input:focus { border-color: #f39c12; outline: none; }

        .badge-benefit { background: #d5f5e3; color: #1e8449; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }
        .badge-cost    { background: #fde8e8; color: #922b21; padding: 3px 10px; border-radius: 12px; font-size: 12px; font-weight: 600; }

        .alert { background: #d5f5e3; color: #1e8449; padding: 12px 15px; border-radius: 8px; margin-bottom: 15px; font-weight: 600; }
        .empty  { color: #aaa; font-size: 14px; padding: 20px 0; text-align: center; }
        .back { display: inline-block; margin-bottom: 15px; color: #1a5276; text-decoration: none; font-size: 14px; font-weight: 600; }
        .back:hover { text-decoration: underline; }

        .hint { font-size: 12px; color: #888; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="container">
    <a class="back" href="../index.php">← Kembali ke Menu Utama</a>

    <div class="header-bar">
        <span class="icon">✏️</span>
        <h2>Input Penilaian Jurusan</h2>
    </div>
    <div class="card">

        <?php if (isset($pesan)): ?>
            <div class="alert"><?= $pesan ?></div>
        <?php endif; ?>

        <!-- Pilih Jurusan -->
        <form method="GET">
            <div class="pilih-box">
                <label>Pilih Jurusan:</label>
                <select name="jurusan">
                    <option value="0">-- Pilih Jurusan --</option>
                    <?php
                    while ($j = mysqli_fetch_assoc($jurusan_list)):
                        $sel = ($j['id'] == $jurusan_aktif) ? 'selected' : '';
                    ?>
                    <option value="<?= $j['id'] ?>" <?= $sel ?>><?= htmlspecialchars($j['nama_jurusan']) ?></option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" class="btn-tampil">Tampilkan Form</button>
            </div>
        </form>

        <!-- Form Nilai -->
        <?php if ($jurusan_aktif > 0): ?>
        <p class="hint">💡 Isi nilai untuk setiap kriteria (skala 1–100), lalu klik Simpan.</p>
        <form method="POST">
            <input type="hidden" name="id_jurusan" value="<?= $jurusan_aktif ?>">
            <table>
                <thead>
                    <tr><th>Kriteria</th><th>Tipe</th><th>Nilai (1–100)</th></tr>
                </thead>
                <tbody>
                <?php
                $kriterias = mysqli_query($conn, "SELECT * FROM kriteria");
                while ($k = mysqli_fetch_assoc($kriterias)):
                    $existing = $nilai_existing[$k['id']] ?? '';
                ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($k['nama']) ?></strong></td>
                        <td><?= $k['tipe'] == 'benefit' ? '<span class="badge-benefit">Benefit</span>' : '<span class="badge-cost">Cost</span>' ?></td>
                        <td>
                            <input type="number" name="nilai[<?= $k['id'] ?>]"
                                   value="<?= $existing ?>"
                                   min="1" max="100" step="0.01"
                                   placeholder="Contoh: 85" required>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
            <button type="submit" name="simpan" class="btn-simpan">💾 Simpan Nilai</button>
        </form>
        <?php else: ?>
            <p class="empty">↑ Pilih jurusan di atas untuk mulai mengisi nilai.</p>
        <?php endif; ?>

    </div>
</div>
</body>
</html>
