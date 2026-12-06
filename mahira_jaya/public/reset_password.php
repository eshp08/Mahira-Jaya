<?php
require_once dirname(__DIR__).'/app/bootstrap.php';require_password_reset_schema();
$token=trim((string)($_GET['token']??$_POST['token']??''));$validFormat=preg_match('/\A[a-f0-9]{64}\z/',$token)===1;$tokenRow=null;
if($validFormat){$lookup=db()->prepare('SELECT id,account_type,account_id,email FROM password_reset_tokens WHERE token_hash=? AND used_at IS NULL AND expires_at>NOW() LIMIT 1');$lookup->execute([hash('sha256',$token)]);$tokenRow=$lookup->fetch()?:null;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 require_post();$password=(string)($_POST['password']??'');$confirm=(string)($_POST['confirm_password']??'');
 if(!$tokenRow){flash('error','Tautan reset tidak valid atau sudah kedaluwarsa. Minta tautan baru.');go('forgot_password.php');}
 if(strlen($password)<5||strlen($password)>4096||$password!==$confirm){flash('error','Kata sandi harus minimal 5 karakter dan kedua kolom harus sama.');go('reset_password.php?token='.rawurlencode($token));}
 try{
  $pdo=db();$pdo->beginTransaction();$lock=$pdo->prepare('SELECT id,account_type,account_id FROM password_reset_tokens WHERE id=? AND used_at IS NULL AND expires_at>NOW() FOR UPDATE');$lock->execute([$tokenRow['id']]);$locked=$lock->fetch();
  if(!$locked)throw new RuntimeException('Tautan reset sudah digunakan atau kedaluwarsa. Minta tautan baru.');
  $table=$locked['account_type']==='buyer'?'buyer_accounts':'users';$active=$pdo->prepare("SELECT id FROM $table WHERE id=? AND email=? AND is_active=1 FOR UPDATE");$active->execute([$locked['account_id'],$tokenRow['email']]);if(!$active->fetch())throw new RuntimeException('Akun tidak aktif atau tidak ditemukan.');
  $hash=password_hash($password,PASSWORD_DEFAULT);if($hash===false)throw new RuntimeException('Kata sandi baru tidak dapat diproses.');
  $update=$pdo->prepare("UPDATE $table SET password_hash=? WHERE id=?");$update->execute([$hash,$locked['account_id']]);
  $invalidate=$pdo->prepare('UPDATE password_reset_tokens SET used_at=NOW() WHERE account_type=? AND account_id=? AND used_at IS NULL');$invalidate->execute([$locked['account_type'],$locked['account_id']]);
  $pdo->commit();flash('success','Kata sandi berhasil diubah. Silakan masuk dengan kata sandi baru.');go($locked['account_type']==='buyer'?'buyer_login.php':'login.php');
 }catch(Throwable $e){if(isset($pdo)&&$pdo instanceof PDO&&$pdo->inTransaction())$pdo->rollBack();if($e instanceof RuntimeException)flash('error',$e->getMessage());else{error_log('Password reset completion error: '.$e->getMessage());flash('error','Kata sandi belum dapat diubah. Silakan coba lagi.');}go('forgot_password.php');}
}
page_title('Buat kata sandi baru');require dirname(__DIR__).'/app/views/header.php';
?>
<section class="account-page account-page-reset">
 <div class="account-aside"><div class="account-orbit"><span>✦</span><i>✓</i><b>↻</b></div><p class="eyebrow">SATU LANGKAH LAGI</p><h1>Pilih kata sandi baru yang kuat.</h1><p>Gunakan kata sandi unik yang belum digunakan di akun lain.</p><a class="account-back-link" href="<?=url('shop.php')?>">← Kembali ke toko</a></div>
 <div class="glass account-card"><div class="account-card-icon">✦</div><p class="eyebrow">KATA SANDI BARU</p><h2>Atur ulang kata sandi</h2>
 <?php if(!$tokenRow):?><div class="alert error">Tautan reset tidak valid atau sudah kedaluwarsa.</div><a class="btn btn-primary account-submit" href="<?=url('forgot_password.php')?>">Minta tautan baru</a>
 <?php else:?><p class="muted">Kata sandi minimal 5 karakter.</p><form method="post"><input type="hidden" name="csrf_token" value="<?=e(csrf_token())?>"><input type="hidden" name="token" value="<?=e($token)?>"><div class="field"><label for="password">Kata sandi baru</label><input id="password" name="password" type="password" autocomplete="new-password" minlength="5" required></div><div class="field"><label for="confirmPassword">Ulangi kata sandi baru</label><input id="confirmPassword" name="confirm_password" type="password" autocomplete="new-password" minlength="5" required></div><button class="btn btn-primary account-submit">Simpan kata sandi baru <span aria-hidden="true">→</span></button></form><?php endif;?>
 </div>
</section>
<?php require dirname(__DIR__).'/app/views/footer.php';?>
