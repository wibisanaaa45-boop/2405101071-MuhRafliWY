<?php
include "koneksi.php";

// nama tabel => [judul, kolom kunci, daftar kolom]
$TABEL = [
  "mahasiswa"      => ["Latihan: Data Mahasiswa", "npm", ["npm"=>"NPM", "nama"=>"Nama", "alamat"=>"Alamat", "kelas"=>"Kelas"]],
  "anggota_perpus" => ["Tugas: Perpustakaan Kota Madiun", "id", ["nama"=>"Nama", "alamat"=>"Alamat", "judul_buku"=>"Judul Buku", "tgl_pinjam"=>"Tanggal Pinjam"]],
  "servis_motor"   => ["Tugas: Service Motor", "id", ["nama"=>"Nama Pemilik", "plat_nomor"=>"Plat Nomor", "jenis_motor"=>"Jenis Motor", "keluhan"=>"Keluhan", "tgl_servis"=>"Tanggal Servis"]],
  "pasien"         => ["Tugas: Klinik Sehat", "id", ["nama"=>"Nama Pasien", "alamat"=>"Alamat", "umur"=>"Umur", "keluhan"=>"Keluhan", "tgl_periksa"=>"Tanggal Periksa"]],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Modul 8 - Menampilkan Data dari Database</title>
<style>
body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
.halaman { max-width: 880px; margin: auto; }
.judul { background: #1d4ed8; color: white; padding: 4px 20px; border-radius: 8px; }
.bagian { margin: 30px 0; }
.bagian > h2 { border-bottom: 3px solid #1d4ed8; padding-bottom: 4px; }
.table { border-collapse: collapse; }
.table th { background: #1d4ed8; color: white; }
.table th, .table td { padding: 6px 14px; border: 1px solid #9ca3af; }
input { padding: 6px; }
</style>
</head>
<body>
<div class="halaman">
<div class="judul"><h1>Modul 8 - Menampilkan Data dari Database</h1><h3>www.unipma.ac.id</h3></div>
<p><a href="#mahasiswa">Mahasiswa</a> | <a href="#anggota_perpus">Perpustakaan</a> | <a href="#servis_motor">Service Motor</a> | <a href="#pasien">Klinik Sehat</a></p>
<?php
$teks = ["input"=>"Data berhasil di input.", "update"=>"Data berhasil di update.", "hapus"=>"Data berhasil di hapus.",
         "gagal"=>"Data gagal disimpan. Periksa isian (data wajib atau NPM mungkin sudah ada)."];
echo "<p><b>" . ($teks[$_GET["pesan"] ?? ""] ?? "") . "</b></p>";

foreach ($TABEL as $t => [$judul, $kunci, $kolom]) {
  $lama = null;
?>
<section class="bagian" id="<?php echo $t; ?>">
  <h2><?php echo $judul; ?></h2>
  <table class="table">
    <tr><?php foreach ($kolom as $label) echo "<th>$label</th>"; ?></tr>
    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM $t ORDER BY $kunci") or die(mysqli_error($koneksi));
    while ($data = mysqli_fetch_array($query)) { ?>
    <tr>
      <?php foreach ($kolom as $k => $label) echo "<td>" . htmlspecialchars($data[$k]) . "</td>"; ?>
    </tr>
    <?php } ?>
  </table>

</section>
<?php } ?>
</div>
</body>
</html>
