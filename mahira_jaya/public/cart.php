<?php
require_once dirname(__DIR__).'/app/bootstrap.php';
require_storefront_schema();
$customer=current_customer();
$settings=store_settings();
page_title('Keranjang belanja');
require dirname(__DIR__).'/app/views/header.php';
?>
<section class="orders-hero cart-page-hero"><div><p class="eyebrow">RINGKASAN BELANJA</p><h1>Keranjang belanja<span class="hero-sparkle">✦</span></h1><p>Periksa jumlah barang dan detail pesanan sebelum checkout.</p></div><a class="btn btn-primary" href="<?=url('shop.php')?>">Lanjut belanja <span aria-hidden="true">→</span></a></section>
<section class="cart-page-layout">
  <div class="glass card cart-page-items">
    <div class="cart-title"><div><p class="eyebrow">PESANAN ANDA</p><h2>Barang di keranjang <span id="cartCount" class="cart-count">0</span></h2></div><button class="btn btn-soft btn-small" id="clearCart" type="button">Kosongkan</button></div>
    <div id="cartItems" class="cart-items"><p class="muted cart-empty">Keranjang Anda masih kosong.</p></div>
    <div class="cart-total"><span>Total sementara</span><strong id="cartTotal">Rp0</strong></div>
    <a class="btn btn-soft cart-continue" href="<?=url('shop.php')?>">← Kembali memilih produk</a>
  </div>
  <aside class="glass card cart-page-checkout" aria-label="Checkout">
    <p class="eyebrow">LANGKAH BERIKUTNYA</p><h2>Checkout</h2>
    <form method="post" action="<?=url('checkout.php')?>" id="checkoutForm">
      <input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div id="cartFields"></div>
      <?php if(!$customer):?>
      <div class="checkout-login-prompt"><span class="checkout-lock" aria-hidden="true">✦</span><strong>Masuk sebelum checkout</strong><p>Login agar alamat, pesanan, dan status belanja bisa dikelola dengan aman.</p><a class="btn btn-primary checkout-button" href="<?=url('buyer_login.php')?>">Masuk untuk checkout</a><a class="checkout-register-link" href="<?=url('buyer_register.php')?>">Belum punya akun? Daftar gratis</a></div>
      <?php else:?>
      <div class="account-note">Checkout sebagai <strong><?=e($customer['full_name'])?></strong><small><?=e($customer['email'])?></small></div>
      <div class="field"><label for="customerName">Nama penerima *</label><input id="customerName" name="customer_name" maxlength="120" required value="<?=e($customer['full_name'])?>"></div>
      <div class="field"><label for="customerPhone">Nomor WhatsApp/telepon *</label><input id="customerPhone" name="customer_phone" type="tel" maxlength="30" required placeholder="08xx atau +62..."></div>
      <div class="field"><label for="deliveryAddress">Alamat pengiriman *</label><textarea id="deliveryAddress" name="delivery_address" maxlength="2000" required></textarea></div>
      <div class="field"><label for="paymentMethod">Metode pembayaran</label><select id="paymentMethod" name="payment_method"><option value="cod">Bayar saat barang diterima</option><option value="transfer">Transfer bank (dikonfirmasi owner)</option><option value="qris">QRIS (dikonfirmasi owner)</option></select></div>
      <div class="field"><label for="customerNote">Catatan (opsional)</label><textarea id="customerNote" name="customer_note" maxlength="1000"></textarea></div>
      <button class="btn btn-primary checkout-button" id="checkoutButton" type="submit" disabled>Buat pesanan</button>
      <?php endif;?>
    </form>
    <p class="note">Stok diperbarui setelah pesanan berhasil dibuat. Transfer/QRIS menunggu konfirmasi manual dari toko.</p>
    <?php if(!empty($settings['store_phone'])):$phone=preg_replace('/\D+/','',(string)$settings['store_phone']);?><a class="shop-contact" href="https://wa.me/<?=e($phone)?>" target="_blank" rel="noopener noreferrer">Tanya melalui WhatsApp toko ↗</a><?php endif;?>
  </aside>
</section>
<script src="<?=url('assets/js/shop.js?v='.filemtime(__DIR__.'/assets/js/shop.js'))?>"></script>
<?php require dirname(__DIR__).'/app/views/footer.php';?>
