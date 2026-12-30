# Modul 10 - Update dan Delete Data

## Tujuan
Mengubah dan menghapus data di database dengan PHP.

## Isi folder
| File | Keterangan |
|---|---|
| `index.php` | Tampil, input, edit, dan hapus (mahasiswa dan 3 formulir) |
| `koneksi.php` | Koneksi ke database `unipma` |
| `database.sql` | Membuat database, tabel, dan 3 data contoh mahasiswa |

## Cara menjalankan
1. Salin folder `modul10_update_delete` ke `C:\xampp\htdocs\`.
2. Di XAMPP Control Panel, klik **Start** pada Apache dan MySQL.
3. Buka http://localhost/phpmyadmin > tab **Import** > pilih `database.sql` > **Go**.
   Cukup sekali; database yang sama dipakai modul 8, 9, dan 10.
4. Buka http://localhost/modul10_update_delete/

PHP tidak bisa dijalankan dengan Live Server atau klik dua kali.
Jika MySQL Anda memakai password, isi di `koneksi.php`.

## Catatan
- NPM tidak bisa diubah saat edit, karena dipakai sebagai kunci UPDATE.
- `mysql_*` dari modul diganti `mysqli_*`, karena `mysql_*` sudah dihapus sejak PHP 7.
- Data disimpan dengan *prepared statement* dan ditampilkan dengan `htmlspecialchars`.
- Kolom tiga formulir tugas ditentukan sendiri karena modul tidak menyebutkannya.
