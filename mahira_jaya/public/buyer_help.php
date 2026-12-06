<?php
require_once dirname(__DIR__).'/app/bootstrap.php';
require_storefront_schema();
require_customer();
$settings=store_settings();
$phone=preg_replace('/\D+/','',(string)($settings['store_phone']??''));
page_title('Bantuan pembeli');require dirname(__DIR__).'/app/views/header.php';
?>
<section class="orders-hero buyer-help-hero"><div><p class="eyebrow">KAMI SIAP MEMBANTU</p><h1>Pusat bantuan <span class="hero-sparkle">✦</span></h1><p>Temukan jawaban seputar belanja, pembayaran, dan pesanan Anda.</p></div><?php if(strlen($phone)>=8):?><a class="btn btn-primary" href="https://wa.me/<?=e($phone)?>" target="_blank" rel="noopener noreferrer">Hubungi toko <span aria-hidden="true">↗</span></a><?php endif;?></section>
<section class="glass card buyer-help-card">
  <h2>Pertanyaan yang sering diajukan</h2>
  <div class="buyer-help-list">
    <details><summary>Bagaimana cara membuat pesanan?</summary><p>Pilih produk dari menu Belanja, tekan Pesan sekarang atau tambahkan ke Keranjang, lalu lanjutkan ke checkout.</p></details>
    <details><summary>Bagaimana cara melihat status pesanan?</summary><p>Buka menu Pesanan untuk memantau status pesanan dan rincian produk. Status diperbarui oleh pihak toko.</p></details>
    <details><summary>Bagaimana cara membayar pesanan?</summary><p>Pilihan pembayaran tersedia saat checkout. Transfer bank dan QRIS menunggu konfirmasi dari toko; ikuti instruksi yang diberikan oleh toko.</p></details>
    <details><summary>Bagaimana cara mengubah data akun?</summary><p>Buka menu Lainnya lalu Profil untuk memperbarui nama, email, kata sandi, atau foto profil.</p></details>
    <details><summary>Bagaimana jika ada kendala dengan pesanan?</summary><p>Hubungi toko melalui WhatsApp agar nomor pesanan dan kendala Anda dapat diperiksa. <?php if(strlen($phone)<8):?>Informasi kontak toko belum tersedia, silakan hubungi pemilik toko secara langsung.<?php endif;?></p></details>
  </div>
</section>
<?php require dirname(__DIR__).'/app/views/footer.php';?>
