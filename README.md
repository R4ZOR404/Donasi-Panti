Sistem Informasi Pengelolaan Donasi Panti Asuhan

PHP native + MySQL + AdminLTE 4, mengikuti pola SIAKAD (class `Database` di `config.php`).

Cara menjalankan

1. Salin folder ini ke `htdocs` (XAMPP) / `www` (Laragon) / `Sites` (MAMP), misal `htdocs/donasi-panti`.
2. Import `Database/donasi\\\_panti.sql` lewat phpMyAdmin (database `donasi\\\_panti` dibuat otomatis).
3. Sesuaikan `config.php` bila perlu (`$username`, `$password`, `$port`). Bawaan sama seperti SIAKAD: `root` / `root` / `3306`.
4. Buka `http://localhost/donasi-panti/`.

Login awal: **admin** / **admin123**

Struktur

* `config.php`   : class `Database` (show, getWhere, get, countWhere, del, insert, save, sql), tidak diubah dari SIAKAD kecuali nama database
* `helper.php`   : fungsi bantu (esc, h, rupiah, tglIndo, flash, redirect, mulaiHalaman)
* `index.php`    : halaman login + pembuatan session
* `logout.php`   : menghapus session
* `admin/`       : dashboard dan halaman pengelolaan (index.php = layout, route.php = pengarah halaman `?page=`)
* `Database/`    : skrip SQL

Fitur (sesuai proposal)

1. Login dan logout pengurus (session)
2. CRUD donatur
3. Donasi uang (nominal, tanggal, metode)
4. Donasi barang (nama barang, jumlah, satuan, tanggal)
5. Pencarian riwayat donasi per donatur
6. Laporan penerimaan donasi per periode (bisa dicetak)

Catatan

* Semua operasi database memakai class `Database`. Nilai yang masuk ke `get/getWhere/countWhere/del/save/sql` dibersihkan dengan `esc()` karena class menyusun kondisi sebagai teks; `insert()` sudah memakai placeholder.
* Tabel `donasi` memiliki kolom tambahan `metode` untuk metode donasi uang (Tunai/Transfer/QRIS/E-Wallet).
* Password disimpan dengan `md5` agar sama dengan SIAKAD.

