# Skenario Pengujian Aplikasi Mahira Jaya

Jalankan di XAMPP. Catat hasil aktual; jangan menganggap lulus sebelum benar-benar diuji.

| ID | Langkah | Hasil yang diharapkan |
|---|---|---|
| AUTH-01 | Buka URL dashboard staf tanpa login | Dialihkan ke login staf |
| AUTH-02 | Login dengan akun valid | Dashboard terbuka |
| AUTH-03 | Login salah | Ditolak dengan pesan generik |
| AUTH-04 | Logout dengan tombol | Sesi dihapus |
| ROLE-01 | Operator membuka Pengguna/Audit/Keuntungan | Ditolak server |
| PROD-01 | Tambah barang dengan kode unik | Tersimpan dan stok awal tercatat |
| PROD-02 | Tambah barang dengan kode duplikat | Ditolak, tidak ada data duplikat |
| SALE-01 | Penjualan valid dan tunai cukup | Transaksi tersimpan, stok berkurang, bukti tampil |
| SALE-02 | Penjualan melebihi stok | Ditolak dan stok tidak berubah |
| SALE-03 | Penjualan tunai kurang bayar | Ditolak |
| SALE-04 | Penjualan transfer/QRIS | Metode tersimpan; tidak dianggap terverifikasi otomatis |
| PUR-01 | Catat pembelian barang valid | Pembelian tersimpan dan stok bertambah |
| STOCK-01 | Sesuaikan stok sebagai owner dengan alasan | Stok dan riwayat berubah |
| STOCK-02 | Operator mengirim POST penyesuaian langsung | Ditolak oleh pemeriksaan peran |
| REPORT-01 | Filter tanggal laporan penjualan | Data sesuai rentang |
| REPORT-02 | Ekspor CSV | CSV sesuai jenis laporan/filter |
| PROFIT-01 | Periksa keuntungan kotor | Penjualan dikurangi HPP dari snapshot harga beli |
| UI-01 | Ubah tema lalu muat ulang | Tema tetap pada browser yang sama |
| UI-02 | Buka pada smartphone | Layout menyesuaikan layar |
| UI-03 | Buka menu Lainnya pada desktop dan smartphone; pilih setiap tautan | Menu terbuka di atas konten, tidak terpotong, dan membuka halaman yang benar; Escape/klik di luar menutup menu |
| UI-04 | Pilih setiap jenis laporan | Tabel dan ringkasan sesuai pilihan: penjualan, pembelian, persediaan, atau keuntungan kotor |
| SHOP-01 | Buka toko publik tanpa login, cari produk, pilih kategori, urutkan harga, dan pindah halaman | Produk aktif sesuai filter; produk nonaktif tidak terlihat |
| SHOP-02 | Tambah beberapa produk ke keranjang, ubah jumlah, muat ulang halaman | Keranjang tersimpan di browser, total terhitung, dan produk dapat dihapus |
| SHOP-03 | Checkout dengan data valid | Pesanan tercatat, stok berkurang atomik, dan riwayat stok mencatat pesanan publik |
| SHOP-03A | Buka alamat dasar website tanpa login owner/operator | Toko publik tampil sebagai halaman awal, bukan dashboard atau login staf |
| SHOP-03B | Pembeli mencoba checkout tanpa akun | Checkout ditahan dan diarahkan masuk/daftar; keranjang tetap tersimpan di browser |
| SHOP-03C | Daftar akun pembeli, login, lalu checkout | Pesanan terkait ke akun pembeli dan hanya dapat dibuat setelah login |
| SHOP-03D | Buka Pesanan saya dengan akun pembeli | Hanya pesanan milik akun aktif ditampilkan dengan tahapan status |
| SHOP-03E | Pesanan berhasil dibuat | Keranjang browser dibersihkan dan nomor pesanan tampil |
| SHOP-04 | Kirim checkout dengan jumlah melebihi stok atau produk nonaktif | Ditolak tanpa membuat pesanan atau mengubah stok |
| SHOP-05 | Owner membatalkan pesanan yang belum selesai | Status berubah dan stok kembali tepat satu kali |
| SHOP-06 | Owner memproses pesanan sampai selesai | Penjualan tercatat sekali, masuk laporan, dan bukti transaksi dapat dicetak |
| SHOP-07 | Operator mencoba membuka/mengubah pesanan atau pengaturan toko | Ditolak oleh pemeriksaan peran di server |
| OWNER-01 | Ubah nama, warna, promosi, dan kontak toko sebagai owner | Header/footer/aksen seluruh halaman dan storefront memakai pengaturan baru |
| OWNER-02 | Simpan perubahan tampilan dengan warna atau nomor telepon tidak valid | Ditolak dengan pesan validasi; pengaturan lama tetap berlaku |
| NET-01 | Akses via IP laptop pada Wi-Fi sama | Halaman terbuka jika Apache/firewall mengizinkan |
| DB-01 | Matikan MySQL | Pesan umum tanpa rincian kredensial |

## Catatan batasan
- Tidak ada integrasi payment gateway atau verifikasi pembayaran otomatis.
- Belum ada PWA/sinkronisasi offline.
- Belum ada retur, diskon, multi-gudang, pembelian kredit, atau laporan akuntansi lengkap.
- Keuntungan kotor bukan keuntungan bersih.
- Sistem awal tidak menyediakan penghapusan transaksi karena itu dapat merusak audit; koreksi transaksi terkontrol merupakan pengembangan lanjutan.
- Audit log mencatat sejumlah tindakan penting, tetapi bukan mekanisme anti-tamper tingkat enterprise.
