# Mahira Jaya — Aplikasi Operasional PHP Native

Aplikasi PHP Native + MySQL untuk XAMPP. Fitur: autentikasi dan peran owner/operator, dashboard, CRUD barang, toko publik dengan pencarian/kategori, keranjang terpisah, checkout, profil akun, pengelolaan pesanan owner, penjualan dengan detail dan pembayaran, pembelian/kulakan, pembaruan stok dan riwayat stok, laporan penjualan/pembelian/persediaan/keuntungan kotor, ekspor CSV, bukti transaksi cetak, pengelolaan pengguna, kustomisasi identitas dan warna seluruh halaman, audit log, Light/Dark Mode, dan panduan backup.

## Instalasi lokal
1. Ekstrak folder `mahira_jaya_full` ke `C:\xampp\htdocs\mahira_jaya`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka `http://localhost/phpmyadmin`, lalu impor `database/mahira_jaya.sql`.
4. Periksa `config/database.php`. Default XAMPP: host `127.0.0.1`, database `mahira_jaya`, user `root`, password kosong. Sesuaikan jika berbeda.
5. Buka `http://localhost/mahira_jaya/public/setup.php` dan buat akun pemilik pertama dengan kata sandi minimal 5 karakter.
6. Setelah akun berhasil dibuat, hapus `public/setup.php`.
7. Buka `http://localhost/mahira_jaya/public/` untuk melihat toko publik. Dashboard owner/operator dibuka lewat tautan **Masuk staf toko** di footer.
8. Dari menu Pengguna, buat akun operator. Jangan membagikan akun pemilik kepada operator.

## Upgrade toko publik untuk database yang sudah digunakan
1. Buat backup database terlebih dahulu.
2. Di phpMyAdmin pilih database `mahira_jaya` → Import → pilih `database/storefront_upgrade.sql` → Go. Migrasi ini dijalankan satu kali pada database lama; jangan impor ulang.
3. Impor `database/buyer_accounts_upgrade.sql` satu kali untuk mengaktifkan akun pembeli. Migrasi ini memerlukan migrasi storefront sebelumnya.
4. Buka menu **Tampilan toko** sebagai owner untuk mengatur identitas, warna, pengumuman, alamat singkat, jam buka, nomor WhatsApp, dan teks storefront. Alamat, jam buka, serta tautan WhatsApp akan ditampilkan di footer toko publik; nomor WhatsApp harus memakai kode negara, misalnya `6281234567890`.
5. Di **Data barang**, tambahkan deskripsi, unggah foto produk JPG/PNG/WebP (maksimal 5 MB), lalu tandai produk pilihan agar tampil di toko.
6. Bagikan `http://localhost/mahira_jaya/public/` kepada pelanggan. Pembeli mendaftar/masuk sebelum checkout.

Pembeli memiliki akun terpisah dari akun owner/operator; pendaftaran email dengan kata sandi minimal 5 karakter tersedia tanpa verifikasi email. Navigasi bawah pada ponsel menyediakan Belanja, Favorit, Keranjang, Pesanan, serta menu **Lainnya** untuk Profil dan Pusat bantuan. Favorit disimpan pada browser/perangkat yang digunakan. Keranjang juga tersimpan di browser; login pembeli diwajibkan sebelum checkout. Harga pada Data barang menerima format Rupiah Indonesia, misalnya `150.000` untuk Rp150.000 dan koma untuk nilai desimal. Semua akun dapat mengubah nama, informasi login, dan foto profil JPG/PNG/WebP maksimal 5 MB lewat menu **Profil**, serta mengganti kata sandi dengan verifikasi kata sandi saat ini. Owner dapat mengubah gaya menu bersama, nama tautan, urutan, dan visibilitas menu untuk staf dan pembeli dari **Tampilan toko**; menyembunyikan tautan tidak mengubah hak akses akun. Pesanan publik mengurangi stok saat checkout. Pembatalan oleh owner mengembalikan stok; saat status pesanan diubah menjadi **Selesai**, transaksi juga dicatat ke laporan dan bukti transaksi. Pembeli dapat melihat status melalui **Pesanan**. Transfer/QRIS tidak diverifikasi otomatis.

Untuk database lama, backup database terlebih dahulu, lalu impor `database/profile_photos_upgrade.sql` satu kali di phpMyAdmin setelah migrasi akun pembeli dan migrasi email staf (`database/password_reset_upgrade.sql`). Foto profil disimpan di `public/uploads/profiles` dan folder tersebut mencegah eksekusi skrip.

## Modul dan peran
- Owner: dashboard ringkasan, semua laporan, data barang, transaksi, pembelian, pengguna, audit log, dan penyesuaian stok.
- Operator: dashboard, data barang, penjualan, pembelian, dan persediaan. Menu laporan keuntungan dan manajemen pengguna dibatasi untuk owner.
- Hak akses juga diperiksa di sisi server.

## Akses smartphone pada Wi-Fi lokal
Jalankan Apache pada laptop. Jalankan `ipconfig` di Windows dan catat IPv4 adaptor Wi-Fi. Dari smartphone pada jaringan yang sama, buka `http://IP-LAPTOP/mahira_jaya/public/`. Jika diblokir, izinkan Apache pada profil jaringan Privat saja; jangan menonaktifkan firewall permanen. Aplikasi tidak dapat diakses dari server ini saat laptop mati.

## Lupa kata sandi dan email SMTP
Fitur reset mengirim tautan sekali pakai yang kedaluwarsa setelah satu jam. Formulir berlaku untuk akun pembeli maupun owner/operator. Owner mengisi/memperbarui email pemulihan staf dari menu **Pengguna**. Jawaban pada formulir reset tidak mengungkap apakah email terdaftar. Permintaan dibatasi lima kali per alamat IP dalam 15 menit.

1. Untuk database yang sudah berisi data, buat backup, lalu impor `database/password_reset_upgrade.sql` satu kali melalui phpMyAdmin. Jangan jalankan migrasi ini pada database baru yang dibuat dari `mahira_jaya.sql` (tabel reset dan kolom email staf sudah ada).
2. Atur variabel lingkungan Windows untuk proses Apache: `MAHIRA_SMTP_HOST`, `MAHIRA_SMTP_PORT`, `MAHIRA_SMTP_SECURITY` (`tls`, `ssl`, atau `none`), `MAHIRA_SMTP_USERNAME`, `MAHIRA_SMTP_PASSWORD`, `MAHIRA_SMTP_FROM_EMAIL`, dan `MAHIRA_SMTP_FROM_NAME`. Umumnya gunakan port 587 dengan `tls`; gunakan kredensial SMTP atau app password penyedia email, bukan kata sandi login email biasa. Jangan menyimpan kredensial SMTP dalam source code atau membagikannya.
3. Jika tautan reset harus dibuka lewat HP, atur `MAHIRA_APP_URL` ke alamat yang dapat dicapai HP, misalnya `http://192.168.1.20/mahira_jaya/public` (ganti alamat IP sesuai hasil `ipconfig`). Tanpa variabel ini, aplikasi membentuk alamat dari host yang sedang digunakan. Jangan gunakan `localhost` pada konfigurasi ini untuk email yang akan dibuka dari perangkat lain.
4. Setelah mengubah variabel lingkungan, tutup dan jalankan ulang XAMPP Control Panel/Apache agar Apache mewarisinya. Pastikan PC memiliki koneksi internet untuk SMTP dan HP masih berada pada Wi-Fi yang sama untuk membuka tautan reset lokal. Uji pengiriman sebelum dipakai; cek folder spam dan log PHP/Apache bila pengiriman gagal.

Untuk mengatur variabel, buka **System Properties → Advanced → Environment Variables** pada Windows, tambahkan variabel di bagian **User variables**, lalu mulai ulang XAMPP. `MAHIRA_APP_URL` bersifat opsional; variabel SMTP lainnya perlu diisi agar reset email berfungsi.

## Definisi perhitungan
- Penjualan bersih pada tahap ini = total transaksi yang tercatat; diskon dan retur belum disediakan.
- Harga pokok penjualan memakai harga beli produk yang disalin ke detail penjualan saat transaksi disimpan. Ini pendekatan sederhana; untuk evaluasi akuntansi lebih ketat, gunakan metode persediaan konsisten seperti FIFO/average.
- Keuntungan kotor = penjualan bersih dikurangi harga pokok barang terjual. Belum dikurangi biaya operasional, sehingga bukan keuntungan bersih.
- Pembelian meningkatkan stok setelah transaksi pembelian tersimpan.
- Transfer/QRIS hanya dicatat sebagai metode pembayaran, tidak diverifikasi otomatis.
- Pembelian dan penjualan dibungkus database transaction; stok divalidasi di server.

## Backup dan pemulihan
Backup: buka phpMyAdmin → pilih `mahira_jaya` → Export → Quick → SQL → Go, lalu simpan file di lokasi aman.
Pemulihan: buat/ pilih database `mahira_jaya`, buka Import, pilih file SQL backup, lalu Go. Uji pemulihan pada database uji sebelum mengandalkan backup. Jangan menimpa database operasional tanpa backup terbaru.

## Pengujian
Skenario tersedia di `docs/TEST_PLAN.md`. Kode belum dianggap teruji di lingkungan Anda sampai setiap skenario dijalankan pada XAMPP. Uji lebih dahulu dengan data contoh yang memang Anda masukkan sendiri. Jangan menggunakan aplikasi sebagai satu-satunya catatan keuangan sebelum proses backup dan validasi operasional rutin berjalan.
