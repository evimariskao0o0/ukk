<?php // membuka kode PHP
session_start(); // mulai session supaya data yang ditambah tidak hilang saat pindah halaman

function hitungRataRata($nilai) { return array_sum($nilai) / count($nilai); } // hitung rata-rata: jumlah semua nilai dibagi banyaknya mapel
function tentukanKeterangan($rata) { return ($rata >= 70) ? 'Lulus' : 'Tidak Lulus'; } // jika rata-rata 70 atau lebih = Lulus, jika tidak = Tidak Lulus

if (!isset($_SESSION['siswa'])) { $_SESSION['siswa'] = []; } // jika belum ada, mulai dengan daftar siswa kosong (siswa ditambah lewat form)

if ($_SERVER['REQUEST_METHOD'] == 'POST') { // jika tombol Tambah Data ditekan (form dikirim)
    $_SESSION['siswa'][] = [ // tambahkan siswa baru di akhir daftar
        'nama'  => $_POST['nama'], // nama dari form
        'nilai' => ['Matematika' => (float) $_POST['matematika'], 'Bahasa' => (float) $_POST['bahasa'], 'IPA' => (float) $_POST['ipa']], // 3 nilai dari form
    ]; // akhir data siswa baru
    header('Location: index.php'); // muat ulang halaman supaya form tidak terkirim dua kali
    exit; // hentikan program
} // akhir if

$data = $_SESSION['siswa']; // ambil semua data siswa
$detail = isset($_GET['detail']); // bernilai true jika ada ?detail=... di URL (artinya halaman detail)
?>
<!DOCTYPE html> <!-- dokumen HTML5 -->
<html lang="id"> <!-- awal dokumen -->
<head> <!-- awal kepala dokumen -->
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- pengkodean karakter dan tampilan di layar HP -->
    <title><?= $detail ? 'Detail Nilai Siswa' : 'Aplikasi Pengolahan Nilai Ujian' ?></title> <!-- judul tab sesuai halaman -->
    <link rel="stylesheet" href="style.css"> <!-- memanggil file CSS -->
</head> <!-- akhir kepala dokumen -->
<body class="<?= $detail ? 'halaman-detail' : '' ?>"> <!-- awal isi halaman -->

<?php if ($detail): ?> <!-- ===== HALAMAN DETAIL ===== -->
    <h3 class="judul-detail">Detail Nilai Siswa</h3> <!-- judul halaman detail -->
    <?php $s = is_numeric($_GET['detail']) ? ($data[(int) $_GET['detail']] ?? null) : null; ?> <!-- ambil siswa sesuai nomor di URL (kosong jika bukan angka atau tidak ada) -->
    <?php if ($s): ?> <!-- jika siswa ditemukan -->
        <?php $rata = hitungRataRata($s['nilai']); $ket = tentukanKeterangan($rata); ?> <!-- hitung rata-rata dan tentukan Lulus / Tidak Lulus -->
        <table class="tabel-detail"> <!-- tabel detail -->
            <thead><tr><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Rata-rata</th><th>Keterangan</th></tr></thead> <!-- judul kolom -->
            <tbody><tr> <!-- isi tabel: satu baris data siswa -->
                <td><?= htmlspecialchars($s['nama']) ?></td><td><?= $s['nilai']['Matematika'] ?></td><td><?= $s['nilai']['Bahasa'] ?></td><td><?= $s['nilai']['IPA'] ?></td> <!-- nama (diamankan dari kode jahat), nilai Matematika, Bahasa, IPA -->
                <td><?= number_format($rata, 2) ?></td><td class="<?= $ket == 'Lulus' ? 'lulus' : 'tidak-lulus' ?>"><?= $ket ?></td> <!-- rata-rata 2 desimal dan keterangan (hijau/merah) -->
            </tr></tbody> <!-- akhir baris dan isi tabel -->
        </table> <!-- akhir tabel detail -->
    <?php else: ?> <!-- jika siswa tidak ditemukan -->
        <p class="error">Data siswa tidak ditemukan.</p> <!-- pesan kesalahan -->
    <?php endif; ?> <!-- akhir if -->
    <p><a href="index.php">&laquo; Kembali ke Daftar Nilai</a></p> <!-- link kembali ke halaman utama -->

<?php else: ?> <!-- ===== HALAMAN UTAMA ===== -->
    <header class="header"> <!-- awal header sekolah -->
        <img src="logo.png" alt="Logo SMK Negeri 1 Tengaran" class="logo"><h1>Aplikasi Pengolahan Nilai Ujian</h1><h2>SMK Negeri 1 Tengaran</h2><p>Jl. Darul'Islam Desa Karangduren Kec. Tengaran Kab. Semarang</p> <!-- logo, judul aplikasi, nama sekolah, alamat -->
    </header> <!-- akhir header -->
    <hr class="garis"> <!-- garis pemisah ganda di bawah header -->

    <main class="konten"> <!-- awal konten utama -->
        <form method="post" action="index.php" class="form"> <!-- form input data, dikirim dengan POST -->
            <label for="nama">Nama Siswa:</label><input type="text" id="nama" name="nama" required> <!-- label dan kolom nama siswa -->
            <label for="matematika">Nilai Matematika:</label><input type="number" id="matematika" name="matematika" min="0" max="100" step="any" required> <!-- label dan kolom nilai Matematika (0-100) -->
            <label for="bahasa">Nilai Bahasa:</label><input type="number" id="bahasa" name="bahasa" min="0" max="100" step="any" required> <!-- label dan kolom nilai Bahasa (0-100) -->
            <label for="ipa">Nilai IPA:</label><input type="number" id="ipa" name="ipa" min="0" max="100" step="any" required> <!-- label dan kolom nilai IPA (0-100) -->
            <button type="submit">Tambah Data</button> <!-- tombol kirim data -->
        </form> <!-- akhir form -->

        <h3 class="judul-tabel">Daftar Nilai Siswa</h3> <!-- judul tabel -->
        <table> <!-- awal tabel daftar nilai -->
            <thead><tr><th>No</th><th>Nama</th><th>Matematika</th><th>Bahasa</th><th>IPA</th><th>Rata-rata</th><th>Keterangan</th><th>Detail</th></tr></thead> <!-- judul kolom -->
            <tbody> <!-- awal isi tabel -->
                <?php foreach ($data as $no => $s): ?> <!-- ulangi untuk setiap siswa -->
                    <?php $rata = hitungRataRata($s['nilai']); $ket = tentukanKeterangan($rata); ?> <!-- hitung rata-rata dan tentukan Lulus / Tidak Lulus -->
                    <tr> <!-- awal baris siswa -->
                        <td><?= $no + 1 ?></td><td><?= htmlspecialchars($s['nama']) ?></td><td><?= $s['nilai']['Matematika'] ?></td><td><?= $s['nilai']['Bahasa'] ?></td><td><?= $s['nilai']['IPA'] ?></td> <!-- nomor urut, nama (diamankan), nilai Matematika, Bahasa, IPA -->
                        <td><?= number_format($rata, 2) ?></td><td class="<?= $ket == 'Lulus' ? 'lulus' : 'tidak-lulus' ?>"><?= $ket ?></td><td><a href="index.php?detail=<?= $no ?>">Detail</a></td> <!-- rata-rata, keterangan (hijau/merah), link ke halaman detail -->
                    </tr> <!-- akhir baris siswa -->
                <?php endforeach; ?> <!-- akhir perulangan -->
            </tbody> <!-- akhir isi tabel -->
        </table> <!-- akhir tabel -->
    </main> <!-- akhir konten utama -->
<?php endif; ?> <!-- akhir pilihan halaman utama / detail -->

</body> <!-- akhir isi halaman -->
</html> <!-- akhir dokumen HTML -->
