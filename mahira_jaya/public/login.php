<?php
require_once dirname(__DIR__).'/app/bootstrap.php';
if(current_user())go('index.php');
if($_SERVER['REQUEST_METHOD']==='POST'){require_post();$un=trim((string)($_POST['username']??''));$pw=(string)($_POST['password']??'');if($un!==''&&$pw!==''&&strlen($un)<=60&&login_attempt($un,$pw))go('index.php');flash('error','Login gagal. Periksa username, kata sandi, atau status akun.');go('login.php');}
page_title('Masuk staf toko');require dirname(__DIR__).'/app/views/header.php';$loginSettings=store_settings();
?>
<section class="account-page account-page-staff">
 <div class="account-aside"><div class="account-orbit"><img class="brand-mark-light" src="<?=url('assets/images/brand-light.jpg')?>" alt=""><img class="brand-mark-dark" src="<?=url('assets/images/brand-dark.jpg')?>" alt=""><i>✦</i><b>↗</b></div><p class="eyebrow">RUANG KERJA TIM</p><h1>Semua operasional toko, tertata dalam satu tempat.</h1><p>Masuk sebagai owner atau operator untuk mengelola produk, transaksi, stok, dan pesanan dengan mudah.</p><a class="account-back-link" href="<?=url('shop.php')?>">← Kembali ke toko</a></div>
 <div class="glass account-card"><div class="account-card-icon">↗</div><p class="eyebrow">AKUN STAF</p><h2>Masuk ke panel</h2><p class="muted"><?=e($loginSettings['store_name']??APP_NAME)?> · khusus owner dan operator.</p>
  <form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label for="username">Username</label><input id="username" name="username" autocomplete="username" required maxlength="60" placeholder="Masukkan username"></div><div class="field"><label for="password">Kata sandi</label><input id="password" type="password" name="password" autocomplete="current-password" required placeholder="Masukkan kata sandi"></div><a class="forgot-password-link" href="<?=url('forgot_password.php')?>">Lupa kata sandi?</a><button class="btn btn-primary account-submit">Masuk ke panel <span aria-hidden="true">→</span></button></form>
  <p class="account-switch">Ingin melihat produk? <a href="<?=url('shop.php')?>">Kunjungi toko</a></p>
 </div>
</section>
<?php require dirname(__DIR__).'/app/views/footer.php';?>