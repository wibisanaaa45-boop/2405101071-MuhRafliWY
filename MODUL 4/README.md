# Modul 4 – CSS (Cascading Style Sheets)

**Nama:** Muhammad Rafli Wibisana Yuan
**NIM:** 2405101071
**Kelas:** 5D

## Isi Folder

| File | Materi |
|------|--------|
| `01_inline.html` | Inline style |
| `02_embedded.html` | Embedded style (`<style>` di `<head>`) |
| `03_latihan1.html` | **Latihan 1**: embedded style h1 dan p |
| `04_linked.html` + `styles.css` | Linked style (file CSS terpisah) |
| `05_latihan2_class.html` | **Latihan 2**: style dengan class |
| `06_tabel_dasar.html` | Style tabel (table, tr, th, td) |
| `07_tabel_id.html` | Pentabelan menggunakan CSS id |
| `08_tabel_class.html` | Style tabel menggunakan class |

Cara menjalankan: buka file `.html` di web browser. `04_linked.html` harus berada satu folder dengan `styles.css`.

## Komponen CSS
- **Selector**: elemen yang diberi gaya (contoh `body`, `h1`).
- **Property**: aspek yang diatur (contoh `background`).
- **Value**: nilai property (contoh `green`).
- **Declaration**: isi di dalam `{ }`.

---

# Laporan Praktikum

> Ambil screenshot hasil tiap file di browser, lalu tempel pada bagian **Screenshot**.

## 1. Inline Style (`01_inline.html`)
**Penjelasan:** CSS ditulis langsung di atribut `style` pada tag HTML. Tag `<h1>` diberi `style="color:blue"`, jadi hanya heading itu yang berwarna biru.
**Hasil:** teks "This is a Blue Heading" berwarna biru.
**Screenshot:** _(tempel di sini)_

## 2. Embedded Style (`02_embedded.html`)
**Penjelasan:** Style dideklarasikan di antara `<head><style> ... </style></head>`. `body` diberi latar `lightgrey`, `h1` berwarna biru, `p` berwarna hijau.
**Hasil:** latar abu-abu muda, judul biru, paragraf hijau.
**Screenshot:** _(tempel di sini)_

## 3. Latihan 1 (`03_latihan1.html`)
**Penjelasan:** `h1` diatur berwarna biru, font Verdana, ukuran 300%. `p` diatur berwarna merah, font Courier, ukuran 160%.
**Hasil:** judul besar biru berfont Verdana, paragraf merah berfont Courier.
**Screenshot:** _(tempel di sini)_

## 4. Linked Style (`04_linked.html` dan `styles.css`)
**Penjelasan:** Style ditulis di file terpisah `styles.css` dan dipanggil lewat `<link rel="stylesheet" href="styles.css">` di `<head>`. File CSS memuat aturan untuk `p`, `#msg`, dan `#error`.
**Catatan:** aturan `p` memiliki `display: none`, sehingga **paragraf tidak tampil** di browser. Hanya heading yang terlihat. Ini sesuai kode modul dan menunjukkan bahwa `display:none` menyembunyikan elemen sepenuhnya.
**Screenshot:** _(tempel di sini)_

## 5. Latihan 2: Class (`05_latihan2_class.html`)
**Penjelasan:** Selector `p.error` hanya berlaku pada paragraf yang memiliki `class="error"`.
**Hasil:** paragraf ke-2 dan ke-4 berwarna hijau, paragraf ke-1 dan ke-3 tetap hitam (warna bawaan).
**Screenshot:** _(tempel di sini)_

## 6. Style Tabel Dasar (`06_tabel_dasar.html`)
**Penjelasan:** Selector `table, th, td` memberi border 1px solid black, `border-collapse: collapse` menyatukan garis border menjadi satu. `th, td` diberi padding 5px dan teks rata kiri. (Gambar kode pada modul kurang jelas terbaca, jadi contoh ini disusun ulang dengan prinsip yang sama.)
**Screenshot:** _(tempel di sini)_

## 7. Pentabelan dengan CSS Id (`07_tabel_id.html`)
**Penjelasan:** Selector `table#t01` hanya berlaku pada tabel ber-`id="t01"`: lebar 100% dan latar `#f1f1c1`. Tabel pertama memakai inline style `width:100%` tanpa warna latar.
**Hasil:** tabel pertama berlatar putih, tabel kedua berlatar kuning pucat.
**Screenshot:** _(tempel di sini)_

## 8. Style Tabel dengan Class (`08_tabel_class.html`)
**Penjelasan:** Selector `table.names` berlaku pada semua tabel ber-`class="names"`. Beda dengan id, class bisa dipakai berulang pada banyak elemen.
**Hasil:** tabel kedua berlatar `#f1f1c1`, tabel pertama tidak.
**Screenshot:** _(tempel di sini)_

## Kesimpulan
CSS dapat diterapkan dengan tiga cara: **inline**, **embedded**, dan **linked**. Selector dapat berupa tag, `#id` (unik, satu elemen), atau `.class` (bisa dipakai banyak elemen).
