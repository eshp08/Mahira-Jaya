<?php
require_once dirname(__DIR__).'/app/bootstrap.php';
if((int)db()->query('SELECT COUNT(*) FROM users')->fetchColumn()>0){http_response_code(403);exit('Setup ditutup karena akun sudah ada. Hapus file setup.php.');}
$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){
 csrf_check();
 $name=trim((string)($_POST['full_name']??''));$username=trim((string)($_POST['username']??''));$pw=(string)($_POST['password']??'');$confirm=(string)($_POST['confirm_password']??'');
 if($name===''||mb_strlen($name)>120)$errors[]='Nama wajib diisi (maksimal 120 karakter).';
 if(!preg_match('/^[A-Za-z0-9_.-]{4,60}$/',$username))$errors[]='Username 4–60 karakter; gunakan huruf, angka, titik, garis bawah, atau tanda hubung.';
 if(strlen($pw)<5)$errors[]='Kata sandi minimal 5 karakter.';
 if($pw!==$confirm)$errors[]='Konfirmasi kata sandi tidak cocok.';
 if(!$errors){try{$s=db()->prepare('INSERT INTO users(full_name,username,password_hash,role) VALUES(?,?,?,?)');$s->execute([$name,$username,password_hash($pw,PASSWORD_DEFAULT),'owner']);flash('success','Akun pemilik dibuat. Hapus public/setup.php sebelum penggunaan rutin.');go('login.php');}catch(PDOException $e){error_log($e->getMessage());$errors[]='Akun gagal dibuat. Pastikan username belum digunakan.';}}
}
page_title('Inisialisasi akun');require dirname(__DIR__).'/app/views/header.php';$setupSettings=store_settings();
?><div class="login-wrap"><section class="glass login-card"><div class="logo" aria-hidden="true"><img class="brand-mark-light" src="<?=url('assets/images/brand-light.jpg')?>" alt=""><img class="brand-mark-dark" src="<?=url('assets/images/brand-dark.jpg')?>" alt=""></div><p class="eyebrow">PENGATURAN AWAL</p><h1>Buat akun pemilik</h1><p class="muted">Gunakan kata sandi minimal 5 karakter. Form ini hanya aktif jika belum ada akun.</p><?php foreach($errors as $er):?><div class="alert error"><?=e($er)?></div><?php endforeach;?><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><div class="field"><label>Nama lengkap</label><input name="full_name" required maxlength="120" value="<?=e($_POST['full_name']??'')?>"></div><div class="field"><label>Username</label><input name="username" required maxlength="60" value="<?=e($_POST['username']??'')?>"></div><div class="field"><label>Kata sandi</label><input type="password" name="password" required minlength="5"></div><div class="field"><label>Ulangi kata sandi</label><input type="password" name="confirm_password" required minlength="5"></div><button class="btn btn-primary" style="width:100%;margin-top:10px">Buat akun</button></form></section></div><?php require dirname(__DIR__).'/app/views/footer.php';?>