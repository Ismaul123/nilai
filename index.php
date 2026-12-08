<?php
// Memulai sesi untuk menyimpan data siswa secara sementara
session_start();

// Mengisi data awal jika sesi siswa belum ada
if (!isset($_SESSION['siswa'])) {
    $_SESSION['siswa'] = [
        ['nama' => 'Aldi', 'mat' => 75, 'bhs' => 89, 'ipa' => 90],
        ['nama' => 'Citra', 'mat' => 80, 'bhs' => 76, 'ipa' => 92],
        ['nama' => 'Ani', 'mat' => 78, 'bhs' => 60, 'ipa' => 65],
        ['nama' => 'Radja', 'mat' => 70, 'bhs' => 60, 'ipa' => 60],
        ['nama' => 'Anang', 'mat' => 70, 'bhs' => 80, 'ipa' => 90],
    ];
}

// Menyimpan data baru ke session saat tombol Tambah Data diklik
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['siswa'][] = [
        'nama' => $_POST['nama'],
        'mat' => (float) $_POST['mat'],
        'bhs' => (float) $_POST['bhs'],
        'ipa' => (float) $_POST['ipa']
    ];
    // Refresh halaman agar data tidak terkirim ganda
    header("Location: index.php");
    exit;
}

// Fungsi untuk menghitung total, rata-rata, nilai tertinggi, terendah, dan kelulusan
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
        'warna' => $rata >= 70 ? 'green' : 'red'
    ];
}

// Mengambil semua nilai rata-rata untuk mencari nilai tertinggi dan terendah keseluruhan
$daftar_rata = array_map(fn($s) => hitungNilai($s)['rata'], $_SESSION['siswa']);
$tertinggi = $daftar_rata ? max($daftar_rata) : 0;
$terendah = $daftar_rata ? min($daftar_rata) : 0;

// Mengecek apakah pengguna sedang membuka mode detail (?detail=index)
$detail_id = isset($_GET['detail']) ? (int) $_GET['detail'] : null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Pengolahan Nilai Ujian</title>
    <style>
        /* Mengatur tampilan dasar halaman */
        body { font-family: Arial, sans-serif; margin: 20px; font-size: 14px; color: #333; }
        /* Mengatur kop sekolah rata tengah */
        .kop { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        /* Mengatur kotak form input di tengah */
        form { width: 320px; margin: 0 auto 25px; }
        /* Mengatur input agar lebar penuh */
        input { width: 100%; padding: 6px; margin: 4px 0 10px; box-sizing: border-box; }
        /* Mengatur tombol hijau Tambah Data dan biru Kembali */
        button, .btn { background: #28a745; color: #fff; border: none; padding: 8px 14px; cursor: pointer; text-decoration: none; border-radius: 4px; display: inline-block; }
        .btn { background: #007bff; margin-top: 15px; }
        /* Mengatur tampilan tabel */
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
    </style>
</head>
<body>

    <!-- Bagian Kop Sekolah dengan Logo -->
    <div class="kop">
        <!-- Menampilkan gambar logo sekolah dari folder yang sama -->
        <img src="logo.jpg" alt="Logo SMK Negeri 1 Tengaran" style="width: 65px; height: auto;">
        <h3 style="margin: 5px 0;">Aplikasi Pengolahan Nilai Ujian<br>SMK Negeri 1 Tengaran</h3>
        <small>Jl. Darunnaim Desa Karangduren Kec. Tengaran Kab. Semarang</small>
    </div>

<?php if ($detail_id !== null && isset($_SESSION['siswa'][$detail_id])): 
    // Mengambil data siswa yang dipilih untuk ditampilkan detailnya
    $s = $_SESSION['siswa'][$detail_id];
    $h = hitungNilai($s);
?>
    <!-- TAMPILAN HALAMAN DETAIL -->
    <h3>Detail Nilai Siswa</h3>
    <table>
        <tr>
            <th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th>
            <th>Total</th><th>Tertinggi</th><th>Terendah</th><th>Rata-rata</th><th>Keterangan</th>
        </tr>
        <tr>
            <td><?= htmlspecialchars($s['nama']) ?></td>
            <td><?= $s['mat'] ?></td>
            <td><?= $s['bhs'] ?></td>
            <td><?= $s['ipa'] ?></td>
            <td><?= $h['total'] ?></td>
            <td><?= $h['max'] ?></td>
            <td><?= $h['min'] ?></td>
            <td><?= number_format($h['rata'], 2) ?></td>
            <td style="color: <?= $h['warna'] ?>; font-weight: bold;"><?= $h['status'] ?></td>
        </tr>
    </table>
    <!-- Tombol kembali ke halaman utama -->
    <a href="index.php" class="btn">Kembali</a>

<?php else: ?>
    <!-- TAMPILAN HALAMAN UTAMA -->
    <!-- Form input nilai siswa -->
    <form method="POST">
        Nama Siswa <input type="text" name="nama" required>
        Nilai Matematika <input type="number" name="mat" min="0" max="100" required>
        Nilai Bahasa <input type="number" name="bhs" min="0" max="100" required>
        Nilai IPA <input type="number" name="ipa" min="0" max="100" required>
        <button type="submit">Tambah Data</button>
    </form>

    <h4>Daftar Nilai Siswa</h4>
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
            <td><?= htmlspecialchars($s['nama']) ?></td>
            <td><?= $s['mat'] ?></td>
            <td><?= $s['bhs'] ?></td>
            <td><?= $s['ipa'] ?></td>
            <td><?= $h['total'] ?></td>
            <td><?= number_format($h['rata'], 2) ?></td>
            <td style="color: <?= $h['warna'] ?>; font-weight: bold;"><?= $h['status'] ?></td>
            <!-- Mengarahkan ke halaman yang sama dengan parameter ?detail=index -->
            <td><a href="?detail=<?= $i ?>">Detail</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <!-- Menampilkan nilai rata-rata tertinggi dan terendah -->
    <p>
        <strong>Nilai Rata-rata Tertinggi:</strong> <?= number_format($tertinggi, 2) ?> | 
        <strong>Nilai Rata-rata Terendah:</strong> <?= number_format($terendah, 2) ?>
    </p>
<?php endif; ?>

</body>
</html>
