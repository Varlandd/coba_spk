<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>SPK Pemilihan Jurusan - Politeknik Negeri Jember</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #1a5276 0%, #2e86c1 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            padding: 40px;
            max-width: 700px;
            width: 100%;
            text-align: center;
        }

        .logo-area {
            margin-bottom: 20px;
        }

        .logo-area .icon {
            font-size: 60px;
        }

        .kampus {
            font-size: 13px;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 5px;
        }

        h1 {
            font-size: 24px;
            color: #1a5276;
            margin: 10px 0 5px;
        }

        .subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .badge {
            display: inline-block;
            background: #eaf4fb;
            color: #1a5276;
            border: 1px solid #aed6f1;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .menu {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 10px;
        }

        .menu a {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            padding: 20px 15px;
            border-radius: 12px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            transition: transform 0.15s, box-shadow 0.15s;
            color: #fff;
        }

        .menu a:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        .menu a .icon { font-size: 28px; }

        .btn-kriteria  { background: linear-gradient(135deg, #1a5276, #2e86c1); }
        .btn-jurusan   { background: linear-gradient(135deg, #1e8449, #27ae60); }
        .btn-penilaian { background: linear-gradient(135deg, #b7770d, #f39c12); }
        .btn-proses    { background: linear-gradient(135deg, #922b21, #e74c3c); }

        .footer {
            margin-top: 25px;
            font-size: 12px;
            color: #aaa;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="logo-area">
        <div class="icon">🎓</div>
        <div class="kampus">Politeknik Negeri Jember</div>
    </div>

    <h1>Sistem Pendukung Keputusan</h1>
    <p class="subtitle">Pemilihan Jurusan yang Paling Sesuai</p>
    <div class="badge">⚙️ Metode: Simple Additive Weighting (SAW)</div>

    <div class="menu">
        <a href="pages/kriteria.php" class="btn-kriteria">
            <span class="icon">📋</span>
            Kelola Kriteria
        </a>
        <a href="pages/jurusan.php" class="btn-jurusan">
            <span class="icon">🏫</span>
            Kelola Jurusan
        </a>
        <a href="pages/penilaian.php" class="btn-penilaian">
            <span class="icon">✏️</span>
            Input Penilaian
        </a>
        <a href="proses/proses_saw.php" class="btn-proses">
            <span class="icon">🏆</span>
            PROSES &amp; Ranking
        </a>
    </div>

    <div class="footer">SPK SAW &copy; Politeknik Negeri Jember</div>
</div>
</body>
</html>
