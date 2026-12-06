<?php
require_once dirname(__DIR__).'/app/bootstrap.php';require_storefront_schema();
if(current_customer())go('shop.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_post();$email=mb_strtolower(trim((string)($_POST['email']??'')));$password=(string)($_POST['password']??'');
 if(filter_var($email,FILTER_VALIDATE_EMAIL)&&strlen($email)<=190&&$password!==''&&strlen($password)<=4096&&customer_login_attempt($email,$password)){
  flash('success','Berhasil masuk. Keranjang belanja Anda siap dilanjutkan.');go('shop.php');
 }
 flash('error','Email atau kata sandi tidak cocok.');go('buyer_login.php');
}
page_title('Masuk pembeli');require dirname(__DIR__).'/app/views/header.php';
?>
<section class="account-page">
 <div class="account-aside"><div class="account-orbit"><img class="brand-mark-light" src="<?=url('assets/images/brand-light.jpg')?>" alt=""><img class="brand-mark-dark" src="<?=url('assets/images/brand-dark.jpg')?>" alt=""><i>✦</i><b>♡</b></div><p class="eyebrow">SELAMAT DATANG KEMBALI</p><h1>Belanja nyaman dimulai dari sini.</h1><p>Masuk untuk checkout lebih cepat dan lanjutkan keranjang belanja Anda.</p><a class="account-back-link" href="<?=url('shop.php')?>">← Kembali ke toko</a></div>
 <div class="glass account-card"><div class="account-card-icon">↗</div><p class="eyebrow">AKUN PEMBELI</p><h2>Masuk ke akun</h2><p class="muted">Gunakan email yang terdaftar untuk melanjutkan pesanan.</p>
  <form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="190" value="<?=e($_POST['email']??'')?>"></div><div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" autocomplete="current-password" required></div><a class="forgot-password-link" href="<?=url('forgot_password.php')?>">Lupa kata sandi?</a><button class="btn btn-primary account-submit">Masuk dan lanjut belanja <span aria-hidden="true">→</span></button></form>
  <p class="account-switch">Belum punya akun? <a href="<?=url('buyer_register.php')?>">Daftar gratis</a></p>
 </div>
</section>
<?php require dirname(__DIR__).'/app/views/footer.php';?>
