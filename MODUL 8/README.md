# Modul 8 - Membuat Database dan Menampilkannya

## Tujuan
Mengoneksikan database ke website dan menampilkan datanya.

## Isi folder
| File | Keterangan |
|---|---|
| `index.php` | Menampilkan data mahasiswa dan 3 tugas formulir |
| `koneksi.php` | Koneksi ke database `unipma` |
| `database.sql` | Membuat database, tabel, dan 3 data contoh mahasiswa |

## Cara menjalankan
1. Salin folder `modul8_tampil_data` ke `C:\xampp\htdocs\`.
2. Di XAMPP Control Panel, klik **Start** pada Apache dan MySQL.
3. Buka http://localhost/phpmyadmin > tab **Import** > pilih `database.sql` > **Go**.
   Cukup sekali; database yang sama dipakai modul 8, 9, dan 10.
4. Buka http://localhost/modul8_tampil_data/

PHP tidak bisa dijalankan dengan Live Server atau klik dua kali.
Jika MySQL Anda memakai password, isi di `koneksi.php`.

## Catatan
- Tabel tugas masih kosong karena modul ini hanya menampilkan data. Input ada di modul 9.
- Modul meminta 3 file formulir `.html` terpisah; di sini digabung dalam 1 halaman.
- `mysql_*` dari modul diganti `mysqli_*`, karena `mysql_*` sudah dihapus sejak PHP 7.
- Data disimpan dengan *prepared statement* dan ditampilkan dengan `htmlspecialchars`.
- Kolom tiga formulir tugas ditentukan sendiri karena modul tidak menyebutkannya.
