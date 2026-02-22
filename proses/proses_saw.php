<?php
require_once '../config/koneksi.php';

// STEP 1: Ambil semua data
$kriteria_result = mysqli_query($conn, "SELECT * FROM kriteria");
$kriteria = [];
while ($row = mysqli_fetch_assoc($kriteria_result)) $kriteria[$row['id']] = $row;

$jurusan_result = mysqli_query($conn, "SELECT * FROM alternatif");
$jurusan = [];
while ($row = mysqli_fetch_assoc($jurusan_result)) $jurusan[$row['id']] = $row;

$penilaian_result = mysqli_query($conn, "SELECT * FROM penilaian");
$matriks = [];
while ($row = mysqli_fetch_assoc($penilaian_result)) {
    $matriks[$row['id_jurusan']][$row['id_kriteria']] = $row['nilai'];
}

// Cek jurusan yang datanya lengkap
$jurusan_lengkap = [];
foreach ($jurusan as $id_j => $j) {
    if (isset($matriks[$id_j]) && count($matriks[$id_j]) == count($kriteria)) {
        $jurusan_lengkap[] = $id_j;
    }
}

// STEP 2: Cari MAX dan MIN per kriteria
$max_nilai = []; $min_nilai = [];
foreach ($kriteria as $id_k => $k) {
    $vals = array_map(fn($id_j) => $matriks[$id_j][$id_k], $jurusan_lengkap);
    $max_nilai[$id_k] = max($vals);
    $min_nilai[$id_k] = min($vals);
}

// STEP 3: Normalisasi
$matriks_normal = [];
foreach ($jurusan_lengkap as $id_j) {
    foreach ($kriteria as $id_k => $k) {
        $nilai = $matriks[$id_j][$id_k];
        $matriks_normal[$id_j][$id_k] = ($k['tipe'] == 'benefit')
            ? $nilai / $max_nilai[$id_k]
            : $min_nilai[$id_k] / $nilai;
    }
}

// STEP 4: Nilai Akhir
$nilai_akhir = [];
foreach ($jurusan_lengkap as $id_j) {
    $total = 0;
    foreach ($kriteria as $id_k => $k) $total += $matriks_normal[$id_j][$id_k] * $k['bobot'];
    $nilai_akhir[$id_j] = round($total, 4);
}

// STEP 5: Urutkan
arsort($nilai_akhir);

// Warna ranking
$rank_colors = ['#f39c12', '#95a5a6', '#cd7f32', '#5d6d7e', '#7f8c8d'];
$rank_labels = ['🥇 Sangat Direkomendasikan', '🥈 Direkomendasikan', '🥉 Cukup Direkomendasikan', 'Kurang Direkomendasikan', 'Tidak Direkomendasikan'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Ranking SPK - Politeknik Negeri Jember</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f4f8; padding: 30px; }
        .container { max-width: 950px; margin: auto; }

        .header-bar {
            background: linear-gradient(135deg, #922b21, #e74c3c);
            color: #fff;
            padding: 22px 28px;
            border-radius: 12px 12px 0 0;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .header-bar .icon { font-size: 34px; }
        .header-bar h2 { font-size: 21px; }
        .header-bar p  { font-size: 13px; opacity: 0.85; margin-top: 3px; }

        .card { background: #fff; border-radius: 0 0 12px 12px; padding: 28px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: #1a5276;
            border-left: 4px solid #2e86c1;
            padding-left: 12px;
            margin: 25px 0 12px;
        }

        table { width: 100%; border-collapse: collapse; margin-bottom: 10px; font-size: 13px; }
        th, td { padding: 10px 12px; border: 1px solid #e0e0e0; text-align: center; }
        th { background: #1a5276; color: #fff; }
        tr:nth-child(even) td { background: #f7fbff; }

        .badge-benefit { background: #d5f5e3; color: #1e8449; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; }
        .badge-cost    { background: #fde8e8; color: #922b21; padding: 2px 8px; border-radius: 10px; font-size: 11px; font-weight: 600; }

        /* Ranking Cards */
        .ranking-grid { display: grid; gap: 12px; margin-top: 10px; }
        .rank-card {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 20px;
            border-radius: 10px;
            border: 2px solid #eee;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }
        .rank-badge {
            width: 48px; height: 48px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px; font-weight: 800; color: #fff;
            flex-shrink: 0;
        }
        .rank-info .nama { font-size: 16px; font-weight: 700; color: #222; }
        .rank-info .prodi { font-size: 12px; color: #888; margin-top: 2px; }
        .rank-info .label { font-size: 12px; margin-top: 4px; }
        .rank-nilai {
            margin-left: auto;
            text-align: right;
        }
        .rank-nilai .angka { font-size: 22px; font-weight: 800; color: #1a5276; }
        .rank-nilai .ket   { font-size: 11px; color: #aaa; }

        .winner-box {
            background: linear-gradient(135deg, #fef9e7, #fdebd0);
            border: 2px solid #f39c12;
            border-radius: 12px;
            padding: 20px 25px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .winner-box .icon { font-size: 40px; }
        .winner-box .teks h3 { font-size: 16px; color: #7d6608; }
        .winner-box .teks p  { font-size: 20px; font-weight: 800; color: #1a5276; margin-top: 3px; }
        .winner-box .teks small { font-size: 13px; color: #888; }

        .back { display: inline-block; margin-bottom: 15px; color: #1a5276; text-decoration: none; font-size: 14px; font-weight: 600; }
        .back:hover { text-decoration: underline; }

        .warning { background: #fde8e8; color: #922b21; padding: 15px 20px; border-radius: 8px; font-size: 14px; }
        .formula { font-size: 12px; color: #888; margin-bottom: 12px; }
    </style>
</head>
<body>
<div class="container">
    <a class="back" href="../index.php">← Kembali ke Menu Utama</a>

    <div class="header-bar">
        <span class="icon">🏆</span>
        <div>
            <h2>Hasil Proses & Ranking Jurusan</h2>
            <p>Politeknik Negeri Jember &nbsp;|&nbsp; Metode SAW (Simple Additive Weighting)</p>
        </div>
    </div>

    <div class="card">
    <?php if (empty($jurusan_lengkap)): ?>
        <div class="warning">
            ⚠️ <strong>Belum ada data yang bisa diproses.</strong><br>
            Pastikan sudah mengisi nilai untuk semua jurusan pada menu <strong>Input Penilaian</strong>.
        </div>
    <?php else: ?>

        <!-- Pemenang -->
        <?php
        reset($nilai_akhir);
        $winner_id = key($nilai_akhir);
        $winner = $jurusan[$winner_id];
        ?>
        <div class="winner-box">
            <span class="icon">🎓</span>
            <div class="teks">
                <h3>Jurusan yang Paling Direkomendasikan:</h3>
                <p><?= htmlspecialchars($winner['nama_jurusan']) ?></p>
                <small><?= htmlspecialchars($winner['program_studi']) ?> &nbsp;|&nbsp; Nilai: <?= $nilai_akhir[$winner_id] ?></small>
            </div>
        </div>

        <!-- Tabel 1: Matriks Keputusan -->
        <div class="section-title">1. Matriks Keputusan (Data Awal)</div>
        <table>
            <thead>
                <tr>
                    <th>Jurusan</th>
                    <?php foreach ($kriteria as $k): ?>
                        <th><?= htmlspecialchars($k['nama']) ?><br>
                            <span class="<?= $k['tipe']=='benefit' ? 'badge-benefit':'badge-cost' ?>"><?= $k['tipe'] ?></span><br>
                            <small>bobot <?= $k['bobot'] ?></small>
                        </th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($jurusan_lengkap as $id_j): ?>
                <tr>
                    <td style="text-align:left"><strong><?= htmlspecialchars($jurusan[$id_j]['nama_jurusan']) ?></strong></td>
                    <?php foreach ($kriteria as $id_k => $k): ?>
                        <td><?= $matriks[$id_j][$id_k] ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="background:#eaf4fb">
                    <td style="text-align:left"><strong>MAX</strong></td>
                    <?php foreach ($kriteria as $id_k => $k): ?><td><strong><?= $max_nilai[$id_k] ?></strong></td><?php endforeach; ?>
                </tr>
                <tr style="background:#fde8e8">
                    <td style="text-align:left"><strong>MIN</strong></td>
                    <?php foreach ($kriteria as $id_k => $k): ?><td><strong><?= $min_nilai[$id_k] ?></strong></td><?php endforeach; ?>
                </tr>
            </tfoot>
        </table>

        <!-- Tabel 2: Normalisasi -->
        <div class="section-title">2. Matriks Normalisasi (R)</div>
        <p class="formula">Benefit: R = nilai ÷ MAX &nbsp;|&nbsp; Cost: R = MIN ÷ nilai</p>
        <table>
            <thead>
                <tr>
                    <th>Jurusan</th>
                    <?php foreach ($kriteria as $k): ?><th><?= htmlspecialchars($k['nama']) ?></th><?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($jurusan_lengkap as $id_j): ?>
                <tr>
                    <td style="text-align:left"><strong><?= htmlspecialchars($jurusan[$id_j]['nama_jurusan']) ?></strong></td>
                    <?php foreach ($kriteria as $id_k => $k): ?>
                        <td><?= round($matriks_normal[$id_j][$id_k], 4) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Tabel 3: Nilai Akhir -->
        <div class="section-title">3. Nilai Akhir (V = Σ R × Bobot)</div>
        <table>
            <thead>
                <tr>
                    <th>Jurusan</th>
                    <?php foreach ($kriteria as $k): ?><th><?= htmlspecialchars($k['nama']) ?> × <?= $k['bobot'] ?></th><?php endforeach; ?>
                    <th>V (Total)</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($jurusan_lengkap as $id_j): ?>
                <tr>
                    <td style="text-align:left"><strong><?= htmlspecialchars($jurusan[$id_j]['nama_jurusan']) ?></strong></td>
                    <?php foreach ($kriteria as $id_k => $k): ?>
                        <td><?= round($matriks_normal[$id_j][$id_k] * $k['bobot'], 4) ?></td>
                    <?php endforeach; ?>
                    <td><strong><?= $nilai_akhir[$id_j] ?></strong></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Ranking Cards -->
        <div class="section-title">4. Ranking Akhir</div>
        <div class="ranking-grid">
        <?php
        $ranking = 0;
        foreach ($nilai_akhir as $id_j => $v):
            $warna = $rank_colors[$ranking] ?? '#aaa';
            $label = $rank_labels[$ranking] ?? '-';
            $ranking++;
        ?>
            <div class="rank-card">
                <div class="rank-badge" style="background:<?= $warna ?>"><?= $ranking ?></div>
                <div class="rank-info">
                    <div class="nama"><?= htmlspecialchars($jurusan[$id_j]['nama_jurusan']) ?></div>
                    <div class="prodi"><?= htmlspecialchars($jurusan[$id_j]['program_studi']) ?></div>
                    <div class="label"><?= $label ?></div>
                </div>
                <div class="rank-nilai">
                    <div class="angka"><?= $v ?></div>
                    <div class="ket">Nilai SAW</div>
                </div>
            </div>
        <?php endforeach; ?>
        </div>

    <?php endif; ?>
    </div>
</div>
</body>
</html>
