<?php
include "koneksi.php";

// nama tabel => [judul, kolom kunci, daftar kolom]
$TABEL = [
  "mahasiswa"      => ["Latihan: Data Mahasiswa", "npm", ["npm"=>"NPM", "nama"=>"Nama", "alamat"=>"Alamat", "kelas"=>"Kelas"]],
  "anggota_perpus" => ["Tugas: Perpustakaan Kota Madiun", "id", ["nama"=>"Nama", "alamat"=>"Alamat", "judul_buku"=>"Judul Buku", "tgl_pinjam"=>"Tanggal Pinjam"]],
  "servis_motor"   => ["Tugas: Service Motor", "id", ["nama"=>"Nama Pemilik", "plat_nomor"=>"Plat Nomor", "jenis_motor"=>"Jenis Motor", "keluhan"=>"Keluhan", "tgl_servis"=>"Tanggal Servis"]],
  "pasien"         => ["Tugas: Klinik Sehat", "id", ["nama"=>"Nama Pasien", "alamat"=>"Alamat", "umur"=>"Umur", "keluhan"=>"Keluhan", "tgl_periksa"=>"Tanggal Periksa"]],
];

// ---------- proses form ----------
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($TABEL[$_POST["tabel"] ?? ""])) {
  $t = $_POST["tabel"];
  [$judul, $kunci, $kolom] = $TABEL[$t];
  $aksi = $_POST["aksi"] ?? "";
  if ($aksi == "hapus") {
    $id = $_POST["kunci"] ?? "";
    $stmt = mysqli_prepare($koneksi, "DELETE FROM $t WHERE $kunci=?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    mysqli_stmt_execute($stmt);
    header("location:" . basename(__FILE__) . "?pesan=hapus#$t");
    exit;
  }

  $data = [];
  foreach ($kolom as $k => $label) $data[$k] = trim($_POST[$k] ?? "");
  $ubah = $data;
  unset($ubah[$kunci]);
  $hasil = "gagal";
  try {
    if ($aksi == "input" && !in_array("", $data, true)) {
      $sql = "INSERT INTO $t (" . implode(",", array_keys($data)) . ") VALUES (" . implode(",", array_fill(0, count($data), "?")) . ")";
      $isi = array_values($data);
      $stmt = mysqli_prepare($koneksi, $sql);
    }
    if ($aksi == "update" && !in_array("", $ubah, true)) {
      $set = implode("=?, ", array_keys($ubah)) . "=?";   // kolom kunci tidak ikut diubah
      $isi = array_values($ubah);
      $isi[] = $_POST["kunci"] ?? "";
      $stmt = mysqli_prepare($koneksi, "UPDATE $t SET $set WHERE $kunci=?");
    }
    if (isset($stmt)) {
      mysqli_stmt_bind_param($stmt, str_repeat("s", count($isi)), ...$isi);   // prepared statement
      if (mysqli_stmt_execute($stmt)) $hasil = $aksi;
    }
  } catch (mysqli_sql_exception $e) {
    $hasil = "gagal";
  }
  header("location:" . basename(__FILE__) . "?pesan=$hasil#$t");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Modul 10 - Update dan Delete Data</title>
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
<div class="judul"><h1>Modul 10 - Update dan Delete Data</h1><h3>www.unipma.ac.id</h3></div>
<p><a href="#mahasiswa">Mahasiswa</a> | <a href="#anggota_perpus">Perpustakaan</a> | <a href="#servis_motor">Service Motor</a> | <a href="#pasien">Klinik Sehat</a></p>
<?php
$teks = ["input"=>"Data berhasil di input.", "update"=>"Data berhasil di update.", "hapus"=>"Data berhasil di hapus.",
         "gagal"=>"Data gagal disimpan. Periksa isian (data wajib atau NPM mungkin sudah ada)."];
echo "<p><b>" . ($teks[$_GET["pesan"] ?? ""] ?? "") . "</b></p>";

foreach ($TABEL as $t => [$judul, $kunci, $kolom]) {
  // jika tombol Edit diklik, isi form dengan data yang dipilih
  $lama = null;
  if (($_GET["tabel"] ?? "") == $t && isset($_GET["edit"])) {
    $stmt = mysqli_prepare($koneksi, "SELECT * FROM $t WHERE $kunci=?");
    mysqli_stmt_bind_param($stmt, "s", $_GET["edit"]);
    mysqli_stmt_execute($stmt);
    $lama = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
  }
?>
<section class="bagian" id="<?php echo $t; ?>">
  <h2><?php echo $judul; ?></h2>
  <table class="table">
    <tr><?php foreach ($kolom as $label) echo "<th>$label</th>"; ?><th>Opsi</th></tr>
    <?php
    $query = mysqli_query($koneksi, "SELECT * FROM $t ORDER BY $kunci") or die(mysqli_error($koneksi));
    while ($data = mysqli_fetch_array($query)) { ?>
    <tr>
      <?php foreach ($kolom as $k => $label) echo "<td>" . htmlspecialchars($data[$k]) . "</td>"; ?>
      <td>
        <a href="?tabel=<?php echo $t; ?>&edit=<?php echo urlencode($data[$kunci]); ?>#<?php echo $t; ?>">Edit</a>
        <form method="post" style="display:inline" onsubmit="return confirm('Hapus data ini?')">
          <input type="hidden" name="tabel" value="<?php echo $t; ?>">
          <input type="hidden" name="kunci" value="<?php echo htmlspecialchars($data[$kunci]); ?>">
          <button name="aksi" value="hapus">Hapus</button>
        </form>
      </td>
    </tr>
    <?php } ?>
  </table>

  <h3><?php echo $lama ? "Edit data" : "Input data baru"; ?></h3>
  <form method="post">
    <input type="hidden" name="tabel" value="<?php echo $t; ?>">
    <input type="hidden" name="kunci" value="<?php echo htmlspecialchars($lama[$kunci] ?? ""); ?>">
    <table>
    <?php foreach ($kolom as $k => $label) {
      $tipe = str_starts_with($k, "tgl") ? "date" : ($k == "umur" ? "number" : "text"); ?>
      <tr>
        <td><?php echo $label; ?></td>
        <td><input type="<?php echo $tipe; ?>" name="<?php echo $k; ?>" required
             value="<?php echo htmlspecialchars($lama[$k] ?? ""); ?>"
             <?php if ($lama && $k == $kunci) echo "readonly"; ?>></td>
      </tr>
    <?php } ?>
      <tr><td></td><td><button name="aksi" value="<?php echo $lama ? "update" : "input"; ?>">Simpan</button></td></tr>
    </table>
  </form>
</section>
<?php } ?>
</div>
</body>
</html>
