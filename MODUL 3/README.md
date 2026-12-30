# Modul 3 – Form HTML

**Nama:** Muhammad Rafli Wibisana Yuan
**NIM:** 2405101071
**Kelas:** 5D

## Isi Folder

| File | Keterangan |
|------|-----------|
| `formulir.html` | Latihan praktikum (kode asli dari modul, apa adanya) |
| `formulir_perbaikan.html` | Tugas (a) perbaikan source code dan (b) penyusunan serapi mungkin |
| `Formulir_Perpuskotamadiun.html` | Tugas (c) formulir pendaftaran anggota Perpustakaan Kota Madiun |
| `Formulir_kliniksehat.html` | Tugas (d) formulir pendaftaran pasien Klinik Sehat |

Cara menjalankan: buka file `.html` langsung di web browser.

## Latihan: `formulir.html`
Form berisi input text, password, radio, checkbox, select, textarea, dan tombol submit, sesuai kode di modul.

## Tugas (a) & (b): Perbaikan dan Kerapian Kode
Perbaikan yang dilakukan di `formulir_perbaikan.html`:

1. **Atribut `action`** semula `" formulir.html"` (ada spasi di depan), diperbaiki menjadi `"formulir.html"`.
2. **Teks "Nama Kamu"** semula ditaruh di `value` sehingga ikut terkirim sebagai data. Diganti `placeholder`, sehingga hanya menjadi petunjuk.
3. **Checkbox hobi** semula memakai tiga `name` berbeda (`hobi_baca`, `hobi_nulis`, `hobi_mancing`). Diganti satu `name="hobi[]"` dengan `value` berbeda, sehingga data terkumpul sebagai satu array.
4. **Atribut `value` pada option** semula tidak konsisten (Jakarta dan Semarang bernilai "Kota ...", Bandung tanpa `value`). Dibuat seragam.
5. **Teks default textarea** semula berada di antara tag sehingga ikut membawa spasi/baris baru. Diganti `placeholder`.
6. **Tag `<label>`** ditambahkan pada setiap input dengan `for`/`id`, sehingga mengklik teks label ikut memilih inputnya (sesuai poin evaluasi modul).
7. **Struktur dokumen** dilengkapi `lang="id"`, `<meta charset="UTF-8">`, dan `<meta name="viewport">`.
8. **Kerapian:** indentasi konsisten, setiap baris field dibungkus `<p>` (menggantikan `<br />`), dan semua tag ditulis dengan huruf kecil dan rapi.

## Tugas (c): `Formulir_Perpuskotamadiun.html`
Field: NIK, nama lengkap, jenis kelamin (radio), alamat (textarea), kecamatan (select), pekerjaan (select), minat bacaan (checkbox), password akun (password), catatan (textarea), tombol daftar (submit).

## Tugas (d): `Formulir_kliniksehat.html`
Field: nama pasien, tanggal lahir, jenis kelamin (radio), telepon, alamat (textarea), poli tujuan (select), jenis pembayaran (radio), hari kunjungan (checkbox), keluhan (textarea), tombol daftar berobat (submit).

## Tag yang Digunakan (sesuai Evaluasi)
`<form>`, `<input>` (text, password, checkbox, radio, submit), `<textarea>`, `<select>`, `<label>`.
