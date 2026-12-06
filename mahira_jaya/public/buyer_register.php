<?php
require_once dirname(__DIR__).'/app/bootstrap.php';require_storefront_schema();
if(current_customer())go('shop.php');
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_post();$name=trim((string)($_POST['full_name']??''));$email=mb_strtolower(trim((string)($_POST['email']??'')));$password=(string)($_POST['password']??'');$confirm=(string)($_POST['confirm_password']??'');
 if($name===''||mb_strlen($name)>120||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>190||strlen($password)<5||strlen($password)>4096||$password!==$confirm){
  flash('error','Periksa nama dan email. Kata sandi minimal 5 karakter dan harus sama dengan konfirmasi.');go('buyer_register.php');
 }
 try{$insert=db()->prepare('INSERT INTO buyer_accounts(full_name,email,password_hash) VALUES(?,?,?)');$insert->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);if(!customer_login_attempt($email,$password))throw new RuntimeException('Akun dibuat, tetapi sesi login gagal. Silakan masuk.');flash('success','Akun pembeli berhasil dibuat. Selamat berbelanja!');go('shop.php');}
 catch(PDOException $e){if((string)$e->getCode()==='23000'){flash('error','Email ini sudah terdaftar. Silakan masuk menggunakan akun Anda.');go('buyer_login.php');}error_log('Buyer registration error: '.$e->getMessage());flash('error','Akun belum berhasil dibuat. Silakan coba kembali.');go('buyer_register.php');}
 catch(RuntimeException $e){error_log('Buyer registration login error: '.$e->getMessage());flash('error','Akun dibuat, silakan masuk menggunakan email dan kata sandi Anda.');go('buyer_login.php');}
}
page_title('Daftar pembeli');require dirname(__DIR__).'/app/views/header.php';
?>
<section class="account-page account-page-register">
 <div class="account-aside"><div class="account-orbit"><span>♡</span><i>✦</i><b>+</b></div><p class="eyebrow">GABUNG BERSAMA KAMI</p><h1>Temukan hal kecil yang bikin hari lebih baik.</h1><p>Buat akun supaya checkout lebih praktis dan pesanan tercatat rapi.</p><a class="account-back-link" href="<?=url('shop.php')?>">← Lihat produk dulu</a></div>
 <div class="glass account-card"><div class="account-card-icon">✦</div><p class="eyebrow">DAFTAR GRATIS</p><h2>Buat akun pembeli</h2><p class="muted">Hanya perlu beberapa informasi dasar.</p>
  <form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label for="fullName">Nama lengkap</label><input id="fullName" name="full_name" autocomplete="name" required maxlength="120" value="<?=e($_POST['full_name']??'')?>"></div><div class="field"><label for="email">Email</label><input id="email" name="email" type="email" autocomplete="email" required maxlength="190" value="<?=e($_POST['email']??'')?>"></div><div class="field"><label for="password">Kata sandi</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="5" required><span class="note">Minimal 5 karakter.</span></div><div class="field"><label for="confirmPassword">Ulangi kata sandi</label><input id="confirmPassword" name="confirm_password" type="password" autocomplete="new-password" minlength="5" required></div><button class="btn btn-primary account-submit">Buat akun <span aria-hidden="true">→</span></button></form>
  <p class="account-switch">Sudah punya akun? <a href="<?=url('buyer_login.php')?>">Masuk</a></p>
 </div>
</section>
<?php require dirname(__DIR__).'/app/views/footer.php';?>
