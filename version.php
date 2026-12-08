<?php
// Memulai sesi untuk menyimpan data siswa sementara di memori
session_start();

// Mengisi data awal jika sesi siswa belum tersedia
if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [
        ['nama' => 'Aldi', 'mat' => 75, 'bhs' => 89, 'ipa' => 90],
        ['nama' => 'Citra', 'mat' => 80, 'bhs' => 76, 'ipa' => 92],
        ['nama' => 'Ani', 'mat' => 78, 'bhs' => 60, 'ipa' => 65],
        ['nama' => 'Radja', 'mat' => 70, 'bhs' => 60, 'ipa' => 60],
        ['nama' => 'Anang', 'mat' => 70, 'bhs' => 80, 'ipa' => 90],
    ];
}

// Menyimpan data baru ke session saat tombol Tambah Data ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['siswa'][] = [
        'nama' => $_POST['nama'],
        'mat' => (float) $_POST['mat'],
        'bhs' => (float) $_POST['bhs'],
        'ipa' => (float) $_POST['ipa']
    ];
    // Refresh halaman agar data tidak terkirim ganda saat reload
    header("Location: index.php");
    exit;
}

// Fungsi terstruktur untuk menghitung total, rata-rata, nilai tertinggi, terendah, dan kelulusan
function hitungNilai($s) {
    $mapel = [$s['mat'], $s['bhs'], $s['ipa']];
    $total = array_sum($mapel);
    $rata = $total / 3;
    return [
        'total' => $total,
        'rata' => $rata,
        'max' => max($mapel),
        'min' => min($mapel),
        'status' => $rata >= 70 ? 'Lulus' : 'Tidak Lulus',
        'warna' => $rata >= 70 ? '#198754' : '#dc3545',
        'bg' => $rata >= 70 ? '#d1e7dd' : '#f8d7da'
    ];
}

// Mengambil semua nilai rata-rata untuk mencari nilai tertinggi dan terendah keseluruhan
$daftar_rata = array_map(fn($s) => hitungNilai($s)['rata'], $_SESSION['siswa']);
$tertinggi = $daftar_rata ? max($daftar_rata) : 0;
$terendah = $daftar_rata ? min($daftar_rata) : 0;

// Mengecek apakah pengguna sedang membuka tampilan detail (?detail=index)
$detail_id = isset($_GET['detail']) ? (int) $_GET['detail'] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Pengolahan Nilai Ujian - SMK Negeri 1 Tengaran</title>
    <style>
        /* Mengatur font, warna latar belakang lembut, dan tata letak halaman */
        body { font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f6f9; margin: 0; padding: 25px; color: #333; }
        /* Wadah utama berbentuk kartu putih di tengah layar */
        .container { max-width: 960px; margin: auto; background: #fff; padding: 25px 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        /* Mengatur bagian kop surat rata tengah dengan garis bawah tegas */
        .kop { text-align: center; border-bottom: 3px double #2c3e50; padding-bottom: 15px; margin-bottom: 25px; }
        .kop h3 { margin: 8px 0 4px; font-size: 18px; color: #1a252f; text-transform: uppercase; letter-spacing: 0.5px; }
        .kop small { color: #555; font-size: 13px; }
        /* Mengatur kotak form input agar rapi di tengah */
        .form-card { max-width: 400px; margin: 0 auto 30px; background: #f8f9fa; padding: 18px 22px; border-radius: 8px; border: 1px solid #e0e0e0; }
        label { font-size: 13px; font-weight: 600; color: #444; }
        /* Mengatur kotak input teks dan angka */
        input { width: 100%; padding: 8px 10px; margin: 4px 0 12px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-size: 14px; }
        input:focus { border-color: #28a745; outline: none; }
        /* Mengatur tombol hijau Tambah Data dan biru Kembali */
        button, .btn { background: #198754; color: #fff; border: none; padding: 9px 16px; cursor: pointer; text-decoration: none; border-radius: 5px; font-weight: 600; font-size: 13px; display: inline-block; }
        button:hover { background: #157347; }
        .btn { background: #0d6efd; margin-top: 18px; }
        .btn:hover { background: #0b5ed7; }
        /* Mengatur tampilan tabel daftar nilai */
        table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 14px; }
        th, td { border-bottom: 1px solid #e5e7eb; padding: 11px 12px; text-align: left; }
        th { background: #2c3e50; color: #fff; font-weight: 600; }
        tr:hover { background: #f8f9fa; }
        /* Badge label status Lulus / Tidak Lulus */
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; display: inline-block; }
        /* Tautan tombol Detail */
        .link-detail { color: #0d6efd; text-decoration: none; font-weight: 600; }
        .link-detail:hover { text-decoration: underline; }
        /* Kotak ringkasan nilai tertinggi dan terendah */
        .statistik { margin-top: 18px; padding: 12px 16px; background: #eef4ff; border-left: 4px solid #0d6efd; border-radius: 4px; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <!-- Bagian Kop Sekolah dengan Logo Vektor SVG (Tidak butuh file gambar terpisah) -->
    <!-- Bagian Kop Sekolah dengan File Gambar Logo -->
    <div class="kop">
        <!-- Menampilkan gambar logo sekolah dari folder yang sama -->
        <img src="logo.jpg" alt="Logo SMK Negeri 1 Tengaran" style="width: 65px; height: auto;">
        <h3>Aplikasi Pengolahan Nilai Ujian<br>SMK Negeri 1 Tengaran</h3>
        <small>Jl. Darunnaim Desa Karangduren Kec. Tengaran Kab. Semarang</small>
    </div>


<?php if ($detail_id !== null && isset($_SESSION['siswa'][$detail_id])): 
    // Mengambil data siswa yang dipilih untuk ditampilkan detailnya
    $s = $_SESSION['siswa'][$detail_id];
    $h = hitungNilai($s);
?>
    <!-- TAMPILAN HALAMAN DETAIL -->
    <h4 style="margin-bottom: 10px;">Detail Nilai Siswa</h4>
    <table>
        <tr>
            <th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th>
            <th>Total</th><th>Tertinggi</th><th>Terendah</th><th>Rata-rata</th><th>Keterangan</th>
        </tr>
        <tr>
            <td><strong><?= htmlspecialchars($s['nama']) ?></strong></td>
            <td><?= $s['mat'] ?></td>
            <td><?= $s['bhs'] ?></td>
            <td><?= $s['ipa'] ?></td>
            <td><?= $h['total'] ?></td>
            <td><?= $h['max'] ?></td>
            <td><?= $h['min'] ?></td>
            <td><strong><?= number_format($h['rata'], 2) ?></strong></td>
            <td><span class="badge" style="color: <?= $h['warna'] ?>; background: <?= $h['bg'] ?>;"><?= $h['status'] ?></span></td>
        </tr>
    </table>
    <!-- Tombol kembali ke halaman utama -->
    <a href="index.php" class="btn">← Kembali</a>

<?php else: ?>
    <!-- TAMPILAN HALAMAN UTAMA -->
    <div class="form-card">
        <form method="POST">
            <label>Nama Siswa</label>
            <input type="text" name="nama" placeholder="Masukkan nama siswa..." required>
            <label>Nilai Matematika</label>
            <input type="number" name="mat" min="0" max="100" >
            <label>Nilai Bahasa</label>
            <input type="number" name="bhs" min="0" max="100" >
            <label>Nilai IPA</label>
            <input type="number" name="ipa" min="0" max="100" >
            <button type="submit" style="width: 100%;">+ Tambah Data</button>
        </form>
    </div>

    <h4 style="margin-bottom: 8px;">Daftar Nilai Siswa</h4>
    <table>
        <tr>
            <th>No</th><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th>
            <th>Total</th><th>Rata-rata</th><th>Keterangan</th><th>Detail</th>
        </tr>
        <?php foreach ($_SESSION['siswa'] as $i => $s): 
            // Memanggil fungsi perhitungan nilai untuk tiap siswa
            $h = hitungNilai($s);
        ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><strong><?= htmlspecialchars($s['nama']) ?></strong></td>
            <td><?= $s['mat'] ?></td>
            <td><?= $s['bhs'] ?></td>
            <td><?= $s['ipa'] ?></td>
            <td><?= $h['total'] ?></td>
            <td><strong><?= number_format($h['rata'], 2) ?></strong></td>
            <td><span class="badge" style="color: <?= $h['warna'] ?>; background: <?= $h['bg'] ?>;"><?= $h['status'] ?></span></td>
            <!-- Mengarahkan ke halaman yang sama dengan parameter ?detail=index -->
            <td><a href="?detail=<?= $i ?>" class="link-detail">Detail</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <!-- Menampilkan nilai rata-rata tertinggi dan terendah -->
    <div class="statistik">
        <strong>Nilai Rata-rata Tertinggi:</strong> <?= number_format($tertinggi, 2) ?> &nbsp;|&nbsp; 
        <strong>Nilai Rata-rata Terendah:</strong> <?= number_format($terendah, 2) ?>
    </div>
<?php endif; ?>
</div>

</body>
</html>
